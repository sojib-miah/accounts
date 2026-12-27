<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountTransaction extends Model
{
    protected $guarded = [];

    /**
     * Take back everything a receipt did to the accounts and remove its rows.
     * Later rows keep a correct running balance.
     */
    public static function reverseFor(Receipt $receipt): void
    {
        foreach (self::where('receipt_id', $receipt->id)->lockForUpdate()->get() as $transaction) {
            $change = round((float) $transaction->credit - (float) $transaction->debit, 2);
            $account = Account::where('id', $transaction->account_id)->lockForUpdate()->first();

            if ($change > 0 && $account && round((float) $account->current_balance, 2) < $change) {
                throw new \DomainException(__('messages.account_balance_too_low_to_refund', ['account' => $account->account_name]));
            }

            $account?->decrement('current_balance', $change);
            self::where('account_id', $transaction->account_id)->where('id', '>', $transaction->id)->decrement('balance', $change);
            $transaction->delete();
        }
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
