{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach([route('home'), route('jobs.index'), route('jobs.archive'), route('updates.index'), route('companies.index'), route('articles.index'), route('about'), route('contact'), route('privacy'), route('terms')] as $url)
        <url><loc>{{ $url }}</loc></url>
    @endforeach
    @foreach($companies as $company)
        <url><loc>{{ route('companies.show', $company) }}</loc><lastmod>{{ $company->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach($jobs as $job)
        <url><loc>{{ route('jobs.show', $job->slug) }}</loc><lastmod>{{ $job->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach($articles as $article)
        <url><loc>{{ route('articles.show', $article->slug) }}</loc><lastmod>{{ $article->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>
