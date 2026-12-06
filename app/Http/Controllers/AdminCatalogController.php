<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCatalogController extends Controller
{
    public function index()
    {
        $categories = JobCategory::query()
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('name')
            ->get();
        $locations = Location::query()
            ->whereNull('parent_id')
            ->with('children.children')
            ->orderBy('name')
            ->get();
        $locationParents = Location::query()
            ->whereIn('level', ['division', 'district'])
            ->with('parent')
            ->orderBy('level')
            ->orderBy('name')
            ->get();

        return view('dashboard.catalog', compact('categories', 'locations', 'locationParents'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('job_categories', 'name')->where(function ($query) use ($request) {
                    return $request->filled('parent_id')
                        ? $query->where('parent_id', $request->input('parent_id'))
                        : $query->whereNull('parent_id');
                }),
            ],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('job_categories', 'id')->where(fn ($query) => $query->whereNull('parent_id')),
            ],
        ]);
        JobCategory::create($data);

        return back()->with('success', __('Job category or subcategory added.'));
    }

    public function deleteCategory(JobCategory $category)
    {
        if ($category->children()->exists()) {
            return back()->withErrors(['category' => __('Delete this category’s subcategories first.')]);
        }

        $jobField = $category->parent_id ? 'subcategory' : 'category';
        if (Job::where($jobField, $category->name)->exists()) {
            return back()->withErrors(['category' => 'This category is assigned to jobs and cannot be deleted.']);
        }

        $category->delete();

        return back()->with('success', __('Job category deleted.'));
    }

    public function storeLocation(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:160',
                Rule::unique('locations', 'name')->where(function ($query) use ($request) {
                    return $request->filled('parent_id')
                        ? $query->where('parent_id', $request->input('parent_id'))
                        : $query->whereNull('parent_id');
                }),
            ],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('locations', 'id')->where(fn ($query) => $query->whereIn('level', ['division', 'district'])),
            ],
        ]);
        $parent = isset($data['parent_id']) ? Location::findOrFail($data['parent_id']) : null;
        $level = match ($parent?->level) {
            'division' => 'district',
            'district' => 'upazila',
            default => strtolower($data['name']) === 'remote' ? 'other' : 'division',
        };
        Location::create($data + ['level' => $level]);

        return back()->with('success', __('Job location detail added.'));
    }

    public function deleteLocation(Location $location)
    {
        if ($location->children()->exists()) {
            return back()->withErrors(['location' => __('Delete this location’s child areas first.')]);
        }

        $jobField = match ($location->level) {
            'district' => 'district',
            'upazila' => 'upazila',
            default => 'location',
        };
        if (Job::where($jobField, $location->name)->exists()) {
            return back()->withErrors(['location' => 'This location is assigned to jobs and cannot be deleted.']);
        }

        $location->delete();

        return back()->with('success', __('Job location deleted.'));
    }
}
