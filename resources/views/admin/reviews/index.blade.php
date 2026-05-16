@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Reviews moderation</h1>

    <form method="GET" class="mb-4 flex gap-2 flex-wrap items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Status</label>
            <select name="status" class="rounded border border-slate-300 px-3 py-2">
                <option value="">All</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Rating</label>
            <select name="rating" class="rounded border border-slate-300 px-3 py-2">
                <option value="">Any</option>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ request('rating') === (string)$i ? 'selected' : '' }}>{{ $i }} star(s)</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Product ID</label>
            <input type="number" name="product_id" value="{{ request('product_id') }}" class="rounded border border-slate-300 px-3 py-2 w-24">
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Product / User</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Rating</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Title / Body</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($reviews as $r)
                    <tr>
                        <td class="px-4 py-2">
                            @if($r->reviewable)
                                <a href="{{ route('admin.products.show', $r->reviewable) }}" class="text-blue-600 hover:underline">{{ $r->reviewable->name ?? 'Product #'.$r->reviewable_id }}</a>
                            @else
                                Product #{{ $r->reviewable_id }}
                            @endif
                            <br><span class="text-slate-500 text-sm">{{ $r->user->name ?? '—' }} ({{ $r->user->email ?? $r->user_id }})</span>
                        </td>
                        <td class="px-4 py-2">{{ $r->rating }} ★</td>
                        <td class="px-4 py-2 max-w-xs">
                            @if($r->title)<strong>{{ $r->title }}</strong><br>@endif
                            <span class="text-sm text-slate-600">{{ Str::limit($r->body, 80) }}</span>
                        </td>
                        <td class="px-4 py-2">
                            @if($r->is_approved)
                                <span class="text-green-600">Approved</span>
                                @if($r->approved_at)<br><span class="text-xs text-slate-500">{{ $r->approved_at->format('Y-m-d') }}</span>@endif
                            @else
                                <span class="text-amber-600">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right whitespace-nowrap">
                            @if(!$r->is_approved)
                                <form action="{{ route('admin.reviews.approve', $r) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:underline text-sm">Approve</button>
                                </form>
                                <span class="mx-1">|</span>
                            @endif
                            @if($r->is_approved)
                                <form action="{{ route('admin.reviews.reject', $r) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-amber-600 hover:underline text-sm">Reject</button>
                                </form>
                                <span class="mx-1">|</span>
                            @endif
                            <form action="{{ route('admin.reviews.destroy', $r) }}" method="POST" class="inline" onsubmit="return confirm('Delete this review?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No reviews found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($reviews->hasPages())<div class="px-4 py-3 border-t border-slate-200">{{ $reviews->links() }}</div>@endif
    </div>
@endsection
