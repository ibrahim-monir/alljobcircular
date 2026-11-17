@extends('layouts.app')
@section('title', ($user->company_name ?: $user->name).' | All Job Circular')
@section('content')
<div class="container mx-auto px-4 py-10">
    <section class="flex flex-col gap-5 rounded-2xl border bg-white p-6 sm:flex-row sm:items-center">
        @if($user->company_logo_path)<img src="{{ route('companies.logo', $user) }}" alt="" class="h-20 w-20 rounded-xl border object-contain p-2">@endif
        <div class="min-w-0 flex-1">
            <h1 class="text-3xl font-black">{{ $user->company_name ?: $user->name }}</h1>
            @if($user->company_website)<a href="{{ $user->company_website }}" rel="nofollow noopener" target="_blank" class="mt-1 inline-block break-all text-blue-700">{{ $user->company_website }}</a>@endif
            @if($user->company_description)<p class="mt-3 whitespace-pre-line text-slate-600">{{ $user->company_description }}</p>@endif
        </div>
        <p class="text-sm text-slate-500">{{ $jobs->total() }} {{ __('active job(s)') }}</p>
    </section>
    <h2 class="mt-8 text-2xl font-bold">{{ __('Open Positions') }}</h2>
    <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($jobs as $job)
            @include('jobs.card', ['job' => $job, 'savedJobIds' => $savedJobIds])
        @empty
            <p class="rounded-xl border bg-white p-6 text-slate-500 sm:col-span-2 lg:col-span-3">{{ __('No active openings right now.') }}</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $jobs->links() }}</div>
</div>
@endsection
