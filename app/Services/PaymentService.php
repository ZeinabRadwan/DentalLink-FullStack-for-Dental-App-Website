<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PaymentService
{
    /**
     * Record a payment for an order.
     */
    public function record(
        Order $order,
        string $paymentMethod,
        float $amount,
        string $currency = 'EGP',
        string $status = Payment::STATUS_PENDING,
        ?string $externalId = null,
        ?array $metadata = null
    ): Payment {
        $payment = $order->payments()->create([
            'payment_method' => $paymentMethod,
            'amount' => $amount,
            'currency' => $currency,
            'status' => $status,
            'external_id' => $externalId,
            'metadata' => $metadata,
            'paid_at' => $status === Payment::STATUS_COMPLETED ? now() : null,
        ]);

        if ($status === Payment::STATUS_COMPLETED) {
            app(InvoiceService::class)->markAsPaidIfFullyPaid($order);
        }

        return $payment;
    }

    public function markAsCompleted(Payment $payment): Payment
    {
        if ($payment->status === Payment::STATUS_COMPLETED) {
            return $payment;
        }
        $payment->update([
            'status' => Payment::STATUS_COMPLETED,
            'paid_at' => now(),
        ]);
        app(InvoiceService::class)->markAsPaidIfFullyPaid($payment->order);
        return $payment->fresh();
    }

    public function markAsFailed(Payment $payment): Payment
    {
        $payment->update(['status' => Payment::STATUS_FAILED]);
        return $payment->fresh();
    }

    public function refund(Payment $payment, ?float $amount = null): Payment
    {
        if (!in_array($payment->status, [Payment::STATUS_COMPLETED, Payment::STATUS_PARTIALLY_REFUNDED], true)) {
            throw new InvalidArgumentException('Only completed or partially refunded payments can be refunded.');
        }
        $refundAmount = $amount ?? (float) $payment->amount;
        if ($refundAmount <= 0 || $refundAmount > (float) $payment->amount) {
            throw new InvalidArgumentException('Invalid refund amount.');
        }

        $newStatus = $refundAmount >= (float) $payment->amount
            ? Payment::STATUS_REFUNDED
            : Payment::STATUS_PARTIALLY_REFUNDED;

        $payment->update([
            'status' => $newStatus,
            'metadata' => array_merge($payment->metadata ?? [], [
                'refunded_at' => now()->toIso8601String(),
                'refund_amount' => $refundAmount,
            ]),
        ]);
        return $payment->fresh();
    }

    /**
     * Total paid amount for an order (completed payments).
     */
    public function totalPaidForOrder(Order $order): float
    {
        return (float) $order->payments()
            ->where('status', Payment::STATUS_COMPLETED)
            ->sum('amount');
    }
}
