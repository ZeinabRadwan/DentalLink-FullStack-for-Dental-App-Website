<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Services\MarketingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MarketingController extends BaseApiController
{
    /**
     * Validate a coupon code. Query: code (required), subtotal (required for discount/min order check).
     */
    public function validateCoupon(Request $request): JsonResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'subtotal' => ['required', 'numeric', 'min:0'],
        ]);
        $userId = $request->user()?->id;
        $result = app(MarketingService::class)->validateCoupon(
            $request->code,
            (float) $request->subtotal,
            $userId
        );
        return $this->success([
            'valid' => $result['valid'],
            'discount' => $result['discount'],
            'message' => $result['message'],
            'coupon' => $result['coupon'] ? [
                'code' => $result['coupon']->code,
                'name' => $result['coupon']->name,
                'type' => $result['coupon']->type,
                'value' => (float) $result['coupon']->value,
            ] : null,
        ]);
    }
}
