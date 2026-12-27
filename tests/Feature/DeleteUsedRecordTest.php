<?php

use App\Models\Account;
use App\Models\Branch;
use App\Models\Company;
use App\Models\CompanyPackage;
use App\Models\Package;
use App\Models\PaymentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    seededUserRole();
    $role = Role::firstOrCreate(['name' => 'Super-Admin'])->givePermissionTo(Permission::all());
    $company = Company::create(['name' => 'A']);
    $this->branch = Branch::create(['company_id' => $company->id, 'branch_id' => 'BR-1', 'name' => 'Main']);
    $this->admin = User::factory()->create(['company_id' => $company->id])->assignRole($role);
    $this->type = PaymentType::create(['company_id' => $company->id, 'name' => 'Cash', 'status' => 'Active']);
    Account::create([
        'company_id' => $company->id, 'branch_id' => $this->branch->id, 'payment_type_id' => $this->type->id, 'account_name' => 'Cash', 'account_number' => '1',
        'account_holder_name' => 'A', 'address' => 'Dhaka', 'opening_balance' => 0, 'current_balance' => 0, 'status' => 'Active',
    ]);
    $this->package = Package::create(['name' => 'Pro']);
    CompanyPackage::create(['user_id' => $this->admin->id, 'package_id' => $this->package->id, 'start_date' => today(), 'expire_date' => today()->addYear(), 'status' => 'Active']);
    $this->actingAs($this->admin);
});

test('a record that is still used is kept and explained instead of failing', function () {
    foreach ([['payment-type.destroy', $this->type], ['branch.destroy', $this->branch], ['package.destroy', $this->package], ['roles.destroy', Role::findByName('Super-Admin')]] as [$route, $record]) {
        $this->delete(route($route, $record))->assertRedirect()->assertSessionHas('error', __('messages.record_in_use'));
        expect($record->fresh())->not->toBeNull();
    }
});

test('nobody can delete their own account', function () {
    foreach (['users.destroy', 'user.destroy'] as $route) {
        $this->delete(route($route, $this->admin))->assertSessionHas('error', __('messages.cannot_delete_own_account'));
    }
    expect($this->admin->fresh()->trashed())->toBeFalse();
});
