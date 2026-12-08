@extends('layouts.admin')

@section('title', 'Add Degree Level — ScholarHub Admin')
@section('heading', 'Add Degree Level')

@section('content')
    <div class="max-w-3xl rounded-xl bg-white border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.degree-levels.store') }}">
            @csrf
            @include('admin.degree-levels._form')
            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Save Level</button>
                <a href="{{ route('admin.degree-levels.index') }}" class="text-sm text-slate-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
