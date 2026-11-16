@extends('layouts.app')
@section('title', __('Unsubscribe').' | All Job Circular')
@section('content')
<section class="container mx-auto max-w-2xl px-4 py-12">
    <div class="rounded-2xl border bg-white p-7">
        <h1 class="text-2xl font-black">{{ __('Unsubscribe from the newsletter?') }}</h1>
        <p class="mt-3 text-slate-600">{{ __('This will stop future newsletter emails to') }} {{ $subscriber->email }}.</p>
        <form method="POST" action="{{ route('newsletter.unsubscribe', array_merge(['subscriber' => $subscriber->id], request()->query())) }}" class="mt-5">
            @csrf
            <button class="rounded-lg bg-red-700 px-5 py-3 font-bold text-white">{{ __('Confirm unsubscribe') }}</button>
        </form>
    </div>
</section>
@endsection
