<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceiptItem extends Model
{
    protected $guarded = [];

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function accountHead()
    {
        return $this->belongsTo(AccountHead::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function serialNumbers()
    {
        return $this->hasMany(
            SerialNumber::class,
            'receipt_item_id'
        );
    }

    /**
     * All serials bought with this purchase item, also after they were sold.
     */
    public function purchasedSerials()
    {
        return $this->hasMany(SerialNumber::class, 'purchase_item_id');
    }

    /**
     * Split a VAT-inclusive PO value into its base price and VAT amount.
     *
     * @return array{base_price: float, vat_amount: float}
     */
    public static function splitVat(float $poValue, float $vatPercent): array
    {
        $basePrice = $vatPercent > 0 ? ($poValue * 100) / (100 + $vatPercent) : $poValue;

        return ['base_price' => $basePrice, 'vat_amount' => $poValue - $basePrice];
    }

    /**
     * Unit prices of the item. Items saved before the VAT columns were used
     * only have a rate, which then is the PO value without VAT.
     *
     * @return array{po_value: float, vat_percent: float, base_price: float, vat_amount: float}
     */
    public function priceBreakdown(): array
    {
        $isLegacy = (float) $this->po_value === 0.0;

        return [
            'po_value' => (float) ($isLegacy ? $this->rate : $this->po_value),
            'vat_percent' => (float) $this->vat_percent,
            'base_price' => (float) ($isLegacy ? $this->rate : $this->base_price),
            'vat_amount' => (float) $this->vat_amount,
        ];
    }
}
