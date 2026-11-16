@extends('layouts.app')
@section('title', __('Choose a new password').' | All Job Circular')
@section('content')
<div class="container mx-auto max-w-md px-4 py-16">
    <form method="POST" action="{{ route('password.update') }}" class="rounded-2xl border bg-white p-7">
        @csrf
        <h1 class="text-2xl font-black">{{ __('Choose a new password') }}</h1>
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="mt-5 block text-sm font-semibold">{{ __('Email') }}
            <input type="email" name="email" value="{{ old('email', $email) }}" required class="mt-1 w-full rounded-lg border p-3">
        </label>
        <label class="mt-4 block text-sm font-semibold">{{ __('New password') }}
            <input type="password" name="password" required autocomplete="new-password" class="mt-1 w-full rounded-lg border p-3">
        </label>
        <label class="mt-4 block text-sm font-semibold">{{ __('Confirm password') }}
            <input type="password" name="password_confirmation" required autocomplete="new-password" class="mt-1 w-full rounded-lg border p-3">
        </label>
        @if($errors->any())<ul class="mt-3 list-inside list-disc text-sm text-red-600">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
        <button class="mt-5 w-full rounded-lg bg-blue-700 p-3 font-bold text-white">{{ __('Reset password') }}</button>
    </form>
</div>
@endsection
