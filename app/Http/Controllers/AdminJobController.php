<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class AdminJobController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:draft,pending,published,rejected,expired'],
            'featured' => ['sometimes', 'boolean'],
            'possible_duplicate' => ['sometimes', 'boolean'],
        ]);
        $jobs = Job::filterAdminListing($filters)->with([
            'company:id,type,logo_path,updated_at',
            'employer:id,role,company_logo_path',
        ])->latest()->paginate(30)->withQueryString();

        return view('dashboard.jobs.index', compact('jobs'));
    }
}
