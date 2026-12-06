<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobReportController extends Controller
{
    public function store(Request $request, Job $job)
    {
        abort_unless(
            in_array($job->status, ['published', 'expired'], true)
                && (! $job->scheduled_at || $job->scheduled_at->lte(now())),
            404
        );

        $data = $request->validate([
            'reason' => 'required|in:fake,scam,misleading,incorrect,other',
            'details' => 'nullable|string|max:2000',
        ]);
        $report = $request->user()->jobReports()->firstOrCreate(
            ['job_id' => $job->id],
            ['reason' => $data['reason'], 'details' => $data['details'] ?? null],
        );

        return back()->with(
            'success',
            $report->wasRecentlyCreated
                ? __('Thank you. Your report has been sent to the review team.')
                : __('You have already reported this job.')
        );
    }
}
