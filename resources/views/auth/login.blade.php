@extends('layouts.app')

@section('title', 'Login - Click Courier UK')

@section('content')

    {{-- Page Header --}}
    <section class="relative pt-32 pb-24 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1920&h=600&fit=crop" alt="Login" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/95 via-slate-900/85 to-slate-900/70"></div>
        </div>
        <div class="absolute inset-0 dot-pattern opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass mb-6">
                    <span class="pulse-dot"></span>
                    <span class="text-emerald-400 text-sm font-medium">Welcome Back</span>
                </div>
                <h1 class="text-5xl sm:text-6xl font-extrabold text-white tracking-tight mb-6">Driver Login</h1>
                <p class="text-lg text-slate-300 leading-relaxed max-w-xl">
                    Access your dashboard, manage deliveries, and track your earnings.
                </p>
                <div class="flex items-center gap-2 mt-8 text-sm">
                    <a href="/" class="text-slate-400 hover:text-emerald-400 transition-colors">Home</a>
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-emerald-400 font-medium">Login</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Login Form --}}
    <section class="py-24 bg-white">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-8 sm:p-10 shadow-lg shadow-slate-200/50 border border-slate-100 fade-up">

                @if(session('status'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300"
                               placeholder="john@example.com">
                        @error('email')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Password *</label>
                        <input type="password" name="password" required
                               class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300"
                               placeholder="Enter your password">
                        @error('password')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-emerald-500 focus:ring-emerald-500">
                            <span class="text-sm text-slate-500">Remember me</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-sm text-emerald-500 hover:text-emerald-600 font-medium transition-colors">
                            Forgot password?
                        </a>
                    </div>

                    <button type="submit" class="group w-full flex items-center justify-center gap-2 px-8 py-3.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-full transition-all shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 text-xs uppercase tracking-wider">
                        Sign In
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-500">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-emerald-500 hover:text-emerald-600 font-semibold transition-colors">Register Now</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

@endsection
