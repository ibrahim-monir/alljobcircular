@extends('layouts.app')
@section('title', (request('category') ? __(request('category')).' '.__('Jobs') : __('All Jobs')).' | Job Khobor')
@section('content')
@php
 $currentCategory = request('category');
 $heading = $currentCategory ? __($currentCategory).' '.__('Jobs') : __('All job listings');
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
    <input form="job-filters" type="search" name="q" value="{{ request('q') }}" list="job-header-suggestions" data-job-suggestion-list="job-header-suggestions" data-suggestions-url="{{ route('jobs.suggestions') }}" autocomplete="off" placeholder="{{ $currentCategory === 'Government' ? __('Search government organizations or posts') : __('Search by post, office or company') }}" class="h-11 w-full border-0 bg-transparent px-3 text-[15px] text-slate-900 outline-none placeholder:text-slate-400 focus:ring-0">
    <datalist id="job-header-suggestions"></datalist>
   </label>
   @if($currentCategory)<input form="job-filters" type="hidden" name="category" value="{{ $currentCategory }}">@endif
   <button form="job-filters" class="h-11 shrink-0 rounded-lg bg-[#0E6B43] px-6 text-sm font-semibold text-white hover:bg-[#0B5636] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#0E6B43]/30">{{ __('Search') }}</button>
  </div>
 </div>
</section>

<section class="container mx-auto px-4 pb-14 pt-6">
 @include('jobs._search-filters', ['searchAction' => route('jobs.index'), 'suggestionListId' => 'job-filter-suggestions'])
 @include('jobs._search-history')

 {{-- ===== Result count ===== --}}
 <div class="flex flex-wrap items-center gap-2 text-sm">
  <p class="mr-2 text-slate-600"><b class="text-base font-bold text-slate-900">{{ number_format($jobs->total()) }}</b> {{ __('jobs found') }}</p>
  <a href="{{ route('jobs.archive') }}" class="font-semibold text-blue-700 hover:underline">{{ __('Expired jobs archive') }}</a>
 </div>

 @if(auth()->user()?->role === 'job_seeker' && (request()->filled('q') || request()->filled('category') || request()->filled('location')))
  <form method="POST" action="{{ route('job-alerts.store') }}" class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4">
   @csrf
   <input type="hidden" name="keywords" value="{{ request('q') }}">
   <input type="hidden" name="category" value="{{ request('category') }}">
   <input type="hidden" name="location" value="{{ request('location') }}">
   <p class="text-sm text-slate-700">{{ __('Get an email when a new job matches this search.') }}</p>
   <button class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white hover:bg-blue-800">{{ __('Save search & create alert') }}</button>
  </form>
 @endif

 @include('ads.banners', ['ads' => $jobInlineAds])

 {{-- ===== Card grid ===== --}}
 <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
  @forelse($jobs as $job)
   @include('jobs._archive-card', ['job' => $job, 'savedJobIds' => $savedJobIds, 'showSectorRibbon' => $showSectorRibbon])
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
@include('jobs._search-suggestions-script')
@endsection
