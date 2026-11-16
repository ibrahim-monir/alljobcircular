@extends('layouts.app')
@section('title', __('Forgot password?').' | All Job Circular')
@section('content')
<div class="container mx-auto max-w-md px-4 py-16">
    <form method="POST" action="{{ route('password.email') }}" class="rounded-2xl border bg-white p-7">
        @csrf
        <h1 class="text-2xl font-black">{{ __('Reset your password') }}</h1>
        <p class="mt-2 text-sm text-slate-500">{{ __('Enter your account email and we will send a reset link if it matches an account.') }}</p>
        <label class="mt-5 block text-sm font-semibold">{{ __('Email') }}
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border p-3">
        </label>
        @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        <button class="mt-5 w-full rounded-lg bg-blue-700 p-3 font-bold text-white">{{ __('Send reset link') }}</button>
        <a href="{{ route('login') }}" class="mt-4 block text-center text-sm text-blue-700">{{ __('Back to login') }}</a>
    </form>
</div>
@endsection
