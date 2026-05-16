<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\InvoiceResource;
use App\Models\Order;
use App\Services\InvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends BaseApiController
{
    /**
     * Get invoice for an order (must be user's order).
     */
    public function show(Request $request, Order $order): JsonResponse
    {
        if ((int) $order->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        $invoice = $order->invoices()->first();
        if (!$invoice) {
            return $this->error('No invoice for this order.', 404);
        }
        return $this->success(new InvoiceResource($invoice));
    }

    /**
     * Download invoice PDF (generates if not exists).
     */
    public function download(Request $request, Order $order): StreamedResponse|JsonResponse
    {
        if ((int) $order->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        $invoice = $order->invoices()->first();
        if (!$invoice) {
            return $this->error('No invoice for this order.', 404);
        }
        $path = app(InvoiceService::class)->getPdfPath($invoice);
        return response()->streamDownload(
            function () use ($path) {
                readfile($path);
            },
            $invoice->invoice_number . '.pdf',
            ['Content-Type' => 'application/pdf'],
            'attachment'
        );
    }
}
