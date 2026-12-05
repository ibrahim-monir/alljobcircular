@extends('layouts.app')
@section('title', __('Company Directory').' | Job Khobor')
@section('content')
@php
 $tones = ['from-blue-600 to-indigo-700', 'from-emerald-500 to-teal-600', 'from-amber-500 to-orange-600', 'from-rose-500 to-pink-600', 'from-violet-500 to-purple-700', 'from-sky-500 to-cyan-600'];
 $sort = request('sort', 'name');
@endphp

{{-- ===== Header ===== --}}
<section class="relative overflow-hidden border-b border-blue-100 bg-gradient-to-br from-[#f4f6ff] to-[#fbf7ef]">
 <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_90%_0%,rgba(47,63,181,0.13),transparent_45%),radial-gradient(ellipse_at_0%_100%,rgba(126,224,184,0.28),transparent_45%)]"></div>
 <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-60 [background-image:linear-gradient(rgba(47,63,181,.05)_1px,transparent_1px),linear-gradient(90deg,rgba(47,63,181,.05)_1px,transparent_1px)] [background-size:36px_36px] [mask-image:linear-gradient(180deg,#000,transparent_85%)]"></div>
 <div class="container relative mx-auto px-4 py-14 sm:py-16">
  <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
   <div class="max-w-2xl">
    <p class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-3.5 py-1.5 text-xs font-bold uppercase tracking-[.14em] text-blue-800"><span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_0_4px_rgba(52,211,153,.2)]"></span>{{ __('Hiring companies') }}</p>
    <h1 class="mt-4 text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">{{ __('Company Directory') }}</h1>
    <p class="mt-3 text-base leading-7 text-slate-600 sm:text-lg">{{ __('Explore employers with active job listings.') }}</p>
   </div>
   <div class="grid grid-cols-2 gap-3 sm:w-auto">
    <div class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white/80 p-4 backdrop-blur">
     <span class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-800 text-white"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16M15 9h4a1 1 0 0 1 1 1v11M8 8h3M8 12h3M8 16h3M2.5 21h19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
     <div><p class="text-2xl font-black leading-none text-[#16205c]">{{ number_format($companies->total()) }}</p><p class="mt-1 text-[11px] font-bold uppercase tracking-wide text-slate-500">{{ __('Companies') }}</p></div>
    </div>
    <div class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white/80 p-4 backdrop-blur">
     <span class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-500 text-white"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M3.5 8.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM8 8.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2.5M3.5 13h17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
     <div><p class="text-2xl font-black leading-none text-[#16205c]">{{ number_format($openPositions) }}</p><p class="mt-1 text-[11px] font-bold uppercase tracking-wide text-slate-500">{{ __('Active jobs') }}</p></div>
    </div>
   </div>
  </div>

  <form class="mt-8 grid gap-2 rounded-2xl bg-[#16205c] p-2.5 shadow-xl shadow-blue-950/25 sm:grid-cols-[minmax(0,1fr)_200px_auto]">
   <label class="relative min-w-0">
    <span class="sr-only">{{ __('Search companies') }}</span>
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m21 21-4.3-4.3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    <input name="q" value="{{ request('q') }}" placeholder="{{ __('Search companies') }}" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-3 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-emerald-200">
   </label>
   <label class="relative min-w-0">
    <span class="sr-only">{{ __('Sort by') }}</span>
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><path d="M7 4v16M3 16l4 4 4-4M17 20V4M13 8l4-4 4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <select name="sort" onchange="this.form.submit()" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-8 text-sm text-slate-700 outline-none focus:ring-4 focus:ring-emerald-200">
     <option value="name" @selected($sort === 'name')>{{ __('Name (A–Z)') }}</option>
     <option value="jobs" @selected($sort === 'jobs')>{{ __('Most jobs') }}</option>
    </select>
   </label>
   <button class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-emerald-300 px-7 text-sm font-bold text-[#16205c] transition hover:bg-emerald-400 focus:outline-none focus:ring-4 focus:ring-emerald-200">
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.5"/><path d="m21 21-4.3-4.3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>{{ __('Search') }}
   </button>
  </form>
 </div>
</section>

{{-- ===== Company grid ===== --}}
<section class="container mx-auto px-4 py-12">
 @if(request('q'))
  <div class="mb-6 flex flex-wrap items-center gap-2 text-sm text-slate-600">
   <span>{{ $companies->total() }} {{ __('Companies') }} · “<b class="text-slate-900">{{ request('q') }}</b>”</span>
   <a href="{{ route('companies.index', array_filter(['sort' => request('sort')])) }}" class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:text-rose-600">✕ {{ __('Clear') }}</a>
  </div>
 @endif

 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
  @forelse($companies as $company)
   @php
    $companyName = $company->company_name ?: $company->name;
    $tone = $tones[crc32((string) $companyName) % count($tones)];
   @endphp
   <a href="{{ route('companies.show', $company) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.02] transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-950/[0.07]">
    <div class="relative h-20 bg-gradient-to-br {{ $tone }}">
     <span aria-hidden="true" class="absolute inset-0 opacity-30 [background-image:radial-gradient(rgba(255,255,255,.45)_1px,transparent_1px)] [background-size:16px_16px]"></span>
    </div>
    <div class="flex flex-1 flex-col px-5 pb-5">
     <span class="relative z-10 -mt-8 flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg shadow-slate-900/10 ring-4 ring-white">
      @if($company->company_logo_path)
       <img src="{{ route('companies.logo', $company) }}" alt="" class="h-full w-full object-contain p-1.5" loading="lazy">
      @else
       <span class="flex h-full w-full items-center justify-center bg-gradient-to-br {{ $tone }} text-2xl font-black text-white">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($companyName, 0, 1)) }}</span>
      @endif
     </span>
     <h2 class="mt-4 line-clamp-1 text-lg font-bold text-slate-900 transition group-hover:text-blue-700">{{ $companyName }}</h2>
     @if($company->company_website)
      <p class="mt-0.5 truncate text-xs text-slate-400">{{ preg_replace('#^https?://(www\.)?#', '', rtrim($company->company_website, '/')) }}</p>
     @endif
     @if($company->company_description)
      <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500">{{ \Illuminate\Support\Str::limit(strip_tags($company->company_description), 120) }}</p>
     @endif
    </div>
    <div class="flex items-center justify-between gap-2 border-t border-slate-100 bg-slate-50/80 px-5 py-3 transition group-hover:bg-blue-50/50">
     <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/15">
      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>{{ $company->published_jobs_count }} {{ (int) $company->published_jobs_count === 1 ? __('open position') : __('open positions') }}
     </span>
     <span class="inline-flex items-center gap-1 text-xs font-bold text-blue-700">{{ __('View jobs') }} <span class="transition group-hover:translate-x-0.5">→</span></span>
    </div>
   </a>
  @empty
   <div class="col-span-full flex flex-col items-center rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-7 w-7"><path d="M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16M15 9h4a1 1 0 0 1 1 1v11M8 8h3M8 12h3M8 16h3M2.5 21h19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
    <p class="mt-4 font-semibold text-slate-700">{{ __('No companies with active job listings found.') }}</p>
    @if(request('q'))<a href="{{ route('companies.index') }}" class="mt-4 rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">{{ __('View all') }}</a>@endif
   </div>
  @endforelse
 </div>

 @if($companies->hasPages())
  <div class="mt-10">{{ $companies->links() }}</div>
 @endif
</section>
@endsection