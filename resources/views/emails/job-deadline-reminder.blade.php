<h1>{{ __('Application deadline approaching') }}</h1>
<p>{{ __('The application deadline for :title is in 3 days.', ['title' => $job->title]) }}</p>
<p>{{ __('Deadline:') }} {{ $job->deadline_label }}</p>
<p><a href="{{ route('jobs.show', $job) }}">{{ __('View job details') }}</a></p>
