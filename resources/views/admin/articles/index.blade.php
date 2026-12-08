@extends('layouts.admin')

@section('title', 'Content Library — ScholarHub Admin')
@section('heading', 'Guides, Articles & Sample Letters')

@section('header_actions')
    <a href="{{ route('admin.articles.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
        + New Content
    </a>
@endsection

@section('content')
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.articles.index') }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ !$type ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">All</a>
        <a href="{{ route('admin.articles.index', ['type' => 'guide']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ $type === 'guide' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Guides</a>
        <a href="{{ route('admin.articles.index', ['type' => 'article']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ $type === 'article' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Articles</a>
        <a href="{{ route('admin.articles.index', ['type' => 'sample']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ $type === 'sample' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Sample Letters</a>
    </div>

    <div class="rounded-xl bg-white border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($articles as $article)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">
                            {{ $article->title }}
                            <div class="text-xs text-slate-400">/library/{{ $article->type }}/{{ $article->slug }}</div>
                        </td>
                        <td class="px-4 py-3 capitalize text-slate-600">{{ $article->type }}</td>
                        <td class="px-4 py-3">
                            @if ($article->published_at)
                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                    Published {{ $article->published_at->format('M d, Y') }}
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline" onsubmit="return confirm('Delete this content item?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">No content items yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $articles->links() }}</div>
@endsection
