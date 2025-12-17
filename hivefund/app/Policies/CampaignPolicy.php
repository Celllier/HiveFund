<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\Campaign;
use Illuminate\Auth\Access\Response;

class CampaignPolicy
{

    /**
     * Any authenticated user can create a campaign if they are not banned or deleted.
     */
    public function create(Account $account)
    {
        return $account->isUser() && $account->isActive();
    }

    /**
     * A user can update a campaign if:
     * - they are the owner of the campaign OR
     * - they are an admin
     */
    public function update(Account $account, Campaign $campaign)
    {
        return ($account->id === $campaign->id_user && $account->isActive() && $account->isUser()) || $account->isAdmin();
    }

    /**
     * A user can delete a campaign if:
     * - they are the owner of the campaign OR
     * - they are an admin
     * AND the campaign is not already deleted.
     */
    public function delete(Account $account, Campaign $campaign)
    {
        if ($campaign->status === 'deleted') {
            return false;
        }

        return ($account->id === $campaign->id_user && $account->isActive()) || $account->isAdmin();
    }

    /**
     * Any authenticated user can favorite a campaign if they are not the owner, not banned or deleted.
     */
    public function favorite(Account $account, Campaign $campaign)
    {
        return $account->isUser() && $account->isActive() && $account->id !== $campaign->id_user;
    }

    /**
     * A authenticated user can unfavorite a campaign if they are not the owner, not banned or deleted
     */
    public function unfavorite(Account $account, Campaign $campaign)
    {
        return $account->isUser() && $account->id !== $campaign->id_user && $account->isActive();
    }


    public function donate(Account $account, Campaign $campaign)
    {
        return ($campaign->id_user !== $account->id) && 
                $account->isUser() && $account->isActive() &&
                $campaign->isOngoing();
    }
}
