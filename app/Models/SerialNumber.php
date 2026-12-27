<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SerialNumber extends Model
{
    protected $guarded = [];

    protected $casts = [
        'receive_date' => 'date',
        'sale_date' => 'date',
    ];

    /**
     * Serials are only created by a purchase, so the first item is the source.
     */
    protected static function booted(): void
    {
        static::creating(function (SerialNumber $serial) {
            $serial->purchase_item_id ??= $serial->receipt_item_id;
        });
    }

    /**
     * Put the serials sold on a sales order back in stock and link them to
     * their purchase again.
     */
    public static function releaseFrom(Receipt $salesOrder, int $userId): void
    {
        $serials = self::where('receipt_id', $salesOrder->id)->get();
        $purchases = ReceiptItem::whereIn('id', $serials->pluck('purchase_item_id')->filter())->pluck('receipt_id', 'id');

        foreach ($serials as $serial) {
            $serial->update([
                'status' => 'Available',
                'sale_date' => null,
                'receipt_id' => $purchases[$serial->purchase_item_id] ?? null,
                'receipt_item_id' => $purchases->has($serial->purchase_item_id) ? $serial->purchase_item_id : null,
                'updated_by' => $userId,
            ]);
        }
    }

    /**
     * Limit the query to one owner: the company, or the creating user when
     * that user does not belong to a company.
     */
    public function scopeOwnedBy(Builder $query, ?int $companyId, ?int $userId): Builder
    {
        if ($companyId) {
            return $query->where('company_id', $companyId);
        }

        return $query->whereNull('company_id')->where('created_by', $userId);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }

    public function receiptItem()
    {
        return $this->belongsTo(ReceiptItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
