@extends('layouts.admin')

@section('title', 'Degree Levels — ScholarHub Admin')
@section('heading', 'Degree Levels')

@section('header_actions')
    <a href="{{ route('admin.degree-levels.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
        + Add Degree Level
    </a>
@endsection

@section('content')
    <div class="rounded-xl bg-white border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Scholarships</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($degreeLevels as $level)
                    <tr>
                        <td class="px-4 py-3 text-slate-600">{{ $level->sort_order }}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $level->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $level->slug }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $level->scholarships_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.degree-levels.edit', $level) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.degree-levels.destroy', $level) }}" class="inline" onsubmit="return confirm('Delete this degree level?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No degree levels yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $degreeLevels->links() }}</div>
@endsection
