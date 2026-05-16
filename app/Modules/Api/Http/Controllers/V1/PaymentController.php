<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\PaymentResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends BaseApiController
{
    /**
     * List available payment methods.
     */
    public function methods(): JsonResponse
    {
        $methods = collect(config('payment.methods', []))
            ->filter(fn ($m) => $m['enabled'] ?? true)
            ->map(fn ($m, $key) => ['id' => $key, 'name' => $m['name'] ?? $key])
            ->values();
        return $this->success($methods);
    }

    /**
     * List payments for an order (must be user's order).
     */
    public function index(Request $request, Order $order): JsonResponse
    {
        if ((int) $order->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        $payments = $order->payments()->orderByDesc('created_at')->get();
        return $this->success(PaymentResource::collection($payments));
    }
}
