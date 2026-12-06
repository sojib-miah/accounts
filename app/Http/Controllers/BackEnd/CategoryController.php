<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Company;
use App\Models\ReceiptItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $categories = Category::with(['creator', 'updater', 'company'])
            ->when($request->filled('company_id'), function ($query) use ($request) {
                $query->where('company_id', $request->company_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })->where('type', 'Expense')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
                $query->where('created_by', Auth::id());
            })->latest()->paginate(10)->withQueryString();

        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view('BackEnd.Category.index', compact('categories', 'companies'));
    }

    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $request->validateWithBag('add', [
            'name' => ['required', 'string', 'max:100'],
            'status' => 'required|in:Active,Inactive',
        ]);

        Category::create([
            'company_id' => $companyId,
            'name' => $request->name,
            'type' => 'Expense',
            'status' => $request->status,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('category.index')->with('success', __('messages.category_created_successfully'));
    }

    public function update(Request $request, Category $category)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('category.index')
                ->withErrors($validator, 'edit')
                ->withInput()
                ->with('edit_category_id', $category->id);
        }

        $category->update([
            'name' => $request->name,
            'status' => $request->status,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('category.index')->with('success', __('messages.category_updated_successfully'));
    }

    public function destroy(Category $category)
    {
        foreach ($category->accountHeads as $head) {
            if (ReceiptItem::where('account_head_id', $head->id)->exists()) {
                return back()->with('error', __('messages.this_category_has_been_used_in_transactions_and_cannot_be_deleted'));
            }
        }

        $category->accountHeads()->delete();
        $category->delete();

        return redirect()->route('category.index')->with('success', __('messages.category_deleted_successfully'));
    }
}
