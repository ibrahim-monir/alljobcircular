@extends('layouts.app')
@section('title', $article->title.' | Job Khobor')
@section('description', $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 160))
@section('content')
<article class="container mx-auto max-w-4xl px-4 py-10">
    <a href="{{ route('articles.index') }}" class="font-semibold text-blue-700">← {{ __('All articles') }}</a>
    <header class="mt-5 border-b pb-6"><meta charset="utf-8">
        <p class="text-sm text-slate-500">{{ $article->published_at->translatedFormat('d M Y') }}</p>
        <h1 class="mt-2 text-3xl font-black md:text-4xl">{{ $article->title }}</h1>
        @if($article->excerpt)<p class="mt-4 text-lg text-slate-600">{{ $article->excerpt }}</p>@endif
    </header>
    <div class="mt-7 whitespace-pre-line leading-8 text-slate-700">{{ $article->body }}</div>
</article>
@endsection
