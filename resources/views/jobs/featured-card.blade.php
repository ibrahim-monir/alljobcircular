@php($savedJobIds = $savedJobIds ?? $savedFeaturedIds ?? [])
@php($isSaved = in_array($job->id, $savedJobIds, true))
@php($logoUrl = $job->displayLogoUrl())
@php($avatarTone = ['from-blue-600 to-indigo-700', 'from-emerald-500 to-teal-600', 'from-amber-500 to-orange-600', 'from-rose-500 to-pink-600', 'from-violet-500 to-purple-700', 'from-sky-500 to-cyan-600'][crc32((string) $job->company_name) % 6])
<article class="group flex min-h-36 flex-col relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.02] transition duration-300 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-950/[0.06]">
 <div class="flex flex-1 gap-4 p-5">
 <span class="relative flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl {{ $logoUrl ? 'bg-white ring-1 ring-slate-200' : 'bg-gradient-to-br '.$avatarTone.' text-white shadow-md shadow-slate-900/10' }} text-lg font-black">
  @if($logoUrl)
   <img src="{{ $logoUrl }}" alt="{{ $job->company_name }} {{ __('logo') }}" loading="lazy" class="h-full w-full object-contain p-1">
  @else
   {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($job->company_name, 0, 1)) }}
  @endif
  @if($job->featured)
   <span class="absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-amber-400 text-white ring-2 ring-white" title="{{ __('Featured') }}"><span class="sr-only">{{ __('Featured') }}</span><svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" class="h-3 w-3"><path d="M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4l-5.2 2.7 1-5.8-4.3-4.1 5.9-.9z"/></svg></span>
  @endif
 </span>
 <div class="min-w-0 flex-1">
  <div class="flex items-start gap-2">
   <div class="min-w-0 flex-1">
    <div class="flex min-w-0 items-start gap-2">
     <h3 class="line-clamp-2 min-w-0 font-bold leading-snug text-slate-900 transition group-hover:text-blue-700">
      <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
     </h3>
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
    {{ $job->category_label }}
   </span>
   <span class="inline-flex items-center gap-1.5">
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 shrink-0"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.5"/></svg>
    {{ $job->location_label }}
   </span>
   @unless($hideSalary ?? false)
   <span class="inline-flex items-center gap-1.5">
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 shrink-0"><path d="M3 7.5h18v12H3zM7 7.5V5h10v2.5m-14 4h18m-14 4h3m-3 2h7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span class="truncate">{{ __($job->salary_label) }}</span>
   </span>
   @endunless
  </div>
  <div class="mt-3">@include('jobs._badges', ['job' => $job])</div>
  @if($job->vacancies && ! ($hideVacancies ?? false))
   <p class="mt-2 text-xs font-medium text-slate-500">{{ $job->vacancies }} {{ (int) $job->vacancies === 1 ? __('vacancy') : __('vacancies') }}</p>
  @endif
 </div>
 </div>
 <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 bg-slate-50/80 px-5 py-3 transition group-hover:bg-blue-50/50">
  <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/15">
   <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-3.5 w-3.5"><path d="M3.5 8.5h17v11a1 1 0 0 1-1 1h-15a1 1 0 0 1-1-1zM8 8.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>{{ __($job->job_type) }}
  </span>
  <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-3.5 w-3.5 text-rose-500"><path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>{{ __('Deadline:') }} {{ $job->deadline?->translatedFormat('d M Y') ?? __('Not set') }}</span>
 </div>
</article>