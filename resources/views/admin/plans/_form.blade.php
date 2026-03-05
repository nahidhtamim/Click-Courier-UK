{{-- Plan form fields (shared between create and edit) --}}

<div class="space-y-6">
    {{-- Name --}}
    <div>
        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Plan Name *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $plan->name ?? '') }}" required
            class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all outline-none"
            placeholder="e.g. Standard Plan">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Tagline --}}
    <div>
        <label for="tagline" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tagline *</label>
        <input type="text" name="tagline" id="tagline" value="{{ old('tagline', $plan->tagline ?? '') }}" required
            class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all outline-none"
            placeholder="e.g. Perfect for getting started">
        @error('tagline') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Price & Renewal Price --}}
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="price" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Price (&pound;) *</label>
            <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $plan->price ?? '') }}" required
                class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all outline-none"
                placeholder="79.99">
            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="renewal_price" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Renewal Price (&pound;) *</label>
            <input type="number" step="0.01" name="renewal_price" id="renewal_price" value="{{ old('renewal_price', $plan->renewal_price ?? '') }}" required
                class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all outline-none"
                placeholder="29.99">
            @error('renewal_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Duration & Commission --}}
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="duration_months" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Duration (months) *</label>
            <input type="number" name="duration_months" id="duration_months" value="{{ old('duration_months', $plan->duration_months ?? '') }}" required min="1"
                class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all outline-none"
                placeholder="12">
            @error('duration_months') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="commission_rate" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Commission Rate (%) *</label>
            <input type="number" step="0.01" name="commission_rate" id="commission_rate" value="{{ old('commission_rate', $plan->commission_rate ?? '') }}" required min="0" max="100"
                class="w-full px-4 py-3 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all outline-none"
                placeholder="10.00">
            @error('commission_rate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Features --}}
    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Features</label>
        <div id="features-container" class="space-y-2">
            @php
                $features = old('features', $plan->features ?? ['']);
                if (empty($features)) $features = [''];
            @endphp
            @foreach($features as $i => $feature)
                <div class="flex items-center gap-2 feature-row">
                    <input type="text" name="features[]" value="{{ $feature }}"
                        class="flex-1 px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all outline-none"
                        placeholder="e.g. Unlimited deliveries">
                    <button type="button" onclick="this.closest('.feature-row').remove()" class="p-2 text-slate-400 hover:text-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endforeach
        </div>
        <button type="button" onclick="addFeature()" class="mt-2 text-xs text-emerald-500 hover:text-emerald-600 font-medium flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Feature
        </button>
    </div>

    {{-- Toggles --}}
    <div class="flex items-center gap-6">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan->is_active ?? true) ? 'checked' : '' }}
                class="w-4 h-4 rounded border-slate-300 text-emerald-500 focus:ring-emerald-500">
            <span class="text-sm text-slate-700 font-medium">Active</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="hidden" name="is_popular" value="0">
            <input type="checkbox" name="is_popular" value="1" {{ old('is_popular', $plan->is_popular ?? false) ? 'checked' : '' }}
                class="w-4 h-4 rounded border-slate-300 text-emerald-500 focus:ring-emerald-500">
            <span class="text-sm text-slate-700 font-medium">Mark as Popular</span>
        </label>
    </div>
</div>

@push('scripts')
<script>
function addFeature() {
    const container = document.getElementById('features-container');
    const row = document.createElement('div');
    row.className = 'flex items-center gap-2 feature-row';
    row.innerHTML = `
        <input type="text" name="features[]" value=""
            class="flex-1 px-4 py-2.5 rounded-lg border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all outline-none"
            placeholder="e.g. Unlimited deliveries">
        <button type="button" onclick="this.closest('.feature-row').remove()" class="p-2 text-slate-400 hover:text-red-500 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    `;
    container.appendChild(row);
}
</script>
@endpush
