@extends('admin.layouts.app')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.brands.index') }}" class="text-slate-600 hover:underline">← Brands</a>
    </div>
    <h1 class="text-2xl font-bold text-slate-800 mb-4">Edit Brand</h1>

    <form action="{{ route('admin.brands.update', $brand) }}" method="POST" class="max-w-xl space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Name *</label>
            <input type="text" name="name" value="{{ old('name', $brand->name) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Slug (optional)</label>
            <input type="text" name="slug" value="{{ old('slug', $brand->slug) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('slug')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Website</label>
            <input type="url" name="website" value="{{ old('website', $brand->website) }}" class="w-full rounded border border-slate-300 px-3 py-2">
            @error('website')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('description', $brand->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Sort order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $brand->sort_order) }}" min="0" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active) ? 'checked' : '' }} class="rounded border-slate-300">
                <span class="ml-2 text-slate-700">Active</span>
            </label>
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Update Brand</button>
    </form>
@endsection
