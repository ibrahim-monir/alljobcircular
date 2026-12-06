@extends('layouts.dashboard')
@section('title', __('Backup & Restore').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-indigo-700">{{ __('System') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ __('Backup & Restore') }}</h1>
        </div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Back to Dashboard') }}</a>
    </div>

    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
        {{ __('Backups contain the database and uploaded files. They are stored privately and can include sensitive account data.') }}
    </div>

    <form method="POST" action="{{ route('admin.backups.store') }}" class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        <div>
            <h2 class="font-bold text-slate-900">{{ __('Create a full backup') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Include the current database and uploaded files.') }}</p>
        </div>
        <button class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">{{ __('Create Backup') }}</button>
    </form>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-bold text-slate-900">{{ __('Available backups') }}</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($backups as $backup)
                <article class="flex flex-col gap-4 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="min-w-0">
                        <p class="break-all font-semibold text-slate-900">{{ $backup['filename'] }}</p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ \Illuminate\Support\Carbon::createFromTimestamp($backup['modified_at'])->translatedFormat('d M Y H:i') }}
                            · {{ number_format($backup['size'] / 1048576, 2) }} MB
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.backups.download', $backup['filename']) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Download') }}</a>
                        <details class="rounded-lg border border-rose-200 px-3 py-2 text-sm">
                            <summary class="cursor-pointer font-semibold text-rose-700">{{ __('Restore') }}</summary>
                            <form method="POST" action="{{ route('admin.backups.restore', $backup['filename']) }}" class="mt-3 w-full min-w-64 space-y-2">
                                @csrf
                                <p class="text-xs leading-relaxed text-rose-800">{{ __('Restoring replaces the current database and uploaded files. A safety backup will be created first.') }}</p>
                                <label for="restore-confirmation-{{ $loop->index }}" class="block text-xs font-semibold text-slate-700">{{ __('Type RESTORE to continue') }}</label>
                                <input id="restore-confirmation-{{ $loop->index }}" name="confirmation" required pattern="RESTORE" autocomplete="off" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                @error('confirmation')<p class="text-xs font-semibold text-rose-700">{{ $message }}</p>@enderror
                                <button class="rounded-lg bg-rose-700 px-3 py-2 text-xs font-bold text-white hover:bg-rose-800">{{ __('Restore this backup') }}</button>
                            </form>
                        </details>
                    </div>
                </article>
            @empty
                <p class="px-5 py-10 text-center text-sm text-slate-500">{{ __('No backups have been created yet.') }}</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
