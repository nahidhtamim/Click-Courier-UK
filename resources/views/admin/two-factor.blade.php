@extends('layouts.admin')

@section('title', 'Two-Factor Authentication')
@section('page-title', 'Two-Factor Authentication')

@section('content')

    <div class="max-w-lg">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8">
            @if($enabled)
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">2FA is Enabled</h3>
                        <p class="text-xs text-slate-400">Your admin account is protected with two-factor authentication.</p>
                    </div>
                </div>

                <form action="{{ route('admin.two-factor.disable') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('DELETE')
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Enter Password to Disable *</label>
                        <input type="password" name="current_password" required
                            class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all outline-none">
                        @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-lg transition-colors"
                            onclick="return confirm('Are you sure you want to disable two-factor authentication?')">
                        Disable 2FA
                    </button>
                </form>
            @else
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">2FA is Not Enabled</h3>
                        <p class="text-xs text-slate-400">Enable two-factor authentication for additional security.</p>
                    </div>
                </div>

                <form action="{{ route('admin.two-factor.enable') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-lg transition-colors uppercase tracking-wider">
                        Enable 2FA
                    </button>
                </form>
            @endif
        </div>
    </div>

@endsection
