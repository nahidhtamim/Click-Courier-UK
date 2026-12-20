@extends('layouts.driver')

@section('title', 'Dashboard - Click Courier UK')

@section('driver-content')

    {{-- Welcome Card --}}
    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-8 sm:p-10 text-white mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/3 -translate-x-1/4"></div>
        <div class="relative">
            <h1 class="text-2xl sm:text-3xl font-extrabold mb-3">Welcome, {{ $user->first_name }}!</h1>
            <p class="text-emerald-100 text-sm sm:text-base leading-relaxed max-w-lg">
                Thank you for trusting us with your courier career. A representative from our admin team will contact you soon for the next steps.
            </p>
        </div>
    </div>

    {{-- Status Banner --}}
    @if($user->status === 'pending')
        <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 mb-8">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-amber-800 mb-1">Account Under Review</h4>
                    <p class="text-sm text-amber-700">Your documents are being verified by our team. You'll receive an email once your account is approved.</p>
                </div>
            </div>
        </div>
    @elseif($user->status === 'approved')
        <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 mb-8">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-emerald-800 mb-1">Account Approved</h4>
                    <p class="text-sm text-emerald-700">Your account has been approved. You're all set to start delivering!</p>
                </div>
            </div>
        </div>
    @elseif($user->status === 'rejected')
        <div class="p-5 rounded-2xl bg-red-50 border border-red-200 mb-8">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-red-800 mb-1">Account Rejected</h4>
                    <p class="text-sm text-red-700">Unfortunately, your account application was not approved. Your subscription has been cancelled.@if($user->subscriptions()->whereNotNull('stripe_payment_intent_id')->exists()) A refund to your original payment method has been initiated.@endif</p>
                    @if($user->rejection_reason)
                        <p class="text-sm text-red-600 mt-2"><strong>Reason:</strong> {{ $user->rejection_reason }}</p>
                    @endif
                    @if($user->rejected_at)
                        <p class="text-xs text-red-500 mt-2">Rejected on {{ $user->rejected_at->format('d M Y, H:i') }}</p>
                    @endif
                    <p class="text-sm text-red-700 mt-3">If you believe this is a mistake, please contact us at <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" class="underline font-medium">{{ setting('company.email', 'info@clickcourier.co.uk') }}</a>.</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Quick Overview Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        {{-- Account Status --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Account</h3>
            </div>
            <div class="space-y-2">
                <p class="text-xs text-slate-400">Status</p>
                @if($user->status === 'approved')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Approved
                    </span>
                @elseif($user->status === 'pending')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Rejected
                    </span>
                @endif
            </div>
            <a href="{{ route('profile') }}" class="mt-4 inline-flex items-center gap-1 text-xs text-emerald-500 hover:text-emerald-600 font-medium">
                View Profile
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        {{-- Subscription --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Subscription</h3>
            </div>
            @if($subscription)
                <p class="text-sm font-bold text-slate-900">{{ $subscription->plan_name }}</p>
                <p class="text-xs text-slate-400 mt-1">Expires {{ $subscription->ends_at?->format('d M Y') ?? 'N/A' }}</p>
            @else
                <p class="text-sm text-slate-400">No active subscription</p>
            @endif
            <a href="{{ route('subscription') }}" class="mt-4 inline-flex items-center gap-1 text-xs text-emerald-500 hover:text-emerald-600 font-medium">
                Manage
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        {{-- Documents --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Documents</h3>
            </div>
            @php
                $uploaded = collect(['driving_licence_front', 'driving_licence_back', 'insurance_document'])->filter(fn($f) => $user->$f)->count();
            @endphp
            <p class="text-sm font-bold text-slate-900">{{ $uploaded }} / 3 Uploaded</p>
            <p class="text-xs text-slate-400 mt-1">{{ $uploaded === 3 ? 'All documents submitted' : 'Some documents missing' }}</p>
            <a href="{{ route('profile') }}" class="mt-4 inline-flex items-center gap-1 text-xs text-emerald-500 hover:text-emerald-600 font-medium">
                View Details
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

@endsection
