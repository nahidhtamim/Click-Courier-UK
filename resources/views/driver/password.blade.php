@extends('layouts.driver')

@section('title', 'Change Password - Click Courier UK')

@section('driver-content')

    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Change Password</h1>
        <p class="text-sm text-slate-500">Keep your account secure by updating your password regularly.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 max-w-lg">
        <form action="{{ route('password.change.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Current Password *</label>
                <input type="password" name="current_password" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                @error('current_password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">New Password *</label>
                <input type="password" name="password" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                       placeholder="Minimum 8 characters">
                @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-500 mb-2 uppercase tracking-wider">Confirm New Password *</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
            </div>

            <button type="submit" class="px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-xl transition-colors">
                Update Password
            </button>
        </form>
    </div>

@endsection
