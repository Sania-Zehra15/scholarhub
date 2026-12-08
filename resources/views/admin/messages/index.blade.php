@extends('layouts.admin')

@section('title', 'Contact Messages — ScholarHub Admin')
@section('heading', 'Contact Messages')

@section('content')
    <div class="mb-4 flex gap-2">
        <a href="{{ route('admin.messages.index') }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ !$filter ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">All</a>
        <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold border {{ $filter === 'unread' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-300' }}">Unread</a>
    </div>

    <div class="rounded-xl bg-white border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Subject</th>
                    <th class="px-4 py-3">Sender</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Received</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($messages as $msg)
                    <tr class="{{ $msg->is_read ? '' : 'bg-indigo-50/40' }}">
                        <td class="px-4 py-3 font-medium text-slate-900">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="hover:text-indigo-600">{{ $msg->subject }}</a>
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            {{ $msg->name }}
                            <div class="text-xs text-slate-400">{{ $msg->email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $msg->is_read ? 'bg-slate-100 text-slate-600' : 'bg-indigo-100 text-indigo-800' }}">
                                {{ $msg->is_read ? 'Read' : 'Unread' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $msg->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="text-indigo-600 hover:underline font-medium">Open</a>
                            <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" class="inline" onsubmit="return confirm('Delete this message?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No messages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $messages->links() }}</div>
@endsection
