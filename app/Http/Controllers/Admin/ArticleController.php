<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type');

        $articles = Article::query()
            ->when($type, fn ($q) => $q->where('type', $type))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'type'));
    }

    public function create(): View
    {
        $article = new Article([
            'type' => Article::TYPE_GUIDE,
        ]);

        return view('admin.articles.create', compact('article'));
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $attributes = Arr::except($data, ['publish_now']);

        if (! empty($data['publish_now']) && empty($attributes['published_at'])) {
            $attributes['published_at'] = now();
        }

        $article = Article::query()->create($attributes);

        return redirect()
            ->route('admin.articles.edit', $article)
            ->with('status', 'Content item created.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();
        $attributes = Arr::except($data, ['publish_now']);

        if (! empty($data['publish_now']) && empty($attributes['published_at'])) {
            $attributes['published_at'] = now();
        }

        $article->update($attributes);

        return redirect()
            ->route('admin.articles.edit', $article)
            ->with('status', 'Content item updated.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Content item deleted.');
    }
}
