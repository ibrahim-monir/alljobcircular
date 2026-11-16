<article class="group relative flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-slate-900/10">
 <div aria-hidden="true" class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 via-indigo-500 to-sky-400 opacity-0 transition group-hover:opacity-100"></div>
 <div class="flex items-start gap-3">
  <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-blue-100 bg-gradient-to-br from-blue-50 to-indigo-50 text-blue-700">
   <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5"><path d="M3.5 20V7.5h17V20M7 7.5V4h10v3.5M3.5 11h17M8 11v2h3v-2m2 0v2h3v-2M7 20v-3h10v3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </span>
  <div class="min-w-0 flex-1">
   <p class="truncate text-sm font-semibold text-slate-500">{{ $job->company_name }}</p>
   <h3 class="mt-1 line-clamp-2 text-lg font-bold leading-snug text-slate-900 transition group-hover:text-blue-700"><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a></h3>
  </div>
  @if($job->featured)<span class="shrink-0 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700">{{ __('Featured') }}</span>@endif
 </div>

 @if($job->description)
  <p class="mt-4 line-clamp-2 text-sm leading-6 text-slate-500">{{ \Illuminate\Support\Str::limit(strip_tags($job->description), 150) }}</p>
 @endif

 <div class="mt-4 flex flex-wrap gap-2 text-xs">
  <span class="rounded-lg bg-blue-50 px-2.5 py-1.5 font-semibold text-blue-700">{{ $job->category }}</span>
  <span class="rounded-lg bg-slate-100 px-2.5 py-1.5 font-medium text-slate-600">{{ __($job->job_type) }}</span>
  <span class="rounded-lg bg-slate-100 px-2.5 py-1.5 font-medium text-slate-600">{{ $job->location }}</span>
 </div>

 <div class="mt-auto pt-5">
  <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-3">
   <div class="min-w-0">
    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ __('Salary') }}</p>
    <p class="mt-1 truncate text-sm font-bold text-slate-800">{{ __($job->salary_label) }}</p>
   </div>
   @if($job->vacancies)
    <div class="shrink-0 text-right">
     <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ __('Vacancies') }}</p>
     <p class="mt-1 text-sm font-semibold text-slate-700">{{ $job->vacancies }}</p>
    </div>
   @endif
  </div>
  <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
   <p class="text-xs text-slate-500">{{ __('Deadline:') }} <span class="font-semibold text-slate-700">{{ $job->deadline->translatedFormat('d M Y') }}</span></p>
   <a href="{{ route('jobs.show', $job) }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg px-2 py-1.5 text-sm font-bold text-blue-700 transition hover:bg-blue-50">
    {{ __('View Job') }}
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-4 w-4 transition group-hover:translate-x-0.5"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
   </a>
  </div>
 </div>
</article>
