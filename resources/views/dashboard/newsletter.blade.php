@extends('layouts.dashboard')
@section('title', __('Newsletter Management').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div><p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Administration') }}</p><h1 class="mt-1 text-3xl font-black">{{ __('Newsletter') }}</h1></div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Back to Dashboard') }}</a>
    </div>
    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border bg-white p-5"><p class="text-sm text-slate-500">{{ __('Confirmed active subscribers') }}</p><p class="mt-1 text-3xl font-black">{{ $activeCount }}</p></div>
        <div class="rounded-xl border bg-white p-5"><p class="text-sm text-slate-500">{{ __('Awaiting email confirmation') }}</p><p class="mt-1 text-3xl font-black">{{ $pendingCount }}</p></div>
    </div>
    <section class="mt-7 rounded-2xl border bg-white p-6">
        <h2 class="text-xl font-bold">{{ __('Send newsletter') }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ __('Messages are sent separately to each confirmed active subscriber. Delivery requires working SMTP settings.') }}</p>
        <form method="POST" action="{{ route('admin.newsletter.send') }}" class="mt-4 space-y-4" onsubmit="return confirm('Send this newsletter to all {{ $activeCount }} confirmed active subscribers?')">
            @csrf
            <label class="block text-sm font-semibold">{{ __('Subject') }}<input name="subject" required maxlength="180" value="{{ old('subject') }}" class="mt-1 w-full rounded-lg border p-3"></label>
            <label class="block text-sm font-semibold">{{ __('Message') }}<textarea name="body" required minlength="10" maxlength="20000" rows="8" class="mt-1 w-full rounded-lg border p-3">{{ old('body') }}</textarea></label>
            <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Send Newsletter') }}</button>
        </form>
    </section>
    <section class="mt-7 overflow-x-auto rounded-2xl border bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-slate-600"><tr><th class="p-3">{{ __('Email') }}</th><th class="p-3">{{ __('Status') }}</th><th class="p-3">{{ __('Subscribed') }}</th><th class="p-3">{{ __('Confirmed') }}</th><th class="p-3">{{ __('Unsubscribed') }}</th></tr></thead>
            <tbody>
                @forelse($subscribers as $subscriber)
                    <tr class="border-t"><td class="p-3">{{ $subscriber->email }}</td><td class="p-3">{{ $subscriber->is_active ? __('Active') : ($subscriber->confirmed_at ? __('Unsubscribed') : __('Pending confirmation')) }}</td><td class="p-3">{{ $subscriber->subscribed_at->translatedFormat('d M Y') }}</td><td class="p-3">{{ $subscriber->confirmed_at?->translatedFormat('d M Y') ?? '—' }}</td><td class="p-3">{{ $subscriber->unsubscribed_at?->translatedFormat('d M Y') ?? '—' }}</td></tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-500">{{ __('No newsletter subscribers yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $subscribers->links() }}</div>
    </section>
</div>
@endsection