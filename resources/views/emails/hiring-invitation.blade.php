@php
    $employerName = $invitation->employer->company_name ?: $invitation->employer->name;
    $isInterview = $invitation->isInterview();
    $calendarUrl = null;
    if ($invitation->interview_at) {
        $start = $invitation->interview_at->copy();
        $calendarUrl = 'https://calendar.google.com/calendar/render?' . http_build_query([
            'action' => 'TEMPLATE',
            'text' => __('Interview') . ' - ' . $employerName,
            'dates' => $start->format('Ymd\THis') . '/' . $start->copy()->addHour()->format('Ymd\THis'),
            'ctz' => config('app.timezone') === 'UTC' ? 'Asia/Dhaka' : config('app.timezone'),
            'details' => $invitation->job ? $invitation->job->title : '',
            'location' => (string) $invitation->interview_location,
        ]);
    }
@endphp
<div style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a">
    <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e2e8f0">
        <div style="background:#1e3a8a;padding:18px 24px;color:#ffffff;font-weight:800;letter-spacing:.08em">{{ strtoupper(config('app.name')) }}</div>
        <div style="padding:24px">
            <h1 style="margin:0 0 8px;font-size:20px">{{ $isInterview ? __('You are invited to an interview') : __('You have a hiring invitation') }}</h1>
            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#334155">
                {{ $isInterview
                    ? __(':employer has invited you to an interview.', ['employer' => $employerName])
                    : __(':employer would like to discuss a hiring opportunity with you.', ['employer' => $employerName]) }}
            </p>

            @if($isInterview || $invitation->job)
                <table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;background:#eef2ff;border-radius:10px;font-size:14px">
                    @if($invitation->job)
                        <tr><td style="padding:10px 14px;font-weight:bold;width:130px">{{ __('Job:') }}</td><td style="padding:10px 14px"><a href="{{ route('jobs.show', $invitation->job) }}" style="color:#1d4ed8">{{ $invitation->job->title }}</a></td></tr>
                    @endif
                    @if($invitation->interview_at)
                        <tr><td style="padding:10px 14px;font-weight:bold">{{ __('When:') }}</td><td style="padding:10px 14px">{{ $invitation->interview_at->translatedFormat('l, d M Y, h:i A') }}</td></tr>
                    @endif
                    @if($invitation->interviewTypeLabel())
                        <tr><td style="padding:10px 14px;font-weight:bold">{{ __('Type:') }}</td><td style="padding:10px 14px">{{ $invitation->interviewTypeLabel() }}</td></tr>
                    @endif
                    @if($invitation->interview_location)
                        <tr><td style="padding:10px 14px;font-weight:bold">{{ $invitation->locationIsLink() ? __('Meeting link:') : __('Address:') }}</td>
                            <td style="padding:10px 14px;word-break:break-word">@if($invitation->locationIsLink())<a href="{{ $invitation->interview_location }}" style="color:#1d4ed8">{{ $invitation->interview_location }}</a>@else{{ $invitation->interview_location }}@endif</td></tr>
                    @endif
                </table>
            @endif

            @if($invitation->message)
                <p style="margin:20px 0 6px;font-weight:bold;font-size:14px">{{ __('Message from the employer:') }}</p>
                <p style="margin:0;padding:12px 14px;background:#f8fafc;border-left:3px solid #1d4ed8;font-size:14px;line-height:1.6;white-space:pre-line">{{ $invitation->message }}</p>
            @endif

            <p style="margin:22px 0 14px;font-size:14px;color:#334155">{{ __('Please sign in to your dashboard to accept or decline this invitation.') }}</p>
            <a href="{{ route('dashboard') }}" style="display:inline-block;background:#1d4ed8;color:#ffffff;text-decoration:none;font-weight:bold;padding:12px 20px;border-radius:8px">{{ __('Open dashboard') }}</a>
            @if($calendarUrl)
                <a href="{{ $calendarUrl }}" style="display:inline-block;margin-left:8px;color:#1d4ed8;text-decoration:none;font-weight:bold;padding:12px 16px;border:1px solid #c7d2fe;border-radius:8px">{{ __('Add to Google Calendar') }}</a>
            @endif
        </div>
        <div style="padding:14px 24px;background:#f8fafc;color:#64748b;font-size:12px">&copy; {{ date('Y') }} {{ config('app.name') }} · <a href="{{ url('/') }}" style="color:#64748b">{{ parse_url(url('/'), PHP_URL_HOST) }}</a></div>
    </div>
</div>
