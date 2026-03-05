@extends('layouts.driver')

@section('title', 'Setup Two-Factor Authentication - Click Courier UK')

@section('driver-content')

    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Setup Two-Factor Authentication</h1>
        <p class="text-sm text-slate-500">Scan the QR code below with your authenticator app.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 max-w-lg">
        <div class="mb-6">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Step 1: Scan QR Code</h3>
            <p class="text-xs text-slate-400 mb-4">Use an authenticator app like Google Authenticator, Authy, or 1Password to scan this QR code.</p>

            <div class="bg-white border-2 border-slate-200 rounded-xl p-6 flex justify-center">
                <img src="https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl={{ urlencode($qrCodeUrl) }}" alt="QR Code" class="w-48 h-48">
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Step 2: Manual Entry Code</h3>
            <p class="text-xs text-slate-400 mb-2">If you can't scan the QR code, enter this key manually:</p>
            <div class="bg-slate-50 rounded-lg px-4 py-3 font-mono text-sm text-slate-700 tracking-wider select-all">
                {{ $secret }}
            </div>
        </div>

        <div>
            <h3 class="text-sm font-bold text-slate-900 mb-2">Step 3: Verify</h3>
            <p class="text-xs text-slate-400 mb-4">Enter the 6-digit code from your authenticator app to confirm setup.</p>

            <form action="{{ route('two-factor.confirm') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <input type="text" name="code" required autofocus autocomplete="one-time-code" inputmode="numeric" maxlength="6"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-center font-mono tracking-[0.5em] focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                           placeholder="000000">
                    @error('code') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold rounded-xl transition-colors uppercase tracking-wider">
                    Verify & Enable 2FA
                </button>
            </form>
        </div>
    </div>

@endsection
