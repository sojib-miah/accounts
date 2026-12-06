<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\AccountHead;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $accountHeads = AccountHead::with(['category', 'creator'])->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($category) use ($search) {
                        $category->where('name', 'like', "%{$search}%");
                    });
            });
        })->where('type', 'Income')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->latest()->get();

        $categories = Category::where('status', 'Active')->where('type', 'Income')->orderBy('name')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();

        return view('BackEnd.Income.index', compact('accountHeads', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('add', [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|max:255',
            'status' => 'required|in:Active,Inactive',
        ]);

        AccountHead::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'type' => 'Income',
            'status' => $request->status,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('income.index')->with('success', __('messages.income_created_successfully'));
    }

    public function update(Request $request, AccountHead $accountHead)
    {
        $request->validateWithBag('edit', [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|max:255',
            'status' => 'required|in:Active,Inactive',
        ]);

        $accountHead->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'status' => $request->status,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('income.index')->with('success', __('messages.income_updated_successfully'));
    }

    public function destroy(AccountHead $income)
    {
        if ($income->receiptItems()->exists()) {
            return back()->with('error', __('messages.this_account_head_has_already_been_used_in_transactions_and_cannot_be_deleted'));
        }
        $income->delete();

        return redirect()->route('income.index')->with('success', __('messages.income_deleted_successfully'));
    }
}
