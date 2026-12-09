<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobCategory;
use App\Models\JobSearchHistory;
use App\Models\Location;
use App\Http\Requests\JobSearchRequest;
use App\Models\Advertisement;
use App\Models\Article;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\JobDuplicateDetector;
use App\Services\JobPublisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class JobController extends Controller
{
    public function home()
    {
        $logoRelations = ['company:id,type,logo_path,updated_at', 'employer:id,role,company_logo_path'];
        $jobs = Job::published()->with($logoRelations)->latest()->take(8)->get();
        $featured = Job::published()->with($logoRelations)->where('featured', true)->latest()->take(8)->get();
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
        // Hiring companies = distinct companies behind the currently published jobs.
        // Jobs posted under a company record count by company_id; older jobs by company name.
        $companyCount = Job::published()
            ->get(['company_id', 'company_name'])
            ->map(fn ($job) => $job->company_id
                ? 'id:'.$job->company_id
                : 'name:'.Str::lower(trim((string) $job->company_name)))
            ->reject(fn ($key) => $key === 'name:')
            ->unique()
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
            [__('Companies'), route('companies.index'), $companyCount, false],
        ];
        $locations = Location::whereNull('parent_id')->orderBy('name')->pluck('name');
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

        $latestUpdates = \App\Models\JobUpdate::query()
            ->with('job:id,title,slug,company_name')
            ->whereHas('job', fn ($q) => $q->where('status', 'published'))
            ->latest()
            ->take(6)
            ->get();

        $homeTopAds = Advertisement::activeAt('home_top')->orderBy('id')->take(1)->get();
        $homeInlineAds = Advertisement::activeAt('home_inline')->orderBy('id')->take(2)->get();
        $settings = SiteSetting::current();

        return view('home', compact('jobs', 'featured', 'savedJobIds', 'categories', 'categoryCounts', 'companies', 'stats', 'homeTopAds', 'homeInlineAds', 'settings', 'quickLinks', 'divisionCounts', 'locations', 'closingSoon', 'todayDeadlineJobs', 'articles', 'latestUpdates'));
    }

    public function index(JobSearchRequest $request)
    {
        $filters = $request->validated();
        $query = Job::published()->filterSearch($filters);

        match ($filters['sort'] ?? 'featured') {
            'latest' => $query->latest(),
            'oldest' => $query->oldest(),
            'updated' => $query->orderByDesc('updated_at'),
            'deadline' => $query->orderBy('deadline')->orderByDesc('featured'),
            default => $query->orderByDesc('featured')->latest(),
        };

        $jobs = $query->paginate(20)->withQueryString();
        $savedJobIds = [];
        if ($request->user()?->role === 'job_seeker') {
            $savedJobIds = $request->user()->savedJobs()
                ->whereIn('jobs.id', $jobs->getCollection()->modelKeys())
                ->pluck('jobs.id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }
        $categories = JobCategory::whereNull('parent_id')->orderBy('name')->pluck('name');
        $subcategories = JobCategory::whereNotNull('parent_id')->orderBy('name')->pluck('name');
        $jobInlineAds = Advertisement::activeAt('jobs_inline')->orderBy('id')->take(1)->get();
        $categoryCounts = Job::published()
            ->selectRaw('category, count(*) as jobs_count')
            ->groupBy('category')
            ->pluck('jobs_count', 'category');
        $locations = Location::whereNull('parent_id')->orderBy('name')->pluck('name');
        $jobs->getCollection()->loadMissing('company:id,type,logo_path,updated_at', 'employer:id,role,company_logo_path', 'latestUpdate');

        $searchHistory = collect();
        if ($request->user()?->role === 'job_seeker') {
            JobSearchHistory::rememberForUser($request->user(), $filters, 'active');
            $searchHistory = $request->user()->jobSearchHistories()->latest('searched_at')->orderByDesc('id')->limit(5)->get();
        }

        return view('jobs.index', compact('jobs', 'categories', 'subcategories', 'jobInlineAds', 'savedJobIds', 'categoryCounts', 'locations', 'searchHistory', 'filters') + ['showSectorRibbon' => \App\Models\SiteSetting::flag('show_sector_ribbon')]);
    }

    public function suggestions(Request $request)
    {
        $validated = $request->validate(['q' => 'required|string|min:2|max:80']);
        $term = trim($validated['q']);
        if (mb_strlen($term) < 2) {
            return response()->json(['suggestions' => []]);
        }

        $like = '%'.$term.'%';
        $jobs = Job::published()
            ->where(function ($query) use ($like) {
                $query->where('title', 'like', $like)
                    ->orWhere('company_name', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('subcategory', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('district', 'like', $like)
                    ->orWhere('upazila', 'like', $like);
            })
            ->select(['title', 'company_name', 'category', 'subcategory', 'location', 'district', 'upazila'])
            ->latest()
            ->limit(30)
            ->get();

        $suggestions = $jobs->flatMap(fn (Job $job) => collect([
            ['value' => $job->title, 'type' => __('Job title')],
            ['value' => $job->company_name, 'type' => __('Company')],
            ['value' => $job->subcategory ?: $job->category, 'type' => __('Category')],
            ['value' => $job->upazila ?: $job->district ?: $job->location, 'type' => __('Location')],
        ])->filter(fn (array $suggestion) => filled($suggestion['value'])
            && str_contains(mb_strtolower($suggestion['value']), mb_strtolower($term))))
            ->unique(fn (array $suggestion) => mb_strtolower($suggestion['value']))
            ->take(8)
            ->values();

        return response()->json(['suggestions' => $suggestions]);
    }

    public function show(Request $request, Job $job)
    {
        abort_unless(
            in_array($job->status, ['published', 'expired'], true)
                && (! $job->scheduled_at || $job->scheduled_at->lte(now())),
            404
        );

        $hasReported = false;
        if ($request->user()?->role === 'job_seeker') {
            $request->user()->jobViews()->updateOrCreate(
                ['job_id' => $job->id],
                ['viewed_at' => now()],
            );
            $recentViewIds = $request->user()->jobViews()->latest('viewed_at')->orderByDesc('id')->limit(20)->pluck('id');
            $request->user()->jobViews()->whereNotIn('id', $recentViewIds)->delete();
            $hasReported = $job->reports()->where('user_id', $request->user()->id)->exists();
        }

        // For the "switch to another job" bar and the related-jobs strip.
        $related = Job::published()
            ->where('id', '!=', $job->id)
            ->where('category', $job->category)
            ->orderByDesc('featured')
            ->orderBy('deadline')
            ->take(12)
            ->get();
        $categoryCounts = Job::published()
            ->selectRaw('category, count(*) as jobs_count')
            ->groupBy('category')
            ->pluck('jobs_count', 'category');
        $categories = JobCategory::whereNull('parent_id')->orderBy('name')->pluck('name');
        $locations = Location::whereNull('parent_id')->orderBy('name')->pluck('name');

        $isArchived = $job->status === 'expired' || $job->application_status === 'closed';

        return view('jobs.show', compact('job', 'related', 'categoryCounts', 'categories', 'locations', 'isArchived', 'hasReported'));
    }

    /** Serves the uploaded original circular for published and archived listings. */
    public function circular(Request $request, Job $job)
    {
        $canManage = $request->user()
            && ($request->user()->role === 'admin' || (int) $job->employer_id === (int) $request->user()->id);
        abort_unless(
            $job->circular_file_path
                && Storage::disk('local')->exists($job->circular_file_path)
                && ($canManage || (
                    in_array($job->status, ['published', 'expired'], true)
                    && (! $job->scheduled_at || $job->scheduled_at->lte(now()))
                )),
            404
        );

        // Slug of a Bangla title can be empty; fall back to the job id.
        $name = (Str::slug($job->title) ?: 'job-'.$job->id).'-circular.'.pathinfo($job->circular_file_path, PATHINFO_EXTENSION);

        if ($request->boolean('download')) {
            return Storage::disk('local')->download($job->circular_file_path, $name);
        }

        $extension = strtolower(pathinfo($job->circular_file_path, PATHINFO_EXTENSION));
        $mimeType = match ($extension) {
            'pdf' => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'application/octet-stream',
        };

        return Storage::disk('local')->response(
            $job->circular_file_path,
            $name,
            [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=3600',
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline'
        );
    }

    public function create()
    {
        $categories = JobCategory::query()->whereNull('parent_id')->with('children')->orderBy('name')->get();
        $locations = Location::query()->whereNull('parent_id')->with('children.children')->orderBy('name')->get();

        return view('jobs.create', [
            'job' => new Job(),
            'categories' => $categories,
            'categorySubcategories' => $categories->mapWithKeys(fn ($category) => [
                $category->name => $category->children->pluck('name')->values(),
            ]),
            'locations' => $locations,
            'locationHierarchy' => $locations->mapWithKeys(fn ($location) => [
                $location->name => $location->children->map(fn ($district) => [
                    'name' => $district->name,
                    'upazilas' => $district->children->pluck('name')->values(),
                ])->values(),
            ]),
        ]);
    }

    public function store(Request $request, JobPublisher $publisher, JobDuplicateDetector $duplicateDetector)
    {
        $data = $this->validatedJobFields($request);
        $data = $this->handleCircularFile($request, $data);
        $data['employer_id'] = $request->user()->id;
        if ($request->user()->role === 'admin') {
            $data['status'] = $request->validate([
                'status' => ['nullable', 'in:draft,pending,published,rejected'],
            ])['status'] ?? 'published';
        } else {
            $submissionStatus = $request->validate([
                'submission_status' => ['nullable', 'in:draft,pending'],
            ])['submission_status'] ?? 'pending';
            $data['status'] = $submissionStatus;
        }
        $duplicate = $duplicateDetector->find(
            $data['employer_id'],
            $data['title'],
            collect([$data['location'], $data['district'] ?? null, $data['upazila'] ?? null])->filter()->implode(', ')
        );
        $data['possible_duplicate'] = (bool) $duplicate;
        $data['duplicate_of_job_id'] = $duplicate?->id;

        $job = Job::create($data);
        $publisher->notifyIfReady($job);

        $message = match ($job->status) {
            'draft' => __('Job draft saved.'),
            'published' => $job->scheduled_at?->isFuture()
                ? __('Job scheduled for publication.')
                : __('Job published successfully.'),
            default => __('Your job has been submitted and will be published after approval.'),
        };

        return redirect()->route('dashboard')->with('success', $message);
    }

    public function edit(Request $request, Job $job)
    {
        $this->authorizeManagement($request, $job);
        $categories = JobCategory::query()->whereNull('parent_id')->with('children')->orderBy('name')->get();
        $locations = Location::query()->whereNull('parent_id')->with('children.children')->orderBy('name')->get();

        return view('jobs.edit', [
            'job' => $job,
            'categories' => $categories,
            'categorySubcategories' => $categories->mapWithKeys(fn ($category) => [
                $category->name => $category->children->pluck('name')->values(),
            ]),
            'locations' => $locations,
            'locationHierarchy' => $locations->mapWithKeys(fn ($location) => [
                $location->name => $location->children->map(fn ($district) => [
                    'name' => $district->name,
                    'upazilas' => $district->children->pluck('name')->values(),
                ])->values(),
            ]),
        ]);
    }

    public function update(Request $request, Job $job, JobPublisher $publisher, JobDuplicateDetector $duplicateDetector)
    {
        $this->authorizeManagement($request, $job);
        $wasPublished = $job->status === 'published';
        $data = $this->validatedJobFields($request);
        $data = $this->handleCircularFile($request, $data, $job);

        if ($job->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(6));
        }

        if ($request->user()->role === 'admin') {
            $data['status'] = $request->validate([
                'status' => 'required|in:draft,pending,published,rejected',
            ])['status'];
        } else {
            $data['status'] = $request->validate([
                'submission_status' => ['nullable', 'in:draft,pending'],
            ])['submission_status'] ?? 'pending';
        }

        $duplicate = $duplicateDetector->find(
            (int) $job->employer_id,
            $data['title'],
            collect([$data['location'], $data['district'] ?? null, $data['upazila'] ?? null])->filter()->implode(', '),
            $job->id
        );
        $data['possible_duplicate'] = (bool) $duplicate;
        $data['duplicate_of_job_id'] = $duplicate?->id;
        if ($data['status'] !== 'published' && $wasPublished) {
            $data['publication_notice_sent_at'] = null;
        } elseif (! $wasPublished && $data['status'] === 'published') {
            $data['publication_notice_sent_at'] = null;
        }

        $job->update($data);
        $publisher->notifyIfReady($job);

        $message = $request->user()->role === 'admin'
            ? ($job->scheduled_at?->isFuture() ? __('Job schedule updated.') : __('Job updated successfully.'))
            : ($job->status === 'draft' ? __('Job draft saved.') : __('The job was updated and resubmitted for approval.'));

        return redirect()->route('dashboard')->with('success', $message);
    }

    public function destroy(Request $request, Job $job)
    {
        $this->authorizeManagement($request, $job);
        $file = $job->circular_file_path;
        $job->delete();
        if ($file) {
            Storage::disk('local')->delete($file);
        }

        return redirect()->route('dashboard')->with('success', __('Job deleted successfully.'));
    }

    public function renew(Request $request, Job $job, JobPublisher $publisher)
    {
        $this->authorizeManagement($request, $job);
        abort_unless(in_array($job->status, ['published', 'expired'], true), 422);

        $deadlineBase = $job->deadline_at && $job->deadline_at->isFuture()
            ? $job->deadline->copy()
            : today();
        $isExpired = $job->status === 'expired' || $job->deadline_at?->isPast();
        $status = $request->user()->role === 'admin' || ! $isExpired ? 'published' : 'pending';

        $job->forceFill([
            'deadline' => $deadlineBase->addDays(30)->toDateString(),
            'status' => $status,
            'scheduled_at' => null,
            'publication_notice_sent_at' => $isExpired ? null : $job->publication_notice_sent_at,
            'deadline_reminder_sent_at' => null,
        ])->save();
        if ($isExpired) {
            $publisher->notifyIfReady($job);
        }

        return back()->with('success', $status === 'published'
            ? __('The job was renewed for 30 days.')
            : __('The job was renewed and submitted for approval.'));
    }

    private function validatedJobFields(Request $request): array
    {
        $categoryId = JobCategory::query()
            ->whereNull('parent_id')
            ->where('name', $request->input('category'))
            ->value('id');
        $locationId = Location::query()
            ->whereNull('parent_id')
            ->whereIn('level', ['division', 'other'])
            ->where('name', $request->input('location'))
            ->value('id');
        $districtId = $locationId && $request->filled('district')
            ? Location::query()
                ->where('parent_id', $locationId)
                ->where('level', 'district')
                ->where('name', $request->input('district'))
                ->value('id')
            : null;

        $data = $request->validate([
            'company_id' => 'required|integer',
            'title' => 'required|string|max:180',
            'category' => [
                'required',
                'string',
                Rule::exists('job_categories', 'name')->where(fn ($query) => $query->whereNull('parent_id')),
            ],
            'subcategory' => [
                'nullable',
                'string',
                'max:100',
                Rule::exists('job_categories', 'name')->where(fn ($query) => $query->where('parent_id', $categoryId ?? 0)),
            ],
            'job_type' => 'required|in:Full-time,Part-time,Contract,Internship,Remote',
            'location' => [
                'required',
                'string',
                Rule::exists('locations', 'name')->where(fn ($query) => $query->whereNull('parent_id')->whereIn('level', ['division', 'other'])),
            ],
            'district' => [
                'nullable',
                'string',
                'max:160',
                'required_with:upazila',
                Rule::exists('locations', 'name')->where(fn ($query) => $query->where('parent_id', $locationId ?? 0)->where('level', 'district')),
            ],
            'upazila' => [
                'nullable',
                'string',
                'max:160',
                Rule::exists('locations', 'name')->where(fn ($query) => $query->where('parent_id', $districtId ?? 0)->where('level', 'upazila')),
            ],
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
            'scheduled_at' => 'nullable|date',
            // Official circular details (mainly government jobs) — all optional.
            'circular_no' => 'nullable|string|max:191',
            'application_start_at' => 'nullable|date',
            'deadline_time' => 'nullable|date_format:H:i',
            'apply_url' => 'nullable|url:http,https|max:500',
            'source_url' => 'nullable|url:http,https|max:500',
            'age_limit' => 'nullable|string|max:191',
            'application_fee' => 'nullable|string|max:191',
            'posts' => 'nullable|array|max:100',
            'posts.*.title' => 'nullable|string|max:180',
            'posts.*.vacancies' => 'nullable|integer|min:1|max:100000',
            'posts.*.salary' => 'nullable|string|max:120',
            'posts.*.qualification' => 'nullable|string|max:1000',
            'circular_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'remove_circular_file' => 'nullable|boolean',
            'featured' => 'sometimes|boolean',
            'urgent' => 'sometimes|boolean',
            'verified' => 'sometimes|boolean',
        ]);

        if ($request->user()->role === 'admin') {
            foreach (['featured', 'urgent', 'verified'] as $flag) {
                $data[$flag] = $request->boolean($flag);
            }
        } else {
            unset($data['featured'], $data['urgent'], $data['verified']);
        }

        // Keep only filled post rows; a row needs at least a title.
        $posts = collect($data['posts'] ?? [])
            ->map(fn ($post) => array_map(fn ($v) => is_string($v) ? trim($v) : $v, array_merge(
                ['title' => null, 'vacancies' => null, 'salary' => null, 'qualification' => null],
                array_intersect_key((array) $post, array_flip(['title', 'vacancies', 'salary', 'qualification']))
            )))
            ->filter(fn ($post) => filled($post['title']))
            ->map(fn ($post) => [
                'title' => $post['title'],
                'vacancies' => filled($post['vacancies']) ? (int) $post['vacancies'] : null,
                'salary' => $post['salary'] ?: null,
                'qualification' => $post['qualification'] ?: null,
            ])
            ->values();
        $data['posts'] = $posts->isEmpty() ? null : $posts->all();

        // With a post list, the total vacancies default to the sum of the posts.
        if ($posts->isNotEmpty() && blank($data['vacancies'] ?? null)) {
            $sum = $posts->sum(fn ($post) => (int) $post['vacancies']);
            $data['vacancies'] = $sum > 0 ? $sum : null;
        }

        if (! empty($data['application_start_at']) && \Illuminate\Support\Carbon::parse($data['application_start_at'])->toDateString() > $data['deadline']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'application_start_at' => __('The application start date must be on or before the deadline.'),
            ]);
        }

        if (! empty($data['scheduled_at'])) {
            $deadlineAt = \Illuminate\Support\Carbon::parse($data['deadline'])->endOfDay();
            if (! empty($data['deadline_time'])) {
                $deadlineAt->setTimeFromTimeString($data['deadline_time']);
            }
            if (\Illuminate\Support\Carbon::parse($data['scheduled_at'])->gt($deadlineAt)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'scheduled_at' => __('The scheduled publishing time must be before the application deadline.'),
                ]);
            }
        }

        unset($data['circular_file'], $data['remove_circular_file']);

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

    /** Stores, replaces or removes the uploaded original circular. */
    private function handleCircularFile(Request $request, array $data, ?Job $job = null): array
    {
        $old = $job?->circular_file_path;

        if ($request->hasFile('circular_file')) {
            $data['circular_file_path'] = $request->file('circular_file')->store('circulars', 'local');
        } elseif ($request->boolean('remove_circular_file')) {
            $data['circular_file_path'] = null;
        }

        if ($old && array_key_exists('circular_file_path', $data) && $data['circular_file_path'] !== $old) {
            Storage::disk('local')->delete($old);
        }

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