@extends('store.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-4">Products</h1>

    <form method="GET" class="flex flex-wrap gap-4 mb-6 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Category</label>
            <select name="category_id" class="rounded border border-slate-300 px-3 py-2">
                <option value="">All</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Brand</label>
            <select name="brand_id" class="rounded border border-slate-300 px-3 py-2">
                <option value="">All</option>
                @foreach($brands as $b)
                    <option value="{{ $b->id }}" {{ request('brand_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Sort</label>
            <select name="sort" class="rounded border border-slate-300 px-3 py-2">
                <option value="sort_order" {{ request('sort') === 'sort_order' ? 'selected' : '' }}>Default</option>
                <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Name</option>
                <option value="price" {{ request('sort') === 'price' ? 'selected' : '' }}>Price</option>
                <option value="created_at" {{ request('sort') === 'created_at' ? 'selected' : '' }}>Newest</option>
            </select>
        </div>
        <div>
            <select name="dir" class="rounded border border-slate-300 px-3 py-2">
                <option value="asc" {{ request('dir', 'asc') === 'asc' ? 'selected' : '' }}>Asc</option>
                <option value="desc" {{ request('dir') === 'desc' ? 'selected' : '' }}>Desc</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Apply</button>
    </form>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($products as $p)
            @include('store.partials.product-card', ['product' => $p])
        @empty
            <p class="col-span-full text-slate-500">No products found.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $products->withQueryString()->links() }}
    </div>
@endsection
