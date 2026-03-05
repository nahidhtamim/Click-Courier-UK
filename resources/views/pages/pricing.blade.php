@extends('layouts.app')

@section('title', 'Pricing Plans - Click Courier UK')

@section('content')

    {{-- Page Header --}}
    <section class="relative pt-32 pb-24 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1920&h=600&fit=crop" alt="Delivery" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/95 via-slate-900/85 to-slate-900/70"></div>
        </div>
        <div class="absolute inset-0 dot-pattern opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass mb-6">
                    <span class="pulse-dot"></span>
                    <span class="text-emerald-400 text-sm font-medium">Simple & Transparent</span>
                </div>
                <h1 class="text-5xl sm:text-6xl font-extrabold text-white tracking-tight mb-6">Pricing Plans</h1>
                <p class="text-lg text-slate-300 leading-relaxed max-w-xl">
                    Choose the plan that fits your goals. No hidden fees, no surprises - just honest pricing.
                </p>
                <div class="flex items-center gap-2 mt-8 text-sm">
                    <a href="/" class="text-slate-400 hover:text-emerald-400 transition-colors">Home</a>
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-emerald-400 font-medium">Pricing Plans</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Pricing Cards --}}
    <section class="py-24 bg-slate-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section header --}}
            <div class="text-center mb-16 fade-up">
                <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold uppercase tracking-wider mb-4">Pricing</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">Pick Your Plan</h2>
                <p class="text-slate-500 max-w-lg mx-auto">Start delivering and earning today. Upgrade or cancel anytime - no lock-in contracts.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto stagger-children">
                @foreach($plans as $plan)
                @if($plan->is_popular)
                {{-- Popular/Dark Plan --}}
                <div class="group relative bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-500/20">
                    <div class="h-1.5 bg-gradient-to-r from-emerald-400 to-teal-400"></div>
                    <div class="absolute top-5 right-5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500 text-white text-xs font-bold uppercase tracking-wider shadow-lg shadow-emerald-500/30">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            Most Popular
                        </span>
                    </div>
                    <div class="p-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-bold uppercase tracking-wider">{{ $plan->name }}</span>
                        </div>
                        @if($plan->tagline)
                            <p class="text-sm text-slate-400 italic mb-8">"{{ $plan->tagline }}"</p>
                        @endif
                        <div class="w-16 h-16 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mb-8">
                            <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="mb-8">
                            <div class="flex items-baseline gap-1">
                                <span class="text-sm font-bold text-emerald-400">&pound;</span>
                                <span class="text-5xl font-extrabold text-white tracking-tight">{{ number_format($plan->price, 2) }}</span>
                            </div>
                            <span class="text-slate-500 text-sm font-medium">{{ $plan->duration_months }} Months</span>
                        </div>
                        @if($plan->features && count($plan->features))
                        <ul class="space-y-4 mb-8">
                            @foreach($plan->features as $feature)
                            <li class="flex items-center gap-3">
                                <div class="w-5 h-5 rounded-full bg-emerald-500/20 flex items-center justify-center shrink-0">
                                    <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span class="text-slate-300 text-sm">{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                        @if($plan->renewal_price)
                        <div class="mb-8 p-4 rounded-xl bg-white/5 border border-white/10">
                            <p class="text-xs text-slate-400 leading-relaxed">After {{ $plan->duration_months }} months: <span class="font-semibold text-slate-200">&pound;{{ number_format($plan->renewal_price, 2) }}/month</span><br>Cancel anytime - no commitment</p>
                        </div>
                        @endif
                        <a href="{{ route('register', ['plan' => $plan->slug]) }}" class="group/btn flex items-center justify-center gap-2 w-full py-4 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-xl transition-all duration-300 shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 text-sm uppercase tracking-wider">
                            Join Now
                            <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
                @else
                {{-- Standard/Light Plan --}}
                <div class="group relative bg-white rounded-2xl border border-slate-200 overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-500/10 hover:border-emerald-200">
                    <div class="h-1.5 bg-gradient-to-r from-slate-300 to-slate-200 group-hover:from-emerald-400 group-hover:to-teal-400 transition-all duration-300"></div>
                    <div class="p-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider">{{ $plan->name }}</span>
                        </div>
                        @if($plan->tagline)
                            <p class="text-sm text-slate-500 italic mb-8">"{{ $plan->tagline }}"</p>
                        @endif
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-50 to-slate-100 border border-slate-200 flex items-center justify-center mb-8 group-hover:from-emerald-50 group-hover:to-teal-50 group-hover:border-emerald-200 transition-colors duration-300">
                            <svg class="w-8 h-8 text-slate-400 group-hover:text-emerald-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div class="mb-8">
                            <div class="flex items-baseline gap-1">
                                <span class="text-sm font-bold text-emerald-500">&pound;</span>
                                <span class="text-5xl font-extrabold text-slate-900 tracking-tight">{{ number_format($plan->price, 2) }}</span>
                            </div>
                            <span class="text-slate-400 text-sm font-medium">{{ $plan->duration_months }} Months</span>
                        </div>
                        @if($plan->features && count($plan->features))
                        <ul class="space-y-4 mb-8">
                            @foreach($plan->features as $feature)
                            <li class="flex items-center gap-3">
                                <div class="w-5 h-5 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center shrink-0">
                                    <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span class="text-slate-600 text-sm">{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                        @if($plan->renewal_price)
                        <div class="mb-8 p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <p class="text-xs text-slate-500 leading-relaxed">After {{ $plan->duration_months }} months: <span class="font-semibold text-slate-700">&pound;{{ number_format($plan->renewal_price, 2) }}/month</span><br>Cancel anytime - no commitment</p>
                        </div>
                        @endif
                        <a href="{{ route('register', ['plan' => $plan->slug]) }}" class="group/btn flex items-center justify-center gap-2 w-full py-4 bg-slate-900 hover:bg-gradient-to-r hover:from-emerald-500 hover:to-teal-500 text-white font-bold rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/25 text-sm uppercase tracking-wider">
                            Join Now
                            <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
                @endif
                @endforeach
            </div>

            {{-- FAQ link --}}
            <div class="mt-16 text-center fade-up">
                <p class="text-slate-500 text-sm mb-3">Have questions about our plans?</p>
                <a href="/faqs" class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700 text-sm font-semibold transition-colors">
                    View our FAQs
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>

@endsection

