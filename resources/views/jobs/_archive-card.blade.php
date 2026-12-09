{{-- Job archive card (grid tile): logo, office, post, openings, View job. --}}
@php
    $isGovt = $job->company?->isGovernment() || $job->category === 'Government';
    $logoUrl = $job->displayLogoUrl();
    $days = $job->deadline_at ? (int) floor(now()->diffInDays($job->deadline_at, false)) : null;
    $isSaved = in_array($job->id, $savedJobIds ?? [], true);
@endphp
<article class="group relative flex h-full flex-col items-center overflow-hidden rounded-2xl bg-white px-3 pb-4 pt-5 text-center sm:px-4 sm:pb-5 sm:pt-6 shadow-[0_2px_10px_rgba(15,23,42,0.08)] ring-1 ring-slate-100 transition hover:-translate-y-0.5 hover:shadow-[0_10px_28px_-8px_rgba(14,107,67,0.28)] hover:ring-[#CFE3D6] motion-reduce:transform-none">
 {{-- Sector ribbon across the top-right corner (admin can hide it in Homepage Settings) --}}
 @if($showSectorRibbon ?? true)
 <span class="pointer-events-none absolute -right-11 top-5 z-[5] w-40 rotate-45 py-1 text-center text-[11px] font-bold leading-4 tracking-wide text-white shadow-md sm:-right-10 sm:top-6 sm:text-xs {{ $isGovt ? 'bg-gradient-to-r from-[#0B5636] via-[#12894F] to-[#0B5636]' : 'bg-gradient-to-r from-blue-800 via-blue-600 to-blue-800' }}">{{ $isGovt ? __('Government') : __('Private') }}</span>
 @endif

 @if($job->featured)
  <span class="absolute left-3 top-3 rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-bold text-amber-800" title="{{ __('Featured') }}">★ {{ __('Featured') }}</span>
 @endif
 @if($job->status === 'expired' || $job->application_status === 'closed')
  <span class="absolute right-3 top-3 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-700">{{ __('Expired') }}</span>
 @endif

 @auth
  @if(auth()->user()->role === 'job_seeker')
   <form method="POST" action="{{ $isSaved ? route('jobs.unsave', $job) : route('jobs.save', $job) }}" class="absolute left-2 z-10 {{ $job->featured ? 'top-9' : 'top-2' }}">
    @csrf
    @if($isSaved) @method('DELETE') @endif
    <button type="submit" class="rounded-full p-1.5 {{ $isSaved ? 'text-[#0E6B43]' : 'text-slate-300 hover:text-[#0E6B43]' }}" aria-label="{{ $isSaved ? __('Remove saved job') : __('Save Job') }}" title="{{ $isSaved ? __('Remove saved job') : __('Save Job') }}">
     <svg viewBox="0 0 24 24" class="h-5 w-5" aria-hidden="true" fill="{{ $isSaved ? 'currentColor' : 'none' }}"><path d="M6 4h12v16l-6-4-6 4V4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
    </button>
   </form>
  @endif
 @endauth

 {{-- Logo --}}
 <span class="flex h-14 w-14 shrink-0 sm:h-16 sm:w-16 items-center justify-center overflow-hidden rounded-full ring-4 {{ $logoUrl ? 'bg-white ring-slate-100' : ($isGovt ? 'bg-[#0E6B43] text-white ring-[#EAF4EE]' : 'bg-white ring-slate-100') }}" aria-hidden="true">
  @if($logoUrl)
   <img src="{{ $logoUrl }}" alt="" loading="lazy" class="h-full w-full object-contain p-1.5">
  @elseif($isGovt)
   <svg viewBox="0 0 24 24" fill="none" class="h-8 w-8"><path d="M3 21h18M5 21V10m4 11V10m6 11V10m4 11V10M2.5 8 12 3l9.5 5H2.5Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
  @else
   <span class="flex h-full w-full items-center justify-center bg-gradient-to-br from-blue-600 to-indigo-700 text-2xl font-bold text-white">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($job->company_name, 0, 1)) }}</span>
  @endif
 </span>

 {{-- Office / company name --}}
 <div class="mt-4 flex min-h-[4rem] w-full items-center justify-center rounded-xl bg-[#F4F6F5] px-2 py-2 sm:mt-5 sm:min-h-[4.25rem] sm:px-3 sm:py-2.5">
  <h3 class="line-clamp-2 text-sm font-semibold sm:text-[15px] leading-snug text-slate-900">
   <a href="{{ route('jobs.show', $job) }}" class="after:absolute after:inset-0 focus:outline-none" title="{{ $job->company_name }}">{{ $job->company_name }}</a>
  </h3>
 </div>

 {{-- Post --}}
 <p class="mt-3 line-clamp-2 min-h-[2.5rem] text-[13px] leading-5 text-slate-600 sm:text-sm" title="{{ $job->title }}">{{ $job->title }}</p>
 @if($job->urgent || $job->verified || $job->is_expiring_soon)
  <div class="mt-2">@include('jobs._badges', ['job' => $job, 'hideFeatured' => true])</div>
 @endif
 @if($job->relationLoaded('latestUpdate') && $job->latestUpdate?->created_at->gt(now()->subDays(14)))
  <a href="{{ route('jobs.show', $job->slug) }}#updates" class="relative z-10 mt-2 inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 {{ $job->latestUpdate->badgeClass() }}">{{ __('New') }}: {{ $job->latestUpdate->typeLabel() }}</a>
 @endif

 <div class="mt-3 flex flex-col items-center gap-1 text-sm">
  <span class="inline-flex items-center gap-1.5 text-slate-700">
   <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-[#0E6B43]" aria-hidden="true"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a4 4 0 0 1 0 7.8m2 3.2a3.5 3.5 0 0 1 2 3.1V20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
   {{ __('Openings') }}: <b class="font-semibold">{{ $job->vacancies ?: '—' }}</b>
  </span>
  @if($days !== null)
   <span class="block text-xs font-semibold {{ $days < 3 ? 'text-[#C8102E]' : 'text-slate-500' }}">{{ $days >= 1 ? __(':n days left', ['n' => $days]) : __('Closes today') }}</span>
  @endif
 </div>

 <span class="h-4 shrink-0" aria-hidden="true"></span>
 <span class="relative mt-auto inline-flex rounded-lg bg-[#EAF4EE] px-4 py-2 text-sm font-semibold text-[#0E6B43] transition group-hover:bg-[#0E6B43] group-hover:text-white">{{ __('View job') }}</span>
</article>
