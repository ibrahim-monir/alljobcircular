<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; line-height: 1.5; }
        h1 { font-size: 26px; margin: 0 0 4px; }
        h2 { font-size: 15px; margin: 18px 0 6px; border-bottom: 1px solid #334155; padding-bottom: 5px; }
        p { margin: 4px 0; white-space: pre-line; }
        .headline { color: #1d4ed8; font-size: 14px; font-weight: bold; }
        .meta { color: #475569; }
        .skills span { display: inline-block; margin: 3px 5px 3px 0; padding: 3px 7px; background: #f1f5f9; }
    </style>
</head>
<body>
    <h1>{{ $candidate->name }}</h1>
    @if($candidate->headline)<div class="headline">{{ $candidate->headline }}</div>@endif
    <div class="meta">
        {{ $candidate->email }}@if($candidate->phone) · {{ $candidate->phone }}@endif
        @if($candidate->location) · {{ $candidate->location }}@endif
    </div>

    @if($candidate->work_experience)
        <h2>Work Experience</h2>
        <p>{{ $candidate->work_experience }}</p>
    @endif
    @if($candidate->education)
        <h2>Education</h2>
        <p>{{ $candidate->education }}</p>
    @endif
    @if($candidate->skills)
        <h2>Skills</h2>
        <div class="skills">
            @foreach($candidate->skillList() as $skill)<span>{{ $skill }}</span>@endforeach
        </div>
    @endif
    @if($candidate->experience_years !== null)
        <h2>Experience</h2>
        <p>{{ $candidate->experience_years }} years</p>
    @endif
</body>
</html>
