<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class AdminCompanyController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:120',
            'type' => 'nullable|in:'.implode(',', Company::TYPES),
            'status' => 'nullable|in:verified,unverified',
        ]);

        $query = Company::query()
            ->with('owner:id,name,email')
            ->withCount([
                'jobs',
                'jobs as published_jobs_count' => fn ($q) => $q->where('status', 'published'),
            ]);

        if (! empty($filters['q'])) {
            $term = '%'.$filters['q'].'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhereHas('owner', fn ($o) => $o->where('name', 'like', $term)->orWhere('email', 'like', $term));
            });
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['status'])) {
            $filters['status'] === 'verified'
                ? $query->whereNotNull('phone_verified_at')
                : $query->whereNull('phone_verified_at');
        }

        $companies = $query->latest()->paginate(25)->withQueryString();

        $counts = [
            'all' => Company::count(),
            'government' => Company::where('type', 'government')->count(),
            'private' => Company::where('type', 'private')->count(),
            'unverified' => Company::whereNull('phone_verified_at')->count(),
        ];

        return view('dashboard.companies', compact('companies', 'counts'));
    }
}
