@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('page-title', 'Contact Messages')

@section('content')

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">From</th>
                    <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Email</th>
                    <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Message</th>
                    <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Date</th>
                    <th class="text-right px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($submissions as $submission)
                    <tr class="hover:bg-slate-50 transition-colors {{ !$submission->is_read ? 'bg-emerald-50/30' : '' }}">
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-slate-900 {{ !$submission->is_read ? 'font-bold' : '' }}">
                                {{ $submission->first_name }} {{ $submission->last_name }}
                            </p>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $submission->email }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500 max-w-xs truncate">{{ Str::limit($submission->message, 60) }}</td>
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $submission->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-right flex items-center justify-end gap-3">
                            <a href="{{ route('admin.contacts.show', $submission) }}" class="text-xs text-emerald-500 hover:text-emerald-600 font-medium">View</a>
                            <form action="{{ route('admin.contacts.destroy', $submission) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-400 hover:text-red-600 font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-400">No contact submissions yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @if($submissions->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $submissions->links() }}
            </div>
        @endif
    </div>

@endsection
