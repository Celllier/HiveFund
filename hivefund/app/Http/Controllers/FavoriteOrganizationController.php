<?php

namespace App\Http\Controllers;

use App\Models\Organization;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteOrganizationController extends Controller
{
    public function store($organizationId)
    {
        $organization = Organization::findOrFail($organizationId);

        $this->authorize('favorite', $organization);

        $organization->favoritedByUsers()->syncWithoutDetaching([Auth::id()]);

        return back()->with('success', 'Organization added to favorites!');
    }

    public function destroy($organizationId)
    {
        $organization = Organization::findOrFail($organizationId);

        $this->authorize('unfavorite', $organization);

        $organization->favoritedByUsers()->detach(Auth::id());

        return back()->with('success', 'Organization removed from favorites!');
    }
}