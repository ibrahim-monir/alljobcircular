<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Article;
use App\Models\User;

class SeoController extends Controller
{
    public function sitemap()
    {
        // Expired jobs stay in the sitemap: their pages remain live and indexable.
        $jobs = Job::where('status', 'published')->select(['slug', 'updated_at'])->latest()->get();
        $articles = Article::published()->select(['slug', 'updated_at'])->latest('published_at')->get();
        $companies = User::where('role', 'employer')
            ->where('is_active', true)
            ->whereHas('jobs', fn ($query) => $query->published())
            ->select(['id', 'updated_at'])
            ->get();

        // The XML declaration is added here: inside Blade, "<?xml" breaks on servers with short_open_tag on.
        $xml = '<'.'?xml version="1.0" encoding="UTF-8"?'.'>'."\n".view('seo.sitemap', compact('jobs', 'companies', 'articles'))->render();

        return response($xml)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nSitemap: ".route('sitemap')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
