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

class SupplierSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(private DashboardOverview $overview) {}

    public function title(): string
    {
        return 'Suppliers';
    }

    public function collection(): Collection
    {
        return $this->overview->parties(['Supplier', 'Both', 'Expense'])->orderBy('name')
            ->get();
    }

    public function headings(): array
    {
        return [

            'Supplier ID',

            'Supplier Name',

            'Phone',

            'Email',

            'Address',

            'Expense Receipts',

            'Total Expense',

            'Paid Amount',

            'Due Amount',

            'Status',

        ];
    }

    public function map($party): array
    {
        $totals = Receipt::netTotals(Receipt::where('party_id', $party->id)->whereIn('type', ['Purchase-Order', 'Expense'])->where('status', 'Completed'));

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
            ->setARGB('DC3545');

        $sheet->getStyle('A1:J1')
            ->getFont()
            ->getColor()
            ->setARGB('FFFFFF');

        $sheet->freezePane('A2');

        return [];
    }
}
