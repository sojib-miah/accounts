<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use PackageHelper;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $branches = Branch::with('company')
            ->when($request->filled('company_id'), function ($query) use ($request) {
                $query->where('company_id', $request->company_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('branch_id', 'like', "%{$search}%")
                        ->orWhere('phone_one', 'like', "%{$search}%")
                        ->orWhere('phone_two', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhereHas('company', function ($company) use ($search) {
                            $company->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when(!$user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('company_id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->latest()->paginate(10)->withQueryString();

        $companies = Company::orderBy('name')
            ->when(!$user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view('BackEnd.Branch.index', compact('branches', 'companies'));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('add', [
            'company_id' => 'required|exists:companies,id',
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('branches', 'name')
                    ->where('company_id', $request->company_id),
            ],
            'phone_one' => 'required|max:30',
            'phone_two' => 'nullable|max:30',
            'email' => 'nullable|email',
            'address' => 'nullable',
        ]);

        // package limit check
        // Package branch limit check
        if (!Auth::user()->hasRole('Super-Admin')) {

            $totalBranch = Branch::where(function ($q) {
                $q->where('created_by', Auth::id())
                    ->orWhere('company_id', Auth::user()->company_id);
            })->count();

            if ($message = PackageHelper::checkLimit('branch_limit', $totalBranch)) {
                return back()->with('error', $message);
            }
        }

        // Generate Branch ID
        $lastBranch = Branch::orderByDesc('branch_id')->first();

        $branchId = $lastBranch ? ((int) $lastBranch->branch_id + 1) : 10001;

        $branch = Branch::create([
            'company_id' => $request->company_id,
            'branch_id' => $branchId,
            'name' => $request->name,
            'phone_one' => $request->phone_one,
            'phone_two' => $request->phone_two,
            'email' => $request->email,
            'address' => $request->address,
            'created_by' => Auth::id(),
        ]);
        $user = Auth::user();

        if (is_null($user->branch_id)) {
            $user->update([
                'branch_id' => $branch->id,
            ]);
        }

        return redirect()->route('branch.index')->with('success', __('messages.branch_created_successfully'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validator = Validator::make($request->all(), [
            'company_id' => 'required|exists:companies,id',
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('branches', 'name')
                    ->where('company_id', $request->company_id)
                    ->ignore($branch->id),
            ],
            'phone_one' => 'required|max:30',
            'phone_two' => 'nullable|max:30',
            'email' => 'nullable|email',
            'address' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('branch.index')
                ->withErrors($validator, 'edit')
                ->withInput()
                ->with('edit_branch_id', $branch->id);
        }

        $branch->update([
            'company_id' => $request->company_id,
            'name' => $request->name,
            'phone_one' => $request->phone_one,
            'phone_two' => $request->phone_two,
            'email' => $request->email,
            'address' => $request->address,
        ]);

        return redirect()->route('branch.index')->with('success', __('messages.branch_updated_successfully'));
    }

    public function destroy(Branch $branch)
    {
        if (Receipt::where('branch_id', $branch->id)->exists()) {

            return back()->with(
                'error',
                'Branch cannot be deleted because receipts exist.'
            );
        }
        $branch->delete();

        return redirect()->route('branch.index')->with('success', __('messages.branch_deleted_successfully'));
    }
}
