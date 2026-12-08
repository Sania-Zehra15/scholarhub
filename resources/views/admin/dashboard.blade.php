@extends('layouts.admin')

@section('title', 'Dashboard — ScholarHub Admin')
@section('heading', 'Dashboard')
@section('subheading', 'Overview of scholarships, deadlines, and verification status.')

@section('header_actions')
    <a href="{{ route('admin.scholarships.create') }}"
       class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
        + New Scholarship
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="rounded-xl bg-white border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Published Scholarships</p>
            <p class="mt-1 text-3xl font-bold">{{ $stats['published'] }}</p>
        </div>
        <div class="rounded-xl bg-white border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Draft Scholarships</p>
            <p class="mt-1 text-3xl font-bold">{{ $stats['drafts'] }}</p>
        </div>
        <div class="rounded-xl bg-white border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Closing Within 7 Days</p>
            <p class="mt-1 text-3xl font-bold text-amber-600">{{ $stats['closing_this_week'] }}</p>
        </div>
        <div class="rounded-xl bg-white border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Pending Submissions</p>
            <p class="mt-1 text-3xl font-bold">{{ $stats['pending_submissions'] }}</p>
        </div>
        <div class="rounded-xl bg-white border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Unread Contact Messages</p>
            <p class="mt-1 text-3xl font-bold">{{ $stats['unread_messages'] }}</p>
        </div>
        <div class="rounded-xl bg-white border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Needs Verification (60d+ / Expired)</p>
            <p class="mt-1 text-3xl font-bold text-rose-600">{{ $stats['needs_verification'] }}</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="rounded-xl bg-white border border-slate-200 p-5">
            <h2 class="text-base font-semibold text-slate-900">Closing This Week</h2>
            @if ($closingSoon->isEmpty())
                <p class="mt-3 text-sm text-slate-500">No published scholarships closing within the next 7 days.</p>
            @else
                <ul class="mt-3 divide-y divide-slate-100">
                    @foreach ($closingSoon as $item)
                        <li class="py-2.5 flex items-center justify-between gap-3">
                            <div>
                                <a href="{{ route('admin.scholarships.edit', $item) }}" class="text-sm font-medium text-indigo-600 hover:underline">
                                    {{ $item->title }}
                                </a>
                                <p class="text-xs text-slate-500">{{ $item->country->name }}</p>
                            </div>
                            <span class="text-xs font-medium text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full">
                                {{ $item->deadline?->format('M d, Y') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="rounded-xl bg-white border border-slate-200 p-5">
            <h2 class="text-base font-semibold text-slate-900">Recently Updated</h2>
            @if ($recentScholarships->isEmpty())
                <p class="mt-3 text-sm text-slate-500">No scholarships added yet.</p>
            @else
                <ul class="mt-3 divide-y divide-slate-100">
                    @foreach ($recentScholarships as $item)
                        <li class="py-2.5 flex items-center justify-between gap-3">
                            <div>
                                <a href="{{ route('admin.scholarships.edit', $item) }}" class="text-sm font-medium text-indigo-600 hover:underline">
                                    {{ $item->title }}
                                </a>
                                <p class="text-xs text-slate-500">{{ $item->country->name }} · {{ ucfirst($item->type) }}</p>
                            </div>
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $item->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
