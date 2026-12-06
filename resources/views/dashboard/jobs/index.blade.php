@extends('layouts.dashboard')
@section('title', __('Manage Job Circulars').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-indigo-700">{{ __('Jobs') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ __('Manage Job Circulars') }}</h1>
        </div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Back to Dashboard') }}</a>
    </div>
    @include('dashboard.partials.jobs-list')
</div>
@endsection
