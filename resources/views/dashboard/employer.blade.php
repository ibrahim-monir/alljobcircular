@extends('layouts.dashboard')
@section('title', __('Recruiter Dashboard').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Recruiter workspace') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ __('Recruiter Dashboard') }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('profile.edit') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Company Profile') }}</a>
            <a href="{{ route('job-seekers.index') }}" class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 font-semibold text-blue-800">{{ __('Find Candidates') }}</a>
            <a href="{{ route('jobs.import.create') }}" class="rounded-lg border border-blue-200 bg-white px-4 py-3 font-semibold text-blue-800">{{ __('Import CSV') }}</a>
            <a href="{{ route('jobs.create') }}" class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white">+ {{ __('Post a Job') }}</a>
        </div>
    </div>

    <div class="mt-7 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([['Your Jobs', $stats['jobs']], ['Published', $stats['published']], ['Pending Review', $stats['pending']], ['Applications', $stats['applications']]] as [$label, $value])
            <div class="rounded-xl border bg-white p-5">
                <p class="text-sm text-slate-500">{{ __($label) }}</p>
                <p class="mt-2 text-3xl font-black">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-8 rounded-2xl border bg-white p-5 sm:p-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold">{{ __('Hiring Invitations') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Track candidates who accepted or declined your invitations.') }}</p>
            </div>
            <a href="{{ route('job-seekers.index') }}" class="font-semibold text-blue-700">{{ __('Browse Job Seekers') }} →</a>
        </div>
        <div class="mt-4 divide-y rounded-xl border">
            @forelse($hiringInvitations as $invitation)
                <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="font-semibold">{{ $invitation->candidate->name }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ __('Sent') }} {{ $invitation->created_at->translatedFormat('d M Y') }}</p>
                        @include('partials.interview-details', ['invitation' => $invitation])
@if($invitation->message)
                            <p class="mt-2 whitespace-pre-line text-sm">{{ $invitation->message }}</p>
                        @endif
                        @if($invitation->status === 'accepted' && $invitation->candidate->is_profile_visible_to_employers && $invitation->candidate->is_active && $invitation->candidate->email_verified_at)
                            <p class="mt-2 text-sm text-slate-700">
                                <span class="font-semibold">{{ __('Email:') }}</span> {{ $invitation->candidate->email }}
                                @if($invitation->candidate->phone) · <span class="font-semibold">{{ __('Phone:') }}</span> {{ $invitation->candidate->phone }}@endif
                            </p>
                        @elseif($invitation->status === 'accepted')
                            <p class="mt-2 text-sm text-slate-500">{{ __('The candidate is no longer sharing contact details.') }}</p>
                        @endif
                    </div>
                    <span class="w-fit rounded-full px-3 py-1 text-sm font-semibold {{ $invitation->status === 'accepted' ? 'bg-green-100 text-green-800' : ($invitation->status === 'declined' ? 'bg-slate-100 text-slate-700' : 'bg-amber-100 text-amber-800') }}">{{ __(ucfirst($invitation->status)) }}</span>
                </div>
            @empty
                <p class="p-5 text-sm text-slate-500">{{ __('You have not sent any hiring invitations yet.') }}</p>
            @endforelse
        </div>
    </section>

    <div class="mt-8 space-y-5">
        @forelse($jobs as $job)
            <section class="overflow-hidden rounded-2xl border bg-white">
                <div class="flex flex-col gap-4 border-b p-5 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-xl font-bold">{{ $job->title }}</h2>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-sm">{{ __(ucfirst($job->status)) }}</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">{{ $job->company_name }} · {{ $job->location_label }}</p>
                        <p class="mt-2 text-sm"><b>{{ $job->applications_count }}</b> {{ __('application(s)') }} · {{ __('Deadline:') }} {{ $job->deadline?->translatedFormat('d M Y') ?? __('Not set') }}</p>
                        @if($job->possible_duplicate)<p class="mt-1 text-xs font-semibold text-amber-700">{{ __('Possible duplicate; an admin will review it.') }}</p>@endif
                        @if($job->scheduled_at?->isFuture())<p class="mt-1 text-xs font-semibold text-indigo-700">{{ __('Scheduled:') }} {{ $job->scheduled_at->translatedFormat('d M Y, h:i A') }}</p>@endif
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-2">
                        @if(in_array($job->status, ['published', 'expired'], true))
                            <a href="{{ route('jobs.show', $job) }}" class="rounded-lg border px-4 py-2 text-blue-700">{{ __('View Listing') }}</a>
                        @endif
                        <a href="{{ route('jobs.edit', $job) }}" class="rounded-lg border px-4 py-2">{{ __('Edit') }}</a>
                        @if(in_array($job->status, ['published', 'expired'], true) && ! $job->scheduled_at?->isFuture())
                            <form method="POST" action="{{ route('jobs.renew', $job) }}">@csrf<button class="rounded-lg border border-emerald-300 px-4 py-2 text-emerald-700">{{ __('Renew 30 days') }}</button></form>
                        @endif
                        <form method="POST" action="{{ route('jobs.destroy', $job) }}" onsubmit="return confirm(@js(__('Delete this job and its applications?')))">
                            @csrf @method('DELETE')
                            <button class="rounded-lg border border-red-300 px-4 py-2 text-red-700">{{ __('Delete') }}</button>
                        </form>
                    </div>
                </div>

                <div class="p-5">
                    <h3 class="font-bold">{{ __('Applicants') }}</h3>
                    @forelse($job->applications as $application)
                        <div class="mt-4 grid gap-4 rounded-xl border p-4 lg:grid-cols-[1fr_auto] lg:items-center">
                            <div>
                                <p class="font-semibold">{{ $application->candidate?->name ?? __('Candidate') }}</p>
                                <p class="text-sm text-slate-500">{{ $application->candidate?->email }}@if($application->candidate?->phone) · {{ $application->candidate->phone }}@endif</p>
                                @if($application->cover_letter)
                                    <p class="mt-2 whitespace-pre-line text-sm">{{ $application->cover_letter }}</p>
                                @endif
                                @if($application->candidate?->cv_path)
                                    <a href="{{ route('cv.download', $application->candidate) }}" class="mt-2 inline-block text-sm font-semibold text-blue-700">{{ __('Download CV') }}</a>
                                @else
                                    <p class="mt-2 text-sm text-slate-500">{{ __('CV not uploaded') }}</p>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('applications.status', $application) }}" class="flex flex-wrap gap-2">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg border p-2">
                                    @foreach(['submitted', 'reviewing', 'shortlisted', 'interview', 'rejected', 'selected'] as $status)
                                        <option value="{{ $status }}" @selected($application->status === $status)>{{ __(ucfirst($status)) }}</option>
                                    @endforeach
                                </select>
                                <button class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white">{{ __('Update') }}</button>
                            </form>
                        </div>
                    @empty
                        <p class="mt-2 text-sm text-slate-500">{{ __('No applications received for this job yet.') }}</p>
                    @endforelse
                </div>
            </section>
        @empty
            <div class="rounded-2xl border bg-white p-8 text-center">
                <h2 class="text-xl font-bold">{{ __('No job posts yet') }}</h2>
                <p class="mt-2 text-slate-500">{{ __('Post your first opening to start receiving applications.') }}</p>
                <a href="{{ route('jobs.create') }}" class="mt-4 inline-block rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white">{{ __('Post a Job') }}</a>
            </div>
        @endforelse
    </div>
</div>
@endsection