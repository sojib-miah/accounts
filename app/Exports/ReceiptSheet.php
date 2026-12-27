<?php

namespace App\Exports;

use App\Support\DashboardOverview;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReceiptSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(private DashboardOverview $overview) {}

    public function title(): string
    {
        return 'Receipts';
    }

    public function collection(): Collection
    {
        return $this->overview->receipts()->with(['branch', 'party', 'creator'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Receipt No',
            'Type',
            'Date',
            'Party',
            'Branch',
            'Total Qty',
            'Sub Total',
            'Discount',
            'VAT',
            'Total Amount',
            'Paid',
            'Due',
            'Payment Status',
            'Receipt Status',
            'Created By',
            'Created At',
        ];
    }

    public function map($receipt): array
    {
        return [
            document_number($receipt->receipt_no, 'RC-'),
            $receipt->type,
            Carbon::parse($receipt->receipt_date)->format('d-m-Y'),
            $receipt->party->name ?? $receipt->customer_name,
            $receipt->branch->name ?? '',
            $receipt->total_qty,
            $receipt->sub_total,
            $receipt->discount,
            $receipt->vat_total,
            $receipt->total_amount,
            $receipt->paid_amount,
            $receipt->due_amount,
            $receipt->payment_status,
            $receipt->status,
            $receipt->creator->name ?? '',
            optional($receipt->created_at)->format('d-m-Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:P1')->getFont()->setBold(true);
        $sheet->getStyle('A1:P1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('4F46E5');
        $sheet->getStyle('A1:P1')->getFont()->getColor()->setARGB('FFFFFF');
        $sheet->freezePane('A2');

        return [];
    }
}
