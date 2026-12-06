<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\PaymentType;
use App\Models\ReceiptPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use PackageHelper;

class PaymentTypeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $paymentTypes = PaymentType::when($request->filled('search'), function ($query) use ($request) {
            $query->where('name', 'like', '%'.$request->search.'%');
        })->when($request->filled('company_id'), function ($query) use ($request) {
            $query->where('company_id', $request->company_id);
        })->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->latest()->paginate(10)->withQueryString();

        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view('BackEnd.PaymentType.index', compact('paymentTypes', 'companies'));
    }

    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $request->validateWithBag('add', [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('payment_types', 'name')
                    ->where('company_id', $companyId),
            ],
            'status' => 'required|in:Active,Inactive',
        ]);

        // package limit check
        if (! Auth::user()->hasRole('Super-Admin')) {
            $totalCompany = Company::where(function ($q) {
                $q->where('created_by', Auth::id())
                    ->orWhere('id', Auth::user()->company_id);
            })->count();

            if ($message = PackageHelper::checkLimit('payment_type_limit', $totalCompany)) {
                return back()->with('error', $message);
            }
        }

        PaymentType::create([
            'company_id' => Auth::user()->company_id,
            'name' => $request->name,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('payment-type.index')->with('success', __('messages.payment_type_added_successfully'));
    }

    public function update(Request $request, PaymentType $paymentType)
    {
        $companyId = Auth::user()->company_id;

        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('payment_types', 'name')
                    ->where('company_id', $companyId)
                    ->ignore($paymentType->id),
            ],
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('payment-type.index')
                ->withErrors($validator, 'edit')
                ->withInput()
                ->with('edit_payment_id', $paymentType->id);
        }

        $paymentType->update([
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->route('payment-type.index')->with('success', __('messages.payment_type_updated_successfully'));
    }

    public function destroy(PaymentType $paymentType)
    {
        if (ReceiptPayment::where('payment_type_id', $paymentType->id)->exists()) {
            return back()->with('error', __('messages.this_payment_type_has_already_been_used_in_transactions_and_cannot_be_deleted'));
        }
        $paymentType->delete();

        return redirect()->route('payment-type.index')->with('success', __('messages.payment_type_deleted_successfully'));
    }
}
