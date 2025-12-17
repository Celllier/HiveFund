<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

use App\Models\Notifications\CommentNotification;
use App\Models\Notifications\ContributionNotification;
use App\Models\Notifications\GoalReachedNotification;
use App\Models\Notifications\FavoriteNewNotification;
use App\Models\Notifications\CampaignUpdateNotification;
use App\Models\Notifications\ReportNotification;
use App\Models\Notifications\VerificationNotification;

class NotificationController extends Controller
{
    public function index(Request $request) {
        $account = $request->user(); // Authenticated Account

        if ($account->isAdmin()) {
            $notifications = $account->admin->allNotifications();
        } 
        elseif ($account->isUser()) {
            $notifications = $account->user->allNotifications();
        } 
         elseif ($account->isOrganization()) {
            $notifications = $account->organization->allNotifications();
        } 
        else {
            abort(403, 'Unknown account type.');
        }
        return view('pages.notifications', compact('notifications'));
    }

    public function markAsRead(Request $request, $id)
    {
        $account = Auth::user();
        $type = $request->input('type');

        switch ($type) {
            case 'comment':
                $notification = CommentNotification::find($id);
                if(!$notification) {
                    return back()->withErrors(['notification' => 'CommentNotification not found.']);
                }

                //Update if unread
                if(!$notification->is_read) {
                    $notification->is_read = true;
                    $notification->save();
                }

                break;

            case 'contribution':
                $notification = ContributionNotification::find($id);
                if(!$notification) {
                    return back()->withErrors(['notification' => 'ContributionNotification not found.']);
                }

                // Update if unread
                if(!$notification->is_read) {
                    $notification->is_read = true;
                    $notification->save();
                }

                break;

            case 'goal':
                $notification = GoalReachedNotification::find($id);
                if(!$notification) {
                    return back()->withErrors(['notification' => 'GoalReachedNotification not found.']);
                }
                
                // Check pivot
                $pivot = $notification->users()->where('id_user', $account->id)->first();

                // Update if unread
                if($pivot && !$pivot->pivot->is_read) {
                    $notification->users()->updateExistingPivot($account->id, ['is_read' => true]);
                }

                break;

            case 'favorite':
                $notification = FavoriteNewNotification::find($id);
                if(!$notification) {
                    return back()->withErrors(['notification' => 'FavoriteNewNotification not found.']);
                }
                // Check pivot
                $pivot = $notification->users()->where('id_user', $account->id)->first();

                // Update if unread
                if($pivot && !$pivot->pivot->is_read) {
                    $notification->users()->updateExistingPivot($account->id, ['is_read' => true]);
                }

                break;
            
            case 'update':
                $notification = CampaignUpdateNotification::find($id);
                if(!$notification) {
                    return back()->withErrors(['notification' => 'CampaignUpdateNotification not found.']);
                }
                // Check pivot
                $pivot = $notification->users()->where('id_user', $account->id)->first();

                // Update if unread
                if($pivot && !$pivot->pivot->is_read) {
                    $notification->users()->updateExistingPivot($account->id, ['is_read' => true]);
                }

                break;

            case 'report':
                $notification = ReportNotification::find($id);
                if(!$notification) {
                    return back()->withErrors(['notification' => 'ReportNotification not found.']);
                }
                // Check pivot
                $pivot = $notification->admins()->where('id_admin', $account->id)->first();

                // Update if unread
                if($pivot && !$pivot->pivot->is_read) {
                    $notification->admins()->updateExistingPivot($account->id, ['is_read' => true]);
                }

                break;

            case 'verification':
                $notification = VerificationNotification::find($id);
                if(!$notification) {
                    return back()->withErrors(['notification' => 'VerificationNotification not found.']);
                }

                // Update if unread
                if(!$notification->is_read) {
                    $notification->is_read = true;
                    $notification->save();
                }

                break;

            default:
                return back()->withErrors(['notification' => 'Unknown type of notification.']);
                break;
        }

        return back();
    }

}
