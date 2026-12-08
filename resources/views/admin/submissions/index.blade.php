@extends('layouts.admin')

@section('title', 'Submissions — ScholarHub Admin')
@section('heading', 'Public Scholarship Submissions')

@section('content')
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.submissions.index') }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ !$status ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">All</a>
        <a href="{{ route('admin.submissions.index', ['status' => 'pending']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ $status === 'pending' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Pending</a>
        <a href="{{ route('admin.submissions.index', ['status' => 'approved']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ $status === 'approved' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Approved</a>
        <a href="{{ route('admin.submissions.index', ['status' => 'rejected']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ $status === 'rejected' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Rejected</a>
    </div>

    <div class="rounded-xl bg-white border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Scholarship Title</th>
                    <th class="px-4 py-3">Submitted By</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($submissions as $submission)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">
                            <a href="{{ route('admin.submissions.show', $submission) }}" class="hover:text-indigo-600">{{ $submission->title }}</a>
                            <div class="text-xs text-slate-400 truncate max-w-md">{{ $submission->url }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            {{ $submission->name }}
                            <div class="text-xs text-slate-400">{{ $submission->email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium capitalize
                                {{ $submission->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($submission->status === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-800') }}">
                                {{ $submission->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-500 text-xs">{{ $submission->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.submissions.show', $submission) }}" class="text-indigo-600 hover:underline font-medium">Review</a>
                            <form method="POST" action="{{ route('admin.submissions.destroy', $submission) }}" class="inline" onsubmit="return confirm('Delete this submission?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No submissions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $submissions->links() }}</div>
@endsection
