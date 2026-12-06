<?php

namespace App\Http\Controllers;

use App\Models\JobReport;
use Illuminate\Http\Request;

class AdminJobReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:120',
            'status' => 'nullable|in:pending,reviewed,dismissed',
        ]);
        $reports = JobReport::query()
            ->with(['job', 'reporter'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['q'] ?? null, function ($query, $term) {
                $query->where(fn ($query) => $query
                    ->whereHas('job', fn ($job) => $job->where('title', 'like', '%'.$term.'%')->orWhere('company_name', 'like', '%'.$term.'%'))
                    ->orWhereHas('reporter', fn ($reporter) => $reporter->where('name', 'like', '%'.$term.'%')->orWhere('email', 'like', '%'.$term.'%')));
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('dashboard.job-reports', compact('reports'));
    }

    public function update(Request $request, JobReport $report)
    {
        $data = $request->validate(['status' => 'required|in:reviewed,dismissed']);
        $report->update(['status' => $data['status'], 'reviewed_at' => now()]);

        return back()->with('success', __('Job report updated.'));
    }
}
