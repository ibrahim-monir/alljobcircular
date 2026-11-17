<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['q' => 'nullable|string|max:120']);
        $query = User::where('role', 'employer')
            ->where('is_active', true)
            ->whereHas('jobs', fn ($query) => $query->published())
            ->withCount(['jobs as published_jobs_count' => fn ($query) => $query->published()]);

        if (! empty($filters['q'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('company_name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('name', 'like', '%'.$filters['q'].'%');
            });
        }

        $companies = $query->orderBy('company_name')->paginate(12)->withQueryString();

        return view('companies.index', compact('companies'));
    }

    public function show(Request $request, User $user)
    {
        abort_unless($user->role === 'employer' && $user->is_active, 404);

        $jobs = $user->jobs()->published()->latest()->paginate(12);
        $savedJobIds = [];
        if ($request->user()?->role === 'job_seeker') {
            $savedJobIds = $request->user()->savedJobs()
                ->whereIn('jobs.id', $jobs->getCollection()->modelKeys())
                ->pluck('jobs.id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        return view('companies.show', compact('user', 'jobs', 'savedJobIds'));
    }
}
