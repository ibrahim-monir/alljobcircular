<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Location;
use App\Models\Advertisement;
use App\Models\Article;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobController extends Controller
{
    public function home()
    {
        $jobs = Job::published()->latest()->take(8)->get();
        $featured = Job::published()->where('featured', true)->latest()->take(8)->get();
        $savedJobIds = [];
        if (auth()->check() && auth()->user()->role === 'job_seeker') {
            $listedJobIds = $jobs->modelKeys();
            $listedJobIds = array_values(array_unique(array_merge($listedJobIds, $featured->modelKeys())));
            $savedJobIds = auth()->user()->savedJobs()
                ->whereIn('jobs.id', $listedJobIds)
                ->pluck('jobs.id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }
        $categoryCounts = Job::published()
            ->selectRaw('category, count(*) as jobs_count')
            ->groupBy('category')
            ->orderBy('category')
            ->get();
        $categories = $categoryCounts->pluck('category');
        $companies = User::where('role', 'employer')
            ->where('is_active', true)
            ->whereHas('jobs', fn ($query) => $query->published())
            ->withCount(['jobs as published_jobs_count' => fn ($query) => $query->published()])
            ->orderByDesc('published_jobs_count')
            ->take(6)
            ->get();
        $companyCount = User::where('role', 'employer')
            ->where('is_active', true)
            ->whereHas('jobs', fn ($query) => $query->published())
            ->count();
        $stats = [
            [Job::published()->count(), __('Active jobs')],
            [$companyCount, __('Hiring companies')],
            [(int) Job::published()->sum('vacancies'), __('Vacancies')],
            [Job::published()->where('created_at', '>=', now()->subDays(7))->count(), __('Jobs posted in the last 7 days')],
        ];
        $categoryTotals = $categoryCounts->pluck('jobs_count', 'category');
        $typeTotals = Job::published()
            ->selectRaw('job_type, count(*) as jobs_count')
            ->groupBy('job_type')
            ->pluck('jobs_count', 'job_type');
        $divisions = ['Dhaka', 'Chattogram', 'Khulna', 'Rajshahi', 'Sylhet', 'Barishal', 'Rangpur', 'Mymensingh'];
        $divisionCounts = collect($divisions)->mapWithKeys(fn ($division) => [
            $division => Job::published()->where('location', 'like', '%'.$division.'%')->count(),
        ]);
        $quickLinks = [
            [__('Government Jobs'), route('jobs.index', ['category' => 'Government']), (int) ($categoryTotals['Government'] ?? 0), false],
            [__('Private Jobs'), route('jobs.index', ['category' => 'Private']), (int) ($categoryTotals['Private'] ?? 0), false],
            [__('New jobs today'), route('jobs.index', ['posted_within' => 1, 'sort' => 'latest']), Job::published()->where('created_at', '>=', now()->subDay())->count(), true],
            [__('Deadline tomorrow'), route('jobs.index', ['deadline_within' => 1, 'sort' => 'deadline']), Job::published()->whereDate('deadline', '<=', now()->addDay()->toDateString())->count(), false],
            [__('NGO Jobs'), route('jobs.index', ['category' => 'NGO']), (int) ($categoryTotals['NGO'] ?? 0), false],
            [__('Internship'), route('jobs.index', ['type' => 'Internship']), (int) ($typeTotals['Internship'] ?? 0), false],
            [__('Part-time'), route('jobs.index', ['type' => 'Part-time']), (int) ($typeTotals['Part-time'] ?? 0), false],
            [__('Contract'), route('jobs.index', ['type' => 'Contract']), (int) ($typeTotals['Contract'] ?? 0), false],
            [__('Employer list'), route('companies.index'), $companyCount, false],
        ];
        $locations = Location::orderBy('name')->pluck('name');
        $articles = Article::published()->latest('published_at')->take(3)->get();
        $closingSoon = Job::published()
            ->whereDate('deadline', '<=', now()->addDays(7)->toDateString())
            ->orderBy('deadline')
            ->orderByDesc('featured')
            ->take(15)
            ->get();

        $todayDeadlineJobs = Job::published()
            ->whereDate('deadline', now()->toDateString())
            ->orderByDesc('featured')
            ->latest()
            ->take(15)
            ->get();

        $homeTopAds = Advertisement::activeAt('home_top')->orderBy('id')->take(1)->get();
        $homeInlineAds = Advertisement::activeAt('home_inline')->orderBy('id')->take(2)->get();
        $settings = SiteSetting::current();

        return view('home', compact('jobs', 'featured', 'savedJobIds', 'categories', 'categoryCounts', 'companies', 'stats', 'homeTopAds', 'homeInlineAds', 'settings', 'quickLinks', 'divisionCounts', 'locations', 'closingSoon', 'todayDeadlineJobs', 'articles'));
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:120',
            'location' => 'nullable|string|max:160',
            'category' => 'nullable|string|max:100',
            'type' => 'nullable|in:Full-time,Part-time,Contract,Internship,Remote',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0',
            'experience' => 'nullable|string|max:120',
            'education' => 'nullable|string|max:120',
            'posted_within' => 'nullable|integer|in:1,7,30,90',
            'deadline_within' => 'nullable|integer|in:1,7,30',
            'sort' => 'nullable|in:latest,oldest,featured,deadline',
        ]);

        if (isset($filters['min_salary'], $filters['max_salary']) && $filters['max_salary'] < $filters['min_salary']) {
            $request->validate(['max_salary' => 'gte:min_salary']);
        }

        $query = Job::published();

        if (! empty($filters['q'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('title', 'like', '%'.$filters['q'].'%')
                    ->orWhere('company_name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('description', 'like', '%'.$filters['q'].'%')
                    ->orWhere('requirements', 'like', '%'.$filters['q'].'%');
            });
        }

        foreach (['location', 'experience', 'education'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, 'like', '%'.$filters[$field].'%');
            }
        }

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['type'])) {
            $query->where('job_type', $filters['type']);
        }

        if (isset($filters['min_salary'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('salary_min', '>=', $filters['min_salary'])
                    ->orWhere('salary_max', '>=', $filters['min_salary']);
            });
        }

        if (isset($filters['max_salary'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('salary_min', '<=', $filters['max_salary'])
                    ->orWhere('salary_max', '<=', $filters['max_salary']);
            });
        }

        if (! empty($filters['posted_within'])) {
            $query->where('created_at', '>=', now()->subDays((int) $filters['posted_within']));
        }

        if (! empty($filters['deadline_within'])) {
            $query->whereDate('deadline', '<=', now()->addDays((int) $filters['deadline_within']));
        }

        match ($filters['sort'] ?? 'featured') {
            'latest' => $query->latest(),
            'oldest' => $query->oldest(),
            'deadline' => $query->orderBy('deadline')->orderByDesc('featured'),
            default => $query->orderByDesc('featured')->latest(),
        };

        $jobs = $query->paginate(12)->withQueryString();
        $savedJobIds = [];
        if ($request->user()?->role === 'job_seeker') {
            $savedJobIds = $request->user()->savedJobs()
                ->whereIn('jobs.id', $jobs->getCollection()->modelKeys())
                ->pluck('jobs.id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }
        $categories = JobCategory::orderBy('name')->pluck('name');
        $jobInlineAds = Advertisement::activeAt('jobs_inline')->orderBy('id')->take(1)->get();

        return view('jobs.index', compact('jobs', 'categories', 'jobInlineAds', 'savedJobIds'));
    }

    public function show(Job $job)
    {
        abort_unless($job->status === 'published' && $job->deadline?->endOfDay()->isFuture(), 404);

        return view('jobs.show', compact('job'));
    }

    public function create()
    {
        return view('jobs.create', [
            'job' => new Job(),
            'categories' => JobCategory::orderBy('name')->pluck('name'),
            'locations' => Location::orderBy('name')->pluck('name'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedJobFields($request);
        $data['employer_id'] = $request->user()->id;
        $data['status'] = $request->user()->role === 'admin' ? 'published' : 'pending';

        Job::create($data);

        return redirect()->route('dashboard')->with('success', __('Your job has been submitted and will be published after approval.'));
    }

    public function edit(Request $request, Job $job)
    {
        $this->authorizeManagement($request, $job);

        return view('jobs.edit', [
            'job' => $job,
            'categories' => JobCategory::orderBy('name')->pluck('name'),
            'locations' => Location::orderBy('name')->pluck('name'),
        ]);
    }

    public function update(Request $request, Job $job)
    {
        $this->authorizeManagement($request, $job);
        $data = $this->validatedJobFields($request);

        if ($job->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(6));
        }

        if ($request->user()->role === 'admin') {
            $data['status'] = $request->validate([
                'status' => 'required|in:draft,pending,published,rejected',
            ])['status'];
        } else {
            $data['status'] = 'pending';
        }

        $job->update($data);

        $message = $request->user()->role === 'admin'
            ? __('Job updated successfully.')
            : __('The job was updated and resubmitted for approval.');

        return redirect()->route('dashboard')->with('success', $message);
    }

    public function destroy(Request $request, Job $job)
    {
        $this->authorizeManagement($request, $job);
        $job->delete();

        return redirect()->route('dashboard')->with('success', __('Job deleted successfully.'));
    }

    private function validatedJobFields(Request $request): array
    {
        $data = $request->validate([
            'company_id' => 'required|integer',
            'title' => 'required|string|max:180',
            'category' => 'required|exists:job_categories,name',
            'job_type' => 'required|in:Full-time,Part-time,Contract,Internship,Remote',
            'location' => 'required|exists:locations,name',
            'salary' => 'nullable|string|max:100',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'vacancies' => 'nullable|integer|min:1|max:100000',
            'education' => 'nullable|string|max:500',
            'experience' => 'nullable|string|max:500',
            'description' => 'required|string|min:30|max:50000',
            'requirements' => 'nullable|string|max:30000',
            'responsibilities' => 'nullable|string|max:30000',
            'benefits' => 'nullable|string|max:10000',
            'application_method' => 'nullable|string|max:500',
            'deadline' => 'required|date|after_or_equal:today',
        ]);

        if (isset($data['salary_min'], $data['salary_max']) && $data['salary_max'] < $data['salary_min']) {
            $request->validate(['salary_max' => 'gte:salary_min']);
        }

        $company = \App\Models\Company::selectableFor($request->user())->find($data['company_id']);
        if (! $company) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'company_id' => __('Please select a company with a verified phone number.'),
            ]);
        }
        $data['company_name'] = $company->name;

        return $data;
    }

    private function authorizeManagement(Request $request, Job $job): void
    {
        abort_unless(
            $request->user()->role === 'admin'
                || ($request->user()->role === 'employer' && $job->employer_id === $request->user()->id),
            403
        );
    }
}