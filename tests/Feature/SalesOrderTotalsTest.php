<?php

use App\Models\Branch;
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

test('a sales order with five products stores its sub total, vat and grand total', function () {
    Role::findOrCreate('Super-Admin');
    $company = Company::create(['name' => 'A']);
    $branch = Branch::create(['company_id' => $company->id, 'branch_id' => 'BR-1', 'name' => 'Main']);
    $customer = CustomerCompany::create(['company_id' => $company->id, 'name' => 'Customer', 'status' => 'Customer']);
    $party = Party::create(['party_id' => 'P-1', 'name' => 'Contact', 'type' => 'Customer', 'customer_company_id' => $customer->id]);
    $this->actingAs(User::factory()->create(['company_id' => $company->id, 'branch_id' => $branch->id])->assignRole('Super-Admin'));

    $products = collect(range(1, 5))->map(function (int $number) use ($company, $branch) {
        $product = Product::create(['company_id' => $company->id, 'product_code' => "C$number", 'name' => "Product $number", 'current_stock' => 2]);
        foreach (['A', 'B'] as $suffix) {
            SerialNumber::create(['company_id' => $company->id, 'branch_id' => $branch->id, 'product_id' => $product->id, 'serial_no' => "S$number$suffix", 'status' => 'Available']);
        }

        return $product;
    });

    // Five products, 2 x 115 each including 15% VAT: 1000 + 150 VAT - 50 discount.
    $payload = [
        'company_id' => $company->id,
        'branch_id' => $branch->id,
        'customer_company_id' => $customer->id,
        'party_id' => $party->id,
        'receipt_date' => '2026-12-26',
        'product_id' => $products->pluck('id')->all(),
        'qty' => array_fill(0, 5, 2),
        'po_value' => array_fill(0, 5, 115),
        'vat_percent' => array_fill(0, 5, 15),
        'serial_json' => array_map(fn (int $number) => json_encode(["S{$number}A", "S{$number}B"]), range(1, 5)),
        'discount' => 50,
        'status' => 'Completed',
    ];
    $this->post(route('sales.order.store'), $payload)->assertSessionHas('success');

    $order = Receipt::where('type', 'Sales-Order')->sole();
    expect((float) $order->sub_total)->toBe(1000.0)
        ->and((float) $order->discount)->toBe(50.0)
        ->and((float) $order->total_amount)->toBe(1100.0)
        ->and((float) $order->due_amount)->toBe(1100.0)
        ->and((int) $order->total_qty)->toBe(10);

    $this->put(route('sales.order.update', $order), [...$payload, 'discount' => 0])->assertSessionHas('success');
    expect((float) $order->fresh()->total_amount)->toBe(1150.0);
});
