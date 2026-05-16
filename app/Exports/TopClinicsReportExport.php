<?php

namespace App\Exports;

use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TopClinicsReportExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected Carbon $from,
        protected Carbon $to
    ) {}

    public function collection(): Collection
    {
        $service = app(ReportingService::class);
        $data = $service->topClinics($this->from, $this->to);

        return collect($data['items'])->map(fn ($row) => [
            $row['clinic_id'],
            $row['clinic_name'],
            $row['order_count'],
            $row['total_revenue'],
        ]);
    }

    public function headings(): array
    {
        return ['Clinic ID', 'Clinic name', 'Order count', 'Total revenue'];
    }
}
