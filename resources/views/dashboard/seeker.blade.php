@extends('layouts.dashboard')
@section('title', __('Candidate Dashboard').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Candidate workspace') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ __('Candidate Dashboard') }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('profile.edit') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Edit Profile') }}</a>
            <a href="{{ route('jobs.index') }}" class="rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white">{{ __('Find Jobs') }} →</a>
        </div>
    </div>

    <div class="mt-7 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([['Applications', $stats['applications']], ['In Review', $stats['reviewing']], ['Shortlisted', $stats['shortlisted']], ['Saved Jobs', $stats['saved']]] as [$label, $value])
            <div class="rounded-xl border bg-white p-5">
                <p class="text-sm text-slate-500">{{ __($label) }}</p>
                <p class="mt-2 text-3xl font-black">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    @php $completedProfileFields = collect($profileCompletionChecks)->filter()->count(); @endphp
    <section class="mt-7 rounded-2xl border bg-white p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold">{{ __('Profile completion') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Complete your profile to help employers understand your experience.') }}</p>
            </div>
            <p class="text-2xl font-black text-blue-800">{{ $profileCompletion }}%</p>
        </div>
        <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="{{ __('Profile completion') }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $profileCompletion }}">
            <div class="h-full rounded-full bg-blue-700 transition-all" style="width: {{ $profileCompletion }}%"></div>
        </div>
        <p class="mt-2 text-xs text-slate-500">{{ __(':complete of :total profile items complete.', ['complete' => $completedProfileFields, 'total' => count($profileCompletionChecks)]) }}</p>
        <div class="mt-4 grid gap-2 text-sm sm:grid-cols-2 lg:grid-cols-3">
            @foreach($profileCompletionChecks as $item => $complete)
                <p class="{{ $complete ? 'text-emerald-800' : 'text-slate-500' }}">
                    <span aria-hidden="true">{{ $complete ? '✓' : '○' }}</span> {{ $item }}
                </p>
            @endforeach
        </div>
        <a href="{{ route('profile.edit') }}" class="mt-4 inline-flex rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-bold text-white">{{ __('Complete your profile') }}</a>
    </section>

    <section class="mt-8 rounded-2xl border bg-white p-5 sm:p-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold">{{ __('Your CV') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Build a CV from your profile or upload an existing PDF.') }}</p>
            </div>
            @if(auth()->user()->cv_path)
                <span class="w-fit rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">{{ __('CV uploaded') }}</span>
            @else
                <span class="w-fit rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-800">{{ __('CV not uploaded') }}</span>
            @endif
        </div>
        <form method="POST" action="{{ route('cv.upload') }}" enctype="multipart/form-data" class="mt-4 flex flex-col gap-3 sm:flex-row">
            @csrf
            <input type="file" name="cv" accept="application/pdf" required class="min-w-0 flex-1 rounded-lg border p-3">
            <button class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white">{{ __('Upload CV') }}</button>
        </form>
        @error('cv')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('cv.preview') }}" class="rounded-lg border border-blue-200 px-4 py-2.5 text-sm font-bold text-blue-700">{{ __('Preview My CV') }}</a>
            <a href="{{ route('cv.generated-download') }}" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white">{{ __('Download CV as PDF') }}</a>
        </div>
    </section>

    <section class="mt-8">
        <div class="mb-3">
            <h2 class="text-xl font-bold">{{ __('Recommended Jobs') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Suggestions based on your profile and preferences.') }}</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($recommendedJobs as $job)
                @include('jobs.card', ['job' => $job, 'savedJobIds' => $savedJobIds])
            @empty
                <p class="rounded-xl border bg-white p-5 text-sm text-slate-500 sm:col-span-2 lg:col-span-3">{{ __('No jobs to recommend right now. Check back soon.') }}</p>
            @endforelse
        </div>
    </section>

    <section class="mt-8">
        <div class="mb-3">
            <h2 class="text-xl font-bold">{{ __('Recently Viewed Jobs') }}</h2>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($recentlyViewedJobs as $job)
                @include('jobs.card', ['job' => $job, 'savedJobIds' => $savedJobIds])
            @empty
                <p class="rounded-xl border bg-white p-5 text-sm text-slate-500 sm:col-span-2 lg:col-span-3">{{ __('Jobs you view will appear here.') }}</p>
            @endforelse
        </div>
    </section>

    <section class="mt-8">
        <div class="mb-3">
            <h2 class="text-xl font-bold">{{ __('Job alerts') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('You will get an email when a matching job is published.') }}</p>
        </div>
        <div class="divide-y overflow-hidden rounded-2xl border bg-white">
            @forelse($jobAlerts as $alert)
                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="font-semibold text-slate-800">
                        {{ collect([$alert->keywords, $alert->category, $alert->location])->filter()->implode(' · ') }}
                    </p>
                    <form method="POST" action="{{ route('job-alerts.destroy', $alert) }}" onsubmit="return confirm(@js(__('Delete this job alert?')))">
                        @csrf @method('DELETE')
                        <button class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700">{{ __('Delete alert') }}</button>
                    </form>
                </div>
            @empty
                <p class="p-5 text-sm text-slate-500">{{ __('No saved searches yet. Search for jobs and save a search to create an alert.') }}</p>
            @endforelse
        </div>
    </section>

    <section class="mt-8">
        <div class="mb-3">
            <h2 class="text-xl font-bold">{{ __('Hiring Invitations') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Review and respond to invitations from employers.') }}</p>
        </div>
        <div class="divide-y overflow-hidden rounded-2xl border bg-white">
            @forelse($hiringInvitations as $invitation)
                <div class="flex flex-col gap-4 p-5 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="font-bold">{{ $invitation->employer->company_name ?: $invitation->employer->name }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Received') }} {{ $invitation->created_at->translatedFormat('d M Y') }}</p>
                        @include('partials.interview-details', ['invitation' => $invitation])
@if($invitation->message)
                            <p class="mt-3 whitespace-pre-line text-sm">{{ $invitation->message }}</p>
                        @endif
                        @if($invitation->status === 'accepted')
                            <p class="mt-3 text-sm text-slate-700">
                                <span class="font-semibold">{{ __('Company email:') }}</span> {{ $invitation->employer->email }}
                                @if($invitation->employer->phone) · <span class="font-semibold">{{ __('Phone:') }}</span> {{ $invitation->employer->phone }}@endif
                            </p>
                        @endif
                    </div>
                    @if($invitation->status === 'pending')
                        <div class="flex shrink-0 gap-2">
                            <form method="POST" action="{{ route('hiring-invitations.respond', $invitation) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="accepted">
                                <button class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white">{{ __('Accept') }}</button>
                            </form>
                            <form method="POST" action="{{ route('hiring-invitations.respond', $invitation) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="declined">
                                <button class="rounded-lg border px-4 py-2 font-semibold text-slate-700">{{ __('Decline') }}</button>
                            </form>
                        </div>
                    @else
                        <span class="w-fit rounded-full px-3 py-1 text-sm font-semibold {{ $invitation->status === 'accepted' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700' }}">{{ __(ucfirst($invitation->status)) }}</span>
                    @endif
                </div>
            @empty
                <p class="p-5 text-sm text-slate-500">{{ __('You do not have any hiring invitations yet.') }}</p>
            @endforelse
        </div>
    </section>

    <section class="mt-8">
        <div class="mb-3 flex items-end justify-between">
            <div><h2 class="text-xl font-bold">{{ __('My Applications') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('Track the latest status of your applications.') }}</p></div>
        </div>
        <div class="divide-y overflow-hidden rounded-2xl border bg-white">
            @forelse($applications as $application)
                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        @if($application->job)
                            <a href="{{ route('jobs.show', $application->job) }}" class="font-bold text-blue-700">{{ $application->job->title }}</a>
                            <p class="mt-1 text-sm text-slate-500">{{ $application->job->company_name }} · {{ $application->job->location_label }}</p>
                        @else
                            <span class="font-bold text-slate-500">{{ __('Job no longer available') }}</span>
                        @endif
                        <p class="mt-1 text-xs text-slate-400">{{ __('Applied') }} {{ $application->created_at->translatedFormat('d M Y') }}</p>
                    </div>
                    <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold">{{ ucfirst($application->status) }}</span>
                </div>
            @empty
                <div class="p-6 text-center">
                    <p class="text-slate-500">{{ __('You have not applied for any jobs yet.') }}</p>
                    <a href="{{ route('jobs.index') }}" class="mt-3 inline-block font-semibold text-blue-700">{{ __('Browse jobs') }} →</a>
                </div>
            @endforelse
        </div>
    </section>

    <section class="mt-8">
        <div class="mb-3 flex items-end justify-between">
            <div><h2 class="text-xl font-bold">{{ __('Saved Jobs') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('Jobs you bookmarked for later.') }}</p></div>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($savedJobs as $job)
                @include('jobs.card', ['job' => $job, 'savedJobIds' => $savedJobIds])
            @empty
                <div class="rounded-xl border bg-white p-6 text-center sm:col-span-2 lg:col-span-3">
                    <p class="text-slate-500">{{ __('You have not saved any jobs yet.') }}</p>
                    <a href="{{ route('jobs.index') }}" class="mt-3 inline-block font-semibold text-blue-700">{{ __('Explore jobs') }} →</a>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection