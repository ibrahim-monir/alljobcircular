@extends('layouts.app')
@section('title', __('Employer Directory').' | All Job Circular')
@section('content')
<div class="container mx-auto px-4 py-10">
    <h1 class="text-3xl font-black">{{ __('Employer Directory') }}</h1>
    <p class="mt-2 text-slate-500">{{ __('Explore employers with active job listings.') }}</p>
    <form class="mt-6 flex gap-2 rounded-2xl border bg-white p-3">
        <input name="q" value="{{ request('q') }}" placeholder="{{ __('Search companies') }}" class="min-w-0 flex-1 rounded-lg border p-3">
        <button class="rounded-lg bg-blue-700 px-5 font-bold text-white">{{ __('Search') }}</button>
    </form>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($companies as $company)
            <a href="{{ route('companies.show', $company) }}" class="rounded-2xl border bg-white p-5 hover:border-blue-400">
                @if($company->company_logo_path)<img src="{{ route('companies.logo', $company) }}" alt="" class="mb-4 h-14 w-14 rounded-lg border object-contain p-1">@endif
                <h2 class="text-lg font-bold">{{ $company->company_name ?: $company->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $company->published_jobs_count }} {{ __('active job(s)') }}</p>
            </a>
        @empty
            <p class="rounded-xl border bg-white p-6 text-slate-500">{{ __('No companies with active job listings found.') }}</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $companies->links() }}</div>
</div>
@endsection
