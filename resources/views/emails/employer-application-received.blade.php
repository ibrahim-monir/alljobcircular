<h1>{{ __('New job application received') }}</h1>
<p>{{ __(':candidate applied for :job.', ['candidate' => $application->candidate->name, 'job' => $application->job->title]) }}</p>
<p>{{ __('Candidate email:') }} {{ $application->candidate->email }}</p>
<p><a href="{{ route('dashboard') }}">{{ __('Sign in to review applications and access the candidate profile.') }}</a></p>
