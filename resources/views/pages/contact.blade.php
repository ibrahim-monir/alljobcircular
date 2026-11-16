@extends('layouts.app')
@section('title', __('Contact Us').' | All Job Circular')
@section('description', __('Contact the All Job Circular team.'))
@section('content')
<section class="container mx-auto max-w-2xl px-4 py-12">
    <h1 class="text-3xl font-black">{{ __('Contact Us') }}</h1>
    <p class="mt-2 text-slate-600">{{ __('Send a question or report a problem with a job listing.') }}</p>
    @if($errors->any())
        <div class="mt-5 rounded-lg bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ route('contact.submit') }}" class="mt-6 space-y-4 rounded-2xl border bg-white p-6">
        @csrf
        <label class="block text-sm font-semibold">{{ __('Name') }}<input name="name" value="{{ old('name') }}" required maxlength="120" class="mt-1 w-full rounded-lg border p-3"></label>
        <label class="block text-sm font-semibold">{{ __('Email') }}<input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border p-3"></label>
        <label class="block text-sm font-semibold">{{ __('Subject') }}<input name="subject" value="{{ old('subject') }}" required maxlength="160" class="mt-1 w-full rounded-lg border p-3"></label>
        <label class="block text-sm font-semibold">{{ __('Message') }}<textarea name="message" rows="6" required minlength="10" maxlength="5000" class="mt-1 w-full rounded-lg border p-3">{{ old('message') }}</textarea></label>
        <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Send Message') }}</button>
    </form>
</section>
@endsection
