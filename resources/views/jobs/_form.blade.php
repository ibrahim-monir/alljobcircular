<form method="POST" action="{{ $job->exists ? route('jobs.update', $job) : route('jobs.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 rounded-2xl border bg-white p-6 md:grid-cols-2">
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

    <label class="text-sm font-semibold md:col-span-2">
        {{ __('Job title') }} *
        <input
            type="text"
            name="title"
            value="{{ old('title', $job->title) }}"
            required
            maxlength="180"
            class="mt-1 w-full rounded-lg border p-3"
        >
        @error('title')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    @foreach([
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
        <select id="category" name="category" required class="mt-1 w-full rounded-lg border p-3">
            <option value="">{{ __('Select category') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category->name }}" @selected(old('category', $job->category) === $category->name)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold">
        {{ __('Subcategory (optional)') }}
        <select id="subcategory" name="subcategory" class="mt-1 w-full rounded-lg border p-3">
            <option value="">{{ __('Select subcategory') }}</option>
        </select>
        @error('subcategory')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold">
        {{ __('Division / Location') }}
        <select id="location" name="location" required class="mt-1 w-full rounded-lg border p-3">
            <option value="">{{ __('Select location') }}</option>
            @foreach($locations as $location)
                <option value="{{ $location->name }}" data-level="{{ $location->level }}" @selected(old('location', $job->location) === $location->name)>{{ $location->name }}</option>
            @endforeach
        </select>
        @error('location')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold">
        {{ __('District (optional)') }}
        <select id="district" name="district" class="mt-1 w-full rounded-lg border p-3">
            <option value="">{{ __('Select district') }}</option>
        </select>
        @error('district')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="text-sm font-semibold">
        {{ __('Upazila (optional)') }}
        <select id="upazila" name="upazila" class="mt-1 w-full rounded-lg border p-3">
            <option value="">{{ __('Select upazila') }}</option>
        </select>
        @error('upazila')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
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

    <label class="text-sm font-semibold">
        {{ __('Schedule publishing (optional)') }}
        <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $job->scheduled_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border p-3">
        <span class="mt-1 block text-xs font-normal text-slate-500">{{ __('After approval, the listing becomes public at this Bangladesh time. Leave blank to publish immediately after approval.') }}</span>
        @error('scheduled_at')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
    </label>

    @if(auth()->user()->role === 'admin')
        <label class="text-sm font-semibold">
            {{ __('Status') }}
            <select name="status" required class="mt-1 w-full rounded-lg border p-3">
                @foreach(['draft', 'pending', 'published', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $job->exists ? $job->status : 'published') === $status)>{{ __(ucfirst($status)) }}</option>
                @endforeach
            </select>
        </label>
    @endif

    @if(auth()->user()->role === 'admin')
        <div class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:col-span-2 sm:grid-cols-3">
            @foreach(['featured' => 'Featured listing', 'urgent' => 'Urgent hiring badge', 'verified' => 'Verified job badge'] as $flag => $label)
                <label class="inline-flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="{{ $flag }}" value="1" @checked(old($flag, $job->{$flag} ?? false)) class="rounded border-slate-300 text-blue-700">
                    {{ __($label) }}
                </label>
            @endforeach
        </div>
    @endif

    @if($job->exists && $job->possible_duplicate)
        <p class="rounded-lg bg-amber-50 p-3 text-sm text-amber-900 md:col-span-2">
            {{ __('Possible duplicate of') }}
            @if($job->duplicateOf)
                <a class="font-semibold underline" href="{{ route('jobs.show', $job->duplicateOf) }}">{{ $job->duplicateOf->title }}</a>
            @else
                {{ __('another recent job from this employer') }}
            @endif
        </p>
    @endif

    @php
        $oldPosts = old('posts', $job->posts ?? []);
        $oldPosts = is_array($oldPosts) ? array_values($oldPosts) : [];
        $circularOpen = old('category', $job->category) === 'Government'
            || $job->is_circular
            || collect(['circular_no', 'apply_url', 'source_url', 'age_limit', 'application_fee', 'application_start_at', 'deadline_time'])->contains(fn ($f) => filled(old($f)))
            || ! empty($oldPosts)
            || $errors->hasAny(['circular_no', 'apply_url', 'source_url', 'age_limit', 'application_fee', 'application_start_at', 'deadline_time', 'circular_file', 'posts', 'posts.*']);
    @endphp
    <details id="circular-details" class="group rounded-xl border border-green-200 bg-green-50/40 md:col-span-2" @if($circularOpen) open @endif>
        <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-4">
            <span>
                <span class="block font-bold text-slate-900">{{ __('Official circular details (Government jobs)') }}</span>
                <span class="mt-0.5 block text-xs font-normal text-slate-600">{{ __('Advertisement number, application dates, official apply link, original circular and multiple posts. All optional.') }}</span>
            </span>
            <span class="text-xl text-green-700 transition group-open:rotate-45" aria-hidden="true">+</span>
        </summary>
        <div class="grid gap-4 border-t border-green-200 p-4 md:grid-cols-2">
            <label class="text-sm font-semibold md:col-span-2">
                {{ __('Advertisement / memo number') }}
                <input type="text" name="circular_no" value="{{ old('circular_no', $job->circular_no) }}" maxlength="191" placeholder="31.20.3000.021.11.010.26-1083" class="mt-1 w-full rounded-lg border bg-white p-3 font-normal">
                @error('circular_no')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold">
                {{ __('Application starts') }}
                <input type="datetime-local" name="application_start_at" value="{{ old('application_start_at', $job->application_start_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border bg-white p-3 font-normal">
                @error('application_start_at')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold">
                {{ __('Deadline time') }}
                <input type="time" name="deadline_time" value="{{ old('deadline_time', $job->deadline_time ? substr($job->deadline_time, 0, 5) : null) }}" class="mt-1 w-full rounded-lg border bg-white p-3 font-normal">
                <span class="mt-1 block text-xs font-normal text-slate-500">{{ __('Time on the deadline date, e.g. 11:45 PM.') }}</span>
                @error('deadline_time')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold">
                {{ __('Official apply link') }}
                <input type="url" name="apply_url" value="{{ old('apply_url', $job->apply_url) }}" maxlength="500" placeholder="https://xxxx.teletalk.com.bd" class="mt-1 w-full rounded-lg border bg-white p-3 font-normal">
                <span class="mt-1 block text-xs font-normal text-slate-500">{{ __('Candidates will apply on this website instead of Job Khobor.') }}</span>
                @error('apply_url')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold">
                {{ __('Source / notice link') }}
                <input type="url" name="source_url" value="{{ old('source_url', $job->source_url) }}" maxlength="500" placeholder="https://www.feni.gov.bd" class="mt-1 w-full rounded-lg border bg-white p-3 font-normal">
                @error('source_url')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold">
                {{ __('Age limit') }}
                <input type="text" name="age_limit" value="{{ old('age_limit', $job->age_limit) }}" maxlength="191" placeholder="{{ __('e.g. 18-32 years (as of 08-12-2026)') }}" class="mt-1 w-full rounded-lg border bg-white p-3 font-normal">
                @error('age_limit')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
            <label class="text-sm font-semibold">
                {{ __('Application fee') }}
                <input type="text" name="application_fee" value="{{ old('application_fee', $job->application_fee) }}" maxlength="191" placeholder="{{ __('e.g. Tk 112 (grade 20), Tk 168 (grade 13-16)') }}" class="mt-1 w-full rounded-lg border bg-white p-3 font-normal">
                @error('application_fee')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </label>
            <div class="text-sm font-semibold md:col-span-2">
                {{ __('Original circular (image or PDF)') }}
                <input type="file" name="circular_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="mt-1 block w-full rounded-lg border bg-white p-2 font-normal">
                <span class="mt-1 block text-xs font-normal text-slate-500">{{ __('PDF, JPG, PNG or WebP, up to 5 MB.') }}</span>
                @if($job->exists && $job->circular_file_path)
                    <span class="mt-2 flex flex-wrap items-center gap-3 font-normal">
                        <a href="{{ route('jobs.circular', $job) }}" target="_blank" rel="noopener" class="text-blue-700 underline">{{ __('Current circular file') }}</a>
                        <label class="inline-flex items-center gap-1 text-red-700"><input type="checkbox" name="remove_circular_file" value="1"> {{ __('Remove') }}</label>
                    </span>
                @endif
                @error('circular_file')<span class="mt-1 block font-normal text-red-600">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <p class="text-sm font-semibold">{{ __('Posts in this circular') }}</p>
                <p class="mt-0.5 text-xs text-slate-500">{{ __('For a circular with several posts, add one row per post. The total vacancies are calculated automatically if you leave "Number of vacancies" empty.') }}</p>
                @error('posts')<span class="mt-1 block text-sm text-red-600">{{ $message }}</span>@enderror
                @if($errors->has('posts.*'))<span class="mt-1 block text-sm text-red-600">{{ __('Please check the post rows.') }}</span>@endif
                <div data-posts class="mt-3 space-y-3">
                    @foreach($oldPosts as $i => $post)
                        @include('jobs._post-row', ['i' => $i, 'post' => (array) $post])
                    @endforeach
                </div>
                <template data-post-template>@include('jobs._post-row', ['i' => '__INDEX__', 'post' => []])</template>
                <button type="button" data-add-post class="mt-3 rounded-lg border border-green-300 bg-white px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">+ {{ __('Add post') }}</button>
            </div>
        </div>
    </details>
    <script>
    (function () {
        var box = document.querySelector('[data-posts]');
        var tpl = document.querySelector('[data-post-template]');
        var next = {{ count($oldPosts) }};
        document.querySelector('[data-add-post]').addEventListener('click', function () {
            box.insertAdjacentHTML('beforeend', tpl.innerHTML.replace(/__INDEX__/g, String(next++)));
        });
        box.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-remove-post]');
            if (btn) { btn.closest('[data-post-row]').remove(); }
        });
        var cat = document.querySelector('select[name="category"]');
        if (cat) {
            cat.addEventListener('change', function () {
                if (cat.value === 'Government') { document.getElementById('circular-details').open = true; }
            });
        }

        var categorySelect = document.getElementById('category');
        var subcategorySelect = document.getElementById('subcategory');
        var categorySubcategories = @json($categorySubcategories);
        function updateSubcategories(selected) {
            subcategorySelect.innerHTML = '';
            subcategorySelect.add(new Option(@json(__('Select subcategory')), ''));
            (categorySubcategories[categorySelect.value] || []).forEach(function (name) {
                subcategorySelect.add(new Option(name, name));
            });
            subcategorySelect.disabled = subcategorySelect.options.length < 2;
            subcategorySelect.value = selected || '';
        }
        categorySelect.addEventListener('change', function () { updateSubcategories(''); });
        updateSubcategories(@json(old('subcategory', $job->subcategory)));

        var locationSelect = document.getElementById('location');
        var districtSelect = document.getElementById('district');
        var upazilaSelect = document.getElementById('upazila');
        var locationHierarchy = @json($locationHierarchy);
        function updateUpazilas(selected) {
            upazilaSelect.innerHTML = '';
            upazilaSelect.add(new Option(@json(__('Select upazila')), ''));
            var district = (locationHierarchy[locationSelect.value] || []).find(function (item) {
                return item.name === districtSelect.value;
            });
            (district ? district.upazilas : []).forEach(function (name) {
                upazilaSelect.add(new Option(name, name));
            });
            upazilaSelect.disabled = upazilaSelect.options.length < 2;
            upazilaSelect.value = selected || '';
        }
        function updateDistricts(selected, selectedUpazila) {
            districtSelect.innerHTML = '';
            districtSelect.add(new Option(@json(__('Select district')), ''));
            (locationHierarchy[locationSelect.value] || []).forEach(function (district) {
                districtSelect.add(new Option(district.name, district.name));
            });
            districtSelect.disabled = districtSelect.options.length < 2;
            districtSelect.value = selected || '';
            updateUpazilas(selectedUpazila || '');
        }
        locationSelect.addEventListener('change', function () { updateDistricts('', ''); });
        districtSelect.addEventListener('change', function () { updateUpazilas(''); });
        updateDistricts(@json(old('district', $job->district)), @json(old('upazila', $job->upazila)));
    })();
    </script>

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
        @if(auth()->user()->role === 'admin')
            <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ $job->exists ? __('Save Changes') : __('Save Job') }}</button>
        @else
            <button name="submission_status" value="draft" class="rounded-lg border border-slate-300 px-5 py-3 font-bold text-slate-700">{{ __('Save Draft') }}</button>
            <button name="submission_status" value="pending" class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Submit Job for Approval') }}</button>
        @endif
    </div>
</form>
