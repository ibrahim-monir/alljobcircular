<h1>{{ $subjectLine }}</h1>
<div style="white-space: pre-line">{{ $messageBody }}</div>
<hr>
<p>{{ __('You received this email because you confirmed a newsletter subscription.') }}</p>
<p><a href="{{ $unsubscribeUrl }}">{{ __('Unsubscribe from future newsletters') }}</a></p>
