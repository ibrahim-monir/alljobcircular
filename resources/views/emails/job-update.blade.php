@php($job = $update->job)
<h1 style="font-size:20px">{{ $update->typeLabel() }}: {{ $update->title }}</h1>
<p>{{ __('There is a new update for a job you saved') }}: <strong>{{ $job->title }}</strong> ({{ $job->company_name }})</p>
@if($update->event_date)<p>{{ __('Date') }}: <strong>{{ $update->event_date->translatedFormat('d F Y') }}</strong></p>@endif
@if($update->body)<p>{!! nl2br(e($update->body)) !!}</p>@endif
@if($update->link)<p><a href="{{ $update->link }}">{{ __('Open official link') }}</a></p>@endif
<p><a href="{{ route('jobs.show', $job->slug) }}#updates">{{ __('See all updates for this job') }}</a></p>
<p style="color:#64748b;font-size:12px">{{ __('You received this email because you saved this job on Job Khobor. Remove it from your saved jobs to stop these emails.') }}</p>
