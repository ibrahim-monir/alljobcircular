@extends('layouts.dashboard')
@section('title', __('Admin Dashboard').' | Job Khobor')
@section('content')
@php
 $hour = (int) now()->format('G');
 $greeting = $hour < 12 ? __('Good morning') : ($hour < 17 ? __('Good afternoon') : __('Good evening'));
 $kpis = [
  [__('Total Users'), $stats['users'], 'from-indigo-500 to-blue-600', 'M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a4 4 0 0 1 0 7.8m2 3.2a3.5 3.5 0 0 1 2 3.1V20', route('admin.users.index')],
  [__('Total Jobs'), $stats['jobs'], 'from-sky-500 to-cyan-500', 'M3.5 8.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM8 8.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2.5M3.5 13h17', route('dashboard').'#jobs'],
  [__('Applications'), $stats['applications'], 'from-emerald-500 to-teal-500', 'M7 3h7l5 5v12a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM14 3v5h5M9 13h6M9 17h6', route('dashboard').'#applications'],
  [__('Pending Jobs'), $stats['pending'], 'from-amber-400 to-orange-500', 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 7v5l3 2', route('dashboard').'#jobs'],
 ];
 $minor = [
  [__('Companies'), $stats['employers'], 'bg-indigo-500'],
  [__('Candidates'), $stats['job_seekers'], 'bg-sky-500'],
  [__('Published Jobs'), $stats['published'], 'bg-emerald-500'],
  [__('Expired Jobs'), $stats['expired'], 'bg-slate-400'],
  [__('Unread Messages'), $stats['unread_messages'], 'bg-rose-500'],
 ];
 $jobTotal = max(1, $stats['published'] + $stats['pending'] + $stats['expired']);
 $statusStyles = [
  'published' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
  'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
  'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
  'draft' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
 ];
 $appStyles = [
  'submitted' => 'bg-slate-100 text-slate-700', 'reviewing' => 'bg-sky-50 text-sky-700', 'shortlisted' => 'bg-indigo-50 text-indigo-700', 'interview' => 'bg-violet-50 text-violet-700',
  'rejected' => 'bg-rose-50 text-rose-700', 'selected' => 'bg-emerald-50 text-emerald-700',
 ];
 $avatarColors = ['from-indigo-400 to-blue-500', 'from-emerald-400 to-teal-500', 'from-amber-400 to-orange-500', 'from-rose-400 to-pink-500', 'from-sky-400 to-cyan-500', 'from-violet-400 to-purple-500'];
 $initialsOf = fn ($name) => collect(explode(' ', trim($name ?: 'U')))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
@endphp

{{-- Welcome banner --}}
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1b2470] via-[#26318f] to-[#3b47c4] p-6 text-white shadow-xl shadow-indigo-900/20 sm:p-8">
 <div aria-hidden="true" class="pointer-events-none absolute inset-0">
  <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
  <div class="absolute bottom-0 right-1/3 h-40 w-40 rounded-full bg-emerald-300/20 blur-3xl"></div>
  <div class="absolute inset-0 opacity-30 [background-image:radial-gradient(rgba(255,255,255,.25)_1px,transparent_1px)] [background-size:22px_22px] [mask-image:linear-gradient(90deg,transparent,#000)]"></div>
 </div>
 <div class="relative flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
  <div>
   <p class="text-sm font-medium text-indigo-200">{{ now()->translatedFormat('l, d F Y') }}</p>
   <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-3xl">{{ $greeting }}, {{ auth()->user()->name }}</h1>
   <p class="mt-2 max-w-xl text-sm text-indigo-100/90">
    @if($stats['pending'] > 0)
     {{ __(':count job posts are waiting for your approval.', ['count' => $stats['pending']]) }}
    @else
     {{ __('Everything is up to date. No jobs are waiting for approval.') }}
    @endif
   </p>
  </div>
  <div class="flex flex-wrap gap-2">
   <a href="{{ route('jobs.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-300 px-4 py-2.5 text-sm font-bold text-[#16205c] shadow-lg shadow-emerald-900/20 transition hover:-translate-y-0.5 hover:bg-emerald-200">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-4 w-4"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>{{ __('Post a Job') }}
   </a>
   <a href="{{ route('admin.analytics.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-bold text-white backdrop-blur transition hover:bg-white/20">{{ __('Analytics') }} →</a>
  </div>
 </div>
</section>

{{-- KPI cards --}}
<section class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
 @foreach($kpis as [$label, $value, $gradient, $path, $url])
  <a href="{{ $url }}" class="group relative overflow-hidden rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:p-5 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-slate-900/5">
   <div class="flex items-start justify-between">
    <div>
     <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
     <p class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">{{ number_format($value) }}</p>
    </div>
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br sm:h-12 sm:w-12 {{ $gradient }} text-white shadow-lg shadow-slate-900/10">
     <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-6 w-6"><path d="{{ $path }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </span>
   </div>
   <p class="mt-3 hidden text-xs font-semibold text-indigo-600 opacity-0 transition group-hover:opacity-100 sm:block">{{ __('View details') }} →</p>
   <span aria-hidden="true" class="absolute -bottom-10 -right-10 h-28 w-28 rounded-full bg-gradient-to-br {{ $gradient }} opacity-[0.07]"></span>
  </a>
 @endforeach
</section>

{{-- Secondary stats + Job status breakdown --}}
<section class="mt-4 grid gap-4 xl:grid-cols-3">
 <div class="grid grid-cols-2 gap-3 sm:grid-cols-5 xl:col-span-2">
  @foreach($minor as [$label, $value, $dot])
   <div class="flex flex-col justify-center rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm">
    <p class="flex items-center gap-2 text-xs font-medium text-slate-500"><span class="h-2 w-2 rounded-full {{ $dot }}"></span>{{ $label }}</p>
    <p class="mt-1.5 text-2xl font-black text-slate-900">{{ number_format($value) }}</p>
   </div>
  @endforeach
 </div>
 <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
  <div class="flex items-center justify-between">
   <h2 class="text-sm font-bold text-slate-900">{{ __('Job status overview') }}</h2>
   <span class="text-xs text-slate-400">{{ number_format($stats['jobs']) }} {{ __('Total Jobs') }}</span>
  </div>
  <div class="mt-4 flex h-2.5 overflow-hidden rounded-full bg-slate-100">
   <div class="bg-emerald-500" style="width: {{ round($stats['published'] / $jobTotal * 100, 1) }}%"></div>
   <div class="bg-amber-400" style="width: {{ round($stats['pending'] / $jobTotal * 100, 1) }}%"></div>
   <div class="bg-slate-300" style="width: {{ round($stats['expired'] / $jobTotal * 100, 1) }}%"></div>
  </div>
  <ul class="mt-4 space-y-2 text-sm">
   <li class="flex items-center justify-between"><span class="flex items-center gap-2 text-slate-600"><span class="h-2.5 w-2.5 rounded-sm bg-emerald-500"></span>{{ __('Published Jobs') }}</span><b class="text-slate-900">{{ $stats['published'] }}</b></li>
   <li class="flex items-center justify-between"><span class="flex items-center gap-2 text-slate-600"><span class="h-2.5 w-2.5 rounded-sm bg-amber-400"></span>{{ __('Pending Jobs') }}</span><b class="text-slate-900">{{ $stats['pending'] }}</b></li>
   <li class="flex items-center justify-between"><span class="flex items-center gap-2 text-slate-600"><span class="h-2.5 w-2.5 rounded-sm bg-slate-300"></span>{{ __('Expired Jobs') }}</span><b class="text-slate-900">{{ $stats['expired'] }}</b></li>
  </ul>
 </div>
</section>

{{-- Recent registrations + messages --}}
<section class="mt-6 grid gap-6 xl:grid-cols-5">
 <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm xl:col-span-3">
  <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
   <div><h2 class="font-bold text-slate-900">{{ __('Recent Registrations') }}</h2><p class="text-xs text-slate-500">{{ __('Latest 8 accounts') }}</p></div>
   <a href="{{ route('admin.users.index') }}" class="rounded-lg px-3 py-1.5 text-sm font-semibold text-indigo-600 transition hover:bg-indigo-50">{{ __('Manage all users') }} →</a>
  </div>
  <ul class="divide-y divide-slate-100">
   @foreach($recentUsers as $registeredUser)
    <li class="flex items-center gap-3 px-5 py-3 transition hover:bg-slate-50/70">
     <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $avatarColors[$registeredUser->id % count($avatarColors)] }} text-xs font-black text-white">{{ $initialsOf($registeredUser->name) }}</span>
     <div class="min-w-0 flex-1">
      <p class="truncate text-sm font-semibold text-slate-900">{{ $registeredUser->name }}</p>
      <p class="truncate text-xs text-slate-500">{{ $registeredUser->email }}</p>
     </div>
     <span class="hidden rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 sm:inline">{{ __(ucfirst(str_replace('_', ' ', $registeredUser->role))) }}</span>
     <span class="hidden w-24 text-right text-xs text-slate-400 md:inline">{{ $registeredUser->created_at->translatedFormat('d M Y') }}</span>
     <span class="flex items-center gap-1.5 text-xs font-semibold {{ $registeredUser->is_active ? 'text-emerald-600' : 'text-slate-400' }}"><span class="h-1.5 w-1.5 rounded-full {{ $registeredUser->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>{{ $registeredUser->is_active ? __('Active') : __('Inactive') }}</span>
    </li>
   @endforeach
  </ul>
 </div>

 <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm xl:col-span-2">
  <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
   <div><h2 class="font-bold text-slate-900">{{ __('Recent Contact Messages') }}</h2><p class="text-xs text-slate-500">{{ __('Latest 5 submissions') }}</p></div>
   <a href="{{ route('admin.messages.index') }}" class="rounded-lg px-3 py-1.5 text-sm font-semibold text-indigo-600 transition hover:bg-indigo-50">{{ __('Open inbox') }} →</a>
  </div>
  <div class="divide-y divide-slate-100">
   @forelse($recentMessages as $message)
    <a href="{{ route('admin.messages.index') }}" class="flex gap-3 px-5 py-3.5 transition hover:bg-slate-50/70">
     <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $message->is_read ? 'bg-slate-200' : 'bg-indigo-500' }}"></span>
     <div class="min-w-0">
      <p class="truncate text-sm {{ $message->is_read ? 'font-medium text-slate-700' : 'font-bold text-slate-900' }}">{{ $message->subject }}</p>
      <p class="truncate text-xs text-slate-500">{{ $message->name }} · {{ $message->created_at->diffForHumans() }}</p>
     </div>
    </a>
   @empty
    <div class="flex flex-col items-center px-5 py-12 text-center">
     <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-6 w-6"><path d="M3.5 13.5 6 5h12l2.5 8.5V19a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM3.5 13.5H9l1 2h4l1-2h5.5" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></span>
     <p class="mt-3 text-sm text-slate-500">{{ __('No contact messages yet.') }}</p>
    </div>
   @endforelse
  </div>
 </div>
</section>

{{-- Job circulars --}}
<section id="jobs" class="mt-6 scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
 <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
  <div><h2 class="font-bold text-slate-900">{{ __('Manage Job Circulars') }}</h2><p class="text-xs text-slate-500">{{ __('Latest 30 job posts') }}</p></div>
  <a href="{{ route('jobs.create') }}" class="inline-flex items-center gap-1.5 self-start rounded-xl bg-indigo-600 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700">
   <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-4 w-4"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>{{ __('Post a Job') }}
  </a>
 </div>
 <div class="overflow-x-auto">
  <table class="w-full text-left text-sm">
   <thead class="bg-slate-50/80 text-xs uppercase tracking-wide text-slate-500">
    <tr><th class="px-5 py-3 font-semibold">{{ __('Job') }}</th><th class="px-5 py-3 font-semibold">{{ __('Company') }}</th><th class="px-5 py-3 font-semibold">{{ __('Status') }}</th><th class="px-5 py-3 text-right font-semibold">{{ __('Actions') }}</th></tr>
   </thead>
   <tbody class="divide-y divide-slate-100">
    @forelse($jobs as $job)
     <tr class="transition hover:bg-slate-50/70">
      <td class="px-5 py-3.5">
       <p class="font-semibold text-slate-900">{{ $job->title }}</p>
       <p class="text-xs text-slate-500">{{ $job->company_name }}@if($job->deadline) · {{ __('Deadline:') }} {{ $job->deadline->translatedFormat('d M Y') }}@endif</p>
      </td>
      <td class="px-5 py-3.5 text-slate-600">{{ $job->employer?->name ?? '—' }}</td>
      <td class="px-5 py-3.5"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusStyles[$job->status] ?? 'bg-slate-100 text-slate-600 ring-slate-500/20' }}">{{ __(ucfirst($job->status)) }}</span></td>
      <td class="px-5 py-3.5">
       <div class="flex flex-wrap items-center justify-end gap-1.5">
        @if($job->status !== 'published')
         <form method="POST" action="{{ route('admin.jobs.approve', $job) }}">@csrf<button class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700">{{ __('Approve') }}</button></form>
        @endif
        <form method="POST" action="{{ route('admin.jobs.reject', $job) }}">@csrf<button class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">{{ __('Reject') }}</button></form>
        @if($job->status === 'published')
         <a href="{{ route('jobs.show', $job) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50">{{ __('View') }}</a>
        @endif
        <a href="{{ route('jobs.edit', $job) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">{{ __('Edit') }}</a>
        <form method="POST" action="{{ route('jobs.destroy', $job) }}" onsubmit="return confirm(@js(__('Delete this job and its applications?')))">
         @csrf @method('DELETE')
         <button class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="{{ __('Delete') }}"><span class="sr-only">{{ __('Delete') }}</span><svg viewBox="0 0 24 24" fill="none" aria-hidden="true" class="h-4 w-4"><path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4h6v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </form>
       </div>
      </td>
     </tr>
    @empty
     <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">{{ __('No job posts yet.') }}</td></tr>
    @endforelse
   </tbody>
  </table>
 </div>
</section>

{{-- Applications --}}
<section id="applications" class="mt-6 scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
 <div class="border-b border-slate-100 px-5 py-4">
  <h2 class="font-bold text-slate-900">{{ __('Recent Applications') }}</h2>
  <p class="text-xs text-slate-500">{{ __('Latest 10 applications across the portal') }}</p>
 </div>
 <div class="overflow-x-auto">
  <table class="w-full text-left text-sm">
   <thead class="bg-slate-50/80 text-xs uppercase tracking-wide text-slate-500">
    <tr><th class="px-5 py-3 font-semibold">{{ __('Candidate') }}</th><th class="px-5 py-3 font-semibold">{{ __('Job') }}</th><th class="px-5 py-3 font-semibold">{{ __('Company') }}</th><th class="px-5 py-3 font-semibold">{{ __('Status') }}</th><th class="px-5 py-3 font-semibold">{{ __('Update') }}</th></tr>
   </thead>
   <tbody class="divide-y divide-slate-100">
    @forelse($applications as $application)
     <tr class="align-middle transition hover:bg-slate-50/70">
      <td class="px-5 py-3.5">
       <div class="flex items-center gap-3">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $avatarColors[($application->candidate?->id ?? 0) % count($avatarColors)] }} text-[11px] font-black text-white">{{ $initialsOf($application->candidate?->name) }}</span>
        <div class="min-w-0"><p class="font-semibold text-slate-900">{{ $application->candidate?->name ?? __('Candidate') }}</p><p class="truncate text-xs text-slate-500">{{ $application->candidate?->email }}</p></div>
       </div>
      </td>
      <td class="px-5 py-3.5 text-slate-700">{{ $application->job?->title ?? __('Job removed') }}</td>
      <td class="px-5 py-3.5 text-slate-600">{{ $application->job?->employer?->name ?? '—' }}</td>
      <td class="px-5 py-3.5"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $appStyles[$application->status] ?? 'bg-slate-100 text-slate-700' }}">{{ __(ucfirst($application->status)) }}</span></td>
      <td class="px-5 py-3.5">
       <form method="POST" action="{{ route('applications.status', $application) }}" class="flex min-w-52 gap-2">
        @csrf @method('PATCH')
        <select name="status" class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-sm outline-none focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
         @foreach(['submitted', 'reviewing', 'shortlisted', 'interview', 'rejected', 'selected'] as $status)
          <option value="{{ $status }}" @selected($application->status === $status)>{{ __(ucfirst($status)) }}</option>
         @endforeach
        </select>
        <button class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-700">{{ __('Save') }}</button>
       </form>
      </td>
     </tr>
    @empty
     <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">{{ __('No applications received yet.') }}</td></tr>
    @endforelse
   </tbody>
  </table>
 </div>
</section>
@endsection