{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($staticUrls as $item)
    <url>
        <loc>{{ $item['loc'] }}</loc>
    </url>
@endforeach
@foreach ($scholarships as $scholarship)
    <url>
        <loc>{{ route('scholarships.show', $scholarship) }}</loc>
        <lastmod>{{ $scholarship->updated_at->toAtomString() }}</lastmod>
    </url>
@endforeach
@foreach ($countries as $country)
    <url>
        <loc>{{ route('countries.show', $country) }}</loc>
        <lastmod>{{ $country->updated_at->toAtomString() }}</lastmod>
    </url>
@endforeach
@foreach ($levels as $level)
    <url>
        <loc>{{ route('levels.show', $level) }}</loc>
        <lastmod>{{ $level->updated_at->toAtomString() }}</lastmod>
    </url>
@endforeach
@foreach ($articles as $article)
    <url>
        <loc>{{ route('library.show', ['type' => $article->type, 'article' => $article]) }}</loc>
        <lastmod>{{ $article->updated_at->toAtomString() }}</lastmod>
    </url>
@endforeach
</urlset>
