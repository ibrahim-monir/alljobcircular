@extends('layouts.app')
@section('title', __('Admin Dashboard').' | All Job Circular')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Control panel') }}</p>
            <h1 class="mt-1 text-3xl font-black">{{ __('Admin Dashboard') }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('profile.edit') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Account Settings') }}</a>
            <a href="{{ route('admin.users.index') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Manage Users') }}</a>
            <a href="{{ route('admin.catalog.index') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Categories & Locations') }}</a>
            <a href="{{ route('admin.articles.index') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Manage Articles') }}</a>
            <a href="{{ route('admin.newsletter.index') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Newsletter') }}</a>
            <a href="{{ route('admin.advertisements.index') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Advertisements') }}</a>
            <a href="{{ route('admin.site-settings.edit') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Homepage Settings') }}</a>
            <a href="{{ route('admin.analytics.index') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Analytics') }}</a>
            <a href="{{ route('admin.audit-logs.index') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Audit Logs') }}</a>
            <a href="{{ route('jobs.index') }}" class="rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white">{{ __('View Website') }} →</a>
        </div>
    </div>

    <div class="mt-7 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([['Total Users', $stats['users']], ['Employers', $stats['employers']], ['Job Seekers', $stats['job_seekers']], ['Total Jobs', $stats['jobs']], ['Pending Jobs', $stats['pending']], ['Published Jobs', $stats['published']], ['Expired Jobs', $stats['expired']], ['Applications', $stats['applications']], ['Unread Messages', $stats['unread_messages']]] as [$label, $value])
            <div class="rounded-xl border bg-white p-5">
                <p class="text-sm text-slate-500">{{ __($label) }}</p>
                <p class="mt-2 text-3xl font-black">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-8 overflow-hidden rounded-2xl border bg-white">
        <div class="flex items-center justify-between border-b p-5">
            <div><h2 class="text-xl font-bold">{{ __('Recent Registrations') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('Latest 8 accounts') }}</p></div>
            <a href="{{ route('admin.users.index') }}" class="font-semibold text-blue-700">{{ __('Manage all users') }} →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600"><tr><th class="p-3">{{ __('Name') }}</th><th class="p-3">{{ __('Role') }}</th><th class="p-3">{{ __('Joined') }}</th><th class="p-3">{{ __('Status') }}</th></tr></thead>
                <tbody>
                    @foreach($recentUsers as $registeredUser)
                        <tr class="border-t"><td class="p-3">{{ $registeredUser->name }}<div class="text-slate-500">{{ $registeredUser->email }}</div></td><td class="p-3">{{ __(ucfirst(str_replace('_', ' ', $registeredUser->role))) }}</td><td class="p-3">{{ $registeredUser->created_at->translatedFormat('d M Y') }}</td><td class="p-3">{{ $registeredUser->is_active ? __('Active') : __('Inactive') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-8 overflow-hidden rounded-2xl border bg-white">
        <div class="flex items-center justify-between border-b p-5">
            <div><h2 class="text-xl font-bold">{{ __('Recent Contact Messages') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('Latest 5 submissions') }}</p></div>
            <a href="{{ route('admin.messages.index') }}" class="font-semibold text-blue-700">{{ __('Manage messages') }} →</a>
        </div>
        <div class="divide-y">
            @forelse($recentMessages as $message)
                <div class="flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div><p class="font-semibold">{{ $message->subject }} @unless($message->is_read)<span class="ml-1 rounded-full bg-blue-100 px-2 py-1 text-xs text-blue-800">{{ __('New') }}</span>@endunless</p><p class="text-sm text-slate-500">{{ $message->name }} · {{ $message->email }} · {{ $message->created_at->translatedFormat('d M Y') }}</p></div>
                    <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-blue-700">{{ __('Open inbox') }}</a>
                </div>
            @empty
                <p class="p-5 text-sm text-slate-500">{{ __('No contact messages yet.') }}</p>
            @endforelse
        </div>
    </section>

    <section class="mt-8 overflow-hidden rounded-2xl border bg-white">
        <div class="flex items-center justify-between border-b p-5">
            <div>
                <h2 class="text-xl font-bold">{{ __('Manage Job Circulars') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Latest 30 job posts') }}</p>
            </div>
            <a href="{{ route('jobs.create') }}" class="rounded-lg bg-blue-700 px-4 py-2 font-semibold text-white">{{ __('Post a Job') }}</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr><th class="p-3">{{ __('Job') }}</th><th class="p-3">{{ __('Employer') }}</th><th class="p-3">{{ __('Status') }}</th><th class="p-3">{{ __('Actions') }}</th></tr>
                </thead>
                <tbody>
                    @forelse($jobs as $job)
                        <tr class="border-t">
                            <td class="p-3 font-semibold">{{ $job->title }}<div class="font-normal text-slate-500">{{ $job->company_name }}</div></td>
                            <td class="p-3">{{ $job->employer?->name ?? '—' }}</td>
                            <td class="p-3"><span class="rounded-full bg-slate-100 px-3 py-1">{{ __(ucfirst($job->status)) }}</span></td>
                            <td class="p-3">
                                <div class="flex flex-wrap gap-2">
                                    @if($job->status !== 'published')
                                        <form method="POST" action="{{ route('admin.jobs.approve', $job) }}">@csrf<button class="rounded bg-green-600 px-3 py-2 text-white">{{ __('Approve') }}</button></form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.jobs.reject', $job) }}">@csrf<button class="rounded bg-red-600 px-3 py-2 text-white">{{ __('Reject') }}</button></form>
                                    @if($job->status === 'published')
                                        <a href="{{ route('jobs.show', $job) }}" class="rounded border px-3 py-2 text-blue-700">{{ __('View') }}</a>
                                    @endif
                                    <a href="{{ route('jobs.edit', $job) }}" class="rounded border px-3 py-2">{{ __('Edit') }}</a>
                                    <form method="POST" action="{{ route('jobs.destroy', $job) }}" onsubmit="return confirm(@js(__('Delete this job and its applications?')))">
                                        @csrf @method('DELETE')
                                        <button class="rounded border border-red-300 px-3 py-2 text-red-700">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6 text-center text-slate-500">{{ __('No job posts yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-8 overflow-hidden rounded-2xl border bg-white">
        <div class="border-b p-5">
            <h2 class="text-xl font-bold">{{ __('Recent Applications') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Latest 10 applications across the portal') }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr><th class="p-3">{{ __('Candidate') }}</th><th class="p-3">{{ __('Job') }}</th><th class="p-3">{{ __('Employer') }}</th><th class="p-3">{{ __('Status') }}</th><th class="p-3">{{ __('Update') }}</th></tr>
                </thead>
                <tbody>
                    @forelse($applications as $application)
                        <tr class="border-t align-top">
                            <td class="p-3">{{ $application->candidate?->name ?? __('Candidate') }}<div class="text-slate-500">{{ $application->candidate?->email }}</div></td>
                            <td class="p-3">{{ $application->job?->title ?? __('Job removed') }}</td>
                            <td class="p-3">{{ $application->job?->employer?->name ?? '—' }}</td>
                            <td class="p-3">{{ __(ucfirst($application->status)) }}</td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('applications.status', $application) }}" class="flex min-w-52 gap-2">
                                    @csrf @method('PATCH')
                                    <select name="status" class="min-w-0 flex-1 rounded border p-2">
                                        @foreach(['submitted', 'reviewing', 'shortlisted', 'rejected', 'selected'] as $status)
                                            <option value="{{ $status }}" @selected($application->status === $status)>{{ __(ucfirst($status)) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="rounded bg-blue-700 px-3 py-2 text-white">{{ __('Save') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-slate-500">{{ __('No applications received yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
