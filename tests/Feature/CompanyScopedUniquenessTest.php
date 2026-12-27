<?php

use App\Models\Branch;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Company;
use App\Models\CustomerCompany;
use App\Models\Party;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\SerialNumber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('Super-Admin');
});

function ownerWithCompany(string $companyName): User
{
    $company = Company::create(['name' => $companyName]);
    $branch = Branch::create(['company_id' => $company->id, 'branch_id' => 'BR-'.$companyName, 'name' => $companyName.' branch']);

    return User::factory()->create(['company_id' => $company->id, 'branch_id' => $branch->id])->assignRole('Super-Admin');
}

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function productPayload(array $overrides = []): array
{
    return array_merge([
        'product_code' => '12',
        'sku' => '34',
        'model_no' => '56',
        'category_id' => Category::firstOrCreate(['name' => 'Paper', 'type' => 'Product'])->id,
        'brand_id' => Brand::firstOrCreate(['name' => 'Acme'])->id,
        'name' => 'Card',
        'unit' => 'PCS',
        'minimum_stock' => 0,
        'status' => 'Active',
    ], $overrides);
}

/**
 * @param  list<string>  $serials
 * @return array<string, mixed>
 */
function purchasePayload(User $user, Product $product, array $serials): array
{
    $supplier = CustomerCompany::create(['company_id' => $user->company_id, 'name' => 'Supplier', 'status' => 'Supplier']);
    $party = Party::create(['party_id' => fake()->unique()->uuid(), 'name' => 'Contact', 'type' => 'Supplier', 'customer_company_id' => $supplier->id]);

    return [
        'receipt_date' => '2026-12-26',
        'customer_company_id' => $supplier->id,
        'party_id' => $party->id,
        'product_id' => [$product->id],
        'qty' => [count($serials)],
        'po_value' => [10],
        'vat_percent' => [0],
        'serial_json' => [json_encode($serials)],
    ];
}

test('a company cannot reuse its own product code, sku or model', function (string $field) {
    $user = ownerWithCompany('A');
    $this->actingAs($user)->post(route('product.store'), productPayload())->assertSessionHasNoErrors();

    $second = array_merge(productPayload(['product_code' => 'x', 'sku' => 'y', 'model_no' => 'z']), [$field => productPayload()[$field]]);

    $this->post(route('product.store'), $second)->assertSessionHasErrorsIn('add', [$field]);
    expect(Product::count())->toBe(1);
})->with(['product_code', 'sku', 'model_no']);

test('another company can use the same product code, sku and model', function () {
    $this->actingAs(ownerWithCompany('A'))->post(route('product.store'), productPayload())->assertSessionHasNoErrors();
    $this->actingAs(ownerWithCompany('B'))->post(route('product.store'), productPayload())->assertSessionHasNoErrors();

    expect(Product::where('product_code', '12')->count())->toBe(2);
});

test('users without a company each have their own product codes', function () {
    [$first, $second] = User::factory()->count(2)->create()->each->assignRole('Super-Admin');

    $this->actingAs($first)->post(route('product.store'), productPayload())->assertSessionHasNoErrors();
    $this->actingAs($second)->post(route('product.store'), productPayload())->assertSessionHasNoErrors();
    $this->post(route('product.store'), productPayload())->assertSessionHasErrorsIn('add', ['product_code', 'sku', 'model_no']);
});

test('editing checks codes against the company that owns the product', function () {
    $owner = ownerWithCompany('A');
    $this->actingAs($owner)->post(route('product.store'), productPayload());
    $this->post(route('product.store'), productPayload(['product_code' => 'x', 'sku' => 'y', 'model_no' => 'z']));
    $product = Product::where('product_code', 'x')->first();

    $this->actingAs(User::factory()->create()->assignRole('Super-Admin'));
    $this->put(route('product.update', $product), productPayload())->assertSessionHasErrorsIn('edit', ['product_code', 'sku', 'model_no']);
    $this->put(route('product.update', $product), productPayload(['product_code' => 'x', 'sku' => 'y', 'model_no' => 'z', 'name' => 'New']))->assertSessionHasNoErrors();
    expect($product->fresh()->name)->toBe('New');
});

test('serial numbers are unique per company', function () {
    $a = ownerWithCompany('A');
    $b = ownerWithCompany('B');
    $this->actingAs($a)->post(route('product.store'), productPayload());
    $this->actingAs($b)->post(route('product.store'), productPayload());
    $productA = Product::where('company_id', $a->company_id)->first();
    $productB = Product::where('company_id', $b->company_id)->first();

    $this->actingAs($a)->post(route('purchase.store'), purchasePayload($a, $productA, ['S1', 'S2']))->assertSessionHas('success');
    $this->getJson(route('purchase.check.serial', ['serial_no' => 's1']))->assertJson(['exists' => true]);
    $this->post(route('purchase.store'), purchasePayload($a, $productA, ['S1']))->assertSessionHas('error');

    $this->actingAs($b)->getJson(route('purchase.check.serial', ['serial_no' => 'S1']))->assertJson(['exists' => false]);
    $this->post(route('purchase.store'), purchasePayload($b, $productB, ['S1', 'S2']))->assertSessionHas('success');

    expect(SerialNumber::where('serial_no', 'S1')->count())->toBe(2);
});

test('a purchase edited by a super admin keeps its company', function () {
    $owner = ownerWithCompany('A');
    $this->actingAs($owner)->post(route('product.store'), productPayload());
    $payload = purchasePayload($owner, Product::first(), ['S1']);
    $this->post(route('purchase.store'), $payload);
    $purchase = Receipt::where('type', 'Purchase-Order')->first();

    $this->actingAs(User::factory()->create()->assignRole('Super-Admin'))
        ->put(route('purchase.update', $purchase), $payload)->assertSessionHas('success');

    expect(SerialNumber::sole())->company_id->toBe($owner->company_id)->created_by->toBe($owner->id);
});
