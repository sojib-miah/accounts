<?php

use App\Models\Branch;
use App\Models\Company;
use App\Models\CompanyPackage;
use App\Models\Contact;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('a password cannot be reset without a valid token', function () {
    $user = User::factory()->create();
    $payload = ['email' => $user->email, 'password' => 'new-secret', 'password_confirmation' => 'new-secret'];

    $this->post(route('admin.password.update'), $payload)->assertSessionHasErrors('token');
    $this->post(route('admin.password.update'), [...$payload, 'token' => 'wrong'])->assertSessionHas('error');
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();

    $token = Password::createToken($user);
    $this->post(route('admin.password.update'), [...$payload, 'token' => $token])->assertRedirect(route('admin.login'));
    expect(Hash::check('new-secret', $user->fresh()->password))->toBeTrue();
});

test('guests cannot list or delete contact requests or clear the cache', function () {
    $contact = Contact::create(['name' => 'A', 'phone' => '1', 'email' => 'a@example.com', 'message' => 'Hi']);

    $this->get(route('contact.show'))->assertRedirect(route('admin.login'));
    $this->delete(route('contact.destroy', $contact))->assertRedirect(route('admin.login'));
    $this->get(route('cache.clear'))->assertRedirect(route('admin.login'));
    expect($contact->fresh())->not->toBeNull();
});

test('only a super admin can change a payment status', function () {
    $user = User::factory()->create()->assignRole(Role::findOrCreate('User'));
    $package = Package::create(['name' => 'Pro', 'price' => 100]);
    $payment = Payment::create(['user_id' => $user->id, 'package_id' => $package->id, 'tran_id' => 'T1', 'amount' => 100, 'status' => 'Pending']);

    $this->actingAs($user)->patch(route('admin.payment.update-status', $payment), ['status' => 'Paid'])->assertForbidden();
    expect($payment->fresh()->status)->toBe('Pending');
    $this->get(route('admin.payment.show', $payment))->assertOk();
    $this->actingAs(User::factory()->create())->get(route('admin.payment.show', $payment))->assertForbidden();
});

test('a demo request without a message is saved', function () {
    $this->post(route('contact.store'), ['name' => 'A', 'phone' => '1', 'email' => 'a@example.com'])->assertSessionHas('success');
    expect(Contact::sole()->message)->toBe('');
});

function companyUser(string $companyName): User
{
    $company = Company::create(['name' => $companyName]);
    $branch = Branch::create(['company_id' => $company->id, 'branch_id' => 'BR-'.$companyName, 'name' => $companyName]);
    $user = User::factory()->create(['company_id' => $company->id, 'branch_id' => $branch->id])->assignRole(Role::findOrCreate('User'));
    CompanyPackage::create(['company_id' => $company->id, 'user_id' => $user->id, 'package_id' => Package::create(['name' => 'P'.$companyName])->id, 'start_date' => today(), 'expire_date' => today()->addYear(), 'status' => 'Active']);

    return $user;
}

test('users can only open records of their own company', function () {
    $owner = companyUser('A');
    $stranger = companyUser('B');
    $product = Product::create(['company_id' => $owner->company_id, 'product_code' => '12', 'name' => 'Card', 'created_by' => $owner->id]);

    $this->actingAs($owner)->get(route('product.show', $product))->assertOk();
    $this->actingAs($stranger)->get(route('product.show', $product))->assertForbidden();
    $this->delete(route('product.destroy', $product))->assertForbidden();
    expect($product->fresh())->not->toBeNull();

    Role::findOrCreate('Super-Admin');
    $this->actingAs(User::factory()->create()->assignRole('Super-Admin'))->get(route('product.show', $product))->assertOk();
});

test('normal users cannot manage platform users, roles or packages', function () {
    $user = companyUser('A');
    Role::findOrCreate('Super-Admin');
    Permission::findOrCreate('user-list');
    $this->actingAs($user);

    foreach (['roles.index', 'permissions.index', 'users.index', 'users.deleted', 'package.index', 'admin.company-package.index'] as $route) {
        $this->get(route($route))->assertForbidden();
    }

    // Even with access to the user list, nobody but a Super-Admin can grant that role.
    $user->givePermissionTo('user-list');
    $this->put(route('users.update', $user), ['role' => 'Super-Admin'])->assertForbidden();
    expect($user->fresh()->hasRole('Super-Admin'))->toBeFalse();
});

test('users cannot move staff into a company they do not own', function () {
    $user = companyUser('A');
    $other = companyUser('B');

    $payload = ['name' => 'Staff', 'email' => 'staff@example.com', 'phone' => '1', 'password' => 'secret12'];
    $this->actingAs($user)->post(route('user.store'), [...$payload, 'company_id' => $other->company_id, 'branch_id' => $other->branch_id])
        ->assertSessionHasErrorsIn('add', ['company_id']);
    $this->put(route('user.update', $user), [...$payload, 'company_id' => $user->company_id, 'branch_id' => $user->branch_id])->assertSessionHas('success');
});

test('users cannot download the pdf of another company', function (string $route, string $type) {
    $owner = companyUser('A');
    $receipt = Receipt::create(['receipt_no' => 'R1', 'type' => $type, 'company_id' => $owner->company_id, 'branch_id' => $owner->branch_id, 'receipt_date' => today(), 'created_by' => $owner->id]);

    $this->actingAs(companyUser('B'))->get(route($route, $receipt))->assertForbidden();
})->with([['challan.pdf', 'Sales-Order'], ['purchase.pdf', 'Purchase-Order'], ['direct.income.pdf', 'Direct-Income'], ['sales.order.pdf', 'Sales-Order'], ['receipt.pdf', 'Expense']]);
