@extends('layouts.app')
@section('title', __('Find your next career').' | All Job Circular')
@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-800 to-sky-600 text-white">
 <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-50 [background-image:radial-gradient(circle_at_15%_10%,rgba(147,197,253,0.35),transparent_28%),radial-gradient(circle_at_90%_85%,rgba(56,189,248,0.28),transparent_30%)]"></div>
 <div class="container relative mx-auto px-4 py-20 text-center">
  <p class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[.2em] text-blue-100 shadow-sm backdrop-blur">{{ $settings->localized('hero_eyebrow') }}</p>
  <h1 class="mt-5 text-4xl font-black tracking-tight sm:text-5xl md:text-6xl">{{ $settings->localized('hero_title') }}</h1>
  <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-blue-100 sm:text-lg">{{ $settings->localized('hero_subtitle') }}</p>
  <form action="{{ route('jobs.index') }}" class="mx-auto mt-9 flex max-w-5xl flex-col gap-2 rounded-2xl border border-white/70 bg-white p-2 text-left shadow-2xl shadow-blue-950/25 ring-1 ring-white/20 md:flex-row">
   <input name="q" value="{{ request('q') }}" class="min-w-0 flex-1 rounded-xl border border-transparent bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-300 focus:bg-white focus:ring-4 focus:ring-blue-100 md:bg-transparent" placeholder="{{ __('Search by job title or company') }}">
   <input name="location" value="{{ request('location') }}" class="min-w-0 rounded-xl border border-transparent bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-300 focus:bg-white focus:ring-4 focus:ring-blue-100 md:w-48 md:bg-transparent" placeholder="{{ __('Location') }}">
   <select name="category" class="min-w-0 rounded-xl border border-transparent bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-300 focus:bg-white focus:ring-4 focus:ring-blue-100 md:w-48 md:bg-transparent">
    <option value="">{{ __('All categories') }}</option>
    @foreach($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach
   </select>
   <button class="rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-orange-500/20 transition hover:-translate-y-0.5 hover:shadow-xl">{{ __('Search jobs') }}</button>
  </form>
  <p class="mt-5 text-sm font-medium text-blue-100">{{ __('Government Jobs') }} · {{ __('Private Jobs') }} · NGO · {{ __('Remote') }} · {{ __('Internship') }}</p>
 </div>
</section>
<div class="container mx-auto px-4 -mt-7 relative grid grid-cols-2 md:grid-cols-4 gap-3">
 @foreach($stats as $stat)
 <article class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white to-slate-50 p-5 shadow-lg shadow-slate-900/5 transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-900/10">
  <div class="flex items-start justify-between gap-3">
   <div class="min-w-0">
    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $stat[1] }}</p>
    <p class="mt-3 text-3xl font-black tracking-tight text-slate-900">{{ $stat[0] }}</p>
   </div>
   <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-blue-700 transition group-hover:border-blue-200 group-hover:bg-blue-100">
    @if($loop->index === 0)
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><rect x="3.5" y="7.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 7.5V5.8A1.8 1.8 0 0 1 9.8 4h4.4A1.8 1.8 0 0 1 16 5.8v1.7M3.5 12h17M10 12v2h4v-2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    @elseif($loop->index === 1)
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M4 20V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v15M15 9h4a1 1 0 0 1 1 1v10M8 8h3m-3 4h3m-3 4h3m7-3h1m-1 3h1M2.5 20h19" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    @elseif($loop->index === 2)
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a4 4 0 0 1 0 7.8m2 3.2a3.5 3.5 0 0 1 2 3.1V20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    @else
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><rect x="4" y="5" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 3v4m8-4v4M4 10h16m-12 4h3m-3 3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    @endif
   </span>
  </div>
  <div aria-hidden="true" class="absolute inset-x-5 bottom-0 h-px bg-gradient-to-r from-transparent via-blue-300/70 to-transparent opacity-0 transition group-hover:opacity-100"></div>
 </article>
 @endforeach
</div>
@include('ads.banners', ['ads' => $homeTopAds])
<section class="container mx-auto px-4 py-14">
 <div class="flex justify-between items-end mb-6"><div><p class="text-blue-700 font-bold text-sm">{{ __('Handpicked opportunities') }}</p><h2 class="text-3xl font-black mt-1">{{ $settings->localized('featured_jobs_heading') }}</h2></div><a class="text-blue-700 font-semibold" href="{{ route('jobs.index') }}">{{ __('All jobs') }} →</a></div>
 <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">@forelse($featured as $job) @include('jobs.card',['job'=>$job]) @empty <p class="text-slate-500">{{ __('No featured jobs yet.') }}</p> @endforelse</div>
</section>
@include('ads.banners', ['ads' => $homeInlineAds])
<section class="bg-white"><div class="container mx-auto px-4 py-14"><div class="flex justify-between items-end mb-6"><div><p class="text-blue-700 font-bold text-sm">{{ __('Fresh opportunities') }}</p><h2 class="text-3xl font-black mt-1">{{ $settings->localized('latest_jobs_heading') }}</h2></div><a class="text-blue-700 font-semibold" href="{{ route('jobs.index') }}">{{ __('View all') }} →</a></div><div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">@forelse($jobs as $job) @include('jobs.card',['job'=>$job]) @empty <p>{{ __('No jobs found.') }}</p> @endforelse</div></div></section>
<section class="container mx-auto px-4 py-14">
 <div class="flex items-end justify-between mb-6"><div><p class="text-blue-700 font-bold text-sm">{{ __('Browse by field') }}</p><h2 class="text-3xl font-black mt-1">{{ __('Popular categories') }}</h2></div><a class="text-blue-700 font-semibold" href="{{ route('jobs.index') }}">{{ __('All categories') }} →</a></div>
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">@forelse($categories as $category)<a href="{{ route('jobs.index',['category'=>$category]) }}" class="rounded-xl border bg-white p-4 font-semibold hover:border-blue-400">{{ $category }}</a>@empty<p class="text-slate-500">{{ __('Categories will be added soon.') }}</p>@endforelse</div>
</section>
<section class="bg-white"><div class="container mx-auto px-4 py-14">
 <div class="flex items-end justify-between mb-6"><div><p class="text-blue-700 font-bold text-sm">{{ __('Hiring companies') }}</p><h2 class="text-3xl font-black mt-1">{{ __('Employer companies') }}</h2></div><a class="text-blue-700 font-semibold" href="{{ route('companies.index') }}">{{ __('All companies') }} →</a></div>
 <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">@forelse($companies as $company)<a href="{{ route('companies.show',$company) }}" class="rounded-xl border p-4 text-center hover:border-blue-400">@if($company->company_logo_path)<img src="{{ route('companies.logo',$company) }}" alt="" class="mx-auto mb-2 h-12 w-12 object-contain">@endif<span class="font-semibold">{{ $company->company_name ?: $company->name }}</span></a>@empty<p class="text-slate-500">{{ __('Company listings will appear here when available.') }}</p>@endforelse</div>
</div></section>
@endsection
