<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\User;

class UserPolicy
{
    public function ban(Account $account, User $user)
    {
        return $account->isAdmin() && $user->account->status === 'active';
    }

    public function unban(Account $account, User $user)
    {
        return $account->isAdmin() && $user->account->status === 'banned';
    }
}
