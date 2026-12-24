<?php

namespace App\Support;

use App\Models\Receipt;
use InvalidArgumentException;

class ReceiptNumberGenerator
{
    /**
     * @param  'receipt_no'|'so_no'|'dm_no'|'inv_no'|'po_no'  $column
     */
    public function next(string $column): string
    {
        if (! in_array($column, ['receipt_no', 'so_no', 'dm_no', 'inv_no', 'po_no'], true)) {
            throw new InvalidArgumentException('Unsupported receipt number column.');
        }

        $numberPrefix = match ($column) {
            'receipt_no' => 'RC-',
            'so_no' => 'SO-',
            'dm_no' => 'DM-',
            'inv_no' => 'INV-',
            'po_no' => 'PO-',
        }.now()->format('Ym');
        $lastNumber = Receipt::query()
            ->where($column, 'like', $numberPrefix.'%')
            ->lockForUpdate()
            ->orderByDesc($column)
            ->value($column);
        $sequence = $lastNumber ? ((int) substr((string) $lastNumber, strlen($numberPrefix)) + 1) : 1;

        return $numberPrefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
