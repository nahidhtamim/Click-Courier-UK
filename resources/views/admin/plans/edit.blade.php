@extends('layouts.admin')

@section('title', 'Edit Plan')
@section('page-title', 'Edit Plan')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.plans.index') }}" class="text-sm text-slate-500 hover:text-emerald-500 transition-colors flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Plans
        </a>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8">
            <form action="{{ route('admin.plans.update', $plan) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                @include('admin.plans._form', ['plan' => $plan])

                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                    <button type="submit" class="px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-lg transition-colors uppercase tracking-wider">
                        Update Plan
                    </button>
                    @if($plan->stripe_product_id)
                        <span class="text-xs text-slate-400">Changes will sync to Stripe automatically</span>
                    @endif
                </div>
            </form>
        </div>

        @if($plan->stripe_product_id || $plan->stripe_price_id)
            <div class="mt-6 bg-slate-50 rounded-xl border border-slate-200 p-6">
                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Stripe Info</h4>
                <div class="space-y-1 text-xs text-slate-500">
                    <p>Product ID: <span class="font-mono text-slate-400">{{ $plan->stripe_product_id ?? 'Not set' }}</span></p>
                    <p>Price ID: <span class="font-mono text-slate-400">{{ $plan->stripe_price_id ?? 'Not set' }}</span></p>
                </div>
            </div>
        @endif
    </div>

@endsection
