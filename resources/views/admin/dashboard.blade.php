@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total_drivers'] }}</p>
                    <p class="text-xs text-slate-500 font-medium">Total Drivers</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900">{{ $stats['pending_approvals'] }}</p>
                    <p class="text-xs text-slate-500 font-medium">Pending Approvals</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900">{{ $stats['active_subscriptions'] }}</p>
                    <p class="text-xs text-slate-500 font-medium">Active Subscriptions</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-slate-900">&pound;{{ number_format($stats['total_revenue'], 2) }}</p>
                    <p class="text-xs text-slate-500 font-medium">Total Revenue</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Recent Drivers --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-sm">Recent Drivers</h3>
                <a href="{{ route('admin.drivers.index') }}" class="text-xs text-emerald-500 hover:text-emerald-600 font-medium">View All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentDrivers as $driver)
                    <a href="{{ route('admin.drivers.show', $driver) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 text-xs font-bold">
                            {{ strtoupper(substr($driver->first_name, 0, 1) . substr($driver->last_name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 truncate">{{ $driver->first_name }} {{ $driver->last_name }}</p>
                            <p class="text-xs text-slate-400">{{ $driver->created_at->diffForHumans() }}</p>
                        </div>
                        @if($driver->status === 'pending')
                            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-600 text-[10px] font-bold">Pending</span>
                        @elseif($driver->status === 'approved')
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">Approved</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full bg-red-50 text-red-600 text-[10px] font-bold">Rejected</span>
                        @endif
                    </a>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400">No drivers registered yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Recent Contact Messages --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-sm">Recent Messages</h3>
                <a href="{{ route('admin.contacts.index') }}" class="text-xs text-emerald-500 hover:text-emerald-600 font-medium">View All</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentContacts as $contact)
                    <a href="{{ route('admin.contacts.show', $contact) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg {{ $contact->is_read ? 'bg-slate-100' : 'bg-emerald-50' }} flex items-center justify-center">
                            <svg class="w-4 h-4 {{ $contact->is_read ? 'text-slate-400' : 'text-emerald-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 truncate">{{ $contact->first_name }} {{ $contact->last_name }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ $contact->email }}</p>
                        </div>
                        <p class="text-xs text-slate-400 shrink-0">{{ $contact->created_at->diffForHumans() }}</p>
                    </a>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400">No messages yet.</div>
                @endforelse
            </div>
        </div>
    </div>

@endsection
