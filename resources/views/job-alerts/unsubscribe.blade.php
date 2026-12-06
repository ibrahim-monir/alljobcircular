@extends('layouts.app')
@section('title', __('Unsubscribe from Job Alerts').' | Job Khobor')
@section('content')
<section class="container mx-auto max-w-2xl px-4 py-12">
    <div class="rounded-2xl border bg-white p-7">
        <h1 class="text-2xl font-black">{{ __('Unsubscribe from this job alert?') }}</h1>
        <p class="mt-3 text-slate-600">{{ __('This stops future email notifications for this saved search. Other job alerts will remain active.') }}</p>
        <form method="POST" action="{{ route('job-alerts.unsubscribe', array_merge(['jobAlert' => $jobAlert->id], request()->query())) }}" class="mt-5">
            @csrf
            <button class="rounded-lg bg-red-700 px-5 py-3 font-bold text-white">{{ __('Confirm unsubscribe') }}</button>
        </form>
    </div>
</section>
@endsection
