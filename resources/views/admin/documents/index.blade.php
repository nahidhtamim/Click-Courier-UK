@extends('layouts.admin')

@section('title', 'Documents')
@section('page-title', 'Driver Documents')

@section('content')

    {{-- Filters --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
        <form action="{{ route('admin.documents.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-slate-500 mb-2">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Driver name or email..."
                       class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-2">Status</label>
                <select name="status" class="border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    <option value="">All</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-2">Verified</label>
                <select name="verified" class="border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    <option value="">All</option>
                    <option value="yes" {{ request('verified') === 'yes' ? 'selected' : '' }}>Verified</option>
                    <option value="no" {{ request('verified') === 'no' ? 'selected' : '' }}>Not Verified</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800 transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'verified']))
                <a href="{{ route('admin.documents.index') }}" class="px-4 py-2.5 text-sm text-slate-500 hover:text-slate-700 transition-colors">Clear</a>
            @endif
            <a href="{{ route('admin.documents.export', request()->query()) }}" class="ml-auto px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-lg transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download ZIP
            </a>
        </form>
    </div>

    {{-- Folder Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($drivers as $driver)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                @php
                    $docCount = collect(['driving_licence_front', 'driving_licence_back', 'insurance_document'])->filter(fn($f) => $driver->$f)->count();
                @endphp

                {{-- Folder Header (clickable to toggle) --}}
                <button type="button" onclick="this.closest('.bg-white').querySelector('[data-folder-body]').classList.toggle('hidden'); this.querySelector('[data-chevron]').classList.toggle('rotate-90')"
                        class="w-full px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center gap-3 text-left hover:bg-slate-100 transition-colors cursor-pointer">
                    <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-900 truncate">{{ $driver->first_name }} {{ $driver->last_name }}</p>
                        <p class="text-[10px] text-slate-400 truncate">{{ $driver->email }} &middot; {{ $docCount }}/3 documents</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if($driver->documents_verified)
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">Verified</span>
                        @endif
                        @if($driver->status === 'pending')
                            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-600 text-[10px] font-bold">Pending</span>
                        @elseif($driver->status === 'approved')
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">Approved</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full bg-red-50 text-red-600 text-[10px] font-bold">Rejected</span>
                        @endif
                        <svg data-chevron class="w-4 h-4 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </button>

                {{-- Collapsible Body (hidden by default) --}}
                <div data-folder-body class="hidden">
                    {{-- Documents List --}}
                    <div class="p-4 space-y-2">
                        @foreach(['driving_licence_front' => 'Driving Licence (Front)', 'driving_licence_back' => 'Driving Licence (Back)', 'insurance_document' => 'Insurance Document'] as $field => $label)
                            <div class="flex items-center gap-3 p-3 rounded-lg {{ $driver->$field ? 'bg-slate-50 hover:bg-slate-100' : 'bg-slate-50/50' }} transition-colors">
                                @if($driver->$field)
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-medium text-slate-700 truncate">{{ $label }}</p>
                                        <p class="text-[10px] text-slate-400">.{{ pathinfo($driver->$field, PATHINFO_EXTENSION) }}</p>
                                    </div>
                                    <a href="{{ route('admin.drivers.document', [$driver, $field]) }}" target="_blank"
                                       class="text-xs text-emerald-500 hover:text-emerald-600 font-medium shrink-0">
                                        View
                                    </a>
                                @else
                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <p class="text-xs text-slate-400 flex-1">{{ $label }}</p>
                                    <span class="text-[10px] text-slate-300">Missing</span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    {{-- Footer --}}
                    <div class="px-4 py-3 border-t border-slate-100 flex items-center justify-end">
                        <a href="{{ route('admin.drivers.show', $driver) }}" class="text-xs text-emerald-500 hover:text-emerald-600 font-medium">
                            View Driver
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 shadow-sm p-12 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                <p class="text-sm text-slate-400">No documents found.</p>
            </div>
        @endforelse
    </div>

    @if($drivers->hasPages())
        <div class="mt-6">
            {{ $drivers->withQueryString()->links() }}
        </div>
    @endif

@endsection
