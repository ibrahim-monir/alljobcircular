<form method="POST" action="{{ $job->exists ? route('jobs.update', $job) : route('jobs.store') }}" class="mt-6 grid gap-4 rounded-2xl border bg-white p-6 md:grid-cols-2">
    @csrf
    @if($job->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700 md:col-span-2">
            <p class="font-semibold">{{ __('Please correct the following:') }}</p>
            <ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @php
        $companyOptions = \App\Models\Company::selectableFor(auth()->user())->orderBy('name')->get(['id', 'name']);
        $selectedCompany = (string) old('company_id', $job->company_id);
    @endphp
    <div class="md:col-span-2">
        <label for="company_id" class="text-sm font-semibold">{{ __('Company') }} *</label>
        <div class="mt-1 flex flex-col gap-2 sm:flex-row">
            <select id="company_id" name="company_id" required class="w-full rounded-lg border bg-white p-3">
                <option value="">{{ __('— Select a verified company —') }}</option>
                @foreach($companyOptions as $companyOption)
                    <option value="{{ $companyOption->id }}" @selected($selectedCompany === (string) $companyOption->id)>{{ $companyOption->name }}</option>
                @endforeach
            </select>
            <a href="{{ route('my-companies.create') }}" class="shrink-0 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-center font-semibold text-blue-700 hover:bg-blue-100">+ {{ __('New company') }}</a>
        </div>
        @if($companyOptions->isEmpty())
            <p class="mt-2 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ __('No verified company yet. Create a company and verify its phone number before posting a job.') }}</p>
        @endif
        <p class="mt-1 text-xs text-slate-500">{{ __('Only companies with a verified phone number are listed.') }} <a href="{{ route('my-companies.index') }}" class="font-semibold text-blue-700">{{ __('Manage companies') }}</a></p>
    </div>

    @foreach([
        ['title', 'Job title', true, 'text'],
        ['salary', 'Salary display text (optional)', false, 'text'],
        ['salary_min', 'Minimum salary (BDT)', false, 'number'],
        ['salary_max', 'Maximum salary (BDT)', false, 'number'],
        ['vacancies', 'Number of vacancies', false, 'number'],
        ['education', 'Education', false, 'text'],
        ['experience', 'Experience', false, 'text'],
    ] as [$name, $label, $required, $type])
        <label class="text-sm font-semibold">
            {{ __($label) }}
            <input
                type="{{ $type }}"
                name="{{ $name }}"
                value="{{ old($name, $job->{$name} ?? ($name === 'company_name' ? auth()->user()->company_name : null)) }}"
                @if($required) required @endif
                @if($name === 'vacancies') min="1" max="100000" @endif
                @if(in_array($name, ['salary_min', 'salary_max'], true)) min="0" step="0.01" @endif
                class="mt-1 w-full rounded-lg border p-3"
            >
            @error($name)<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
        </label>
    @endforeach

    <label class="text-sm font-semibold">
        {{ __('Category') }}
        <select name="category" required class="mt-1 w-full rounded-lg border p-3">
            <option value="">{{ __('Select category') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $job->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold">
        {{ __('Location') }}
        <select name="location" required class="mt-1 w-full rounded-lg border p-3">
            <option value="">{{ __('Select location') }}</option>
            @foreach($locations as $location)
                <option value="{{ $location }}" @selected(old('location', $job->location) === $location)>{{ $location }}</option>
            @endforeach
        </select>
        @error('location')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold">
        {{ __('Job Type') }}
        <select name="job_type" required class="mt-1 w-full rounded-lg border p-3">
            <option value="">{{ __('Select job type') }}</option>
            @foreach(['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'] as $type)
                <option value="{{ $type }}" @selected(old('job_type', $job->job_type) === $type)>{{ __($type) }}</option>
            @endforeach
        </select>
        @error('job_type')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold">
        {{ __('Application deadline') }}
        <input type="date" name="deadline" value="{{ old('deadline', $job->deadline?->format('Y-m-d')) }}" min="{{ now()->toDateString() }}" required class="mt-1 w-full rounded-lg border p-3">
        @error('deadline')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    @if($job->exists && auth()->user()->role === 'admin')
        <label class="text-sm font-semibold">
            {{ __('Status') }}
            <select name="status" required class="mt-1 w-full rounded-lg border p-3">
                @foreach(['draft', 'pending', 'published', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $job->status) === $status)>{{ __(ucfirst($status)) }}</option>
                @endforeach
            </select>
        </label>
    @endif

    <label class="text-sm font-semibold md:col-span-2">
        {{ __('Job description') }}
        <textarea name="description" rows="7" required class="mt-1 w-full rounded-lg border p-3">{{ old('description', $job->description) }}</textarea>
        @error('description')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold md:col-span-2">
        {{ __('Required qualifications') }}
        <textarea name="requirements" rows="5" class="mt-1 w-full rounded-lg border p-3">{{ old('requirements', $job->requirements) }}</textarea>
        @error('requirements')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold md:col-span-2">
        {{ __('Job responsibilities') }}
        <textarea name="responsibilities" rows="4" class="mt-1 w-full rounded-lg border p-3">{{ old('responsibilities', $job->responsibilities) }}</textarea>
        @error('responsibilities')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold md:col-span-2">
        {{ __('Benefits') }}
        <textarea name="benefits" rows="4" class="mt-1 w-full rounded-lg border p-3">{{ old('benefits', $job->benefits) }}</textarea>
        @error('benefits')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold md:col-span-2">
        {{ __('Application instructions') }}
        <textarea name="application_method" rows="3" maxlength="500" class="mt-1 w-full rounded-lg border p-3" placeholder="{{ __('Optional instructions for applicants') }}">{{ old('application_method', $job->application_method) }}</textarea>
        @error('application_method')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <div class="flex flex-col-reverse gap-3 md:col-span-2 sm:flex-row sm:justify-end">
        <a href="{{ route('dashboard') }}" class="rounded-lg border px-5 py-3 text-center font-semibold">{{ __('Cancel') }}</a>
        <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ $job->exists ? __('Save Changes') : __('Submit Job for Approval') }}</button>
    </div>
</form>
