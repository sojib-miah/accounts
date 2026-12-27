<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $guarded = [];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    public function items()
    {
        return $this->hasMany(ReceiptItem::class, 'receipt_id');
    }

    public function payments()
    {
        return $this->hasMany(ReceiptPayment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function supplier()
    {
        return $this->belongsTo(Party::class, 'party_id');
    }

    public function serialNumbers()
    {
        return $this->hasMany(SerialNumber::class);
    }

    public function customerCompany()
    {
        return $this->belongsTo(CustomerCompany::class, 'customer_company_id');
    }

    protected static function booted(): void
    {
        static::saving(function ($model) {
            if (
                in_array($model->type, ['Expense', 'Sales-Order', 'Direct-Income'])
                && $model->payment_status !== 'Pending'
            ) {
                $model->status = 'Completed';
            }
        });
    }

    public function originalReceipt()
    {
        return $this->belongsTo(Receipt::class, 'original_receipt_id');
    }

    public function returns()
    {
        return $this->hasMany(Receipt::class, 'original_receipt_id');
    }

    /**
     * VAT of the whole receipt in money. The "vat" column holds a percentage,
     * an amount or 0 depending on the receipt type; the totals always agree.
     */
    public function getVatTotalAttribute(): float
    {
        return max(0, round((float) $this->total_amount - (float) $this->sub_total + (float) $this->discount, 2));
    }

    /**
     * Whether goods of this receipt were given back with a completed return.
     */
    public function hasReturns(): bool
    {
        return $this->returns()->where('status', 'Completed')->exists();
    }

    /**
     * Whether units of this received purchase already left the stock.
     */
    public function hasSoldUnits(): bool
    {
        if ($this->type !== 'Purchase-Order' || ! $this->is_receive) {
            return false;
        }

        return SerialNumber::whereIn('purchase_item_id', $this->items()->select('id'))->where('status', '!=', 'Available')->exists()
            || $this->items()->with('product')->get()->contains(fn (ReceiptItem $item): bool => (float) $item->product?->current_stock < (float) $item->qty);
    }
}
