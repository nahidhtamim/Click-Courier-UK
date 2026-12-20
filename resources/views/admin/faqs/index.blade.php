@extends('layouts.admin')

@section('title', 'FAQs')
@section('page-title', 'Manage FAQs')

@section('content')

    {{-- Add New FAQ --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
        <h3 class="font-bold text-slate-900 text-sm mb-4">Add New FAQ</h3>
        <form action="{{ route('admin.faqs.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Question</label>
                    <input type="text" name="question" required placeholder="e.g. How do I sign up as a driver?"
                           class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2">Answer</label>
                    <textarea name="answer" rows="3" required placeholder="Write the answer..."
                              class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"></textarea>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-lg transition-colors">
                    Add FAQ
                </button>
            </div>
        </form>
    </div>

    {{-- Existing FAQs --}}
    <div class="space-y-4">
        @forelse($faqs as $faq)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <form action="{{ route('admin.faqs.update', $faq) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6">
                        <div class="flex items-start gap-4">
                            <div class="flex-1 space-y-4">
                                <div>
                                    <label class="block text-xs font-medium text-slate-500 mb-2">Question</label>
                                    <input type="text" name="question" value="{{ $faq->question }}" required
                                           class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-500 mb-2">Answer</label>
                                    <textarea name="answer" rows="3" required
                                              class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ $faq->answer }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-slate-100">
                            <div class="flex items-center gap-3">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ $faq->is_active ? 'checked' : '' }}
                                           class="rounded border-slate-300 text-emerald-500 focus:ring-emerald-500">
                                    <span class="text-xs text-slate-500">Active</span>
                                </label>
                                <span class="text-[10px] text-slate-400">Order: {{ $faq->sort_order }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-lg transition-colors">
                                    Update
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="px-6 pb-4">
                    @foreach(['up' => 'Move up', 'down' => 'Move down'] as $direction => $label)
                    @continue($direction === 'up' ? $loop->parent->first : $loop->parent->last)
                    <form action="{{ route('admin.faqs.move', $faq) }}" method="POST" class="inline mr-4">
                        @csrf
                        <input type="hidden" name="direction" value="{{ $direction }}">
                        <button type="submit" class="text-xs text-slate-400 hover:text-emerald-600 font-medium transition-colors">{{ $label }}</button>
                    </form>
                @endforeach
                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="inline" onsubmit="return confirm('Delete this FAQ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-500 hover:text-red-600 font-medium transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-12 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm text-slate-400">No FAQs added yet. Add your first FAQ above.</p>
            </div>
        @endforelse
    </div>

@endsection
