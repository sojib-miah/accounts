<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\CompanyPackage;
use App\Models\Package;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use PackageHelper;

class CompanyUserController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $users = User::with(['company', 'branch', 'creator'])
            ->when($request->filled('company_id'), function ($query) use ($request) {
                $query->where('company_id', $request->company_id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhereHas('company', function ($company) use ($search) {
                            $company->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('branch', function ($branch) use ($search) {
                            $branch->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                if ($user->company_id) {
                    $query->where('company_id', $user->company_id)->orWhere('created_by', $user->id);
                } else {
                    $query->where('id', $user->id);
                }
            })->latest()->paginate(10)->withQueryString();

        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)
                        ->orWhere('created_by', $user->id);
                });
            })
            ->get();

        $branches = Branch::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('company_id', $user->company_id)
                        ->orWhere('created_by', $user->id);
                });
            })
            ->get();

        return view('BackEnd.CompanyUser.index', compact('users', 'companies', 'branches'));
    }

    /**
     * Super-Admins may pick any company, other users only their own companies.
     */
    private function ownedCompanyRule(): Exists
    {
        $user = Auth::user();

        return Rule::exists('companies', 'id')->when(! $user->hasRole('Super-Admin'), function (Exists $rule) use ($user) {
            $rule->where(function ($query) use ($user) {
                $query->where('id', $user->company_id)->orWhere('created_by', $user->id);
            });
        });
    }

    public function store(Request $request)
    {
        $request->validateWithBag('add', [
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|max:30',
            'company_id' => ['required', $this->ownedCompanyRule()],
            'branch_id' => ['required', Rule::exists('branches', 'id')->where('company_id', $request->company_id)],
            'password' => 'required|min:6',
        ]);

        // package limit check
        if (! Auth::user()->hasRole('Super-Admin')) {
            $totalCompany = Company::where(function ($q) {
                $q->where('created_by', Auth::id())
                    ->orWhere('id', Auth::user()->company_id);
            })->count();

            if ($message = PackageHelper::checkLimit('user_limit', $totalCompany)) {
                return back()->with('error', $message);
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company_id' => $request->company_id,
            'branch_id' => $request->branch_id,
            'created_by' => auth()->id(),
            'password' => Hash::make($request->password),
        ]);
        $trialPackage = Package::where('name', 'Trial')->where('is_active', true)->first();
        if ($trialPackage) {
            CompanyPackage::create([
                'company_id' => $request->company_id,
                'user_id' => $user->id,
                'package_id' => $trialPackage->id,
                'start_date' => now(),
                'expire_date' => now()->addDays(15), // or addYear() if your trial is 1 year
                'status' => 'Active',
            ]);
        }
        $user->assignRole('User');

        return redirect()->route('user.index')->with('success', __('messages.user_created_successfully'));
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'required|max:30',
            'company_id' => ['required', $this->ownedCompanyRule()],
            'branch_id' => ['required', Rule::exists('branches', 'id')->where('company_id', $request->company_id)],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('user.index')
                ->withErrors($validator, 'edit')
                ->withInput()
                ->with('edit_user_id', $user->id);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company_id' => $request->company_id,
            'branch_id' => $request->branch_id,
        ]);

        return redirect()->route('user.index')->with('success', __('messages.user_updated_successfully'));
    }

    public function destroy(User $user)
    {
        DB::beginTransaction();
        try {
            $user->delete();
            CompanyPackage::where('user_id', $user->id)->update(['status' => 'Cancelled']);
            DB::commit();

            return back()->with('success', __('messages.user_deleted_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}
