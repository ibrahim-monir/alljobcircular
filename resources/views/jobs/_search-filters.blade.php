@php
    $filters = $filters ?? request()->query();
    $archiveSearch = $archiveSearch ?? false;
    $suggestionListId = $suggestionListId ?? 'job-filter-suggestions';
    $defaultSort = $archiveSearch ? 'deadline' : 'featured';
@endphp
<form id="{{ $archiveSearch ? 'archive-job-filters' : 'job-filters' }}" method="GET" action="{{ $searchAction ?? route('jobs.index') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
    <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
        <details class="group min-w-0 flex-1">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                <span>
                    <span class="block text-lg font-bold text-slate-900">{{ __('Advanced job search') }}</span>
                    <span class="block text-sm text-slate-500">{{ __('Combine filters to narrow down matching listings.') }}</span>
                </span>
                <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-5 w-5 shrink-0 text-slate-500 transition-transform group-open:rotate-180"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </summary>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <label class="text-sm font-medium text-slate-700 sm:col-span-2">
            {{ __('Job title or keyword') }}
            <input name="q" value="{{ $filters['q'] ?? '' }}" list="{{ $suggestionListId }}" data-job-suggestion-list="{{ $suggestionListId }}" data-suggestions-url="{{ route('jobs.suggestions') }}" autocomplete="off" placeholder="{{ __('Title, skill, or keyword') }}" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            <datalist id="{{ $suggestionListId }}"></datalist>
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Company') }}
            <input name="company" value="{{ $filters['company'] ?? '' }}" placeholder="{{ __('Search company name') }}" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Location') }}
            <input name="location" value="{{ $filters['location'] ?? '' }}" list="job-location-suggestions" placeholder="{{ __('Division, district, or upazila') }}" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            <datalist id="job-location-suggestions">@foreach($locations as $location)<option value="{{ $location }}">@endforeach</datalist>
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Category') }}
            <select name="category" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="">{{ __('All categories') }}</option>
                @foreach($categories as $category)<option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>@endforeach
            </select>
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Subcategory') }}
            <select name="subcategory" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="">{{ __('All subcategories') }}</option>
                @foreach($subcategories as $subcategory)<option value="{{ $subcategory }}" @selected(($filters['subcategory'] ?? '') === $subcategory)>{{ $subcategory }}</option>@endforeach
            </select>
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Government / Private') }}
            <select name="sector" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="">{{ __('Any sector') }}</option>
                <option value="government" @selected(($filters['sector'] ?? '') === 'government')>{{ __('Government') }}</option>
                <option value="private" @selected(($filters['sector'] ?? '') === 'private')>{{ __('Private') }}</option>
            </select>
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Job type') }}
            <select name="type" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="">{{ __('All Job Types') }}</option>
                @foreach(['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'] as $type)<option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ __($type) }}</option>@endforeach
            </select>
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Minimum salary (BDT)') }}
            <input name="min_salary" type="number" min="0" step="1" value="{{ $filters['min_salary'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Maximum salary (BDT)') }}
            <input name="max_salary" type="number" min="0" step="1" value="{{ $filters['max_salary'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Experience level') }}
            <input name="experience" value="{{ $filters['experience'] ?? '' }}" placeholder="{{ __('e.g. Entry level, 2 years') }}" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Education qualification') }}
            <input name="education" value="{{ $filters['education'] ?? '' }}" placeholder="{{ __('e.g. Bachelor, HSC') }}" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Posted within') }}
            <select name="posted_within" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="">{{ __('Any posting date') }}</option>
                @foreach([1 => __('Last 24 hours'), 7 => __('Last 7 days'), 30 => __('Last 30 days'), 90 => __('Last 90 days')] as $days => $label)<option value="{{ $days }}" @selected((string) ($filters['posted_within'] ?? '') === (string) $days)>{{ $label }}</option>@endforeach
            </select>
        </label>
        @unless($archiveSearch)
            <label class="text-sm font-medium text-slate-700">
                {{ __('Deadline') }}
                <select name="deadline_within" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    <option value="">{{ __('Any deadline') }}</option>
                    @foreach([1 => __('Closing in 1 day'), 7 => __('Closing in 7 days'), 30 => __('Closing in 30 days')] as $days => $label)<option value="{{ $days }}" @selected((string) ($filters['deadline_within'] ?? '') === (string) $days)>{{ $label }}</option>@endforeach
                </select>
            </label>
        @endunless
        <label class="text-sm font-medium text-slate-700">
            {{ __('Deadline from') }}
            <input name="deadline_from" type="date" value="{{ $filters['deadline_from'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Deadline to') }}
            <input name="deadline_to" type="date" value="{{ $filters['deadline_to'] ?? '' }}" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
        </label>
        <label class="text-sm font-medium text-slate-700">
            {{ __('Sort by') }}
            <select name="sort" class="mt-1 w-full rounded-lg border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="featured" @selected(($filters['sort'] ?? $defaultSort) === 'featured')>{{ __('Featured first') }}</option>
                <option value="latest" @selected(($filters['sort'] ?? '') === 'latest')>{{ __('Newest jobs') }}</option>
                <option value="updated" @selected(($filters['sort'] ?? '') === 'updated')>{{ __('Recently updated jobs') }}</option>
                <option value="oldest" @selected(($filters['sort'] ?? '') === 'oldest')>{{ __('Oldest jobs') }}</option>
                <option value="deadline" @selected(($filters['sort'] ?? $defaultSort) === 'deadline')>{{ $archiveSearch ? __('Recently expired') : __('Deadline approaching') }}</option>
            </select>
        </label>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                <button class="rounded-lg bg-blue-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-900">{{ __('Search jobs') }}</button>
            </div>
        </details>
        <a href="{{ $searchAction ?? route('jobs.index') }}" class="shrink-0 text-sm font-semibold text-blue-700 hover:underline">{{ __('Clear filters') }}</a>
    </div>
</form>
