<div class="flex flex-wrap gap-2">
    @if($job->featured && !($hideFeatured ?? false))<span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">{{ __('Featured') }}</span>@endif
    @if($job->urgent)<span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-800">{{ __('Urgent Hiring') }}</span>@endif
    @if($job->verified)<span class="rounded-full bg-sky-100 px-2.5 py-1 text-xs font-semibold text-sky-800">{{ __('Verified Job') }}</span>@endif
    @if($job->is_expiring_soon)<span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold text-orange-800">{{ __('Expiring Soon') }}</span>@endif
</div>
