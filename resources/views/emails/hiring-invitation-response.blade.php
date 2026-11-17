<h1>{{ __('Hiring invitation response') }}</h1>
<p>{{ __(':candidate :response your hiring invitation.', [
    'candidate' => $invitation->candidate->name,
    'response' => $invitation->status === 'accepted' ? __('accepted') : __('declined'),
]) }}</p>
<p><a href="{{ route('dashboard') }}">{{ __('Sign in to your dashboard to view the response.') }}</a></p>
