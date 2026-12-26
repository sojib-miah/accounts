<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Company;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use PackageHelper;

class ProductController extends Controller
{
    /**
     * Unique inside one company, or inside one user's own products when that
     * user does not belong to a company. Other companies may reuse the value.
     */
    private function uniqueForOwner(string $column, ?int $companyId, ?int $userId): Unique
    {
        return Rule::unique('products', $column)->where(function ($query) use ($companyId, $userId) {
            if ($companyId) {
                $query->where('company_id', $companyId);
            } else {
                $query->whereNull('company_id')->where('created_by', $userId);
            }
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Product::with('category');

        if (! Auth::user()->hasRole('Super-Admin')) {
            $query->where(function ($q) {
                $q->where('company_id', Auth::user()->company_id)
                    ->where('created_by', Auth::id());
            });
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('product_code', 'like', "%{$request->search}%")
                    ->orWhere('barcode', 'like', "%{$request->search}%")
                    ->orWhere('sku', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        $categories = Category::where('type', 'Product')
            ->where('status', 'Active')
            ->when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
                $q->where('created_by', Auth::id());
            })->orderBy('name')->get();

        $brands = Brand::where('status', 'Active')
            ->when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
                $q->where('created_by', Auth::id());
            })->orderBy('name')->get();

        $statisticsQuery = Product::query();

        if (! Auth::user()->hasRole('Super-Admin')) {
            $statisticsQuery->where(function ($q) {
                $q->where('company_id', Auth::user()->company_id)
                    ->where('created_by', Auth::id());
            });
        }

        $statistics = [
            'total' => (clone $statisticsQuery)->count(),
            'active' => (clone $statisticsQuery)->where('status', 'Active')->count(),
            'inactive' => (clone $statisticsQuery)->where('status', 'Inactive')->count(),
            'low_stock' => (clone $statisticsQuery)
                ->whereColumn('current_stock', '<=', 'minimum_stock')
                ->count(),
        ];

        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view('BackEnd.Product.index', compact('products', 'categories', 'brands', 'statistics', 'companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id;
        $userId = Auth::id();

        $request->validateWithBag('add', [
            'product_code' => ['required', 'max:255', $this->uniqueForOwner('product_code', $companyId, $userId)],
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|max:255',
            'model_no' => ['required', 'max:255', $this->uniqueForOwner('model_no', $companyId, $userId)],
            'barcode' => 'nullable',
            'sku' => ['required', 'max:255', $this->uniqueForOwner('sku', $companyId, $userId)],
            'unit' => 'required',
            'minimum_stock' => 'required|numeric|min:0',
            'status' => 'required',
            'description' => 'nullable',
            'start_warranty' => 'nullable|date',
            'end_warranty' => 'nullable|date|after:start_warranty',
        ]);

        // package limit check
        if (! Auth::user()->hasRole('Super-Admin')) {
            $totalCompany = Company::where(function ($q) {
                $q->where('created_by', Auth::id())
                    ->orWhere('id', Auth::user()->company_id);
            })->count();

            if ($message = PackageHelper::checkLimit('product_limit', $totalCompany)) {
                return back()->with('error', $message);
            }
        }

        Product::create([
            'company_id' => Auth::user()->company_id,
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'product_code' => $request->product_code,
            'model_no' => $request->model_no,
            'barcode' => $request->barcode,
            'sku' => $request->sku,
            'name' => $request->name,
            'minimum_stock' => $request->minimum_stock,
            'unit' => $request->unit,
            'start_warranty' => $request->start_warranty,
            'end_warranty' => $request->end_warranty,
            'description' => $request->description,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('product.index')->with('success', __('messages.product_created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'company', 'creator']);

        return view('BackEnd.Product.show', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $companyId = $product->company_id;
        $userId = $product->created_by;

        $validator = Validator::make($request->all(), [
            'product_code' => ['required', 'max:255', $this->uniqueForOwner('product_code', $companyId, $userId)->ignore($product->id)],
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|max:255',
            'model_no' => ['required', 'max:255', $this->uniqueForOwner('model_no', $companyId, $userId)->ignore($product->id)],
            'minimum_stock' => 'required|numeric|min:0',
            'unit' => 'required',
            'sku' => ['required', 'max:255', $this->uniqueForOwner('sku', $companyId, $userId)->ignore($product->id)],
            'barcode' => 'nullable',
            'status' => 'required',
            'description' => 'nullable',
            'start_warranty' => 'nullable|date',
            'end_warranty' => 'nullable|date|after:start_warranty',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('product.index')
                ->withErrors($validator, 'edit')
                ->withInput()
                ->with('edit_product_id', $product->id);
        }

        $product->update([
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'product_code' => $request->product_code,
            'model_no' => $request->model_no,
            'barcode' => $request->barcode,
            'sku' => $request->sku,
            'name' => $request->name,
            'minimum_stock' => $request->minimum_stock,
            'unit' => $request->unit,
            'status' => $request->status,
            'description' => $request->description,
            'start_warranty' => $request->start_warranty,
            'end_warranty' => $request->end_warranty,
        ]);

        return redirect()->route('product.index')->with('success', __('messages.product_updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->receiptItems()->exists()) {
            return back()->with('error', __('messages.this_product_is_already_used_in_transactions_and_cannot_be_deleted'));
        }
        $product->delete();

        return redirect()->route('product.index')->with('success', __('messages.product_deleted_successfully'));
    }
}
