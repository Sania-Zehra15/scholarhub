@extends('layouts.app')

@section('title', $meta['title'].' — ScholarHub')
@section('meta_description', $meta['subtitle'])

@section('content')
    <section class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach ($types as $key => $info)
                    <a href="{{ route('library.index', ['type' => $key]) }}"
                       class="rounded-full px-3.5 py-1 text-xs font-semibold border transition
                       {{ $type === $key ? 'bg-indigo-600 border-indigo-600 text-white' : 'bg-white border-slate-300 text-slate-700 hover:border-indigo-400' }}">
                        {{ $info['title'] }}
                    </a>
                @endforeach
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $meta['title'] }}</h1>
            <p class="mt-1 max-w-3xl text-sm sm:text-base text-slate-600">{{ $meta['subtitle'] }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        @if ($articles->isEmpty())
            <div class="rounded-2xl bg-white border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">
                No published entries in this section yet.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($articles as $article)
                    <article class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm hover:border-indigo-300 transition flex flex-col justify-between">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
                                {{ ucfirst($article->type) }}
                            </div>
                            <h2 class="mt-2 text-lg font-bold text-slate-900">
                                <a href="{{ route('library.show', ['type' => $article->type, 'article' => $article]) }}" class="hover:text-indigo-600">
                                    {{ $article->title }}
                                </a>
                            </h2>
                            @if ($article->excerpt)
                                <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $article->excerpt }}</p>
                            @endif
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $article->published_at?->format('M d, Y') }}</span>
                            <a href="{{ route('library.show', ['type' => $article->type, 'article' => $article]) }}" class="font-semibold text-indigo-600 hover:underline">
                                Read &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">{{ $articles->links() }}</div>
        @endif
    </section>
@endsection
