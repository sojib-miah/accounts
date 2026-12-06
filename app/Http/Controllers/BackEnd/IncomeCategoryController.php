<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::with(['creator', 'updater'])->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        })->where('type', 'Income')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->latest()->get();

        return view('BackEnd.IncomeCategory.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('add', [
            'name' => 'required|max:255',
            'status' => 'required|in:Active,Inactive',
        ]);

        Category::create([
            'company_id' => auth()->user()->company_id,
            'name' => $request->name,
            'type' => 'Income',
            'status' => $request->status,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('income.category.index')->with('success', __('messages.category_created_successfully'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validateWithBag('edit', [
            'name' => 'required|max:255',
            'status' => 'required|in:Active,Inactive',
        ]);

        $category->update([
            'name' => $request->name,
            'status' => $request->status,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('income.category.index')->with('success', __('messages.category_updated_successfully'));
    }

    public function destroy(Category $category)
    {
        if ($category->accountHeads()->exists()) {
            return back()->with('error', __('messages.this_category_is_already_used_by_income_list_delete_those_account_income_list'));
        }
        $category->delete();

        return redirect()->route('income.category.index')->with('success', __('messages.category_deleted_successfully'));
    }
}
