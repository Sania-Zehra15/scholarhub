@extends('layouts.app')

@section('title', 'Scholarship Deadlines — ScholarHub')
@section('meta_description', 'Open national and international scholarship deadlines grouped by month, nearest first.')

@section('content')
    <section class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Scholarship Deadlines</h1>
            <p class="mt-1 text-sm sm:text-base text-slate-600">Open scholarships grouped by closing month, nearest deadlines first.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-12">
        @if ($fixedGrouped->isEmpty() && $rollingScholarships->isEmpty())
            <div class="rounded-2xl bg-white border border-dashed border-slate-300 p-10 text-center">
                <p class="text-base font-semibold text-slate-800">No open deadlines posted yet.</p>
                <a href="{{ route('scholarships.index') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Browse All Scholarships
                </a>
            </div>
        @endif

        @foreach ($fixedGrouped as $month => $items)
            <div>
                <div class="flex items-center justify-between mb-4 border-b border-slate-200 pb-2">
                    <h2 class="text-xl font-bold text-slate-900">{{ $month }}</h2>
                    <span class="text-xs font-semibold rounded-full bg-amber-50 text-amber-800 px-3 py-1">
                        {{ $items->count() }} {{ Str::plural('deadline', $items->count()) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($items as $scholarship)
                        @include('public.partials.scholarship-card', ['scholarship' => $scholarship])
                    @endforeach
                </div>
            </div>
        @endforeach

        @if ($rollingScholarships->isNotEmpty())
            <div>
                <div class="flex items-center justify-between mb-4 border-b border-slate-200 pb-2">
                    <h2 class="text-xl font-bold text-slate-900">Rolling &amp; Varies by University</h2>
                    <span class="text-xs font-semibold rounded-full bg-sky-50 text-sky-700 px-3 py-1">
                        {{ $rollingScholarships->count() }} open
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($rollingScholarships as $scholarship)
                        @include('public.partials.scholarship-card', ['scholarship' => $scholarship])
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
