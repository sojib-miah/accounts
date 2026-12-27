<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\CompanyPackage;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $packages = Package::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%');
            })->latest()->paginate(15)->withQueryString();

        return view('BackEnd.Package.index', compact('packages'));
    }

    public function create()
    {
        return redirect()->route('package.index');
    }

    public function store(Request $request)
    {
        $request->validateWithBag('add', [
            'name' => 'required|string|max:100|unique:packages,name',
            'price' => 'required|numeric|min:0',
            'company_limit' => 'required',
            'branch_limit' => 'required',
            'user_limit' => 'required',
            'supplier_limit' => 'required',
            'customer_limit' => 'required',
            'payment_type_limit' => 'required',
            'account_limit' => 'required',
            'product_limit' => 'required',
            'sales_order_limit' => 'required',
            'storage_limit' => 'required|integer|min:0',
            'remarks' => 'nullable|string',
        ]);
        Package::create([
            'name' => $request->name,
            'price' => $request->price,
            'company_limit' => $request->company_limit,
            'branch_limit' => $request->branch_limit,
            'user_limit' => $request->user_limit,
            'supplier_limit' => $request->supplier_limit,
            'customer_limit' => $request->customer_limit,
            'account_limit' => $request->account_limit,
            'payment_type_limit' => $request->payment_type_limit,
            'product_limit' => $request->product_limit,
            'sales_order_limit' => $request->sales_order_limit,
            'storage_limit' => $request->storage_limit,
            'remarks' => $request->remarks,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('package.index')->with('success', __('messages.package_created_successfully'));
    }

    public function show(Package $package)
    {
        return view('BackEnd.Package.show', compact('package'));
    }

    public function edit(Package $package)
    {
        return response()->json($package);
    }

    public function update(Request $request, Package $package)
    {
        $request->validateWithBag('edit', [
            'name' => 'required|string|max:100|unique:packages,name,'.$package->id,
            'price' => 'required|numeric|min:0',
            'company_limit' => 'required',
            'branch_limit' => 'required',
            'user_limit' => 'required',
            'supplier_limit' => 'required',
            'customer_limit' => 'required',
            'payment_type_limit' => 'required',
            'account_limit' => 'required',
            'product_limit' => 'required',
            'sales_order_limit' => 'required',
            'storage_limit' => 'required|integer|min:0',
            'remarks' => 'nullable|string',
        ]);
        $package->update([
            'name' => $request->name,
            'price' => $request->price,
            'company_limit' => $request->company_limit,
            'branch_limit' => $request->branch_limit,
            'user_limit' => $request->user_limit,
            'supplier_limit' => $request->supplier_limit,
            'customer_limit' => $request->customer_limit,
            'payment_type_limit' => $request->payment_type_limit,
            'account_limit' => $request->account_limit,
            'product_limit' => $request->product_limit,
            'sales_order_limit' => $request->sales_order_limit,
            'storage_limit' => $request->storage_limit,
            'remarks' => $request->remarks,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('package.index')->with('success', __('messages.package_updated_successfully'));
    }

    public function destroy(Package $package)
    {
        if (CompanyPackage::where('package_id', $package->id)->exists()) {
            return back()->with('error', __('messages.record_in_use'));
        }
        $package->delete();

        return redirect()->route('package.index')->with('success', __('messages.package_deleted_successfully'));
    }
}
