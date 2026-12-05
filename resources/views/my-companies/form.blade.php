@extends('layouts.app')
@section('title', ($company->exists ? __('Edit company') : __('Create company')).' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-3xl px-4 py-10">
    <a href="{{ route('my-companies.index') }}" class="text-sm font-semibold text-blue-700">← {{ __('Companies') }}</a>
    <h1 class="mt-2 text-3xl font-black">{{ $company->exists ? __('Edit company') : __('Create company') }}</h1>
    @php $isGovtForm = old('type', $company->type ?? 'private') === 'government'; @endphp
    <p data-sms-note class="mt-2 text-slate-600 @if($isGovtForm) hidden @endif">{{ __('After saving, we will send a verification code by SMS to the company phone number.') }}</p>

    <form method="POST" action="{{ $company->exists ? route('my-companies.update', $company) : route('my-companies.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 rounded-2xl border bg-white p-6 md:grid-cols-2">
        @csrf
        @if($company->exists) @method('PUT') @endif

        @if($errors->any())
            <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700 md:col-span-2">
                <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @php $isGovt = old('type', $company->type ?? 'private') === 'government'; @endphp
        @if(auth()->user()->role === 'admin')
            <fieldset class="md:col-span-2">
                <legend class="text-sm font-semibold">{{ __('Organization type') }}</legend>
                <div class="mt-2 flex flex-wrap gap-3">
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border px-4 py-3 text-sm font-normal has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                        <input type="radio" name="type" value="private" @checked(! $isGovt) data-org-type> {{ __('Private company / NGO') }}
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border px-4 py-3 text-sm font-normal has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                        <input type="radio" name="type" value="government" @checked($isGovt) data-org-type> {{ __('Government organization') }}
                    </label>
                </div>
                <p data-govt-note class="mt-2 rounded-lg bg-blue-50 p-3 text-xs text-blue-800 @unless($isGovt) hidden @endunless">{{ __('Government organizations are verified by admin. No SMS code is needed and the phone number is optional.') }}</p>
            </fieldset>
        @endif
        <label class="text-sm font-semibold md:col-span-2">{{ __('Company name') }} *
            <input name="name" value="{{ old('name', $company->name) }}" required maxlength="160" class="mt-1 w-full rounded-lg border p-3 font-normal">
        </label>
        <label class="text-sm font-semibold"><span data-phone-label>{{ $isGovt ? __('Phone number (optional)') : __('Mobile number (for verification)').' *' }}</span>
            <input name="phone" type="tel" value="{{ old('phone', $company->phone) }}" @unless($isGovt) required @endunless placeholder="01XXXXXXXXX" class="mt-1 w-full rounded-lg border p-3 font-normal" data-phone-input>
            @if($company->exists && $company->isVerified() && ! $isGovt)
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
        <div class="md:col-span-2">
            <span class="text-sm font-semibold">{{ __('Logo') }}</span>
            <div class="mt-1 flex flex-wrap items-center gap-4 rounded-lg border p-3">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-50 ring-1 ring-slate-200">
                    <img data-logo-preview src="{{ $company->logoUrl() }}" alt="" class="h-full w-full object-contain p-1 @unless($company->logo_path) hidden @endunless">
                    <span data-logo-empty class="text-xs text-slate-400 @if($company->logo_path) hidden @endif">{{ __('No logo') }}</span>
                </span>
                <div class="min-w-0 flex-1 text-sm">
                    <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" data-logo-input class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                    <span class="mt-1 block text-xs font-normal text-slate-500">{{ __('PNG, JPG or WebP, up to 2 MB. A square image looks best.') }}</span>
                    @error('logo')<span class="mt-1 block text-xs font-normal text-rose-600">{{ $message }}</span>@enderror
                    @if($company->logo_path)
                        <label class="mt-2 inline-flex items-center gap-2 text-xs font-normal text-slate-600"><input type="checkbox" name="remove_logo" value="1" class="rounded"> {{ __('Remove current logo') }}</label>
                    @endif
                </div>
            </div>
        </div>
        <label class="text-sm font-semibold md:col-span-2">{{ __('About the company') }}
            <textarea name="description" rows="4" maxlength="2000" class="mt-1 w-full rounded-lg border p-3 font-normal">{{ old('description', $company->description) }}</textarea>
        </label>
        <div class="md:col-span-2">
            <button data-submit-label class="rounded-xl bg-blue-700 px-6 py-3 font-bold text-white hover:bg-blue-800">{{ $company->exists ? __('Save changes') : ($isGovtForm ? __('Add government organization') : __('Create & verify phone')) }}</button>
        </div>
    </form>
</div>
<script>
(() => {
    const input = document.querySelector('[data-logo-input]');
    const img = document.querySelector('[data-logo-preview]');
    const empty = document.querySelector('[data-logo-empty]');
    input?.addEventListener('change', () => {
        const file = input.files[0];
        if (!file) return;
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        empty?.classList.add('hidden');
    });
})();
</script>
@if(auth()->user()->role === 'admin')
<script>
document.querySelectorAll('[data-org-type]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        var govt = document.querySelector('[data-org-type]:checked').value === 'government';
        var phone = document.querySelector('[data-phone-input]');
        phone.required = !govt;
        document.querySelector('[data-phone-label]').textContent = govt ? @json(__('Phone number (optional)')) : @json(__('Mobile number (for verification)').' *');
        document.querySelector('[data-govt-note]').classList.toggle('hidden', !govt);
        document.querySelector('[data-sms-note]').classList.toggle('hidden', govt);
        @unless($company->exists)
        document.querySelector('[data-submit-label]').textContent = govt ? @json(__('Add government organization')) : @json(__('Create & verify phone'));
        @endunless
    });
});
</script>
@endif
@endsection
