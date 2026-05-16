@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Wishlist</h1>

    <form method="GET" class="mb-4 flex gap-2 flex-wrap">
        <input type="number" name="user_id" value="{{ request('user_id') }}" placeholder="User ID" class="rounded border border-slate-300 px-3 py-2 w-28">
        <input type="number" name="product_id" value="{{ request('product_id') }}" placeholder="Product ID" class="rounded border border-slate-300 px-3 py-2 w-28">
        <button type="submit" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">User</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Product</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Added</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($items as $item)
                    <tr>
                        <td class="px-4 py-2">
                            {{ $item->user->name ?? '—' }}
                            <span class="text-slate-500 text-sm">({{ $item->user->email ?? $item->user_id }})</span>
                        </td>
                        <td class="px-4 py-2">
                            <a href="{{ route('admin.products.show', $item->product) }}" class="text-blue-600 hover:underline">{{ $item->product->name ?? 'Product #'.$item->product_id }}</a>
                            @if($item->product) <span class="text-slate-500 text-sm">— {{ number_format($item->product->price, 2) }}</span> @endif
                        </td>
                        <td class="px-4 py-2 text-sm text-slate-600">{{ $item->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-slate-500">No wishlist items.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($items->hasPages())<div class="px-4 py-3 border-t border-slate-200">{{ $items->links() }}</div>@endif
    </div>
@endsection
