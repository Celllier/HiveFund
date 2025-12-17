<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\Campaign;
use App\Models\Comment;

class CommentPolicy
{
    public function create(Account $account, Campaign $campaign)
    {
        // Must be a normal active user
        if(!$account->isUser() || $account->status !== 'active'){
            return false;
        }

        // Cannot comment on own campaign
        if ($campaign->id_user === $account->id) {
            return false;
        }

        //Campaign has to be ongoing
        if (!$campaign->isOngoing()) {
            return false;
        }

        return true;
    }

    public function delete(Account $account, Comment $comment){

        if($account->status !== 'active'){
            return false;
        }

        $isFunder = $account->id === $comment->id_user;
        $isCampaignCreator = $account->id === $comment->campaign->id_user;
        
        return $isFunder || $isCampaignCreator;
    }
}
