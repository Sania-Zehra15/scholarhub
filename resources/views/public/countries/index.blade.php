@extends('layouts.app')

@section('title', 'Country Guides — ScholarHub')
@section('meta_description', 'Study systems, living costs, language requirements, and visa guidance for 14+ scholarship destinations.')

@section('content')
    <section class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Country Study Guides</h1>
            <p class="mt-1 text-sm sm:text-base text-slate-600">Explore study systems, living costs, language notes, visa steps, and open scholarships by destination.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($countries as $country)
                <a href="{{ route('countries.show', $country) }}"
                   class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm hover:border-indigo-400 hover:shadow transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-3xl">{{ $country->flag ?: '🌍' }}</span>
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                                {{ $country->scholarships_count }} open
                            </span>
                        </div>
                        <h2 class="mt-3 text-xl font-bold text-slate-900">{{ $country->name }}</h2>
                        @if ($country->overview)
                            <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ Str::limit(strip_tags($country->overview), 140) }}</p>
                        @else
                            <p class="mt-2 text-sm text-slate-500">View study system, living cost, visa overview, and available scholarships.</p>
                        @endif
                    </div>
                    <span class="mt-4 inline-block text-sm font-semibold text-indigo-600">Read Country Guide &rarr;</span>
                </a>
            @endforeach
        </div>
    </section>
@endsection
