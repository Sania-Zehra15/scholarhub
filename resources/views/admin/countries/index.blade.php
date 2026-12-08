@extends('layouts.admin')

@section('title', 'Countries — ScholarHub Admin')
@section('heading', 'Countries & Country Guides')

@section('header_actions')
    <a href="{{ route('admin.countries.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
        + Add Country
    </a>
@endsection

@section('content')
    <div class="rounded-xl bg-white border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Country</th>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Scholarships</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($countries as $country)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">
                            {{ $country->flag }} {{ $country->name }}
                            <div class="text-xs text-slate-400">/{{ $country->slug }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $country->code ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $country->scholarships_count }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $country->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $country->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.countries.edit', $country) }}" class="text-indigo-600 hover:underline font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.countries.destroy', $country) }}" class="inline" onsubmit="return confirm('Delete this country?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No countries yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $countries->links() }}</div>
@endsection
