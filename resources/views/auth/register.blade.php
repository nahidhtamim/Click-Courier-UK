@extends('layouts.app')

@section('title', 'Register - Click Courier UK')

@section('content')

    {{-- Page Header --}}
    <section class="relative pt-32 pb-24 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1519003722824-194d4455a60c?w=1920&h=600&fit=crop" alt="Register" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/95 via-slate-900/85 to-slate-900/70"></div>
        </div>
        <div class="absolute inset-0 dot-pattern opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full glass mb-6">
                    <span class="pulse-dot"></span>
                    <span class="text-emerald-400 text-sm font-medium">Join Our Network</span>
                </div>
                <h1 class="text-5xl sm:text-6xl font-extrabold text-white tracking-tight mb-6">Register</h1>
                <p class="text-lg text-slate-300 leading-relaxed max-w-xl">
                    Create your driver account, choose a plan, and start delivering today.
                </p>
                <div class="flex items-center gap-2 mt-8 text-sm">
                    <a href="/" class="text-slate-400 hover:text-emerald-400 transition-colors">Home</a>
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-emerald-400 font-medium">Register</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Registration Form --}}
    <section class="py-24 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-8 sm:p-10 shadow-lg shadow-slate-200/50 border border-slate-100 fade-up">

                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </div>
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    {{-- Account Details --}}
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-500 text-sm font-bold">1</span>
                            Account Details
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">First Name *</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" required
                                       class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300"
                                       placeholder="John">
                                @error('first_name')
                                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Last Name *</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}" required
                                       class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300"
                                       placeholder="Smith">
                                @error('last_name')
                                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Email *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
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
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Phone</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                       class="w-full border-b-2 border-slate-200 pb-3 text-sm text-slate-800 bg-transparent modern-input focus:outline-none placeholder-slate-300"
                                       placeholder="+44 ___-___-____">
                            </div>
                        </div>
                    </div>

                    <div class="h-px bg-slate-100"></div>

                    {{-- Document Uploads --}}
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-500 text-sm font-bold">2</span>
                            Upload Documents
                        </h3>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-medium text-slate-500 mb-3 uppercase tracking-wider">Driving Licence (Front) *</label>
                                    <label class="group flex flex-col items-center justify-center w-full h-36 rounded-xl border-2 border-dashed border-slate-200 hover:border-emerald-400 bg-slate-50 hover:bg-emerald-50/50 cursor-pointer transition-all">
                                        <svg class="w-8 h-8 text-slate-300 group-hover:text-emerald-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-xs text-slate-400 group-hover:text-emerald-500 font-medium">Click to upload</span>
                                        <span class="text-[10px] text-slate-300 mt-1">JPG, PNG or PDF (max 5MB)</span>
                                        <input type="file" name="driving_licence_front" class="hidden" accept=".jpg,.jpeg,.png,.pdf" required>
                                    </label>
                                    @error('driving_licence_front')
                                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-500 mb-3 uppercase tracking-wider">Driving Licence (Back) *</label>
                                    <label class="group flex flex-col items-center justify-center w-full h-36 rounded-xl border-2 border-dashed border-slate-200 hover:border-emerald-400 bg-slate-50 hover:bg-emerald-50/50 cursor-pointer transition-all">
                                        <svg class="w-8 h-8 text-slate-300 group-hover:text-emerald-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-xs text-slate-400 group-hover:text-emerald-500 font-medium">Click to upload</span>
                                        <span class="text-[10px] text-slate-300 mt-1">JPG, PNG or PDF (max 5MB)</span>
                                        <input type="file" name="driving_licence_back" class="hidden" accept=".jpg,.jpeg,.png,.pdf" required>
                                    </label>
                                    @error('driving_licence_back')
                                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-3 uppercase tracking-wider">Insurance Details *</label>
                                <label class="group flex flex-col items-center justify-center w-full h-36 rounded-xl border-2 border-dashed border-slate-200 hover:border-emerald-400 bg-slate-50 hover:bg-emerald-50/50 cursor-pointer transition-all">
                                    <svg class="w-8 h-8 text-slate-300 group-hover:text-emerald-400 mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span class="text-xs text-slate-400 group-hover:text-emerald-500 font-medium">Click to upload</span>
                                    <span class="text-[10px] text-slate-300 mt-1">JPG, PNG or PDF (max 5MB)</span>
                                    <input type="file" name="insurance_document" class="hidden" accept=".jpg,.jpeg,.png,.pdf" required>
                                </label>
                                @error('insurance_document')
                                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="h-px bg-slate-100"></div>

                    {{-- Plan Selection --}}
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-500 text-sm font-bold">3</span>
                            Choose Your Plan
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($plans as $plan)
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="plan_id" value="{{ $plan->id }}"
                                           class="peer hidden"
                                           {{ (old('plan_id') == $plan->id || ($selectedPlan === $plan->slug && !old('plan_id'))) ? 'checked' : '' }}>
                                    <div class="rounded-xl border-2 border-slate-200 p-6 transition-all
                                                peer-checked:border-emerald-500 peer-checked:bg-emerald-50/50 peer-checked:shadow-lg peer-checked:shadow-emerald-500/10
                                                hover:border-slate-300">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="text-sm font-bold text-slate-900">{{ $plan->name }}</span>
                                            @if($plan->is_popular)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500 text-white text-[10px] font-bold uppercase">
                                                    <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                                    Popular
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-400 italic mb-4">"{{ $plan->tagline }}"</p>
                                        <div class="flex items-baseline gap-1 mb-4">
                                            <span class="text-xs font-bold text-emerald-500">£</span>
                                            <span class="text-3xl font-extrabold text-slate-900">{{ number_format($plan->price, 2) }}</span>
                                        </div>
                                        <p class="text-xs text-slate-500 mb-3">{{ $plan->duration_months }} Months - Promo Launch</p>
                                        <ul class="space-y-2">
                                            @foreach($plan->features as $feature)
                                                <li class="flex items-center gap-2 text-xs text-slate-600">
                                                    <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                    {{ $feature }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="mt-4 pt-3 border-t border-slate-100">
                                            <p class="text-[10px] text-slate-400">Then £{{ number_format($plan->renewal_price, 2) }}/month • Cancel anytime</p>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('plan_id')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Auto Renew --}}
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <input type="checkbox" name="auto_renew" value="1" id="auto_renew"
                               class="w-5 h-5 rounded border-slate-300 text-emerald-500 focus:ring-emerald-500"
                               {{ old('auto_renew') ? 'checked' : '' }}>
                        <label for="auto_renew" class="text-sm text-slate-600 cursor-pointer">
                            <span class="font-semibold text-slate-800">Automatically renew subscription</span>
                            <br><span class="text-xs text-slate-400">Your plan will auto-renew at the monthly rate after the initial period</span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="group w-full flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-bold rounded-full transition-all shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 text-sm uppercase tracking-wider">
                        Register & Pay
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>

                    <p class="text-center text-xs text-slate-500">
                        By registering, you agree to our <a href="/terms" target="_blank" class="text-emerald-500 hover:text-emerald-600 font-semibold">Terms &amp; Conditions</a> and confirm you have read our <a href="/privacy" target="_blank" class="text-emerald-500 hover:text-emerald-600 font-semibold">Privacy Policy</a>.
                    </p>
                    <p class="text-center text-xs text-slate-400">
                        You will be redirected to Stripe for secure payment. We accept all major cards, Google Pay, and Apple Pay.
                    </p>
                </form>

                <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-500">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-emerald-500 hover:text-emerald-600 font-semibold transition-colors">Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // Show filename when file is selected
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const label = this.closest('label');
            const nameSpan = label.querySelector('span:first-of-type');
            if (this.files.length > 0) {
                nameSpan.textContent = this.files[0].name;
                nameSpan.classList.add('text-emerald-600');
                label.classList.add('border-emerald-400', 'bg-emerald-50/50');
                label.classList.remove('border-slate-200');
            }
        });
    });
</script>
@endpush
