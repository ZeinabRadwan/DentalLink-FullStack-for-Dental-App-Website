@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Invoices</h1>
        <a href="{{ route('admin.finance.index') }}" class="text-slate-600 hover:underline">← Financial dashboard</a>
    </div>

    <form method="GET" class="mb-4">
        <select name="status" class="rounded border border-slate-300 px-3 py-2">
            <option value="">All statuses</option>
            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent</option>
            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300 ml-2">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Invoice #</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Order</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Total</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Issue / Due</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($invoices as $inv)
                    <tr>
                        <td class="px-4 py-2 font-mono">{{ $inv->invoice_number }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('admin.orders.show', $inv->order) }}" class="text-blue-600 hover:underline">{{ $inv->order->order_number }}</a>
                        </td>
                        <td class="px-4 py-2 text-right">{{ number_format($inv->total, 2) }} {{ $inv->currency }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-0.5 rounded text-xs
                                @if($inv->status === 'paid') bg-green-100 text-green-800
                                @elseif($inv->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-slate-100 text-slate-800
                                @endif
                            ">{{ ucfirst($inv->status) }}</span>
                        </td>
                        <td class="px-4 py-2 text-slate-500">{{ $inv->issue_date?->format('Y-m-d') }} / {{ $inv->due_date?->format('Y-m-d') }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.finance.invoice.show', $inv) }}" class="text-blue-600 hover:underline mr-2">View</a>
                            <a href="{{ route('admin.finance.invoice.download', $inv) }}" class="text-blue-600 hover:underline">PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-2 border-t">{{ $invoices->links() }}</div>
    </div>
@endsection
