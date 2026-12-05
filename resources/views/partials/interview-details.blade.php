@if($invitation->isInterview() || $invitation->job)
    <div class="mt-3 rounded-lg border border-indigo-100 bg-indigo-50/60 p-3 text-sm text-slate-700">
        <p class="text-xs font-bold uppercase tracking-wide text-indigo-700">{{ $invitation->isInterview() ? __('Interview') : __('Job') }}</p>
        <dl class="mt-1.5 space-y-1">
            @if($invitation->job)
                <div><dt class="inline font-semibold">{{ __('Job:') }}</dt> <dd class="inline"><a href="{{ route('jobs.show', $invitation->job) }}" class="text-blue-700 hover:underline">{{ $invitation->job->title }}</a></dd></div>
            @endif
            @if($invitation->interview_at)
                <div><dt class="inline font-semibold">{{ __('When:') }}</dt> <dd class="inline">{{ $invitation->interview_at->translatedFormat('d M Y, h:i A') }}</dd></div>
            @endif
            @if($invitation->interviewTypeLabel())
                <div><dt class="inline font-semibold">{{ __('Type:') }}</dt> <dd class="inline">{{ $invitation->interviewTypeLabel() }}</dd></div>
            @endif
            @if($invitation->interview_location)
                <div><dt class="inline font-semibold">{{ $invitation->locationIsLink() ? __('Meeting link:') : __('Address:') }}</dt>
                    <dd class="inline break-words">@if($invitation->locationIsLink())<a href="{{ $invitation->interview_location }}" target="_blank" rel="noopener" class="text-blue-700 hover:underline">{{ $invitation->interview_location }}</a>@else{{ $invitation->interview_location }}@endif</dd></div>
            @endif
        </dl>
    </div>
@endif
