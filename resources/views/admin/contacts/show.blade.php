@extends('layouts.admin')

@section('title', 'Message Details')
@section('page-title', 'Message Details')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.contacts.index') }}" class="text-sm text-slate-500 hover:text-emerald-500 transition-colors flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Messages
        </a>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">{{ $submission->first_name }} {{ $submission->last_name }}</h3>
                    <p class="text-sm text-slate-500">{{ $submission->email }}</p>
                    @if($submission->phone)
                        <p class="text-sm text-slate-400">{{ $submission->phone }}</p>
                    @endif
                </div>
                <p class="text-xs text-slate-400">{{ $submission->created_at->format('d M Y, H:i') }}</p>
            </div>

            <div class="h-px bg-slate-100 mb-6"></div>

            <div class="prose prose-sm prose-slate max-w-none">
                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $submission->message ?? 'No message content.' }}</p>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100 flex gap-3">
                <a href="mailto:{{ $submission->email }}" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-lg transition-colors uppercase tracking-wider">
                    Reply via Email
                </a>
                <form action="{{ route('admin.contacts.destroy', $submission) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-lg transition-colors uppercase tracking-wider">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection
