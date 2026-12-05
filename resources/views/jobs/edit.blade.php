@extends('layouts.dashboard')
@section('title', __('Edit Job').' '.$job->title.' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-3xl px-4 py-10">
    <h1 class="text-3xl font-black">{{ __('Edit Job') }}</h1>
    <p class="mt-2 text-slate-500">{{ $job->title }} · {{ __('Current status:') }} {{ __(ucfirst($job->status)) }}</p>
    @if(auth()->user()->role !== 'admin')
        <p class="mt-2 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">{{ __('Changes will be sent for admin approval before this job is published again.') }}</p>
    @endif
    @include('jobs._form')
</div>
@endsection