<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .header { margin-bottom: 30px; border-bottom: 2px solid #1e293b; padding-bottom: 15px; }
        .header h1 { margin: 0; font-size: 24px; color: #1e293b; }
        .header .app { color: #64748b; font-size: 14px; }
        .meta { margin-bottom: 25px; }
        .meta table { width: 100%; }
        .meta td { padding: 4px 0; }
        .meta .label { color: #64748b; width: 120px; }
        .bill-to { margin-bottom: 25px; }
        .bill-to h3 { margin: 0 0 8px 0; font-size: 14px; color: #1e293b; }
        .bill-to p { margin: 2px 0; }
        table.items { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table.items th { text-align: left; padding: 10px 8px; background: #f1f5f9; border-bottom: 2px solid #e2e8f0; font-size: 11px; text-transform: uppercase; color: #475569; }
        table.items td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; }
        table.items .num { text-align: right; }
        .totals { margin-top: 20px; }
        .totals table { margin-left: auto; width: 280px; }
        .totals td { padding: 6px 12px; }
        .totals .label { text-align: right; color: #64748b; }
        .totals .amount { text-align: right; font-weight: bold; }
        .totals .grand-total { font-size: 16px; border-top: 2px solid #1e293b; }
        .footer { margin-top: 40px; padding-top: 15px; border-top: 1px solid #e2e8f0; font-size: 10px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <span class="app">Invoice</span>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td class="label">Invoice number</td>
                <td><strong>{{ $invoice->invoice_number }}</strong></td>
            </tr>
            <tr>
                <td class="label">Order number</td>
                <td>{{ $invoice->order->order_number }}</td>
            </tr>
            <tr>
                <td class="label">Issue date</td>
                <td>{{ $invoice->issue_date?->format('F j, Y') }}</td>
            </tr>
            <tr>
                <td class="label">Due date</td>
                <td>{{ $invoice->due_date?->format('F j, Y') }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td>{{ ucfirst($invoice->status) }}</td>
            </tr>
        </table>
    </div>

    <div class="bill-to">
        <h3>Bill to</h3>
        <p>{{ $invoice->order->customer_email ?? $invoice->order->user?->email ?? '—' }}</p>
        @if($invoice->order->billing_address && is_array($invoice->order->billing_address))
            @foreach($invoice->order->billing_address as $line)
                @if(!empty($line))
                    <p>{{ $line }}</p>
                @endif
            @endforeach
        @endif
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Product</th>
                <th class="num">SKU</th>
                <th class="num">Qty</th>
                <th class="num">Unit price</th>
                <th class="num">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="num">{{ $item->sku ?? '—' }}</td>
                    <td class="num">{{ $item->quantity }}</td>
                    <td class="num">{{ number_format($item->unit_price, 2) }} {{ $invoice->currency }}</td>
                    <td class="num">{{ number_format($item->total_price, 2) }} {{ $invoice->currency }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <table>
            <tr>
                <td class="label">Subtotal</td>
                <td class="amount">{{ number_format($invoice->subtotal, 2) }} {{ $invoice->currency }}</td>
            </tr>
            @if((float) $invoice->order->discount_amount > 0)
                <tr>
                    <td class="label">Discount</td>
                    <td class="amount">-{{ number_format($invoice->order->discount_amount, 2) }} {{ $invoice->currency }}</td>
                </tr>
            @endif
            @if((float) $invoice->order->shipping_amount > 0)
                <tr>
                    <td class="label">Shipping</td>
                    <td class="amount">{{ number_format($invoice->order->shipping_amount, 2) }} {{ $invoice->currency }}</td>
                </tr>
            @endif
            @if((float) $invoice->tax_amount > 0)
                <tr>
                    <td class="label">Tax</td>
                    <td class="amount">{{ number_format($invoice->tax_amount, 2) }} {{ $invoice->currency }}</td>
                </tr>
            @endif
            <tr class="grand-total">
                <td class="label">Total</td>
                <td class="amount">{{ number_format($invoice->total, 2) }} {{ $invoice->currency }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Thank you for your business. This is a computer-generated invoice.</p>
    </div>
</body>
</html>
