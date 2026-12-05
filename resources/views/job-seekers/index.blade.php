@extends('layouts.app')
@section('title', __('Candidates').' | Job Khobor')
@section('description', __('Find skilled job seekers in Bangladesh. Filter candidates by skills, location, education and experience.'))
@section('content')
@php
    $tones = ['from-blue-600 to-indigo-700', 'from-emerald-500 to-teal-600', 'from-amber-500 to-orange-600', 'from-rose-500 to-pink-600', 'from-violet-500 to-purple-700', 'from-sky-500 to-cyan-600'];
    $initialsOf = fn ($name) => collect(explode(' ', trim($name ?: 'U')))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $activeFilters = collect($filters)->except('sort')->filter(fn ($v) => $v !== null && $v !== '' && $v !== false);
    $hasFilters = $activeFilters->isNotEmpty();
    $expLabels = [
        '0-1' => __('0–1 years'),
        '1-3' => __('1–3 years'),
        '3-5' => __('3–5 years'),
        '5-10' => __('5–10 years'),
        '10+' => __('10+ years'),
    ];
    $sortLabels = [
        'recent' => __('Recently updated'),
        'name' => __('Name (A–Z)'),
        'experience_desc' => __('Most experienced'),
        'experience_asc' => __('Least experienced'),
    ];
    $availabilityStyles = [
        'immediate' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'one_month' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'open' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        'not_looking' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
    ];
    $chipLabel = function ($key, $value) use ($expLabels) {
        return match ($key) {
            'q' => __('Search').': '.$value,
            'skills' => __('Skills').': '.$value,
            'education' => __('Education').': '.$value,
            'location' => __('Location').': '.$value,
            'exp' => __('Experience').': '.($expLabels[$value] ?? $value),
            'availability' => \App\Models\User::availabilityLabel($value),
            'photo' => __('With photo'),
            'shortlisted' => __('My shortlist'),
            default => $value,
        };
    };
@endphp

{{-- ===== Header ===== --}}
<section class="relative overflow-hidden border-b border-blue-100 bg-gradient-to-br from-[#f4f6ff] to-[#fbf7ef]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_90%_0%,rgba(47,63,181,0.13),transparent_45%),radial-gradient(ellipse_at_0%_100%,rgba(126,224,184,0.28),transparent_45%)]"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-60 [background-image:linear-gradient(rgba(47,63,181,.05)_1px,transparent_1px),linear-gradient(90deg,rgba(47,63,181,.05)_1px,transparent_1px)] [background-size:36px_36px] [mask-image:linear-gradient(180deg,#000,transparent_85%)]"></div>
    <div class="container relative mx-auto px-4 py-12 sm:py-14">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-3.5 py-1.5 text-xs font-bold uppercase tracking-[.14em] text-blue-800"><span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_0_4px_rgba(52,211,153,.2)]"></span>{{ __('Recruiter workspace') }}</p>
                <h1 class="mt-4 text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">{{ __('Find Candidates') }}</h1>
                <p class="mt-3 text-base leading-7 text-slate-600">{{ __('Browse profiles shared by candidates who explicitly opted in to public visibility. Contact details and CVs are never public.') }}</p>
            </div>
            <div class="flex gap-3 self-start lg:self-auto">
                <div class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white/80 p-4 backdrop-blur">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-800 text-white"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a4 4 0 0 1 0 7.8m2 3.2a3.5 3.5 0 0 1 2 3.1V20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <div><p class="text-2xl font-black leading-none text-[#16205c]">{{ number_format($stats['total']) }}</p><p class="mt-1 text-[11px] font-bold uppercase tracking-wide text-slate-500">{{ __('Candidates') }}</p></div>
                </div>
                <div class="hidden items-center gap-3 rounded-2xl border border-slate-200/80 bg-white/80 p-4 backdrop-blur sm:flex">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-500 text-white"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="m5 12.5 4.5 4.5L19 7.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <div><p class="text-2xl font-black leading-none text-[#16205c]">{{ number_format($stats['available']) }}</p><p class="mt-1 text-[11px] font-bold uppercase tracking-wide text-slate-500">{{ __('Available soon') }}</p></div>
                </div>
            </div>
        </div>

        <form id="seekerFilters" method="GET" action="{{ route('job-seekers.index') }}" class="mt-8 rounded-2xl bg-[#16205c] p-2.5 shadow-xl shadow-blue-950/25">
            <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
                <label class="relative min-w-0">
                    <span class="sr-only">{{ __('Search') }}</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><path d="M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM21 21l-4.3-4.3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Name, title, skill or keyword') }}" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-3 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-emerald-200">
                </label>
                <label class="relative min-w-0">
                    <span class="sr-only">{{ __('Skills') }}</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><path d="M9 7l-5 5 5 5M15 7l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <input name="skills" value="{{ $filters['skills'] ?? '' }}" placeholder="{{ __('e.g. PHP, design, accounting') }}" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-3 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-emerald-200">
                </label>
                <label class="relative min-w-0">
                    <span class="sr-only">{{ __('Location') }}</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21Z M12 12a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <input name="location" list="seekerLocations" value="{{ $filters['location'] ?? '' }}" placeholder="{{ __('Location') }}" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-3 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-emerald-200">
                    <datalist id="seekerLocations">@foreach($locations as $loc)<option value="{{ $loc }}">@endforeach</datalist>
                </label>
                <button class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-emerald-300 px-6 text-sm font-bold text-[#16205c] transition hover:bg-emerald-400 focus:outline-none focus:ring-4 focus:ring-emerald-200 sm:col-span-2 lg:col-span-1">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.5"/><path d="m21 21-4.3-4.3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>{{ __('Search Candidates') }}
                </button>
            </div>
        </form>
    </div>
</section>

{{-- ===== Results ===== --}}
<section class="container mx-auto px-4 py-10">
    <div class="grid gap-8 lg:grid-cols-[260px_minmax(0,1fr)]">

        {{-- Sidebar filters --}}
        <aside>
            <button type="button" id="filterToggle" class="mb-3 flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-800 lg:hidden" aria-expanded="false" aria-controls="filterPanel">
                <span class="inline-flex items-center gap-2"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>{{ __('Filters') }} @if($activeFilters->count())<span class="rounded-full bg-blue-700 px-2 py-0.5 text-[11px] text-white">{{ $activeFilters->count() }}</span>@endif</span>
                <span aria-hidden="true">▾</span>
            </button>
            <div id="filterPanel" class="hidden space-y-5 rounded-2xl border border-slate-200/80 bg-white p-5 lg:sticky lg:top-24 lg:block">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-black uppercase tracking-wide text-slate-800">{{ __('Filters') }}</h2>
                    @if($hasFilters)<a href="{{ route('job-seekers.index') }}" class="text-xs font-semibold text-rose-600 hover:underline">{{ __('Clear all') }}</a>@endif
                </div>

                @if($isEmployer)
                    <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2.5 text-sm font-semibold text-amber-900">
                        <span class="inline-flex items-center gap-2">★ {{ __('My shortlist') }} <span class="rounded-full bg-white px-2 text-xs">{{ count($shortlistedIds) }}</span></span>
                        <input type="checkbox" form="seekerFilters" name="shortlisted" value="1" @checked(! empty($filters['shortlisted'])) class="js-autosubmit h-4 w-4 rounded border-amber-300 text-amber-600">
                    </label>
                @endif

                <fieldset>
                    <legend class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('Experience') }}</legend>
                    <div class="mt-2 space-y-1.5">
                        <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-700"><input type="radio" form="seekerFilters" name="exp" value="" @checked(empty($filters['exp'])) class="js-autosubmit text-blue-700"> {{ __('Any') }}</label>
                        @foreach($expLabels as $value => $label)
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-700"><input type="radio" form="seekerFilters" name="exp" value="{{ $value }}" @checked(($filters['exp'] ?? '') === $value) class="js-autosubmit text-blue-700"> {{ $label }}</label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="border-t border-slate-100 pt-4">
                    <legend class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('Availability') }}</legend>
                    <select form="seekerFilters" name="availability" class="js-autosubmit mt-2 w-full rounded-lg border border-slate-200 p-2.5 text-sm">
                        <option value="">{{ __('Any') }}</option>
                        @foreach(\App\Models\User::AVAILABILITY as $value)
                            <option value="{{ $value }}" @selected(($filters['availability'] ?? '') === $value)>{{ \App\Models\User::availabilityLabel($value) }}</option>
                        @endforeach
                    </select>
                </fieldset>

                <fieldset class="border-t border-slate-100 pt-4">
                    <legend class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('Education') }}</legend>
                    <input form="seekerFilters" name="education" value="{{ $filters['education'] ?? '' }}" placeholder="{{ __('e.g. BSc, Diploma, MBA') }}" class="mt-2 w-full rounded-lg border border-slate-200 p-2.5 text-sm">
                </fieldset>

                <label class="flex cursor-pointer items-center gap-2 border-t border-slate-100 pt-4 text-sm text-slate-700">
                    <input type="checkbox" form="seekerFilters" name="photo" value="1" @checked(! empty($filters['photo'])) class="js-autosubmit rounded text-blue-700"> {{ __('Only profiles with photo') }}
                </label>

                <button form="seekerFilters" class="w-full rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">{{ __('Apply filters') }}</button>
            </div>
        </aside>

        {{-- Candidate list --}}
        <div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-600">
                    @if($candidates->total())
                        <span class="font-semibold text-slate-800">{{ __('Showing :from–:to of :total candidates', ['from' => $candidates->firstItem(), 'to' => $candidates->lastItem(), 'total' => number_format($candidates->total())]) }}</span>
                    @else
                        {{ __('No candidates match your filters.') }}
                    @endif
                </p>
                <label class="flex items-center gap-2 text-sm text-slate-600">{{ __('Sort by') }}
                    <select form="seekerFilters" name="sort" class="js-autosubmit rounded-lg border border-slate-200 bg-white py-2 pl-3 pr-8 text-sm font-semibold text-slate-800">
                        @foreach($sortLabels as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['sort'] ?? 'recent') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            @if($hasFilters)
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($activeFilters as $key => $value)
                        <a href="{{ route('job-seekers.index', collect(request()->query())->except([$key, 'page'])->all()) }}" class="inline-flex items-center gap-1.5 rounded-full border border-blue-100 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-800 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">{{ $chipLabel($key, $value) }} <span aria-hidden="true">✕</span><span class="sr-only">{{ __('Remove filter') }}</span></a>
                    @endforeach
                </div>
            @endif

            <div class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($candidates as $candidate)
                    @php
                        $tone = $tones[$candidate->id % count($tones)];
                        $skills = $candidate->skillList();
                        $status = $invitationStatuses[$candidate->id] ?? null;
                        $isShortlisted = in_array($candidate->id, $shortlistedIds);
                        $availability = \App\Models\User::availabilityLabel($candidate->availability);
                    @endphp
                    <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.02] transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-950/[0.07]">
                        <div class="h-24 bg-gradient-to-br {{ $tone }}"><div class="h-full w-full bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.35),transparent_55%)]"></div></div>
                        <div class="flex flex-1 flex-col items-center px-5 pb-5 text-center">
                            <div class="-mt-14 flex w-full flex-col items-center gap-3">
                                @if($candidate->profile_photo_path)
                                    <img src="{{ route('job-seekers.photo', $candidate) }}" alt="{{ $candidate->name }}" loading="lazy" class="h-28 w-28 shrink-0 rounded-full bg-white object-cover ring-4 ring-white shadow-lg shadow-slate-900/15">
                                @else
                                    <span class="flex h-28 w-28 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $tone }} text-3xl font-black text-white ring-4 ring-white shadow-lg shadow-slate-900/15">{{ $initialsOf($candidate->name) }}</span>
                                @endif
                                <div class="w-full min-w-0">
                                    <h2 class="truncate text-lg font-bold text-slate-900">
                                        <a href="{{ route('job-seekers.show', $candidate) }}" class="transition hover:text-blue-700">{{ $candidate->name }}</a>
                                    </h2>
                                    @if($candidate->headline)
                                        <p class="line-clamp-1 text-sm font-medium text-slate-700" title="{{ $candidate->headline }}">{{ $candidate->headline }}</p>
                                    @elseif($candidate->work_experience)
                                        <p class="line-clamp-2 text-sm text-slate-500" title="{{ $candidate->work_experience }}">{{ $candidate->work_experience }}</p>
                                    @endif
                                </div>
                                @if($isEmployer)
                                    <form method="POST" action="{{ route('job-seekers.shortlist', $candidate) }}" class="js-shortlist absolute right-3 top-3 shrink-0">
                                        @csrf
                                        <button title="{{ $isShortlisted ? __('Remove from shortlist') : __('Add to shortlist') }}" aria-pressed="{{ $isShortlisted ? 'true' : 'false' }}" class="flex h-9 w-9 items-center justify-center rounded-full border text-lg transition {{ $isShortlisted ? 'border-amber-300 bg-amber-50 text-amber-500' : 'border-slate-200 text-slate-300 hover:border-amber-300 hover:text-amber-500' }}">★</button>
                                    </form>
                                @endif
                            </div>

                            <div class="mt-3 flex flex-wrap justify-center gap-x-4 gap-y-1.5 text-xs text-slate-500">
                                @if($candidate->location)
                                    <span class="inline-flex items-center gap-1"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-3.5 w-3.5"><path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21Z M12 12a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ $candidate->location }}</span>
                                @endif
                                @if(! is_null($candidate->experience_years))
                                    <span class="inline-flex items-center gap-1"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-3.5 w-3.5"><path d="M3.5 8.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM8 8.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ trans_choice(':count year experience|:count years experience', $candidate->experience_years, ['count' => $candidate->experience_years]) }}</span>
                                @endif
                            </div>

                            @if($availability)
                                <span class="mt-3 inline-flex w-fit items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $availabilityStyles[$candidate->availability] ?? '' }}"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $availability }}</span>
                            @endif

                            @if($skills->isNotEmpty())
                                <div class="mt-4 flex flex-wrap justify-center gap-1.5" title="{{ $candidate->skills }}">
                                    @foreach($skills->take(5) as $skill)
                                        <a href="{{ route('job-seekers.index', ['skills' => $skill]) }}" class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/10 transition hover:bg-blue-100">{{ $skill }}</a>
                                    @endforeach
                                    @if($skills->count() > 5)
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">+{{ $skills->count() - 5 }}</span>
                                    @endif
                                </div>
                            @endif

                            @if($candidate->education)
                                <div class="mt-4 flex justify-center gap-2.5 text-left text-sm">
                                    <span class="mt-0.5 shrink-0 text-slate-400"><span class="sr-only">{{ __('Education') }}</span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><path d="M2 9l10-5 10 5-10 5zM6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                    <span class="line-clamp-2 text-slate-600">{{ $candidate->education }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="grid gap-2 border-t border-slate-100 px-5 py-4 text-center">
                            <a href="{{ route('job-seekers.show', $candidate) }}" class="inline-flex w-full items-center justify-center gap-1 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800">{{ __('View Profile') }} <span class="transition group-hover:translate-x-0.5">→</span></a>
                            @if($isEmployer)
                                @if($status === 'pending')
                                    <span class="inline-flex justify-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ __('Invitation pending') }}</span>
                                @elseif($status === 'accepted')
                                    <a href="{{ route('job-seekers.show', $candidate) }}" class="inline-flex justify-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">✓ {{ __('Accepted — view contact') }}</a>
                                @else
                                    <button type="button" class="js-invite w-full rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-bold text-blue-700 transition hover:bg-blue-100" data-action="{{ route('job-seekers.invite', $candidate) }}" data-name="{{ $candidate->name }}">{{ $status === 'declined' ? __('Invite again') : __('Invite') }}</button>
                                @endif
                            @else
                                @guest
                                    <a href="{{ route('login') }}" class="text-center text-xs font-semibold text-slate-500 transition hover:text-blue-700">{{ __('Companies sign in to send an invitation.') }}</a>
                                @endguest
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full flex flex-col items-center rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-7 w-7"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h2 class="mt-4 text-lg font-bold text-slate-800">{{ __('No candidates found') }}</h2>
                        <p class="mt-1 max-w-md text-sm text-slate-500">{{ __('Try changing your filters, or check back later as candidates update their profiles.') }}</p>
                        @if($hasFilters)<a href="{{ route('job-seekers.index') }}" class="mt-5 rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">{{ __('Clear filters') }}</a>@endif
                    </div>
                @endforelse
            </div>

            @if($candidates->hasPages())
                <div class="mt-10">{{ $candidates->links() }}</div>
            @endif

            @auth
                @if(auth()->user()->role === 'job_seeker')
                    <div class="mt-10 flex flex-col items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50/60 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm text-slate-700">{{ __('Want employers to find you? Complete your profile and turn on profile visibility.') }}</p>
                        <a href="{{ route('profile.edit') }}" class="shrink-0 rounded-lg bg-blue-700 px-4 py-2 text-sm font-bold text-white">{{ __('Edit my profile') }}</a>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</section>

@if($isEmployer)
    {{-- Invitation modal --}}
    <dialog id="inviteDialog" class="max-h-[92vh] w-[min(92vw,540px)] overflow-y-auto rounded-2xl p-0 shadow-2xl backdrop:bg-slate-950/50">
        <form id="inviteForm" method="POST" class="p-6">
            @csrf
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-blue-700">{{ __('Hiring Invitation') }}</p>
                    <h2 class="mt-1 text-xl font-black text-slate-900">{{ __('Invite') }} <span id="inviteName"></span></h2>
                </div>
                <button type="button" class="js-close-invite rounded-full p-1 text-2xl leading-none text-slate-400 hover:text-slate-700" aria-label="{{ __('Close') }}">×</button>
            </div>
            <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('Email and phone stay private unless the candidate accepts your invitation.') }}</p>
            @include('partials.interview-fields')
            <label class="mt-3 block text-sm font-semibold text-slate-700">{{ __('Add an optional message') }}
                <textarea name="message" rows="5" maxlength="2000" placeholder="{{ __('Tell the candidate about the role, company and next steps.') }}" class="mt-1 w-full rounded-lg border border-slate-200 p-3 text-sm font-normal outline-none focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100"></textarea>
            </label>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" class="js-close-invite rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700">{{ __('Cancel') }}</button>
                <button class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-800">{{ __('Send Hiring Invitation') }}</button>
            </div>
        </form>
    </dialog>
@endif

<script>
(() => {
    const form = document.getElementById('seekerFilters');
    document.querySelectorAll('.js-autosubmit').forEach(el => el.addEventListener('change', () => form.requestSubmit ? form.requestSubmit() : form.submit()));

    // Drop empty fields so URLs stay clean.
    form.addEventListener('submit', () => {
        document.querySelectorAll('[form="seekerFilters"], #seekerFilters [name]').forEach(el => {
            if (((el.type === 'radio' || el.type === 'checkbox') && !el.checked) || el.value === '' || (el.name === 'sort' && el.value === 'recent')) el.disabled = true;
        });
    });

    const toggle = document.getElementById('filterToggle');
    const panel = document.getElementById('filterPanel');
    toggle?.addEventListener('click', () => {
        const open = panel.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    const dialog = document.getElementById('inviteDialog');
    if (dialog) {
        document.querySelectorAll('.js-invite').forEach(btn => btn.addEventListener('click', () => {
            document.getElementById('inviteForm').action = btn.dataset.action;
            document.getElementById('inviteName').textContent = btn.dataset.name;
            dialog.showModal();
        }));
        document.querySelectorAll('.js-close-invite').forEach(btn => btn.addEventListener('click', () => dialog.close()));
        dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
    }

    document.querySelectorAll('.js-shortlist').forEach(f => f.addEventListener('submit', async e => {
        e.preventDefault();
        const btn = f.querySelector('button');
        btn.disabled = true;
        try {
            const res = await fetch(f.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(f) });
            if (!res.ok) throw new Error();
            const data = await res.json();
            btn.setAttribute('aria-pressed', data.shortlisted ? 'true' : 'false');
            btn.title = data.shortlisted ? @json(__('Remove from shortlist')) : @json(__('Add to shortlist'));
            btn.className = 'flex h-9 w-9 items-center justify-center rounded-full border text-lg transition ' + (data.shortlisted ? 'border-amber-300 bg-amber-50 text-amber-500' : 'border-slate-200 text-slate-300 hover:border-amber-300 hover:text-amber-500');
        } catch (err) { f.submit(); }
        btn.disabled = false;
    }));
})();
</script>
@endsection