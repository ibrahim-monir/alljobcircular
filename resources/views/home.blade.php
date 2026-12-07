@extends('layouts.app')
@section('title', __('Find your next career').' | Job Khobor')
@section('content')
<section class="relative isolate overflow-hidden bg-[#0b1340] text-white">
 <img src="https://images.unsplash.com/photo-1748353671829-f64d0aa1bc51?ixlib=rb-4.1.0&q=70&fm=jpg&crop=entropy&cs=srgb&w=1920&auto=format" alt="" aria-hidden="true" fetchpriority="high" decoding="async" class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
 <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-r from-[#0b1340] via-[#0b1340]/90 to-[#16205c]/60"></div>
 <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-t from-[#0b1340]/80 via-transparent to-[#0b1340]/40"></div>
 <div aria-hidden="true" class="pointer-events-none absolute -left-32 bottom-0 -z-10 h-80 w-80 rounded-full bg-emerald-400/20 blur-3xl"></div>
 <div class="container relative mx-auto grid gap-8 px-4 py-16 sm:py-20 lg:py-24 lg:grid-cols-[minmax(0,1fr)_300px] lg:items-start">
  <div class="min-w-0">
   <p class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold uppercase tracking-[.14em] text-emerald-200 backdrop-blur"><span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_0_4px_rgba(52,211,153,.2)]"></span>{{ $settings->localized('hero_eyebrow') }}</p>
   <h1 class="mt-5 max-w-3xl text-4xl font-black leading-[1.05] tracking-tight text-white drop-shadow-sm sm:text-5xl lg:text-6xl">{{ $settings->localized('hero_title') }}</h1>
   <p class="mt-4 max-w-2xl text-base leading-7 text-indigo-100/90 sm:text-lg">{{ $settings->localized('hero_subtitle') }}</p>

   <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4">
    @foreach($stats as $stat)
    <article class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 p-3 backdrop-blur-md transition hover:-translate-y-0.5 hover:bg-white/15">
     <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-300 text-[#16205c]">
      @if($loop->index === 0)
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><rect x="3.5" y="7.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 7.5V5.8A1.8 1.8 0 0 1 9.8 4h4.4A1.8 1.8 0 0 1 16 5.8v1.7M3.5 12h17M10 12v2h4v-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      @elseif($loop->index === 1)
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M4 20V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v15M15 9h4a1 1 0 0 1 1 1v10M8 8h3m-3 4h3m-3 4h3m7-3h1m-1 3h1M2.5 20h19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      @elseif($loop->index === 2)
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a4 4 0 0 1 0 7.8m2 3.2a3.5 3.5 0 0 1 2 3.1V20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      @else
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M12 3l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 15.4 7.2 18l.9-5.4L4.2 8.7l5.4-.8z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
      @endif
     </span>
     <div class="min-w-0">
      <p class="text-xl font-black leading-none tracking-tight text-white sm:text-2xl">{{ $stat[0] }}</p>
      <p class="mt-1 line-clamp-2 text-[11px] font-bold uppercase leading-tight tracking-wide text-indigo-200" title="{{ $stat[1] }}">{{ $stat[1] }}</p>
     </div>
    </article>
    @endforeach
   </div>

   <form action="{{ route('jobs.index') }}" class="mt-7 grid gap-2 rounded-2xl bg-white/10 p-2.5 shadow-2xl shadow-black/30 ring-1 ring-white/20 backdrop-blur-md sm:grid-cols-2 md:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
    <label class="relative min-w-0 sm:col-span-2 md:col-span-1">
     <span class="sr-only">{{ __('Search by job title or company') }}</span>
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m21 21-4.3-4.3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
     <input name="q" value="{{ request('q') }}" list="home-job-search-suggestions" data-job-suggestion-list="home-job-search-suggestions" data-suggestions-url="{{ route('jobs.suggestions') }}" autocomplete="off" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-3 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-emerald-200" placeholder="{{ __('Search by job title or company') }}">
     <datalist id="home-job-search-suggestions"></datalist>
    </label>
    <label class="relative min-w-0">
     <span class="sr-only">{{ __('Location') }}</span>
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="2"/></svg>
     <select name="location" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-8 text-sm text-slate-700 outline-none focus:ring-4 focus:ring-emerald-200">
      <option value="">{{ __('All locations') }}</option>
      @foreach($locations->isNotEmpty() ? $locations : $divisionCounts->keys() as $location)<option value="{{ $location }}" @selected(request('location') === $location)>{{ $location }}</option>@endforeach
     </select>
    </label>
    <label class="relative min-w-0">
     <span class="sr-only">{{ __('All categories') }}</span>
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/></svg>
     <select name="category" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-8 text-sm text-slate-700 outline-none focus:ring-4 focus:ring-emerald-200">
      <option value="">{{ __('All categories') }}</option>
      @foreach($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach
     </select>
    </label>
    <button class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-emerald-300 px-7 text-sm font-bold text-[#16205c] transition hover:bg-emerald-400 focus:outline-none focus:ring-4 focus:ring-emerald-200 sm:col-span-2 md:col-span-1">
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.5"/><path d="m21 21-4.3-4.3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
     {{ __('Search jobs') }}
    </button>
   </form>

   <p class="mt-6 text-xs font-bold uppercase tracking-wider text-indigo-200">{{ __('Jobs by division') }}</p>
   <div class="mt-2 flex flex-wrap gap-2">
    @foreach($divisionCounts as $division => $count)
    <a href="{{ route('jobs.index', ['location' => $division]) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/10 px-3 py-1.5 text-sm font-semibold text-white backdrop-blur transition hover:border-emerald-300 hover:bg-white/20">{{ __($division) }} <span class="rounded-full bg-white/15 px-2 text-[11px] font-bold text-emerald-200">{{ $count }}</span></a>
    @endforeach
    <a href="{{ route('jobs.index', ['type' => 'Remote']) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-dashed border-white/30 px-3 py-1.5 text-sm font-semibold text-white transition hover:border-emerald-300 hover:bg-white/10"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z" stroke="currentColor" stroke-width="1.8"/></svg>{{ __('Remote') }}</a>
   </div>
  </div>

  <aside class="relative flex flex-col overflow-hidden rounded-2xl bg-[#0b1340]/75 p-5 text-white shadow-2xl shadow-black/30 ring-1 ring-white/15 backdrop-blur-md">
   <span aria-hidden="true" class="absolute -right-14 -top-14 h-40 w-40 rounded-full bg-rose-400/10"></span>
   @php
    $deadlineIsToday = $todayDeadlineJobs->isNotEmpty();
    $deadlineList = $deadlineIsToday ? $todayDeadlineJobs : $closingSoon->take(12);
   @endphp
   <div class="relative flex items-center justify-between gap-2">
    <h2 class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-[.14em] text-rose-300">
     <span class="relative flex h-2.5 w-2.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-75"></span><span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-rose-500"></span></span>
     {{ $deadlineIsToday ? __("Today's deadline") : __('Deadline approaching') }}
    </h2>
    <span class="rounded-full bg-white/10 px-2 py-0.5 text-xs font-bold">{{ $deadlineIsToday ? $todayDeadlineJobs->count() : $deadlineList->count() }}</span>
   </div>
   @if($deadlineList->isEmpty())
    <p class="relative mt-4 rounded-xl bg-white/5 p-4 text-sm text-indigo-100">{{ __('No job deadlines today. Check back tomorrow!') }}</p>
   @else
    <style>
 @keyframes jk-deadline-up { from { transform: translateY(0) } to { transform: translateY(-50%) } }
 .jk-deadline-track { animation: jk-deadline-up {{ max(12, $deadlineList->count() * 3) }}s linear infinite; }
 .jk-deadline:hover .jk-deadline-track, .jk-deadline:focus-within .jk-deadline-track { animation-play-state: paused; }
 @media (prefers-reduced-motion: reduce) { .jk-deadline-track { animation: none; } .jk-deadline { overflow-y: auto; } }
</style>
@php $deadlineSlides = $deadlineList->count() > 5; @endphp
<div class="jk-deadline relative mt-2 overflow-hidden @if($deadlineSlides) h-[360px] [mask-image:linear-gradient(180deg,transparent,#000_6%,#000_94%,transparent)] @endif">
 <ul class="@if($deadlineSlides) jk-deadline-track @endif">
  @foreach($deadlineSlides ? [0, 1] : [0] as $copy)
  @foreach($deadlineList as $job)
      @php $days = (int) now()->startOfDay()->diffInDays($job->deadline->copy()->startOfDay(), false); @endphp
      <li class="h-[72px] overflow-hidden" @if($copy) aria-hidden="true" @endif>
       <a href="{{ route('jobs.show', $job) }}" @if($copy) tabindex="-1" @endif class="group block h-full border-b border-white/10 py-2.5 transition hover:pl-1.5">
        <span class="flex items-start justify-between gap-2">
         <span class="line-clamp-2 text-sm font-semibold text-white group-hover:text-emerald-300">{{ $job->title }}</span>
         @if($days <= 0)
          <span class="mt-0.5 shrink-0 rounded bg-rose-500 px-1.5 py-0.5 text-[10px] font-extrabold uppercase text-white">{{ __('Today') }}</span>
         @elseif($days === 1)
          <span class="mt-0.5 shrink-0 rounded bg-amber-300 px-1.5 py-0.5 text-[10px] font-extrabold uppercase text-amber-950">{{ __('Tomorrow') }}</span>
         @else
          <span class="mt-0.5 shrink-0 rounded bg-white/10 px-1.5 py-0.5 text-[10px] font-bold text-indigo-100">{{ $job->deadline->format('d M') }}</span>
         @endif
        </span>
        <span class="mt-0.5 block truncate text-xs text-indigo-200/80">{{ $job->company_name }}@if($job->location_label) · {{ $job->location_label }}@endif</span>
       </a>
      </li>
     @endforeach
  @endforeach
 </ul>
</div>
   @endif
   <a href="{{ route('jobs.index', ['deadline_within' => $deadlineIsToday ? 1 : 7, 'sort' => 'deadline']) }}" class="relative mt-auto block rounded-xl bg-emerald-300 py-2.5 text-center text-sm font-bold text-[#16205c] transition hover:bg-emerald-400">{{ __('View all') }} →</a>
  </aside>
 </div>
 <a href="https://unsplash.com/photos/k4GxCWVO6eo?utm_source=jobkhobor&utm_medium=referral" target="_blank" rel="noopener nofollow" class="absolute bottom-2 right-3 text-[10px] text-white/40 hover:text-white/70">Photo: Serzill Hasan / Unsplash</a>
</section>

{{-- ===== Trust bar ===== --}}
<section class="border-b border-slate-100 bg-white">
 <div class="container mx-auto grid grid-cols-2 gap-x-4 gap-y-5 px-4 py-6 lg:grid-cols-4">
  @foreach([
   [__('Official circulars'), __('Collected from government and company notices'), 'M9 12l2 2 4-4M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6z', 'bg-emerald-50 text-emerald-700'],
   [__('Updated every day'), __('New jobs and deadlines checked daily'), 'M12 7v5l3 2M21 12a9 9 0 1 1-9-9 9 9 0 0 1 9 9z', 'bg-blue-50 text-blue-700'],
   [__('100% free for candidates'), __('Never pay anyone to apply for a job'), 'M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6', 'bg-amber-50 text-amber-700'],
   [__('Bangla & English'), __('Read every page in your language'), 'M3 5h12M9 3v2m1.5 0c-1 5-4 9-7.5 11m3-6c1.5 2.5 4 4.5 7 5.5M13 21l4.5-10L22 21m-7.5-3h6', 'bg-violet-50 text-violet-700'],
  ] as [$title, $text, $path, $tone])
   <div class="flex items-start gap-3">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $tone }}"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="{{ $path }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
    <span class="min-w-0">
     <span class="block text-sm font-bold text-slate-900">{{ $title }}</span>
     <span class="mt-0.5 block text-xs leading-5 text-slate-500">{{ $text }}</span>
    </span>
   </div>
  @endforeach
 </div>
</section>

{{-- ===== Quick browse ===== --}}
<section class="bg-slate-50/70">
 <div class="container mx-auto px-4 py-10">
  <div class="flex flex-wrap items-center justify-between gap-3">
   <h2 class="text-lg font-black tracking-tight text-slate-950">{{ __('Browse jobs quickly') }}</h2>
   <a href="{{ route('jobs.archive') }}" class="text-sm font-bold text-blue-700 hover:text-blue-800">{{ __('Expired circular archive') }} →</a>
  </div>
  <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-5">
   @foreach(collect($quickLinks)->filter(fn ($link) => $link[2] > 0 || $link[3]) as [$label, $url, $count, $highlight])
    <a href="{{ $url }}" class="group flex items-center justify-between gap-2 rounded-xl border px-3.5 py-3 text-sm font-semibold transition hover:-translate-y-0.5 hover:shadow-md {{ $highlight ? 'border-emerald-200 bg-emerald-50 text-emerald-900 hover:border-emerald-400' : 'border-slate-200 bg-white text-slate-800 hover:border-blue-300 hover:text-blue-800' }}">
     <span class="truncate">{{ $label }}</span>
     <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-bold {{ $highlight ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 group-hover:bg-blue-50 group-hover:text-blue-800' }}">{{ $count }}</span>
    </a>
   @endforeach
  </div>
 </div>
</section>
@php
 $catIcons = [
  'bank' => ['M3 10h18M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18M12 3l9 5H3z', 'from-amber-400 to-orange-500'],
  'education' => ['M2 9l10-5 10 5-10 5zM6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5M22 9v6', 'from-sky-400 to-blue-600'],
  'engineering' => ['M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z', 'from-slate-500 to-slate-700'],
  'government' => ['M3 21h18M4 21V10M20 21V10M8 21v-7M12 21v-7M16 21v-7M2 10l10-6 10 6z', 'from-emerald-500 to-green-700'],
  'health' => ['M12 21s-7-4.4-9.3-9A5.3 5.3 0 0 1 12 6.3 5.3 5.3 0 0 1 21.3 12C19 16.6 12 21 12 21zM12 10v5M9.5 12.5h5', 'from-rose-400 to-red-600'],
  'it' => ['M4 5h16v11H4zM2 20h20M9 9l-2 2 2 2M15 9l2 2-2 2', 'from-violet-500 to-indigo-600'],
  'international' => ['M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z', 'from-cyan-400 to-sky-600'],
  'marketing' => ['M4 10v4a1 1 0 0 0 1 1h2l6 4V5L7 9H5a1 1 0 0 0-1 1zM17 8.5a5 5 0 0 1 0 7M19.5 6a8.5 8.5 0 0 1 0 12', 'from-pink-400 to-fuchsia-600'],
  'ngo' => ['M12 21s-7-4.4-9.3-9A5.3 5.3 0 0 1 12 6.3 5.3 5.3 0 0 1 21.3 12C19 16.6 12 21 12 21z', 'from-teal-400 to-emerald-600'],
  'private' => ['M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16M15 9h4a1 1 0 0 1 1 1v11M8 8h3M8 12h3M8 16h3M2.5 21h19', 'from-blue-500 to-indigo-700'],
  'sales' => ['M3 3v18h18M7 15l4-4 3 3 6-6M15 8h5v5', 'from-lime-500 to-green-600'],
 ];
 $catIcon = function ($name) use ($catIcons) {
  $n = \Illuminate\Support\Str::lower($name);
  foreach ($catIcons as $key => $val) { if ($n === $key || \Illuminate\Support\Str::contains($n, $key)) return $val; }
  return ['M3.5 8.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM8 8.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2.5M3.5 13h17', 'from-indigo-400 to-blue-600'];
 };
@endphp

{{-- ===== Popular categories ===== --}}
<section class="bg-white">
 <div class="container mx-auto px-4 py-16">
  <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
   <div>
    <p class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-blue-700"><span class="h-px w-6 bg-blue-700"></span>{{ __('Browse by field') }}</p>
    <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('Popular categories') }}</h2>
    <p class="mt-2 text-slate-500">{{ $stats[0][0] }} {{ __('Active jobs') }} · {{ $stats[3][0] }} {{ __('Jobs posted in the last 7 days') }}</p>
   </div>
   <a class="group inline-flex items-center gap-2 self-start rounded-full border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-800 transition hover:border-blue-700 hover:text-blue-700 sm:self-auto" href="{{ route('jobs.index') }}">{{ __('All categories') }} <span class="transition group-hover:translate-x-0.5">→</span></a>
  </div>
  <div class="mt-9 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4">
   @forelse($categoryCounts as $categoryCount)
    @php
     [$iconPath, $iconColor] = $catIcon($categoryCount->category);
    @endphp
    <a href="{{ route('jobs.index', ['category' => $categoryCount->category]) }}" class="group relative flex items-center gap-4 overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 transition duration-300 hover:-translate-y-1 hover:border-transparent hover:shadow-2xl hover:shadow-blue-950/10 sm:p-5">
     <span aria-hidden="true" class="absolute inset-0 bg-gradient-to-br {{ $iconColor }} opacity-0 transition duration-300 group-hover:opacity-[0.06]"></span>
     <span class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $iconColor }} text-white shadow-lg shadow-slate-900/10 transition duration-300 group-hover:scale-110 sm:h-14 sm:w-14">
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-6 w-6 sm:h-7 sm:w-7"><path d="{{ $iconPath }}" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
     </span>
     <span class="relative min-w-0 flex-1">
      <span class="block truncate font-bold text-slate-900 transition group-hover:text-blue-700">{{ $categoryCount->category }}</span>
      <span class="mt-0.5 block truncate text-sm text-slate-500">{{ $categoryCount->jobs_count }} {{ (int) $categoryCount->jobs_count === 1 ? __('open position') : __('open positions') }}</span>
     </span>
     <span aria-hidden="true" class="relative hidden h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition group-hover:bg-blue-700 group-hover:text-white sm:flex">→</span>
    </a>
   @empty
    <p class="col-span-full text-slate-500">{{ __('Categories will be added soon.') }}</p>
   @endforelse
  </div>
 </div>
</section>

{{-- ===== Closing soon + circular updates ===== --}}
@php $latestUpdates = $latestUpdates ?? collect(); @endphp
<section class="bg-white">
 <div class="container mx-auto grid gap-6 px-4 pb-16 lg:grid-cols-2">
  {{-- Closing soon --}}
  <div class="flex flex-col rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
   <div class="flex items-start justify-between gap-3">
    <div>
     <p class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[.14em] text-rose-600"><span class="h-2 w-2 rounded-full bg-rose-500"></span>{{ __('Apply before it closes') }}</p>
     <h2 class="mt-1.5 text-2xl font-black tracking-tight text-slate-950">{{ __('Closing this week') }}</h2>
    </div>
    <a href="{{ route('jobs.index', ['deadline_within' => 7, 'sort' => 'deadline']) }}" class="shrink-0 rounded-full border border-slate-200 px-3.5 py-1.5 text-xs font-bold text-slate-700 transition hover:border-blue-700 hover:text-blue-700">{{ __('View all') }} →</a>
   </div>
   <ul class="mt-4 divide-y divide-slate-100">
    @forelse($closingSoon->take(6) as $job)
     @php $days = (int) now()->startOfDay()->diffInDays($job->deadline->copy()->startOfDay(), false); @endphp
     <li>
      <a href="{{ route('jobs.show', $job) }}" class="group flex items-center gap-3 py-3">
       <span class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl {{ $days <= 0 ? 'bg-rose-50 text-rose-700' : ($days === 1 ? 'bg-amber-50 text-amber-700' : 'bg-slate-50 text-slate-700') }}">
        <span class="text-base font-black leading-none">{{ $job->deadline->format('d') }}</span>
        <span class="mt-0.5 text-[10px] font-bold uppercase">{{ $job->deadline->translatedFormat('M') }}</span>
       </span>
       <span class="min-w-0 flex-1">
        <span class="block truncate text-sm font-bold text-slate-900 group-hover:text-blue-700">{{ $job->title }}</span>
        <span class="mt-0.5 block truncate text-xs text-slate-500">{{ $job->company_name }}@if($job->location_label) · {{ $job->location_label }}@endif</span>
       </span>
       <span class="shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold {{ $days <= 0 ? 'bg-rose-500 text-white' : ($days === 1 ? 'bg-amber-300 text-amber-950' : 'bg-slate-100 text-slate-600') }}">
        {{ $days <= 0 ? __('Today') : ($days === 1 ? __('Tomorrow') : __(':count days left', ['count' => $days])) }}
       </span>
      </a>
     </li>
    @empty
     <li class="py-6 text-sm text-slate-500">{{ __('No jobs are closing this week.') }}</li>
    @endforelse
   </ul>
  </div>

  {{-- Circular updates --}}
  <div class="flex flex-col rounded-3xl border border-slate-200 bg-gradient-to-b from-[#f4f6ff] to-white p-5 shadow-sm sm:p-6">
   <div class="flex items-start justify-between gap-3">
    <div>
     <p class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[.14em] text-blue-700"><span class="h-2 w-2 rounded-full bg-blue-600"></span>{{ __('Admit card · Exam · Result') }}</p>
     <h2 class="mt-1.5 text-2xl font-black tracking-tight text-slate-950">{{ __('Latest circular updates') }}</h2>
    </div>
    <a href="{{ route('updates.index') }}" class="shrink-0 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 transition hover:border-blue-700 hover:text-blue-700">{{ __('View all') }} →</a>
   </div>
   <ul class="mt-4 divide-y divide-slate-200/70">
    @forelse($latestUpdates as $update)
     <li>
      <a href="{{ route('jobs.show', $update->job->slug) }}#updates" class="group flex items-start gap-3 py-3">
       <span class="mt-0.5 shrink-0 rounded-md px-2 py-1 text-[11px] font-bold ring-1 ring-inset {{ $update->badgeClass() }}">{{ $update->typeLabel() }}</span>
       <span class="min-w-0 flex-1">
        <span class="line-clamp-2 text-sm font-bold text-slate-900 group-hover:text-blue-700">{{ $update->title }}</span>
        <span class="mt-0.5 block truncate text-xs text-slate-500">{{ $update->job->company_name }}@if($update->event_date) · {{ $update->event_date->translatedFormat('d M Y') }}@endif</span>
       </span>
      </a>
     </li>
    @empty
     <li class="py-4">
      <p class="text-sm leading-6 text-slate-500">{{ __('Admit card, exam date and result notices will appear here as soon as they are published.') }}</p>
      <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-3">
       @foreach(\App\Models\JobUpdate::TYPES as $typeKey => $typeName)
        <a href="{{ route('updates.index', ['type' => $typeKey]) }}" class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-800 transition hover:border-blue-300 hover:text-blue-700">{{ __($typeName) }} <span aria-hidden="true" class="text-slate-400">→</span></a>
       @endforeach
      </div>
     </li>
    @endforelse
   </ul>
   <p class="mt-auto rounded-xl bg-white/80 px-4 py-3 text-xs leading-5 text-slate-600 ring-1 ring-slate-200">{{ __('Tip: save a job and follow its admit card, exam date and result updates from your dashboard.') }}</p>
  </div>
 </div>
</section>

{{-- ===== Featured jobs ===== --}}
@if($featured->isNotEmpty())
<section class="relative overflow-hidden bg-[#f4f6ff]">
 <div aria-hidden="true" class="pointer-events-none absolute -right-40 top-10 h-96 w-96 rounded-full bg-blue-200/40 blur-3xl"></div>
 <div class="container relative mx-auto px-4 py-16">
  <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
   <div>
    <p class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-blue-700"><span class="h-px w-6 bg-blue-700"></span>{{ __('Handpicked opportunities') }}</p>
    <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ $settings->localized('featured_jobs_heading') }}</h2>
   </div>
   <a class="group inline-flex items-center gap-2 self-start rounded-full bg-blue-700 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-900/20 transition hover:bg-blue-800 sm:self-auto" href="{{ route('jobs.index', ['sort' => 'featured']) }}">{{ __('Load More Jobs') }} <span class="transition group-hover:translate-x-0.5">→</span></a>
  </div>
  <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
   @forelse($featured as $job)
    @include('jobs.featured-card', ['job' => $job, 'savedJobIds' => $savedJobIds, 'hideSalary' => true, 'hideVacancies' => true])
   @empty
    <p class="text-slate-500 sm:col-span-2 lg:col-span-3">{{ __('No featured jobs yet.') }}</p>
   @endforelse
  </div>
 </div>
</section>
@endif

@include('ads.banners', ['ads' => $homeTopAds])

{{-- ===== How it works ===== --}}
<section class="bg-white">
 <div class="container mx-auto px-4 py-16">
  <div class="mx-auto max-w-2xl text-center">
   <p class="text-sm font-bold uppercase tracking-wider text-blue-700">{{ __('How it works') }}</p>
   <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('Get hired in 3 simple steps') }}</h2>
   <p class="mt-3 text-slate-500">{{ __('Create your profile once and apply to any job in Bangladesh with a single click.') }}</p>
  </div>
  <ol class="relative mt-12 grid gap-6 md:grid-cols-3">
   <span aria-hidden="true" class="absolute left-[16%] right-[16%] top-8 hidden border-t-2 border-dashed border-slate-200 md:block"></span>
   @foreach([
    [__('Create your account'), __('Sign up free as a job seeker and build your profile with education, experience and skills.'), 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21a8 8 0 0 1 16 0M19 8v6M16 11h6'],
    [__('Search & apply'), __('Filter by category, location and job type, then apply with your saved CV in one click.'), 'M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM21 21l-4.3-4.3M8.5 11l2 2 3.5-4'],
    [__('Get hired'), __('Track every application from your dashboard and respond to employer invitations.'), 'M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4l-5.2 2.7 1-5.8-4.3-4.1 5.9-.9z'],
   ] as $i => [$title, $text, $path])
    <li class="relative flex flex-col items-center rounded-3xl border border-slate-100 bg-gradient-to-b from-white to-slate-50 p-7 text-center shadow-sm">
     <span class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-xl shadow-blue-900/25">
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-7 w-7"><path d="{{ $path }}" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <span class="absolute -right-2 -top-2 flex h-7 w-7 items-center justify-center rounded-full bg-emerald-300 text-xs font-black text-[#16205c] ring-4 ring-white">{{ $i + 1 }}</span>
     </span>
     <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $title }}</h3>
     <p class="mt-2 text-sm leading-6 text-slate-500">{{ $text }}</p>
    </li>
   @endforeach
  </ol>
 </div>
</section>

{{-- ===== Latest jobs ===== --}}
<section class="border-t border-slate-100 bg-white">
 <div class="container mx-auto px-4 py-16">
  <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
   <div>
    <p class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-blue-700"><span class="h-px w-6 bg-blue-700"></span>{{ __('Fresh opportunities') }}</p>
    <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ $settings->localized('latest_jobs_heading') }}</h2>
   </div>
   <a class="group inline-flex items-center gap-2 self-start rounded-full border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-800 transition hover:border-blue-700 hover:text-blue-700 sm:self-auto" href="{{ route('jobs.index', ['sort' => 'latest']) }}">{{ __('View all') }} <span class="transition group-hover:translate-x-0.5">→</span></a>
  </div>
  <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
   @forelse($jobs as $job)
    @include('jobs.card', ['job' => $job, 'savedJobIds' => $savedJobIds, 'hideSalary' => true, 'hideVacancies' => true])
   @empty
    <p class="text-slate-500">{{ __('No jobs found.') }}</p>
   @endforelse
  </div>
 </div>
</section>

@include('ads.banners', ['ads' => $homeInlineAds])

{{-- ===== Employer CTA ===== --}}
<section class="px-4 py-6">
 <div class="container relative mx-auto overflow-hidden rounded-[2rem] bg-[#16205c] px-6 py-12 text-white shadow-2xl shadow-blue-950/30 sm:px-12 lg:py-14">
  <div aria-hidden="true" class="pointer-events-none absolute inset-0">
   <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full bg-indigo-500/30 blur-3xl"></div>
   <div class="absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl"></div>
   <div class="absolute inset-0 opacity-25 [background-image:radial-gradient(rgba(255,255,255,.3)_1px,transparent_1px)] [background-size:24px_24px] [mask-image:linear-gradient(90deg,transparent,#000_60%)]"></div>
  </div>
  <div class="relative grid items-center gap-10 lg:grid-cols-[1.2fr_1fr]">
   <div>
    <p class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-300">{{ __('For employers') }}</p>
    <h2 class="mt-4 text-3xl font-black leading-tight tracking-tight sm:text-4xl">{{ __('Hiring? Reach job seekers across Bangladesh.') }}</h2>
    <p class="mt-4 max-w-xl text-indigo-100/90">{{ __('Post your job circular, review applications and invite candidates — all from one simple dashboard.') }}</p>
    <div class="mt-7 flex flex-wrap gap-3">
     @auth
      @if(in_array(auth()->user()->role, ['employer', 'admin']))
       <a href="{{ route('jobs.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-300 px-6 py-3 text-sm font-bold text-[#16205c] shadow-lg transition hover:-translate-y-0.5 hover:bg-emerald-200">{{ __('Post a Job') }} →</a>
      @else
       <a href="{{ route('companies.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-300 px-6 py-3 text-sm font-bold text-[#16205c] shadow-lg transition hover:-translate-y-0.5 hover:bg-emerald-200">{{ __('Companies') }} →</a>
      @endif
     @else
      <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-300 px-6 py-3 text-sm font-bold text-[#16205c] shadow-lg transition hover:-translate-y-0.5 hover:bg-emerald-200">{{ __('Post a Job') }} →</a>
     @endauth
     <a href="{{ route('job-seekers.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-6 py-3 text-sm font-bold text-white backdrop-blur transition hover:bg-white/20">{{ __('Browse candidates') }}</a>
    </div>
   </div>
   <ul class="grid gap-3 sm:grid-cols-2">
    @foreach([
     [__('Free job posting'), __('Publish circulars after a quick review.'), 'M12 5v14M5 12h14'],
     [__('Applicant tracking'), __('Shortlist, reject or select with one click.'), 'M9 11l3 3 8-8M20 12v7a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h11'],
     [__('Candidate search'), __('Find job seekers and invite them directly.'), 'M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM21 21l-4.3-4.3'],
     [__('Company profile'), __('Show your logo and story to every applicant.'), 'M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16M15 9h4a1 1 0 0 1 1 1v11M8 8h3M8 12h3M8 16h3'],
    ] as [$title, $text, $path])
     <li class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
      <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-300/15 text-emerald-300"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="{{ $path }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
      <p class="mt-3 font-bold">{{ $title }}</p>
      <p class="mt-1 text-sm text-indigo-200/80">{{ $text }}</p>
     </li>
    @endforeach
   </ul>
  </div>
 </div>
</section>

{{-- ===== Top companies ===== --}}
<section class="bg-white">
 <div class="container mx-auto px-4 py-16">
  <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
   <div>
    <p class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-blue-700"><span class="h-px w-6 bg-blue-700"></span>{{ __('Hiring companies') }}</p>
    <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('Top employers hiring now') }}</h2>
   </div>
   <a class="group inline-flex items-center gap-2 self-start rounded-full border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-800 transition hover:border-blue-700 hover:text-blue-700 sm:self-auto" href="{{ route('companies.index') }}">{{ __('All companies') }} <span class="transition group-hover:translate-x-0.5">→</span></a>
  </div>
  <div class="mt-9 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
   @forelse($companies as $company)
    @php
     $companyName = $company->company_name ?: $company->name;
    @endphp
    <a href="{{ route('companies.show', $company) }}" class="group flex flex-col items-center rounded-2xl border border-slate-200 bg-white p-5 text-center transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-950/5">
     @if($company->company_logo_path)
      <img src="{{ route('companies.logo', $company) }}" alt="" class="h-14 w-14 rounded-xl object-contain" loading="lazy">
     @else
      <span class="flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 text-xl font-black text-white">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($companyName, 0, 1)) }}</span>
     @endif
     <span class="mt-3 line-clamp-2 text-sm font-bold text-slate-900 transition group-hover:text-blue-700">{{ $companyName }}</span>
     <span class="mt-2 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">{{ $company->published_jobs_count }} {{ (int) $company->published_jobs_count === 1 ? __('open position') : __('open positions') }}</span>
    </a>
   @empty
    <p class="col-span-full text-slate-500">{{ __('Company listings will appear here when available.') }}</p>
   @endforelse
  </div>
 </div>
</section>

{{-- ===== FAQ ===== --}}
@php
 $faqs = [
  [__('Is Job Khobor free for job seekers?'), __('Yes. Searching circulars, creating a profile, saving jobs and applying through Job Khobor is completely free. We never ask candidates for money.')],
  [__('Where do the government job circulars come from?'), __('Government circulars are taken from notices published by the hiring office, ministry or department. Always check the official notice and apply only through the official link, such as Teletalk, given in the circular.')],
  [__('How do I apply for a job?'), __('Open the job and read the circular. Government jobs are applied for through the official link shown on the page. For private jobs you can apply on Job Khobor with your saved profile and CV, or follow the instructions in the circular.')],
  [__('Where can I find admit cards, exam dates and results?'), __('The Updates page lists the latest admit card, seat plan, exam date and result notices. Each notice is also shown on its own job page.')],
  [__('How can a company post a job?'), __('Create a company account, add your company and verify its phone number, then post the job. Every post is reviewed before it is published.')],
  [__('Someone asked me to pay money for a job. What should I do?'), __('Do not pay. Genuine employers do not take money for jobs outside the official application fee. Report the job from its page or contact us.')],
 ];
@endphp
<section class="border-t border-slate-100 bg-white">
 <div class="container mx-auto grid gap-10 px-4 py-16 lg:grid-cols-[minmax(0,.8fr)_minmax(0,1.2fr)]">
  <div>
   <p class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-blue-700"><span class="h-px w-6 bg-blue-700"></span>{{ __('FAQ') }}</p>
   <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('Frequently asked questions') }}</h2>
   <p class="mt-3 max-w-md text-slate-500">{{ __('Quick answers about finding and applying for jobs on Job Khobor.') }}</p>
   <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-800 transition hover:border-blue-700 hover:text-blue-700">{{ __('Still have a question? Contact us') }} →</a>
  </div>
  <div class="divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white">
   @foreach($faqs as [$q, $a])
    <details class="group px-5 py-1" @if($loop->first) open @endif>
     <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 text-left font-bold text-slate-900 [&::-webkit-details-marker]:hidden">
      {{ $q }}
      <span aria-hidden="true" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition group-open:rotate-45 group-open:bg-blue-700 group-open:text-white">+</span>
     </summary>
     <p class="pb-4 text-sm leading-6 text-slate-600">{{ $a }}</p>
    </details>
   @endforeach
  </div>
 </div>
</section>
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faqs)->map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]])->all()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>

{{-- ===== Career articles ===== --}}
@if($articles->isNotEmpty())
<section class="bg-[#fbf7ef]">
 <div class="container mx-auto px-4 py-16">
  <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
   <div>
    <p class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-blue-700"><span class="h-px w-6 bg-blue-700"></span>{{ __('Career Articles') }}</p>
    <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('Tips to grow your career') }}</h2>
   </div>
   <a class="group inline-flex items-center gap-2 self-start rounded-full border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-800 transition hover:border-blue-700 hover:text-blue-700 sm:self-auto" href="{{ route('articles.index') }}">{{ __('View all') }} <span class="transition group-hover:translate-x-0.5">→</span></a>
  </div>
  <div class="mt-9 grid gap-6 md:grid-cols-3">
   @foreach($articles as $article)
    <a href="{{ route('articles.show', $article) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/5">
     <span class="relative flex h-36 items-end bg-gradient-to-br {{ ['from-blue-600 to-indigo-700', 'from-emerald-500 to-teal-600', 'from-amber-400 to-orange-500'][$loop->index % 3] }} p-5">
      <span aria-hidden="true" class="absolute inset-0 opacity-30 [background-image:radial-gradient(rgba(255,255,255,.4)_1px,transparent_1px)] [background-size:18px_18px]"></span>
      <span class="relative rounded-full bg-white/20 px-3 py-1 text-xs font-bold text-white backdrop-blur">{{ $article->published_at?->translatedFormat('d M Y') }}</span>
     </span>
     <span class="flex flex-1 flex-col p-5">
      <span class="line-clamp-2 text-lg font-bold leading-snug text-slate-900 transition group-hover:text-blue-700">{{ $article->title }}</span>
      <span class="mt-2 line-clamp-3 text-sm leading-6 text-slate-500">{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 140) }}</span>
      <span class="mt-auto pt-4 text-sm font-bold text-blue-700">{{ __('Read more') }} →</span>
     </span>
    </a>
   @endforeach
  </div>
 </div>
</section>
@endif

{{-- ===== Job seeker CTA ===== --}}
@guest
<section class="bg-white">
 <div class="container mx-auto px-4 py-16">
  <div class="relative overflow-hidden rounded-[2rem] border border-blue-100 bg-gradient-to-br from-[#eef2ff] via-white to-[#ecfdf5] px-6 py-12 text-center sm:px-12">
   <div aria-hidden="true" class="pointer-events-none absolute -left-16 -top-16 h-56 w-56 rounded-full bg-blue-200/50 blur-3xl"></div>
   <div aria-hidden="true" class="pointer-events-none absolute -bottom-16 -right-16 h-56 w-56 rounded-full bg-emerald-200/60 blur-3xl"></div>
   <div class="relative mx-auto max-w-2xl">
    <h2 class="text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ __('Your next job is waiting for you') }}</h2>
    <p class="mt-3 text-slate-600">{{ __('Create a free account to save jobs, upload your CV and apply in one click.') }}</p>
    <div class="mt-7 flex flex-wrap justify-center gap-3">
     <a href="{{ route('register') }}" class="rounded-xl bg-blue-700 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-blue-900/20 transition hover:-translate-y-0.5 hover:bg-blue-800">{{ __('Create free account') }}</a>
     <a href="{{ route('jobs.index') }}" class="rounded-xl border border-slate-300 bg-white px-7 py-3 text-sm font-bold text-slate-800 transition hover:border-blue-700 hover:text-blue-700">{{ __('Find jobs') }}</a>
    </div>
   </div>
  </div>
 </div>
</section>
@endguest
@include('jobs._search-suggestions-script')
@endsection