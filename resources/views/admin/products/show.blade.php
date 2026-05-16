@extends('admin.layouts.app')

@section('content')
    @php
        use Illuminate\Support\Facades\Storage;
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-slate-600 hover:underline">← Products</a>
            <h1 class="mt-2 text-2xl font-bold text-slate-800">{{ $product->name }}</h1>
            <p class="text-sm text-slate-500">SKU {{ $product->sku ?? '—' }} · Slug {{ $product->slug }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if($product->is_active)
                <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener noreferrer"
                   class="rounded bg-slate-200 px-4 py-2 text-slate-800 hover:bg-slate-300">Open in shop</a>
            @else
                <span class="rounded bg-slate-100 px-4 py-2 text-sm text-slate-500" title="Inactive products are hidden from the storefront">Shop preview unavailable (inactive)</span>
            @endif
            <a href="{{ route('admin.products.edit', $product) }}" class="rounded bg-slate-800 px-4 py-2 text-white hover:bg-slate-700">Edit</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-slate-800">Details</h2>
                <dl class="grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-slate-500">Price</dt><dd class="font-medium text-slate-800">{{ number_format($product->price, 2) }}</dd></div>
                    @if($product->compare_at_price)
                        <div><dt class="text-slate-500">Compare at</dt><dd class="text-slate-800">{{ number_format($product->compare_at_price, 2) }}</dd></div>
                    @endif
                    <div><dt class="text-slate-500">Stock</dt><dd class="text-slate-800">{{ $product->stock_quantity }}</dd></div>
                    @if($product->weight)
                        <div><dt class="text-slate-500">Weight</dt><dd class="text-slate-800">{{ $product->weight }}</dd></div>
                    @endif
                    <div><dt class="text-slate-500">Category</dt><dd class="text-slate-800">{{ $product->category?->name ?? '—' }}</dd></div>
                    <div><dt class="text-slate-500">Brand</dt><dd class="text-slate-800">{{ $product->brand?->name ?? '—' }}</dd></div>
                    <div class="sm:col-span-2">
                        <dt class="text-slate-500">Status</dt>
                        <dd class="mt-1 flex flex-wrap gap-3">
                            <span class="inline-flex items-center rounded px-2 py-0.5 text-xs font-medium {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-700' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span>
                            @if($product->is_featured)<span class="inline-flex rounded bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-900">Featured</span>@endif
                            @if($product->is_premium)<span class="inline-flex rounded bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-900">Best Selling</span>@endif
                            @if($product->track_quantity)<span class="text-xs text-slate-600">Tracks quantity</span>@endif
                            @if($product->allow_backorder)<span class="text-xs text-slate-600">Allows backorder</span>@endif
                        </dd>
                    </div>
                </dl>
                @if($product->short_description)
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <h3 class="text-xs font-medium uppercase text-slate-500">Short description</h3>
                        <p class="mt-1 text-slate-700">{{ $product->short_description }}</p>
                    </div>
                @endif
                @if($product->description)
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <h3 class="text-xs font-medium uppercase text-slate-500">Description</h3>
                        <div class="prose prose-sm mt-1 max-w-none text-slate-700">{!! nl2br(e($product->description)) !!}</div>
                    </div>
                @endif
            </div>

            @if($product->variants->isNotEmpty())
                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="mb-4 text-lg font-semibold text-slate-800">Variants</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead><tr class="border-b border-slate-200 text-left text-slate-500"><th class="py-2 pr-4">Name / SKU</th><th class="py-2 pr-4">Price</th><th class="py-2">Stock</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($product->variants as $v)
                                    <tr>
                                        <td class="py-2 pr-4">{{ $v->name ?? '—' }} <span class="text-slate-400">{{ $v->sku ?? '' }}</span></td>
                                        <td class="py-2 pr-4">{{ $v->price !== null ? number_format($v->price, 2) : '—' }}</td>
                                        <td class="py-2">{{ $v->stock_quantity }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-slate-800">Gallery</h2>
                @if($product->media->isEmpty())
                    <p class="text-sm text-slate-500">No images.</p>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($product->media as $media)
                            @php
                                $src = $media->disk === 'public' ? asset('storage/' . $media->path) : Storage::disk($media->disk)->url($media->path);
                            @endphp
                            <div class="aspect-square overflow-hidden rounded border border-slate-100 bg-slate-50">
                                <img src="{{ $src }}" alt="{{ $media->alt ?? $product->name }}" class="h-full w-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($product->meta_title || $product->meta_description)
                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="mb-3 text-lg font-semibold text-slate-800">SEO</h2>
                    @if($product->meta_title)<p class="text-xs text-slate-500">Meta title</p><p class="text-sm text-slate-700">{{ $product->meta_title }}</p>@endif
                    @if($product->meta_description)<p class="mt-2 text-xs text-slate-500">Meta description</p><p class="text-sm text-slate-700">{{ $product->meta_description }}</p>@endif
                </div>
            @endif
        </div>
    </div>
@endsection
