@extends('layouts.app')

@section('title', 'FAQs - Click Courier UK')

@section('content')

    {{-- Hero --}}
    <section class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-500 rounded-full filter blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-4">Frequently Asked Questions</h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto">Find answers to common questions about our courier services.</p>
        </div>
    </section>

    {{-- FAQs --}}
    <section class="py-16 md:py-24">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($faqs->count())
                <div class="space-y-4">
                    @foreach($faqs as $faq)
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" x-data="{ open: false }">
                            <button @click="open = !open" class="w-full px-6 py-5 flex items-center justify-between text-left hover:bg-slate-50 transition-colors">
                                <span class="text-sm font-semibold text-slate-900 pr-4">{{ $faq->question }}</span>
                                <svg class="w-5 h-5 text-slate-400 shrink-0 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-collapse class="px-6 pb-5">
                                <div class="text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-4">
                                    {!! nl2br(e($faq->answer)) !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-slate-400">No FAQs available at this time.</p>
                </div>
            @endif

            {{-- CTA --}}
            <div class="mt-12 text-center">
                <p class="text-slate-500 text-sm mb-4">Still have questions?</p>
                <a href="/contact" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white text-sm font-semibold rounded-full transition-all shadow-md shadow-emerald-500/20">
                    Contact Us
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush
