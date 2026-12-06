<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobSearchRequest;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\JobSearchHistory;
use App\Models\Location;

class JobArchiveController extends Controller
{
    public function index(JobSearchRequest $request)
    {
        $filters = $request->validated();
        $query = Job::query()
            ->whereIn('status', ['published', 'expired'])
            ->where(fn ($query) => $query->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now()))
            ->where(function ($query) {
                $query->where('status', 'expired')
                    ->orWhere(function ($query) {
                        $query->whereDate('deadline', '<', today())
                            ->orWhere(function ($query) {
                                $query->whereDate('deadline', today())
                                    ->whereNotNull('deadline_time')
                                    ->whereTime('deadline_time', '<=', now()->format('H:i:s'));
                            });
                    });
            })
            ->filterSearch($filters);

        match ($filters['sort'] ?? 'deadline') {
            'latest' => $query->latest(),
            'updated' => $query->orderByDesc('updated_at'),
            'oldest' => $query->oldest(),
            'deadline' => $query->latest('deadline'),
            default => $query->orderByDesc('featured')->latest('deadline'),
        };

        $jobs = $query
            ->with(['company:id,type,logo_path,updated_at', 'employer:id,role,company_logo_path', 'latestUpdate'])
            ->paginate(20)
            ->withQueryString();
        $categories = JobCategory::whereNull('parent_id')->orderBy('name')->pluck('name');
        $subcategories = JobCategory::whereNotNull('parent_id')->orderBy('name')->pluck('name');
        $locations = Location::whereNull('parent_id')->orderBy('name')->pluck('name');
        $searchHistory = collect();
        if ($request->user()?->role === 'job_seeker') {
            JobSearchHistory::rememberForUser($request->user(), $filters, 'archive');
            $searchHistory = $request->user()->jobSearchHistories()->latest('searched_at')->orderByDesc('id')->limit(5)->get();
        }

        return view('jobs.archive', compact('jobs', 'categories', 'subcategories', 'locations', 'filters', 'searchHistory'));
    }
}
