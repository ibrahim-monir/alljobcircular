@extends('layouts.app')
@php
 $metaTitle = Str::contains($job->title, $job->company_name) ? $job->title : $job->title.' — '.$job->company_name;
 $metaDesc = $job->is_circular
  ? collect([
     $job->company_name,
     $job->vacancies ? __('Vacancies').': '.$job->vacancies : null,
     $job->deadline_at ? __('Deadline').': '.$job->deadline_at->translatedFormat('d M Y') : null,
     $job->apply_url ? __('Apply online') : null,
    ])->filter()->implode(' · ')
  : Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($job->description))), 155);
@endphp
@section('title', $metaTitle.' | Job Khobor')
@section('description', $metaDesc)
@section('og_type', 'article')
@push('head')
@include('jobs._schema')
@endpush
@section('content')
@include('jobs._switcher')
@if($job->application_status === 'closed')
<div class="border-b border-red-200 bg-red-50">
 <div class="container mx-auto flex items-start gap-3 px-4 py-3 text-sm text-red-800">
  <span class="mt-0.5 shrink-0 rounded-full bg-red-600 px-2 py-0.5 text-xs font-bold uppercase tracking-wide text-white">{{ __('Expired') }}</span>
  <p>{{ __('The application deadline for this job has passed. Applications are closed; the details are kept for reference only.') }}</p>
 </div>
</div>
@endif
@if($job->is_circular)
@include('jobs._circular')
@else
<section class="border-b border-slate-200 bg-gradient-to-br from-blue-50 via-white to-indigo-50">
 <div class="container mx-auto px-4 py-8 sm:py-10">
  <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
   <a class="transition hover:text-blue-700" href="{{ route('home') }}">{{ __('Home') }}</a>
   <span aria-hidden="true">/</span>
   <a class="transition hover:text-blue-700" href="{{ route('jobs.index') }}">{{ __('All jobs') }}</a>
   <span aria-hidden="true">/</span>
   <a class="transition hover:text-blue-700" href="{{ route('jobs.index', ['category' => $job->category]) }}">{{ $job->category }}</a>
  </nav>
  <div class="mt-7 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
   <div class="flex min-w-0 items-start gap-4">
    @php $isGovt = $job->company?->isGovernment() || $job->category === 'Government'; $logoUrl = $job->displayLogoUrl(); @endphp
    @if($logoUrl)
    <span class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white shadow-lg shadow-slate-900/10 ring-1 ring-slate-200" aria-hidden="true">
     <img src="{{ $logoUrl }}" alt="" class="h-full w-full object-contain p-1.5">
    </span>
    @elseif($isGovt)
    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-green-700 to-emerald-600 text-white shadow-lg shadow-green-900/20" aria-hidden="true">
     <svg viewBox="0 0 24 24" fill="none" class="h-7 w-7"><path d="M3 21h18M5 21V10m4 11V10m6 11V10m4 11V10M2.5 8 12 3l9.5 5H2.5Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </span>
    @else
    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-black text-white shadow-lg shadow-blue-900/15">
     {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($job->company_name, 0, 1)) }}
    </span>
    @endif
    <div class="min-w-0">
     <p class="truncate text-sm font-semibold text-slate-600">{{ $job->company_name }}</p>
     <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">{{ $job->title }}</h1>
     @if($job->circular_no)<p class="mt-2 text-xs font-medium text-slate-500">{{ __('Adv. No.') }} {{ $job->circular_no }}</p>@endif
     <div class="mt-3 flex flex-wrap items-center gap-2">
      <a href="{{ route('jobs.index', ['category' => $job->category]) }}" class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800 transition hover:bg-blue-200">{{ $job->category }}</a>
      <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-600 shadow-sm">{{ __($job->job_type) }}</span>
      @if($job->featured)<span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ __('Featured') }}</span>@endif
     </div>
     <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-600">
      <span class="inline-flex items-center gap-1.5">
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-blue-700"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6"/></svg>
       {{ $job->location }}
      </span>
      <span class="inline-flex items-center gap-1.5">
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-blue-700"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M8 3v4m8-4v4M3 10h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
       {{ __('Date posted') }} {{ $job->created_at->translatedFormat('d M Y') }}
      </span>
      <span class="inline-flex items-center gap-1.5">
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-blue-700"><path d="M3 7.5h18v12H3zM7 7.5V5h10v2.5m-14 4h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
       {{ __($job->salary_label) }}
      </span>
     </div>
    </div>
   </div>
   @php
    $status = $job->application_status;
    $deadlineAt = $job->deadline_at;
    $hoursLeft = $deadlineAt ? (int) floor(now()->diffInHours($deadlineAt, false)) : null;
    $daysLeft = $deadlineAt ? (int) floor(now()->diffInDays($deadlineAt, false)) : null;
    $opensIn = $job->application_start_at ? (int) ceil(now()->diffInDays($job->application_start_at, false)) : null;
    $statusText = match ($status) {
        'upcoming' => $opensIn > 1 ? __('Opens in :n days', ['n' => $opensIn]) : __('Opens soon'),
        'closed' => __('Expired'),
        default => $daysLeft >= 1 ? __(':n days left', ['n' => $daysLeft]) : __('Closes in :n hours', ['n' => max(1, $hoursLeft)]),
    };
    $statusClass = match ($status) {
        'upcoming' => 'bg-amber-100 text-amber-800 ring-amber-200',
        'closed' => 'bg-slate-200 text-slate-700 ring-slate-300',
        default => $daysLeft !== null && $daysLeft < 3 ? 'bg-red-100 text-red-700 ring-red-200' : 'bg-emerald-100 text-emerald-800 ring-emerald-200',
    };
   @endphp
   <div class="flex flex-col gap-3 sm:flex-row sm:items-center lg:shrink-0 lg:flex-col lg:items-end">
    <span class="inline-flex w-fit items-center gap-2 rounded-full px-3 py-1 text-sm font-bold ring-1 {{ $statusClass }}">
     <span class="h-2 w-2 rounded-full bg-current @if($status === 'open') animate-pulse @endif" aria-hidden="true"></span>
     {{ $statusText }}
    </span>
    @if($status === 'closed')
     <p class="text-sm text-slate-600"><span class="font-semibold">{{ __('Application deadline') }}:</span> {{ $job->deadline_label }}</p>
     <span class="inline-flex cursor-not-allowed items-center justify-center rounded-lg bg-slate-200 px-6 py-3 text-sm font-bold text-slate-500" aria-disabled="true">{{ __('Applications closed') }}</span>
    @elseif($job->apply_url)
     <a href="{{ $job->apply_url }}" target="_blank" rel="noopener nofollow" class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-700 px-6 py-3 text-sm font-bold text-white shadow-md shadow-green-900/20 transition hover:-translate-y-0.5 hover:bg-green-800 hover:shadow-lg">
      {{ __('Apply on the official website') }}
      <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4"><path d="M8 4H4v12h12v-4M11 3h6v6m0-6-8 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
     </a>
     @if($job->circular_file_path)
      <a href="#circular" class="text-sm font-semibold text-blue-700 hover:text-blue-900">{{ __('Read the original circular') }} ↓</a>
     @endif
    @else
     <p class="text-sm text-slate-600"><span class="font-semibold">{{ __('Application deadline') }}:</span> {{ $job->deadline_label }}</p>
     <a href="#apply-panel" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-6 py-3 text-sm font-bold text-white shadow-md shadow-blue-900/15 transition hover:-translate-y-0.5 hover:bg-blue-800 hover:shadow-lg">
      {{ __('Apply Now') }}
      <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
     </a>
    @endif
   </div>
  </div>
  @if($job->is_circular)
  @php $postCount = count($job->posts ?? []); @endphp
  <div class="mt-6 grid grid-cols-2 gap-3 sm:mt-8 lg:grid-cols-4">
   <div class="rounded-xl border border-white bg-white/80 p-4 shadow-sm backdrop-blur">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Vacancies') }}</p>
    <p class="mt-1 text-2xl font-black text-slate-900">{{ $job->vacancies ?: '—' }}</p>
    @if($postCount)<p class="text-xs text-slate-500">{{ __('in :n posts', ['n' => $postCount]) }}</p>@endif
   </div>
   <div class="rounded-xl border border-white bg-white/80 p-4 shadow-sm backdrop-blur">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Application starts') }}</p>
    <p class="mt-1 text-lg font-black text-slate-900">{{ $job->application_start_at ? $job->application_start_at->translatedFormat('d M Y') : __('Already open') }}</p>
    @if($job->application_start_at)<p class="text-xs text-slate-500">{{ $job->application_start_at->translatedFormat('h:i A') }}</p>@endif
   </div>
   <div class="rounded-xl border border-white bg-white/80 p-4 shadow-sm backdrop-blur">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('Application deadline') }}</p>
    <p class="mt-1 text-lg font-black text-slate-900">{{ $job->deadline->translatedFormat('d M Y') }}</p>
    <p class="text-xs text-slate-500">{{ $job->deadline_time ? \Illuminate\Support\Carbon::parse($job->deadline_time)->translatedFormat('h:i A') : '' }}</p>
   </div>
   <div class="rounded-xl border border-white bg-white/80 p-4 shadow-sm backdrop-blur">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $job->age_limit ? __('Age limit') : __('Salary') }}</p>
    <p class="mt-1 text-base font-bold leading-snug text-slate-900">{{ $job->age_limit ?: __($job->salary_label) }}</p>
   </div>
  </div>
  @endif
 </div>
</section>

<div class="container mx-auto grid gap-6 px-4 py-8 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-8 lg:py-10">
 <div class="min-w-0 space-y-6">
 @if(!empty($job->posts))
 <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
  <div class="flex flex-wrap items-end justify-between gap-2">
   <h2 class="text-xl font-black text-slate-900">{{ __('Posts & vacancies') }}</h2>
   @if($job->vacancies)<p class="text-sm font-semibold text-slate-600">{{ __(':posts posts, :seats vacancies in total', ['posts' => count($job->posts), 'seats' => $job->vacancies]) }}</p>@endif
  </div>
  <ol class="mt-5 space-y-3">
   @foreach($job->posts as $post)
    @php $grade = $post['salary'] ?? null; $gradeShort = $grade ? trim(\Illuminate\Support\Str::before($grade, '(')) : null; $gradePay = $grade && str_contains($grade, '(') ? trim(\Illuminate\Support\Str::between($grade, '(', ')')) : null; @endphp
    <li class="flex gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-blue-200 hover:bg-blue-50/30 sm:gap-4">
     <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-600">{{ $loop->iteration }}</span>
     <div class="min-w-0 flex-1">
      <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2">
       <h3 class="font-bold text-slate-900">{{ $post['title'] ?? '' }}</h3>
       <div class="flex flex-wrap items-center gap-2">
        @if(!empty($post['vacancies']))<span class="rounded-full bg-blue-700 px-3 py-1 text-xs font-bold text-white">{{ trans_choice(':count vacancy|:count vacancies', (int) $post['vacancies']) }}</span>@endif
        @if($gradeShort)<span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-800 ring-1 ring-green-200">{{ $gradeShort }}</span>@endif
       </div>
      </div>
      @if($gradePay)<p class="mt-1 text-sm font-semibold text-slate-700">{{ __('Pay scale') }}: ৳{{ $gradePay }}</p>@endif
      @if(!empty($post['qualification']))<p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $post['qualification'] }}</p>@endif
     </div>
    </li>
   @endforeach
  </ol>
 </section>
 @endif
 @if($job->circular_file_path)
 <section id="circular" class="scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
   <h2 class="flex items-center gap-2 text-lg font-black text-slate-900">
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5 text-red-600"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M14 3v5h5M9 13h6m-6 4h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    {{ __('Original circular') }}
   </h2>
   <div class="flex flex-wrap gap-2">
    <a href="{{ route('jobs.circular', $job) }}" target="_blank" rel="noopener" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-100">{{ $job->circularFileIsPdf() ? __('Open PDF') : __('Open full size') }}</a>
    <a href="{{ route('jobs.circular', ['job' => $job, 'download' => 1]) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Download') }}</a>
   </div>
  </div>
  @if($job->circularFileIsPdf())
   <div class="bg-slate-700">
    <iframe src="{{ route('jobs.circular', $job) }}#view=FitH&amp;toolbar=1&amp;navpanes=1" title="{{ __('Original circular') }}: {{ $job->title }}" loading="lazy" class="block h-[75vh] min-h-[480px] w-full border-0 sm:h-[85vh]"></iframe>
   </div>
   <p class="px-5 py-3 text-xs text-slate-500 sm:px-6">{{ __('If the circular does not appear above (some mobile browsers), tap "Open PDF".') }}</p>
  @else
   <a href="{{ route('jobs.circular', $job) }}" target="_blank" rel="noopener" class="block bg-slate-50 p-3 sm:p-4">
    <img src="{{ route('jobs.circular', $job) }}" alt="{{ __('Original circular') }}: {{ $job->title }}" loading="lazy" class="mx-auto w-full max-w-4xl rounded border bg-white">
   </a>
  @endif
 </section>
 @endif
 <section class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
  <div class="flex items-center gap-3">
   <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M5 4.5h14A1.5 1.5 0 0 1 20.5 6v12a1.5 1.5 0 0 1-1.5 1.5H5A1.5 1.5 0 0 1 3.5 18V6A1.5 1.5 0 0 1 5 4.5Z" stroke="currentColor" stroke-width="1.6"/><path d="M7.5 8h9m-9 4h9m-9 4h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
   </span>
   <h2 class="text-xl font-black text-slate-900">{{ __('Job Description') }}</h2>
  </div>
  <div class="mt-5 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $job->description }}</div>

  @if($job->responsibilities)
  <div class="mt-7 border-t border-slate-100 pt-6">
   <h2 class="text-lg font-black text-slate-900">{{ __('Job responsibilities') }}</h2>
   <div class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $job->responsibilities }}</div>
  </div>
  @endif

  @if($job->requirements)
  <div class="mt-7 border-t border-slate-100 pt-6">
   <h2 class="text-lg font-black text-slate-900">{{ __('Requirements') }}</h2>
   <div class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $job->requirements }}</div>
  </div>
  @endif

  @if($job->benefits)
  <div class="mt-7 border-t border-slate-100 pt-6">
   <h2 class="text-lg font-black text-slate-900">{{ __('Benefits') }}</h2>
   <div class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $job->benefits }}</div>
  </div>
  @endif
 </section>
 </div>

 <aside class="space-y-5 lg:sticky lg:top-24">
  <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
   <h2 class="text-lg font-black text-slate-900">{{ __('Job Overview') }}</h2>
   <dl class="mt-5 space-y-4">
    <div class="flex items-start gap-3">
     <span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M8 3v4m8-4v4M3 10h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span>
     <div><dt class="text-xs font-medium text-slate-500">{{ __('Date posted') }}</dt><dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $job->created_at->translatedFormat('d M Y') }}</dd></div>
    </div>
    <div class="flex items-start gap-3">
     <span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6"/></svg></span>
     <div><dt class="text-xs font-medium text-slate-500">{{ __('Location') }}</dt><dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $job->location }}</dd></div>
    </div>
    <div class="flex items-start gap-3">
     <span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M3 7.5h18v12H3zM7 7.5V5h10v2.5m-14 4h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
     <div><dt class="text-xs font-medium text-slate-500">{{ __('Salary') }}</dt><dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ __($job->salary_label) }}</dd></div>
    </div>
    <div class="flex items-start gap-3">
     <span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M4 20V6a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v14M17 10h3a1 1 0 0 1 1 1v9M2.5 20h19M8 8h5m-5 4h5m-5 4h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
     <div><dt class="text-xs font-medium text-slate-500">{{ __('Job Type') }}</dt><dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ __($job->job_type) }}</dd></div>
    </div>
    @if($job->experience)
    <div class="flex items-start gap-3"><span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.6"/><path d="M5 20v-1a7 7 0 0 1 14 0v1H5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg></span><div><dt class="text-xs font-medium text-slate-500">{{ __('Experience') }}</dt><dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $job->experience }}</dd></div></div>
    @endif
    @if($job->education)
    <div class="flex items-start gap-3"><span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="m3 9 9-5 9 5-9 5-9-5Zm4 2.2v5.3c3.1 2.4 6.9 2.4 10 0v-5.3M21 9v6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span><div><dt class="text-xs font-medium text-slate-500">{{ __('Education') }}</dt><dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $job->education }}</dd></div></div>
    @endif
    @if($job->vacancies)
    <div class="flex items-start gap-3"><span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a4 4 0 0 1 0 7.8m2 3.2a3.5 3.5 0 0 1 2 3.1V20" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span><div><dt class="text-xs font-medium text-slate-500">{{ __('Vacancies') }}</dt><dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $job->vacancies }}</dd></div></div>
    @endif
    @foreach([['age_limit', 'Age limit'], ['application_fee', 'Application fee'], ['circular_no', 'Adv. No.']] as [$field, $label])
     @if($job->{$field})
     <div class="flex items-start gap-3"><span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M7 4h10a1 1 0 0 1 1 1v15l-3-2-3 2-3-2-3 2V5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 9h6m-6 4h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><div class="min-w-0"><dt class="text-xs font-medium text-slate-500">{{ __($label) }}</dt><dd class="mt-0.5 break-words text-sm font-semibold text-slate-800">{{ $job->{$field} }}</dd></div></div>
     @endif
    @endforeach
    @if($job->application_start_at)
    <div class="flex items-start gap-3 border-t border-slate-100 pt-4"><span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M8 3v4m8-4v4M3 10h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><div><dt class="text-xs font-medium text-slate-500">{{ __('Application starts') }}</dt><dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $job->application_start_at->translatedFormat('d M Y, h:i A') }}</dd></div></div>
    @endif
    <div class="flex items-start gap-3 @unless($job->application_start_at) border-t border-slate-100 pt-4 @endunless"><span class="mt-0.5 text-blue-700"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><div><dt class="text-xs font-medium text-slate-500">{{ __('Application deadline') }}</dt><dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $job->deadline_label }}</dd></div></div>
   </dl>
  </section>

  <section id="apply-panel" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
   @auth
    @if(auth()->user()->role === 'admin' || (auth()->user()->role === 'employer' && auth()->user()->id === $job->employer_id))
     <a href="{{ route('jobs.edit', $job) }}" class="mb-4 inline-flex text-sm font-semibold text-blue-700 hover:text-blue-900">{{ __('Edit this listing') }} →</a>
    @endif
   @endauth
   <h2 class="text-lg font-black text-slate-900">{{ __('Apply for this job') }}</h2>
   @if($job->application_status === 'closed')
    <p class="mt-3 rounded-lg bg-slate-100 p-3 text-sm text-slate-600">{{ __('The application deadline for this job has passed. Applications are closed; the details are kept for reference only.') }}</p>
    <span class="mt-4 block cursor-not-allowed rounded-lg bg-slate-200 p-3 text-center font-bold text-slate-500" aria-disabled="true">{{ __('Applications closed') }}</span>
   @elseif($job->apply_url)
    @if($job->application_start_at && $job->application_start_at->isFuture())
     <p class="mt-3 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ __('Online application opens on :date.', ['date' => $job->application_start_at->translatedFormat('d M Y, h:i A')]) }}</p>
    @endif
    <a href="{{ $job->apply_url }}" target="_blank" rel="noopener nofollow" class="mt-4 flex items-center justify-center gap-2 rounded-lg bg-green-700 p-3 text-center font-bold text-white transition hover:bg-green-800">
     {{ __('Apply on the official website') }}
     <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="h-4 w-4"><path d="M8 4H4v12h12v-4M11 3h6v6m0-6-8 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
    <p class="mt-2 break-all text-center text-xs text-slate-500">{{ parse_url($job->apply_url, PHP_URL_HOST) }}</p>
    @auth
     @if(auth()->user()->role === 'job_seeker')
      <form method="POST" action="{{ route('jobs.save', $job) }}" class="mt-3">
       @csrf
       <button class="w-full rounded-lg border border-blue-200 bg-blue-50 p-3 font-semibold text-blue-800 transition hover:bg-blue-100">{{ __('Save Job') }}</button>
      </form>
     @endif
    @endauth
   @else
   @auth
    @if(auth()->user()->role === 'job_seeker')
     <form method="POST" action="{{ route('jobs.apply', $job) }}" class="mt-4">
      @csrf
      <label for="cover-letter" class="mb-2 block text-sm font-medium text-slate-700">{{ __('Cover letter (optional)') }}</label>
      <textarea id="cover-letter" name="cover_letter" class="w-full rounded-lg border border-slate-200 p-3 text-sm outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100" rows="5" placeholder="{{ __('Cover letter (optional)') }}">{{ old('cover_letter') }}</textarea>
      <button class="mt-3 w-full rounded-lg bg-blue-700 p-3 font-bold text-white transition hover:bg-blue-800">{{ __('Apply Now') }}</button>
     </form>
     <form method="POST" action="{{ route('jobs.save', $job) }}" class="mt-2">
      @csrf
      <button class="w-full rounded-lg border border-blue-200 bg-blue-50 p-3 font-semibold text-blue-800 transition hover:bg-blue-100">{{ __('Save Job') }}</button>
     </form>
    @else
     <p class="mt-3 text-sm leading-6 text-slate-500">{{ __('Use a Job Seeker account to apply.') }}</p>
    @endif
   @else
    <a class="mt-4 block rounded-lg bg-blue-700 p-3 text-center font-bold text-white transition hover:bg-blue-800" href="{{ route('login') }}">{{ __('Login to Apply') }}</a>
   @endauth
   @endif
   @if($job->source_url)
    <a href="{{ $job->source_url }}" target="_blank" rel="noopener nofollow" class="mt-3 block text-center text-sm font-semibold text-blue-700 hover:text-blue-900">{{ __('View official notice') }} →</a>
   @endif
   @if($job->application_method)
    <div class="mt-4 rounded-lg bg-slate-50 p-3 text-sm text-slate-600">
     <b class="text-slate-800">{{ __('Additional application instructions') }}</b>
     <p class="mt-1 whitespace-pre-line">{{ $job->application_method }}</p>
    </div>
   @endif
   <p class="mt-4 text-xs leading-5 text-slate-500">{{ __('Apply only through the official method shown in this listing. Never pay an employer to get a job.') }}</p>
  </section>

  <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
   <h2 class="text-lg font-black text-slate-900">{{ __('About the employer') }}</h2>
   <div class="mt-4 flex items-center gap-3">
    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-slate-100 font-bold text-slate-700">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($job->company_name, 0, 1)) }}</span>
    <div class="min-w-0">
     <p class="truncate font-semibold text-slate-900">{{ $job->company?->isGovernment() ? $job->company_name : ($job->employer->company_name ?: $job->company_name) }}</p>
     <p class="mt-0.5 text-xs text-slate-500">{{ $job->company?->isGovernment() ? ($job->company->address ?: __('Government organization')) : $job->location }}</p>
    </div>
   </div>
   @if($job->company?->isGovernment())
    @if($job->company->website)
     <a href="{{ $job->company->website }}" target="_blank" rel="noopener nofollow" class="mt-4 inline-flex text-sm font-semibold text-blue-700 transition hover:text-blue-900">{{ __('Official website') }} →</a>
    @endif
   @elseif($job->employer->is_active)
    <a href="{{ route('companies.show', $job->employer) }}" class="mt-4 inline-flex text-sm font-semibold text-blue-700 transition hover:text-blue-900">{{ __('View company profile') }} →</a>
   @endif
  </section>
 </aside>
</div>
@include('jobs._related')
@if($job->apply_url && $job->application_status !== 'closed')
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 px-4 py-3 shadow-[0_-4px_20px_rgba(15,23,42,0.08)] backdrop-blur lg:hidden">
 <div class="mx-auto flex max-w-xl items-center gap-3">
  <div class="min-w-0 flex-1">
   <p class="truncate text-xs text-slate-500">{{ __('Application deadline') }}</p>
   <p class="truncate text-sm font-bold text-slate-900">{{ $job->deadline_label }}</p>
  </div>
  <a href="{{ $job->apply_url }}" target="_blank" rel="noopener nofollow" class="shrink-0 rounded-lg bg-green-700 px-4 py-2.5 text-sm font-bold text-white">{{ __('Apply') }} ↗</a>
 </div>
</div>
<div class="h-20 lg:hidden" aria-hidden="true"></div>
@endif
@endif
@endsection
