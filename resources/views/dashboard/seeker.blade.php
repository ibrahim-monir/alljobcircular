@extends('layouts.app')
@section('title', __('Job Seeker Dashboard').' | All Job Circular')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Candidate workspace') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ __('Job Seeker Dashboard') }}</h1>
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
        <div class="divide-y overflow-hidden rounded-2xl border bg-white">
            @forelse($savedJobs as $job)
                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <a href="{{ route('jobs.show', $job) }}" class="font-bold text-blue-700">{{ $job->title }}</a>
                        <p class="mt-1 text-sm text-slate-500">{{ $job->company_name }} · {{ $job->location }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('jobs.show', $job) }}" class="font-semibold text-blue-700">{{ __('View Job') }}</a>
                        <form method="POST" action="{{ route('jobs.unsave', $job) }}">
                            @csrf @method('DELETE')
                            <button class="rounded-lg border px-3 py-2 text-sm text-slate-600">{{ __('Remove') }}</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center">
                    <p class="text-slate-500">{{ __('You have not saved any jobs yet.') }}</p>
                    <a href="{{ route('jobs.index') }}" class="mt-3 inline-block font-semibold text-blue-700">{{ __('Explore jobs') }} →</a>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
