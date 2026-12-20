@extends('layouts.admin')

@section('title', 'Driver Details')
@section('page-title', 'Driver Details')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.drivers.index') }}" class="text-sm text-slate-500 hover:text-emerald-500 transition-colors flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Drivers
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Driver Info --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h3 class="font-bold text-slate-900 text-sm mb-6">Account Information</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-xs text-slate-400 mb-1">Name</p>
                    <p class="text-sm font-semibold text-slate-900">{{ $user->first_name }} {{ $user->last_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 mb-1">Email</p>
                    <p class="text-sm font-semibold text-slate-900">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 mb-1">Phone</p>
                    <p class="text-sm font-semibold text-slate-900">{{ $user->phone ?? 'Not provided' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 mb-1">Registered</p>
                    <p class="text-sm font-semibold text-slate-900">{{ $user->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 mb-1">Status</p>
                    @if($user->status === 'pending')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-bold">Pending</span>
                    @elseif($user->status === 'approved')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold">Approved</span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-50 text-red-600 text-xs font-bold">Rejected</span>
                    @endif
                </div>
            </div>

            @if($user->status === 'rejected' && $user->rejection_reason)
                <p class="mt-4 text-xs text-slate-500"><strong>Rejection reason:</strong> {{ $user->rejection_reason }}</p>
            @endif

            {{-- Actions --}}
            <div class="mt-8 pt-6 border-t border-slate-100 space-y-4">
                @if($user->status !== 'approved')
                    <form action="{{ route('admin.drivers.approve', $user) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-lg transition-colors uppercase tracking-wider">
                            Approve
                        </button>
                    </form>
                @endif
                @if($user->status !== 'rejected')
                    <form action="{{ route('admin.drivers.reject', $user) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to reject this driver? Their subscription will be cancelled and a refund will be initiated.')">
                        @csrf
                        <label for="reason" class="block text-xs text-slate-400 mb-1">Reason (sent to the driver)</label>
                        <textarea name="reason" id="reason" rows="2" maxlength="1000" placeholder="e.g. Your insurance document has expired."
                                  class="w-full mb-2 border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ old('reason') }}</textarea>
                        @error('reason') <p class="mb-2 text-xs text-red-500">{{ $message }}</p> @enderror
                        <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-xs font-bold rounded-lg transition-colors uppercase tracking-wider">
                            Reject & Refund
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Documents --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-slate-900 text-sm">Uploaded Documents</h3>
                @if($user->documents_verified)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Verified
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-600 text-[10px] font-bold">Unverified</span>
                @endif
            </div>
            <div class="space-y-4">
                @foreach(['driving_licence_front' => 'Driving Licence (Front)', 'driving_licence_back' => 'Driving Licence (Back)', 'insurance_document' => 'Insurance Details'] as $field => $label)
                    <div class="p-4 rounded-lg border border-slate-100 {{ $user->$field ? 'bg-white' : 'bg-slate-50' }}">
                        <p class="text-xs font-medium text-slate-500 mb-2">{{ $label }}</p>
                        @if($user->$field)
                            <a href="{{ route('admin.drivers.document', [$user, $field]) }}" target="_blank"
                               class="inline-flex items-center gap-2 text-sm text-emerald-500 hover:text-emerald-600 font-medium transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                View Document
                            </a>
                        @else
                            <p class="text-sm text-slate-400">Not uploaded</p>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Verify / Unverify --}}
            <div class="mt-6 pt-4 border-t border-slate-100">
                @if($user->documents_verified)
                    <div class="text-xs text-slate-400 mb-3">Verified on {{ $user->documents_verified_at?->format('d M Y, H:i') }}</div>
                    <form action="{{ route('admin.drivers.unverify', $user) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-lg transition-colors">
                            Remove Verification
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.drivers.verify', $user) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-lg transition-colors inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Verify All Documents
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Subscription --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <h3 class="font-bold text-slate-900 text-sm mb-6">Subscription</h3>
            @if($user->subscriptions->count() > 0)
                @foreach($user->subscriptions as $sub)
                    <div class="p-4 rounded-lg border border-slate-100 mb-3">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm font-bold text-slate-900">{{ $sub->plan_name }}</span>
                            @if($sub->status === 'active')
                                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold">Active</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">{{ ucfirst($sub->status) }}</span>
                            @endif
                        </div>
                        <div class="space-y-2 text-xs text-slate-500">
                            <p>Amount: <span class="font-semibold text-slate-700">&pound;{{ number_format($sub->amount_paid, 2) }}</span></p>
                            <p>Start: <span class="font-semibold text-slate-700">{{ $sub->starts_at?->format('d M Y') ?? 'N/A' }}</span></p>
                            <p>End: <span class="font-semibold text-slate-700">{{ $sub->ends_at?->format('d M Y') ?? 'N/A' }}</span></p>
                            <p>Auto Renew: <span class="font-semibold text-slate-700">{{ $sub->auto_renew ? 'Yes' : 'No' }}</span></p>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-sm text-slate-400">No subscriptions.</p>
            @endif
        </div>
    </div>

@endsection
