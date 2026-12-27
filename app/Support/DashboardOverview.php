<?php

namespace App\Support;

use App\Models\Account;
use App\Models\AccountTransaction;
use App\Models\Branch;
use App\Models\Party;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\ReceiptPayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Figures of the dashboard PDF and Excel file. A normal user only sees the
 * own company, a Super-Admin sees everything.
 */
class DashboardOverview
{
    private const INCOME = ['Sales-Order', 'Direct-Income', 'Income'];

    private const PAYABLE = ['Purchase-Order', 'Expense'];

    private bool $seesEverything;

    public function __construct(private User $user)
    {
        $this->seesEverything = $user->hasRole('Super-Admin');
    }

    public function receipts(): Builder
    {
        return $this->ofCompany(Receipt::query());
    }

    public function payments(): Builder
    {
        return ReceiptPayment::whereHas('receipt', fn (Builder $query) => $this->ofCompany($query));
    }

    public function transactions(): Builder
    {
        return $this->ofCompany(AccountTransaction::query());
    }

    /**
     * @param  list<string>  $types
     */
    public function parties(array $types): Builder
    {
        return Party::whereIn('type', $types)
            ->when(! $this->seesEverything, fn (Builder $query) => $query->where('created_by', $this->user->id));
    }

    /**
     * @return array<string, float|int>
     */
    public function summary(): array
    {
        $cost = fn (string $type): float => (float) ReceiptItem::whereIn('receipt_id', $this->completed()->where('type', $type)->select('id'))
            ->selectRaw('COALESCE(SUM(qty * cost_price), 0) as cost')->value('cost');
        $totalIncome = $this->income($this->completed());
        $totalExpense = (float) $this->completed()->where('type', 'Expense')->sum('total_amount');

        return [
            'todayIncome' => $this->income($this->completed()->whereDate('receipt_date', today())),
            'todayExpense' => (float) $this->completed()->where('type', 'Expense')->whereDate('receipt_date', today())->sum('total_amount'),
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'grossProfit' => round($totalIncome - ($cost('Sales-Order') - $cost('Sales-Return')) - $totalExpense, 2),
            'currentBalance' => (float) $this->ofCompany(Account::where('status', 'Active'))->sum('current_balance'),
            'totalReceivable' => (float) $this->completed()->whereIn('type', self::INCOME)->sum('due_amount'),
            'totalPayable' => (float) $this->completed()->whereIn('type', self::PAYABLE)->sum('due_amount'),
            'totalCustomer' => $this->parties(['Customer', 'Both', 'Income'])->count(),
            'totalSupplier' => $this->parties(['Supplier', 'Both', 'Expense'])->count(),
            'totalBranch' => $this->ofCompany(Branch::query())->count(),
            'totalAccount' => $this->ofCompany(Account::query())->count(),
            'totalReceipts' => $this->receipts()->count(),
            'totalPayments' => $this->payments()->count(),
        ];
    }

    private function completed(): Builder
    {
        return $this->receipts()->where('status', 'Completed');
    }

    private function income(Builder $receipts): float
    {
        return round((float) (clone $receipts)->whereIn('type', self::INCOME)->sum('total_amount')
            - (float) (clone $receipts)->where('type', 'Sales-Return')->sum('total_amount'), 2);
    }

    private function ofCompany(Builder $query): Builder
    {
        return $query->when(! $this->seesEverything, fn (Builder $query) => $query->where('company_id', $this->user->company_id));
    }
}
