@extends('layouts.admin')

@section('title', 'Verification Queue — ScholarHub Admin')
@section('heading', 'Verification Queue')
@section('subheading', 'Published scholarships not verified in 60+ days or past their fixed deadline.')

@section('content')
    <div class="rounded-xl bg-white border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Scholarship</th>
                    <th class="px-4 py-3">Reason</th>
                    <th class="px-4 py-3">Last Verified</th>
                    <th class="px-4 py-3">Deadline</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($scholarships as $scholarship)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">
                            <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="hover:text-indigo-600">
                                {{ $scholarship->title }}
                            </a>
                            <div class="text-xs text-slate-500">{{ $scholarship->country->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if ($scholarship->isExpired())
                                <span class="rounded-full bg-rose-50 px-2.5 py-0.5 font-semibold text-rose-700">Deadline passed</span>
                            @endif
                            @if (! $scholarship->verified_at || $scholarship->verified_at->lt(now()->subDays(60)))
                                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 font-semibold text-amber-800">Stale (60d+)</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-600 text-xs">
                            {{ $scholarship->verified_at ? $scholarship->verified_at->format('M d, Y') : 'Never' }}
                        </td>
                        <td class="px-4 py-3 text-slate-600 text-xs">
                            {{ $scholarship->deadline ? $scholarship->deadline->format('M d, Y') : ucfirst($scholarship->deadline_type) }}
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <form method="POST" action="{{ route('admin.scholarships.verify', $scholarship) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-emerald-700 hover:underline font-medium">Mark Verified</button>
                            </form>
                            <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">All published scholarships are up to date!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $scholarships->links() }}</div>
@endsection
