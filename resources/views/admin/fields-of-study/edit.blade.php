@extends('layouts.admin')

@section('title', 'Edit Field of Study — ScholarHub Admin')
@section('heading', 'Edit Field: '.$field->name)

@section('content')
    <div class="max-w-2xl rounded-xl bg-white border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.fields-of-study.update', $field) }}">
            @csrf
            @method('PUT')
            @include('admin.fields-of-study._form')
            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Update Field</button>
                <a href="{{ route('admin.fields-of-study.index') }}" class="text-sm text-slate-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
