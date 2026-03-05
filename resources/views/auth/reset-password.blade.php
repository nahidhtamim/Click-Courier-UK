@extends('layouts.app')

@section('title', 'Reset Password - Click Courier UK')

@section('content')

    {{-- Page Header --}}
    <section class="relative pt-32 pb-24 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1920&h=600&fit=crop" alt="Reset Password" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/95 via-slate-900/85 to-slate-900/70"></div>
        </div>
        <div class="absolute inset-0 dot-pattern opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h1 class="text-5xl sm:text-6xl font-extrabold text-white tracking-tight mb-6">New Password</h1>
                <p class="text-lg text-slate-300 leading-relaxed max-w-xl">
                    Enter your new password below.
                </p>
            </div>
        </div>
    </section>

    {{-- Form --}}
    <section class="py-24 bg-white">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-8 sm:p-10 shadow-lg shadow-slate-200/50 border border-slate-100 fade-up">
                <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Email *</label>
                        <input type="email" name="email" value="{{ old('email', request('email')) }}" required
                               class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300"
                               placeholder="john@example.com">
                        @error('email')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">New Password *</label>
                        <input type="password" name="password" required
                               class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300"
                               placeholder="Minimum 8 characters">
                        @error('password')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Confirm Password *</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300"
                               placeholder="Repeat your password">
                    </div>

                    <button type="submit" class="group w-full flex items-center justify-center gap-2 px-8 py-3.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-full transition-all shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 text-xs uppercase tracking-wider">
                        Reset Password
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </section>

@endsection
