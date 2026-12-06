@extends('layouts.dashboard')
@section('title', __('Job Reports').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Jobs') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ __('Reported Jobs') }}</h1>
        </div>
        <a href="{{ route('admin.jobs.index') }}" class="rounded-lg border bg-white px-4 py-2 font-semibold">{{ __('Manage Job Circulars') }}</a>
    </div>

    <form method="GET" class="mt-6 grid gap-3 rounded-xl border bg-white p-4 sm:grid-cols-[1fr_220px_auto]">
        <input name="q" value="{{ request('q') }}" placeholder="{{ __('Search job or reporter') }}" class="rounded-lg border-slate-300">
        <select name="status" class="rounded-lg border-slate-300">
            <option value="">{{ __('All report statuses') }}</option>
            @foreach(['pending', 'reviewed', 'dismissed'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ __(ucfirst($status)) }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-blue-700 px-5 py-2 font-bold text-white">{{ __('Filter') }}</button>
    </form>

    <div class="mt-5 space-y-4">
        @forelse($reports as $report)
            <article class="rounded-xl border bg-white p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <a href="{{ route('jobs.show', $report->job) }}" class="font-bold text-blue-700 hover:underline">{{ $report->job?->title ?? __('Job no longer available') }}</a>
                        <p class="mt-1 text-sm text-slate-600">{{ $report->job?->company_name }}</p>
                        <p class="mt-2 text-sm"><span class="font-semibold">{{ __('Reported by') }}:</span> {{ $report->reporter?->name }} ({{ $report->reporter?->email }})</p>
                        @php $reasonLabels = ['fake' => 'Fake job', 'scam' => 'Scam or payment request', 'misleading' => 'Misleading information', 'incorrect' => 'Incorrect details', 'other' => 'Other concern']; @endphp
                        <p class="mt-1 text-sm"><span class="font-semibold">{{ __('Reason') }}:</span> {{ __($reasonLabels[$report->reason] ?? 'Other concern') }}</p>
                        @if($report->details)<p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $report->details }}</p>@endif
                        <p class="mt-2 text-xs text-slate-400">{{ $report->created_at->translatedFormat('d M Y, h:i A') }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $report->status === 'pending' ? 'bg-amber-100 text-amber-800' : ($report->status === 'reviewed' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700') }}">{{ __(ucfirst($report->status)) }}</span>
                </div>
                @if($report->status === 'pending')
                    <div class="mt-4 flex flex-wrap gap-2 border-t pt-4">
                        @foreach(['reviewed', 'dismissed'] as $status)
                            <form method="POST" action="{{ route('admin.job-reports.update', $report) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $status }}">
                                <button class="rounded-lg border px-3 py-2 text-sm font-semibold {{ $status === 'reviewed' ? 'border-emerald-200 text-emerald-800 hover:bg-emerald-50' : 'border-slate-200 text-slate-700 hover:bg-slate-50' }}">{{ $status === 'reviewed' ? __('Mark reviewed') : __('Dismiss report') }}</button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </article>
        @empty
            <p class="rounded-xl border border-dashed bg-white p-8 text-center text-slate-500">{{ __('No job reports match these filters.') }}</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $reports->links() }}</div>
</div>
@endsection
