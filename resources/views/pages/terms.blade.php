@extends('layouts.app')

@section('title', 'Terms & Conditions - Click Courier UK')

@section('content')

    {{-- Hero --}}
    <section class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-500 rounded-full filter blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-4">Terms & Conditions</h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto">Please read these terms carefully before using our services.</p>
        </div>
    </section>

    {{-- Content --}}
    <section class="py-16 md:py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 md:p-12 prose prose-slate max-w-none prose-headings:font-bold prose-a:text-emerald-600">
                @if(setting('legal.terms_content'))
                    {!! setting('legal.terms_content') !!}
                @else
                    <p class="text-slate-400 text-center">Terms & Conditions content has not been added yet.</p>
                @endif
            </div>
        </div>
    </section>

@endsection
