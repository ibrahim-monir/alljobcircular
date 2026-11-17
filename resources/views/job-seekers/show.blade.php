@extends('layouts.app')
@section('title', $candidate->name.' | '.__('Job Seeker Profile'))
@section('content')
<div class="container mx-auto max-w-5xl px-4 py-10">
    <a href="{{ route('job-seekers.index', request()->query()) }}" class="font-semibold text-blue-700">← {{ __('Back to Job Seekers') }}</a>

    <div class="mt-5 grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
        <main>
            <section class="rounded-2xl border bg-white p-6 sm:p-8">
                <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Professional Profile') }}</p>
                <h1 class="mt-2 text-3xl font-black">{{ $candidate->name }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ __('This candidate chose to share their professional profile with employers.') }}</p>

                @if($candidate->skills)
                    <div class="mt-7 border-t pt-5">
                        <h2 class="text-lg font-bold">{{ __('Skills') }}</h2>
                        <p class="mt-2 whitespace-pre-line leading-7 text-slate-700">{{ $candidate->skills }}</p>
                    </div>
                @endif
                @if($candidate->education)
                    <div class="mt-7 border-t pt-5">
                        <h2 class="text-lg font-bold">{{ __('Education') }}</h2>
                        <p class="mt-2 whitespace-pre-line leading-7 text-slate-700">{{ $candidate->education }}</p>
                    </div>
                @endif
                @if($candidate->work_experience)
                    <div class="mt-7 border-t pt-5">
                        <h2 class="text-lg font-bold">{{ __('Experience') }}</h2>
                        <p class="mt-2 whitespace-pre-line leading-7 text-slate-700">{{ $candidate->work_experience }}</p>
                    </div>
                @endif
            </section>
        </main>

        <aside class="h-fit rounded-2xl border bg-white p-5">
            <h2 class="text-lg font-bold">{{ __('Hiring Invitation') }}</h2>
            @if($contactShared)
                <p class="mt-2 rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ __('The candidate accepted your invitation. Contact details are available while profile sharing remains enabled.') }}</p>
                <div class="mt-4 space-y-3 text-sm">
                    <p><span class="font-semibold">{{ __('Email:') }}</span><br>{{ $candidate->email }}</p>
                    @if($candidate->phone)
                        <p><span class="font-semibold">{{ __('Phone:') }}</span><br>{{ $candidate->phone }}</p>
                    @endif
                </div>
            @elseif($invitation?->status === 'pending')
                <p class="mt-2 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ __('Your invitation is waiting for the candidate to respond.') }}</p>
            @elseif($invitation?->status === 'accepted')
                <p class="mt-2 rounded-lg bg-slate-100 p-3 text-sm text-slate-700">{{ __('The candidate is no longer sharing contact details.') }}</p>
            @elseif(auth()->check() && auth()->user()->role === 'employer')
                <p class="mt-2 text-sm leading-6 text-slate-600">{{ __('Email and phone stay private unless the candidate accepts your invitation.') }}</p>
                <form method="POST" action="{{ route('job-seekers.invite', $candidate) }}" class="mt-4">
                    @csrf
                    <label class="block text-sm font-medium">{{ __('Add an optional message') }}
                        <textarea name="message" rows="4" maxlength="2000" class="mt-1 w-full rounded-lg border p-3 font-normal"></textarea>
                    </label>
                    <button class="mt-3 w-full rounded-lg bg-blue-700 px-4 py-3 font-bold text-white">{{ __('Send Hiring Invitation') }}</button>
                </form>
            @else
                <p class="mt-2 text-sm leading-6 text-slate-600">{{ __('Only employers can send a hiring invitation.') }}</p>
                @guest
                    <a href="{{ route('login') }}" class="mt-3 inline-block font-semibold text-blue-700">{{ __('Employer login') }}</a>
                @endguest
            @endif
            <p class="mt-4 border-t pt-4 text-xs leading-5 text-slate-500">{{ __('CVs are not shared through candidate profiles or hiring invitations.') }}</p>
        </aside>
    </div>
</div>
@endsection
