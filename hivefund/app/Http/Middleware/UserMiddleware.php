<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class UserMiddleware
{
    public function handle($request, Closure $next)
    {
        $userIsActive = DB::table('users')                   // check if user exists
            ->join('account', 'users.id', '=', 'account.id') // join to get account status
            ->where('users.id', Auth::id())                  // the logged-in user
            ->where('account.status', 'active')              // account must be active
            ->exists();

        if (! $userIsActive) {
            abort(403, 'Only active users can perform this action.');
        }

        return $next($request);
    }
}
