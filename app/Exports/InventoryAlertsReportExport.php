<?php

namespace App\Exports;

use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InventoryAlertsReportExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected ?Carbon $from = null,
        protected ?Carbon $to = null
    ) {}

    public function collection(): Collection
    {
        $service = app(ReportingService::class);
        $data = $service->inventoryAlerts();

        $rows = collect();
        foreach ($data['products'] as $p) {
            $rows->push(['Product', $p['id'], $p['name'], $p['sku'], $p['stock_quantity'], $p['alert']]);
        }
        foreach ($data['variants'] as $v) {
            $rows->push(['Variant', $v['id'], $v['product_name'] . ' – ' . $v['name'], $v['sku'], $v['stock_quantity'], $v['alert']]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['Type', 'ID', 'Name', 'SKU', 'Stock quantity', 'Alert'];
    }
}
