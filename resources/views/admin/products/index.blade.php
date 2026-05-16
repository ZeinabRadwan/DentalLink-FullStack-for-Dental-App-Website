@extends('admin.layouts.app')

@section('content')
    @php
        use Illuminate\Support\Facades\Storage;
    @endphp
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Products</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.products.import.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">Import Excel</a>
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Add Product</a>
        </div>
    </div>

    <form method="GET" class="mb-4 flex gap-2 flex-wrap items-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, SKU, slug..." class="rounded border border-slate-300 px-3 py-2">
        <select name="category_id" class="rounded border border-slate-300 px-3 py-2">
            <option value="">All categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @foreach($cat->children as $child)
                    <option value="{{ $child->id }}" {{ request('category_id') == $child->id ? 'selected' : '' }}>— {{ $child->name }}</option>
                @endforeach
            @endforeach
        </select>
        <select name="brand_id" class="rounded border border-slate-300 px-3 py-2">
            <option value="">All brands</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
            @endforeach
        </select>
        <select name="is_active" class="rounded border border-slate-300 px-3 py-2">
            <option value="">Any status</option>
            <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase w-14">Image</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">SKU</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Category</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Brand</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Price</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Stock</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($products as $product)
                    <tr>
                        <td class="px-4 py-2 align-middle">
                            @if($product->primaryGalleryMedia)
                                @php
                                    $thumb = $product->primaryGalleryMedia;
                                    $src = $thumb->disk === 'public' ? asset('storage/'.$thumb->path) : Storage::disk($thumb->disk)->url($thumb->path);
                                @endphp
                                <img src="{{ $src }}" alt="{{ $thumb->alt ?? $product->name }}" class="h-10 w-10 shrink-0 rounded border border-slate-100 bg-slate-50 object-cover" width="40" height="40" loading="lazy">
                            @else
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-400" title="No image">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $product->name }}</td>
                        <td class="px-4 py-2 text-slate-500">{{ $product->sku ?? '—' }}</td>
                        <td class="px-4 py-2">{{ $product->category?->name ?? '—' }}</td>
                        <td class="px-4 py-2">{{ $product->brand?->name ?? '—' }}</td>
                        <td class="px-4 py-2">{{ number_format($product->price, 2) }}</td>
                        <td class="px-4 py-2">{{ $product->stock_quantity }}</td>
                        <td class="px-4 py-2 text-right whitespace-nowrap">
                            <a href="{{ route('admin.products.show', $product) }}" class="text-slate-700 hover:underline">View</a>
                            <span class="text-slate-300 mx-1">|</span>
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-6 text-center text-slate-500">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-2 border-t border-slate-200">{{ $products->links() }}</div>
    </div>
@endsection
