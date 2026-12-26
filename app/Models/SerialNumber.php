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
