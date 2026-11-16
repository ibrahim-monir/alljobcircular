<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Location;
use Illuminate\Http\Request;

class AdminCatalogController extends Controller
{
    public function index()
    {
        $categories = JobCategory::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('dashboard.catalog', compact('categories', 'locations'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100|unique:job_categories,name']);
        JobCategory::create($data);

        return back()->with('success', __('Job category added.'));
    }

    public function deleteCategory(JobCategory $category)
    {
        if (Job::where('category', $category->name)->exists()) {
            return back()->withErrors(['category' => 'This category is assigned to jobs and cannot be deleted.']);
        }

        $category->delete();

        return back()->with('success', __('Job category deleted.'));
    }

    public function storeLocation(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:160|unique:locations,name']);
        Location::create($data);

        return back()->with('success', __('Job location added.'));
    }

    public function deleteLocation(Location $location)
    {
        if (Job::where('location', $location->name)->exists()) {
            return back()->withErrors(['location' => 'This location is assigned to jobs and cannot be deleted.']);
        }

        $location->delete();

        return back()->with('success', __('Job location deleted.'));
    }
}
