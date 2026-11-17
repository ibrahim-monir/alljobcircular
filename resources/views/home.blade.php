@extends('layouts.app')
@section('title', __('Find your next career').' | All Job Circular')
@section('content')
<section class="relative overflow-hidden border-b border-blue-100 bg-[#f7f4e9] text-slate-900">
 <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_8%_0%,rgba(191,219,254,0.42),transparent_38%),radial-gradient(ellipse_at_100%_90%,rgba(251,207,191,0.5),transparent_34%)]"></div>
 <div class="container relative mx-auto px-4 py-12 sm:py-14">
  <div class="max-w-3xl">
   <p class="inline-flex items-center rounded-full border border-blue-200 bg-white/70 px-3 py-1.5 text-xs font-bold uppercase tracking-[.16em] text-blue-800">{{ $settings->localized('hero_eyebrow') }}</p>
   <h1 class="mt-4 text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">{{ $settings->localized('hero_title') }}</h1>
   <p class="mt-3 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">{{ $settings->localized('hero_subtitle') }}</p>
  </div>
  <div class="mt-7 flex flex-wrap gap-x-7 gap-y-4 sm:gap-x-9">
   @foreach($stats as $stat)
   <article class="flex min-w-[calc(50%-0.875rem)] items-center gap-3 sm:min-w-0">
    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2 border-blue-700 bg-white text-blue-800 shadow-[inset_0_0_0_3px_#dbeafe]">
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
    <div class="min-w-0">
     <p class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $stat[1] }}</p>
     <p class="mt-0.5 text-xl font-black tracking-tight text-blue-800 sm:text-2xl">{{ $stat[0] }}</p>
    </div>
   </article>
   @endforeach
  </div>
  <form action="{{ route('jobs.index') }}" class="mt-7 grid gap-2 rounded-xl bg-[#285b94] p-2 shadow-xl shadow-blue-950/15 sm:grid-cols-2 md:grid-cols-[minmax(0,1.35fr)_minmax(0,0.8fr)_minmax(0,0.9fr)_auto]">
   <input name="q" value="{{ request('q') }}" class="min-w-0 rounded-lg border border-transparent bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-200 focus:ring-4 focus:ring-blue-100" placeholder="{{ __('Search by job title or company') }}">
   <input name="location" value="{{ request('location') }}" class="min-w-0 rounded-lg border border-transparent bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-200 focus:ring-4 focus:ring-blue-100" placeholder="{{ __('Location') }}">
   <select name="category" class="min-w-0 rounded-lg border border-transparent bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-200 focus:ring-4 focus:ring-blue-100">
    <option value="">{{ __('All categories') }}</option>
    @foreach($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach
   </select>
   <button class="rounded-lg bg-emerald-200 px-7 py-3 text-sm font-bold text-slate-900 shadow-sm transition hover:bg-emerald-100 focus:outline-none focus:ring-4 focus:ring-emerald-100">{{ __('Search jobs') }}</button>
  </form>
  <p class="mt-4 flex flex-wrap gap-2 text-sm font-semibold text-slate-600">
   <span class="rounded-md bg-white/80 px-2.5 py-1 text-blue-800 shadow-sm">{{ __('Government Jobs') }}</span>
   <span class="rounded-md bg-white/80 px-2.5 py-1 text-blue-800 shadow-sm">{{ __('Private Jobs') }}</span>
   <span class="rounded-md bg-white/80 px-2.5 py-1 text-blue-800 shadow-sm">NGO</span>
   <span class="rounded-md bg-white/80 px-2.5 py-1 text-blue-800 shadow-sm">{{ __('Remote') }}</span>
   <span class="rounded-md bg-white/80 px-2.5 py-1 text-blue-800 shadow-sm">{{ __('Internship') }}</span>
  </p>
 </div>
</section>
<section class="bg-white">
 <div class="container mx-auto px-4 py-12 sm:py-14">
  <div class="mb-8 text-center">
   <p class="text-sm font-bold text-blue-700">{{ __('Browse by field') }}</p>
   <h2 class="mt-1 text-3xl font-black tracking-tight text-slate-900">{{ __('Popular categories') }}</h2>
   <p class="mt-2 text-sm text-slate-500">{{ $stats[0][0] }} {{ __('Active jobs') }} · {{ $stats[3][0] }} {{ __('Jobs posted in the last 7 days') }}</p>
   <a class="mt-3 inline-flex text-sm font-semibold text-blue-700 transition hover:text-blue-900" href="{{ route('jobs.index') }}">{{ __('All categories') }} →</a>
  </div>
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
   @forelse($categoryCounts as $categoryCount)
   <a href="{{ route('jobs.index', ['category' => $categoryCount->category]) }}" class="group flex min-h-28 items-center gap-5 rounded-xl border border-slate-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-lg hover:shadow-slate-900/5">
    <span class="flex h-[70px] w-[70px] shrink-0 items-center justify-center rounded-lg bg-slate-100 text-blue-600 transition group-hover:bg-blue-50">
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-7 w-7"><rect x="3.5" y="7" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M8 7V5.8A1.8 1.8 0 0 1 9.8 4h4.4A1.8 1.8 0 0 1 16 5.8V7m-12.5 5h17M10 12v2h4v-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </span>
    <span class="min-w-0">
     <span class="block truncate font-semibold text-slate-900 transition group-hover:text-blue-700">{{ $categoryCount->category }}</span>
     <span class="mt-1 block text-sm text-slate-500">{{ $categoryCount->jobs_count }} {{ (int) $categoryCount->jobs_count === 1 ? __('open position') : __('open positions') }}</span>
    </span>
   </a>
   @empty
   <p class="text-slate-500 sm:col-span-2 lg:col-span-3">{{ __('Categories will be added soon.') }}</p>
   @endforelse
  </div>
 </div>
</section>
<section class="container mx-auto px-4 py-14">
 <div class="mb-8 text-center"><h2 class="text-3xl font-black text-slate-900">{{ $settings->localized('featured_jobs_heading') }}</h2><p class="mt-2 text-sm text-slate-500">{{ __('Handpicked opportunities') }}</p></div>
 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
  @forelse($featured as $job)
   @include('jobs.featured-card',['job'=>$job, 'savedJobIds'=>$savedJobIds])
  @empty
   <p class="text-slate-500 sm:col-span-2 lg:col-span-3">{{ __('No featured jobs yet.') }}</p>
  @endforelse
 </div>
 <div class="mt-8 flex justify-center">
  <a class="inline-flex items-center gap-2 rounded-lg bg-blue-700 px-6 py-3 text-sm font-bold text-white shadow-md shadow-blue-900/15 transition hover:-translate-y-0.5 hover:bg-blue-800 hover:shadow-lg" href="{{ route('jobs.index', ['sort' => 'featured']) }}">
   {{ __('Load More Jobs') }}
   <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </a>
 </div>
</section>
@include('ads.banners', ['ads' => $homeTopAds])
@include('ads.banners', ['ads' => $homeInlineAds])
<section class="bg-white"><div class="container mx-auto px-4 py-14"><div class="flex justify-between items-end mb-6"><div><p class="text-blue-700 font-bold text-sm">{{ __('Fresh opportunities') }}</p><h2 class="text-3xl font-black mt-1">{{ $settings->localized('latest_jobs_heading') }}</h2></div><a class="text-blue-700 font-semibold" href="{{ route('jobs.index') }}">{{ __('View all') }} →</a></div><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@forelse($jobs as $job) @include('jobs.card',['job'=>$job,'savedJobIds'=>$savedJobIds]) @empty <p>{{ __('No jobs found.') }}</p> @endforelse</div></div></section>
<section class="bg-white"><div class="container mx-auto px-4 py-14">
 <div class="flex items-end justify-between mb-6"><div><p class="text-blue-700 font-bold text-sm">{{ __('Hiring companies') }}</p><h2 class="text-3xl font-black mt-1">{{ __('Employer companies') }}</h2></div><a class="text-blue-700 font-semibold" href="{{ route('companies.index') }}">{{ __('All companies') }} →</a></div>
 <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">@forelse($companies as $company)<a href="{{ route('companies.show',$company) }}" class="rounded-xl border p-4 text-center hover:border-blue-400">@if($company->company_logo_path)<img src="{{ route('companies.logo',$company) }}" alt="" class="mx-auto mb-2 h-12 w-12 object-contain">@endif<span class="font-semibold">{{ $company->company_name ?: $company->name }}</span></a>@empty<p class="text-slate-500">{{ __('Company listings will appear here when available.') }}</p>@endforelse</div>
</div></section>
@endsection
