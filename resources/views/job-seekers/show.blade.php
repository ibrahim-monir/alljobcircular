@extends('layouts.app')
@section('title', $candidate->name.($candidate->headline ? ' – '.$candidate->headline : '').' | '.__('Candidate Profile'))
@section('description', \Illuminate\Support\Str::limit(trim(($candidate->headline ? $candidate->headline.'. ' : '').$candidate->skills), 155))
@push('head')
    @unless($candidate->is_profile_public)<meta name="robots" content="noindex">@endunless
@endpush
@section('content')
@php
    $tones = ['from-blue-600 to-indigo-700', 'from-emerald-500 to-teal-600', 'from-amber-500 to-orange-600', 'from-rose-500 to-pink-600', 'from-violet-500 to-purple-700', 'from-sky-500 to-cyan-600'];
    $initialsOf = fn ($name) => collect(explode(' ', trim($name ?: 'U')))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $skills = $candidate->skillList();
    $availability = \App\Models\User::availabilityLabel($candidate->availability);
    $availabilityStyles = [
        'immediate' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'one_month' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'open' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        'not_looking' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
    ];
    $backQuery = collect(request()->query())->only(['q', 'skills', 'education', 'location', 'exp', 'availability', 'photo', 'shortlisted', 'sort', 'page'])->all();
@endphp

<section class="relative overflow-hidden border-b border-blue-100 bg-gradient-to-br from-[#f4f6ff] to-[#fbf7ef]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_90%_0%,rgba(47,63,181,0.13),transparent_45%),radial-gradient(ellipse_at_0%_100%,rgba(126,224,184,0.28),transparent_45%)]"></div>
    <div class="container relative mx-auto max-w-6xl px-4 py-8 sm:py-10">
        <a href="{{ route('job-seekers.index', $backQuery) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-blue-700 hover:underline">← {{ __('Back to Job Seekers') }}</a>

        <div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-center">
            @if($candidate->profile_photo_path)
                <img src="{{ route('job-seekers.photo', $candidate) }}" alt="{{ $candidate->name }}" class="h-24 w-24 shrink-0 rounded-3xl object-cover shadow-lg shadow-slate-900/15 ring-4 ring-white sm:h-28 sm:w-28">
            @else
                <span class="flex h-24 w-24 shrink-0 items-center justify-center rounded-3xl bg-gradient-to-br {{ $tones[$candidate->id % count($tones)] }} text-3xl font-black text-white shadow-lg shadow-slate-900/15 ring-4 ring-white sm:h-28 sm:w-28">{{ $initialsOf($candidate->name) }}</span>
            @endif
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold uppercase tracking-[.14em] text-blue-700">{{ __('Professional Profile') }}</p>
                <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ $candidate->name }}</h1>
                @if($candidate->headline)
                    <p class="mt-1 text-lg font-medium text-slate-700">{{ $candidate->headline }}</p>
                @endif
                <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-600">
                    @if($candidate->location)
                        <span class="inline-flex items-center gap-1.5"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-slate-400"><path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21Z M12 12a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ $candidate->location }}</span>
                    @endif
                    @if(! is_null($candidate->experience_years))
                        <span class="inline-flex items-center gap-1.5"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-slate-400"><path d="M3.5 8.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM8 8.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ trans_choice(':count year experience|:count years experience', $candidate->experience_years, ['count' => $candidate->experience_years]) }}</span>
                    @endif
                    @if($availability)
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $availabilityStyles[$candidate->availability] ?? '' }}"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $availability }}</span>
                    @endif
                    <span class="text-xs text-slate-400">{{ __('Updated :time', ['time' => $candidate->updated_at?->diffForHumans()]) }}</span>
                </div>
            </div>
            <div class="flex gap-2 sm:self-start">
                @if($isEmployer)
                    <form method="POST" action="{{ route('job-seekers.shortlist', $candidate) }}">
                        @csrf
                        <button class="inline-flex items-center gap-1.5 rounded-xl border px-4 py-2.5 text-sm font-bold transition {{ $isShortlisted ? 'border-amber-300 bg-amber-50 text-amber-700' : 'border-slate-200 bg-white text-slate-700 hover:border-amber-300 hover:text-amber-700' }}">★ {{ $isShortlisted ? __('Shortlisted') : __('Shortlist') }}</button>
                    </form>
                @endif
                <button type="button" id="copyProfileLink" data-url="{{ route('job-seekers.show', $candidate) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-blue-200 hover:text-blue-700">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>{{ __('Copy link') }}</span>
                </button>
            </div>
        </div>
    </div>
</section>

<div class="container mx-auto max-w-6xl px-4 py-10">
    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <main class="space-y-6">
            @if($skills->isNotEmpty())
                <section class="rounded-2xl border border-slate-200/80 bg-white p-6">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-slate-900"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5 text-blue-600"><path d="M9 7l-5 5 5 5M15 7l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ __('Skills') }}</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($skills as $skill)
                            <a href="{{ route('job-seekers.index', ['skills' => $skill]) }}" class="rounded-full bg-blue-50 px-3 py-1.5 text-sm font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/10 transition hover:bg-blue-100">{{ $skill }}</a>
                        @endforeach
                    </div>
                </section>
            @endif

            @if($candidate->work_experience)
                <section class="rounded-2xl border border-slate-200/80 bg-white p-6">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-slate-900"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5 text-blue-600"><path d="M3.5 8.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM8 8.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ __('Experience') }}</h2>
                    <div class="mt-4 border-l-2 border-blue-100 pl-4">
                        <p class="whitespace-pre-line leading-7 text-slate-700">{{ $candidate->work_experience }}</p>
                    </div>
                </section>
            @endif

            @if($candidate->education)
                <section class="rounded-2xl border border-slate-200/80 bg-white p-6">
                    <h2 class="flex items-center gap-2 text-lg font-bold text-slate-900"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5 text-blue-600"><path d="M2 9l10-5 10 5-10 5zM6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ __('Education') }}</h2>
                    <div class="mt-4 border-l-2 border-emerald-100 pl-4">
                        <p class="whitespace-pre-line leading-7 text-slate-700">{{ $candidate->education }}</p>
                    </div>
                </section>
            @endif

            @if(! $skills->isNotEmpty() && ! $candidate->work_experience && ! $candidate->education)
                <section class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">{{ __('This candidate has not added profile details yet.') }}</section>
            @endif

            @if($similar->isNotEmpty())
                <section>
                    <h2 class="text-lg font-bold text-slate-900">{{ __('Similar candidates') }}</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        @foreach($similar as $other)
                            <a href="{{ route('job-seekers.show', $other) }}" class="group rounded-2xl border border-slate-200/80 bg-white p-4 transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-lg hover:shadow-blue-950/5">
                                <div class="flex items-center gap-3">
                                    @if($other->profile_photo_path)
                                        <img src="{{ route('job-seekers.photo', $other) }}" alt="" loading="lazy" class="h-10 w-10 rounded-xl object-cover">
                                    @else
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $tones[$other->id % count($tones)] }} text-sm font-black text-white">{{ $initialsOf($other->name) }}</span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-900 group-hover:text-blue-700">{{ $other->name }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $other->headline ?: $other->skillList()->take(3)->implode(', ') }}</p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </main>

        <aside class="space-y-4 lg:sticky lg:top-24 lg:h-fit">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                <h2 class="text-lg font-bold">{{ __('Hiring Invitation') }}</h2>
                @if($contactShared)
                    <p class="mt-2 rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ __('The candidate accepted your invitation. Contact details are available while profile sharing remains enabled.') }}</p>
                    <div class="mt-4 space-y-3 text-sm">
                        <p><span class="font-semibold">{{ __('Email:') }}</span><br><a href="mailto:{{ $candidate->email }}" class="text-blue-700 hover:underline">{{ $candidate->email }}</a></p>
                        @if($candidate->phone)
                            <p><span class="font-semibold">{{ __('Phone:') }}</span><br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $candidate->phone) }}" class="text-blue-700 hover:underline">{{ $candidate->phone }}</a></p>
                        @endif
                    </div>
                @elseif($invitation?->status === 'pending')
                    <p class="mt-2 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ __('Your invitation is waiting for the candidate to respond.') }}</p>
                    <p class="mt-2 text-xs text-slate-500">{{ __('Sent :time', ['time' => $invitation->created_at?->diffForHumans()]) }}</p>
                @elseif($invitation?->status === 'accepted')
                    <p class="mt-2 rounded-lg bg-slate-100 p-3 text-sm text-slate-700">{{ __('The candidate is no longer sharing contact details.') }}</p>
                @elseif($isEmployer)
                    @if($invitation?->status === 'declined')
                        <p class="mt-2 rounded-lg bg-slate-100 p-3 text-sm text-slate-700">{{ __('The candidate declined your previous invitation. You can send a new one.') }}</p>
                    @endif
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ __('Email and phone stay private unless the candidate accepts your invitation.') }}</p>
                    <form method="POST" action="{{ route('job-seekers.invite', $candidate) }}" class="mt-4">
                        @csrf
                        @include('partials.interview-fields')
                        <label class="mt-3 block text-sm font-medium">{{ __('Add an optional message') }}
                            <textarea name="message" rows="4" maxlength="2000" placeholder="{{ __('Tell the candidate about the role, company and next steps.') }}" class="mt-1 w-full rounded-lg border border-slate-200 p-3 text-sm font-normal outline-none focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100"></textarea>
                        </label>
                        <button class="mt-3 w-full rounded-lg bg-blue-700 px-4 py-3 font-bold text-white transition hover:bg-blue-800">{{ __('Send Hiring Invitation') }}</button>
                    </form>
                @else
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ __('Only employers can send a hiring invitation.') }}</p>
                    @guest
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('login') }}" class="flex-1 rounded-lg bg-blue-700 px-4 py-2.5 text-center text-sm font-bold text-white">{{ __('Company login') }}</a>
                            <a href="{{ route('register') }}" class="flex-1 rounded-lg border border-slate-200 px-4 py-2.5 text-center text-sm font-bold text-slate-700">{{ __('Register') }}</a>
                        </div>
                    @endguest
                @endif
                <p class="mt-4 border-t pt-4 text-xs leading-5 text-slate-500">{{ __('CVs are not shared through candidate profiles or hiring invitations.') }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                <h2 class="text-sm font-black uppercase tracking-wide text-slate-500">{{ __('At a glance') }}</h2>
                <dl class="mt-3 divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-3 py-2"><dt class="text-slate-500">{{ __('Location') }}</dt><dd class="text-right font-semibold text-slate-800">{{ $candidate->location ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3 py-2"><dt class="text-slate-500">{{ __('Experience') }}</dt><dd class="text-right font-semibold text-slate-800">{{ is_null($candidate->experience_years) ? '—' : trans_choice(':count year|:count years', $candidate->experience_years, ['count' => $candidate->experience_years]) }}</dd></div>
                    <div class="flex justify-between gap-3 py-2"><dt class="text-slate-500">{{ __('Availability') }}</dt><dd class="text-right font-semibold text-slate-800">{{ $availability ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3 py-2"><dt class="text-slate-500">{{ __('Skills') }}</dt><dd class="text-right font-semibold text-slate-800">{{ $skills->count() }}</dd></div>
                </dl>
            </div>
        </aside>
    </div>
</div>

<script>
(() => {
    const btn = document.getElementById('copyProfileLink');
    btn?.addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(btn.dataset.url); } catch (e) { return; }
        const label = btn.querySelector('span');
        const old = label.textContent;
        label.textContent = @json(__('Link copied'));
        setTimeout(() => label.textContent = old, 1800);
    });
})();
</script>
@endsection