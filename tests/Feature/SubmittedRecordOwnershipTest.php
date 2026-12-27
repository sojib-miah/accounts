<?php

use App\Models\Account;
use App\Models\AccountHead;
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
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

/**
 * Create a company with one record of every kind a form can point to.
 *
 * @return array<string, mixed>
 */
function companyRecords(string $name): array
{
    $company = Company::create(['name' => $name]);
    $branch = Branch::create(['company_id' => $company->id, 'branch_id' => 'BR-'.$name, 'name' => $name]);
    $user = User::factory()->create(['company_id' => $company->id, 'branch_id' => $branch->id])->assignRole(seededUserRole());
    CompanyPackage::create(['company_id' => $company->id, 'user_id' => $user->id, 'package_id' => Package::create(['name' => 'P'.$name])->id, 'start_date' => today(), 'expire_date' => today()->addYear(), 'status' => 'Active']);

    $owner = ['company_id' => $company->id, 'created_by' => $user->id];
    $customer = CustomerCompany::create([...$owner, 'name' => $name, 'status' => 'Customer']);
    $category = Category::create([...$owner, 'name' => $name, 'type' => 'Expense']);
    $paymentType = PaymentType::create([...$owner, 'name' => 'Cash', 'status' => 'Active']);
    $party = Party::create([...$owner, 'party_id' => 'P-'.$name, 'name' => $name, 'type' => 'Customer', 'customer_company_id' => $customer->id]);

    return [
        'user' => $user,
        'account_head_id' => AccountHead::create([...$owner, 'name' => $name, 'type' => 'Expense', 'category_id' => $category->id])->id,
        'account_id' => Account::create([...$owner, 'branch_id' => $branch->id, 'payment_type_id' => $paymentType->id, 'account_name' => $name, 'account_number' => 'A-'.$name, 'account_holder_name' => $name, 'address' => 'Dhaka', 'opening_balance' => 100, 'current_balance' => 100, 'status' => 'Active', 'is_default' => true])->id,
        'branch_id' => $branch->id,
        'brand_id' => Brand::create([...$owner, 'name' => $name])->id,
        'category_id' => $category->id,
        'company_id' => $company->id,
        'customer_company_id' => $customer->id,
        'original_receipt_id' => Receipt::create([...$owner, 'branch_id' => $branch->id, 'party_id' => $party->id, 'receipt_no' => 'R-'.$name, 'type' => 'Sales-Order', 'receipt_date' => today()])->id,
        'party_id' => $party->id,
        'payment_type_id' => $paymentType->id,
        'product_id' => Product::create([...$owner, 'product_code' => '12', 'name' => $name])->id,
    ];
}

beforeEach(function () {
    Role::findOrCreate('Super-Admin');
    $this->own = companyRecords('A');
    $this->other = companyRecords('B');
    $this->actingAs($this->own['user']);
});

test('create forms reject records of another company', function (string $route, array $fields, ?string $parameter = null) {
    $url = route($route, $parameter ? $this->own[$parameter] : []);

    foreach ($fields as $field) {
        $this->post($url, [$field => $this->other[$field]])->assertSessionHas('error')->assertSessionHasErrorsIn('add', [$field]);
        $this->postJson($url, [$field => $this->other[$field]])->assertUnprocessable()->assertJsonValidationErrors($field);
    }
})->with([
    ['account-head.store', ['category_id']],
    ['income.store', ['category_id']],
    ['accounts.store', ['company_id', 'branch_id', 'payment_type_id']],
    ['branch.store', ['company_id']],
    ['user.store', ['company_id', 'branch_id']],
    ['party.store', ['customer_company_id']],
    ['receiver.store', ['customer_company_id']],
    ['supplier.store', ['customer_company_id']],
    ['product.store', ['category_id', 'brand_id']],
    ['receipt.store', ['company_id', 'branch_id', 'customer_company_id', 'party_id']],
    ['income.receipt.store', ['company_id', 'branch_id', 'party_id']],
    ['challan.store', ['company_id', 'branch_id', 'party_id']],
    ['direct.income.store', ['customer_company_id', 'party_id']],
    ['sales.order.store', ['company_id', 'branch_id', 'customer_company_id', 'party_id']],
    ['purchase.store', ['customer_company_id', 'party_id']],
    ['receipt.return.store', ['original_receipt_id']],
    ['expense.payment.store', ['payment_type_id', 'account_id'], 'original_receipt_id'],
    ['income.receipt.payment.store', ['payment_type_id', 'account_id'], 'original_receipt_id'],
    ['direct.income.payment.store', ['payment_type_id', 'account_id'], 'original_receipt_id'],
    ['purchase.payment.store', ['payment_type_id', 'account_id'], 'original_receipt_id'],
    ['party.due.payment', ['payment_type_id', 'account_id'], 'party_id'],
    ['sales.order.due.payment', ['payment_type_id', 'account_id'], 'party_id'],
]);

test('edit forms reject records of another company', function (string $route, string $parameter, array $fields) {
    foreach ($fields as $field) {
        $this->put(route($route, $this->own[$parameter]), [$field => $this->other[$field]])
            ->assertSessionHas('error')->assertSessionHasErrorsIn('edit', [$field]);
    }
})->with([
    ['account-head.update', 'account_head_id', ['category_id']],
    ['income.update', 'account_head_id', ['category_id']],
    ['accounts.update', 'account_id', ['company_id', 'branch_id', 'payment_type_id']],
    ['branch.update', 'branch_id', ['company_id']],
    ['party.update', 'party_id', ['customer_company_id']],
    ['receiver.update', 'party_id', ['customer_company_id']],
    ['supplier.update', 'party_id', ['customer_company_id']],
    ['product.update', 'product_id', ['category_id', 'brand_id']],
    ['receipt.update', 'original_receipt_id', ['company_id', 'branch_id', 'customer_company_id', 'party_id']],
    ['income.receipt.update', 'original_receipt_id', ['branch_id', 'party_id']],
    ['challan.update', 'original_receipt_id', ['branch_id', 'party_id']],
    ['direct.income.update', 'original_receipt_id', ['company_id', 'branch_id', 'customer_company_id', 'party_id']],
    ['sales.order.update', 'original_receipt_id', ['company_id', 'branch_id', 'customer_company_id', 'party_id']],
    ['purchase.update', 'original_receipt_id', ['customer_company_id', 'party_id']],
]);

test('item rows cannot point to records of another company', function () {
    $this->post(route('sales.order.store'), ['product_id' => [$this->own['product_id'], $this->other['product_id']]])
        ->assertSessionHasErrorsIn('add', ['product_id']);

    $row = ['category_id' => $this->own['category_id'], 'account_head_id' => $this->own['account_head_id'], 'qty' => 1, 'rate' => 10, 'amount' => 10];
    $payload = [
        'type' => 'Expense', 'receipt_date' => '2026-12-27', 'status' => 'Completed',
        'company_id' => $this->own['company_id'], 'branch_id' => $this->own['branch_id'],
        'customer_company_id' => $this->own['customer_company_id'], 'party_id' => $this->own['party_id'],
    ];

    foreach (['category_id', 'account_head_id'] as $field) {
        $this->post(route('receipt.store'), [...$payload, 'items' => json_encode([$row, [...$row, $field => $this->other[$field]]])])
            ->assertSessionHasErrorsIn('add', [$field]);
    }
    expect(Receipt::where('type', 'Expense')->exists())->toBeFalse();

    $this->post(route('receipt.store'), [...$payload, 'items' => json_encode([$row])])->assertSessionMissing('error')->assertSessionHasNoErrors();
    expect(Receipt::where('type', 'Expense')->sole()->party_id)->toBe($this->own['party_id']);
});

test('ids already saved on the edited record stay allowed', function () {
    $receipt = Receipt::find($this->own['original_receipt_id']);
    $receipt->update(['party_id' => $this->other['party_id']]);
    ReceiptItem::create(['receipt_id' => $receipt->id, 'category_id' => $this->other['category_id'], 'qty' => 1, 'rate' => 1, 'amount' => 1]);

    $this->put(route('challan.update', $receipt), ['party_id' => $this->other['party_id'], 'items' => json_encode([['category_id' => $this->other['category_id']]])])
        ->assertSessionMissing('error');
    $this->put(route('challan.update', $receipt), ['party_id' => $this->other['party_id'], 'branch_id' => $this->other['branch_id']])
        ->assertSessionHasErrorsIn('edit', ['branch_id']);
});

test('users can use records of a company they created and a super admin can use any', function () {
    Company::whereKey($this->other['company_id'])->update(['created_by' => $this->own['user']->id]);
    $this->post(route('branch.store'), ['company_id' => $this->other['company_id']])->assertSessionMissing('error');

    Company::whereKey($this->other['company_id'])->update(['created_by' => null]);
    $this->post(route('branch.store'), ['company_id' => $this->other['company_id']])->assertSessionHas('error');

    $this->actingAs(User::factory()->create()->assignRole('Super-Admin'))
        ->post(route('branch.store'), ['company_id' => $this->other['company_id']])->assertSessionMissing('error');
});

test('a direct income payment goes to the cash account of its own company', function () {
    $this->actingAs($this->other['user']);
    $payload = ['receipt_date' => '2026-12-27', 'details' => ['Work'], 'qty' => [1], 'rate' => [50], 'paid_amount' => 50, 'status' => 'Completed'];
    $this->post(route('direct.income.store'), $payload)->assertSessionHas('success');

    expect((float) Account::find($this->other['account_id'])->current_balance)->toBe(150.0)
        ->and((float) Account::find($this->own['account_id'])->current_balance)->toBe(100.0);

    $this->put(route('direct.income.update', Receipt::where('type', 'Direct-Income')->sole()), [...$payload, 'paid_amount' => 20, 'company_id' => $this->other['company_id'], 'branch_id' => $this->other['branch_id']])
        ->assertSessionHas('success');
    expect((float) Account::find($this->other['account_id'])->current_balance)->toBe(120.0)
        ->and((float) Account::find($this->own['account_id'])->current_balance)->toBe(100.0);
});

test('serial checks do not answer for receipts of another company', function () {
    $item = ReceiptItem::create(['receipt_id' => $this->other['original_receipt_id'], 'product_id' => $this->other['product_id'], 'qty' => 1, 'rate' => 1, 'amount' => 1]);

    $this->getJson(route('warehouse.serial.check', ['serial_no' => 'S1', 'receipt_item_id' => $item->id]))->assertForbidden();
    $this->getJson(route('ajax.check.serial', ['serial_no' => 'S1', 'product_id' => $this->other['product_id'], 'receipt_id' => $this->other['original_receipt_id']]))->assertForbidden();
});

test('the challan payment form only offers payment types of the user', function () {
    $response = $this->get(route('challan.show', $this->own['original_receipt_id']))->assertOk();

    expect($response->viewData('paymentTypes')->pluck('id')->all())->toBe([$this->own['payment_type_id']]);
});
