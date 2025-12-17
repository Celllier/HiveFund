<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Notification;
use App\Models\Notifications\VerificationNotification;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrganizationVerificationController extends Controller
{
    public function index() {

        $this->authorize('viewAnyUnverified', Organization::class);

        $unverifiedOrgs = Organization::where('is_verified', false)->get();

        return view('pages.unverified-organizations', compact('unverifiedOrgs'));
    }

    public function verify($id) {

        $organization = Organization::findOrFail($id);

        $this->authorize('verify', $organization);

        DB::transaction(function () use ($organization) {

            // Verify organization
            $organization->update([
                'is_verified'   => true,
                'verified_year' => now()->year,
            ]);

            // Create notification 
            $notification = Notification::create([
                'title' => 'Your Organization has been verified!',
                'message' => 'Now ' . $organization->account->name . ' is able to receive donations and be associated with campaigns.',
                'sent_date' => Carbon::now()
            ]);

            // Link notification to organization
            $verificationNotification = VerificationNotification::create([
                'id' => $notification->id,
                'id_org' => $organization->id,
                'is_read' => false,
            ]);
        });

        return redirect()->route('unverified-organizations.index')->with('success', 'Organization verified successfully!');
    }

}
