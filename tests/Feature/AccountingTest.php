<?php

use App\Exports\DashboardExport;
use App\Models\Account;
use App\Models\AccountHead;
use App\Models\AccountTransaction;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyPackage;
use App\Models\CustomerCompany;
use App\Models\Package;
use App\Models\Party;
use App\Models\PaymentType;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\ReceiptPayment;
use App\Models\SerialNumber;
use App\Models\StockTransaction;
use App\Models\User;
use App\Support\DashboardOverview;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = seededUserRole();
    $company = Company::create(['name' => 'A']);
    $branch = Branch::create(['company_id' => $company->id, 'branch_id' => 'BR-1', 'name' => 'Main']);
    $this->user = User::factory()->create(['company_id' => $company->id, 'branch_id' => $branch->id])->assignRole($role);
    $package = Package::create(['name' => 'Pro', 'product_limit' => 'Unlimited', 'sales_order_limit' => 'Unlimited', 'account_limit' => 'Unlimited']);
    CompanyPackage::create(['user_id' => $this->user->id, 'package_id' => $package->id, 'start_date' => today(), 'expire_date' => today()->addYear(), 'status' => 'Active']);
    $this->owner = ['company_id' => $company->id, 'created_by' => $this->user->id];
    $this->place = ['company_id' => $company->id, 'branch_id' => $branch->id];

    foreach (['Supplier', 'Customer'] as $type) {
        $firm = CustomerCompany::create([...$this->owner, 'name' => $type, 'status' => $type]);
        $this->{$type} = ['customer_company_id' => $firm->id, 'party_id' => Party::create([...$this->owner, 'party_id' => 'P-'.$type, 'name' => $type, 'type' => $type, 'customer_company_id' => $firm->id])->id];
    }

    $this->type = PaymentType::create([...$this->owner, 'name' => 'Cash', 'status' => 'Active']);
    $this->account = Account::create([
        ...$this->owner, ...$this->place, 'account_name' => 'Cash', 'account_number' => '1', 'account_holder_name' => 'A', 'address' => 'Dhaka',
        'opening_balance' => 10000, 'current_balance' => 10000, 'payment_type_id' => $this->type->id, 'status' => 'Active', 'is_default' => 1,
    ]);
    $this->product = Product::create([...$this->owner, 'product_code' => 'C1', 'name' => 'Printer', 'status' => 'Active']);
    $this->actingAs($this->user);
});

function pay(string $route, Receipt $receipt, float $amount): void
{
    test()->post(route($route, $receipt), [
        'payment_type_id' => test()->type->id, 'account_id' => test()->account->id, 'amount' => $amount, 'payment_date' => today()->toDateString(),
    ])->assertSessionHas('success');
}

/** Buy and receive 4 units for 115 each, 15% VAT included. */
function buyStock(float $discount = 0): Receipt
{
    test()->post(route('purchase.store'), [
        ...test()->Supplier, 'receipt_date' => today()->toDateString(), 'product_id' => [test()->product->id], 'qty' => [4], 'po_value' => [115],
        'vat_percent' => [15], 'serial_json' => ['["S1","S2","S3","S4"]'], 'discount' => $discount,
    ])->assertSessionHas('success');
    $purchase = Receipt::where('type', 'Purchase-Order')->latest('id')->first();
    test()->post(route('warehouse.receive', $purchase))->assertSessionHas('success');

    return $purchase->fresh();
}

/** Sell 2 units for 230 each, 15% VAT included. */
function sellStock(float $discount = 0): Receipt
{
    test()->post(route('sales.order.store'), sale(['discount' => $discount]))->assertSessionHas('success');

    return Receipt::where('type', 'Sales-Order')->latest('id')->first();
}

function sale(array $changes = []): array
{
    return [
        ...test()->Customer, ...test()->place, 'receipt_date' => today()->toDateString(), 'product_id' => [test()->product->id], 'qty' => [2],
        'po_value' => [230], 'vat_percent' => [15], 'serial_json' => ['["S1","S2"]'], 'status' => 'Completed', ...$changes,
    ];
}

function amounts(Receipt $receipt, string ...$columns): array
{
    $receipt = $receipt->fresh();

    return array_map(fn (string $column): float => (float) $receipt->{$column}, $columns);
}

/** Accounts, stock, payments and serials must always agree with their ledgers. */
function expectBalancedBooks(): void
{
    foreach (Account::all() as $account) {
        $rows = AccountTransaction::where('account_id', $account->id)->orderBy('id')->get();
        $expected = round($account->opening_balance + $rows->sum('credit') - $rows->sum('debit'), 2);
        expect(round((float) $account->current_balance, 2))->toBe($expected);
        if ($rows->isNotEmpty()) {
            expect(round((float) $rows->last()->balance, 2))->toBe($expected);
        }
    }
    foreach (Product::all() as $product) {
        $rows = StockTransaction::where('product_id', $product->id)->get();
        $stock = (float) $rows->sum('stock_in') - (float) $rows->sum('stock_out');
        expect((float) $product->current_stock)->toBe($stock)
            ->and((float) SerialNumber::where('product_id', $product->id)->where('status', 'Available')->count())->toBe($stock);
    }
    foreach (Receipt::with('payments')->get() as $receipt) {
        expect(round((float) $receipt->payments->sum('amount'), 2))->toBe(round((float) $receipt->paid_amount, 2));
    }
}

test('returning an unpaid sale takes the discounted value off the due and refunds nothing', function () {
    buyStock();
    $sale = sellStock(60);
    expect(amounts($sale, 'sub_total', 'discount', 'vat_total', 'total_amount', 'due_amount'))->toBe([400.0, 60.0, 60.0, 400.0, 400.0]);

    $this->post(route('receipt.return.store'), ['original_receipt_id' => $sale->id])->assertSessionHas('success');
    $return = Receipt::where('type', 'Sales-Return')->sole();

    expect(amounts($return, 'sub_total', 'discount', 'vat_total', 'total_amount', 'paid_amount', 'due_amount'))->toBe([400.0, 60.0, 60.0, 400.0, 0.0, 0.0])
        ->and(amounts($sale, 'total_amount', 'due_amount'))->toBe([400.0, 0.0])
        ->and((float) $this->product->fresh()->current_stock)->toBe(4.0);
    expectBalancedBooks();
});

test('returning a partly paid sale first clears the due and refunds the rest', function () {
    buyStock();
    $sale = sellStock(60);
    pay('income.receipt.payment.store', $sale, 150);
    expect((float) $this->account->fresh()->current_balance)->toBe(10150.0);

    $this->post(route('receipt.return.store'), ['original_receipt_id' => $sale->id])->assertSessionHas('success');

    expect(amounts(Receipt::where('type', 'Sales-Return')->sole(), 'total_amount', 'paid_amount', 'due_amount'))->toBe([400.0, 150.0, 0.0])
        ->and((float) $this->account->fresh()->current_balance)->toBe(10000.0)
        ->and(amounts($sale, 'due_amount'))->toBe([0.0]);
    expectBalancedBooks();

    foreach (['show', 'print', 'pdf'] as $page) {
        $this->get(route("sales.order.$page", $sale))->assertOk();
    }
    $this->get(route('sales.order.print', $sale))->assertSee(__('common.refunded_amount'))->assertSee('150.00');
    $this->get(route('sales.order.profile', $this->Customer['party_id']))->assertViewHas('summary', fn ($summary) => $summary['net'] == 0 && $summary['paid'] == 0 && $summary['due'] == 0);
});

test('a refund is refused when the account has too little money', function () {
    buyStock();
    $sale = sellStock();
    pay('income.receipt.payment.store', $sale, 460);
    $this->account->update(['current_balance' => 100]);

    $this->post(route('receipt.return.store'), ['original_receipt_id' => $sale->id])->assertSessionHas('error');
    expect(Receipt::where('type', 'Sales-Return')->exists())->toBeFalse()
        ->and((float) $this->product->fresh()->current_stock)->toBe(2.0);
});

test('a purchase return of the unsold units gives back their share of the discount and money', function () {
    $purchase = buyStock(60);
    pay('purchase.payment.store', $purchase, 400);
    sellStock();

    $this->post(route('receipt.return.store'), ['original_receipt_id' => $purchase->id])->assertSessionHas('success');

    // 2 of 4 units: half of the 400 paid.
    expect(amounts(Receipt::where('type', 'Purchase-Return')->sole(), 'total_qty', 'total_amount', 'paid_amount'))->toBe([2.0, 200.0, 200.0])
        ->and((float) $this->account->fresh()->current_balance)->toBe(9800.0);
    expectBalancedBooks();
    $this->get(route('purchase.print', $purchase))->assertOk()->assertSee(__('common.returned_amount'));
});

test('a return itself cannot be cancelled or deleted, and its order stays locked', function () {
    buyStock();
    $sale = sellStock();
    $this->post(route('receipt.return.store'), ['original_receipt_id' => $sale->id]);
    $return = Receipt::where('type', 'Sales-Return')->sole();

    foreach ([$return, $sale] as $receipt) {
        $this->patch(route('purchase.cancel', $receipt))->assertSessionHas('error');
        $this->delete(route('purchase.delete', $receipt))->assertSessionHas('error');
    }
    expectBalancedBooks();
});

test('cancel and delete give back money, stock and serials and keep later balances right', function (string $action) {
    buyStock();
    $first = sellStock();
    pay('income.receipt.payment.store', $first, 100);
    $this->post(route('sales.order.store'), sale(['serial_json' => ['["S3","S4"]']]));
    $second = Receipt::where('type', 'Sales-Order')->latest('id')->first();
    pay('income.receipt.payment.store', $second, 50);

    $action === 'cancel'
        ? $this->patch(route('purchase.cancel', $first))->assertSessionHas('success')
        : $this->delete(route('purchase.delete', $first))->assertSessionHas('success');

    expect((float) $this->account->fresh()->current_balance)->toBe(10050.0)
        ->and((float) $this->product->fresh()->current_stock)->toBe(2.0);
    expectBalancedBooks();

    if ($action === 'cancel') {
        expect(amounts($first, 'paid_amount', 'due_amount'))->toBe([0.0, 0.0]);
        $this->patch(route('receipt.toggle-status', $first));
        $this->put(route('sales.order.update', $first), sale());
        expect($first->fresh()->status)->toBe('Cancelled');
        $this->get(route('sales.order.print', $first))->assertSee('Cancelled');
    }
})->with(['cancel', 'delete']);

test('a cancelled purchase cannot be received', function () {
    $this->post(route('purchase.store'), [
        ...$this->Supplier, 'receipt_date' => today()->toDateString(), 'product_id' => [$this->product->id], 'qty' => [1], 'po_value' => [115], 'vat_percent' => [15], 'serial_json' => ['["X1"]'],
    ]);
    $purchase = Receipt::where('type', 'Purchase-Order')->sole();
    $this->patch(route('purchase.cancel', $purchase))->assertSessionHas('success');
    $this->post(route('warehouse.receive', $purchase))->assertSessionHas('error');
    expect((float) $this->product->fresh()->current_stock)->toBe(0.0);
});

test('editing a sale keeps the payment and refuses a total below it', function () {
    buyStock();
    $sale = sellStock();
    pay('income.receipt.payment.store', $sale, 300);

    $this->put(route('sales.order.update', $sale), sale(['po_value' => [172.5]]))->assertSessionHas('success');
    expect(amounts($sale, 'sub_total', 'vat_total', 'total_amount', 'paid_amount', 'due_amount'))->toBe([300.0, 45.0, 345.0, 300.0, 45.0]);
    $this->put(route('sales.order.update', $sale), sale(['po_value' => [115]]))->assertSessionHas('error');
    expect(amounts($sale, 'total_amount', 'due_amount'))->toBe([345.0, 45.0]);
    expectBalancedBooks();
});

test('expense amounts are calculated on the server and never from the browser', function () {
    $category = Category::create([...$this->owner, 'name' => 'Office', 'type' => 'Expense', 'status' => 'Active']);
    $head = AccountHead::create([...$this->owner, 'category_id' => $category->id, 'name' => 'Rent', 'type' => 'Expense', 'status' => 'Active']);
    $form = fn (float $rate, float $discount = 50) => [
        ...$this->Supplier, ...$this->place, 'type' => 'Expense', 'receipt_date' => today()->toDateString(), 'discount' => $discount, 'vat' => 10, 'status' => 'Completed',
        'items' => json_encode([['category_id' => $category->id, 'account_head_id' => $head->id, 'qty' => 3, 'rate' => $rate, 'amount' => 1]]),
    ];
    $this->post(route('receipt.store'), $form(100))->assertSessionHas('success');
    $expense = Receipt::where('type', 'Expense')->sole();
    expect(amounts($expense, 'sub_total', 'discount', 'vat_total', 'total_amount', 'due_amount'))->toBe([300.0, 50.0, 25.0, 275.0, 275.0]);

    pay('expense.payment.store', $expense, 200);
    $this->put(route('receipt.update', $expense), $form(200))->assertSessionHas('success');
    expect(amounts($expense, 'total_amount', 'paid_amount', 'due_amount'))->toBe([605.0, 200.0, 405.0]);
    $this->put(route('receipt.update', $expense), $form(10, 0))->assertSessionHas('error');
    $this->put(route('receipt.update', $expense), $form(100, 301))->assertSessionHas('error');
    expect(amounts($expense, 'total_amount', 'due_amount'))->toBe([605.0, 405.0]);
    expectBalancedBooks();
    foreach (['show', 'print', 'pdf'] as $page) {
        $this->get(route("receipt.$page", $expense))->assertOk();
    }
});

test('changing the paid amount of a direct income only books the difference', function () {
    $form = fn (float $paid) => [
        ...$this->place, 'receipt_date' => today()->toDateString(), 'details' => ['Work', 'Paper'], 'qty' => [2, 1], 'rate' => [100, 50],
        'discount' => 50, 'vat' => 15, 'paid_amount' => $paid, 'status' => 'Completed',
    ];
    $this->post(route('direct.income.store'), $form(100))->assertSessionHas('success');
    $income = Receipt::where('type', 'Direct-Income')->sole();
    expect(amounts($income, 'sub_total', 'discount', 'vat', 'vat_total', 'total_amount', 'due_amount'))->toBe([250.0, 50.0, 30.0, 30.0, 230.0, 130.0]);

    pay('direct.income.payment.store', $income, 30);
    $this->put(route('direct.income.update', $income), $form(200))->assertSessionHas('success');
    expect(amounts($income, 'paid_amount', 'due_amount'))->toBe([200.0, 30.0])
        ->and((float) $this->account->fresh()->current_balance)->toBe(10200.0);
    expectBalancedBooks();

    $this->put(route('direct.income.update', $income), $form(80))->assertSessionHas('success');
    expect((float) $this->account->fresh()->current_balance)->toBe(10080.0);
    expectBalancedBooks();
    foreach (['show', 'print', 'pdf'] as $page) {
        $this->get(route("direct.income.$page", $income))->assertOk();
    }
});

test('reports and the dashboard count returns, refunds and discounts', function () {
    buyStock();
    $sale = sellStock(60);
    pay('income.receipt.payment.store', $sale, 400);
    $this->post(route('sales.order.store'), sale(['serial_json' => ['["S3"]'], 'qty' => [1]]));
    $this->post(route('receipt.return.store'), ['original_receipt_id' => $sale->id]);

    // One unit is really sold: 230 with a cost of 115.
    $this->get(route('report.sales'))->assertOk()->assertViewHas('summary', fn ($summary) => [$summary['total_qty'], $summary['total_amount'], $summary['total_paid'], $summary['total_due'], $summary['total_vat']] === [1.0, 230.0, 0.0, 230.0, 30.0]);
    $this->get(route('report.profit'))->assertOk()
        ->assertViewHas('grossProfit', 115.0)
        ->assertViewHas('productProfits', fn ($rows) => round((float) $rows[0]->total_sales, 2) === 230.0 && round((float) $rows[0]->gross_profit, 2) === 115.0);
    $this->get(route('report.received'))->assertOk()->assertViewHas('summary', fn ($summary) => (float) $summary->total_received === 0.0);
    $this->get(route('dashboard.index'))->assertOk()->assertViewHas('todayProfit', 115.0)->assertViewHas('receivable', fn ($due) => (float) $due === 230.0);

    $overview = (new DashboardOverview($this->user))->summary();
    expect([$overview['totalIncome'], $overview['grossProfit'], $overview['totalReceivable'], $overview['totalPayable']])->toBe([230.0, 115.0, 230.0, 460.0]);
    $this->get(route('dashboard.pdf'))->assertOk();
    expect((new DashboardExport($this->user))->sheets())->toHaveCount(6);
    $this->get(route('dashboard.excel'))->assertOk();
});

test('the dashboard pdf and excel of a user leave out other companies', function () {
    $other = Company::create(['name' => 'B']);
    $receipt = Receipt::create(['company_id' => $other->id, 'receipt_no' => 'X-9', 'type' => 'Sales-Order', 'receipt_date' => today(), 'total_amount' => 900, 'due_amount' => 900, 'status' => 'Completed']);
    ReceiptPayment::create(['receipt_id' => $receipt->id, 'payment_type_id' => $this->type->id, 'account_id' => $this->account->id, 'payment_date' => today(), 'amount' => 5]);
    $overview = new DashboardOverview($this->user);
    expect([$overview->summary()['totalIncome'], $overview->receipts()->count(), $overview->payments()->count()])->toBe([0.0, 0, 0]);
});

test('amounts in words use lakh, crore and paisa', function () {
    expect(numberToWords(3850.95))->toBe('Three thousand eight hundred fifty taka and ninety-five paisa only')
        ->and(numberToWords('12500000.10'))->toBe('One crore twenty-five lakh taka and ten paisa only')
        ->and(numberToWords(0))->toBe('Zero taka only');
});

test('an old sale that only has a rate shows and opens for edit with its real price', function () {
    buyStock();
    $sale = sellStock();
    $rate = (float) $sale->items->first()->rate;
    $sale->items()->update(['po_value' => 0, 'base_price' => 0, 'vat_amount' => 0, 'vat_percent' => 0, 'unit_price' => 0]);

    $items = $this->get(route('sales.order.edit', $sale))->assertOk()->viewData('oldItems');
    expect($rate)->toBeGreaterThan(0)
        ->and((float) $items[0]['po_value'])->toBe($rate);

    preg_match('/<tbody>.*?<\/tbody>/s', $this->get(route('sales.order.show', $sale))->assertOk()->getContent(), $table);
    expect(substr_count($table[0], format_number($rate, 2)))->toBeGreaterThanOrEqual(3);
});

test('report tables add up only completed orders, net of returns', function () {
    $purchase = buyStock();
    $returned = sellStock();
    pay('income.receipt.payment.store', $returned, 100);
    $this->post(route('receipt.return.store'), ['original_receipt_id' => $returned->id])->assertSessionHas('success');
    $this->post(route('sales.order.store'), sale(['serial_json' => ['["S3"]'], 'qty' => [1]]));
    $kept = Receipt::where('type', 'Sales-Order')->latest('id')->first();
    $this->post(route('sales.order.store'), sale(['serial_json' => ['["S4"]'], 'qty' => [1]]));
    $cancelled = Receipt::where('type', 'Sales-Order')->latest('id')->first();
    $this->patch(route('purchase.cancel', $cancelled))->assertSessionHas('success');

    expect(Receipt::pageTotals(Receipt::where('type', 'Sales-Order')->get()))->toBe(['total_amount' => 230.0, 'paid_amount' => 0.0, 'due_amount' => 230.0])
        ->and(Receipt::pageTotals(Receipt::whereKey($cancelled->id)->get())['total_amount'])->toBe(230.0);

    $this->get(route('report.sales'))->assertOk()->assertSee(__('common.returned_amount').': - 460.00')->assertSee(__('common.refunded_amount').': - 100.00');
    $this->get(route('report.purchase'))->assertOk()->assertSee(document_number($purchase->po_no, 'PO-'))->assertSee(__('common.total_paid'));

    $kept->update(['is_invoice' => true]);
    $this->get(route('income.invoice'))->assertOk()->assertSee('Printer');
});

test('the dashboard pdf carries the company of the user', function () {
    buyStock();
    $sale = sellStock();
    $this->patch(route('purchase.cancel', $sale));
    $this->user->company->update(['name' => 'Rahim Traders']);
    $this->user->branch->update(['address' => 'Motijheel']);

    Pdf::shouldReceive('loadView')->once()->withArgs(function (string $view, array $data) {
        expect(view($view, $data)->render())->toContain('Rahim Traders', 'Motijheel', __('common.cancelled'))->not->toContain('ComitsBD');

        return true;
    })->andThrow(new RuntimeException('checked'));
    $this->withoutExceptionHandling();
    expect(fn () => $this->get(route('dashboard.pdf')))->toThrow(RuntimeException::class, 'checked');
});

test('every document downloads as pdf in each design, the narrow ones on one 80mm page', function () {
    $purchase = buyStock();
    $sale = sellStock();
    pay('income.receipt.payment.store', $sale, 100);
    $category = Category::create([...$this->owner, 'name' => 'Office', 'type' => 'Expense', 'status' => 'Active']);
    $head = AccountHead::create([...$this->owner, 'category_id' => $category->id, 'name' => 'Rent', 'type' => 'Expense', 'status' => 'Active']);
    $this->post(route('receipt.store'), [
        ...$this->Supplier, ...$this->place, 'type' => 'Expense', 'receipt_date' => today()->toDateString(), 'status' => 'Completed',
        'items' => json_encode([['category_id' => $category->id, 'account_head_id' => $head->id, 'qty' => 1, 'rate' => 100]]),
    ]);
    $expense = Receipt::where('type', 'Expense')->sole();
    pay('expense.payment.store', $expense, 40);

    foreach ([['purchase.pdf', $purchase, 'pos'], ['sales.order.pdf', $sale, 'thermal'], ['challan.pdf', $sale, 'pos'], ['receipt.pdf', $expense, 'thermal']] as [$route, $receipt, $narrow]) {
        foreach (['modern', 'classic', 'compact', $narrow] as $design) {
            $pdf = $this->get(route($route, [$receipt, 'design' => $design]))->assertOk()->assertHeader('Content-Type', 'application/pdf')->getContent();
            expect($pdf)->toContain($design === $narrow ? '/MediaBox [0.000 0.000 226.772' : '/MediaBox [0.000 0.000 595.280');
            if ($design === $narrow) {
                expect(preg_match_all('#/Type /Page\b#', $pdf))->toBe(1);
            }
        }
    }
});

test('the direct sales print keeps customer and invoice information apart', function () {
    $form = ['receipt_date' => today()->toDateString(), 'details' => ['Service'], 'qty' => [1], 'rate' => [100], 'status' => 'Completed', ...$this->place];
    Party::find($this->Customer['party_id'])->update(['name' => 'Nasrin Akter', 'phone' => '01911', 'email' => 'n@example.test']);
    $this->post(route('direct.income.store'), [...$form, ...$this->Customer])->assertSessionHas('success');
    $this->post(route('direct.income.store'), [...$form, 'customer_name' => 'Walk-in Karim', 'customer_phone' => '01555'])->assertSessionHas('success');
    [$company, $walkIn] = Receipt::where('type', 'Direct-Income')->orderBy('id')->get()->all();

    $this->get(route('direct.income.print', $company))->assertOk()->assertSeeInOrder([
        'Customer Information', 'Customer', 'Nasrin Akter', '01911', 'n@example.test',
        'Invoice Information', document_number($company->receipt_no, 'DI-'), today()->format('d-M-Y'), 'Main', $this->user->name, 'Invoice Details',
    ]);
    $this->get(route('direct.income.print', $walkIn))->assertOk()->assertSeeInOrder(['Customer Information', 'Walk-in Karim', '01555', 'Invoice Information']);
    $this->get(route('direct.income.pdf', $company))->assertOk()->assertHeader('Content-Type', 'application/pdf');
});

test('prints show the discount and vat with their percent', function () {
    $purchase = buyStock(40);
    $sale = sellStock(40);
    $form = ['receipt_date' => today()->toDateString(), 'details' => ['Service'], 'qty' => [1], 'rate' => [400], 'discount' => 40, 'vat' => 5, 'status' => 'Completed', ...$this->place];
    $this->post(route('direct.income.store'), [...$form, ...$this->Customer])->assertSessionHas('success');
    $income = Receipt::where('type', 'Direct-Income')->sole();

    foreach ([['purchase.print', $purchase, 15, '60.00', '420.00'], ['sales.order.print', $sale, 15, '60.00', '420.00'], ['direct.income.print', $income, 5, '18.00', '378.00']] as [$route, $receipt, $vatPercent, $vat, $total]) {
        $this->get(route($route, $receipt))->assertOk()
            ->assertSeeInOrder(['Total', '400.00', 'Discount (10%)', '40.00', "Total VAT ({$vatPercent}%)", $vat, 'Grand Total', $total]);
    }
});
