<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Contribution;
use App\Models\Organization;
use App\Models\Notification;
use App\Models\Notifications\ContributionNotification;
use App\Models\Notifications\GoalReachedNotification;
use App\Models\Notifications\UserGoalReachedNotification;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class ContributionController extends Controller
{
    public function showToCampaign($id) {
        $campaign = Campaign::findOrFail($id);
        $this->authorize('donate', $campaign);

        return view('pages.contribution', [
            'type' => 'campaign',
            'campaign' => $campaign,
        ]);
    }

    public function showToOrganization($id) {
        $organization = Organization::findOrFail($id);
        $this->authorize('donateTo', $organization);

        return view('pages.contribution', [
            'type' => 'organization',
            'organization' => $organization,
        ]);
    }

    public function indexByOrganization(Request $request, $id) {
        $limit = $request->query('limit', 4);
        $offset = $request->query('offset', 0);

        $contributions = Contribution::query()
                        ->where('id_org', '=', $id)
                        ->where('is_valid','=', true)
                        ->orderBy('transaction_date', 'desc')
                        ->offset($offset)
                        ->limit($limit)
                        ->get();

        $count = Contribution::query()
                        ->where('id_org', '=', $id)
                        ->where('is_valid','=', true)
                        ->count();

        $results = [];
        foreach($contributions as $contribution) {
            $campaignTitle = $contribution->campaign->title ?? null;

            $results[] = [
                'donor_id' => $contribution->donor->id,
                'donor_photo' => $contribution->donor->profile_picture_url,
                'donor_name' => $contribution->donor->name,
                'campaign_id' => $contribution->id_campaign,
                'campaign_title' => $campaignTitle,
                'value' => $contribution->value,
            ];
        }

        return response()->json([
            'donations' => $results,
            'has_more' => $count > $offset + $limit,
        ]);
                        
    }

    public function showContributions($id){
        $campaign = Campaign::findOrFail($id);

        if (Auth::user()->id !== $campaign->id_user){
            return redirect()->route('profile.index')->with('error', 'You do not have permission');
        }

        $contributions = $campaign->contributions()->with('user.account')->get();
        return view('pages.show_contributions', compact('campaign', 'contributions'));
    }

    public function storeCampaignContribution(Request $request) {
        $validated = $request->validate([
            'value' => 'required|numeric|min:5',
            'card_holder' => 'required|string|min:5|max:255',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2025|max:2040',
            'id_campaign' => 'required|integer|exists:campaign,id',
            'id_org' => 'nullable|integer|exists:organization,id',   
            'payment_method'=> 'required|string|in:payPal,creditCard,debitCard,bankTransfer,applePay,googlePay'
        ], [
            'value.min' => 'Minimum donation is 5€.',
            'card_holder.min' => 'Minimum of 5 characters',
            'year.min' => 'Year has to be bigger than 2025',
        ]);


        $campaign = Campaign::findOrFail($validated['id_campaign']);
        $this->authorize('donate', $campaign);

        $contribution = DB::transaction(function () use ($campaign, $validated, $request) {
            
            // Create contribution
            $contribution = new Contribution();
            $contribution->id_user = Auth::id();
            $contribution->id_campaign = $validated['id_campaign'];
            $contribution->id_org = $request->input('id_org');
            $contribution->value = $validated['value'];
            $contribution->transaction_date = now();
            $contribution->payment_method = $validated['payment_method'];
            $contribution->save();

            // Create the notification
            $notification = Notification::create([
                'title' => 'New contribution to "' . $campaign->title . '"',
                'message' => 'A new contribution of ' . $contribution->value . '€ has been made to your campaign "' . $campaign->title . '".',
                'sent_date' => now(),
            ]);

            // Link notification to campaign owner
            $contributionNotification = ContributionNotification::create([
                'id' => $notification->id,
                'id_user' => $campaign->id_user,
                'id_contribution' => $contribution->id,
                'is_read' => false,
            ]);

            // Get new amount_raised value
            $campaign->refresh();

            // Check if it has reached goal
            if ($campaign->amount_raised >= $campaign->goal) {

                // Check if the campaign already has the notification associated with reaching the goal
                $exists = GoalReachedNotification::where('id_campaign', $campaign->id)->exists();

                if (!$exists) {

                    // Create mother table entry in Notification
                    $goalNotificationParent = Notification::create([
                        'title' => '"' . $campaign->title . '" has reached its goal!',
                        'message' => 'You have reached your goal and raised ' . $campaign->amount_raised . '€ with the following campaign: "' . $campaign->title . '".',
                        'sent_date' => now(),
                    ]);

                    // Link notification to campaign
                    $goalReachedNotification = GoalReachedNotification::create([
                        'id' => $goalNotificationParent->id,
                        'id_campaign' => $campaign->id,
                    ]);

                    // Include everyone that has donated and  the campaign owner
                    $usersIds = $campaign->contributions()->pluck('id_user')->unique()->push($campaign->id_user);

                    // Insert notifications for all these users
                    foreach ($usersIds as $userId) {
                        UserGoalReachedNotification::create([
                            'id_goal_notification' => $goalNotificationParent->id,
                            'id_user' => $userId,
                            'is_read' => false,
                        ]);
                    }
                }
            }

            return $contribution;
        });

        return redirect('/campaigns/' . $contribution->id_campaign)->with('success', 'Contribution successfully transferred!');
    }

    public function storeOrganizationContribution(Request $request) {
        $validated = $request->validate([
            'value' => 'required|numeric|min:5',
            'card_holder' => 'required|string|min:5|max:255',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2025|max:2040',
            'id_org' => 'nullable|integer|exists:organization,id',   
            'payment_method'=> 'required|string|in:payPal,creditCard,debitCard,bankTransfer,applePay,googlePay'
        ], [
            'value.min' => 'Minimum donation is 5€.',
            'card_holder.min' => 'Minimum of 5 characters',
            'year.min' => 'Year has to be bigger than 2025',
        ]);

        $organization = Organization::findOrFail($validated['id_org']);
        $this->authorize('donateTo', $organization);

        $contribution = Contribution::create([
            'id_user' => Auth::id(),
            'id_org' => $validated['id_org'],
            'value' => $validated['value'],
            'transaction_date' => now(),
            'payment_method' => $validated['payment_method'],
            'is_valid' => true,
        ]);

        return redirect()->route('organizations.show', $organization->id)->with('success', 'Thank you for your donation!');
    }
}
