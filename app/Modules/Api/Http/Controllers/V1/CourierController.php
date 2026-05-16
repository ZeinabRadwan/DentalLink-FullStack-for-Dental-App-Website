<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\CourierResource;
use Illuminate\Http\JsonResponse;

class CourierController extends BaseApiController
{
    /**
     * List active couriers (public).
     */
    public function index(): JsonResponse
    {
        $couriers = \App\Models\Courier::active()->orderBy('name')->get();
        return $this->success(CourierResource::collection($couriers));
    }
}
