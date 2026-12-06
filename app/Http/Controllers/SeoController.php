<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Article;
use App\Models\User;

class SeoController extends Controller
{
    public function sitemap()
    {
        $jobs = Job::query()
            ->whereIn('status', ['published', 'expired'])
            ->where(fn ($query) => $query->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now()))
            ->select(['slug', 'updated_at'])
            ->latest()
            ->get();
        $articles = Article::published()->select(['slug', 'updated_at'])->latest('published_at')->get();
        $companies = User::where('role', 'employer')
            ->where('is_active', true)
            ->whereHas('jobs', fn ($query) => $query->published())
            ->select(['id', 'updated_at'])
            ->get();

        return response()
            ->view('seo.sitemap', compact('jobs', 'companies', 'articles'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nSitemap: ".route('sitemap')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
