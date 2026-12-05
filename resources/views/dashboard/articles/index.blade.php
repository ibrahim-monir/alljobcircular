@extends('layouts.dashboard')
@section('title', __('Manage Articles').' | Job Khobor')
@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div><p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Administration') }}</p><h1 class="mt-1 text-3xl font-black">{{ __('Articles') }}</h1></div>
        <div class="flex gap-2"><a href="{{ route('dashboard') }}" class="rounded-lg border bg-white px-4 py-3 font-semibold">{{ __('Dashboard') }}</a><a href="{{ route('admin.articles.create') }}" class="rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white">{{ __('New Article') }}</a></div>
    </div>
    @if(session('success'))<p class="mt-5 rounded-lg bg-green-50 p-4 text-green-800">{{ session('success') }}</p>@endif
    <div class="mt-6 overflow-x-auto rounded-2xl border bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-slate-600"><tr><th class="p-3">{{ __('Title') }}</th><th class="p-3">{{ __('Author') }}</th><th class="p-3">{{ __('Status') }}</th><th class="p-3">{{ __('Published') }}</th><th class="p-3">{{ __('Actions') }}</th></tr></thead>
            <tbody>
                @forelse($articles as $article)
                    <tr class="border-t"><td class="p-3 font-semibold">{{ $article->title }}<div class="font-normal text-slate-500">/{{ $article->slug }}</div></td><td class="p-3">{{ $article->author?->name ?? __('Former user') }}</td><td class="p-3">{{ __(ucfirst($article->status)) }}</td><td class="p-3">{{ $article->published_at?->translatedFormat('d M Y H:i') ?? '—' }}</td><td class="p-3"><div class="flex gap-3"><a href="{{ route('admin.articles.edit', $article) }}" class="font-semibold text-blue-700">{{ __('Edit') }}</a>@if($article->status === 'published' && $article->published_at?->isPast())<a href="{{ route('articles.show', $article) }}" class="font-semibold text-blue-700">{{ __('View') }}</a>@endif<form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm(@js(__('Delete this article?')))">@csrf @method('DELETE')<button class="font-semibold text-red-700">{{ __('Delete') }}</button></form></div></td></tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-500">{{ __('No articles yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $articles->links() }}</div>
</div>
@endsection