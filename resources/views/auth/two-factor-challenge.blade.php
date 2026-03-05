@extends('layouts.app')

@section('title', 'Two-Factor Authentication')

@section('content')
    {{-- Hero Header --}}
    <section class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-16 overflow-hidden">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.03) 1px, transparent 0); background-size: 32px 32px;"></div>
        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight">Two-Factor Authentication</h1>
            <p class="mt-3 text-slate-400 text-sm">Enter the code from your authenticator app to continue.</p>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-md mx-auto px-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Authentication Required</h3>
                        <p class="text-xs text-slate-400">Open your authenticator app and enter the 6-digit code.</p>
                    </div>
                </div>

                <form action="{{ route('two-factor.challenge.verify') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <input type="text" name="code" required autofocus autocomplete="one-time-code" inputmode="numeric" maxlength="6"
                               class="w-full border border-slate-200 rounded-xl px-4 py-4 text-lg text-center font-mono tracking-[0.5em] focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                               placeholder="000000">
                        @error('code') <p class="mt-2 text-xs text-red-500 text-center">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-xl transition-colors uppercase tracking-wider">
                        Verify
                    </button>
                </form>

                <p class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-xs text-slate-400 hover:text-emerald-500 transition-colors">Back to Login</a>
                </p>
            </div>
        </div>
    </section>
@endsection
