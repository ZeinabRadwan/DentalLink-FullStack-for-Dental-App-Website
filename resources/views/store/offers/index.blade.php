@extends('store.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-4">Offers and deals</h1>
    <div class="grid gap-4 md:grid-cols-2">
        @forelse($offers as $offer)
            <div class="bg-white rounded border border-slate-200 p-4">
                <h2 class="font-bold text-slate-800">{{ $offer->name }}</h2>
                <p class="text-slate-600 mt-1">
                    @if($offer->type === 'percentage')
                        {{ number_format($offer->value, 0) }}% off
                    @else
                        {{ number_format($offer->value, 2) }} off
                    @endif
                </p>
                @if($offer->ends_at)
                    <p class="text-sm text-slate-500 mt-2">Valid until {{ $offer->ends_at->format('M j, Y') }}</p>
                @endif
            </div>
        @empty
            <p class="text-slate-500">No active offers at the moment.</p>
        @endforelse
    </div>
@endsection
