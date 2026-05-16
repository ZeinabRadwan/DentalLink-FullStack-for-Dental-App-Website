@extends('admin.layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Payments</h1>
        <a href="{{ route('admin.finance.index') }}" class="text-slate-600 hover:underline">← Financial dashboard</a>
    </div>

    <form method="GET" class="mb-4 flex gap-2 flex-wrap">
        <select name="status" class="rounded border border-slate-300 px-3 py-2">
            <option value="">All statuses</option>
            @foreach(['pending','completed','failed','refunded','partially_refunded'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
            @endforeach
        </select>
        <select name="method" class="rounded border border-slate-300 px-3 py-2">
            <option value="">All methods</option>
            @foreach(config('payment.methods', []) as $key => $m)
                <option value="{{ $key }}" {{ request('method') === $key ? 'selected' : '' }}>{{ $m['name'] ?? $key }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-slate-200 rounded hover:bg-slate-300">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">ID</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Order</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Method</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Amount</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Status</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-600 uppercase">Paid at</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-slate-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($payments as $p)
                    <tr>
                        <td class="px-4 py-2">{{ $p->id }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('admin.orders.show', $p->order) }}" class="text-blue-600 hover:underline">{{ $p->order->order_number }}</a>
                        </td>
                        <td class="px-4 py-2">{{ ucfirst(str_replace('_', ' ', $p->payment_method)) }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($p->amount, 2) }} {{ $p->currency }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-0.5 rounded text-xs
                                @if($p->status === 'completed') bg-green-100 text-green-800
                                @elseif($p->status === 'failed') bg-red-100 text-red-800
                                @elseif($p->status === 'pending') bg-amber-100 text-amber-800
                                @else bg-slate-100 text-slate-800
                                @endif
                            ">{{ ucfirst($p->status) }}</span>
                        </td>
                        <td class="px-4 py-2 text-slate-500">{{ $p->paid_at?->format('Y-m-d H:i') ?? '—' }}</td>
                        <td class="px-4 py-2 text-right">
                            <form action="{{ route('admin.finance.payment.status', $p) }}" method="POST" class="inline">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="text-sm rounded border border-slate-300 py-1">
                                    @foreach(['pending','completed','failed'] as $s)
                                        <option value="{{ $s }}" {{ $p->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No payments found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-2 border-t">{{ $payments->links() }}</div>
    </div>
@endsection
