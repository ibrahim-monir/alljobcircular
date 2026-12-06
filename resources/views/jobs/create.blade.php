@extends('layouts.dashboard')
@section('title', __('Post a Job').' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-7xl px-4 py-10">
    <h1 class="text-3xl font-black">{{ __('Post a new job') }}</h1>
    <p class="mt-2 text-slate-500">{{ __('Submit your job for review before it is published.') }}</p>
    @include('jobs._form')
</div>
@endsection