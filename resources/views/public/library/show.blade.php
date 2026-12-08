@extends('layouts.app')

@section('title', $article->title.' — ScholarHub')
@section('meta_description', $article->excerpt ?: Str::limit(strip_tags($article->body), 155))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <article class="lg:col-span-8 rounded-2xl bg-white border border-slate-200 p-6 sm:p-10 shadow-sm">
            <nav class="text-xs text-slate-500 mb-4 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <span>/</span>
                <a href="{{ route('library.index', ['type' => $type]) }}" class="hover:text-indigo-600">{{ $meta['title'] }}</a>
                <span>/</span>
                <span class="text-slate-700 font-medium truncate">{{ $article->title }}</span>
            </nav>

            <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-700">
                {{ $article->type }}
            </span>

            <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
                {{ $article->title }}
            </h1>

            <p class="mt-2 text-xs text-slate-500">
                Published {{ $article->published_at?->format('M d, Y') }}
            </p>

            @if ($article->excerpt)
                <p class="mt-4 text-base text-slate-600 font-medium leading-relaxed border-l-4 border-indigo-200 pl-4">
                    {{ $article->excerpt }}
                </p>
            @endif

            <div class="mt-6 prose prose-slate max-w-none text-sm sm:text-base text-slate-800 leading-relaxed">
                {{ \App\Support\Markdown::toSafeHtml($article->body) }}
            </div>
        </article>

        <aside class="lg:col-span-4 space-y-5">
            <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900">More in {{ $meta['title'] }}</h2>
                @if ($related->isEmpty())
                    <p class="mt-3 text-sm text-slate-500">No additional entries yet.</p>
                @else
                    <ul class="mt-3 divide-y divide-slate-100 text-sm">
                        @foreach ($related as $item)
                            <li class="py-2.5">
                                <a href="{{ route('library.show', ['type' => $item->type, 'article' => $item]) }}" class="font-medium text-indigo-600 hover:underline">
                                    {{ $item->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </aside>
    </div>
@endsection
