@php($savedJobIds = $savedJobIds ?? $savedFeaturedIds ?? [])
@php($isSaved = in_array($job->id, $savedJobIds, true))
<article class="group flex min-h-36 gap-4 rounded-xl border border-slate-200 bg-white p-5 transition duration-200 hover:border-blue-200 hover:shadow-lg hover:shadow-slate-900/5">
 <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-lg font-black text-white shadow-sm">
  {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($job->company_name, 0, 1)) }}
 </span>
 <div class="min-w-0 flex-1">
  <div class="flex items-start gap-2">
   <div class="min-w-0 flex-1">
    <div class="flex min-w-0 items-center gap-2">
     <h3 class="min-w-0 truncate font-bold text-slate-900 transition group-hover:text-blue-700">
      <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
     </h3>
     @if($job->featured)
      <span class="shrink-0 text-xs font-semibold text-emerald-600">{{ __('Featured') }}</span>
     @endif
    </div>
    <p class="mt-1 truncate text-sm text-slate-500">{{ $job->company_name }}</p>
   </div>
   @auth
    @if(auth()->user()->role === 'job_seeker')
     <form method="POST" action="{{ $isSaved ? route('jobs.unsave', $job) : route('jobs.save', $job) }}" class="shrink-0">
      @csrf
      @if($isSaved) @method('DELETE') @endif
      <button type="submit" class="rounded-md p-1.5 text-slate-400 transition hover:bg-blue-50 hover:text-blue-700" aria-label="{{ $isSaved ? __('Remove saved job') : __('Save Job') }}" title="{{ $isSaved ? __('Remove saved job') : __('Save Job') }}">
       <svg aria-hidden="true" viewBox="0 0 24 24" fill="{{ $isSaved ? 'currentColor' : 'none' }}" class="h-5 w-5"><path d="M6 4.75A1.75 1.75 0 0 1 7.75 3h8.5A1.75 1.75 0 0 1 18 4.75V21l-6-4-6 4V4.75Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
     </form>
    @endif
   @else
    <a href="{{ route('login') }}" class="shrink-0 rounded-md p-1.5 text-slate-400 transition hover:bg-blue-50 hover:text-blue-700" aria-label="{{ __('Login to save job') }}" title="{{ __('Login to save job') }}">
     <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M6 4.75A1.75 1.75 0 0 1 7.75 3h8.5A1.75 1.75 0 0 1 18 4.75V21l-6-4-6 4V4.75Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
   @endauth
  </div>
  <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-500 sm:text-sm">
   <span class="inline-flex items-center gap-1.5">
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 shrink-0"><path d="M3.5 20V7.5h17V20M7 7.5V4h10v3.5M3.5 11h17M8 11v2h3v-2m2 0v2h3v-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    {{ $job->category }}
   </span>
   <span class="inline-flex items-center gap-1.5">
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 shrink-0"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.5"/></svg>
    {{ $job->location }}
   </span>
   <span class="inline-flex items-center gap-1.5">
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 shrink-0"><path d="M3 7.5h18v12H3zM7 7.5V5h10v2.5m-14 4h18m-14 4h3m-3 2h7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span class="truncate">{{ __($job->salary_label) }}</span>
   </span>
  </div>
  <div class="mt-3 flex flex-wrap items-center gap-2">
   <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ __($job->job_type) }}</span>
   @if($job->vacancies)
    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">{{ $job->vacancies }} {{ __('vacancies') }}</span>
   @endif
   <span class="ml-auto text-xs text-slate-500">{{ __('Deadline:') }} {{ $job->deadline?->translatedFormat('d M Y') ?? __('Not set') }}</span>
  </div>
 </div>
</article>
