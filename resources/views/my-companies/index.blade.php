@extends('layouts.app')
@section('title', __('My Companies').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Companies') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ auth()->user()->role === 'admin' ? __('All Companies') : __('My Companies') }}</h1>
            <p class="mt-2 text-slate-600">{{ __('A company must have a verified phone number before a job can be posted under it.') }}</p>
        </div>
        <a href="{{ route('my-companies.create') }}" class="rounded-xl bg-blue-700 px-5 py-3 font-bold text-white shadow-sm hover:bg-blue-800">+ {{ __('Create company') }}</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border bg-white">
        @forelse($companies as $company)
            <div class="flex flex-wrap items-center gap-4 border-b p-4 last:border-b-0">
                @if($company->logo_path)
                <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white ring-1 ring-slate-200"><img src="{{ $company->logoUrl() }}" alt="" class="h-full w-full object-contain p-1"></div>
                @else
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-700 to-indigo-600 text-lg font-black text-white">{{ mb_strtoupper(mb_substr($company->name, 0, 1)) }}</div>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="font-bold text-slate-900">{{ $company->name }}
                        @if($company->isGovernment())<span class="ml-1 rounded-full bg-green-100 px-2 py-0.5 text-xs font-bold text-green-800">{{ __('Government') }}</span>@endif
                    </p>
                    <p class="text-sm text-slate-500">
                        {{ $company->phone ?: __('No phone') }} · {{ trans_choice(':count job|:count jobs', $company->jobs_count) }}
                        @if(auth()->user()->role === 'admin' && $company->owner) · {{ __('Owner') }}: {{ $company->owner->name }} @endif
                    </p>
                </div>
                @if($company->isVerified())
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">✓ {{ $company->isGovernment() ? __('Verified by admin') : __('Phone verified') }}</span>
                @else
                    <a href="{{ route('my-companies.verify', $company) }}" class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800 hover:bg-amber-200">{{ __('Not verified — verify now') }}</a>
                @endif
                <a href="{{ route('my-companies.edit', $company) }}" class="rounded-lg border px-4 py-2 text-sm font-semibold hover:bg-slate-50">{{ __('Edit') }}</a>
            </div>
        @empty
            <div class="p-10 text-center">
                <h2 class="text-xl font-bold">{{ __('No companies yet') }}</h2>
                <p class="mt-2 text-slate-600">{{ __('Create a company and verify its phone number to start posting jobs.') }}</p>
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $companies->links() }}</div>
</div>
@endsection
