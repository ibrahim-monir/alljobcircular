@extends('layouts.dashboard')
@section('title', __('My CV').' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-4xl px-4 py-10">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Candidate CV') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ __('Preview My CV') }}</h1>
        </div>
        <a href="{{ route('cv.generated-download') }}" class="rounded-lg bg-slate-900 px-5 py-3 font-bold text-white">{{ __('Download CV as PDF') }}</a>
    </div>

    <article class="rounded-2xl border bg-white p-6 shadow-sm sm:p-10">
        @include('cv._document', ['candidate' => $candidate])
    </article>

    <div class="mt-5 text-right">
        <a href="{{ route('profile.edit') }}" class="rounded-lg border px-5 py-3 font-bold">{{ __('Edit Profile') }}</a>
    </div>
</div>
@endsection
