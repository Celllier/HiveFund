<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Campaign;
use App\Models\Admin;
use App\Models\Notification;
use App\Models\Notifications\ReportNotification;
use App\Models\Notifications\AdminReportNotification;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function store(Request $request) {

        $validated = $request->validate([
            'id_campaign' => 'required|exists:campaign,id',
            'message' => 'required|string|max:500',
        ], [
            'id_campaign.required' => 'You must select a campaign to report.',
            'id_campaign.exists' => 'The selected campaign does not exist.',
            'message.required' => 'Please provide a message explaining your report.',
            'message.string' => 'The message must be a valid text.',
            'message.max' => 'The message cannot exceed 500 characters.',
        ]);
        
        $campaign = Campaign::findOrFail($validated['id_campaign']);
        
        $this->authorize('create', [Report::class, $campaign]);

        if ($campaign->id_user == Auth::user()->id) {
            return back()->withErrors(['id_campaign' => 'You cannot report your own campaign.']);
        }

        $alreadyReported = Report::where('id_user', Auth::user()->id)
                             ->where('id_campaign', $validated['id_campaign'])
                             ->exists();

        if ($alreadyReported) {
            return back()->withErrors(['id_campaign' => 'You have already reported this campaign.']);
        }

        DB::transaction(function () use ($campaign, $validated) {

            // Create report
            $report = Report::create([
                'id_user' => Auth::user()->id,
                'id_campaign' => $validated['id_campaign'],
                'message' => $validated['message'],
                'creation_date' => Carbon::now(),
            ]);

            // Create notification
            $notification = Notification::create([
                'title' => '"' . $campaign->title . '" was reported.',
                'message' => 'Verify "' . $campaign->title . '" which was reported by ' . Auth::user()->name . '.',
                'sent_date' => Carbon::now()
            ]);

            // Link notification to report
            $reportNotification = ReportNotification::create([
                'id'        => $notification->id,
                'id_report' => $report->id,
            ]);

            // Link notifications to all admins
            $admins = Admin::all();

            foreach($admins as $admin) {
                AdminReportNotification::create([
                    'id_report_notification' => $notification->id,
                    'id_admin' => $admin->id,
                    'is_read' => false,
                ]);
            }

        });


        return back()->with('success', 'Report submitted successfully!');
    }


    public function index() {

        $this->authorize('view', Report::class);

        $reports = Report::with(['campaign', 'user'])
            ->whereNull('resolved_date')     // Only unresolved ones
            ->orderBy('creation_date', 'desc')
            ->get();

        return view('pages.reports', compact('reports'));
    }

    public function resolve(Request $request, $id) {

        $report = Report::findOrFail($id);

        $this->authorize('resolve', $report);

        $validated = $request->validate([
            'action' => 'required|in:none,delete_campaign',
        ], [
            'action.required' => 'Must choose one action.',
            'action.in' => 'The selected action is invalid.',
        ]);

        if ($validated['action'] === 'delete_campaign') {
            if ($report->campaign) {
                $report->campaign->deleteCompletely();
            }
        }

        $report->update([
            'resolved_date' => Carbon::now(),
        ]);

        return back()->with('success', 'Report resolved successfully.');
    }
}
