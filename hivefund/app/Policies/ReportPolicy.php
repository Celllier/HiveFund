<?php

namespace App\Policies;

use App\Models\Account;
use App\Models\Report;

class ReportPolicy
{
    // Only admins can view all reports
    public function view(Account $account) {
        return $account->isAdmin();
    }

    // Only admins can resolve reports
    public function resolve(Account $account, Report $report)
    {
        return $account->isAdmin();
    }

    // User can create a report if authenticated and if they aren't the owner of campaign
    public function create(Account $account, $campaign)
    {
        return ($account->isUser() && $account->status === 'active' && $campaign && $campaign->id_user !== $account->id);

    }
}
