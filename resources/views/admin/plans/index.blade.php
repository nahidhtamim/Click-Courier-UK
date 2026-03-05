@extends('layouts.admin')

@section('title', 'Plans')
@section('page-title', 'Manage Plans')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.plans.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create New Plan
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl">
        @foreach($plans as $plan)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <span class="text-lg font-bold text-slate-900">{{ $plan->name }}</span>
                        @if($plan->is_popular)
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">Popular</span>
                        @endif
                    </div>
                    <span class="px-2 py-0.5 rounded-full {{ $plan->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }} text-[10px] font-bold">
                        {{ $plan->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 italic mb-4">"{{ $plan->tagline }}"</p>
                <div class="space-y-2 text-sm text-slate-600 mb-4">
                    <p>Price: <span class="font-bold text-slate-900">&pound;{{ number_format($plan->price, 2) }}</span> / {{ $plan->duration_months }} months</p>
                    <p>Commission: <span class="font-bold text-slate-900">{{ $plan->commission_rate }}%</span></p>
                    <p>Renewal: <span class="font-bold text-slate-900">&pound;{{ number_format($plan->renewal_price, 2) }}/month</span></p>
                    <p>Subscriptions: <span class="font-bold text-slate-900">{{ $plan->subscriptions_count }}</span></p>
                </div>
                <div class="flex items-center gap-2 text-[10px] text-slate-400 mb-6">
                    @if($plan->stripe_product_id)
                        <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-500 font-bold">Stripe Synced</span>
                    @else
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-400 font-bold">No Stripe</span>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.plans.edit', $plan) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition-colors uppercase tracking-wider">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit
                    </a>
                    <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Delete this plan? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-lg transition-colors uppercase tracking-wider">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

@endsection
