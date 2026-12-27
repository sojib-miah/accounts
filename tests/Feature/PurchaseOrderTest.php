<?php

use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyPackage;
use App\Models\CustomerCompany;
use App\Models\Package;
use App\Models\Party;
use App\Models\PaymentType;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\SerialNumber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $role = seededUserRole();
    $company = Company::create(['name' => 'A']);
    $branch = Branch::create(['company_id' => $company->id, 'branch_id' => 'BR-1', 'name' => 'Main']);
    $this->user = User::factory()->create(['company_id' => $company->id, 'branch_id' => $branch->id])->assignRole($role);
    $this->package = Package::create(['name' => 'Pro', 'product_limit' => '3', 'sales_order_limit' => 'Unlimited', 'account_limit' => '1']);
    CompanyPackage::create(['user_id' => $this->user->id, 'package_id' => $this->package->id, 'start_date' => today(), 'expire_date' => today()->addYear(), 'status' => 'Active']);
    $this->owner = ['company_id' => $company->id, 'created_by' => $this->user->id];

    foreach (['Supplier', 'Customer'] as $type) {
        $firm = CustomerCompany::create([...$this->owner, 'name' => $type, 'status' => $type]);
        $this->{$type} = ['customer_company_id' => $firm->id, 'party_id' => Party::create([...$this->owner, 'party_id' => 'P-'.$type, 'name' => $type, 'type' => $type, 'customer_company_id' => $firm->id])->id];
    }

    $this->products = collect([1, 2])->map(fn (int $number) => Product::create([...$this->owner, 'product_code' => "C$number", 'name' => "Product $number"]));
    $this->payload = [
        ...$this->Supplier,
        'receipt_date' => '2026-12-27',
        'product_id' => $this->products->pluck('id')->all(),
        'qty' => [2, 1],
        'po_value' => [115, 220],
        'vat_percent' => [15, 10],
        'serial_json' => ['["S1","S2"]', '["S3"]'],
        'discount' => 20,
    ];
    $this->actingAs($this->user);
});

/** Save the purchase of the test and receive it in the warehouse. */
function receivedPurchase(): Receipt
{
    test()->post(route('purchase.store'), test()->payload)->assertSessionHas('success');
    $purchase = Receipt::where('type', 'Purchase-Order')->sole();
    test()->post(route('warehouse.receive', $purchase))->assertSessionHas('success');

    return $purchase->fresh();
}

/** Sell both units of the first product. */
function soldOrder(): Receipt
{
    test()->post(route('sales.order.store'), [
        ...test()->Customer, 'company_id' => test()->owner['company_id'], 'branch_id' => test()->user->branch_id, 'receipt_date' => '2026-12-27',
        'product_id' => [test()->products[0]->id], 'qty' => [2], 'po_value' => [230], 'vat_percent' => [15], 'serial_json' => ['["S1","S2"]'], 'status' => 'Completed',
    ])->assertSessionHas('success');

    return Receipt::where('type', 'Sales-Order')->sole();
}

test('every purchase item has its own po value, vat, base price and vat amount', function () {
    $this->post(route('purchase.store'), $this->payload)->assertSessionHas('success');
    $purchase = Receipt::with('items')->where('type', 'Purchase-Order')->sole();

    expect($purchase->items->map(fn (ReceiptItem $item) => array_map('floatval', [$item->po_value, $item->vat_percent, $item->base_price, $item->vat_amount, $item->rate, $item->amount]))->all())
        ->toBe([[115.0, 15.0, 100.0, 15.0, 115.0, 230.0], [220.0, 10.0, 200.0, 20.0, 220.0, 220.0]])
        ->and(array_map('floatval', [$purchase->sub_total, $purchase->discount, $purchase->total_amount, $purchase->due_amount, $purchase->vat_total]))
        ->toBe([400.0, 20.0, 430.0, 430.0, 50.0]);

    $this->get(route('purchase.edit', $purchase))->assertOk()->assertViewHas('formItems', fn ($items) => (float) $items[1]['vat_percent'] === 10.0);
    $this->put(route('purchase.update', $purchase), [...$this->payload, 'vat_percent' => [0, 0], 'discount' => 0])->assertSessionHas('success');
    expect(array_map('floatval', [$purchase->fresh()->sub_total, $purchase->fresh()->vat_total, $purchase->fresh()->total_amount]))->toBe([450.0, 0.0, 450.0]);

    foreach (['purchase.show', 'purchase.print', 'purchase.pdf'] as $route) {
        $this->get(route($route, $purchase))->assertOk();
    }
});

test('the purchase form shows the submitted rows again after an error', function () {
    $this->from(route('purchase.create'))->followingRedirects()->post(route('purchase.store'), [...$this->payload, 'party_id' => ''])
        ->assertOk()->assertViewHas('formItems', fn ($items) => count($items) === 2 && $items[0]['po_value'] == 115 && $items[1]['serials'] === ['S3']);
});

test('an old purchase with one vat rate for the whole order can still be edited', function () {
    $purchase = Receipt::create([...$this->owner, ...$this->Supplier, 'receipt_no' => 'R1', 'type' => 'Purchase-Order', 'receipt_date' => today(), 'sub_total' => 200, 'vat' => 15, 'total_amount' => 230]);
    ReceiptItem::create(['receipt_id' => $purchase->id, 'product_id' => $this->products[0]->id, 'qty' => 2, 'rate' => 100, 'amount' => 200]);

    expect($purchase->vat_total)->toBe(30.0);
    $this->get(route('purchase.edit', $purchase))->assertOk()->assertViewHas('formItems', fn ($items) => $items[0]['po_value'] === 115.0 && $items[0]['vat_percent'] === 15.0);
});

test('deleting a sales order puts its units and serials back in stock', function (string $method, string $route) {
    $purchase = receivedPurchase();
    $order = soldOrder();
    expect((float) $this->products[0]->fresh()->current_stock)->toBe(0.0)
        ->and($purchase->items()->first()->purchasedSerials()->count())->toBe(2);

    $this->{$method}(route($route, $order))->assertSessionHas('success');

    expect((float) $this->products[0]->fresh()->current_stock)->toBe(2.0)
        ->and(SerialNumber::where('status', 'Available')->where('receipt_id', $purchase->id)->count())->toBe(3);
    soldOrder();
})->with([['delete', 'purchase.delete']]);

test('a cancelled sales order releases its serials and has nothing due', function () {
    receivedPurchase();
    $order = soldOrder();
    $this->patch(route('purchase.cancel', $order))->assertSessionHas('success');

    expect((float) $order->fresh()->due_amount)->toBe(0.0)
        ->and(SerialNumber::where('status', 'Available')->count())->toBe(3)
        ->and((float) $this->products[0]->fresh()->current_stock)->toBe(2.0);
});

test('cancelling a purchase that was never received does not change the stock', function () {
    $this->post(route('purchase.store'), $this->payload);
    $purchase = Receipt::where('type', 'Purchase-Order')->sole();
    $this->patch(route('purchase.cancel', $purchase))->assertSessionHas('success');

    expect((float) $this->products[0]->fresh()->current_stock)->toBe(0.0)
        ->and(SerialNumber::count())->toBe(0);
});

test('a purchase with sold units cannot be edited, cancelled or deleted', function () {
    $purchase = receivedPurchase();
    soldOrder();

    $this->get(route('purchase.edit', $purchase))->assertSessionHas('error');
    $this->put(route('purchase.update', $purchase), $this->payload)->assertSessionHas('error');
    $this->patch(route('purchase.cancel', $purchase))->assertSessionHas('error');
    $this->delete(route('purchase.delete', $purchase))->assertSessionHas('error');
    expect($purchase->fresh()->status)->toBe('Completed');
});

test('returns move the serials together with the stock', function () {
    $purchase = receivedPurchase();
    $order = soldOrder();

    $this->post(route('receipt.return.store'), ['original_receipt_id' => $order->id])->assertSessionHas('success');
    expect(SerialNumber::where('status', 'Available')->count())->toBe(3)
        ->and((float) $this->products[0]->fresh()->current_stock)->toBe(2.0);
    $this->delete(route('purchase.delete', $order))->assertSessionHas('error');

    $this->post(route('receipt.return.store'), ['original_receipt_id' => $purchase->id])->assertSessionHas('success');
    expect(SerialNumber::where('status', 'Returned')->count())->toBe(3)
        ->and((float) $this->products[0]->fresh()->current_stock)->toBe(0.0);
});

test('only the units still in stock go back to the supplier', function () {
    $purchase = receivedPurchase();
    soldOrder();

    $this->post(route('receipt.return.store'), ['original_receipt_id' => $purchase->id])->assertSessionHas('success');
    expect((float) Receipt::where('type', 'Purchase-Return')->sole()->total_qty)->toBe(1.0)
        ->and((float) $this->products[0]->fresh()->current_stock)->toBe(0.0);
});

test('the sales report adds up the vat of the sales orders', function () {
    receivedPurchase();
    soldOrder();

    $this->get(route('report.sales', ['period' => 'all', 'from_date' => '2026-12-27', 'to_date' => '2026-12-27']))->assertOk()
        ->assertViewHas('summary', fn ($summary) => round((float) $summary['total_vat'], 2) === 60.0);
});

test('package limits count the limited records', function () {
    $category = Category::create([...$this->owner, 'name' => 'C', 'type' => 'Product']);
    $brand = Brand::create([...$this->owner, 'name' => 'B']);
    $product = fn (int $number) => ['name' => "New $number", 'product_code' => "N$number", 'sku' => "N$number", 'model_no' => "N$number", 'category_id' => $category->id, 'brand_id' => $brand->id, 'unit' => 'Pcs', 'warranty_days' => 0, 'minimum_stock' => 0, 'status' => 'Active'];

    $this->post(route('product.store'), $product(3))->assertSessionHas('success');
    $this->post(route('product.store'), $product(4))->assertSessionHas('error');
    expect(Product::count())->toBe(3);

    $this->package->update(['product_limit' => 'Unlimited']);
    $this->post(route('product.store'), $product(4))->assertSessionHas('success');
});

test('a user without a company does not get the package of someone else', function () {
    $stranger = User::factory()->create()->assignRole('User');
    $this->actingAs($stranger);

    expect(PackageHelper::package())->toBeNull();
});

test('urls need the same permission as their buttons', function () {
    $role = Role::create(['name' => 'Viewer', 'guard_name' => 'web'])->givePermissionTo(['purchase-list', 'product-list']);
    $this->post(route('purchase.store'), $this->payload);
    $purchase = Receipt::where('type', 'Purchase-Order')->sole();
    $this->user->syncRoles($role);

    $this->get(route('dashboard.index'))->assertOk();
    $this->get(route('purchase.index'))->assertOk();
    $this->get(route('purchase.show', $purchase))->assertOk();
    $this->get(route('purchase.create'))->assertForbidden();
    $this->post(route('purchase.store'), $this->payload)->assertForbidden();
    $this->get(route('purchase.edit', $purchase))->assertForbidden();
    $this->delete(route('purchase.delete', $purchase))->assertForbidden();
    $this->get(route('sales.order.index'))->assertForbidden();
    $this->get(route('company.index'))->assertForbidden();
    $this->delete(route('product.destroy', $this->products[0]))->assertForbidden();
    $this->post(route('receipt.return.store'), ['original_receipt_id' => $purchase->id])->assertForbidden();
});

test('names and account numbers used by someone else do not block a user', function () {
    $stranger = User::factory()->create()->assignRole('User');
    PaymentType::create(['name' => 'Cash', 'status' => 'Active', 'created_by' => $this->user->id]);
    Brand::create(['name' => 'Acme', 'status' => 'Active', 'created_by' => $this->user->id]);
    $package = Package::create(['name' => 'Free', 'payment_type_limit' => '5']);
    CompanyPackage::create(['user_id' => $stranger->id, 'package_id' => $package->id, 'start_date' => today(), 'expire_date' => today()->addYear(), 'status' => 'Active']);

    $this->actingAs($stranger);
    $this->post(route('payment-type.store'), ['name' => 'Cash', 'status' => 'Active'])->assertSessionHas('success');
    $this->post(route('brand.store'), ['name' => 'Acme', 'status' => 'Active'])->assertSessionHas('success');
    $this->post(route('brand.store'), ['name' => 'Acme', 'status' => 'Active'])->assertSessionHasErrorsIn('add', ['name']);
});
