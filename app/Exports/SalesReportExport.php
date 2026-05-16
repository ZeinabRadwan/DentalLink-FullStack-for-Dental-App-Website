<?php

namespace App\Exports;

use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalesReportExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected Carbon $from,
        protected Carbon $to
    ) {}

    public function collection(): Collection
    {
        $service = app(ReportingService::class);
        $sales = $service->sales($this->from, $this->to);

        return collect([
            [
                $sales['order_count'],
                $sales['total_revenue'],
                $sales['average_order_value'],
                $sales['from'],
                $sales['to'],
            ],
        ]);
    }

    public function headings(): array
    {
        return ['Order count', 'Total revenue', 'Average order value', 'From', 'To'];
    }
}
