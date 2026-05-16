@extends('admin.layouts.app')

@section('content')
    <div class="mb-4"><a href="{{ route('admin.coupons.index') }}" class="text-slate-600 hover:underline">← Coupons</a></div>
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Edit coupon: {{ $coupon->code }}</h1>
    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" class="max-w-xl space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Code *</label>
            <input type="text" name="code" value="{{ old('code', $coupon->code) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('code')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Name (optional)</label>
            <input type="text" name="name" value="{{ old('name', $coupon->name) }}" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Type *</label>
                <select name="type" required class="w-full rounded border border-slate-300 px-3 py-2">
                    <option value="percentage" {{ old('type', $coupon->type) === 'percentage' ? 'selected' : '' }}>Percentage</option>
                    <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Fixed amount</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Value *</label>
                <input type="number" name="value" value="{{ old('value', $coupon->value) }}" step="0.01" min="0" required class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Min order amount</label>
                <input type="number" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" step="0.01" min="0" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Max discount (for %)</label>
                <input type="number" name="max_discount_amount" value="{{ old('max_discount_amount', $coupon->max_discount_amount) }}" step="0.01" min="0" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Usage limit (total)</label>
                <input type="number" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit) }}" min="0" class="w-full rounded border border-slate-300 px-3 py-2">
                <p class="text-xs text-slate-500 mt-1">Used: {{ $coupon->used_count }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Usage per user</label>
                <input type="number" name="usage_limit_per_user" value="{{ old('usage_limit_per_user', $coupon->usage_limit_per_user) }}" min="0" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Starts at</label>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $coupon->starts_at ? $coupon->starts_at->format('Y-m-d\TH:i') : '') }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Expires at</label>
                <input type="datetime-local" name="expires_at" value="{{ old('expires_at', $coupon->expires_at ? $coupon->expires_at->format('Y-m-d\TH:i') : '') }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div>
            <label class="inline-flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="text-sm text-slate-700">Active</span>
            </label>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Update</button>
            <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
