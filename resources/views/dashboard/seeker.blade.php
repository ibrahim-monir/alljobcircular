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

    <section class="mt-8 rounded-2xl border bg-white p-5 sm:p-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold">{{ __('Your CV') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Upload a PDF CV (maximum 5 MB) so recruiters can review your profile.') }}</p>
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
                            <p class="mt-1 text-sm text-slate-500">{{ $application->job->company_name }} · {{ $application->job->location }}</p>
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