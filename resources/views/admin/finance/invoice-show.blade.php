@extends('admin.layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.finance.invoices') }}" class="text-slate-600 hover:underline">← Invoices</a>
    </div>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Invoice {{ $invoice->invoice_number }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.finance.invoice.download', $invoice) }}" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Download PDF</a>
            <form action="{{ route('admin.finance.invoice.regenerate', $invoice) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">Regenerate PDF</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-4">
        <p><strong>Order:</strong> <a href="{{ route('admin.orders.show', $invoice->order) }}" class="text-blue-600 hover:underline">{{ $invoice->order->order_number }}</a></p>
        <p><strong>Status:</strong> {{ ucfirst($invoice->status) }}</p>
        <p><strong>Issue date:</strong> {{ $invoice->issue_date?->format('Y-m-d') }}</p>
        <p><strong>Due date:</strong> {{ $invoice->due_date?->format('Y-m-d') }}</p>
        <p><strong>Total:</strong> {{ number_format($invoice->total, 2) }} {{ $invoice->currency }}</p>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <h2 class="font-semibold px-4 py-3 border-b">Items</h2>
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Product</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Qty</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Unit price</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($invoice->order->items as $item)
                    <tr>
                        <td class="px-4 py-2">{{ $item->product_name }}</td>
                        <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
