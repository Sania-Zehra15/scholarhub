@extends('layouts.app')

@section('title', $scholarship->title.' — ScholarHub')
@section('meta_description', Str::limit($scholarship->summary, 155))

@php
    $isExpired = $scholarship->isExpired();
    $ieltsLabels = [
        'required' => 'IELTS Required',
        'optional' => 'Optional / Recommended',
        'waived_epc' => 'Waived with English Proficiency Certificate',
        'not_required' => 'Not Required',
    ];
@endphp

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        {{-- Breadcrumb --}}
        <nav class="no-print text-xs text-slate-500 mb-4 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
            <span>/</span>
            <a href="{{ route('scholarships.index') }}" class="hover:text-indigo-600">Scholarships</a>
            <span>/</span>
            <span class="text-slate-700 font-medium truncate">{{ $scholarship->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Main Content --}}
            <div class="lg:col-span-8 space-y-6">
                <section class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="rounded-full px-3 py-1 font-semibold {{ $scholarship->type === 'national' ? 'bg-emerald-50 text-emerald-700' : 'bg-indigo-50 text-indigo-700' }}">
                            {{ $scholarship->type === 'national' ? 'National (Pakistan)' : 'International' }}
                        </span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">
                            {{ $scholarship->country->flag }} {{ $scholarship->country->name }}
                        </span>
                        @if ($isExpired)
                            <span class="rounded-full bg-rose-100 px-3 py-1 font-bold text-rose-800">Closed</span>
                        @elseif ($scholarship->deadline_type === 'fixed' && $scholarship->deadline)
                            <span class="rounded-full bg-amber-50 px-3 py-1 font-semibold text-amber-800">
                                Deadline: {{ $scholarship->deadline->format('M d, Y') }}
                            </span>
                        @else
                            <span class="rounded-full bg-sky-50 px-3 py-1 font-semibold text-sky-700 capitalize">
                                {{ $scholarship->deadline_type }} deadline
                            </span>
                        @endif
                    </div>

                    <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                        {{ $scholarship->title }}
                    </h1>

                    @if ($scholarship->provider)
                        <p class="mt-1 text-sm text-slate-500">Provided by <strong class="text-slate-700">{{ $scholarship->provider }}</strong></p>
                    @endif

                    @if ($isExpired)
                        <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                            <strong>This scholarship cycle is closed.</strong> The deadline passed on {{ $scholarship->deadline->format('M d, Y') }}. Check the official portal for upcoming intakes.
                        </div>
                    @endif

                    <div class="mt-5 prose prose-slate max-w-none text-sm sm:text-base text-slate-700 leading-relaxed">
                        {{ \App\Support\Markdown::toSafeHtml($scholarship->summary) }}
                    </div>
                </section>

                @if ($scholarship->benefits)
                    <section class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
                        <h2 class="text-xl font-bold text-slate-900">Benefits &amp; Coverage</h2>
                        <div class="mt-3 prose prose-slate max-w-none text-sm sm:text-base text-slate-700 leading-relaxed">
                            {{ \App\Support\Markdown::toSafeHtml($scholarship->benefits) }}
                        </div>
                    </section>
                @endif

                @if ($scholarship->eligibility)
                    <section class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
                        <h2 class="text-xl font-bold text-slate-900">Eligibility Criteria</h2>
                        <div class="mt-3 prose prose-slate max-w-none text-sm sm:text-base text-slate-700 leading-relaxed">
                            {{ \App\Support\Markdown::toSafeHtml($scholarship->eligibility) }}
                        </div>
                    </section>
                @endif

                {{-- Printable Document Checklist (FR-12) --}}
                <section class="print-section rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Required Documents Checklist</h2>
                            <p class="text-xs text-slate-500">Check off items locally or print this page for reference.</p>
                        </div>
                        <button type="button" data-print-trigger
                                class="no-print rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Print Checklist
                        </button>
                    </div>

                    @if ($scholarship->documents->isEmpty())
                        <p class="mt-4 text-sm text-slate-500">No document checklist added yet—confirm required documents on the official portal.</p>
                    @else
                        <ul class="mt-4 space-y-3">
                            @foreach ($scholarship->documents as $doc)
                                <li class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3">
                                    <input type="checkbox" class="mt-1 h-4 w-4 rounded border-slate-300 text-indigo-600">
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">
                                            {{ $doc->name }}
                                            <span class="ml-1.5 text-xs font-medium {{ $doc->is_required ? 'text-rose-700' : 'text-slate-500' }}">
                                                ({{ $doc->is_required ? 'Required' : 'Optional' }})
                                            </span>
                                        </div>
                                        @if ($doc->note)
                                            <p class="mt-0.5 text-xs text-slate-600">{{ $doc->note }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- Numbered Application Steps (FR-12) --}}
                <section class="print-section rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
                    <h2 class="text-xl font-bold text-slate-900">Step-by-Step Application Guide</h2>

                    @if ($scholarship->steps->isEmpty())
                        <p class="mt-4 text-sm text-slate-500">Follow the official application portal instructions carefully before the closing date.</p>
                    @else
                        <ol class="mt-4 space-y-4">
                            @foreach ($scholarship->steps as $index => $step)
                                <li class="flex items-start gap-4">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-xs font-bold text-white">
                                        {{ $index + 1 }}
                                    </span>
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">{{ $step->title }}</h3>
                                        @if ($step->description)
                                            <p class="mt-1 text-sm text-slate-600 leading-relaxed">{{ $step->description }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </section>
            </div>

            {{-- Sidebar --}}
            <aside class="no-print lg:col-span-4 space-y-6">
                <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm space-y-4">
                    @if (! $isExpired && $scholarship->deadline_type === 'fixed' && $scholarship->deadline)
                        <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-center">
                            <div class="text-xs font-semibold uppercase tracking-wider text-amber-700">Time Remaining</div>
                            <div class="mt-1 text-lg font-extrabold text-amber-900"
                                 data-countdown="{{ $scholarship->deadline->endOfDay()->toIso8601String() }}">
                                Closes {{ $scholarship->deadline->format('M d, Y') }}
                            </div>
                        </div>
                    @endif

                    <dl class="divide-y divide-slate-100 text-sm">
                        <div class="py-2.5 flex justify-between gap-3">
                            <dt class="text-slate-500">Funding</dt>
                            <dd class="font-semibold text-slate-900 text-right">
                                {{ $scholarship->funding_type === 'fully_funded' ? 'Fully Funded' : 'Partially Funded' }}
                            </dd>
                        </div>
                        <div class="py-2.5 flex justify-between gap-3">
                            <dt class="text-slate-500">IELTS</dt>
                            <dd class="font-semibold text-slate-900 text-right">
                                {{ $ieltsLabels[$scholarship->ielts_requirement] ?? ucfirst($scholarship->ielts_requirement) }}
                            </dd>
                        </div>
                        <div class="py-2.5 flex justify-between gap-3">
                            <dt class="text-slate-500">Application Fee</dt>
                            <dd class="font-semibold text-slate-900 text-right">
                                @if ($scholarship->has_application_fee)
                                    {{ $scholarship->application_fee_note ?: 'Yes' }}
                                @else
                                    No Application Fee
                                @endif
                            </dd>
                        </div>
                        @if ($scholarship->opens_at)
                            <div class="py-2.5 flex justify-between gap-3">
                                <dt class="text-slate-500">Opens</dt>
                                <dd class="font-semibold text-slate-900">{{ $scholarship->opens_at->format('M d, Y') }}</dd>
                            </div>
                        @endif
                        <div class="py-2.5 flex justify-between gap-3">
                            <dt class="text-slate-500">Deadline</dt>
                            <dd class="font-semibold text-slate-900 text-right">
                                @if ($isExpired)
                                    <span class="text-rose-600">Closed ({{ $scholarship->deadline->format('M d, Y') }})</span>
                                @elseif ($scholarship->deadline_type === 'fixed' && $scholarship->deadline)
                                    {{ $scholarship->deadline->format('M d, Y') }}
                                @else
                                    <span class="capitalize">{{ $scholarship->deadline_type }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="py-2.5 flex justify-between gap-3">
                            <dt class="text-slate-500">Last Verified</dt>
                            <dd class="font-semibold text-slate-900">
                                {{ $scholarship->verified_at ? $scholarship->verified_at->format('M d, Y') : 'Not verified' }}
                            </dd>
                        </div>
                    </dl>

                    @if ($scholarship->degreeLevels->isNotEmpty())
                        <div class="pt-2">
                            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Degree Levels</div>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($scholarship->degreeLevels as $level)
                                    <a href="{{ route('scholarships.index', ['level' => $level->slug]) }}"
                                       class="rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100">
                                        {{ $level->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($scholarship->fieldsOfStudy->isNotEmpty())
                        <div class="pt-2">
                            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Fields of Study</div>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($scholarship->fieldsOfStudy as $field)
                                    <a href="{{ route('scholarships.index', ['field' => $field->slug]) }}"
                                       class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-200">
                                        {{ $field->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <a href="{{ $scholarship->official_url }}" target="_blank" rel="noopener noreferrer nofollow"
                       class="mt-4 block w-full rounded-xl bg-indigo-600 px-4 py-3 text-center text-sm font-bold text-white hover:bg-indigo-700 transition">
                        Visit Official Portal &rarr;
                    </a>
                </div>
            </aside>
        </div>

        {{-- Related Scholarships --}}
        @if ($related->isNotEmpty())
            <section class="no-print mt-14">
                <h2 class="text-xl font-bold text-slate-900 mb-5">Related Open Scholarships</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($related as $item)
                        @include('public.partials.scholarship-card', ['scholarship' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
