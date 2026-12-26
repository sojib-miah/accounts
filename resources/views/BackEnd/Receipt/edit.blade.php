@extends('BackEnd.Layouts.layout')

@section('title', __('common.modify_expense_receipt'))

@section('content')
    <div class="p-5">
        <div class="mt-3">
            <form action="{{ route('receipt.update', $receipt->id) }}" method="POST" id="receiptForm">
                @csrf
                @method('PUT')
                {{-- Hidden Fields --}}
                <input type="hidden" name="type" value="{{ $receipt->type }}">
                <input type="hidden" name="company_id" id="hidden_company_id" value="{{ $receipt->company_id }}">
                <input type="hidden" name="items" id="items_json">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="row">
                                    {{-- LOGO --}}
                                    <div class="col-md-6">
                                        <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('default-favicon.ico') }}"
                                            height="55">
                                    </div>
                                    {{-- RECEIPT DETAILS --}}
                                    <div class="col-md-6">
                                        <div class="row g-2">
                                            {{-- RECEIPT NO --}}
                                            <div class="col-12">
                                                <div class="row align-items-center g-2">
                                                    <div class="col-4 col-md-3 col-lg-4 text-md-end">
                                                        <b>{{ __('common.receipt_no_colon') }}</b>
                                                    </div>

                                                    <div class="col-8 col-md-9 col-lg-8">
                                                        <input type="text" class="form-control" readonly
                                                            value="{{ $receipt->receipt_no }}">
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- DATE --}}
                                            <div class="col-12">
                                                <div class="row align-items-center g-2">
                                                    <div class="col-4 col-md-3 col-lg-4 text-md-end">
                                                        <b>{{ __('common.date_space_colon') }}</b>
                                                    </div>

                                                    <div class="col-8 col-md-9 col-lg-8">
                                                        <input type="date" name="receipt_date" class="form-control"
                                                            value="{{ old('receipt_date', $receipt->receipt_date) }}"
                                                            required>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- CREATED BY --}}
                                            <div class="col-12">
                                                <div class="row align-items-center g-2">
                                                    <div class="col-4 col-md-3 col-lg-4 text-md-end">
                                                        <b>{{ __('common.by_colon') }}</b>
                                                    </div>

                                                    <div class="col-8 col-md-9 col-lg-8">
                                                        <input type="text" class="form-control" readonly
                                                            value="{{ $receipt->creator->name ?? auth()->user()->name }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>

                                {{-- COMPANY / BRANCH / PARTY --}}
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            {{ __('common.company_name') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="company_id" id="company_id" class="form-select select2" required>
                                            <option value="">{{ __('common.select_company') }}</option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->id }}" @selected(old('company_id', $receipt->company_id) == $company->id)
                                                    data-name="{{ $company->name }}"
                                                    {{ (int) $receipt->company_id === (int) $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-3">
                                            <p>
                                                <b>{{ __('common.company_name_space_colon') }}</b>
                                                <span id="name">{{ $receipt->company->name ?? '' }}</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            {{ __('common.branch_name') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="branch_id" id="branch_id" class="form-select select2" required>
                                            <option value="">{{ __('common.loading_branches') }}</option>
                                        </select>
                                        {{-- BRANCH INFORMATION --}}
                                        <div class="mt-3">
                                            <p class="mb-1">
                                                <b>{{ __('common.company_name_space_colon') }}</b>
                                                <span id="company_name">
                                                    {{ $receipt->branch->company->name ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.branch_name_space_colon') }}</b>
                                                <span id="branch_name">
                                                    {{ $receipt->branch->name ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.mobile_space_colon') }}</b>
                                                <span id="branch_phone">{{ $receipt->branch->phone_one ?? '' }}</span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.email_space_colon') }}</b>
                                                <span id="branch_email">
                                                    {{ $receipt->branch->email ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.address_space_colon') }}</b>
                                                <span id="branch_address">
                                                    {{ $receipt->branch->address ?? '' }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    <!-- customer company-->
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            {{ __('common.party_name') }} <span class="text-danger">*</span>
                                        </label>
                                        <select name="customer_company_id" id="customer_company_id"
                                            class="form-select select2" required>
                                            <option value="">{{ __('common.select_customer') }}</option>
                                            @foreach ($customerCompanies as $company)
                                                <option value="{{ $company->id }}"
                                                    {{ (int) old('customer_company_id', $receipt->customer_company_id) === (int) $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="mt-3">
                                            <p class="mb-1"><b>{{ __('common.name_space_colon') }}</b> <span
                                                    id="customer_company_name"></span></p>
                                            <p class="mb-1"><b>{{ __('common.mobile_space_colon') }}</b> <span
                                                    id="customer_company_phone"></span>
                                            </p>
                                            <p class="mb-1"><b>{{ __('common.email_space_colon') }}</b> <span
                                                    id="customer_company_email"></span>
                                            </p>
                                            <p class="mb-1"><b>{{ __('common.address_space_colon') }}</b> <span
                                                    id="customer_company_address"></span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            {{ __('common.contact_name') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="party_id" id="party_id" class="form-select select2" required>
                                            <option value="">{{ __('common.select_customer') }}</option>
                                            @foreach ($parties as $party)
                                                <option value="{{ $party->id }}" data-name="{{ $party->name }}"
                                                    data-designation="{{ $party->designation }}"
                                                    data-phone="{{ $party->phone }}" data-email="{{ $party->email }}"
                                                    data-address="{{ $party->address }}"
                                                    {{ (int) old('party_id', $receipt->party_id) === (int) $party->id ? 'selected' : '' }}>
                                                    {{ $party->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        {{-- PARTY INFORMATION --}}
                                        <div class="mt-3">
                                            <p class="mb-1">
                                                <b>{{ __('common.name_space_colon') }}</b>
                                                <span id="party_name">{{ $receipt->party->name ?? '' }}</span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.designation_space_colon') }}</b>
                                                <span
                                                    id="party_designation">{{ $receipt->party->designation ?? '' }}</span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.mobile_space_colon') }}</b>
                                                <span id="party_phone">{{ $receipt->party->phone ?? '' }}</span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.email_space_colon') }}</b>
                                                <span id="party_email">{{ $receipt->party->email ?? '' }}</span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.address_space_colon') }}</b>
                                                <span id="party_address">{{ $receipt->party->address ?? '' }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- EXPENSE ITEMS --}}
                        <div class="card shadow-sm mt-3">
                            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                <h4 class="mb-0"><i class="fa-solid fa-tag me-2"></i> {{ __('common.expense_items') }}
                                </h4>
                                <button type="button" id="addRow" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus me-2"></i>
                                    {{ __('common.add_row') }}
                                </button>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th width="40">{{ __('common.sn') }}</th>
                                                <th width="220">{{ __('common.category') }}</th>
                                                <th width="250">{{ __('common.expense') }}</th>
                                                <th width="150">{{ __('common.qty') }}</th>
                                                <th width="200">{{ __('common.unit_price') }}</th>
                                                <th width="200">{{ __('common.total_price') }}</th>
                                                <th>{{ __('common.remarks') }}</th>
                                                <th width="70">{{ __('common.action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody id="expenseBody"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- TOTAL SECTION --}}
                        <div class="row mt-4">
                            <div class="col-md-8">
                                <div>
                                    <label class="form-label">{{ __('common.receipt_notes') }}</label>
                                    <textarea name="remarks" rows="6" class="form-control" placeholder="{{ __('common.enter_receipt_notes') }}">{{ old('remarks', $receipt->remarks) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <table class="table">
                                    <tr>
                                        <th width="180">{{ __('common.total_qty') }}</th>
                                        <td>
                                            <input type="text" id="total_qty" class="form-control text-end" readonly
                                                value="{{ $receipt->total_qty }}">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('common.sub_total') }}</th>
                                        <td>
                                            <input type="text" id="sub_total" class="form-control text-end" readonly
                                                value="{{ format_number($receipt->sub_total, 2, '.', '') }}">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('common.discount') }}</th>
                                        <td>
                                            <input type="number" name="discount" id="discount"
                                                value="{{ old('discount', $receipt->discount ?? 0) }}"
                                                class="form-control text-end" min="0">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ __('common.vat') }} (%)
                                        </th>
                                        <td>
                                            <input type="number" name="vat" id="vat"
                                                value="{{ old('vat', $receipt->vat ?? 0) }}"
                                                class="form-control text-end" min="0">
                                        </td>
                                    </tr>
                                    <tr class="table-primary">
                                        <th>{{ __('common.grand_total') }}</th>
                                        <td>
                                            <input type="text" id="grand_total" class="form-control text-end fw-bold"
                                                readonly value="{{ format_number($receipt->total_amount, 2, '.', '') }}">
                                        </td>
                                    </tr>
                                </table>

                                <div class="row g-2 mt-2">
                                    {{-- Back Button --}}
                                    <div class="col-12 col-md-4">
                                        <a href="{{ route('receipt.expense.index') }}" class="btn btn-secondary w-100">
                                            <i class="fa-solid fa-arrow-left me-1"></i>
                                            {{ __('common.back') }}
                                        </a>
                                    </div>

                                    {{-- Save as Draft --}}
                                    <div class="col-12 col-md-4">
                                        <button type="submit" name="status" value="Draft"
                                            class="btn btn-primary w-100">
                                            <i class="fa-regular fa-floppy-disk me-1"></i>
                                            {{ __('common.save_as_draft') }}
                                        </button>
                                    </div>

                                    {{-- Confirm --}}
                                    <div class="col-12 col-md-4">
                                        <button type="submit" name="status" value="Completed"
                                            class="btn btn-success w-100">
                                            <i class="fa-regular fa-floppy-disk me-1"></i>
                                            {{ __('common.confirm') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- DATA FOR JAVASCRIPT --}}
    <script>
        window.expenseEditData = {
            receiptItems: @json($receiptItems),
            categories: @json($categories),
            receiptBranchId: @json(old('branch_id', $receipt->branch_id)),
            receiptCompanyId: @json(old('company_id', $receipt->company_id)),
            receiptPartyId: @json(old('party_id', $receipt->party_id))
        };
    </script>
@endsection

@push('scripts')
    @include('BackEnd.Receipt.partials.edit-script')
@endpush
