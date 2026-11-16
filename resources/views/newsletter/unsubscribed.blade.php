@extends('layouts.app')
@section('title', __('Unsubscribed').' | All Job Circular')
@section('content')
<section class="container mx-auto max-w-2xl px-4 py-12">
    <div class="rounded-2xl border bg-white p-7">
        <h1 class="text-2xl font-black">{{ __('You are unsubscribed') }}</h1>
        <p class="mt-3 text-slate-600">{{ __('No further newsletter messages will be sent to this address.') }}</p>
    </div>
</section>
@endsection
