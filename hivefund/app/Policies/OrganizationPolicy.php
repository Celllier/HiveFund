<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\Organization;
use Illuminate\Support\Facades\Auth;

class OrganizationPolicy
{
    public function create(Account $account)
    {
        return $account !== null;
    }

    public function update(Account $account, Organization $organization)
    {
        return $organization->account->isActive() && (Auth::user()->id == $organization->account->id || $account->isAdmin());
    }

    public function delete(Account $account, Organization $organization)
    {
        return $organization->account->isActive() && (Auth::user()->id == $organization->account->id || $account->isAdmin());
    }

    public function dashboard(Account $account, Organization $organization)
    {
        return $organization->account->isActive() && (Auth::user()->id == $organization->account->id || $account->isAdmin());
    }
    
    /**
     * Determine whether the user can view the list of organizations (unverified).
     */
    public function viewAnyUnverified(Account $account)
    {
        return $account->isAdmin();
    }

    /**
     * Determine whether the user can verify an organization.
     */
    public function verify(Account $account, Organization $organization)
    {
        return $account->isAdmin();
    }

    /**
     * Any authenticated user can favorite a organization if they not banned or deleted, and not the organization themselves.
     */
    public function favorite(Account $account, Organization $organization)
    {
        return $account->isUser() && $account->isActive() && $account->id !== $organization->id;
    }

    /**
     * A authenticated user can unfavorite a organization if they are not banned or deleted and not the organization themselves
     */
    public function unfavorite(Account $account, Organization $organization)
    {
        return $account->isUser() && $account->id !== $organization->id && $account->isActive();
    }

     /**
     * A authenticated user can donate to an organization if they are not the organization themselves, admins, and are active users.
     */
    public function donateTo(Account $account, Organization $organization)
    {
        return $account->isUser() && $account->id !== $organization->id && $account->status ==='active';
    }

}
