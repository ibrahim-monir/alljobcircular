<h1 style="font-size:20px">{{ __('A new job matches your saved search') }}</h1>
<p><strong>{{ $job->title }}</strong> · {{ $job->company_name }}</p>
<p>{{ __('Category') }}: {{ $job->category_label }}</p>
<p>{{ __('Location') }}: {{ $job->location_label }}</p>
<p><a href="{{ route('jobs.show', $job->slug) }}">{{ __('View job') }}</a></p>
<p>{{ __('Manage your saved searches from your candidate dashboard.') }} <a href="{{ route('dashboard') }}">{{ __('Job alerts') }}</a></p>
@foreach($unsubscribeLinks as $link)
    <p><a href="{{ $link['url'] }}">{{ __('Unsubscribe from alert') }}{{ $link['label'] ? ': '.$link['label'] : '' }}</a></p>
@endforeach
