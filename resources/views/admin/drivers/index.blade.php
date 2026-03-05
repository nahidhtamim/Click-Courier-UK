@extends('layouts.admin')

@section('title', 'Drivers')
@section('page-title', 'Manage Drivers')

@php
    $currentSort = request('sort', 'created_at');
    $currentDir = request('dir', 'desc');
@endphp

@section('content')

    {{-- Top Bar --}}
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-500">{{ $drivers->total() }} driver{{ $drivers->total() !== 1 ? 's' : '' }}</span>
            @if(request()->hasAny(['search', 'status', 'verified']))
                <a href="{{ route('admin.drivers.index') }}" class="text-xs text-red-500 hover:text-red-600 font-medium inline-flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Clear filters
                </a>
            @endif
        </div>
        <a href="{{ route('admin.drivers.export', request()->query()) }}" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-lg transition-colors inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export CSV
        </a>
    </div>

    {{-- Drivers Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    {{-- Sort Row --}}
                    <tr class="border-b border-slate-200 bg-slate-50">
                        @php
                            $columns = [
                                'first_name' => 'Driver',
                                'phone' => 'Phone',
                                'status' => 'Status',
                                'documents_verified' => 'Docs',
                                'created_at' => 'Joined',
                            ];
                            $sortable = ['first_name', 'status', 'documents_verified', 'created_at'];
                        @endphp
                        @foreach($columns as $field => $label)
                            <th class="text-left px-6 py-3 text-xs font-bold text-slate-500 uppercase tracking-wider">
                                @if(in_array($field, $sortable))
                                    @php
                                        $isActive = $currentSort === $field;
                                        $nextDir = $isActive && $currentDir === 'asc' ? 'desc' : 'asc';
                                    @endphp
                                    <a href="{{ route('admin.drivers.index', array_merge(request()->query(), ['sort' => $field, 'dir' => $nextDir])) }}"
                                       class="inline-flex items-center gap-1.5 hover:text-emerald-500 transition-colors {{ $isActive ? 'text-emerald-500' : '' }}">
                                        {{ $label }}
                                        <span class="flex flex-col gap-0.5">
                                            <svg class="w-2.5 h-2.5 {{ $isActive && $currentDir === 'asc' ? 'text-emerald-500' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 10 5"><path d="M5 0l5 5H0z"/></svg>
                                            <svg class="w-2.5 h-2.5 {{ $isActive && $currentDir === 'desc' ? 'text-emerald-500' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 10 5"><path d="M5 5L0 0h10z"/></svg>
                                        </span>
                                    </a>
                                @else
                                    {{ $label }}
                                @endif
                            </th>
                        @endforeach
                        <th class="text-right px-6 py-3 text-xs font-bold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                    {{-- Filter Row --}}
                    <tr class="border-b border-slate-200 bg-slate-50/50">
                        <td class="px-6 py-2">
                            <input type="text" id="search-input" value="{{ request('search') }}" placeholder="Search name, email, phone..."
                                   class="w-full border border-slate-200 rounded-md px-3 py-1.5 text-xs focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 bg-white">
                        </td>
                        <td class="px-6 py-2"></td>
                        <td class="px-6 py-2">
                            <select id="status-filter" class="w-full border border-slate-200 rounded-md px-3 py-1.5 text-xs focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 bg-white">
                                <option value="">All</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </td>
                        <td class="px-6 py-2">
                            <select id="verified-filter" class="w-full border border-slate-200 rounded-md px-3 py-1.5 text-xs focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 bg-white">
                                <option value="">All</option>
                                <option value="yes" {{ request('verified') === 'yes' ? 'selected' : '' }}>Verified</option>
                                <option value="no" {{ request('verified') === 'no' ? 'selected' : '' }}>Unverified</option>
                            </select>
                        </td>
                        <td class="px-6 py-2"></td>
                        <td class="px-6 py-2"></td>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($drivers as $driver)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 text-xs font-bold">
                                        {{ strtoupper(substr($driver->first_name, 0, 1) . substr($driver->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-900">{{ $driver->first_name }} {{ $driver->last_name }}</p>
                                        <p class="text-xs text-slate-400">{{ $driver->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $driver->phone ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if($driver->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                                    </span>
                                @elseif($driver->status === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Approved
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-50 text-red-600 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Rejected
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($driver->documents_verified)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                                        Verified
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-xs font-bold">Unverified</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-400">{{ $driver->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.drivers.show', $driver) }}" class="text-xs text-emerald-500 hover:text-emerald-600 font-medium">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-400">No drivers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($drivers->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $drivers->withQueryString()->links() }}
            </div>
        @endif
    </div>

@endsection

@push('scripts')
<script>
    (function() {
        let searchTimeout;
        const searchInput = document.getElementById('search-input');
        const statusFilter = document.getElementById('status-filter');
        const verifiedFilter = document.getElementById('verified-filter');

        function applyFilters() {
            const params = new URLSearchParams(window.location.search);

            const search = searchInput.value.trim();
            if (search) params.set('search', search); else params.delete('search');

            const status = statusFilter.value;
            if (status) params.set('status', status); else params.delete('status');

            const verified = verifiedFilter.value;
            if (verified) params.set('verified', verified); else params.delete('verified');

            // Reset to page 1 when filtering
            params.delete('page');

            window.location.href = '{{ route("admin.drivers.index") }}' + (params.toString() ? '?' + params.toString() : '');
        }

        // Real-time search with debounce (400ms)
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(applyFilters, 400);
        });

        // Enter key for immediate search
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(searchTimeout);
                applyFilters();
            }
        });

        // Instant filter on dropdown change
        statusFilter.addEventListener('change', applyFilters);
        verifiedFilter.addEventListener('change', applyFilters);
    })();
</script>
@endpush
