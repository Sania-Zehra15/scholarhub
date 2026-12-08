@extends('layouts.app')

@section('title', 'Page Not Found — ScholarHub')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-20 text-center">
        <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 text-2xl font-extrabold">
            404
        </div>
        <h1 class="mt-5 text-3xl font-extrabold text-slate-900">Page not found</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-600">
            The scholarship, guide, or page you requested could not be found or is no longer published.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                Back to Home
            </a>
            <a href="{{ route('scholarships.index') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Browse Scholarships
            </a>
            <a href="{{ route('deadlines.index') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                View Deadlines
            </a>
        </div>
    </div>
@endsection
