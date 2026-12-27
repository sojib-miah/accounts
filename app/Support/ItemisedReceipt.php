<?php

namespace App\Support;

use Exception;

/**
 * Totals of a receipt whose VAT is one percentage on the whole receipt
 * (expense, income and challan). Amounts are always calculated here and
 * never taken from the browser.
 */
class ItemisedReceipt
{
    /**
     * @return array{items: list<array<string, mixed>>, totals: array{total_qty: float, sub_total: float, discount: float, vat: float, total_amount: float}}
     */
    public static function calculate(?string $itemsJson, mixed $discount, mixed $vatPercent): array
    {
        $rows = json_decode((string) $itemsJson, true);
        if (! is_array($rows) || $rows === []) {
            throw new Exception(__('messages.please_add_at_least_one_item'));
        }

        $items = [];
        foreach (array_values($rows) as $index => $row) {
            $number = ['number' => $index + 1];
            $qty = $row['qty'] ?? 1;
            $rate = $row['rate'] ?? (is_numeric($qty) && $qty > 0 ? (float) ($row['amount'] ?? 0) / $qty : 0);
            if (empty($row['category_id']) || empty($row['account_head_id'])) {
                throw new Exception(__('messages.item_needs_category_and_head', $number));
            }
            if (! is_numeric($qty) || $qty <= 0 || ! is_numeric($rate) || $rate < 0) {
                throw new Exception(__('messages.item_has_invalid_qty_or_rate', $number));
            }
            $qty = round((float) $qty, 2);
            $rate = round((float) $rate, 2);
            $items[] = [
                'category_id' => $row['category_id'],
                'account_head_id' => $row['account_head_id'],
                'qty' => $qty,
                'rate' => $rate,
                'amount' => round($qty * $rate, 2),
                'details' => $row['details'] ?? null,
            ];
        }

        $discount = $discount ?? 0;
        $vatPercent = $vatPercent ?? 0;
        $subTotal = round(array_sum(array_column($items, 'amount')), 2);
        if (! is_numeric($discount) || $discount < 0 || round((float) $discount, 2) > $subTotal) {
            throw new Exception(__('messages.discount_must_be_within_subtotal'));
        }
        if (! is_numeric($vatPercent) || $vatPercent < 0) {
            throw new Exception(__('messages.vat_cannot_be_negative'));
        }
        $discount = round((float) $discount, 2);
        $vatPercent = round((float) $vatPercent, 2);
        $taxable = $subTotal - $discount;

        return ['items' => $items, 'totals' => [
            'total_qty' => array_sum(array_column($items, 'qty')),
            'sub_total' => $subTotal,
            'discount' => $discount,
            'vat' => $vatPercent,
            'total_amount' => round($taxable + round($taxable * $vatPercent / 100, 2), 2),
        ]];
    }
}
