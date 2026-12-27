<?php

namespace App\Http\Middleware;

use App\Models\Receipt;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoutePermission
{
    /**
     * Permission of every route name, the same ones that show or hide the
     * menus and buttons. "*" is replaced by list, create, edit or delete. The
     * first matching pattern counts; routes not listed here are open to every
     * signed-in user.
     *
     * @var array<string, string>
     */
    private const PERMISSIONS = [
        'dashboard.excel' => 'dashboard-view',
        'dashboard.pdf' => 'dashboard-view',
        'company.*' => 'company-*',
        'branch.*' => 'branch-*',
        'user.*' => 'company-user-*',
        'payment-type.*' => 'payment-type-*',
        'accounts.*' => 'account-*',
        'product-category.*' => 'product-category-*',
        'product.*' => 'product-*',
        'brand.*' => 'brand-list',
        'supplier.*' => 'supplier-*',
        'supplier-company.*' => 'supplier-company-list',
        'customer-company.*' => 'receiver-company-list',
        'customer-expense.*' => 'payee-company-list',
        'purchase.payment.*' => 'make-payment-list',
        'purchase.check.serial' => 'purchase-list',
        'purchase.*' => 'purchase-*',
        'warehouse.*' => 'warehouse-list',
        'inventory.lowStock' => 'inventory-lowstock-list',
        'inventory.report' => 'inventory-report-list',
        'inventory.pdf' => 'inventory-report-list',
        'inventory.print' => 'inventory-report-list',
        'inventory.*' => 'inventory-list',
        'receiver.*' => 'receiver-list-*',
        'party.*' => 'payee-list-*',
        'category.*' => 'expense-category-list-*',
        'account-head.*' => 'expense-list-*',
        'expense.details' => 'expense-details-list',
        'expense.payment.store' => 'expense-receipt-edit',
        'receipt.expense.*' => 'expense-receipt-*',
        'income.category.*' => 'income-category-list-*',
        'income.invoice' => 'income-details-list',
        'income.receipt.payment.store' => 'income-receipt-edit',
        'income.receipt.*' => 'income-receipt-*',
        'income.*' => 'income-list-*',
        'challan.*' => 'income-challan-*',
        'sales.order.index' => 'income-salesorder-list',
        'sales.order.convert.challan' => 'income-challan-create',
        'sales.order.convert.income' => 'income-receipt-create',
        'sales.order.due.payment' => 'income-receipt-edit',
        'sales.order.*' => 'income-receipt-*',
        'direct.income.payment.store' => 'income-receipt-edit',
        'direct.income.*' => 'income-receipt-*',
        'settings.index' => 'general-settings-list',
        'settings.store' => 'general-settings-create',
    ];

    /**
     * Permission group of a receipt, for the routes shared by all types.
     *
     * @var array<string, string>
     */
    private const RECEIPT_PERMISSIONS = [
        'Purchase-Order' => 'purchase-*',
        'Expense' => 'expense-receipt-*',
        'Challan' => 'income-challan-*',
    ];

    /**
     * Hiding a button does not protect its URL, so check the permission of the
     * route too. Super-Admins may do everything.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $permission = $this->permission($request);

        abort_unless(
            $permission === null || $request->user()->hasRole('Super-Admin') || $request->user()->can($permission),
            403
        );

        return $next($request);
    }

    private function permission(Request $request): ?string
    {
        $name = (string) $request->route()->getName();
        $receipt = $request->route('purchase') ?? $request->route('receipt');

        // Any type of receipt is cancelled or deleted with the purchase routes,
        // and shown or edited with the receipt routes.
        if ($receipt instanceof Receipt && Str::is(['purchase.cancel', 'purchase.delete', 'purchase.destroy', 'receipt.*'], $name)) {
            $permission = self::RECEIPT_PERMISSIONS[$receipt->type] ?? 'income-receipt-*';
        } elseif ($name === 'receipt.return.store') {
            // A return changes the stock of the purchase or sale it belongs to.
            $type = Receipt::whereKey($request->input('original_receipt_id'))->value('type');
            $permission = str_replace('*', 'edit', self::RECEIPT_PERMISSIONS[$type] ?? 'income-receipt-*');
        } elseif ($name === 'receipt.store') {
            $permission = 'expense-receipt-*';
        } else {
            $pattern = collect(self::PERMISSIONS)->keys()->first(fn (string $pattern): bool => Str::is($pattern, $name));
            $permission = $pattern === null ? null : self::PERMISSIONS[$pattern];
        }

        return $permission === null ? null : str_replace('*', $this->action($name), $permission);
    }

    private function action(string $name): string
    {
        return match (Str::afterLast($name, '.')) {
            'create', 'store' => 'create',
            'edit', 'update', 'toggle-status' => 'edit',
            'destroy', 'delete', 'cancel' => 'delete',
            default => 'list',
        };
    }
}
