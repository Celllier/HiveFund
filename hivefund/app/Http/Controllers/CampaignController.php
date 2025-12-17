<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Photo;
use App\Models\Category;
use App\Models\Organization;
use App\Models\CampaignUpdates;
use App\Http\Controllers\FileController;
use App\Http\Requests\CampaignStoreRequest;
use App\Http\Requests\CampaignEditRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CampaignController extends Controller
{

    private function getRandomDefaultImage() {
        $image_name = 'campaign' . random_int(1,15) . ".jpeg";
        return '/images/campaign-defaults/' . $image_name;
    }

    private function isExactMatchQuery(string $q) {
        $q = trim($q);
        $len = strlen($q);
        $first = $q[0];
        $last = $q[$len-1];

        if ($len < 2) return false;
        return ($first === '"' && $last === '"') || ($first === "'" && $last === "'");
    }

    private function getDefaultCampaigns(Request $request) {
        $campaigns = Campaign::query()
                ->applyFiltersAndPagination($request)
                ->orderBy('amount_raised', 'desc')
                ->get();

        return $campaigns;
    }

    private function getFtsCampaigns(Request $request) {
        $q = $request->query('q', '');

        $campaigns = Campaign::query()
                ->selectRaw("campaign.*, ts_rank(tsvectors, plainto_tsquery('english', ?)) AS rank", [$q])
                ->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$q])
                ->applyFiltersAndPagination($request)
                ->orderByDesc('rank')
                ->get();
        return $campaigns;
    }

    private function getExactMatchCampaigns(Request $request) {
        $q = trim($request->query('q', ''));
        $q = substr($q, 1, (strlen($q)-2));
        
        $campaigns = Campaign::query()
                ->applyFiltersAndPagination($request)
                ->where(function ($query) use ($q) {
                    $query->where('title', 'ILIKE', "%$q%")
                          ->orWhere('description', 'ILIKE', "%$q%");
                })
                ->get();

        return $campaigns;
    }

    public function index(Request $request) {
        $q = $request->query('q', '');
        $request->merge( ['status' => 'ongoing']);

        if (empty($q)) {
            $campaigns = $this->getDefaultCampaigns($request);
        } else {
            if ($this->isExactMatchQuery($q)) $campaigns = $this->getExactMatchCampaigns($request);
            else $campaigns = $this->getFtsCampaigns($request);
        }

        $result = [];
        foreach ($campaigns as $campaign) {
            $result[] = [
                'id' => $campaign->id,
                'title' => $campaign->title,
                'description' => $campaign->description,
                'goal' => $campaign->goal,
                'amount_raised' => $campaign->amount_raised,
                'created_date' => $campaign->creation_date,
                'deadline_date' => $campaign->deadline_date,
                'creator' => $campaign->owner->name,
                'photo' => $campaign->getFirstPhotoUrlAttribute(),
                'category' => $campaign->category,
                'favorites' => $campaign->favorites,
                'status' => $campaign->status,
            ];
        }
    
        return response()->json($result);
    }


    public function create() {

        $this->authorize('create', Campaign::class);
        $categories = Category::all();  
        $organizations = Organization::where('is_verified', true)->with('account')->get();

        return view('pages.create-campaign', compact('categories', 'organizations'));
    }

    public function store(CampaignStoreRequest $request) {

        $this->authorize('create', Campaign::class);

        $validated = $request->validated();

        try {
            $deadline = Carbon::createFromDate($validated['year'], $validated['month'], $validated['day']);
        } catch (\Exception $e) {
            return back()->withErrors(['Invalid date selected'])->withInput();
        }

        if ($deadline->isPast()) {
            return back()
                ->withErrors(['year' => 'Deadline must be a future date.'])
                ->withInput();
        }

        $accountId = Auth::user()->account->id ?? Auth::id();

        $newFilesCount = $request->hasFile('photos') ? count($request->file('photos')) : 0;
        $maxPhotos = 10;

        if ($newFilesCount > $maxPhotos) {
            return back()->withErrors([
                'photos' => "You can upload a maximum of $maxPhotos photos per campaign."
            ])->withInput();
        }

        $campaign = Campaign::create([
            'id_user' => Auth::user()->id,
            'id_org' => $validated['organization'] ?? null,
            'title' => $validated['title'],
            'goal' => $validated['goal'],
            'description' => $validated['description'],
            'amount_raised' => 0,
            'creation_date' => now(),
            'deadline_date' => $deadline,
            'status' => 'ongoing',
            'type' => 'fundraiser',
            'category' => $validated['category'] ?? null,
        ]);

        // Upload photos if valid
        if ($request->hasFile('photos')) {
            $files = $request->file('photos');
            app(FileController::class)->uploadFiles('campaign', $campaign->id, $files);
        }

        return redirect()->route('campaigns.show', $campaign->id)->with('success', 'Campaign created successfully!');
    }

    public function show($id) {
        $campaign = Campaign::with([
            'user.account:id,name,profile_picture_path',
            'category:id,name',
            'photos',
            'updates.photos',
        ])->findOrFail($id);

        return view('pages.campaign', compact('campaign'));
    }

    public function edit($id) {
        $campaign = Campaign::findOrFail($id);

        $this->authorize('update', $campaign);

        return view('pages.edit-campaign', compact('campaign'));
    }

    public function update(CampaignEditRequest $request, $id) {
        $campaign = Campaign::findOrFail($id);

        $this->authorize('update', $campaign);

        $validated = $request->validated();

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
        ];

        if ($campaign->amount_raised == 0) {
            try {
                $deadline = Carbon::createFromDate($validated['year'], $validated['month'], $validated['day']);
            } catch (\Exception $e) {
                return back()->withErrors(['Invalid date selected'])->withInput();
            }

            if ($deadline->isPast()) {
                return back()->withErrors(['year' => 'Deadline must be a future date.'])->withInput();
            }

            $data['goal'] = $validated['goal'];
            $data['deadline_date'] = $deadline;
        }

        $campaign->update($data);

        return redirect()->route('campaigns.show', $campaign->id)->with('success', 'Campaign updated successfully!');
    }


    public function delete($id) {
        $campaign = Campaign::findOrFail($id);

        $this->authorize('delete', $campaign);

        $campaign->deleteCompletely();

        return redirect()->route('index')->with('success', 'Campaign deleted successfully!');
    }
}

