<?php

namespace App\Exports;

use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RevenueReportExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected Carbon $from,
        protected Carbon $to
    ) {}

    public function collection(): Collection
    {
        $service = app(ReportingService::class);
        $data = $service->revenue($this->from, $this->to);

        return collect($data['by_date'])->map(fn ($row) => [
            $row['date'],
            $row['total'],
            $row['order_count'],
        ]);
    }

    public function headings(): array
    {
        return ['Date', 'Revenue', 'Order count'];
    }
}
