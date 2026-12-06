@extends('layouts.app')
@section('title', __('Expired Jobs Archive').' | Job Khobor')
@section('description', __('Browse expired job listings. Job details remain available for reference.'))
@section('content')
<section class="bg-slate-50">
    <div class="container mx-auto px-4 py-10">
        <nav aria-label="{{ __('Breadcrumb') }}" class="text-sm text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-blue-700">{{ __('Home') }}</a>
            <span aria-hidden="true"> / </span>
            <a href="{{ route('jobs.index') }}" class="hover:text-blue-700">{{ __('Jobs') }}</a>
            <span aria-hidden="true"> / </span>
            <span>{{ __('Expired archive') }}</span>
        </nav>
        <div class="mt-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-3xl font-black text-slate-900">{{ __('Expired Jobs Archive') }}</h1>
                <p class="mt-2 text-slate-600">{{ __('Expired listings remain available for reference; applications are closed.') }}</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 font-semibold text-slate-700">{{ __('Browse active jobs') }}</a>
        </div>
        <div class="mt-6">
            @include('jobs._search-filters', ['searchAction' => route('jobs.archive'), 'archiveSearch' => true, 'suggestionListId' => 'archive-job-filter-suggestions'])
            @include('jobs._search-history', ['archiveSearch' => true])
        </div>
        <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($jobs as $job)
                @include('jobs._archive-card', ['job' => $job, 'savedJobIds' => []])
            @empty
                <p class="rounded-xl border bg-white p-6 text-slate-600 sm:col-span-2 lg:col-span-4">{{ __('There are no expired jobs in the archive yet.') }}</p>
            @endforelse
        </div>
        <div class="mt-7">{{ $jobs->links() }}</div>
    </div>
</section>
@include('jobs._search-suggestions-script')
@endsection
