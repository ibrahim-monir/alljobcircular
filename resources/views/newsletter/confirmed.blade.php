@extends('layouts.app')
@section('title', __('Subscription Confirmed').' | All Job Circular')
@section('content')
<section class="container mx-auto max-w-2xl px-4 py-12">
    <div class="rounded-2xl border bg-white p-7">
        <h1 class="text-2xl font-black">{{ __('Subscription confirmed') }}</h1>
        <p class="mt-3 text-slate-600">{{ __('You are subscribed to occasional job and career updates. Each email includes an unsubscribe link.') }}</p>
        <a href="{{ route('jobs.index') }}" class="mt-5 inline-block font-semibold text-blue-700">{{ __('Browse jobs') }} →</a>
    </div>
</section>
@endsection
