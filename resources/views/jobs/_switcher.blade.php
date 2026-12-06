{{-- Top bar on a job page: search/filter other jobs, or jump straight to another one. --}}
@php
    $preferred = ['Government', 'Private', 'Bank', 'NGO'];
    $chipCats = collect($preferred)->filter(fn ($c) => ($categoryCounts[$c] ?? 0) > 0)
        ->merge(collect($categoryCounts ?? [])->keys()->diff($preferred)->sort())
        ->take(8);
    $chip = 'inline-flex shrink-0 items-center gap-1.5 rounded-full px-3.5 py-1.5 text-sm font-medium ring-1 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-900';
    $chipIdle = 'bg-white text-slate-700 ring-slate-200 hover:ring-slate-400';
    $chipActive = 'bg-[#13261D] text-white ring-[#13261D]';
@endphp
<div class="border-b border-slate-200 bg-white">
 <div class="container mx-auto px-4 py-3">
  <form method="GET" action="{{ route('jobs.index') }}" role="search" class="grid grid-cols-2 gap-2 md:grid-cols-[minmax(0,1fr)_170px_170px_auto]">
   <label class="relative col-span-2 block md:col-span-1">
    <span class="sr-only">{{ __('Search jobs') }}</span>
    <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"><circle cx="9" cy="9" r="6" stroke="currentColor" stroke-width="1.8"/><path d="m14 14 3.5 3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
    <input type="search" name="q" placeholder="{{ __('Search by post, office or company') }}" class="h-11 w-full rounded-xl border-0 bg-slate-100 pl-9 pr-11 text-sm md:pr-3 text-slate-900 placeholder:text-slate-500 focus:bg-white focus:ring-2 focus:ring-slate-900">
    <button class="absolute right-1.5 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg bg-[#13261D] text-white md:hidden" aria-label="{{ __('Find jobs') }}"><svg viewBox="0 0 20 20" fill="none" class="h-4 w-4" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
   </label>
   <label class="block">
    <span class="sr-only">{{ __('Category') }}</span>
    <select name="category" onchange="this.form.submit()" class="h-11 w-full rounded-xl border-0 bg-slate-100 px-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-900">
     <option value="">{{ __('All categories') }}</option>
     @foreach($categories ?? [] as $cat)
      <option value="{{ $cat }}" @selected($cat === $job->category)>{{ __($cat) }}</option>
     @endforeach
    </select>
   </label>
   <label class="block">
    <span class="sr-only">{{ __('Location') }}</span>
    <select name="location" onchange="this.form.submit()" class="h-11 w-full rounded-xl border-0 bg-slate-100 px-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-900">
     <option value="">{{ __('All locations') }}</option>
     @foreach($locations ?? [] as $loc)
      <option value="{{ $loc }}">{{ $loc }}</option>
     @endforeach
    </select>
   </label>
   <button class="hidden h-11 rounded-xl bg-[#13261D] px-5 md:block text-sm font-semibold text-white hover:bg-black focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-400">{{ __('Find jobs') }}</button>
  </form>

  <div class="mt-3 flex items-center gap-3">
   <nav aria-label="{{ __('Browse jobs') }}" class="-mx-1 flex min-w-0 flex-1 gap-2 overflow-x-auto px-1 pb-1 [scrollbar-width:none]">
    <a href="{{ route('jobs.index') }}" class="{{ $chip }} {{ $chipIdle }}">{{ __('All jobs') }}</a>
    @foreach($chipCats as $cat)
     <a href="{{ route('jobs.index', ['category' => $cat]) }}" class="{{ $chip }} {{ $cat === $job->category ? $chipActive : $chipIdle }}" @if($cat === $job->category) aria-current="true" @endif>
      {{ __($cat) }}
      <span class="tabular-nums {{ $cat === $job->category ? 'text-white/70' : 'text-slate-400' }}">{{ $categoryCounts[$cat] }}</span>
     </a>
    @endforeach
    <a href="{{ route('jobs.index', ['posted_within' => 1, 'sort' => 'latest']) }}" class="{{ $chip }} {{ $chipIdle }}">{{ __('New jobs today') }}</a>
    <a href="{{ route('jobs.index', ['deadline_within' => 1, 'sort' => 'deadline']) }}" class="{{ $chip }} {{ $chipIdle }}">{{ __('Deadline tomorrow') }}</a>
    <a href="{{ route('jobs.archive') }}" class="{{ $chip }} {{ $chipIdle }}">{{ __('Expired archive') }}</a>
   </nav>

   @if(isset($related) && $related->isNotEmpty())
    <label class="hidden shrink-0 lg:block">
     <span class="sr-only">{{ __('Go to another job') }}</span>
     <select onchange="if (this.value) window.location.href = this.value" class="h-9 w-[280px] rounded-full border-0 bg-white pl-3.5 pr-8 text-sm font-medium text-slate-700 ring-1 ring-slate-200 hover:ring-slate-400 focus:ring-2 focus:ring-slate-900">
      <option value="">{{ __('Other :category circulars', ['category' => __($job->category)]) }}</option>
      @foreach($related as $other)
       <option value="{{ route('jobs.show', $other) }}">{{ \Illuminate\Support\Str::limit($other->title, 60) }}</option>
      @endforeach
     </select>
    </label>
   @endif
  </div>
 </div>
</div>
