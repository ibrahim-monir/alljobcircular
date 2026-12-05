@extends('layouts.app')
@section('title', (request('category') ? __(request('category')).' '.__('Jobs') : __('All Jobs')).' | Job Khobor')
@section('content')
@php
 $jobTypes = ['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'];
 $postedOptions = [1 => 'Last 24 hours', 7 => 'Last 7 days', 30 => 'Last 30 days', 90 => 'Last 90 days'];
 $deadlineOptions = [1 => 'Closing in 1 day', 7 => 'Closing in 7 days', 30 => 'Closing in 30 days'];
 $currentCategory = request('category');
 $heading = $currentCategory ? __($currentCategory).' '.__('Jobs') : __('All job listings');
 // Active filter chips (label => url without that filter)
 $chipLabels = [
  'q' => fn ($v) => '“'.$v.'”', 'location' => fn ($v) => $v, 'category' => fn ($v) => __($v), 'type' => fn ($v) => __($v),
  'min_salary' => fn ($v) => '≥ ৳'.number_format((float) $v), 'max_salary' => fn ($v) => '≤ ৳'.number_format((float) $v),
  'experience' => fn ($v) => $v, 'education' => fn ($v) => $v,
  'posted_within' => fn ($v) => __($postedOptions[$v] ?? ''), 'deadline_within' => fn ($v) => __($deadlineOptions[$v] ?? ''),
 ];
 $chips = collect($chipLabels)->filter(fn ($f, $key) => filled(request($key)))->map(fn ($f, $key) => [
  'label' => $f(request($key)),
  'url' => route('jobs.index', collect(request()->except([$key, 'page']))->filter(fn ($v) => filled($v))->all()),
 ]);
 $advancedCount = collect(['type', 'min_salary', 'max_salary', 'experience', 'education', 'posted_within', 'deadline_within'])->filter(fn ($k) => filled(request($k)))->count();
 $preferred = ['Government', 'Private', 'Bank', 'NGO'];
 $tabCats = collect($preferred)->filter(fn ($c) => ($categoryCounts[$c] ?? 0) > 0)
  ->merge(collect($categoryCounts)->keys()->diff($preferred)->sort())->values();
 $tabUrl = fn ($cat) => route('jobs.index', collect(request()->except(['category', 'page']))->filter(fn ($v) => filled($v))->merge($cat ? ['category' => $cat] : [])->all());
 $field = 'h-11 w-full rounded-xl border-0 bg-slate-100 px-3 text-sm text-slate-800 outline-none placeholder:text-slate-500 focus:bg-white focus:ring-2 focus:ring-[#0E6B43]';
@endphp

<form id="job-filters" method="GET" action="{{ route('jobs.index') }}"></form>

{{-- ===== Breadcrumb + search (Teletalk-style header strip) ===== --}}
<section class="border-b border-slate-200 bg-[#F6F7F8]">
 <div class="container mx-auto flex flex-col gap-4 px-4 py-4 lg:flex-row lg:items-center lg:justify-between">
  <div>
   <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-2 text-[15px]">
    <a href="{{ route('home') }}" class="text-[#0E6B43] hover:underline">{{ __('Home') }}</a>
    <span class="text-slate-400" aria-hidden="true">/</span>
    @if($currentCategory)
     <a href="{{ route('jobs.index') }}" class="text-[#0E6B43] hover:underline">{{ __('Jobs') }}</a>
     <span class="text-slate-400" aria-hidden="true">/</span>
     <span class="font-medium text-slate-900">{{ __($currentCategory) }}</span>
    @else
     <span class="font-medium text-slate-900">{{ __('Jobs') }}</span>
    @endif
   </nav>
   <h1 class="sr-only">{{ $heading }}</h1>
  </div>
  <div class="flex w-full items-center rounded-xl bg-white p-1.5 shadow-[0_2px_10px_rgba(15,23,42,0.08)] ring-1 ring-slate-200 lg:max-w-[560px]">
   <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="ml-3 h-5 w-5 shrink-0 text-slate-400"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.8"/><path d="m14 14 3.5 3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
   <label class="min-w-0 flex-1">
    <span class="sr-only">{{ __('Search jobs') }}</span>
    <input form="job-filters" type="search" name="q" value="{{ request('q') }}" placeholder="{{ $currentCategory === 'Government' ? __('Search government organizations or posts') : __('Search by post, office or company') }}" class="h-11 w-full border-0 bg-transparent px-3 text-[15px] text-slate-900 outline-none placeholder:text-slate-400 focus:ring-0">
   </label>
   @if($currentCategory)<input form="job-filters" type="hidden" name="category" value="{{ $currentCategory }}">@endif
   <button form="job-filters" class="h-11 shrink-0 rounded-lg bg-[#0E6B43] px-6 text-sm font-semibold text-white hover:bg-[#0B5636] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#0E6B43]/30">{{ __('Search') }}</button>
  </div>
 </div>
</section>

<section class="container mx-auto px-4 pb-14 pt-6">
 {{-- ===== Category tabs + quick filters ===== --}}
 <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
  <nav aria-label="{{ __('Categories') }}" class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-1 [scrollbar-width:none]">
   @php($tab = 'inline-flex shrink-0 items-center gap-1.5 rounded-full px-4 py-2 text-sm font-medium ring-1 transition')
   <a href="{{ $tabUrl(null) }}" class="{{ $tab }} {{ ! $currentCategory ? 'bg-[#0E6B43] text-white ring-[#0E6B43]' : 'bg-white text-slate-700 ring-slate-200 hover:ring-slate-400' }}">{{ __('All jobs') }}</a>
   @foreach($tabCats as $cat)
    <a href="{{ $tabUrl($cat) }}" class="{{ $tab }} {{ $currentCategory === $cat ? 'bg-[#0E6B43] text-white ring-[#0E6B43]' : 'bg-white text-slate-700 ring-slate-200 hover:ring-slate-400' }}" @if($currentCategory === $cat) aria-current="page" @endif>
     {{ __($cat) }} <span class="tabular-nums {{ $currentCategory === $cat ? 'text-white/70' : 'text-slate-400' }}">{{ $categoryCounts[$cat] }}</span>
    </a>
   @endforeach
  </nav>

  <div class="flex flex-wrap items-center gap-2">
   <label class="sr-only" for="loc-filter">{{ __('Location') }}</label>
   <select id="loc-filter" form="job-filters" name="location" onchange="this.form.submit()" class="h-10 rounded-full border-0 bg-white pl-4 pr-9 text-sm text-slate-700 ring-1 ring-slate-200 focus:ring-2 focus:ring-[#0E6B43]">
    <option value="">{{ __('All locations') }}</option>
    @foreach($locations as $loc)<option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>@endforeach
   </select>
   <label class="sr-only" for="sort-filter">{{ __('Sort by') }}</label>
   <select id="sort-filter" form="job-filters" name="sort" onchange="this.form.submit()" class="h-10 rounded-full border-0 bg-white pl-4 pr-9 text-sm text-slate-700 ring-1 ring-slate-200 focus:ring-2 focus:ring-[#0E6B43]">
    <option value="featured" @selected(request('sort', 'featured') === 'featured')>{{ __('Featured first') }}</option>
    <option value="latest" @selected(request('sort') === 'latest')>{{ __('Latest jobs') }}</option>
    <option value="deadline" @selected(request('sort') === 'deadline')>{{ __('Deadline approaching') }}</option>
    <option value="oldest" @selected(request('sort') === 'oldest')>{{ __('Oldest jobs') }}</option>
   </select>

   {{-- More filters (job type, salary, experience, dates) --}}
   <details class="group relative" @if($advancedCount) open @endif>
    <summary class="flex h-10 cursor-pointer list-none items-center gap-2 rounded-full bg-white px-4 text-sm font-medium text-slate-700 ring-1 ring-slate-200 hover:ring-slate-400 [&::-webkit-details-marker]:hidden">
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
     {{ __('More filters') }}@if($advancedCount)<span class="rounded-full bg-[#0E6B43] px-1.5 text-xs text-white">{{ $advancedCount }}</span>@endif
    </summary>
    <div class="absolute right-0 z-20 mt-2 w-[min(92vw,340px)] space-y-5 rounded-2xl bg-white p-5 shadow-xl ring-1 ring-slate-200">
     <fieldset>
      <legend class="text-sm font-semibold text-slate-900">{{ __('Job type') }}</legend>
      <div class="mt-2 flex flex-wrap gap-2">
       @foreach(array_merge([''], $jobTypes) as $type)
        <label class="cursor-pointer">
         <input form="job-filters" type="radio" name="type" value="{{ $type }}" class="peer sr-only" @checked((string) request('type') === $type)>
         <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200 peer-checked:bg-[#0E6B43] peer-checked:text-white peer-checked:ring-[#0E6B43] peer-focus-visible:ring-2">{{ $type === '' ? __('Any') : __($type) }}</span>
        </label>
       @endforeach
      </div>
     </fieldset>
     <fieldset>
      <legend class="text-sm font-semibold text-slate-900">{{ __('Salary (BDT)') }}</legend>
      <div class="mt-2 grid grid-cols-2 gap-2">
       <input form="job-filters" type="number" name="min_salary" value="{{ request('min_salary') }}" min="0" step="0.01" placeholder="{{ __('Min') }}" aria-label="{{ __('Minimum salary (BDT)') }}" class="{{ $field }}">
       <input form="job-filters" type="number" name="max_salary" value="{{ request('max_salary') }}" min="0" step="0.01" placeholder="{{ __('Max') }}" aria-label="{{ __('Maximum salary (BDT)') }}" class="{{ $field }}">
      </div>
     </fieldset>
     <fieldset class="grid grid-cols-2 gap-2">
      <legend class="mb-2 text-sm font-semibold text-slate-900">{{ __('Experience') }} &amp; {{ __('Education') }}</legend>
      <input form="job-filters" name="experience" value="{{ request('experience') }}" placeholder="{{ __('Experience') }}" aria-label="{{ __('Experience') }}" class="{{ $field }}">
      <input form="job-filters" name="education" value="{{ request('education') }}" placeholder="{{ __('Education') }}" aria-label="{{ __('Education') }}" class="{{ $field }}">
     </fieldset>
     <fieldset class="grid grid-cols-2 gap-2">
      <legend class="mb-2 text-sm font-semibold text-slate-900">{{ __('Date') }}</legend>
      <select form="job-filters" name="posted_within" aria-label="{{ __('Any posting date') }}" class="{{ $field }}">
       <option value="">{{ __('Any posting date') }}</option>
       @foreach($postedOptions as $days => $label)<option value="{{ $days }}" @selected((string) request('posted_within') === (string) $days)>{{ __($label) }}</option>@endforeach
      </select>
      <select form="job-filters" name="deadline_within" aria-label="{{ __('Any deadline') }}" class="{{ $field }}">
       <option value="">{{ __('Any deadline') }}</option>
       @foreach($deadlineOptions as $days => $label)<option value="{{ $days }}" @selected((string) request('deadline_within') === (string) $days)>{{ __($label) }}</option>@endforeach
      </select>
     </fieldset>
     <button form="job-filters" class="w-full rounded-xl bg-[#0E6B43] py-2.5 text-sm font-semibold text-white hover:bg-[#0B5636]">{{ __('Apply filters') }}</button>
    </div>
   </details>
  </div>
 </div>

 {{-- ===== Result count + active filters ===== --}}
 <div class="mt-5 flex flex-wrap items-center gap-2 text-sm">
  <p class="mr-2 text-slate-600"><b class="text-base font-bold text-slate-900">{{ number_format($jobs->total()) }}</b> {{ __('jobs found') }}</p>
  @foreach($chips as $chip)
   <a href="{{ $chip['url'] }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#EAF4EE] px-3 py-1 text-xs font-medium text-[#0E6B43] hover:bg-rose-50 hover:text-rose-700">{{ $chip['label'] }} <span aria-hidden="true">✕</span><span class="sr-only">{{ __('Clear') }}</span></a>
  @endforeach
  @if($chips->isNotEmpty())<a href="{{ route('jobs.index') }}" class="text-xs font-medium text-slate-500 hover:text-rose-600">{{ __('Clear all') }}</a>@endif
 </div>

 @include('ads.banners', ['ads' => $jobInlineAds])

 {{-- ===== Card grid ===== --}}
 <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
  @forelse($jobs as $job)
   @include('jobs._archive-card', ['job' => $job, 'savedJobIds' => $savedJobIds])
  @empty
   <div class="col-span-full flex flex-col items-center rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-7 w-7"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m21 21-4.3-4.3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
    <p class="mt-4 font-semibold text-slate-700">{{ __('Your search did not match any jobs.') }}</p>
    <a href="{{ route('jobs.index') }}" class="mt-5 rounded-xl bg-[#0E6B43] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#0B5636]">{{ __('Clear all') }}</a>
   </div>
  @endforelse
 </div>

 @if($jobs->hasPages())
  <div class="mt-10">{{ $jobs->links() }}</div>
 @endif
</section>
@endsection
