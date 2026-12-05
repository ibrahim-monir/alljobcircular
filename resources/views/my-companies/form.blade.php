@extends('layouts.app')
@section('title', ($company->exists ? __('Edit company') : __('Create company')).' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-3xl px-4 py-10">
    <a href="{{ route('my-companies.index') }}" class="text-sm font-semibold text-blue-700">← {{ __('Companies') }}</a>
    <h1 class="mt-2 text-3xl font-black">{{ $company->exists ? __('Edit company') : __('Create company') }}</h1>
    <p class="mt-2 text-slate-600">{{ __('After saving, we will send a verification code by SMS to the company phone number.') }}</p>

    <form method="POST" action="{{ $company->exists ? route('my-companies.update', $company) : route('my-companies.store') }}" class="mt-6 grid gap-4 rounded-2xl border bg-white p-6 md:grid-cols-2">
        @csrf
        @if($company->exists) @method('PUT') @endif

        @if($errors->any())
            <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700 md:col-span-2">
                <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <label class="text-sm font-semibold md:col-span-2">{{ __('Company name') }} *
            <input name="name" value="{{ old('name', $company->name) }}" required maxlength="160" class="mt-1 w-full rounded-lg border p-3 font-normal">
        </label>
        <label class="text-sm font-semibold">{{ __('Mobile number (for verification)') }} *
            <input name="phone" type="tel" value="{{ old('phone', $company->phone) }}" required placeholder="01XXXXXXXXX" class="mt-1 w-full rounded-lg border p-3 font-normal">
            @if($company->exists && $company->isVerified())
                <span class="mt-1 block text-xs font-normal text-amber-700">{{ __('Changing the number will require verifying it again.') }}</span>
            @endif
        </label>
        <label class="text-sm font-semibold">{{ __('Email') }}
            <input name="email" type="email" value="{{ old('email', $company->email) }}" class="mt-1 w-full rounded-lg border p-3 font-normal">
        </label>
        <label class="text-sm font-semibold">{{ __('Website') }}
            <input name="website" type="url" value="{{ old('website', $company->website) }}" placeholder="https://" class="mt-1 w-full rounded-lg border p-3 font-normal">
        </label>
        <label class="text-sm font-semibold">{{ __('Address') }}
            <input name="address" value="{{ old('address', $company->address) }}" class="mt-1 w-full rounded-lg border p-3 font-normal">
        </label>
        <label class="text-sm font-semibold md:col-span-2">{{ __('About the company') }}
            <textarea name="description" rows="4" maxlength="2000" class="mt-1 w-full rounded-lg border p-3 font-normal">{{ old('description', $company->description) }}</textarea>
        </label>
        <div class="md:col-span-2">
            <button class="rounded-xl bg-blue-700 px-6 py-3 font-bold text-white hover:bg-blue-800">{{ $company->exists ? __('Save changes') : __('Create & verify phone') }}</button>
        </div>
    </form>
</div>
@endsection
