@extends('admin.layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.orders.index') }}" class="text-slate-600 hover:underline">← Orders</a>
    </div>

    <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Order {{ $order->order_number }}</h1>
            <p class="text-slate-500 text-sm mt-1">Placed {{ $order->created_at->format('M j, Y H:i') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded text-sm font-medium
                @if($order->status === 'cancelled') bg-red-100 text-red-800
                @elseif($order->status === 'completed' || $order->status === 'delivered') bg-green-100 text-green-800
                @else bg-slate-200 text-slate-800
                @endif
            ">{{ ucfirst($order->status) }}</span>
        </div>
    </div>

    @if($order->isCancelled() && $order->cancellation_reason)
        <div class="mb-4 p-3 rounded bg-red-50 text-red-800 border border-red-200">
            <strong>Cancellation reason:</strong> {{ $order->cancellation_reason }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <h2 class="font-semibold text-slate-800 mb-2">Customer</h2>
            <p>{{ $order->customer_email ?? $order->user?->email ?? '—' }}</p>
            <p>{{ $order->customer_phone ?? '—' }}</p>
            @if($order->user)
                <p class="text-sm text-slate-500 mt-1">User: {{ $order->user->name }} (ID: {{ $order->user->id }})</p>
            @endif
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <h2 class="font-semibold text-slate-800 mb-2">Addresses</h2>
            @if($order->shipping_address)
                <p class="text-sm"><strong>Shipping:</strong> {{ is_array($order->shipping_address) ? implode(', ', array_filter($order->shipping_address)) : $order->shipping_address }}</p>
            @endif
            @if($order->billing_address)
                <p class="text-sm mt-1"><strong>Billing:</strong> {{ is_array($order->billing_address) ? implode(', ', array_filter($order->billing_address)) : $order->billing_address }}</p>
            @endif
            @if(!$order->shipping_address && !$order->billing_address)
                <p class="text-slate-500">—</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <h2 class="font-semibold text-slate-800 px-4 py-3 border-b border-slate-200">Items</h2>
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Product</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">SKU</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Qty</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Fulfilled</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Unit price</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($order->items as $item)
                    <tr>
                        <td class="px-4 py-2">{{ $item->product_name }}</td>
                        <td class="px-4 py-2 text-slate-500">{{ $item->sku ?? '—' }}</td>
                        <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                        <td class="px-4 py-2 text-right">{{ $item->quantity_fulfilled }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-slate-200 bg-slate-50 flex justify-end gap-6 text-sm">
            <span>Subtotal: {{ number_format($order->subtotal, 2) }}</span>
            @if($order->discount_amount > 0)<span>Discount: -{{ number_format($order->discount_amount, 2) }}</span>@endif
            @if($order->shipping_amount > 0)<span>Shipping: {{ number_format($order->shipping_amount, 2) }}</span>@endif
            @if($order->tax_amount > 0)<span>Tax: {{ number_format($order->tax_amount, 2) }}</span>@endif
            <span class="font-semibold">Total: {{ number_format($order->total, 2) }} {{ $order->currency }}</span>
        </div>
    </div>

    {{-- Payments & Record payment --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <h2 class="font-semibold text-slate-800 mb-2">Payments</h2>
        @if($order->payments->isNotEmpty())
            <ul class="mb-4 space-y-1 text-sm">
                @foreach($order->payments as $p)
                    <li>{{ ucfirst(str_replace('_', ' ', $p->payment_method)) }}: {{ number_format($p->amount, 2) }} {{ $p->currency }} — <span class="font-medium">{{ $p->status }}</span> @if($p->paid_at) ({{ $p->paid_at->format('Y-m-d H:i') }}) @endif</li>
                @endforeach
            </ul>
        @else
            <p class="text-slate-500 text-sm mb-4">No payments recorded yet.</p>
        @endif
        @if(!$order->isCancelled())
            <form action="{{ route('admin.finance.payment.store') }}" method="POST" class="flex flex-wrap items-end gap-2">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Method</label>
                    <select name="payment_method" required class="rounded border border-slate-300 px-3 py-2">
                        @foreach(config('payment.methods', []) as $key => $m)
                            @if($m['enabled'] ?? true)
                                <option value="{{ $key }}">{{ $m['name'] ?? $key }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Amount</label>
                    <input type="number" name="amount" step="0.01" min="0.01" value="{{ number_format($order->total, 2, '.', '') }}" required class="rounded border border-slate-300 px-3 py-2 w-28">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Status</label>
                    <select name="status" class="rounded border border-slate-300 px-3 py-2">
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">External ID</label>
                    <input type="text" name="external_id" placeholder="Gateway ref" class="rounded border border-slate-300 px-3 py-2 w-40">
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Record payment</button>
            </form>
        @endif
    </div>

    {{-- Partial fulfillment --}}
    @if(!$order->isCancelled())
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <h2 class="font-semibold text-slate-800 mb-3">Partial fulfillment</h2>
            <form action="{{ route('admin.orders.fulfillment', $order) }}" method="POST" class="space-y-2">
                @csrf
                @foreach($order->items as $item)
                    <div class="flex items-center gap-4">
                        <label class="w-48">{{ $item->product_name }}</label>
                        <span class="text-slate-500">/ {{ $item->quantity }} ordered</span>
                        <input type="hidden" name="items[{{ $loop->index }}][id]" value="{{ $item->id }}">
                        <input type="number" name="items[{{ $loop->index }}][quantity_fulfilled]" value="{{ $item->quantity_fulfilled }}" min="0" max="{{ $item->quantity }}" class="w-20 rounded border border-slate-300 px-2 py-1">
                    </div>
                @endforeach
                <button type="submit" class="mt-2 px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600 text-sm">Update fulfillment</button>
            </form>
        </div>
    @endif

    {{-- Status actions --}}
    @if(!$order->isCancelled())
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <h2 class="font-semibold text-slate-800 mb-3">Update status</h2>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex flex-wrap items-end gap-2">
                @csrf
                <div>
                    <label class="block text-xs text-slate-500 mb-1">New status</label>
                    <select name="status" class="rounded border border-slate-300 px-3 py-2">
                        @foreach(\App\Models\Order::STATUS_FLOW as $s)
                            @if($order->canTransitionTo($s))
                                <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                            @endif
                        @endforeach
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div id="cancel-reason" class="hidden">
                    <label class="block text-xs text-slate-500 mb-1">Reason (optional)</label>
                    <input type="text" name="cancellation_reason" placeholder="Reason for cancellation" class="rounded border border-slate-300 px-3 py-2 w-64">
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Update</button>
            </form>
            <script>
                document.querySelector('select[name="status"]')?.addEventListener('change', function() {
                    document.getElementById('cancel-reason').classList.toggle('hidden', this.value !== 'cancelled');
                });
            </script>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex justify-between items-center mb-2">
            <h2 class="font-semibold text-slate-800">Shipments</h2>
            @if(!$order->isCancelled())
                <a href="{{ route('admin.shipments.create', ['order_id' => $order->id]) }}" class="text-sm px-3 py-1.5 bg-slate-700 text-white rounded hover:bg-slate-600">Create shipment</a>
            @endif
        </div>
        @if($order->shipments->isNotEmpty())
            <ul class="space-y-2">
                @foreach($order->shipments as $shipment)
                    <li class="text-sm flex items-center justify-between gap-2">
                        <span>
                            {{ $shipment->carrierName() }} — {{ $shipment->tracking_number ?? 'No tracking' }}
                            <span class="text-slate-500">({{ ucfirst(str_replace('_', ' ', $shipment->status)) }})</span>
                            @if($shipment->shipped_at) · Shipped: {{ $shipment->shipped_at->format('Y-m-d') }} @endif
                        </span>
                        <a href="{{ route('admin.shipments.show', $shipment) }}" class="text-blue-600 hover:underline">View</a>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-slate-500 text-sm">No shipments yet.</p>
        @endif
    </div>
@endsection
