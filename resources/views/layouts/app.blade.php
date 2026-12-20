<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Click Courier UK - Instant pay on every parcel. Be your own boss with 24/7 access to delivery jobs.">
    <title>@yield('title', 'Click Courier UK')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body class="font-sans antialiased text-gray-700 bg-white">

    @include('partials.demo-banner')

    {{-- Top Utility Bar --}}
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between py-2.5">
            <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" class="flex items-center gap-2 text-slate-400 hover:text-emerald-400 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                {{ setting('company.email', 'info@clickcourier.co.uk') }}
            </a>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-1.5 text-slate-400 hover:text-emerald-400 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="hidden sm:inline">{{ Auth::user()->email }}</span>
                        <span class="sm:hidden">My Account</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-red-400 transition-colors text-xs">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-1.5 text-slate-400 hover:text-emerald-400 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="text-emerald-400 hover:text-emerald-300 transition-colors font-medium">Register</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav id="navbar" class="sticky top-0 z-50 transition-all duration-300 nav-glass border-b border-gray-100/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18">
                <a href="/" class="flex items-center gap-3 group">
                    @if(setting('company.logo'))
                        <img src="{{ asset('storage/' . setting('company.logo')) }}" alt="{{ setting('company.name', 'Click Courier UK') }}" class="h-10 w-auto object-contain">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:shadow-emerald-500/40 transition-shadow">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                    @endif
                    <span class="text-lg font-bold text-slate-800 tracking-tight">Click Courier <span class="text-emerald-600">UK</span></span>
                </a>
                {{-- Desktop menu --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="/" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->is('/') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Home</a>
                    <a href="/about" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->is('about') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">About Us</a>
                    <a href="/pricing" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->is('pricing') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Pricing Plans</a>
                    <a href="/contact" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->is('contact') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">Contacts</a>
                    <a href="/faqs" class="px-4 py-2 rounded-full text-sm font-medium transition-all {{ request()->is('faqs') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">FAQs</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="ml-4 px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white text-sm font-semibold rounded-full transition-all shadow-md shadow-emerald-500/20 hover:shadow-lg hover:shadow-emerald-500/30">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="ml-4 px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white text-sm font-semibold rounded-full transition-all shadow-md shadow-emerald-500/20 hover:shadow-lg hover:shadow-emerald-500/30">
                            Get Started
                        </a>
                    @endauth
                </div>
                {{-- Mobile menu button --}}
                <button id="mobile-menu-btn" aria-label="Toggle menu" class="md:hidden text-slate-700 p-2 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
        {{-- Mobile menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white/95 backdrop-blur-xl">
            <div class="px-4 py-4 space-y-1">
                <a href="/" class="block px-4 py-2.5 rounded-xl text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 font-medium transition">Home</a>
                <a href="/about" class="block px-4 py-2.5 rounded-xl text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 font-medium transition">About Us</a>
                <a href="/pricing" class="block px-4 py-2.5 rounded-xl text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 font-medium transition">Pricing Plans</a>
                <a href="/contact" class="block px-4 py-2.5 rounded-xl text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 font-medium transition">Contacts</a>
                <a href="/faqs" class="block px-4 py-2.5 rounded-xl text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 font-medium transition">FAQs</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block px-4 py-3 mt-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-center font-semibold rounded-xl">Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="block px-4 py-3 mt-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-center font-semibold rounded-xl">Get Started</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    <main class="overflow-x-clip">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                {{-- Brand --}}
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        @if(setting('company.logo'))
                            <img src="{{ asset('storage/' . setting('company.logo')) }}" alt="{{ setting('company.name', 'Click Courier UK') }}" class="h-10 w-auto object-contain">
                        @else
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                        @endif
                        <span class="text-lg font-bold text-white">{{ setting('company.name', 'Click Courier UK') }}</span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed mb-8">
                        {{ setting('footer.description', 'Empowering self-employed courier drivers across the UK with instant job access, same-day payouts, and freedom to work on your own terms.') }}
                    </p>
                    <div class="flex gap-3">
                        @if(setting('social.twitter_url'))
                        <a href="{{ setting('social.twitter_url') }}" target="_blank" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-emerald-500 flex items-center justify-center transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-500/20">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        @endif
                        @if(setting('social.facebook_url'))
                        <a href="{{ setting('social.facebook_url') }}" target="_blank" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-emerald-500 flex items-center justify-center transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-500/20">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm3 8h-1.35c-.538 0-.65.221-.65.778v1.222h2l-.209 2h-1.791v7h-3v-7h-2v-2h2v-2.308c0-1.769.931-2.692 3.029-2.692h1.971v3z"/></svg>
                        </a>
                        @endif
                        @if(setting('social.instagram_url'))
                        <a href="{{ setting('social.instagram_url') }}" target="_blank" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-emerald-500 flex items-center justify-center transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-500/20">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6 6 0 100 12 6 6 0 000-12zm0 9.9a3.9 3.9 0 110-7.8 3.9 3.9 0 010 7.8zm6.406-10.845a1.44 1.44 0 11-2.88 0 1.44 1.44 0 012.88 0z"/></svg>
                        </a>
                        @endif
                        @if(setting('social.linkedin_url'))
                        <a href="{{ setting('social.linkedin_url') }}" target="_blank" class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-emerald-500 flex items-center justify-center transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-500/20">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>
                {{-- Quick Links --}}
                <div>
                    <h3 class="text-white font-semibold mb-6 text-sm uppercase tracking-wider">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="/" class="text-slate-400 hover:text-emerald-400 text-sm transition-colors flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-slate-700 group-hover:bg-emerald-400 transition-colors"></span>Home</a></li>
                        <li><a href="/about" class="text-slate-400 hover:text-emerald-400 text-sm transition-colors flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-slate-700 group-hover:bg-emerald-400 transition-colors"></span>About Us</a></li>
                        <li><a href="/pricing" class="text-slate-400 hover:text-emerald-400 text-sm transition-colors flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-slate-700 group-hover:bg-emerald-400 transition-colors"></span>Pricing Plans</a></li>
                        <li><a href="/contact" class="text-slate-400 hover:text-emerald-400 text-sm transition-colors flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-slate-700 group-hover:bg-emerald-400 transition-colors"></span>Contacts</a></li>
                        <li><a href="/faqs" class="text-slate-400 hover:text-emerald-400 text-sm transition-colors flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-slate-700 group-hover:bg-emerald-400 transition-colors"></span>FAQs</a></li>
                    </ul>
                </div>
                {{-- Services --}}
                <div>
                    <h3 class="text-white font-semibold mb-6 text-sm uppercase tracking-wider">Services</h3>
                    <ul class="space-y-3">
                        <li><span class="text-slate-400 text-sm flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-slate-700"></span>Parcel Delivery Jobs</span></li>
                        <li><span class="text-slate-400 text-sm flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-slate-700"></span>Same-Day Payouts</span></li>
                        <li><span class="text-slate-400 text-sm flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-slate-700"></span>Self-Invoicing Tools</span></li>
                        <li><span class="text-slate-400 text-sm flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-slate-700"></span>Driver Mobile App</span></li>
                    </ul>
                </div>
                {{-- Contact --}}
                <div>
                    <h3 class="text-white font-semibold mb-6 text-sm uppercase tracking-wider">Get In Touch</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 mb-0.5">Email</p>
                                <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" class="text-slate-300 hover:text-emerald-400 text-sm transition-colors">{{ setting('company.email', 'info@clickcourier.co.uk') }}</a>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 mb-0.5">Location</p>
                                <span class="text-slate-300 text-sm">{{ setting('company.address', 'United Kingdom') }}</span>
                            </div>
                        </li>
                        @if(setting('company.phone'))
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 mb-0.5">Phone</p>
                                <a href="tel:{{ preg_replace('/[^+\d]/', '', setting('company.phone')) }}" class="text-slate-300 hover:text-emerald-400 text-sm transition-colors">{{ setting('company.phone') }}</a>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
            {{-- Divider --}}
            <div class="h-px bg-gradient-to-r from-transparent via-slate-700 to-transparent mb-8"></div>
            {{-- Bottom bar --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-slate-500 text-xs">&copy; {{ date('Y') }} {{ setting('company.copyright', 'Click Courier UK LTD') }}. All rights reserved.</p>
                <div class="flex gap-6 text-xs">
                    <a href="/privacy" class="text-slate-500 hover:text-emerald-400 transition-colors">Privacy Policy</a>
                    <a href="/terms" class="text-slate-500 hover:text-emerald-400 transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Back to top --}}
    <button id="back-to-top" aria-label="Back to top" class="fixed bottom-6 right-6 w-11 h-11 bg-gradient-to-br from-emerald-500 to-teal-600 text-white rounded-xl shadow-lg shadow-emerald-500/25 flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 z-50 hover:scale-110 hover:shadow-xl hover:shadow-emerald-500/30">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
    </button>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('nav-scrolled');
                navbar.classList.remove('nav-glass');
            } else {
                navbar.classList.remove('nav-scrolled');
                navbar.classList.add('nav-glass');
            }
        });

        // Back to top
        const backToTop = document.getElementById('back-to-top');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) {
                backToTop.classList.remove('opacity-0', 'pointer-events-none');
                backToTop.classList.add('opacity-100');
            } else {
                backToTop.classList.add('opacity-0', 'pointer-events-none');
                backToTop.classList.remove('opacity-100');
            }
        });
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Scroll-triggered animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.fade-up, .stagger-children').forEach(el => {
            observer.observe(el);
        });
    </script>
    {!! setting('integrations.tawkto_script', '') !!}
    @stack('scripts')
</body>
</html>