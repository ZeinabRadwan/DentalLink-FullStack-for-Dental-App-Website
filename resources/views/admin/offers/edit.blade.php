@extends('admin.layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.offers.index') }}" class="text-slate-600 hover:underline">← Offers</a>
    </div>

    <h1 class="text-2xl font-bold text-slate-800 mb-6">Edit offer: {{ $offer->name }}</h1>

    <form action="{{ route('admin.offers.update', $offer) }}" method="POST" class="max-w-2xl space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $offer->name) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Type <span class="text-red-500">*</span></label>
                <select name="type" required class="w-full rounded border border-slate-300 px-3 py-2">
                    <option value="percentage" {{ old('type', $offer->type) === 'percentage' ? 'selected' : '' }}>Percentage</option>
                    <option value="fixed" {{ old('type', $offer->type) === 'fixed' ? 'selected' : '' }}>Fixed amount</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Default value</label>
                <input type="number" name="value" value="{{ old('value', $offer->value) }}" step="0.01" min="0" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Starts at</label>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $offer->starts_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ends at</label>
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $offer->ends_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Sort order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $offer->sort_order) }}" min="0" class="w-24 rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Products</label>
            <select name="product_ids[]" multiple class="w-full rounded border border-slate-300 px-3 py-2" size="6">
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ in_array($p->id, old('product_ids', $offer->products->pluck('id')->toArray())) ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Categories</label>
            <select name="category_ids[]" multiple class="w-full rounded border border-slate-300 px-3 py-2" size="6">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ in_array($cat->id, old('category_ids', $offer->categories->pluck('id')->toArray())) ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="inline-flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $offer->is_active) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="text-sm text-slate-700">Active</span>
            </label>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Update</button>
            <a href="{{ route('admin.offers.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
