@extends('layouts.dashboard')
@section('title', __('Portal Analytics').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex items-center justify-between gap-4">
        <div><p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Administration') }}</p><h1 class="mt-1 text-3xl font-black">{{ __('Portal Analytics') }}</h1></div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Dashboard') }}</a>
    </div>
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        @foreach([['Users', $totals['users']], ['Jobs', $totals['jobs']], ['Applications', $totals['applications']]] as [$label, $value])
            <div class="rounded-xl border bg-white p-5"><p class="text-sm text-slate-500">{{ __('Total') }} {{ __($label) }}</p><p class="mt-1 text-3xl font-black">{{ $value }}</p></div>
        @endforeach
    </div>
    <section class="mt-7 rounded-2xl border bg-white p-5">
        <h2 class="text-xl font-bold">{{ __('Activity by day — last 14 days') }}</h2>
        <div class="mt-4 flex flex-wrap gap-4 text-sm"><span><i class="mr-1 inline-block h-3 w-3 rounded bg-blue-600"></i>{{ __('Users registered') }}</span><span><i class="mr-1 inline-block h-3 w-3 rounded bg-emerald-600"></i>{{ __('Jobs posted') }}</span><span><i class="mr-1 inline-block h-3 w-3 rounded bg-orange-500"></i>{{ __('Applications') }}</span></div>
        <div class="mt-5 space-y-3">
            @foreach($series as $day)
                <div class="grid grid-cols-[5rem_1fr_7rem] items-center gap-3 text-xs sm:grid-cols-[7rem_1fr_12rem]">
                    <span class="text-slate-600">{{ \Illuminate\Support\Carbon::parse($day['date'])->translatedFormat('d M') }}</span>
                    <div class="space-y-1">
                        @foreach([['users', 'bg-blue-600'], ['jobs', 'bg-emerald-600'], ['applications', 'bg-orange-500']] as [$metric, $color])
                            <div class="{{ $color }} h-2 rounded" style="width: {{ $day[$metric] ? max(1, round(($day[$metric] / $maxDaily) * 100)) : 0 }}%" title="{{ $day[$metric] }} {{ __(ucfirst($metric)) }}"></div>
                        @endforeach
                    </div>
                    <span class="text-right text-slate-500">{{ $day['users'] }} / {{ $day['jobs'] }} / {{ $day['applications'] }}</span>
                </div>
            @endforeach
        </div>
        <p class="mt-4 text-xs text-slate-500">{{ __('Daily values are shown in the order users / jobs / applications. No candidate personal data is included.') }}</p>
    </section>
</div>
@endsection