@extends('layouts.app')

@section('title', 'Contact Us - Click Courier UK')

@section('content')

    {{-- Page Header --}}
    <section class="relative pt-32 pb-24 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1519003722824-194d4455a60c?w=1920&h=600&fit=crop" alt="Contact" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/95 via-slate-900/85 to-slate-900/70"></div>
        </div>
        <div class="absolute inset-0 dot-pattern opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass mb-6">
                    <span class="pulse-dot"></span>
                    <span class="text-emerald-400 text-sm font-medium">Reach Out</span>
                </div>
                <h1 class="text-5xl sm:text-6xl font-extrabold text-white tracking-tight mb-6">Contacts</h1>
                <p class="text-lg text-slate-300 leading-relaxed max-w-xl">
                    {{ setting('contact.hero_subtitle', "Have a question or want to learn more? We'd love to hear from you.") }}
                </p>
                <div class="flex items-center gap-2 mt-8 text-sm">
                    <a href="/" class="text-slate-400 hover:text-emerald-400 transition-colors">Home</a>
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-emerald-400 font-medium">Contacts</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact Section --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section header --}}
            <div class="mb-16 fade-up">
                <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-semibold uppercase tracking-wider mb-4">Contact</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">Have a Question?</h2>
                <p class="text-slate-500 max-w-lg">Please let us know if you have a question, want to leave a comment, or are interested in joining our growing network of couriers.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 fade-up">
                {{-- Contact Form (3 cols) --}}
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl p-8 sm:p-10 shadow-lg shadow-slate-200/50 border border-slate-100">
                        @if(session('success'))
                            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="/contact" method="POST" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">First Name *</label>
                                    <input type="text" name="first_name" value="{{ old('first_name') }}" aria-label="First Name" required class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300" placeholder="John">
                                    @error('first_name') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Last Name *</label>
                                    <input type="text" name="last_name" value="{{ old('last_name') }}" aria-label="Last Name" required class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300" placeholder="Doe">
                                    @error('last_name') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Email *</label>
                                    <input type="email" name="email" value="{{ old('email') }}" aria-label="Email" required class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300" placeholder="john@example.com">
                                    @error('email') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Phone</label>
                                    <input type="tel" name="phone" value="{{ old('phone') }}" aria-label="Phone" class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300" placeholder="+44 ___-___-____">
                                    @error('phone') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Message</label>
                                <textarea name="message" rows="4" class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none resize-none placeholder-slate-300" aria-label="Message" placeholder="How can we help you?">{{ old('message') }}</textarea>
                                @error('message') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="group inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-full transition-all shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 text-xs uppercase tracking-wider">
                                Send Message
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Contact Info + Map (2 cols) --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-100 overflow-hidden h-full flex flex-col">
                        {{-- Map --}}
                        <div class="w-full flex-1 min-h-[240px] bg-slate-200">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d9932168.25!2d-8.163!3d54.154!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x25a3b1142c791a9%3A0xc4f8a0433288257a!2sUnited%20Kingdom!5e0!3m2!1sen!2s!4v1"
                                width="100%"
                                height="100%"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="w-full h-full">
                            </iframe>
                        </div>
                        {{-- Info items --}}
                        <div class="p-6 sm:p-8 flex-1 flex flex-col justify-center space-y-6">
                            <div class="flex items-center gap-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Email</p>
                                    <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" class="text-sm font-semibold text-slate-800 hover:text-emerald-500 transition-colors">{{ setting('company.email', 'info@clickcourier.co.uk') }}</a>
                                </div>
                            </div>
                            <div class="h-px bg-slate-100"></div>
                            <div class="flex items-center gap-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Location</p>
                                    <p class="text-sm font-semibold text-slate-800">{{ setting('company.address', 'United Kingdom') }}</p>
                                </div>
                            </div>
                            <div class="h-px bg-slate-100"></div>
                            <div class="flex items-center gap-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Support</p>
                                    <p class="text-sm font-semibold text-slate-800">{{ setting('company.office_hours', '24/7 Available') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection