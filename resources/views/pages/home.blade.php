@extends('layouts.app')

@section('title', 'Click Courier UK - Instant Pay on Every Parcel')

@section('content')

    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-700 text-sm text-center px-4 py-3">{{ session('success') }}</div>
    @endif

    {{-- Hero Section --}}
    <section class="relative min-h-[85vh] flex items-center overflow-hidden bg-slate-900">
        {{-- Background Image --}}
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1519003722824-194d4455a60c?w=1920&h=1080&fit=crop" alt="Courier trucks" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900/90 to-emerald-900/40"></div>
        </div>
        {{-- Dot pattern overlay --}}
        <div class="absolute inset-0 dot-pattern opacity-40"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
            <div class="max-w-2xl">
                {{-- Floating badge --}}
                <div class="fade-up inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass mb-8">
                    <span class="pulse-dot"></span>
                    <span class="text-emerald-400 text-sm font-medium">{{ setting('home.hero_badge', 'Now accepting new drivers across the UK') }}</span>
                </div>

                <h1 class="fade-up text-5xl sm:text-6xl lg:text-7xl font-extrabold text-white leading-[1.1] mb-6 tracking-tight">
                    {!! nl2br(e(setting('home.hero_title', "Instant Pay on\nEvery Parcel."))) !!}
                </h1>

                <p class="fade-up text-lg sm:text-xl text-slate-300 leading-relaxed mb-10 max-w-xl">
                    {{ setting('home.hero_subtitle', 'With 24/7 access to jobs, same-day cashouts, and thousands of parcels daily - your hustle meets your reward in real-time.') }}
                </p>

                <div class="fade-up flex flex-col sm:flex-row gap-4">
                    <a href="/pricing" class="group inline-flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-full transition-all shadow-xl shadow-emerald-500/20 hover:shadow-emerald-500/40 text-sm uppercase tracking-wider">
                        {{ setting('home.hero_cta_text', "Let's Go") }}
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="/about" class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-full text-white font-semibold border border-white/20 hover:bg-white/10 hover:border-white/30 transition-all text-sm">
                        Learn More
                    </a>
                </div>

                {{-- Trust stats --}}
                <div class="fade-up mt-16">
                    <div class="inline-flex items-center gap-8 px-8 py-5 rounded-2xl glass">
                        <div>
                            <div class="text-2xl font-extrabold text-white">{{ setting('home.stat_1_value', '9,000+') }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ setting('home.stat_1_label', 'Daily Parcels') }}</div>
                        </div>
                        <div class="w-px h-10 bg-white/10"></div>
                        <div>
                            <div class="text-2xl font-extrabold text-white">{{ setting('home.stat_2_value', '24/7') }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ setting('home.stat_2_label', 'Job Access') }}</div>
                        </div>
                        <div class="w-px h-10 bg-white/10"></div>
                        <div>
                            <div class="text-2xl font-extrabold text-white">{{ setting('home.stat_3_value', 'Same-Day') }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ setting('home.stat_3_label', 'Cashouts') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Feature Cards --}}
    <section class="relative -mt-12 z-10 pb-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 stagger-children">
                {{-- Card 1 --}}
                <div class="group relative bg-white rounded-2xl p-8 shadow-xl shadow-slate-200/60 border border-slate-100 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-500/10 hover:border-emerald-200 overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-gradient-to-b from-emerald-400 to-teal-500 rounded-l-2xl group-hover:w-1.5 transition-all"></div>
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-emerald-500/20 transition-all duration-300">
                        <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-emerald-600 transition-colors">9,000+ Daily Parcels</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Get instant access to over 9,000 parcels daily. Work with leading clients in the UK, all in real time.</p>
                    <a href="/about" class="mt-5 flex items-center gap-1.5 text-emerald-500 text-xs font-semibold transition-all duration-300 after:absolute after:inset-0 after:content-['']">
                        Learn more
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                {{-- Card 2 --}}
                <div class="group relative bg-white rounded-2xl p-8 shadow-xl shadow-slate-200/60 border border-slate-100 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-amber-500/10 hover:border-amber-200 overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-gradient-to-b from-amber-400 to-orange-500 rounded-l-2xl group-hover:w-1.5 transition-all"></div>
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-amber-500/20 transition-all duration-300">
                        <svg class="w-7 h-7 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-amber-600 transition-colors">Instant Payouts</h3>
                    <p class="text-slate-500 text-sm leading-relaxed"><strong class="text-slate-700">No more waiting days or weeks.</strong> Withdraw your earnings instantly and auto-generate professional invoices on the go.</p>
                    <a href="/pricing" class="mt-5 flex items-center gap-1.5 text-amber-500 text-xs font-semibold transition-all duration-300 after:absolute after:inset-0 after:content-['']">
                        Learn more
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                {{-- Card 3 --}}
                <div class="group relative bg-white rounded-2xl p-8 shadow-xl shadow-slate-200/60 border border-slate-100 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-blue-500/10 hover:border-blue-200 overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-gradient-to-b from-blue-400 to-indigo-500 rounded-l-2xl group-hover:w-1.5 transition-all"></div>
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-blue-500/20 transition-all duration-300">
                        <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors">Works Everywhere</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Access jobs, manage subscriptions, and receive updates all from your phone. Works across all devices.</p>
                    <a href="/about" class="mt-5 flex items-center gap-1.5 text-blue-500 text-xs font-semibold transition-all duration-300 after:absolute after:inset-0 after:content-['']">
                        Learn more
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Service Pills --}}
    <section class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-center gap-4 fade-up">
                <a href="/about" class="group inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-white border border-slate-200 text-slate-700 text-sm font-semibold shadow-sm hover:bg-emerald-500 hover:border-emerald-500 hover:text-white hover:shadow-lg hover:shadow-emerald-500/25 transition-all duration-300 hover:-translate-y-0.5">
                    <svg class="w-4 h-4 text-emerald-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Same-Day Delivery
                </a>
                <a href="/pricing" class="group inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-white border border-slate-200 text-slate-700 text-sm font-semibold shadow-sm hover:bg-amber-500 hover:border-amber-500 hover:text-white hover:shadow-lg hover:shadow-amber-500/25 transition-all duration-300 hover:-translate-y-0.5">
                    <svg class="w-4 h-4 text-amber-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1"/></svg>
                    Instant Pay & Self-Invoicing
                </a>
                <a href="/about" class="group inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-white border border-slate-200 text-slate-700 text-sm font-semibold shadow-sm hover:bg-blue-500 hover:border-blue-500 hover:text-white hover:shadow-lg hover:shadow-blue-500/25 transition-all duration-300 hover:-translate-y-0.5">
                    <svg class="w-4 h-4 text-blue-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Complete Delivery Solution
                </a>
            </div>
        </div>
    </section>

    {{-- Features That Makes Us Unique --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                {{-- Left: Text --}}
                <div class="fade-up">
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold uppercase tracking-wider mb-4">Features</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-4 tracking-tight">
                        Features that<br>make us <span class="text-gradient">Unique</span>
                    </h2>
                    <p class="text-slate-500 mb-12 leading-relaxed">Everything you need to build a successful courier business, all in one platform.</p>

                    <div class="space-y-8">
                        {{-- Feature 1 --}}
                        <div class="flex gap-5 group">
                            <div class="shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 flex items-center justify-center group-hover:shadow-lg group-hover:shadow-emerald-500/10 transition-shadow">
                                <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-1">24/7 Job Availability</h3>
                                <p class="text-slate-500 text-sm leading-relaxed">With our smart live map, you'll always have access to new parcel jobs - any hour, any day, across the UK.</p>
                            </div>
                        </div>

                        {{-- Feature 2 --}}
                        <div class="flex gap-5 group">
                            <div class="shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 flex items-center justify-center group-hover:shadow-lg group-hover:shadow-emerald-500/10 transition-shadow">
                                <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-1">Flexible Subscription Plans</h3>
                                <p class="text-slate-500 text-sm leading-relaxed">Choose the plan that fits your goals and scale up as your delivery business grows.</p>
                            </div>
                        </div>

                        {{-- Feature 3 --}}
                        <div class="flex gap-5 group">
                            <div class="shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 flex items-center justify-center group-hover:shadow-lg group-hover:shadow-emerald-500/10 transition-shadow">
                                <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-1">Powerful Logistics Network</h3>
                                <p class="text-slate-500 text-sm leading-relaxed">Tap into an extensive delivery network connecting drivers with top UK clients.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: Image --}}
                <div class="fade-up relative">
                    {{-- Decorative shape --}}
                    <div class="absolute -top-6 -right-6 w-72 h-72 rounded-3xl bg-gradient-to-br from-emerald-100 to-teal-50 -z-10"></div>
                    <div class="absolute -bottom-6 -left-6 w-40 h-40 rounded-3xl bg-gradient-to-br from-slate-100 to-slate-50 -z-10"></div>
                    <div class="img-zoom rounded-2xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=600&h=500&fit=crop" alt="Delivery van" class="w-full h-[480px] object-cover">
                    </div>
                    <div class="absolute bottom-5 right-5 inline-flex items-center gap-2 px-5 py-3 bg-white rounded-xl shadow-lg">
                        <span class="pulse-dot"></span>
                        <span class="text-sm font-bold text-slate-800">Delivery Always on Time</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Our Mission & Our Vision --}}
    <section class="py-16 bg-slate-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 fade-up">
                {{-- Mission --}}
                <div class="relative rounded-2xl overflow-hidden h-[420px] img-zoom group">
                    <img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=700&h=500&fit=crop" alt="Our Mission" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-black/20"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8 sm:p-10">
                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold uppercase tracking-wider mb-3 self-start backdrop-blur-sm">Mission</span>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-3 tracking-tight">Our Mission</h3>
                        <p class="text-white/90 text-sm leading-relaxed mb-6 max-w-md">{{ setting('home.mission_text', 'To empower self-employed courier drivers across the UK by providing instant access to delivery opportunities, real-time payments, and cutting-edge logistics tools.') }}</p>
                        <a href="/about" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-slate-900 text-xs font-bold uppercase tracking-wider rounded-full hover:bg-emerald-500 hover:text-white transition-all self-start shadow-lg group/btn">
                            Read More
                            <svg class="w-3.5 h-3.5 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
                {{-- Vision --}}
                <div class="relative rounded-2xl overflow-hidden h-[420px] img-zoom group">
                    <img src="https://images.unsplash.com/photo-1580674285054-bed31e145f59?w=700&h=500&fit=crop" alt="Our Vision" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-black/20"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8 sm:p-10">
                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold uppercase tracking-wider mb-3 self-start backdrop-blur-sm">Vision</span>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-3 tracking-tight">Our Vision</h3>
                        <p class="text-white/90 text-sm leading-relaxed mb-6 max-w-md">{{ setting('home.vision_text', "To become the UK's most trusted and dynamic courier network, where drivers, businesses, and technology redefine how parcels move and people earn 24/7.") }}</p>
                        <a href="/about" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-slate-900 text-xs font-bold uppercase tracking-wider rounded-full hover:bg-emerald-500 hover:text-white transition-all self-start shadow-lg group/btn">
                            Read More
                            <svg class="w-3.5 h-3.5 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                {{-- Left Image --}}
                <div class="fade-up relative">
                    <div class="absolute -top-4 -left-4 w-full h-full rounded-2xl border-2 border-emerald-200 -z-10"></div>
                    <div class="img-zoom rounded-2xl overflow-hidden shadow-xl">
                        <img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=800&h=600&fit=crop&crop=top" alt="Why Choose Us" class="w-full h-[480px] object-cover">
                    </div>
                </div>
                {{-- Right Content --}}
                <div class="fade-up">
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold uppercase tracking-wider mb-4">Why Us</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-12 tracking-tight">Why Choose Us</h2>

                    <div class="space-y-8">
                        {{-- Point 1 --}}
                        <div class="flex gap-5">
                            <div class="shrink-0">
                                <span class="text-3xl font-extrabold text-emerald-500/20">01</span>
                            </div>
                            <div class="pt-1 border-l-2 border-slate-100 pl-5">
                                <h4 class="font-bold text-slate-900 mb-1">Instant Pay, No Delays</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">We're the only platform offering same-day cash outs for completed deliveries - because your time and effort shouldn't wait.</p>
                            </div>
                        </div>

                        {{-- Point 2 --}}
                        <div class="flex gap-5">
                            <div class="shrink-0">
                                <span class="text-3xl font-extrabold text-emerald-500/20">02</span>
                            </div>
                            <div class="pt-1 border-l-2 border-slate-100 pl-5">
                                <h4 class="font-bold text-slate-900 mb-1">Driver-Centric Technology</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">From smart job matching to self-invoicing and mobile access, our tools are built for the people behind the wheel.</p>
                            </div>
                        </div>

                        {{-- Point 3 --}}
                        <div class="flex gap-5">
                            <div class="shrink-0">
                                <span class="text-3xl font-extrabold text-emerald-500/20">03</span>
                            </div>
                            <div class="pt-1 border-l-2 border-slate-100 pl-5">
                                <h4 class="font-bold text-slate-900 mb-1">Trusted Industry Partnerships</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Deliver for top clients like NHS, DHL, UPS, and Border Freight with confidence - thousands of real jobs updated daily.</p>
                            </div>
                        </div>

                        {{-- Point 4 --}}
                        <div class="flex gap-5">
                            <div class="shrink-0">
                                <span class="text-3xl font-extrabold text-emerald-500/20">04</span>
                            </div>
                            <div class="pt-1 border-l-2 border-slate-100 pl-5">
                                <h4 class="font-bold text-slate-900 mb-1">Growth-Focused Subscriptions</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Our promo plans come with extra months free and more value per mile, helping you scale faster without hidden costs.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="relative py-28 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-900"></div>
        <div class="absolute inset-0 dot-pattern"></div>
        {{-- Glow effects --}}
        <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute top-1/2 right-1/4 -translate-y-1/2 w-96 h-96 rounded-full bg-teal-500/10 blur-3xl"></div>

        <div class="relative max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8 fade-up">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-6 tracking-tight">
                {{ setting('home.cta_title', 'Want exclusive access to our complete and premium features?') }}
            </h2>
            <p class="text-lg text-slate-300 mb-10 max-w-2xl mx-auto">
                {{ setting('home.cta_subtitle', 'Join thousands of drivers already earning on their own terms. Sign up today and deliver your first parcel tomorrow.') }}
            </p>
            <a href="/pricing" class="group inline-flex items-center gap-2 px-10 py-4 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-full transition-all shadow-2xl shadow-emerald-500/30 hover:shadow-emerald-500/50 text-sm uppercase tracking-wider">
                Join Now
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </section>

    {{-- Contact Section --}}
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 fade-up">
                <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold uppercase tracking-wider mb-4">Contact</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">We're Here to Help</h2>
                <p class="text-slate-500 max-w-lg mx-auto">Have questions about our services or need support? Reach out through any of the channels below.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 fade-up stagger-children">
                {{-- Email Card --}}
                <div class="group bg-white rounded-2xl p-8 shadow-lg shadow-slate-200/50 border border-slate-100 text-center hover:-translate-y-2 hover:shadow-xl hover:border-emerald-200 transition-all duration-300">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 flex items-center justify-center mx-auto mb-5 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-emerald-500/20 transition-all duration-300">
                        <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Email Us</h3>
                    <p class="text-slate-500 text-sm mb-4">Drop us a line anytime and we'll get back to you promptly.</p>
                    <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" class="text-emerald-500 font-semibold text-sm hover:text-emerald-600 transition-colors">{{ setting('company.email', 'info@clickcourier.co.uk') }}</a>
                </div>

                {{-- Location Card --}}
                <div class="group bg-white rounded-2xl p-8 shadow-lg shadow-slate-200/50 border border-slate-100 text-center hover:-translate-y-2 hover:shadow-xl hover:border-emerald-200 transition-all duration-300">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 flex items-center justify-center mx-auto mb-5 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-emerald-500/20 transition-all duration-300">
                        <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Our Coverage</h3>
                    <p class="text-slate-500 text-sm mb-4">We operate across the entire United Kingdom with nationwide reach.</p>
                    <span class="text-emerald-500 font-semibold text-sm">United Kingdom - Nationwide</span>
                </div>

                {{-- Support Card --}}
                <div class="group bg-white rounded-2xl p-8 shadow-lg shadow-slate-200/50 border border-slate-100 text-center hover:-translate-y-2 hover:shadow-xl hover:border-emerald-200 transition-all duration-300">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 flex items-center justify-center mx-auto mb-5 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-emerald-500/20 transition-all duration-300">
                        <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">24/7 Support</h3>
                    <p class="text-slate-500 text-sm mb-4">Our support team is available around the clock to assist you.</p>
                    <span class="text-emerald-500 font-semibold text-sm">Always Available</span>
                </div>
            </div>

            {{-- CTA to Contact Page --}}
            <div class="text-center mt-12 fade-up">
                <a href="/contact" class="group inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-full transition-all shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 text-xs uppercase tracking-wider">
                    Send Us a Message
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>

@endsection