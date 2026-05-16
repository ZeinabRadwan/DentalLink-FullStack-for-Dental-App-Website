@extends('admin.layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.shipments.index') }}" class="text-slate-600 hover:underline">← Shipments</a>
    </div>

    <h1 class="text-2xl font-bold text-slate-800 mb-6">Create shipment</h1>

    <form action="{{ route('admin.shipments.store') }}" method="POST" class="max-w-xl space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Order <span class="text-red-500">*</span></label>
            <select name="order_id" required class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="">Select order</option>
                @if($order)
                    <option value="{{ $order->id }}" selected>{{ $order->order_number }} — {{ $order->customer_email ?? $order->user?->email ?? 'N/A' }}</option>
                @else
                    @foreach(\App\Models\Order::query()->notCancelled()->whereNotIn('status', ['cancelled'])->orderByDesc('created_at')->limit(200)->get() as $o)
                        <option value="{{ $o->id }}" {{ old('order_id') == $o->id ? 'selected' : '' }}>{{ $o->order_number }} — {{ $o->customer_email ?? $o->user?->email ?? 'N/A' }}</option>
                    @endforeach
                @endif
            </select>
            @error('order_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Courier</label>
            <select name="courier_id" class="w-full rounded border border-slate-300 px-3 py-2">
                <option value="">— None (enter carrier name below) —</option>
                @foreach($couriers as $c)
                    <option value="{{ $c->id }}" {{ old('courier_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Carrier name (if no courier selected)</label>
            <input type="text" name="carrier" value="{{ old('carrier') }}" placeholder="e.g. DHL" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tracking number</label>
            <input type="text" name="tracking_number" value="{{ old('tracking_number') }}" placeholder="Optional" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Notes</label>
            <textarea name="notes" rows="2" class="w-full rounded border border-slate-300 px-3 py-2">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Create shipment</button>
            <a href="{{ route('admin.shipments.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">Cancel</a>
        </div>
    </form>
@endsection
