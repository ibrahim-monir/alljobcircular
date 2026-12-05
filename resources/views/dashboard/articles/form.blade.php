@extends('layouts.dashboard')
@section('title', ($article->exists ? __('Edit') : __('Create')).' '.__('Article').' | Job Khobor')
@section('content')
<div class="container mx-auto max-w-3xl px-4 py-10">
    <a href="{{ route('admin.articles.index') }}" class="font-semibold text-blue-700">← {{ __('Manage articles') }}</a>
    <h1 class="mt-3 text-3xl font-black">{{ $article->exists ? __('Edit Article') : __('Create Article') }}</h1>
    <form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" class="mt-6 space-y-5 rounded-2xl border bg-white p-6">
        @csrf
        @if($article->exists) @method('PUT') @endif
        <label class="block text-sm font-semibold">{{ __('Title') }}<input name="title" value="{{ old('title', $article->title) }}" required maxlength="180" class="mt-1 w-full rounded-lg border p-3">@error('title')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block text-sm font-semibold">{{ __('URL slug (optional)') }}<input name="slug" value="{{ old('slug', $article->slug) }}" maxlength="200" class="mt-1 w-full rounded-lg border p-3">@error('slug')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block text-sm font-semibold">{{ __('Short summary') }}<textarea name="excerpt" maxlength="500" rows="2" class="mt-1 w-full rounded-lg border p-3">{{ old('excerpt', $article->excerpt) }}</textarea>@error('excerpt')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block text-sm font-semibold">{{ __('Article body') }}<textarea name="body" required minlength="20" maxlength="100000" rows="16" class="mt-1 w-full rounded-lg border p-3">{{ old('body', $article->body) }}</textarea>@error('body')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block text-sm font-semibold">{{ __('Status') }}<select name="status" required class="mt-1 w-full rounded-lg border p-3"><option value="draft" @selected(old('status', $article->status ?: 'draft') === 'draft')>{{ __('Draft') }}</option><option value="published" @selected(old('status', $article->status) === 'published')>{{ __('Published') }}</option></select>@error('status')<span class="text-red-600">{{ $message }}</span>@enderror</label>
            <label class="block text-sm font-semibold">{{ __('Publish date/time (optional)') }}<input type="datetime-local" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border p-3">@error('published_at')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        </div>
        <p class="text-sm text-slate-500">{{ __('Content is displayed as plain text; HTML is escaped for visitor safety. A published article without a date goes live immediately.') }}</p>
        <button class="rounded-lg bg-blue-700 px-5 py-3 font-bold text-white">{{ __('Save Article') }}</button>
    </form>
</div>
@endsection