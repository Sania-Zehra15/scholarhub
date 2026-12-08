@extends('layouts.app')

@section('title', 'Submit a Scholarship — ScholarHub')
@section('meta_description', 'Share a verified national or international scholarship for review by the ScholarHub editorial team.')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
        <div class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Submit a Scholarship</h1>
            <p class="mt-2 text-sm text-slate-600">
                Know a legitimate scholarship missing from ScholarHub? Send the official link below. Every submission is reviewed by our admin team before publishing.
            </p>

            @if (session('status'))
                <div class="mt-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('submissions.store') }}" class="mt-6 space-y-4">
                @csrf
                {{-- Honeypot --}}
                <div class="hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Your Name *</label>
                        <input id="name" name="name" type="text" required value="{{ old('name') }}"
                               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Your Email *</label>
                        <input id="email" name="email" type="email" required value="{{ old('email') }}"
                               class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700">Scholarship Title *</label>
                    <input id="title" name="title" type="text" required value="{{ old('title') }}"
                           placeholder="e.g. Fulbright Master's Program 2027"
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="url" class="block text-sm font-medium text-slate-700">Official Scholarship URL *</label>
                    <input id="url" name="url" type="url" required value="{{ old('url') }}"
                           placeholder="https://..."
                           class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="details" class="block text-sm font-medium text-slate-700">Key Details (Deadline, Degree Level, Funding)</label>
                    <textarea id="details" name="details" rows="4" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('details') }}</textarea>
                </div>

                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    Submit for Review
                </button>
            </form>
        </div>
    </div>
@endsection
