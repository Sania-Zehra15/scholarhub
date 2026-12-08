@extends('layouts.admin')

@section('title', 'Review Submission — ScholarHub Admin')
@section('heading', 'Review Submission')

@section('content')
    <div class="max-w-3xl space-y-6">
        <div class="rounded-xl bg-white border border-slate-200 p-6 space-y-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">{{ $submission->title }}</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Submitted by {{ $submission->name }} ({{ $submission->email }}) on {{ $submission->created_at->format('M d, Y H:i') }}
                </p>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Official URL</div>
                <a href="{{ $submission->url }}" target="_blank" rel="noopener noreferrer nofollow" class="mt-1 inline-block text-sm text-indigo-600 hover:underline break-all">
                    {{ $submission->url }} ↗
                </a>
            </div>

            @if ($submission->details)
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Details</div>
                    <p class="mt-1 text-sm text-slate-700 whitespace-pre-line">{{ $submission->details }}</p>
                </div>
            @endif
        </div>

        <div class="rounded-xl bg-white border border-slate-200 p-6">
            <h3 class="text-base font-semibold text-slate-900 mb-4">Review Decision</h3>
            <form method="POST" action="{{ route('admin.submissions.update', $submission) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="pending" @selected($submission->status === 'pending')>Pending</option>
                        <option value="approved" @selected($submission->status === 'approved')>Approved</option>
                        <option value="rejected" @selected($submission->status === 'rejected')>Rejected</option>
                    </select>
                </div>

                <div>
                    <label for="admin_notes" class="block text-sm font-medium text-slate-700">Admin Notes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="3" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('admin_notes', $submission->admin_notes) }}</textarea>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                        Save Review
                    </button>
                    <a href="{{ route('admin.submissions.index') }}" class="text-sm text-slate-600 hover:underline">Back to Submissions</a>
                </div>
            </form>
        </div>
    </div>
@endsection
