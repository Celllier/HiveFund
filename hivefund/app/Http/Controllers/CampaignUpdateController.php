<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignUpdate;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Notifications\CampaignUpdateNotification;
use App\Models\Notifications\UserCampaignUpdateNotification;
use App\Http\Controllers\FileController;
use App\Http\Requests\CampaignUpdateStoreRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB;

class CampaignUpdateController extends Controller 
{
    public function create($campaignId) {
        $campaign = Campaign::findOrFail($campaignId);

        $this->authorize('update', $campaign);

        return view('pages.create-update', compact('campaign'));
    }

    public function store(CampaignUpdateStoreRequest $request, $campaignId) {
        $campaign = Campaign::findOrFail($campaignId);

        $this->authorize('update', $campaign);

        $validated = $request->validated();

        $newFilesCount = $request->hasFile('photos') ? count($request->file('photos')) : 0;
        $maxPhotos = 10;

        if ($newFilesCount > $maxPhotos) {
            return back()->withErrors([
                'photos' => "You can upload a maximum of $maxPhotos photos per update."
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $campaignId, $request) {

            // Create update
            $update = CampaignUpdate::create([
                'id_campaign' => $campaignId,
                'title' => $validated['title'],
                'message' => $validated['message'],
                'update_date' => now(),
            ]);

            // Pass photos to database
            if ($request->hasFile('photos')) {
                $files = $request->file('photos');
                app(FileController::class)->uploadFiles('campaign_update', $update->id, $files);
            }

            // Create a notification for the campaign update
            $notification = Notification::create([
                'title' => 'Update to "' . $update->campaign->title . '"',
                'message' => 'A campaign you have funded has received an update. Check out what they have done with your funding.',
                'sent_date' => now(),
            ]);

            // Link notification to campaign update
            $updateNotification = CampaignUpdateNotification::create([
                'id' => $notification->id,
                'id_campaign_update' => $update->id,
            ]);

            // Get all funders
            $funderIds = $update->campaign->contributions()->pluck('id_user')->unique();

            foreach ($funderIds as $userId) {
                UserCampaignUpdateNotification::create([
                    'id_campaign_update_notification' => $notification->id,
                    'id_user' => $userId,
                    'is_read' => false,
                ]);
            }
        });

        return redirect()->route('campaigns.show', $campaignId)->with('success', 'Update added successfully!');
    }

    public function delete($id) {
        $update = CampaignUpdate::with('photos', 'campaign')->findOrFail($id);

        $this->authorize('update', $update->campaign);

        // Delete notifications received by each funder relative to this update
        DB::table('user_campaign_update_notification')
                    ->whereIn('id_campaign_update_notification', function ($query) use ($update) {
                        $query->select('id')
                            ->from('campaign_update_notification')
                            ->where('id_campaign_update', $update->id);
                    })
                    ->delete();
                
        // Delete notifications linked to the update
        DB::table('campaign_update_notification')
            ->where('id_campaign_update', $update->id)
            ->delete();

        FileController::delete('campaign_update', $update->id);
        $update->delete();

        return back()->with('success', 'Update deleted.');
    }
}