<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class FavoriteCampaignController extends Controller
{
    public function store($campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);

        $this->authorize('favorite', $campaign);

        $campaign->favoritedByUsers()->syncWithoutDetaching([Auth::id()]);

        return back()->with('success', 'Campaign added to favorites!');
    }

    public function destroy($campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);

        $this->authorize('unfavorite', $campaign);

        $campaign->favoritedByUsers()->detach(Auth::id());

        return back()->with('success', 'Campaign removed from favorites!');
    }
}
