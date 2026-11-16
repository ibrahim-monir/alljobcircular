<h1>{{ __('Application submitted') }}</h1>
<p>{{ __('Your application for :job at :company has been received.', ['job' => $application->job->title, 'company' => $application->job->company_name]) }}</p>
<p>{{ __('You can review its status from your job seeker dashboard.') }}</p>
