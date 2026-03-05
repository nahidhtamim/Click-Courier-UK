@extends('layouts.app')

@section('title', 'About Us - Click Courier UK')

@section('content')

    {{-- Page Header --}}
    <section class="relative pt-32 pb-24 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1920&h=600&fit=crop" alt="Courier" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/95 via-slate-900/85 to-slate-900/70"></div>
        </div>
        <div class="absolute inset-0 dot-pattern opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass mb-6">
                    <span class="pulse-dot"></span>
                    <span class="text-emerald-400 text-sm font-medium">Who We Are</span>
                </div>
                <h1 class="text-5xl sm:text-6xl font-extrabold text-white tracking-tight mb-6">About Us</h1>
                <p class="text-lg text-slate-300 leading-relaxed max-w-xl">
                    {{ setting('about.hero_subtitle', 'Driving the future of UK courier services with transparency, technology, and trust.') }}
                </p>
                <div class="flex items-center gap-2 mt-8 text-sm">
                    <a href="/" class="text-slate-400 hover:text-emerald-400 transition-colors">Home</a>
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-emerald-400 font-medium">About Us</span>
                </div>
            </div>
        </div>
    </section>

    {{-- About Content --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                {{-- Image --}}
                <div class="fade-up relative">
                    <div class="absolute -top-4 -left-4 w-full h-full rounded-2xl border-2 border-emerald-200 -z-10"></div>
                    <div class="img-zoom rounded-2xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=700&h=500&fit=crop" alt="Click Courier Network" class="w-full h-[420px] object-cover">
                    </div>
                    <div class="absolute -bottom-5 -right-5 bg-white rounded-xl shadow-xl p-5 border border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-slate-900">9,000+</p>
                                <p class="text-xs text-slate-500">Daily Jobs Available</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Text --}}
                <div class="fade-up">
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold uppercase tracking-wider mb-4">Our Story</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">
                        A Platform Built<br>
                        <span class="text-gradient">For Drivers</span>
                    </h2>
                    <div class="text-slate-500 leading-relaxed mb-5">
                        {!! setting('about.story_paragraph_1', "ClickCourier.co.uk is more than just a courier network - we're a driver-powered logistics revolution. Born from the need to modernize and humanize the courier industry, we provide self-employed van and car drivers with instant access to parcel delivery jobs, daily payouts, and tools built around their freedom and growth.") !!}
                    </div>
                    <div class="text-slate-500 leading-relaxed mb-8">
                        {!! setting('about.story_paragraph_2', 'Our mission is simple: give couriers control. Through real-time job notifications, instant payment systems, self-invoicing features, and flexible subscription plans, drivers can finally work on their terms while enjoying stability and scale.') !!}
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach(['Real-time Notifications', 'Instant Payments', 'Self-Invoicing Tools', 'Flexible Plans'] as $item)
                        <div class="flex items-center gap-3 group">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0 group-hover:bg-emerald-500 group-hover:border-emerald-500 transition-colors">
                                <svg class="w-4 h-4 text-emerald-500 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-slate-700 font-medium text-sm">{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Mission & Vision --}}
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                {{-- Mission --}}
                <div class="fade-up">
                    <div class="relative rounded-2xl overflow-hidden h-64 mb-8 img-zoom">
                        <img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=700&h=300&fit=crop" alt="Our Mission" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-5">
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white text-xs font-semibold uppercase tracking-wider">
                                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Mission
                            </span>
                        </div>
                    </div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4 tracking-tight">Our Mission</h2>
                    <div class="text-slate-500 leading-relaxed mb-8">
                        {!! setting('about.mission_text', 'To empower self-employed courier drivers across the UK by providing instant access to delivery opportunities, real-time payments, and cutting-edge logistics tools - so they can grow on their own terms, with full support and transparency.') !!}
                    </div>
                    <div class="space-y-5">
                        @php
                            $missions = [
                                ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Instant Access', 'desc' => 'Immediate access to delivery opportunities across the UK, 24 hours a day, 7 days a week.'],
                                ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1', 'title' => 'Real-Time Payments', 'desc' => 'No more waiting for your money. Get paid the same day for every parcel you deliver.'],
                                ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Full Transparency', 'desc' => 'No hidden fees, no surprises. Every rate, every charge, completely transparent.'],
                            ];
                        @endphp
                        @foreach($missions as $i => $item)
                        <div class="flex gap-4 group">
                            <div class="shrink-0">
                                <span class="text-2xl font-extrabold text-emerald-500/20">0{{ $i + 1 }}</span>
                            </div>
                            <div class="pt-0.5 border-l-2 border-slate-100 pl-4 group-hover:border-emerald-300 transition-colors">
                                <h4 class="font-bold text-slate-900 mb-1">{{ $item['title'] }}</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                {{-- Vision --}}
                <div class="fade-up">
                    <div class="relative rounded-2xl overflow-hidden h-64 mb-8 img-zoom">
                        <img src="https://images.unsplash.com/photo-1580674285054-bed31e145f59?w=700&h=300&fit=crop" alt="Our Vision" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-5">
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white text-xs font-semibold uppercase tracking-wider">
                                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Vision
                            </span>
                        </div>
                    </div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4 tracking-tight">Our Vision</h2>
                    <div class="text-slate-500 leading-relaxed mb-8">
                        {!! setting('about.vision_text', "To become the UK's most trusted and dynamic courier network - where drivers, businesses, and technology come together to redefine how parcels move, people earn, and logistics thrive 24/7.") !!}
                    </div>
                    <div class="text-slate-500 leading-relaxed mb-8">
                        {!! setting('about.vision_paragraph_2', "We're launching a dedicated mobile app to streamline the entire experience, from onboarding to cashout, while maintaining our commitment to fairness, transparency, and innovation. At ClickCourier, we're not just moving parcels - we deliver independence, opportunity, and a better way forward for the UK courier community.") !!}
                    </div>
                    {{-- Values cards --}}
                    <div class="grid grid-cols-2 gap-3">
                        @foreach([
                            ['icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'label' => 'Driver First'],
                            ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label' => 'Trust & Safety'],
                            ['icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6', 'label' => 'Growth Focused'],
                            ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'UK Wide'],
                        ] as $val)
                        <div class="flex items-center gap-3 bg-white rounded-xl p-4 border border-slate-100 shadow-sm hover:shadow-md hover:border-emerald-200 transition-all">
                            <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $val['icon'] }}"/></svg>
                            </div>
                            <span class="text-sm font-semibold text-slate-700">{{ $val['label'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="relative py-20 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-900"></div>
        <div class="absolute inset-0 dot-pattern"></div>
        <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 stagger-children">
                @foreach([
                    ['val' => '9K+', 'label' => 'Daily Jobs', 'color' => 'emerald'],
                    ['val' => '24/7', 'label' => 'Always Available', 'color' => 'teal'],
                    ['val' => '100%', 'label' => 'Transparent', 'color' => 'emerald'],
                    ['val' => '£0', 'label' => 'Hidden Fees', 'color' => 'teal'],
                ] as $stat)
                <div class="text-center group">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl glass mb-4 group-hover:scale-110 transition-transform">
                        <span class="text-3xl sm:text-4xl font-extrabold text-white">{{ $stat['val'] }}</span>
                    </div>
                    <p class="text-slate-400 text-sm font-medium">{{ $stat['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-24 bg-white">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8 fade-up">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold uppercase tracking-wider mb-4">Join Us</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">Join the Click Courier Family</h2>
            <p class="text-lg text-slate-500 mb-10 max-w-2xl mx-auto">
                Whether you're a new driver or a seasoned veteran, there's a place for you on our platform. Start earning on your own terms today.
            </p>
            <a href="/pricing" class="group inline-flex items-center gap-2 px-10 py-4 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-full transition-all shadow-xl shadow-emerald-500/20 hover:shadow-emerald-500/40 text-sm uppercase tracking-wider">
                Get Started Today
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </section>

@endsection