<h1>{{ __('Your application status changed') }}</h1>
<p>{{ __('The status of your application for :job changed from :previous to :current.', ['job' => $application->job->title, 'previous' => __(ucfirst($previousStatus)), 'current' => __(ucfirst($application->status))]) }}</p>
<p>{{ __('Visit your job seeker dashboard for details.') }}</p>
