@extends('layouts.dashboard')
@section('title', __('Admin Audit Logs').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex items-center justify-between gap-4">
        <div><p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Administration') }}</p><h1 class="mt-1 text-3xl font-black">{{ __('Audit Logs') }}</h1></div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Dashboard') }}</a>
    </div>
    <p class="mt-3 text-sm text-slate-600">{{ __('Recent authenticated administrator changes. Request content and personal data are not stored here.') }}</p>
    <div class="mt-6 overflow-x-auto rounded-2xl border bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-slate-600"><tr><th class="p-3">{{ __('Time') }}</th><th class="p-3">{{ __('Administrator') }}</th><th class="p-3">{{ __('Action') }}</th><th class="p-3">{{ __('Method') }}</th><th class="p-3">{{ __('Response') }}</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                    <tr class="border-t"><td class="whitespace-nowrap p-3">{{ $log->created_at->translatedFormat('d M Y H:i:s') }}</td><td class="p-3">{{ $log->actor?->email ?? __('Deleted user') }}</td><td class="p-3 font-mono text-xs">{{ $log->action }}</td><td class="p-3">{{ $log->method }}</td><td class="p-3">{{ $log->status_code }}</td></tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-500">{{ __('No administrator changes recorded yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $logs->links() }}</div>
    </div>
</div>
@endsection