<?php

namespace App\Exports;

use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TopProductsReportExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected Carbon $from,
        protected Carbon $to
    ) {}

    public function collection(): Collection
    {
        $service = app(ReportingService::class);
        $data = $service->topProducts($this->from, $this->to);

        return collect($data['items'])->map(fn ($row) => [
            $row['product_id'],
            $row['product_name'],
            $row['sku'],
            $row['total_quantity'],
            $row['total_revenue'],
        ]);
    }

    public function headings(): array
    {
        return ['Product ID', 'Product name', 'SKU', 'Total quantity', 'Total revenue'];
    }
}
