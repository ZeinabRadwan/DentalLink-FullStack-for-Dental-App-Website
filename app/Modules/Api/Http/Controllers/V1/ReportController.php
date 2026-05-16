<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends BaseApiController
{
    public function __construct(
        protected ReportingService $reporting
    ) {}

    /**
     * Parse date range from request.
     */
    protected function dateRange(Request $request): array
    {
        $defaultDays = config('reporting.default_days', 30);
        $from = $request->filled('from')
            ? Carbon::parse($request->string('from'))->startOfDay()
            : now()->subDays($defaultDays)->startOfDay();
        $to = $request->filled('to')
            ? Carbon::parse($request->string('to'))->endOfDay()
            : now()->endOfDay();

        return [$from, $to];
    }

    /**
     * List available report types.
     */
    public function index(): JsonResponse
    {
        return $this->success([
            'reports' => [
                'sales',
                'revenue',
                'top-products',
                'top-clinics',
                'orders-timeline',
                'inventory-alerts',
            ],
            'query_params' => [
                'from' => 'Date (Y-m-d) - start of period',
                'to' => 'Date (Y-m-d) - end of period',
            ],
        ]);
    }

    /**
     * Get a single report by type. Query: from, to (optional).
     */
    public function show(Request $request, string $type): JsonResponse
    {
        [$from, $to] = $this->dateRange($request);

        $data = match ($type) {
            'sales' => $this->reporting->sales($from, $to),
            'revenue' => $this->reporting->revenue($from, $to),
            'top-products' => $this->reporting->topProducts($from, $to),
            'top-clinics' => $this->reporting->topClinics($from, $to),
            'orders-timeline' => $this->reporting->ordersTimeline($from, $to, (string) $request->input('group_by', 'day')),
            'inventory-alerts' => $this->reporting->inventoryAlerts($request->filled('threshold') ? $request->integer('threshold') : null),
            default => null,
        };

        if ($data === null) {
            return $this->error('Unknown report type', 404);
        }

        return $this->success([
            'type' => $type,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'data' => $data,
        ]);
    }
}
