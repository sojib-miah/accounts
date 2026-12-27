<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    protected $guarded = [];

    /**
     * Take back everything a receipt did to the stock and remove its rows.
     * Later rows keep a correct running balance.
     */
    public static function reverseFor(Receipt $receipt): void
    {
        foreach (self::where('receipt_id', $receipt->id)->lockForUpdate()->get() as $transaction) {
            $change = (float) $transaction->stock_in - (float) $transaction->stock_out;
            Product::where('id', $transaction->product_id)->lockForUpdate()->first()?->decrement('current_stock', $change);
            self::where('product_id', $transaction->product_id)->where('id', '>', $transaction->id)->decrement('balance', $change);
            $transaction->delete();
        }
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
