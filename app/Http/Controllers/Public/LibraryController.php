<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\View\View;

class LibraryController extends Controller
{
    /**
     * @var array<string, array{title: string, subtitle: string}>
     */
    private const TYPE_META = [
        Article::TYPE_GUIDE => [
            'title' => 'Application Guides',
            'subtitle' => 'Practical checklists and step-by-step guides on attestation, IELTS/EPC, emailing professors, interviews, visas, and scam awareness.',
        ],
        Article::TYPE_ARTICLE => [
            'title' => 'Articles & Tips',
            'subtitle' => 'Insights and preparation advice for Pakistani students applying locally and abroad.',
        ],
        Article::TYPE_SAMPLE => [
            'title' => 'Sample Letters & Templates',
            'subtitle' => 'Reference templates for motivation letters, statements of purpose, academic CVs, recommendation letters, and research proposals.',
        ],
    ];

    public function index(string $type): View
    {
        abort_unless(array_key_exists($type, self::TYPE_META), 404);

        $articles = Article::query()
            ->published()
            ->ofType($type)
            ->latest('published_at')
            ->paginate(12);

        return view('public.library.index', [
            'type' => $type,
            'meta' => self::TYPE_META[$type],
            'types' => self::TYPE_META,
            'articles' => $articles,
        ]);
    }

    public function show(string $type, Article $article): View
    {
        abort_unless(array_key_exists($type, self::TYPE_META), 404);
        abort_if(
            $article->type !== $type || $article->published_at === null || $article->published_at->isFuture(),
            404
        );

        $related = Article::query()
            ->published()
            ->ofType($type)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('public.library.show', [
            'type' => $type,
            'meta' => self::TYPE_META[$type],
            'article' => $article,
            'related' => $related,
        ]);
    }
}
