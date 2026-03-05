@extends('layouts.admin')

@section('title', 'Subscriptions')
@section('page-title', 'Manage Subscriptions')

@section('content')

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</p>
            <p class="text-xs text-slate-500 font-medium">Total</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <p class="text-2xl font-extrabold text-emerald-600">{{ $stats['active'] }}</p>
            <p class="text-xs text-slate-500 font-medium">Active</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <p class="text-2xl font-extrabold text-red-500">{{ $stats['cancelled'] }}</p>
            <p class="text-xs text-slate-500 font-medium">Cancelled</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <p class="text-2xl font-extrabold text-slate-900">&pound;{{ number_format($stats['revenue'], 2) }}</p>
            <p class="text-xs text-slate-500 font-medium">Total Revenue</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
        <form action="{{ route('admin.subscriptions.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-slate-500 mb-2">Search Driver</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or email..."
                       class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-2">Status</label>
                <select name="status" class="border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    <option value="">All</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-2">Plan</label>
                <select name="plan" class="border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    <option value="">All Plans</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ request('plan') == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800 transition-colors">Filter</button>
            @if(request()->hasAny(['search', 'status', 'plan']))
                <a href="{{ route('admin.subscriptions.index') }}" class="px-4 py-2.5 text-sm text-slate-500 hover:text-slate-700">Clear</a>
            @endif
        </form>
    </div>

    {{-- Subscriptions Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Driver</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Plan</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Amount</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Period</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-left px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Auto Renew</th>
                        <th class="text-right px-6 py-4 text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($subscriptions as $sub)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                @if($sub->user)
                                    <a href="{{ route('admin.drivers.show', $sub->user) }}" class="text-sm font-medium text-slate-900 hover:text-emerald-600">
                                        {{ $sub->user->first_name }} {{ $sub->user->last_name }}
                                    </a>
                                    <p class="text-xs text-slate-400">{{ $sub->user->email }}</p>
                                @else
                                    <span class="text-sm text-slate-400">Deleted User</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700 font-medium">{{ $sub->plan_name_snapshot ?? $sub->plan?->name ?? 'Unknown' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">&pound;{{ number_format($sub->amount_paid, 2) }}</td>
                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $sub->starts_at?->format('d M Y') ?? 'N/A' }}<br>{{ $sub->ends_at?->format('d M Y') ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($sub->status === 'active')
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">Active</span>
                                @elseif($sub->status === 'cancelled')
                                    <span class="px-2 py-0.5 rounded-full bg-red-50 text-red-600 text-[10px] font-bold">Cancelled</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">{{ ucfirst($sub->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">{{ $sub->auto_renew ? 'Yes' : 'No' }}</td>
                            <td class="px-6 py-4 text-right">
                                @if($sub->user)
                                    <a href="{{ route('admin.drivers.show', $sub->user) }}" class="text-xs text-emerald-500 hover:text-emerald-600 font-medium">View Driver</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">No subscriptions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subscriptions->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $subscriptions->withQueryString()->links() }}
            </div>
        @endif
    </div>

@endsection
