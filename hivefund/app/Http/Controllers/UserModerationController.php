<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Campaign;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserModerationController extends Controller
{
    public function ban($id) {

        $user = User::findOrFail($id);

        $account = $user->account;

        $this->authorize('ban', $user);

        DB::transaction(function () use ($account) {

            // Ban the account
            $account->update([
                'status' => 'banned',
            ]);

            // Delete ongoing campaigns
            $campaigns = Campaign::where('id_user', $account->id)
                ->where('status', 'ongoing')
                ->lockForUpdate()
                ->get();

            foreach ($campaigns as $campaign) {
                $campaign->deleteCompletely();
            }
        });

        return back()->with('success', 'User banned and campaigns removed.');
    }

    public function unban($id) {

        $user = User::findOrFail($id);

        $account = $user->account;

        $this->authorize('unban', $user);

        $account->update([
            'status' => 'active'
        ]);

        return back()->with('success', 'User is back to active.');
    }
}
