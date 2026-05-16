<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf as PdfFacade;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class InvoiceService
{
    /**
     * Auto-create a draft invoice for an order (e.g. when order is created).
     */
    public function createForOrder(Order $order): Invoice
    {
        if ($order->invoices()->exists()) {
            return $order->invoices()->first();
        }
        return $order->invoices()->create([
            'invoice_number' => $this->generateInvoiceNumber(),
            'status' => Invoice::STATUS_DRAFT,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays((int) config('payment.invoice_due_days', 30))->toDateString(),
            'subtotal' => $order->subtotal,
            'tax_amount' => $order->tax_amount,
            'total' => $order->total,
            'currency' => $order->currency,
        ]);
    }

    public function markAsSent(Invoice $invoice): Invoice
    {
        if ($invoice->status !== Invoice::STATUS_DRAFT) {
            throw new InvalidArgumentException('Only draft invoices can be marked as sent.');
        }
        $invoice->update(['status' => Invoice::STATUS_SENT]);
        return $invoice->fresh();
    }

    public function markAsPaid(Invoice $invoice): Invoice
    {
        $invoice->update(['status' => Invoice::STATUS_PAID]);
        return $invoice->fresh();
    }

    /**
     * If order total is fully covered by completed payments, mark invoice as paid.
     */
    public function markAsPaidIfFullyPaid(Order $order): void
    {
        $invoice = $order->invoices()->whereIn('status', [Invoice::STATUS_DRAFT, Invoice::STATUS_SENT])->first();
        if (!$invoice) {
            return;
        }
        $totalPaid = app(PaymentService::class)->totalPaidForOrder($order);
        if ($totalPaid >= (float) $order->total) {
            $this->markAsPaid($invoice);
        }
    }

    /**
     * Generate PDF and store; update invoice pdf_path.
     */
    public function generatePdf(Invoice $invoice): string
    {
        $invoice->load(['order.items', 'order.user']);
        $html = view('invoices.pdf', ['invoice' => $invoice])->render();
        $pdf = PdfFacade::loadHTML($html);
        $filename = 'invoices/' . $invoice->invoice_number . '.pdf';
        Storage::disk('local')->put($filename, $pdf->output());
        $invoice->update(['pdf_path' => $filename]);
        return $filename;
    }

    /**
     * Get full path to stored PDF (or generate if missing).
     */
    public function getPdfPath(Invoice $invoice): string
    {
        if (!$invoice->pdf_path || !Storage::disk('local')->exists($invoice->pdf_path)) {
            $this->generatePdf($invoice);
        }
        return Storage::disk('local')->path($invoice->pdf_path);
    }

    protected function generateInvoiceNumber(): string
    {
        $prefix = 'INV-';
        $seq = (Invoice::max('id') ?? 0) + 1;
        return $prefix . now()->format('Ymd') . '-' . str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }
}
