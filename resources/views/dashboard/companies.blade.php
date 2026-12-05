@extends('layouts.dashboard')
@section('title', __('Companies').' | Job Khobor')
@section('content')
@php
 $tabs = [
  ['', __('All'), $counts['all']],
  ['government', __('Government'), $counts['government']],
  ['private', __('Private'), $counts['private']],
 ];
 $tabUrl = fn ($type) => route('admin.companies.index', array_filter(['type' => $type, 'q' => request('q'), 'status' => request('status')]));
@endphp
<div class="container mx-auto px-4 py-8">
 <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
  <div>
   <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">{{ __('Companies') }}</h1>
   <p class="mt-1 text-sm text-slate-600">{{ __('Every company and government office on the site, with its owner, jobs and verification status.') }}</p>
  </div>
  <a href="{{ route('my-companies.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-indigo-700">
   <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-4 w-4"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>{{ __('Add company') }}
  </a>
 </div>

 {{-- Type tabs --}}
 <nav aria-label="{{ __('Company type') }}" class="mt-6 flex flex-wrap gap-2">
  @foreach($tabs as [$type, $label, $count])
   @php($active = (string) request('type') === $type)
   <a href="{{ $tabUrl($type) }}" @if($active) aria-current="page" @endif class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold ring-1 {{ $active ? 'bg-indigo-600 text-white ring-indigo-600' : 'bg-white text-slate-700 ring-slate-200 hover:ring-slate-400' }}">
    {{ $label }} <span class="tabular-nums {{ $active ? 'text-white/70' : 'text-slate-400' }}">{{ $count }}</span>
   </a>
  @endforeach
  @if($counts['unverified'] > 0)
   <a href="{{ route('admin.companies.index', array_filter(['type' => request('type'), 'status' => 'unverified'])) }}" class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-800 ring-1 ring-amber-200 hover:bg-amber-100">
    {{ __('Not verified') }} <span class="tabular-nums">{{ $counts['unverified'] }}</span>
   </a>
  @endif
 </nav>

 {{-- Search --}}
 <form method="GET" class="mt-4 flex flex-col gap-2 rounded-2xl bg-white p-3 ring-1 ring-slate-200 sm:flex-row">
  @if(request('type'))<input type="hidden" name="type" value="{{ request('type') }}">@endif
  <label class="flex-1">
   <span class="sr-only">{{ __('Search companies') }}</span>
   <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search by name, phone, email or owner') }}" class="h-11 w-full rounded-xl border-0 bg-slate-100 px-4 text-sm outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500">
  </label>
  <label>
   <span class="sr-only">{{ __('Verification') }}</span>
   <select name="status" class="h-11 w-full rounded-xl border-0 bg-slate-100 px-4 pr-9 text-sm focus:ring-2 focus:ring-indigo-500 sm:w-48">
    <option value="">{{ __('Any status') }}</option>
    <option value="verified" @selected(request('status') === 'verified')>{{ __('Verified') }}</option>
    <option value="unverified" @selected(request('status') === 'unverified')>{{ __('Not verified') }}</option>
   </select>
  </label>
  <button class="h-11 rounded-xl bg-slate-900 px-6 text-sm font-bold text-white hover:bg-slate-700">{{ __('Search') }}</button>
  @if(request()->hasAny(['q', 'status', 'type']))
   <a href="{{ route('admin.companies.index') }}" class="flex h-11 items-center justify-center px-3 text-sm font-semibold text-slate-500 hover:text-rose-600">{{ __('Clear all') }}</a>
  @endif
 </form>

 <p class="mt-5 text-sm text-slate-600"><b class="text-slate-900">{{ number_format($companies->total()) }}</b> {{ __('companies found') }}</p>

 {{-- List --}}
 <div class="mt-3 overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200">
  <div class="overflow-x-auto">
   <table class="w-full min-w-[760px] text-left text-sm">
    <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
     <tr>
      <th scope="col" class="px-4 py-3">{{ __('Company') }}</th>
      <th scope="col" class="px-4 py-3">{{ __('Contact') }}</th>
      <th scope="col" class="px-4 py-3">{{ __('Owner') }}</th>
      <th scope="col" class="px-4 py-3 text-center">{{ __('Jobs') }}</th>
      <th scope="col" class="px-4 py-3">{{ __('Status') }}</th>
      <th scope="col" class="px-4 py-3 text-right">{{ __('Action') }}</th>
     </tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
     @forelse($companies as $company)
      <tr class="align-top hover:bg-slate-50/60">
       <td class="px-4 py-3">
        <div class="flex items-start gap-3">
         @if($company->logo_path)
          <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white ring-1 ring-slate-200" aria-hidden="true"><img src="{{ $company->logoUrl() }}" alt="" loading="lazy" class="h-full w-full object-contain p-1"></span>
         @elseif($company->isGovernment())
          <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#0E6B43] text-white" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M3 21h18M5 21V10M19 21V10M9.5 21V10M14.5 21V10M2.5 10 12 3l9.5 7z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></span>
         @else
          <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 font-black text-indigo-700" aria-hidden="true">{{ mb_strtoupper(mb_substr($company->name, 0, 1)) }}</span>
         @endif
         <div class="min-w-0">
          <p class="font-bold text-slate-900">{{ $company->name }}</p>
          <p class="mt-0.5 text-xs text-slate-500">
           <span class="{{ $company->isGovernment() ? 'text-[#0E6B43]' : '' }}">{{ $company->isGovernment() ? __('Government') : __('Private') }}</span>
           · {{ __('Added') }} {{ $company->created_at?->translatedFormat('d M Y') }}
          </p>
         </div>
        </div>
       </td>
       <td class="px-4 py-3 text-slate-600">
        <div>{{ $company->phone ?: '—' }}</div>
        @if($company->email)<div class="text-xs text-slate-500">{{ $company->email }}</div>@endif
       </td>
       <td class="px-4 py-3 text-slate-600">
        @if($company->owner)
         <div>{{ $company->owner->name }}</div>
         <div class="text-xs text-slate-500">{{ $company->owner->email }}</div>
        @else
         <span class="text-slate-400">{{ __('Admin') }}</span>
        @endif
       </td>
       <td class="px-4 py-3 text-center tabular-nums">
        <span class="font-bold text-slate-900">{{ $company->jobs_count }}</span>
        @if($company->jobs_count)<div class="text-xs text-slate-500">{{ $company->published_jobs_count }} {{ __('live') }}</div>@endif
       </td>
       <td class="px-4 py-3">
        @if($company->isVerified())
         <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">{{ __('Verified') }}</span>
        @else
         <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-600/20">{{ __('Not verified') }}</span>
        @endif
       </td>
       <td class="px-4 py-3">
        <div class="flex justify-end gap-2">
         @unless($company->isVerified())
          <a href="{{ route('my-companies.verify', $company) }}" class="rounded-lg bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-900 hover:bg-amber-200">{{ __('Verify') }}</a>
         @endunless
         <a href="{{ route('my-companies.edit', $company) }}" class="rounded-lg px-3 py-1.5 text-xs font-bold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">{{ __('Edit') }}</a>
        </div>
       </td>
      </tr>
     @empty
      <tr>
       <td colspan="6" class="px-4 py-14 text-center">
        <p class="font-semibold text-slate-700">{{ request()->hasAny(['q', 'status', 'type']) ? __('No companies match this search.') : __('No companies yet') }}</p>
        <a href="{{ request()->hasAny(['q', 'status', 'type']) ? route('admin.companies.index') : route('my-companies.create') }}" class="mt-3 inline-block text-sm font-bold text-indigo-600 hover:underline">{{ request()->hasAny(['q', 'status', 'type']) ? __('Clear all') : __('Add company') }}</a>
       </td>
      </tr>
     @endforelse
    </tbody>
   </table>
  </div>
  @if($companies->hasPages())<div class="border-t border-slate-100 p-4">{{ $companies->links() }}</div>@endif
 </div>
</div>
@endsection
