@extends('layouts.app')

@section('title', $pageTitle)

@section('content')
    <section class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $heading }}</h1>
            <p class="mt-1 text-sm sm:text-base text-slate-600">{{ $subheading }}</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <aside class="lg:col-span-3">
                <button type="button" data-filter-toggle
                        class="lg:hidden mb-3 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 flex items-center justify-between">
                    <span>Filter &amp; Sort Scholarships</span>
                    <span class="text-xs text-indigo-600">Toggle</span>
                </button>

                <div data-filter-panel class="hidden lg:block">
                    @include('public.partials.scholarship-filters', [
                        'formAction' => $formAction,
                        'presetType' => $presetType,
                        'filters' => $filters,
                        'countries' => $countries,
                        'degreeLevels' => $degreeLevels,
                        'fieldsOfStudy' => $fieldsOfStudy,
                    ])
                </div>
            </aside>

            <div class="lg:col-span-9">
                <div class="mb-4 flex items-center justify-between text-sm text-slate-600">
                    <span>Showing <strong>{{ $scholarships->total() }}</strong> {{ Str::plural('scholarship', $scholarships->total()) }}</span>
                </div>

                @if ($scholarships->isEmpty())
                    <div class="rounded-2xl bg-white border border-dashed border-slate-300 p-10 text-center">
                        <p class="text-base font-semibold text-slate-800">No scholarships match your filters.</p>
                        <p class="mt-1 text-sm text-slate-500">Try clearing one or more filters or broadening your search keyword.</p>
                        <a href="{{ $formAction }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            Clear Filters
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach ($scholarships as $scholarship)
                            @include('public.partials.scholarship-card', ['scholarship' => $scholarship])
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $scholarships->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
