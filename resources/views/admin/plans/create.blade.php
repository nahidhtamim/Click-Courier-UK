@extends('layouts.admin')

@section('title', 'Create Plan')
@section('page-title', 'Create Plan')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.plans.index') }}" class="text-sm text-slate-500 hover:text-emerald-500 transition-colors flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Plans
        </a>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8">
            <form action="{{ route('admin.plans.store') }}" method="POST" class="space-y-6">
                @csrf

                @include('admin.plans._form', ['plan' => new \App\Models\Plan()])

                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                    <button type="submit" class="px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-lg transition-colors uppercase tracking-wider">
                        Create Plan
                    </button>
                    <span class="text-xs text-slate-400">Plan will be synced to Stripe automatically</span>
                </div>
            </form>
        </div>
    </div>

@endsection
