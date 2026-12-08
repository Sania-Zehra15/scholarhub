@extends('layouts.admin')

@section('title', 'Message — ScholarHub Admin')
@section('heading', $message->subject)

@section('header_actions')
    <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
        @csrf
        <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
            {{ $message->is_read ? 'Mark Unread' : 'Mark Read' }}
        </button>
    </form>
@endsection

@section('content')
    <div class="max-w-3xl rounded-xl bg-white border border-slate-200 p-6 space-y-4">
        <div class="text-xs text-slate-500 border-b border-slate-100 pb-3">
            From <strong>{{ $message->name }}</strong> ({{ $message->email }}) · Received {{ $message->created_at->format('M d, Y H:i') }}
        </div>
        <div class="text-sm text-slate-800 whitespace-pre-line leading-relaxed">{{ $message->message }}</div>
        <div class="pt-4">
            <a href="{{ route('admin.messages.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to Messages</a>
        </div>
    </div>
@endsection
