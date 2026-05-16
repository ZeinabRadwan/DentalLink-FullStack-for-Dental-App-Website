<?php

namespace App\Exports;

use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersTimelineReportExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected Carbon $from,
        protected Carbon $to
    ) {}

    public function collection(): Collection
    {
        $service = app(ReportingService::class);
        $data = $service->ordersTimeline($this->from, $this->to);

        return collect($data['timeline'])->map(fn ($row) => [
            $row['period'],
            $row['order_count'],
            $row['total_revenue'],
        ]);
    }

    public function headings(): array
    {
        return ['Period', 'Order count', 'Total revenue'];
    }
}
