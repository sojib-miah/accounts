<?php

namespace App\Exports;

use App\Support\DashboardOverview;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardSummarySheet implements FromArray, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private DashboardOverview $overview) {}

    public function title(): string
    {
        return 'Dashboard Summary';
    }

    public function array(): array
    {
        $summary = $this->overview->summary();

        return [
            [config('app.name')],
            ['Financial Dashboard Report'],
            ['Generated', now()->format('d M Y h:i A')],
            [],
            ['Financial Summary'],
            ['Today Income', $summary['todayIncome']],
            ['Today Expense', $summary['todayExpense']],
            ['Total Income', $summary['totalIncome']],
            ['Total Expense', $summary['totalExpense']],
            ['Net Profit', $summary['grossProfit']],
            ['Current Balance', $summary['currentBalance']],
            ['Customer Due', $summary['totalReceivable']],
            ['Supplier Due', $summary['totalPayable']],
            [],
            ['Statistics'],
            ['Customers', $summary['totalCustomer']],
            ['Suppliers', $summary['totalSupplier']],
            ['Branches', $summary['totalBranch']],
            ['Receipts', $summary['totalReceipts']],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:B2');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(20);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A5:B5')->getFont()->setBold(true);
        $sheet->getStyle('A15:B15')->getFont()->setBold(true);

        return [];
    }
}
