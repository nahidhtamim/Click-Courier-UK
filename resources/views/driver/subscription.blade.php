@extends('layouts.driver')

@section('title', 'Subscription - Click Courier UK')

@section('driver-content')

    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Subscription</h1>
        <p class="text-sm text-slate-500">Manage your plan and view payment history.</p>
    </div>

    {{-- Active Subscription --}}
    @if($activeSubscription)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 mb-8">
            <div class="flex items-start justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $activeSubscription->plan_name }}</h3>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">Active</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 mb-6">
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Amount Paid</p>
                    <p class="text-sm font-bold text-slate-900">&pound;{{ number_format($activeSubscription->amount_paid, 2) }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Start Date</p>
                    <p class="text-sm font-bold text-slate-900">{{ $activeSubscription->starts_at?->format('d M Y') ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">End Date</p>
                    <p class="text-sm font-bold text-slate-900">{{ $activeSubscription->ends_at?->format('d M Y') ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Auto Renew</p>
                    <p class="text-sm font-bold text-slate-900">{{ $activeSubscription->auto_renew ? 'Yes' : 'No' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('subscription.invoice', $activeSubscription) }}" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-colors inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Download Invoice
                </a>
                <form action="{{ route('subscription.cancel', $activeSubscription) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your subscription? This cannot be undone.')">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="px-5 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-xl transition-colors">
                        Cancel Subscription
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Available Plans (only if no active subscription) --}}
    @if(!$activeSubscription)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 mb-8">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Choose a Plan</h3>
            <p class="text-xs text-slate-400 mb-6">You don't have an active subscription. Select a plan to get started.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($plans as $plan)
                    <div class="rounded-xl border-2 {{ $plan->is_popular ? 'border-emerald-500' : 'border-slate-200' }} p-6 relative">
                        @if($plan->is_popular)
                            <span class="absolute -top-3 left-6 inline-flex items-center gap-1 px-3 py-0.5 rounded-full bg-emerald-500 text-white text-[10px] font-bold uppercase">Popular</span>
                        @endif
                        <h4 class="text-sm font-bold text-slate-900 mb-1">{{ $plan->name }}</h4>
                        <p class="text-xs text-slate-400 italic mb-4">"{{ $plan->tagline }}"</p>
                        <div class="flex items-baseline gap-1 mb-4">
                            <span class="text-xs font-bold text-emerald-500">&pound;</span>
                            <span class="text-3xl font-extrabold text-slate-900">{{ number_format($plan->price, 2) }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-4">{{ $plan->duration_months }} months</p>
                        <ul class="space-y-2 mb-6">
                            @foreach($plan->features as $feature)
                                <li class="flex items-center gap-2 text-xs text-slate-600">
                                    <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                        <form action="{{ route('subscription.buy') }}" method="POST">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button type="submit" class="w-full py-3 {{ $plan->is_popular ? 'bg-emerald-500 hover:bg-emerald-600 text-white' : 'bg-slate-900 hover:bg-slate-800 text-white' }} text-xs font-bold rounded-xl transition-colors uppercase tracking-wider">
                                Subscribe Now
                            </button>
                        </form>
                        <p class="text-center text-[10px] text-slate-400 mt-2">Then &pound;{{ number_format($plan->renewal_price, 2) }}/month</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Payment History --}}
    @if($subscriptions->count() > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Payment History</h3>
            </div>
            <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="text-left px-8 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Plan</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Amount</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Period</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-right px-8 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Invoice</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($subscriptions as $sub)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-8 py-4 text-sm font-medium text-slate-900">{{ $sub->plan_name }}</td>
                            <td class="px-4 py-4 text-sm text-slate-600">&pound;{{ number_format($sub->amount_paid, 2) }}</td>
                            <td class="px-4 py-4 text-xs text-slate-500">
                                {{ $sub->starts_at?->format('d M Y') ?? 'N/A' }} - {{ $sub->ends_at?->format('d M Y') ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-4">
                                @if($sub->status === 'active')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">Active</span>
                                @elseif($sub->status === 'cancelled')
                                    <span class="px-2 py-0.5 rounded-full bg-red-50 text-red-600 text-[10px] font-bold">Cancelled</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">{{ ucfirst($sub->status) }}</span>
                                @endif
                            </td>
                            <td class="px-8 py-4 text-right">
                                <a href="{{ route('subscription.invoice', $sub) }}" class="text-xs text-emerald-500 hover:text-emerald-600 font-medium inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3"/></svg>
                                    Invoice
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    @endif

@endsection
