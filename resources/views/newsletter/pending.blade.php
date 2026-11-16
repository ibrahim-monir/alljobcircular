@extends('layouts.app')
@section('title', __('Confirm Newsletter Subscription').' | All Job Circular')
@section('content')
<section class="container mx-auto max-w-2xl px-4 py-12">
    <div class="rounded-2xl border bg-white p-7">
        <h1 class="text-2xl font-black">{{ __('Check your inbox') }}</h1>
        <p class="mt-3 text-slate-600">{{ __('Your newsletter subscription is not active until you confirm the email we sent. If you do not see it, check your spam folder or submit the form again.') }}</p>
    </div>
</section>
@endsection
