<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReceiptListExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private Builder $receipts) {}

    public function query(): Builder
    {
        return $this->receipts->with(['company', 'branch', 'party', 'customerCompany', 'items.product', 'items.accountHead']);
    }

    public function headings(): array
    {
        return [
            __('common.receipt_no'),
            __('common.date'),
            __('common.company_name'),
            __('common.branch'),
            __('common.customer_supplier'),
            __('common.item_name'),
            __('common.total_qty'),
            __('common.sub_total'),
            __('common.discount'),
            __('common.vat'),
            __('common.grand_total'),
            __('common.paid'),
            __('common.due'),
            __('common.payment_status'),
            __('common.status_label'),
        ];
    }

    public function map($receipt): array
    {
        return [
            document_number($receipt->receipt_no, 'RC-'),
            $receipt->getRawOriginal('receipt_date'),
            $receipt->company?->name,
            $receipt->branch?->name,
            $receipt->party?->name ?? $receipt->customerCompany?->name ?? $receipt->customer_name,
            $receipt->items->map(fn ($item) => $item->product?->name ?? $item->accountHead?->name ?? $item->details)->filter()->implode(', '),
            $receipt->total_qty,
            $receipt->sub_total,
            $receipt->discount,
            $receipt->vat_total,
            $receipt->total_amount,
            $receipt->paid_amount,
            $receipt->due_amount,
            $receipt->payment_status,
            $receipt->status,
        ];
    }
}
