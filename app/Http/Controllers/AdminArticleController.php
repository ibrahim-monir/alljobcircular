<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('author')->latest()->paginate(20);

        return view('dashboard.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('dashboard.articles.form', ['article' => new Article()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title']);
        $data['author_id'] = $request->user()->id;
        $data['published_at'] = $data['status'] === 'published'
            ? ($data['published_at'] ?? now())
            : null;

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', __('Article created.'));
    }

    public function edit(Article $article)
    {
        return view('dashboard.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $this->validatedData($request, $article);
        $data['slug'] = ($data['slug'] ?? null)
            ? $this->uniqueSlug($data['slug'], $article)
            : $article->slug;
        $data['published_at'] = $data['status'] === 'published'
            ? ($data['published_at'] ?? $article->published_at ?? now())
            : null;

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', __('Article updated.'));
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return back()->with('success', __('Article deleted.'));
    }

    private function validatedData(Request $request, ?Article $article = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:180',
            'slug' => [
                'nullable',
                'string',
                'max:200',
                'alpha_dash',
                Rule::unique('articles', 'slug')->ignore($article?->id),
            ],
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string|min:20|max:100000',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
        ]);
    }

    private function uniqueSlug(string $value, ?Article $article = null): string
    {
        $base = Str::slug($value) ?: Str::random(8);
        $slug = $base;
        $suffix = 2;

        while (Article::where('slug', $slug)
            ->when($article, fn ($query) => $query->whereKeyNot($article->id))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
