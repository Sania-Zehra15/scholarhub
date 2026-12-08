@extends('layouts.app')

@section('title', $degreeLevel->name.' Scholarships & Guidance — ScholarHub')
@section('meta_description', 'Application advice and open scholarships for '.$degreeLevel->name.' applicants.')

@section('content')
    <section class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach ($levels as $item)
                    <a href="{{ route('levels.show', $item) }}"
                       class="rounded-full px-3 py-1 text-xs font-semibold border transition
                       {{ $item->id === $degreeLevel->id ? 'bg-indigo-600 border-indigo-600 text-white' : 'bg-white border-slate-300 text-slate-700 hover:border-indigo-400' }}">
                        {{ $item->name }}
                    </a>
                @endforeach
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900">{{ $degreeLevel->name }} Scholarships &amp; Guidance</h1>
            @if ($degreeLevel->guidance)
                <div class="mt-3 max-w-3xl prose prose-slate text-sm sm:text-base text-slate-700 leading-relaxed">
                    {{ \App\Support\Markdown::toSafeHtml($degreeLevel->guidance) }}
                </div>
            @endif
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-xl font-bold text-slate-900">Open {{ $degreeLevel->name }} Scholarships</h2>
            <a href="{{ route('scholarships.index', ['level' => $degreeLevel->slug]) }}" class="text-sm font-semibold text-indigo-600 hover:underline">
                View all {{ $degreeLevel->name }} scholarships &rarr;
            </a>
        </div>

        @if ($scholarships->isEmpty())
            <div class="rounded-2xl bg-white border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                No open {{ $degreeLevel->name }} scholarships posted yet.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($scholarships as $scholarship)
                    @include('public.partials.scholarship-card', ['scholarship' => $scholarship])
                @endforeach
            </div>
        @endif
    </section>
@endsection
