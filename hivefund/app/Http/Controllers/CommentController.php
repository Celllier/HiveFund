<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Campaign;
use App\Models\Contribution;
use App\Models\Notification;
use App\Models\Notifications\CommentNotification;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CommentController extends Controller
{

    public function store(Request $request, $campaignId){

        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ], [
            'message.required' => 'Please enter a message.',
            'message.string'   => 'The message must be plain text.',
            'message.max'      => 'Your message may not exceed 1000 characters.',
        ]);

        $campaign = Campaign::findOrFail($campaignId);
        
        $this->authorize('create', [Comment::class, $campaign]);

        $hasContributed = Contribution::where('id_user', Auth::id())
                                      ->where('id_campaign', $campaignId)
                                      ->exists();

        if(!$hasContributed){
            return redirect()->route('campaigns.show', $campaignId)->with('error', 'You must contribute to this campaign before commenting.');
        }

        DB::transaction(function () use ($campaign, $validated) {
            $comment = Comment::create([
                'id_user' => Auth::id(),
                'id_campaign'=> $campaign->id,
                'message' => $validated['message'],
                'creation_date' =>now(),
                'is_deleted' => false,
            ]);

            $notification = Notification::create([
                'title' => 'New comment to "' . $campaign->title . '".',
                'message' => 'A new comment by ' . Auth::user()->name . ' has been made to your campaign "' . $campaign->title . '".',
                'sent_date' => Carbon::now(),
            ]);

            $commentNotification = CommentNotification::create([
                'id' => $notification->id,
                'id_user' => $campaign->owner->id,
                'id_comment' => $comment->id,
                'is_read' => false,
            ]);

        });

        return redirect()->route('campaigns.show', $campaignId);
    }



    public function destroy($id){

        if(!Auth::check()){
            return redirect()->route('login')->with('error', 'You must be logged in to delete a comment.');
        }

        $comment = Comment::findOrFail($id);

        $this->authorize('delete', $comment);

        $comment->is_deleted = true;
        $comment->save();

        return redirect()->route('campaigns.show', $comment->id_campaign)->with('success', 'Comment deleted successfully.');
    }




}
