@extends('layouts.admin')

@section('title', 'Edit Scholarship — ScholarHub Admin')
@section('heading', 'Edit: '.$scholarship->title)
@section('subheading', $scholarship->verified_at ? 'Last verified '.$scholarship->verified_at->format('M d, Y') : 'Not yet verified')

@section('header_actions')
    <form method="POST" action="{{ route('admin.scholarships.verify', $scholarship) }}">
        @csrf
        <button type="submit" class="rounded-lg border border-emerald-300 bg-emerald-50 px-3 py-1.5 text-sm font-medium text-emerald-800 hover:bg-emerald-100">
            Mark Verified Today
        </button>
    </form>
    <form method="POST" action="{{ route('admin.scholarships.duplicate', $scholarship) }}">
        @csrf
        <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Duplicate for Next Cycle
        </button>
    </form>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.scholarships.update', $scholarship) }}">
        @csrf
        @method('PUT')
        @include('admin.scholarships._form')
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                Save Changes
            </button>
            <a href="{{ route('admin.scholarships.index') }}" class="text-sm text-slate-600 hover:underline">Back to List</a>
        </div>
    </form>
@endsection
