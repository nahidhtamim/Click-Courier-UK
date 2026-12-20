<section class="py-24 md:py-32 bg-slate-50">
    <div class="max-w-xl mx-auto px-4 text-center">
        <p class="text-sm font-bold text-emerald-600 mb-3">Error {{ $code }}</p>
        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight mb-4">{{ $title }}</h1>
        <p class="text-slate-500 mb-8">{{ $text }}</p>
        <div class="flex flex-wrap justify-center gap-3">
            <a href="/" class="px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold rounded-full transition-colors">Go to home page</a>
            <a href="/contact" class="px-6 py-3 bg-white border border-slate-200 hover:border-slate-300 text-slate-700 text-sm font-semibold rounded-full transition-colors">Contact us</a>
        </div>
    </div>
</section>
