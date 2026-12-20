@extends('layouts.driver')

@section('title', 'My Profile - Click Courier UK')

@section('driver-content')

    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-1">My Profile</h1>
        <p class="text-sm text-slate-500">Update your personal information.</p>
    </div>

    {{-- Profile Form --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 mb-8">
        <h3 class="text-sm font-bold text-slate-900 mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Personal Information
        </h3>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">First Name *</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    @error('first_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Last Name *</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    @error('last_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Phone</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                           placeholder="+44 ___-___-____">
                    @error('phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <button type="submit" class="px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-xl transition-colors">
                Save Changes
            </button>
        </form>
    </div>

    {{-- Documents Section --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <h3 class="text-sm font-bold text-slate-900 mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Uploaded Documents
            @if($user->documents_verified)
                <span class="ml-auto inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold uppercase">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Verified
                </span>
            @endif
        </h3>

        <form action="{{ route('profile.documents') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach(['driving_licence_front' => 'Driving Licence (Front)', 'driving_licence_back' => 'Driving Licence (Back)', 'insurance_document' => 'Insurance Details'] as $field => $label)
                    <div class="p-4 rounded-xl border {{ $user->$field ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-200 bg-slate-50' }}">
                        <div class="flex items-center gap-3 mb-3">
                            @if($user->$field)
                                <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            @else
                                <div class="w-8 h-8 rounded-lg bg-slate-200 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01"/></svg>
                                </div>
                            @endif
                            <div>
                                <p class="text-xs font-bold text-slate-700">{{ $label }}</p>
                                <p class="text-[10px] {{ $user->$field ? 'text-emerald-500' : 'text-slate-400' }}">
                                    {{ $user->$field ? 'Uploaded' : 'Not uploaded' }}
                                </p>
                                @if($user->$field)
                                    <a href="{{ route('profile.document', $field) }}" target="_blank" class="text-[10px] font-semibold text-emerald-600 hover:underline">View file</a>
                                @endif
                            </div>
                        </div>
                        <label class="block">
                            <span class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">{{ $user->$field ? 'Replace file' : 'Upload file' }}</span>
                            <input type="file" name="{{ $field }}" accept=".jpg,.jpeg,.png,.pdf"
                                   class="mt-1 block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-600 hover:file:bg-emerald-100 file:cursor-pointer">
                        </label>
                        @error($field) <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-between">
                <p class="text-xs text-slate-400">Accepted: JPG, PNG, PDF (max 5MB). Re-uploaded documents will need to be re-verified.</p>
                <button type="submit" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-xl transition-colors">
                    Upload Documents
                </button>
            </div>
        </form>
    </div>

    {{-- Delete Account --}}
    <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-8 mt-8">
        <h3 class="text-sm font-bold text-red-600 mb-2 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            Danger Zone
        </h3>
        <p class="text-xs text-slate-500 mb-6">Once your account is deleted, all of your data will be permanently removed. This action cannot be undone.</p>

        <form action="{{ route('account.destroy') }}" method="POST" id="delete-account-form">
            @csrf
            @method('DELETE')
            <div class="max-w-sm mb-4">
                <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Confirm your password</label>
                <input type="password" name="password" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500"
                       placeholder="Enter your password to confirm">
                @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <button type="button" onclick="confirmDelete()" class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white text-sm font-bold rounded-xl transition-colors">
                Delete My Account
            </button>
        </form>
    </div>

@endsection

@push('scripts')
<script>
    function confirmDelete() {
        if (confirm('Are you absolutely sure? This will permanently delete your account, subscriptions, and all uploaded documents. This cannot be undone.')) {
            document.getElementById('delete-account-form').submit();
        }
    }
</script>
@endpush
