<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrganizationUpdateRequest;
use App\Http\Requests\RegisterOrgRequest;
use App\Models\User;
use DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Contribution;
use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\Account; 
use App\Models\Campaign;
use Illuminate\Support\Facades\Gate;
use Str;


class OrganizationController extends Controller
{

    public function getDefaultOrganizations(Request $request) {

        $orgs = Organization::query()
                            ->applyOrderAndPagination($request)
                            ->get();

        return $orgs;
    }

    public function getSearchedOrganizations(Request $request) {
        $q = $request->query('q', '');

        $orgs = Organization::query()
                ->where(function ($query) use ($q) {
                    $query->where('account.name', 'ILIKE', "%$q%")
                          ->orWhere('account.description', 'ILIKE', "%$q%");
                })
                ->applyOrderAndPagination($request)
                ->get();

        return $orgs;
    }

    public function index(Request $request) {
        $q = $request->query('q', '');

        if (empty($q)) {
            $orgs = $this->getDefaultOrganizations($request);
        } else {
            $orgs = $this->getSearchedOrganizations($request);
        }


        $results = [];
        foreach ($orgs as $org) {
            $short_desc = $org->account->description;
            if (strlen($short_desc) >= 80) {
                $short_desc = substr($short_desc, 0, 77) . "...";
            } 
            $results[] = [
                'id' => $org->id,
                'name' => $org->account->name,
                'photo' => $org->account->getProfilePictureUrlAttribute(),
                'description' => $short_desc,
                'favorites' => $org->favorites,
            ];
        }

        return response()->json($results);
    }



    public function campaigns(Request $request, $id) {
        $limit = $request->query('limit', 4);
        $offset = $request->query('offset', 0);
        $status = $request->query('status', null);

        $org = Organization::findOrFail($id);
        $campaigns = $org->campaigns()
                ->applyFiltersAndPagination($request)
                ->get();

        $result = [];
        foreach ($campaigns as $campaign) {
            $photo_path = $campaign->getFirstPhotoUrlAttribute();
            
            $result[] = [
                'id' => $campaign->id,
                'title' => $campaign->title,
                'description' => $campaign->description,
                'goal' => $campaign->goal,
                'amount_raised' => $campaign->amount_raised,
                'created_date' => $campaign->creation_date,
                'deadline_date' => $campaign->deadline_date,
                'creator' => $campaign->owner->name,
                'photo' => $photo_path,
                'category' => $campaign->category,
                'favorites' => $campaign->favorites,
                'status' => $campaign->status,
            ];
        }

        $campaign_count = $org->campaigns()
                        ->when($status, function ($query, $status) {
                            $query->where('status', '=', $status);
                        })
                        ->count();

        return response()->json([
            'campaigns' => $result,
            'count' => $campaign_count,
            'has_more' => $campaign_count > $offset + $limit,
        ]);
    }


    public function dashboard($id) {
        $account = Account::with('organization')->findOrFail($id);
        $org = $account->organization;

        Gate::authorize('dashboard', $org);

        $active_campaigns = $org->campaigns()
                        ->where('status', 'ongoing')
                        ->count();

        $total_campaigns = $org->campaigns()
                        ->where('status', '!=', 'deleted')
                        ->count();

        $direct_donations = $org->contributions()
                        ->where('id_campaign', '=', null)
                        ->where('is_valid','=', true)
                        ->sum('value');

        $donations_count = $org->contributions()
                        ->where('is_valid','=', true)
                        ->count();

        $total_raised = $org->contributions()
                        ->where('is_valid','=', true)
                        ->sum('value');

        $unique_funders = $org->contributions()
                        ->where('is_valid','=', true)
                        ->distinct()
                        ->count();
        
        
        return view('pages.org-dashboard', [
            'account' => $account,
            'org' => $org,
            'active_campaigns' => $active_campaigns,
            'total_campaigns' => $total_campaigns,
            'direct_donations' => $direct_donations,
            'total_raised' => $total_raised,
            'unique_funders' => $unique_funders,
            'donations_count' =>$donations_count,
        ]);
    }

    public function show($id) {
        $account = Account::with('organization')->findOrFail($id);
        $org = $account->organization;

        if (!$org || !$account->isActive()) {
            abort(404, 'Organization Not Found');
        }

        $recent_contributions = $org->contributions()
                                ->orderBy('transaction_date', 'desc')
                                ->where('is_valid','=', true)
                                ->take(8)
                                ->get();

        $campaign_count = $org->campaigns()
                        ->where('status', 'ongoing')
                        ->count();

        return view('pages.organization', [
            'account' => $account,
            'org' => $org,
            'contributions' => $recent_contributions,
            'campaign_count' => $campaign_count,
        ]);
    }


    public function edit($id) {
        $account = Account::with('organization')->findOrFail($id);
        $org = $account->organization;

        Gate::authorize('update', $org);

        return view('pages.edit-organization', [
            'account' => $account,
            'org' => $org,
        ]);
    }


    public function update(OrganizationUpdateRequest $request, $id) {
        $account = Account::with('organization')->findOrFail($id);
        $org = $account->organization;

        Gate::authorize('update', $org);

        $data = $request->validated();

        $org->update($data);
        $account->update($data);

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            app(FileController::class)->uploadFile('profile', $account->id, $file);
        }

        return redirect()->route('organizations.show', $account->id)->with('success', 'Organization updated successfully!');
    }


    public function delete(Request $request, $id) {
        $account = Account::with('organization')->findOrFail($id);
        $org = $account->organization;

        $this->authorize('delete', $org);

        DB::transaction(function() use ($org, $account){

                $account->update([
                    'name' => 'Organization' . $account->id,
                    'email' => 'deleted' . $account->id,
                    'password' => 'deleted',
                    'description' => 'deleted',
                    'profile_picture_path' => null,
                    'status' => 'deleted'
                ]);

                $org->update([
                    'contact_email' => 'deleted' . $account->id,
                    'established_year' => 1801,
                    'address' => null,
                    'verified_year' => null,
                    'registration_number' => Str::uuid(),
                ]);

                
                //verify this better
                $org->campaigns()->where('status', 'ongoing')
                                 ->each(function($campaign){
                                     $campaign->deleteCompletely();
                                 });

        });

        if(Auth::id() === $account->id){
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('index')->with('success', 'Your Organization was successfully deleted!');
        }
        

        return redirect()->route('index')->with('success', 'The Organization was successfully deleted!');
    }
}


