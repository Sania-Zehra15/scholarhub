@extends('layouts.admin')

@section('title', 'Edit Content — ScholarHub Admin')
@section('heading', 'Edit: '.$article->title)

@section('content')
    <div class="max-w-4xl rounded-xl bg-white border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.articles.update', $article) }}">
            @csrf
            @method('PUT')
            @include('admin.articles._form')
            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Update Content</button>
                <a href="{{ route('admin.articles.index') }}" class="text-sm text-slate-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
