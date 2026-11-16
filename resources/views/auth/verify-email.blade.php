@extends('layouts.app')
@section('title', __('Verify your email address').' | All Job Circular')
@section('content')
<div class="container mx-auto max-w-xl px-4 py-16">
    <section class="rounded-2xl border bg-white p-7">
        <h1 class="text-2xl font-black">{{ __('Verify your email address') }}</h1>
        <p class="mt-3 text-slate-600">{{ __('Open the verification link sent to') }} <b>{{ auth()->user()->email }}</b> {{ __('before using your dashboard.') }}</p>
        <form method="POST" action="{{ route('verification.send') }}" class="mt-5">
            @csrf
            <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Resend verification email') }}</button>
        </form>
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button class="text-sm text-slate-500 underline">{{ __('Log out') }}</button>
        </form>
    </section>
</div>
@endsection
