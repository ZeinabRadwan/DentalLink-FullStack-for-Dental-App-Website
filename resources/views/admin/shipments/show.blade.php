@extends('admin.layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.shipments.index') }}" class="text-slate-600 hover:underline">← Shipments</a>
    </div>

    <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Shipment #{{ $shipment->id }}</h1>
            <p class="text-slate-500 text-sm mt-1">
                Order: <a href="{{ route('admin.orders.show', $shipment->order) }}" class="text-slate-700 hover:underline">{{ $shipment->order->order_number }}</a>
            </p>
        </div>
        <span class="px-3 py-1 rounded text-sm font-medium
            @if($shipment->status === 'delivered') bg-green-100 text-green-800
            @elseif($shipment->status === 'pending') bg-amber-100 text-amber-800
            @elseif(in_array($shipment->status, ['in_transit', 'picked', 'out_for_delivery'])) bg-blue-100 text-blue-800
            @else bg-slate-100 text-slate-800
            @endif
        ">{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <h2 class="font-semibold text-slate-800 mb-2">Details</h2>
            <dl class="space-y-1 text-sm">
                <dt class="text-slate-500">Carrier</dt>
                <dd>{{ $shipment->carrierName() }}</dd>
                <dt class="text-slate-500 mt-2">Tracking</dt>
                <dd>
                    @if($shipment->tracking_number)
                        @if($shipment->trackingUrl())
                            <a href="{{ $shipment->trackingUrl() }}" target="_blank" rel="noopener" class="text-blue-600 hover:underline">{{ $shipment->tracking_number }}</a>
                        @else
                            {{ $shipment->tracking_number }}
                        @endif
                    @else
                        —
                    @endif
                </dd>
                <dt class="text-slate-500 mt-2">Shipped at</dt>
                <dd>{{ $shipment->shipped_at ? $shipment->shipped_at->format('Y-m-d H:i') : '—' }}</dd>
                <dt class="text-slate-500 mt-2">Delivered at</dt>
                <dd>{{ $shipment->delivered_at ? $shipment->delivered_at->format('Y-m-d H:i') : '—' }}</dd>
                @if($shipment->notes)
                    <dt class="text-slate-500 mt-2">Notes</dt>
                    <dd>{{ $shipment->notes }}</dd>
                @endif
            </dl>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <h2 class="font-semibold text-slate-800 mb-3">Update tracking</h2>
            <form action="{{ route('admin.shipments.tracking', $shipment) }}" method="POST" class="space-y-2">
                @csrf
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Tracking number</label>
                    <input type="text" name="tracking_number" value="{{ old('tracking_number', $shipment->tracking_number) }}" required class="w-full rounded border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Courier</label>
                    <select name="courier_id" class="w-full rounded border border-slate-300 px-3 py-2">
                        <option value="">— Keep current —</option>
                        @foreach(\App\Models\Courier::active()->orderBy('name')->get() as $c)
                            <option value="{{ $c->id }}" {{ (old('courier_id') ?? $shipment->courier_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600 text-sm">Update</button>
            </form>

            <h2 class="font-semibold text-slate-800 mt-4 mb-3">Update status</h2>
            <form action="{{ route('admin.shipments.status', $shipment) }}" method="POST" class="flex flex-wrap gap-2 items-end">
                @csrf
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Status</label>
                    <select name="status" class="rounded border border-slate-300 px-3 py-2">
                        @foreach(\App\Models\Shipment::STATUSES as $s)
                            <option value="{{ $s }}" {{ $shipment->status === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Note (optional)</label>
                    <input type="text" name="note" placeholder="e.g. Left warehouse" class="rounded border border-slate-300 px-3 py-2 w-48">
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600 text-sm">Update</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <h2 class="font-semibold text-slate-800 mb-4">Status timeline</h2>
        @if($shipment->statusEvents->isNotEmpty())
            <ul class="space-y-4">
                @foreach($shipment->statusEvents as $event)
                    <li class="flex gap-4">
                        <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full
                            @if($event->status === 'delivered') bg-green-500
                            @elseif($event->status === 'pending') bg-amber-500
                            @else bg-blue-500
                            @endif
                        "></div>
                        <div>
                            <p class="font-medium text-slate-800">{{ ucfirst(str_replace('_', ' ', $event->status)) }}</p>
                            <p class="text-sm text-slate-500">{{ $event->occurred_at->format('M j, Y H:i') }}</p>
                            @if($event->note)
                                <p class="text-sm text-slate-600 mt-0.5">{{ $event->note }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-slate-500 text-sm">No timeline events yet.</p>
        @endif
    </div>
@endsection
