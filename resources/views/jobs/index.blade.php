@extends('layouts.app')
@section('title', __('All Jobs').' | Job Khobor')
@section('content')
@php
 $jobTypes = ['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'];
 $postedOptions = [1 => 'Last 24 hours', 7 => 'Last 7 days', 30 => 'Last 30 days', 90 => 'Last 90 days'];
 $deadlineOptions = [1 => 'Closing in 1 day', 7 => 'Closing in 7 days', 30 => 'Closing in 30 days'];
 $heading = request('category') ? request('category').' '.__('Jobs') : __('All job listings');
 // Active filter chips (label => url without that filter)
 $chipLabels = [
  'q' => fn ($v) => '“'.$v.'”', 'location' => fn ($v) => $v, 'category' => fn ($v) => $v, 'type' => fn ($v) => __($v),
  'min_salary' => fn ($v) => '≥ ৳'.number_format((float) $v), 'max_salary' => fn ($v) => '≤ ৳'.number_format((float) $v),
  'experience' => fn ($v) => $v, 'education' => fn ($v) => $v,
  'posted_within' => fn ($v) => __($postedOptions[$v] ?? ''), 'deadline_within' => fn ($v) => __($deadlineOptions[$v] ?? ''),
 ];
 $chips = collect($chipLabels)->filter(fn ($f, $key) => filled(request($key)))->map(fn ($f, $key) => [
  'label' => $f(request($key)),
  'url' => route('jobs.index', collect(request()->except([$key, 'page']))->filter(fn ($v) => filled($v))->all()),
 ]);
 $field = 'h-11 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-100';
@endphp

<form id="job-filters" method="GET" action="{{ route('jobs.index') }}">
 {{-- ===== Header + main search ===== --}}
 <section class="relative overflow-hidden border-b border-blue-100 bg-gradient-to-br from-[#f4f6ff] to-[#fbf7ef]">
  <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_90%_0%,rgba(47,63,181,0.13),transparent_45%),radial-gradient(ellipse_at_0%_100%,rgba(126,224,184,0.28),transparent_45%)]"></div>
  <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-60 [background-image:linear-gradient(rgba(47,63,181,.05)_1px,transparent_1px),linear-gradient(90deg,rgba(47,63,181,.05)_1px,transparent_1px)] [background-size:36px_36px] [mask-image:linear-gradient(180deg,#000,transparent_85%)]"></div>
  <div class="container relative mx-auto px-4 py-12 sm:py-14">
   <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
    <div class="max-w-2xl">
     <p class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-3.5 py-1.5 text-xs font-bold uppercase tracking-[.14em] text-blue-800"><span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_0_4px_rgba(52,211,153,.2)]"></span>{{ __('Find jobs') }}</p>
     <h1 class="mt-4 text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">{{ $heading }}</h1>
     <p class="mt-3 text-base text-slate-600 sm:text-lg">{{ __('The latest job circulars in Bangladesh, all in one place') }}</p>
    </div>
    <div class="flex items-center gap-3 self-start rounded-2xl border border-slate-200/80 bg-white/80 p-4 backdrop-blur lg:self-auto">
     <span class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-800 text-white"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M3.5 8.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM8 8.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2.5M3.5 13h17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
     <div><p class="text-2xl font-black leading-none text-[#16205c]">{{ number_format($jobs->total()) }}</p><p class="mt-1 text-[11px] font-bold uppercase tracking-wide text-slate-500">{{ __('jobs found') }}</p></div>
    </div>
   </div>

   <div class="mt-8 grid gap-2 rounded-2xl bg-[#16205c] p-2.5 shadow-xl shadow-blue-950/25 sm:grid-cols-2 md:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
    <label class="relative min-w-0 sm:col-span-2 md:col-span-1">
     <span class="sr-only">{{ __('Keyword / Company') }}</span>
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m21 21-4.3-4.3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
     <input name="q" value="{{ request('q') }}" placeholder="{{ __('Keyword / Company') }}" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-3 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-emerald-200">
    </label>
    <label class="relative min-w-0">
     <span class="sr-only">{{ __('Location') }}</span>
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="2"/></svg>
     <input name="location" value="{{ request('location') }}" placeholder="{{ __('Location') }}" class="h-12 w-full rounded-lg border-0 bg-white pl-9 pr-3 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-emerald-200">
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
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.5"/><path d="m21 21-4.3-4.3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>{{ __('Search Jobs') }}
    </button>
   </div>
  </div>
 </section>
</form>

 {{-- ===== Filters + results ===== --}}
 <section class="container mx-auto grid gap-8 px-4 py-10 lg:grid-cols-[270px_minmax(0,1fr)]">
  <aside class="lg:sticky lg:top-24 lg:self-start">
   <details class="group rounded-2xl border border-slate-200/80 bg-white shadow-sm lg:[&>summary]:hidden" open>
    <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 text-sm font-bold text-slate-900 lg:hidden">
     <span class="inline-flex items-center gap-2"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>{{ __('Filters') }}</span>
     <span class="text-slate-400 transition group-open:rotate-180">⌄</span>
    </summary>
    <div class="space-y-6 border-t border-slate-100 p-5 lg:border-t-0">
     <div class="hidden items-center justify-between lg:flex">
      <h2 class="inline-flex items-center gap-2 text-sm font-bold text-slate-900"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4"><path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>{{ __('Filters') }}</h2>
      @if($chips->isNotEmpty())<a href="{{ route('jobs.index') }}" class="text-xs font-semibold text-rose-600 hover:underline">{{ __('Clear all') }}</a>@endif
     </div>

     <fieldset>
      <legend class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('Job type') }}</legend>
      <div class="mt-3 flex flex-wrap gap-2">
       <label class="cursor-pointer">
        <input form="job-filters" type="radio" name="type" value="" class="peer sr-only" @checked(! request('type'))>
        <span class="inline-flex rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition peer-checked:border-blue-700 peer-checked:bg-blue-700 peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-blue-100 hover:border-blue-300">{{ __('All') }}</span>
       </label>
       @foreach($jobTypes as $type)
        <label class="cursor-pointer">
         <input form="job-filters" type="radio" name="type" value="{{ $type }}" class="peer sr-only" @checked(request('type') === $type)>
         <span class="inline-flex rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition peer-checked:border-blue-700 peer-checked:bg-blue-700 peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-blue-100 hover:border-blue-300">{{ __($type) }}</span>
        </label>
       @endforeach
      </div>
     </fieldset>

     <fieldset>
      <legend class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('Salary (BDT)') }}</legend>
      <div class="mt-3 grid grid-cols-2 gap-2">
       <input form="job-filters" type="number" name="min_salary" value="{{ request('min_salary') }}" min="0" step="0.01" placeholder="{{ __('Min') }}" aria-label="{{ __('Minimum salary (BDT)') }}" class="{{ $field }}">
       <input form="job-filters" type="number" name="max_salary" value="{{ request('max_salary') }}" min="0" step="0.01" placeholder="{{ __('Max') }}" aria-label="{{ __('Maximum salary (BDT)') }}" class="{{ $field }}">
      </div>
     </fieldset>

     <fieldset class="space-y-2">
      <legend class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('Experience') }} &amp; {{ __('Education') }}</legend>
      <input form="job-filters" name="experience" value="{{ request('experience') }}" placeholder="{{ __('Experience') }}" aria-label="{{ __('Experience') }}" class="mt-3 {{ $field }}">
      <input form="job-filters" name="education" value="{{ request('education') }}" placeholder="{{ __('Education') }}" aria-label="{{ __('Education') }}" class="{{ $field }}">
     </fieldset>

     <fieldset class="space-y-2">
      <legend class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('Date') }}</legend>
      <select form="job-filters" name="posted_within" aria-label="{{ __('Any posting date') }}" class="mt-3 {{ $field }}">
       <option value="">{{ __('Any posting date') }}</option>
       @foreach($postedOptions as $days => $label)<option value="{{ $days }}" @selected((string) request('posted_within') === (string) $days)>{{ __($label) }}</option>@endforeach
      </select>
      <select form="job-filters" name="deadline_within" aria-label="{{ __('Any deadline') }}" class="{{ $field }}">
       <option value="">{{ __('Any deadline') }}</option>
       @foreach($deadlineOptions as $days => $label)<option value="{{ $days }}" @selected((string) request('deadline_within') === (string) $days)>{{ __($label) }}</option>@endforeach
      </select>
     </fieldset>

     <button form="job-filters" class="w-full rounded-xl bg-blue-700 py-3 text-sm font-bold text-white shadow-md shadow-blue-900/15 transition hover:bg-blue-800">{{ __('Apply filters') }}</button>
    </div>
   </details>
  </aside>

  <div class="min-w-0">
   <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-sm text-slate-600"><b class="text-lg font-black text-slate-900">{{ number_format($jobs->total()) }}</b> {{ __('jobs found') }}</p>
    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600">
     {{ __('Sort by') }}
     <select form="job-filters" name="sort" onchange="this.form.submit()" class="h-10 rounded-xl border border-slate-200 bg-white pl-3 pr-8 text-sm text-slate-700 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
      <option value="featured" @selected(request('sort', 'featured') === 'featured')>{{ __('Featured first') }}</option>
      <option value="latest" @selected(request('sort') === 'latest')>{{ __('Latest jobs') }}</option>
      <option value="oldest" @selected(request('sort') === 'oldest')>{{ __('Oldest jobs') }}</option>
      <option value="deadline" @selected(request('sort') === 'deadline')>{{ __('Deadline approaching') }}</option>
     </select>
    </label>
   </div>

   @if($chips->isNotEmpty())
    <div class="mt-4 flex flex-wrap items-center gap-2">
     @foreach($chips as $chip)
      <a href="{{ $chip['url'] }}" class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-800 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">{{ $chip['label'] }} <span aria-hidden="true">✕</span><span class="sr-only">{{ __('Clear') }}</span></a>
     @endforeach
     <a href="{{ route('jobs.index') }}" class="text-xs font-semibold text-slate-500 hover:text-rose-600">{{ __('Clear all') }}</a>
    </div>
   @endif

   @include('ads.banners', ['ads' => $jobInlineAds])

   <div class="mt-6 grid gap-5 sm:grid-cols-2">
    @forelse($jobs as $job)
     @include('jobs.card', ['job' => $job, 'savedJobIds' => $savedJobIds])
    @empty
     <div class="col-span-full flex flex-col items-center rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
      <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-7 w-7"><path d="M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM21 21l-4.3-4.3M8.5 11h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
      <p class="mt-4 font-semibold text-slate-700">{{ __('Your search did not match any jobs.') }}</p>
      <a href="{{ route('jobs.index') }}" class="mt-5 rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-blue-800">{{ __('Clear all') }}</a>
     </div>
    @endforelse
   </div>

   @if($jobs->hasPages())
    <div class="mt-10">{{ $jobs->links() }}</div>
   @endif
  </div>
 </section>
@endsection