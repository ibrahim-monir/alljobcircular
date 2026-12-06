{{-- Horizontally scrolling strip of other live jobs in the same category. --}}
@if(isset($related) && $related->isNotEmpty())
<section class="border-t border-slate-200 bg-white" aria-labelledby="related-heading">
 <div class="container mx-auto px-4 py-10">
  <div class="flex items-end justify-between gap-4">
   <div>
    <h2 id="related-heading" class="text-xl font-bold text-[#13261D]">{{ __('More :category jobs', ['category' => __($job->category_label)]) }}</h2>
    <p class="mt-1 text-sm text-slate-500">{{ __('Live circulars you can still apply for') }}</p>
   </div>
   <div class="flex shrink-0 items-center gap-2">
    <a href="{{ route('jobs.index', ['category' => $job->category]) }}" class="hidden text-sm font-semibold text-[#13261D] underline-offset-4 hover:underline sm:inline">{{ __('See all') }}</a>
    <button type="button" data-related-scroll="-1" class="flex h-9 w-9 items-center justify-center rounded-full ring-1 ring-slate-200 hover:bg-slate-50" aria-label="{{ __('Previous') }}"><svg viewBox="0 0 20 20" fill="none" class="h-4 w-4" aria-hidden="true"><path d="m12 5-5 5 5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
    <button type="button" data-related-scroll="1" class="flex h-9 w-9 items-center justify-center rounded-full ring-1 ring-slate-200 hover:bg-slate-50" aria-label="{{ __('Next') }}"><svg viewBox="0 0 20 20" fill="none" class="h-4 w-4" aria-hidden="true"><path d="m8 5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
   </div>
  </div>

  <ul data-related-track class="mt-4 flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth p-1 pb-2 [scrollbar-width:none]">
   @foreach($related as $other)
    @php
     $days = $other->deadline_at ? (int) floor(now()->diffInDays($other->deadline_at, false)) : null;
     $soon = $days !== null && $days < 3;
    @endphp
    <li class="w-[280px] shrink-0 snap-start">
     <a href="{{ route('jobs.show', $other) }}" class="group flex h-full flex-col rounded-2xl p-5 ring-1 ring-slate-200 transition hover:ring-[#0E6B43] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0E6B43]">
      <p class="truncate text-xs font-medium text-slate-500">{{ $other->company_name }}</p>
      <h3 class="mt-1.5 line-clamp-2 font-semibold leading-snug text-[#13261D] group-hover:text-[#0E6B43]">{{ $other->title }}</h3>
      <div class="mt-auto flex items-center justify-between gap-2 pt-4 text-sm">
       <span class="text-slate-600">@if($other->vacancies){{ trans_choice(':count vacancy|:count vacancies', (int) $other->vacancies) }}@else{{ $other->location }}@endif</span>
       <span class="font-semibold {{ $soon ? 'text-[#C8102E]' : 'text-[#0E6B43]' }}">{{ $days >= 1 ? __(':n days left', ['n' => $days]) : __('Closes today') }}</span>
      </div>
     </a>
    </li>
   @endforeach
  </ul>
 </div>
</section>
<script>
(function () {
    var track = document.querySelector('[data-related-track]');
    if (!track) return;
    document.querySelectorAll('[data-related-scroll]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            track.scrollBy({ left: Number(btn.dataset.relatedScroll) * (track.clientWidth * 0.8), behavior: 'smooth' });
        });
    });
})();
</script>
@endif
