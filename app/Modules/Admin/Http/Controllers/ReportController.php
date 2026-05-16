<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends BaseAdminController
{
    public function __construct(
        protected ReportingService $reporting
    ) {}

    /**
     * Parse date range from request or use default.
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
     * Reports dashboard with charts and date filters.
     */
    public function index(Request $request): View
    {
        [$from, $to] = $this->dateRange($request);

        $sales = $this->reporting->sales($from, $to);
        $revenue = $this->reporting->revenue($from, $to);
        $topProducts = $this->reporting->topProducts($from, $to);
        $topClinics = $this->reporting->topClinics($from, $to);
        $ordersTimeline = $this->reporting->ordersTimeline($from, $to, 'day');
        $inventoryAlerts = $this->reporting->inventoryAlerts();

        return $this->view('reports.index', [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'sales' => $sales,
            'revenue' => $revenue,
            'topProducts' => $topProducts,
            'topClinics' => $topClinics,
            'ordersTimeline' => $ordersTimeline,
            'inventoryAlerts' => $inventoryAlerts,
        ]);
    }

    /**
     * Export report as Excel.
     */
    public function exportExcel(Request $request, string $type): StreamedResponse
    {
        [$from, $to] = $this->dateRange($request);

        $exportClass = match ($type) {
            'sales' => \App\Exports\SalesReportExport::class,
            'revenue' => \App\Exports\RevenueReportExport::class,
            'top-products' => \App\Exports\TopProductsReportExport::class,
            'top-clinics' => \App\Exports\TopClinicsReportExport::class,
            'orders-timeline' => \App\Exports\OrdersTimelineReportExport::class,
            'inventory-alerts' => \App\Exports\InventoryAlertsReportExport::class,
            default => null,
        };

        if (!$exportClass) {
            abort(404, 'Unknown report type');
        }

        $filename = "report-{$type}-{$from->format('Y-m-d')}-{$to->format('Y-m-d')}.xlsx";

        return \Maatwebsite\Excel\Facades\Excel::download(
            new $exportClass($from, $to),
            $filename,
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    /**
     * Export report as PDF.
     */
    public function exportPdf(Request $request, string $type): Response
    {
        [$from, $to] = $this->dateRange($request);

        $data = match ($type) {
            'sales' => ['sales' => $this->reporting->sales($from, $to), 'from' => $from, 'to' => $to],
            'revenue' => ['revenue' => $this->reporting->revenue($from, $to), 'from' => $from, 'to' => $to],
            'top-products' => ['data' => $this->reporting->topProducts($from, $to), 'from' => $from, 'to' => $to],
            'top-clinics' => ['data' => $this->reporting->topClinics($from, $to), 'from' => $from, 'to' => $to],
            'orders-timeline' => ['data' => $this->reporting->ordersTimeline($from, $to), 'from' => $from, 'to' => $to],
            'inventory-alerts' => ['data' => $this->reporting->inventoryAlerts(), 'from' => null, 'to' => null],
            default => null,
        };

        if ($data === null) {
            abort(404, 'Unknown report type');
        }

        $html = view('admin.reports.pdf.' . str_replace('-', '_', $type), $data)->render();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        $pdf->setPaper('a4', 'portrait');

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="report-' . $type . '-' . ($from ? $from->format('Y-m-d') : date('Y-m-d')) . '.pdf"',
        ]);
    }
}
