@extends('layouts.app')

@section('title', 'How to Apply for Scholarships — ScholarHub')
@section('meta_description', 'Step-by-step scholarship application roadmap for Pakistani students applying locally or abroad.')

@section('content')
    <section class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900">How to Apply for a Scholarship</h1>
            <p class="mt-2 max-w-2xl text-sm sm:text-base text-slate-600">
                Follow this 9-step journey from eligibility checks to visa preparation—without creating an account.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8 space-y-4">
            @foreach ($steps as $index => $step)
                <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm flex items-start gap-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white">
                        {{ $index + 1 }}
                    </span>
                    <div class="flex-1">
                        <h2 class="text-lg font-bold text-slate-900">{{ $step['title'] }}</h2>
                        <p class="mt-1 text-sm text-slate-600 leading-relaxed">{{ $step['description'] }}</p>
                        @if ($step['cta_url'])
                            <a href="{{ $step['cta_url'] }}" class="mt-3 inline-block text-sm font-semibold text-indigo-600 hover:underline">
                                {{ $step['cta_label'] }} &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <aside class="lg:col-span-4 space-y-5">
            <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900">Guidance by Degree Level</h2>
                <p class="mt-1 text-xs text-slate-500">Pick your target program to read tailored advice.</p>
                <div class="mt-4 space-y-2">
                    @foreach ($levels as $level)
                        <a href="{{ route('levels.show', $level) }}"
                           class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-800 hover:border-indigo-400 hover:text-indigo-700 transition">
                            <span>{{ $level->name }}</span>
                            <span>&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </section>
@endsection
