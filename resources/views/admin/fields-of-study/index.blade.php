@extends('layouts.admin')

@section('title', 'Fields of Study — ScholarHub Admin')
@section('heading', 'Fields of Study')

@section('header_actions')
    <a href="{{ route('admin.fields-of-study.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
        + Add Field
    </a>
@endsection

@section('content')
    <div class="rounded-xl bg-white border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Scholarships</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($fields as $field)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $field->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $field->slug }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $field->scholarships_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.fields-of-study.edit', $field) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.fields-of-study.destroy', $field) }}" class="inline" onsubmit="return confirm('Delete this field of study?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">No fields of study yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $fields->links() }}</div>
@endsection
