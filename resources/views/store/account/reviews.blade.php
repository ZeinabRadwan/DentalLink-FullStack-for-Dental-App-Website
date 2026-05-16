@extends('store.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-4">My reviews</h1>
    <ul class="space-y-4">
        @forelse($reviews as $r)
            <li class="bg-white rounded border border-slate-200 p-4">
                <div class="flex gap-2">
                    <span class="font-medium">{{ $r->reviewable->name ?? 'Product' }}</span>
                    <span class="text-amber-500">★ {{ $r->rating }}</span>
                    <span class="text-slate-500 text-sm">{{ $r->created_at->format('M j, Y') }}</span>
                </div>
                @if($r->title)<p class="font-medium text-slate-800 mt-1">{{ $r->title }}</p>@endif
                @if($r->body)<p class="text-slate-600 text-sm mt-1">{{ $r->body }}</p>@endif
                <p class="text-xs text-slate-400 mt-1">Status: {{ $r->is_approved ? 'Approved' : 'Pending' }}</p>
            </li>
        @empty
            <li class="text-slate-500">No reviews yet.</li>
        @endforelse
    </ul>
    <div class="mt-4">{{ $reviews->links() }}</div>
@endsection
