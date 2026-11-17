@extends('layouts.app')
@section('title', __('Job Seekers').' | All Job Circular')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="max-w-3xl">
        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Recruiter workspace') }}</p>
        <h1 class="mt-1 text-3xl font-black">{{ __('Find Job Seekers') }}</h1>
        <p class="mt-2 text-slate-600">{{ __('Browse profiles shared by candidates who explicitly opted in to public visibility. Contact details and CVs are never public.') }}</p>
    </div>

    <form method="GET" class="mt-6 grid gap-3 rounded-2xl border bg-white p-4 sm:grid-cols-2 lg:grid-cols-4">
        <label class="text-sm font-semibold">{{ __('Search') }}
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Name, skill, education, or experience') }}" class="mt-1 w-full rounded-lg border p-3 font-normal">
        </label>
        <label class="text-sm font-semibold">{{ __('Skills') }}
            <input name="skills" value="{{ $filters['skills'] ?? '' }}" placeholder="{{ __('e.g. PHP, design, accounting') }}" class="mt-1 w-full rounded-lg border p-3 font-normal">
        </label>
        <label class="text-sm font-semibold">{{ __('Education') }}
            <input name="education" value="{{ $filters['education'] ?? '' }}" placeholder="{{ __('Education') }}" class="mt-1 w-full rounded-lg border p-3 font-normal">
        </label>
        <label class="text-sm font-semibold">{{ __('Experience') }}
            <input name="experience" value="{{ $filters['experience'] ?? '' }}" placeholder="{{ __('Experience') }}" class="mt-1 w-full rounded-lg border p-3 font-normal">
        </label>
        <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-4">
            <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Search Candidates') }}</button>
            <a href="{{ route('job-seekers.index') }}" class="rounded-lg border px-5 py-3 font-semibold">{{ __('Clear filters') }}</a>
        </div>
    </form>

    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($candidates as $candidate)
            <article class="flex flex-col rounded-2xl border bg-white p-5">
                <h2 class="text-xl font-bold">
                    <a href="{{ route('job-seekers.show', $candidate) }}" class="hover:text-blue-700">{{ $candidate->name }}</a>
                </h2>
                @if($candidate->skills)
                    <div class="mt-4">
                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('Skills') }}</h3>
                        <p class="mt-1 whitespace-pre-line text-sm leading-6">{{ $candidate->skills }}</p>
                    </div>
                @endif
                @if($candidate->education)
                    <div class="mt-4">
                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('Education') }}</h3>
                        <p class="mt-1 whitespace-pre-line text-sm leading-6">{{ $candidate->education }}</p>
                    </div>
                @endif
                @if($candidate->work_experience)
                    <div class="mt-4">
                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('Experience') }}</h3>
                        <p class="mt-1 whitespace-pre-line text-sm leading-6">{{ $candidate->work_experience }}</p>
                    </div>
                @endif

                <div class="mt-auto border-t pt-4">
                    <a href="{{ route('job-seekers.show', $candidate) }}" class="mb-3 block text-center font-semibold text-blue-700">{{ __('View Profile') }} →</a>
                    @auth
                        @if(auth()->user()->role === 'employer')
                            @if(in_array($candidate->id, $pendingInvitationCandidateIds))
                                <span class="inline-flex rounded-full bg-amber-100 px-3 py-2 text-sm font-semibold text-amber-800">{{ __('Invitation pending') }}</span>
                            @else
                                <form method="POST" action="{{ route('job-seekers.invite', $candidate) }}">
                                    @csrf
                                    <details class="mb-3">
                                        <summary class="cursor-pointer text-sm font-semibold text-blue-700">{{ __('Add an optional message') }}</summary>
                                        <label class="mt-2 block text-sm font-medium">{{ __('Message') }}
                                            <textarea name="message" rows="3" maxlength="2000" class="mt-1 w-full rounded-lg border p-3 font-normal"></textarea>
                                        </label>
                                    </details>
                                    <button class="w-full rounded-lg bg-blue-700 px-4 py-3 font-bold text-white">{{ __('Send Hiring Invitation') }}</button>
                                </form>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block text-center text-sm font-semibold text-blue-700">{{ __('Employers sign in to send an invitation.') }}</a>
                    @endauth
                </div>
            </article>
        @empty
            <div class="rounded-2xl border bg-white p-8 text-center md:col-span-2 xl:col-span-3">
                <h2 class="text-xl font-bold">{{ __('No candidates found') }}</h2>
                <p class="mt-2 text-slate-600">{{ __('Try changing your filters, or check back later as candidates update their profiles.') }}</p>
            </div>
        @endforelse
    </div>
    <div class="mt-8">{{ $candidates->links() }}</div>
</div>
@endsection
