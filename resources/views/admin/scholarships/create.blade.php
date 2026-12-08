@extends('layouts.admin')

@section('title', 'New Scholarship — ScholarHub Admin')
@section('heading', 'New Scholarship')

@section('content')
    <form method="POST" action="{{ route('admin.scholarships.store') }}">
        @csrf
        @include('admin.scholarships._form')
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                Create Scholarship
            </button>
            <a href="{{ route('admin.scholarships.index') }}" class="text-sm text-slate-600 hover:underline">Cancel</a>
        </div>
    </form>
@endsection
