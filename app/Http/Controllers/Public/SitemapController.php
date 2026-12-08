<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Country;
use App\Models\DegreeLevel;
use App\Models\Scholarship;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $staticUrls = [
            ['loc' => route('home'), 'lastmod' => null],
            ['loc' => route('scholarships.index'), 'lastmod' => null],
            ['loc' => route('scholarships.national'), 'lastmod' => null],
            ['loc' => route('scholarships.international'), 'lastmod' => null],
            ['loc' => route('deadlines.index'), 'lastmod' => null],
            ['loc' => route('countries.index'), 'lastmod' => null],
            ['loc' => route('guidance.how-to-apply'), 'lastmod' => null],
            ['loc' => route('library.index', ['type' => Article::TYPE_GUIDE]), 'lastmod' => null],
            ['loc' => route('library.index', ['type' => Article::TYPE_ARTICLE]), 'lastmod' => null],
            ['loc' => route('library.index', ['type' => Article::TYPE_SAMPLE]), 'lastmod' => null],
            ['loc' => route('submissions.create'), 'lastmod' => null],
            ['loc' => route('pages.about'), 'lastmod' => null],
            ['loc' => route('pages.contact'), 'lastmod' => null],
            ['loc' => route('pages.privacy'), 'lastmod' => null],
            ['loc' => route('pages.terms'), 'lastmod' => null],
        ];

        $scholarships = Scholarship::query()
            ->published()
            ->latest('updated_at')
            ->get(['slug', 'updated_at']);

        $countries = Country::query()
            ->active()
            ->orderBy('name')
            ->get(['slug', 'updated_at']);

        $levels = DegreeLevel::query()
            ->ordered()
            ->get(['slug', 'updated_at']);

        $articles = Article::query()
            ->published()
            ->latest('published_at')
            ->get(['type', 'slug', 'updated_at']);

        $xml = view('public.sitemap', compact(
            'staticUrls',
            'scholarships',
            'countries',
            'levels',
            'articles'
        ))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
