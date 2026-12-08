@extends('layouts.admin')

@section('title', 'Scholarships — ScholarHub Admin')
@section('heading', 'Scholarships')

@section('header_actions')
    <a href="{{ route('admin.scholarships.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
        + New Scholarship
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.scholarships.index') }}" class="mb-4 rounded-xl bg-white border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search title or provider..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm">

        <select name="type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All types</option>
            <option value="national" @selected(($filters['type'] ?? '') === 'national')>National</option>
            <option value="international" @selected(($filters['type'] ?? '') === 'international')>International</option>
        </select>

        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
            <option value="published" @selected(($filters['status'] ?? '') === 'published')>Published</option>
            <option value="archived" @selected(($filters['status'] ?? '') === 'archived')>Archived</option>
        </select>

        <select name="country" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All countries</option>
            @foreach ($countries as $country)
                <option value="{{ $country->slug }}" @selected(($filters['country'] ?? '') === $country->slug)>{{ $country->name }}</option>
            @endforeach
        </select>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Filter</button>
            <a href="{{ route('admin.scholarships.index') }}" class="text-sm text-slate-600 hover:underline">Reset</a>
        </div>
    </form>

    <div class="rounded-xl bg-white border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Scholarship</th>
                    <th class="px-4 py-3">Type / Country</th>
                    <th class="px-4 py-3">Deadline</th>
                    <th class="px-4 py-3">Docs / Steps</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($scholarships as $scholarship)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="font-semibold text-slate-900 hover:text-indigo-600">
                                {{ $scholarship->title }}
                            </a>
                            <div class="text-xs text-slate-500">{{ $scholarship->provider ?: '—' }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            <span class="capitalize font-medium">{{ $scholarship->type }}</span>
                            <div class="text-xs text-slate-500">{{ $scholarship->country->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            @if ($scholarship->deadline_type === 'fixed')
                                {{ $scholarship->deadline?->format('M d, Y') ?? '—' }}
                                @if ($scholarship->isExpired())
                                    <span class="ml-1 text-xs text-rose-600 font-medium">(Expired)</span>
                                @endif
                            @else
                                <span class="capitalize">{{ $scholarship->deadline_type }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            {{ $scholarship->documents_count }} docs · {{ $scholarship->steps_count }} steps
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium
                                {{ $scholarship->status === 'published' ? 'bg-emerald-50 text-emerald-700' : ($scholarship->status === 'archived' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                {{ ucfirst($scholarship->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.scholarships.duplicate', $scholarship) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-slate-700 hover:underline font-medium">Duplicate</button>
                            </form>
                            <form method="POST" action="{{ route('admin.scholarships.destroy', $scholarship) }}" class="inline" onsubmit="return confirm('Delete this scholarship?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No scholarships match your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $scholarships->links() }}</div>
@endsection
