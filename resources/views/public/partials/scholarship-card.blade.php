@php
    $isExpired = $scholarship->isExpired();
    $ieltsLabels = [
        'required' => 'IELTS Required',
        'optional' => 'IELTS Optional',
        'waived_epc' => 'IELTS Waived (EPC)',
        'not_required' => 'No IELTS',
    ];
@endphp

<article class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm hover:border-indigo-300 hover:shadow transition flex flex-col justify-between">
    <div>
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 font-semibold
                {{ $scholarship->type === 'national' ? 'bg-emerald-50 text-emerald-700' : 'bg-indigo-50 text-indigo-700' }}">
                {{ $scholarship->type === 'national' ? 'National' : 'International' }}
            </span>

            @if ($isExpired)
                <span class="inline-flex rounded-full bg-rose-50 px-2.5 py-0.5 font-semibold text-rose-700">
                    Closed
                </span>
            @elseif ($scholarship->deadline_type === 'fixed' && $scholarship->deadline)
                <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-0.5 font-semibold text-amber-800">
                    Closes {{ $scholarship->deadline->format('M d, Y') }}
                </span>
            @else
                <span class="inline-flex rounded-full bg-sky-50 px-2.5 py-0.5 font-semibold text-sky-700 capitalize">
                    {{ $scholarship->deadline_type }}
                </span>
            @endif
        </div>

        <h3 class="mt-3 text-lg font-bold text-slate-900 leading-snug">
            <a href="{{ route('scholarships.show', $scholarship) }}" class="hover:text-indigo-600">
                {{ $scholarship->title }}
            </a>
        </h3>

        <p class="mt-1 text-xs font-medium text-slate-500">
            {{ $scholarship->country->flag }} {{ $scholarship->country->name }}
            @if ($scholarship->provider)
                · {{ $scholarship->provider }}
            @endif
        </p>

        <p class="mt-3 text-sm text-slate-600 line-clamp-3">
            {{ $scholarship->summary }}
        </p>
    </div>

    <div class="mt-4 pt-4 border-t border-slate-100">
        <div class="flex flex-wrap gap-1.5 text-xs">
            <span class="rounded-md bg-slate-100 px-2 py-0.5 font-medium text-slate-700">
                {{ $scholarship->funding_type === 'fully_funded' ? 'Fully Funded' : 'Partially Funded' }}
            </span>
            <span class="rounded-md bg-slate-100 px-2 py-0.5 font-medium text-slate-700">
                {{ $ieltsLabels[$scholarship->ielts_requirement] ?? ucfirst($scholarship->ielts_requirement) }}
            </span>
            @if (! $scholarship->has_application_fee)
                <span class="rounded-md bg-emerald-50 px-2 py-0.5 font-medium text-emerald-700">No Fee</span>
            @endif
            @foreach ($scholarship->degreeLevels as $level)
                <span class="rounded-md bg-indigo-50/70 px-2 py-0.5 font-medium text-indigo-700">{{ $level->name }}</span>
            @endforeach
        </div>

        <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
            <span>
                {{ $scholarship->verified_at ? 'Verified '.$scholarship->verified_at->format('M d, Y') : 'Pending verification' }}
            </span>
            <a href="{{ route('scholarships.show', $scholarship) }}" class="font-semibold text-indigo-600 hover:underline">
                View Guide &rarr;
            </a>
        </div>
    </div>
</article>
