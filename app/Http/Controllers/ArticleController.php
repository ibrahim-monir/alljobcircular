<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::published()->latest('published_at')->paginate(12);

        return view('articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        abort_unless(
            $article->status === 'published'
                && $article->published_at !== null
                && $article->published_at->isPast(),
            404
        );

        return view('articles.show', compact('article'));
    }
}
