@extends('layouts.app')

@section('title', 'Study in '.$country->name.' — Country Guide & Scholarships | ScholarHub')
@section('meta_description', 'Study system, cost of living, language info, visa steps, and scholarships in '.$country->name.'.')

@section('content')
    <section class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
            <nav class="text-xs text-slate-500 mb-3 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <span>/</span>
                <a href="{{ route('countries.index') }}" class="hover:text-indigo-600">Countries</a>
                <span>/</span>
                <span class="text-slate-700 font-medium">{{ $country->name }}</span>
            </nav>

            <div class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900">
                    {{ $country->flag }} Study in {{ $country->name }}
                </h1>
                <a href="{{ route('scholarships.index', ['country' => $country->slug]) }}"
                   class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    Filter {{ $country->name }} Scholarships
                </a>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 space-y-6">
            @php
                $sections = [
                    'Overview' => $country->overview,
                    'Study System' => $country->study_system,
                    'Cost of Living' => $country->living_cost,
                    'Language Requirements' => $country->language_info,
                    'Visa Steps' => $country->visa_info,
                ];
                $hasGuideContent = collect($sections)->filter(fn ($v) => filled($v))->isNotEmpty();
            @endphp

            @if (! $hasGuideContent)
                <div class="rounded-2xl bg-white border border-dashed border-slate-300 p-8 text-sm text-slate-500">
                    Detailed study guide sections for {{ $country->name }} are being verified and added soon.
                </div>
            @endif

            @foreach ($sections as $label => $body)
                @if (filled($body))
                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <h2 class="text-xl font-bold text-slate-900">{{ $label }}</h2>
                        <div class="mt-3 prose prose-slate max-w-none text-sm sm:text-base text-slate-700 leading-relaxed">
                            {{ \App\Support\Markdown::toSafeHtml($body) }}
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <aside class="lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-900">Open Scholarships in {{ $country->name }}</h2>
                <span class="text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 px-2.5 py-1">
                    {{ $scholarships->count() }} open
                </span>
            </div>

            @if ($scholarships->isEmpty())
                <div class="rounded-2xl bg-white border border-dashed border-slate-300 p-6 text-sm text-slate-500">
                    No open scholarships listed for {{ $country->name }} right now.
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($scholarships as $scholarship)
                        @include('public.partials.scholarship-card', ['scholarship' => $scholarship])
                    @endforeach
                </div>
            @endif
        </aside>
    </section>
@endsection
