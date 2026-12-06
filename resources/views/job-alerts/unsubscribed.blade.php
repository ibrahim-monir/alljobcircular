@extends('layouts.app')
@section('title', __('Job Alert Unsubscribed').' | Job Khobor')
@section('content')
<section class="container mx-auto max-w-2xl px-4 py-12">
    <div class="rounded-2xl border bg-white p-7">
        <h1 class="text-2xl font-black">{{ __('Job alert unsubscribed') }}</h1>
        <p class="mt-3 text-slate-600">{{ __('You will no longer receive emails for this saved search.') }}</p>
        <a href="{{ route('jobs.index') }}" class="mt-5 inline-flex rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Browse jobs') }}</a>
    </div>
</section>
@endsection
