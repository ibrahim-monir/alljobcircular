@extends('layouts.app')
@section('title', __('Verify company phone').' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-xl px-4 py-10">
    <a href="{{ route('my-companies.index') }}" class="text-sm font-semibold text-blue-700">← {{ __('Companies') }}</a>
    <div class="mt-3 rounded-2xl border bg-white p-6">
        <h1 class="text-2xl font-black">{{ __('Verify company phone') }}</h1>
        <p class="mt-2 text-slate-600"><strong>{{ $company->name }}</strong> · {{ $company->maskedPhone() }}</p>

        @if($errors->any())
            <div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        @if($company->isVerified())
            <p class="mt-4 rounded-lg bg-emerald-50 p-3 font-semibold text-emerald-800">✓ {{ __('This phone number is verified.') }}</p>
        @else
            @unless($smsReady)
                <p class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ __('SMS sending is not set up yet, so codes cannot be sent right now.') }}</p>
            @endunless

            <form method="POST" action="{{ route('my-companies.send-otp', $company) }}" class="mt-5">
                @csrf
                <button class="w-full rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 font-bold text-blue-700 hover:bg-blue-100">
                    {{ $company->otp_sent_at ? __('Resend code') : __('Send verification code') }}
                </button>
            </form>

            <form method="POST" action="{{ route('my-companies.check-otp', $company) }}" class="mt-4">
                @csrf
                <label class="text-sm font-semibold">{{ __('6-digit code') }}
                    <input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required class="mt-1 w-full rounded-lg border p-3 text-center text-2xl font-bold tracking-[0.5em]">
                </label>
                <button class="mt-3 w-full rounded-xl bg-blue-700 px-4 py-3 font-bold text-white hover:bg-blue-800">{{ __('Verify') }}</button>
            </form>

            @if(auth()->user()->role === 'admin')
                <form method="POST" action="{{ route('my-companies.mark-verified', $company) }}" class="mt-6 border-t pt-4">
                    @csrf
                    <p class="text-xs text-slate-500">{{ __('Admin only: use this when the number cannot receive an SMS (e.g. a government office) and you have confirmed it another way.') }}</p>
                    <button class="mt-2 text-sm font-bold text-slate-700 underline hover:text-blue-700">{{ __('Mark as verified (admin)') }}</button>
                </form>
            @endif
        @endif
    </div>
</div>
@endsection
