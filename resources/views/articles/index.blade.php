@extends('layouts.app')
@section('title', __('Career Articles').' | All Job Circular')
@section('content')
<div class="container mx-auto px-4 py-10">
    <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ __('Career Resources') }}</p>
    <h1 class="mt-1 text-3xl font-black">{{ __('Articles') }}</h1>
    <div class="mt-7 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse($articles as $article)
            <article class="rounded-2xl border bg-white p-5">
                <p class="text-sm text-slate-500">{{ $article->published_at->translatedFormat('d M Y') }}</p>
                <h2 class="mt-2 text-xl font-bold"><a class="hover:text-blue-700" href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
                <p class="mt-3 text-slate-600">{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 180) }}</p>
                <a class="mt-4 inline-block font-semibold text-blue-700" href="{{ route('articles.show', $article) }}">{{ __('Read article') }} →</a>
            </article>
        @empty
            <p class="text-slate-500">{{ __('No articles have been published yet.') }}</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $articles->links() }}</div>
</div>
@endsection
