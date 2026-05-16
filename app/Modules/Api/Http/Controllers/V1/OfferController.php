<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\OfferResource;
use App\Services\MarketingService;
use Illuminate\Http\JsonResponse;

class OfferController extends BaseApiController
{
    /**
     * List active offers (public).
     */
    public function index(): JsonResponse
    {
        $offers = app(MarketingService::class)->getActiveOffers();
        return $this->success(OfferResource::collection($offers));
    }
}
