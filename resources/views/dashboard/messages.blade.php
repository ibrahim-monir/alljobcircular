@extends('layouts.dashboard')
@section('title', __('Contact Messages').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex items-center justify-between">
        <div><p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Administration') }}</p><h1 class="mt-1 text-3xl font-black">{{ __('Contact Messages') }}</h1></div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Back to Dashboard') }}</a>
    </div>
    <div class="mt-6 space-y-4">
        @forelse($messages as $message)
            <article class="rounded-2xl border bg-white p-5 {{ $message->is_read ? '' : 'border-l-4 border-l-blue-600' }}">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2"><h2 class="font-bold">{{ $message->subject }}</h2><span class="rounded-full bg-slate-100 px-2 py-1 text-xs">{{ $message->is_read ? __('Read') : __('Unread') }}</span></div>
                        <p class="mt-1 text-sm text-slate-500">{{ $message->name }} · <a href="mailto:{{ $message->email }}" class="text-blue-700">{{ $message->email }}</a> · {{ $message->created_at->translatedFormat('d M Y H:i') }}</p>
                        <p class="mt-4 whitespace-pre-line">{{ $message->message }}</p>
                    </div>
                    @unless($message->is_read)
                        <form method="POST" action="{{ route('admin.messages.read', $message) }}">@csrf @method('PATCH')<button class="rounded-lg border px-3 py-2 text-sm">{{ __('Mark read') }}</button></form>
                    @endunless
                </div>
            </article>
        @empty
            <p class="rounded-xl border bg-white p-6 text-slate-500">{{ __('No contact messages yet.') }}</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $messages->links() }}</div>
</div>
@endsection