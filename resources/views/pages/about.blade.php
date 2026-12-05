@extends('layouts.app')
@section('title', __('About Us').' | Job Khobor')
@section('description', __('Learn about Job Khobor, a bilingual job listing portal for Bangladesh.'))
@section('content')
<section class="container mx-auto max-w-4xl px-4 py-16">
    <p class="font-bold uppercase tracking-wide text-blue-700">{{ __('Your Career, Your Future') }}</p>
    <h1 class="mt-2 text-4xl font-black">{{ __('About Job Khobor') }}</h1>
    <div class="mt-6 space-y-4 rounded-2xl border bg-white p-6 leading-7 text-slate-600">
        <p>{{ __('Job Khobor helps job seekers discover published opportunities and gives employers a place to share openings and review applications.') }}</p>
        <p>{{ __('Job listings are reviewed before publication. Applicants should verify an employer and never pay a recruiter to secure a job.') }}</p>
        <a href="{{ route('jobs.index') }}" class="inline-block font-semibold text-blue-700">{{ __('Browse current jobs →') }}</a>
    </div>
</section>
@endsection
