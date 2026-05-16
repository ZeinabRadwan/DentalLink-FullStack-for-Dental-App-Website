@extends('store.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-4">Wishlist</h1>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse($products as $p)
            @include('store.partials.product-card', ['product' => $p])
        @empty
            <p class="col-span-full text-slate-500">Your wishlist is empty.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
@endsection
