<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Services\InvoiceService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class FinanceController extends BaseAdminController
{
    public function __construct(
        protected PaymentService $paymentService,
        protected InvoiceService $invoiceService
    ) {}

    /**
     * Financial dashboard statistics.
     */
    public function index(Request $request): View
    {
        $from = $request->filled('from') ? $request->date('from') : now()->startOfMonth();
        $to = $request->filled('to') ? $request->date('to') : now()->endOfDay();

        $completedPayments = Payment::where('status', Payment::STATUS_COMPLETED)
            ->whereBetween('paid_at', [$from, $to]);
        $totalRevenue = (float) (clone $completedPayments)->sum('amount');
        $paymentCount = (clone $completedPayments)->count();

        $pendingPayments = Payment::where('status', Payment::STATUS_PENDING)->sum('amount');
        $pendingPaymentsCount = Payment::where('status', Payment::STATUS_PENDING)->count();

        $revenueByMethod = Payment::where('status', Payment::STATUS_COMPLETED)
            ->whereBetween('paid_at', [$from, $to])
            ->selectRaw('payment_method, sum(amount) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        $invoiceStats = [
            'draft' => Invoice::where('status', Invoice::STATUS_DRAFT)->count(),
            'sent' => Invoice::where('status', Invoice::STATUS_SENT)->count(),
            'paid' => Invoice::where('status', Invoice::STATUS_PAID)->count(),
            'cancelled' => Invoice::where('status', Invoice::STATUS_CANCELLED)->count(),
        ];

        return $this->view('finance.index', compact(
            'totalRevenue', 'paymentCount', 'pendingPayments', 'pendingPaymentsCount',
            'revenueByMethod', 'invoiceStats', 'from', 'to'
        ));
    }

    /**
     * List payments with filters.
     */
    public function payments(Request $request): View
    {
        $query = Payment::with('order:id,order_number,total,customer_email');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }
        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }
        $payments = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        return $this->view('finance.payments', compact('payments'));
    }

    /**
     * Record a new payment (e.g. from order show page).
     */
    public function storePayment(Request $request): RedirectResponse
    {
        $methods = array_keys(config('payment.methods', []));
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'payment_method' => ['required', 'string', 'in:' . implode(',', $methods ?: ['stripe', 'bank_transfer', 'cash', 'card', 'cod'])],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['nullable', 'string', 'size:3'],
            'status' => ['nullable', 'string', 'in:pending,completed,failed'],
            'external_id' => ['nullable', 'string', 'max:255'],
        ]);
        $order = Order::findOrFail($request->order_id);
        $this->paymentService->record(
            $order,
            $request->payment_method,
            (float) $request->amount,
            $request->get('currency', $order->currency),
            $request->get('status', Payment::STATUS_PENDING),
            $request->external_id
        );
        return back()->with('status', 'Payment recorded.');
    }

    /**
     * Update payment status.
     */
    public function updatePaymentStatus(Request $request, Payment $payment): RedirectResponse
    {
        $request->validate(['status' => ['required', 'string', 'in:pending,completed,failed,refunded,partially_refunded']]);
        if ($request->status === Payment::STATUS_COMPLETED) {
            $this->paymentService->markAsCompleted($payment);
        } elseif ($request->status === Payment::STATUS_FAILED) {
            $this->paymentService->markAsFailed($payment);
        } else {
            $payment->update(['status' => $request->status]);
        }
        return back()->with('status', 'Payment status updated.');
    }

    /**
     * List invoices.
     */
    public function invoices(Request $request): View
    {
        $query = Invoice::with('order:id,order_number,customer_email');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $invoices = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        return $this->view('finance.invoices', compact('invoices'));
    }

    /**
     * Show invoice and offer PDF download.
     */
    public function showInvoice(Invoice $invoice): View
    {
        $invoice->load('order.items');
        return $this->view('finance.invoice-show', compact('invoice'));
    }

    /**
     * Download invoice PDF (generate if not exists).
     */
    public function downloadInvoice(Invoice $invoice): Response|RedirectResponse
    {
        $path = $this->invoiceService->getPdfPath($invoice);
        return response()->download($path, $invoice->invoice_number . '.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Regenerate invoice PDF.
     */
    public function regenerateInvoicePdf(Invoice $invoice): RedirectResponse
    {
        $this->invoiceService->generatePdf($invoice);
        return back()->with('status', 'PDF regenerated.');
    }
}
