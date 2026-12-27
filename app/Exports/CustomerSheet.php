<?php

namespace App\Exports;

use App\Models\Receipt;
use App\Support\DashboardOverview;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CustomerSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(private DashboardOverview $overview) {}

    public function title(): string
    {
        return 'Customers';
    }

    public function collection(): Collection
    {
        return $this->overview->parties(['Customer', 'Both', 'Income'])->orderBy('name')
            ->get();
    }

    public function headings(): array
    {
        return [

            'Customer ID',

            'Customer Name',

            'Phone',

            'Email',

            'Address',

            'Receipt',

            'Income',

            'Paid',

            'Due',

            'Status',

        ];
    }

    public function map($party): array
    {

        $totals = Receipt::netTotals(Receipt::where('party_id', $party->id)->whereIn('type', ['Sales-Order', 'Direct-Income', 'Income'])->where('status', 'Completed'));

        return [

            $party->id,

            $party->name,

            $party->phone,

            $party->email,

            $party->address,

            $totals['total_orders'],

            $totals['total_amount'],

            $totals['total_paid'],

            $totals['total_due'],

            $party->status,

        ];
    }

    public function styles(Worksheet $sheet)
    {

        $sheet->getStyle('A1:J1')
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('A1:J1')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID);

        $sheet->getStyle('A1:J1')
            ->getFill()
            ->getStartColor()
            ->setARGB('198754');

        $sheet->getStyle('A1:J1')
            ->getFont()
            ->getColor()
            ->setARGB('FFFFFF');

        $sheet->freezePane('A2');

        return [];
    }
}
