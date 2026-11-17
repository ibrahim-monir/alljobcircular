<h1>{{ __('You have a hiring invitation') }}</h1>
<p>{{ __(':employer would like to discuss a hiring opportunity with you.', ['employer' => $invitation->employer->company_name ?: $invitation->employer->name]) }}</p>
@if($invitation->message)
    <p>{{ __('Message from the employer:') }}</p>
    <p>{{ $invitation->message }}</p>
@endif
<p><a href="{{ route('dashboard') }}">{{ __('Sign in to your dashboard to accept or decline this invitation.') }}</a></p>
