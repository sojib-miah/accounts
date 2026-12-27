<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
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
     * VAT rates used on the receipt: those of its items, or else the rate of
     * the whole receipt, which is charged after the discount.
     *
     * @return list<float>
     */
    public function vatPercents(): array
    {
        $itemPercents = $this->items->pluck('vat_percent')->map(fn ($percent): float => (float) $percent)->unique()->sort()->values();

        if ($itemPercents->max() > 0) {
            return $itemPercents->all();
        }

        $balance = (float) $this->sub_total - (float) $this->discount;

        return [$balance > 0 ? round($this->vat_total / $balance * 100, 2) : 0.0];
    }

    /**
     * Payment columns for a new total; what is already paid stays paid.
     *
     * @return array{paid_amount: float, due_amount: float, payment_status: string}
     */
    public function paymentStateFor(float $totalAmount): array
    {
        $paid = round((float) $this->paid_amount, 2);
        $due = round($totalAmount - $paid, 2);

        if ($due < 0) {
            throw new \DomainException(__('messages.total_below_paid_amount', ['paid' => format_number($paid, 2)]));
        }

        return [
            'paid_amount' => $paid,
            'due_amount' => $due,
            'payment_status' => $paid <= 0 ? 'Pending' : ($due > 0 ? 'Partial' : 'Paid'),
        ];
    }

    /**
     * Totals of the given orders after their completed returns: what was
     * really sold or bought, paid (minus refunds) and is still due.
     *
     * @return array{total_orders: int, total_qty: float, total_amount: float, total_returns: float, total_discount: float, total_vat: float, total_paid: float, total_due: float}
     */
    public static function netTotals(Builder $orders): array
    {
        $columns = 'COUNT(*) as orders, COALESCE(SUM(total_qty), 0) as qty, COALESCE(SUM(total_amount), 0) as amount, COALESCE(SUM(discount), 0) as discount,
            COALESCE(SUM(total_amount - sub_total + discount), 0) as vat, COALESCE(SUM(paid_amount), 0) as paid, COALESCE(SUM(due_amount), 0) as due';
        $sums = (clone $orders)->setEagerLoads([])->reorder()->selectRaw($columns)->toBase()->first();
        $returns = self::where('status', 'Completed')
            ->whereIn('original_receipt_id', (clone $orders)->setEagerLoads([])->reorder()->select('receipts.id'))
            ->selectRaw($columns)->toBase()->first();

        return [
            'total_orders' => (int) $sums->orders,
            'total_qty' => (float) $sums->qty - (float) $returns->qty,
            'total_amount' => round((float) $sums->amount - (float) $returns->amount, 2),
            'total_returns' => (float) $returns->amount,
            'total_discount' => round((float) $sums->discount - (float) $returns->discount, 2),
            'total_vat' => round((float) $sums->vat - (float) $returns->vat, 2),
            'total_paid' => round((float) $sums->paid - (float) $returns->paid, 2),
            'total_due' => (float) $sums->due,
        ];
    }

    /**
     * Value of the goods given back on this order and the money refunded for them.
     *
     * @return array{total_amount: float, paid_amount: float}
     */
    public function returnedTotals(): array
    {
        $returns = $this->returns->where('status', 'Completed');

        return ['total_amount' => (float) $returns->sum('total_amount'), 'paid_amount' => (float) $returns->sum('paid_amount')];
    }

    /**
     * Totals under a report table: completed receipts net of returns. Drafts and
     * cancelled receipts only add up when the list shows nothing else.
     *
     * @param  Collection<int, Receipt>  $receipts
     * @return array{total_amount: float, paid_amount: float, due_amount: float}
     */
    public static function pageTotals(Collection $receipts): array
    {
        $receipts->loadMissing('returns');
        $completed = $receipts->where('status', 'Completed');
        $counted = $completed->isEmpty() ? $receipts : $completed;
        $returned = fn (string $column): float => (float) $counted->sum(fn (Receipt $receipt): float => $receipt->returnedTotals()[$column]);

        return [
            'total_amount' => round((float) $counted->sum('total_amount') - $returned('total_amount'), 2),
            'paid_amount' => round((float) $counted->sum('paid_amount') - $returned('paid_amount'), 2),
            'due_amount' => (float) $counted->sum('due_amount'),
        ];
    }

    /**
     * The status to show on a printed document.
     */
    public function getDocumentStatusAttribute(): string
    {
        return $this->status === 'Cancelled' ? 'Cancelled' : ($this->payment_status ?? 'Pending');
    }

    public function isReturn(): bool
    {
        return in_array($this->type, ['Sales-Return', 'Purchase-Return'], true);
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
