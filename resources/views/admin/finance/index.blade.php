@extends('admin.layouts.app')

@section('content')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Financial Dashboard</h1>

    <form method="GET" class="mb-6 flex gap-2 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">From</label>
            <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">To</label>
            <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="rounded border border-slate-300 px-3 py-2">
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">Apply</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">Revenue (period)</p>
            <p class="text-2xl font-bold text-green-700">{{ number_format($totalRevenue, 2) }}</p>
            <p class="text-xs text-slate-400">{{ $paymentCount }} payments</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">Pending payments</p>
            <p class="text-2xl font-bold text-amber-700">{{ number_format($pendingPayments, 2) }}</p>
            <p class="text-xs text-slate-400">{{ $pendingPaymentsCount }} pending</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">Invoices paid</p>
            <p class="text-2xl font-bold text-slate-800">{{ $invoiceStats['paid'] }}</p>
            <p class="text-xs text-slate-400">{{ $invoiceStats['draft'] }} draft, {{ $invoiceStats['sent'] }} sent</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-slate-500">By method</p>
            <ul class="text-sm mt-1 space-y-0.5">
                @foreach($revenueByMethod as $method => $total)
                    <li>{{ ucfirst(str_replace('_', ' ', $method)) }}: {{ number_format($total, 2) }}</li>
                @endforeach
                @if($revenueByMethod->isEmpty())
                    <li class="text-slate-400">—</li>
                @endif
            </ul>
        </div>
    </div>

    <div class="flex gap-4">
        <a href="{{ route('admin.finance.payments') }}" class="px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600">View all payments</a>
        <a href="{{ route('admin.finance.invoices') }}" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">View all invoices</a>
    </div>
@endsection
