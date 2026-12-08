@extends('layouts.app')

@section('title', 'ScholarHub — National (Pakistan) & International Scholarships')

@section('content')
    {{-- Hero + Search --}}
    <section class="bg-gradient-to-br from-indigo-700 via-indigo-600 to-blue-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-20">
            <div class="max-w-3xl">
                <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold tracking-wide">
                    No account required · Verified opportunities
                </span>
                <h1 class="mt-4 text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Find scholarships &amp; follow clear steps to apply.
                </h1>
                <p class="mt-4 text-base sm:text-lg text-indigo-100 leading-relaxed">
                    Discover national scholarships in Pakistan and international fully funded programs across 14+ countries—with deadlines, eligibility, and printable checklists.
                </p>

                <form action="{{ route('scholarships.index') }}" method="GET" class="mt-8 flex flex-col sm:flex-row gap-3">
                    <input type="search" name="q" placeholder="Search by title, country, or provider (e.g. HEC, CSC, DAAD)..."
                           class="flex-1 rounded-xl bg-white px-4 py-3.5 text-sm sm:text-base text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-white">
                    <button type="submit" class="rounded-xl bg-amber-400 px-6 py-3.5 text-sm sm:text-base font-bold text-slate-900 hover:bg-amber-300 transition shadow-sm">
                        Search Scholarships
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- National vs International Entry Cards --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 -mt-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <a href="{{ route('scholarships.national') }}"
               class="group rounded-2xl bg-white border border-slate-200 p-6 shadow-sm hover:border-emerald-400 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Pakistan</span>
                    <span class="text-sm font-semibold text-slate-500">{{ $nationalCount }} open</span>
                </div>
                <h2 class="mt-3 text-xl font-bold text-slate-900 group-hover:text-emerald-700">National Scholarships</h2>
                <p class="mt-1 text-sm text-slate-600">HEC programs, provincial endowment funds, and university need-based aid across Pakistan.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-emerald-700">Browse National &rarr;</span>
            </a>

            <a href="{{ route('scholarships.international') }}"
               class="group rounded-2xl bg-white border border-slate-200 p-6 shadow-sm hover:border-indigo-400 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">Abroad</span>
                    <span class="text-sm font-semibold text-slate-500">{{ $internationalCount }} open</span>
                </div>
                <h2 class="mt-3 text-xl font-bold text-slate-900 group-hover:text-indigo-700">International Scholarships</h2>
                <p class="mt-1 text-sm text-slate-600">Government and university funding in China, Germany, Turkey, Japan, Hungary, USA, and more.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-indigo-700">Browse International &rarr;</span>
            </a>
        </div>
    </section>

    {{-- Browse by Degree Level --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-12">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-slate-900">Browse by Degree Level</h2>
            <a href="{{ route('scholarships.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">View all &rarr;</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            @foreach ($levels as $level)
                <a href="{{ route('levels.show', $level) }}"
                   class="rounded-xl bg-white border border-slate-200 p-4 hover:border-indigo-400 transition">
                    <div class="font-semibold text-slate-900">{{ $level->name }}</div>
                    <div class="mt-1 text-xs text-slate-500">{{ $level->scholarships_count }} open</div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Closing Soon --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-14">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Closing Soon</h2>
                <p class="text-sm text-slate-600">Nearest fixed deadlines—apply before portals close.</p>
            </div>
            <a href="{{ route('deadlines.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">All deadlines &rarr;</a>
        </div>

        @if ($closingSoon->isEmpty())
            <div class="rounded-2xl bg-white border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                No upcoming fixed-deadline scholarships published yet.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($closingSoon as $scholarship)
                    @include('public.partials.scholarship-card', ['scholarship' => $scholarship])
                @endforeach
            </div>
        @endif
    </section>

    {{-- Latest Verified --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-14">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Latest Open Scholarships</h2>
                <p class="text-sm text-slate-600">Recently added and verified opportunities.</p>
            </div>
            <a href="{{ route('scholarships.index', ['sort' => 'latest']) }}" class="text-sm font-semibold text-indigo-600 hover:underline">See latest &rarr;</a>
        </div>

        @if ($latest->isEmpty())
            <div class="rounded-2xl bg-white border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                No scholarships published yet. Add verified scholarships in the admin panel.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($latest as $scholarship)
                    @include('public.partials.scholarship-card', ['scholarship' => $scholarship])
                @endforeach
            </div>
        @endif
    </section>

    {{-- Browse by Country --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-14">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-slate-900">Browse by Country Guide</h2>
            <a href="{{ route('countries.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">All country guides &rarr;</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
            @foreach ($countries as $country)
                <a href="{{ route('countries.show', $country) }}"
                   class="rounded-xl bg-white border border-slate-200 px-3 py-3 text-center hover:border-indigo-400 transition">
                    <div class="text-xl">{{ $country->flag ?: '🌍' }}</div>
                    <div class="mt-1 text-sm font-semibold text-slate-900 truncate">{{ $country->name }}</div>
                    <div class="text-xs text-slate-500">{{ $country->scholarships_count }} open</div>
                </a>
            @endforeach
        </div>
    </section>
@endsection
