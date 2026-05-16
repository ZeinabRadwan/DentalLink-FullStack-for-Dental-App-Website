<?php

namespace App\Modules\Api\Http\Controllers\V1;

use Illuminate\Http\JsonResponse;

/**
 * API health and info endpoint (no auth required).
 */
class HealthController extends BaseApiController
{
    /**
     * Health check for mobile app and monitoring.
     */
    public function index(): JsonResponse
    {
        return $this->success([
            'status' => 'ok',
            'app' => config('app.name'),
            'version' => $this->version,
            'timestamp' => now()->toIso8601String(),
        ], 'DentalLink API');
    }
}
