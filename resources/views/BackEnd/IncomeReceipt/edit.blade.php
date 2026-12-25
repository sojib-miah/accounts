@extends('BackEnd.Layouts.layout')

@section('title', __('common.modify_income_receipt'))

@section('content')
    <div class="py-4">
        <div class="mx-5">
            <form action="{{ route('income.receipt.update', $receipt->id) }}" method="POST" id="receiptForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="type" value="{{ $receipt->type }}">
                {{-- <input type="hidden" name="company_id" value="{{ $receipt->company_id }}"> --}}
                <input type="hidden" name="items" id="items_json">
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-lg-9">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('default-favicon.ico') }}"
                                            height="55">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                                                <div class="col-4 text-end">
                                                    <b>{{ __('common.receipt_no_colon') }}</b>
                                                </div>
                                                <div class="col-8">
                                                    <input type="text" class="form-control" readonly
                                                        value="{{ document_number($receipt->receipt_no, 'RC-') }}">
                                                </div>
                                            </div>
                                            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                                                <div class="col-4 text-end mt-2">
                                                    <b>{{ __('common.date_space_colon') }}</b>
                                                </div>
                                                <div class="col-8 mt-2">
                                                    <input type="date" name="receipt_date" class="form-control"
                                                        value="{{ old('receipt_date', $receipt->receipt_date) }}">
                                                </div>
                                            </div>
                                            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                                                <div class="col-4 text-end mt-2">
                                                    <b>{{ __('common.by_colon') }}</b>
                                                </div>
                                                <div class="col-8 mt-2">
                                                    <input type="text" class="form-control" readonly
                                                        value="{{ $receipt->creator->name ?? auth()->user()->name }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    {{-- company --}}
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            {{ __('common.company_name') }} <span class="text-danger">*</span>
                                        </label>
                                        <select name="company_id" id="company_id" class="form-select select2" required>
                                            <option value="">{{ __('common.select_company') }}</option>

                                            @foreach ($companies as $company)
                                                <option value="{{ $company->id }}"
                                                    {{ $receipt->company_id == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-3">
                                            <p><b>{{ __('common.company_name_space_colon') }}</b> <span
                                                    id="name">{{ $receipt->company->name ?? '' }}</span></p>
                                        </div>
                                    </div>
                                    <!-- Branch -->
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            {{ __('common.branch_name') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="branch_id" id="branch_id" class="form-select select2" required>
                                            <option value="">{{ __('common.select_branch') }}</option>

                                            @foreach ($branches as $branch)
                                                <option value="{{ $branch->id }}"
                                                    {{ $receipt->branch_id == $branch->id ? 'selected' : '' }}>
                                                    {{ $branch->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-3">
                                            <p class="mb-1"><b>{{ __('common.company_name_space_colon') }}</b>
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
                                                <span id="branch_phone">
                                                    {{ $receipt->branch->phone_one ?? '' }}
                                                </span>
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
                                    <!-- Party -->
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            {{ __('common.customer_name') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="party_id" id="party_id" class="form-select select2" required>
                                            @foreach ($parties as $party)
                                                <option value="{{ $party->id }}"
                                                    {{ $receipt->party_id == $party->id ? 'selected' : '' }}>
                                                    {{ $party->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-3">
                                            <p class="mb-1">
                                                <b>{{ __('common.name_space_colon') }}</b>
                                                <span id="party_name">
                                                    {{ $receipt->party->name ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.designation_space_colon') }}</b>
                                                <span id="party_designation">
                                                    {{ $receipt->party->designation ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.mobile_space_colon') }}</b>
                                                <span id="party_phone">
                                                    {{ $receipt->party->phone ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1"><b>{{ __('common.email_space_colon') }}</b> <span
                                                    id="party_email">{{ $receipt->party->email ?? '' }}</span></p>
                                            <p class="mb-1">
                                                <b>{{ __('common.address_space_colon') }}</b>
                                                <span id="party_address">
                                                    {{ $receipt->party->address ?? '' }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- ========================================= --}}
                        {{-- Income Item List --}}
                        {{-- ========================================= --}}
                        <div class="card shadow-sm mt-3">
                            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                <h4 class="mb-0">
                                    {{ __('common.invoice_items') }}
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
                                                <th width="40">
                                                    {{ __('common.sn') }}
                                                </th>
                                                <th width="180">
                                                    {{ __('common.category') }}
                                                </th>
                                                <th width="220">
                                                    {{ __('common.invoice') }}
                                                </th>
                                                <th width="120">
                                                    {{ __('common.qty') }}
                                                </th>
                                                <th width="120">
                                                    {{ __('common.unit_price') }}
                                                </th>
                                                <th width="130">
                                                    {{ __('common.total') }}
                                                </th>
                                                <th>
                                                    {{ __('common.remarks') }}
                                                </th>
                                                <th width="70">
                                                    {{ __('common.action') }}
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="expenseBody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        {{-- ========================================= --}}
                        {{-- Total --}}
                        {{-- ========================================= --}}
                        <div class="row mt-4">
                            <div class="col-md-8">
                            </div>
                            <div class="col-md-4">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="180">
                                            {{ __('common.total_qty') }}
                                        </th>
                                        <td>
                                            <input type="text" id="total_qty" class="form-control text-end" readonly
                                                value="0">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ __('common.sub_total') }}
                                        </th>
                                        <td>
                                            <input type="text" id="sub_total" class="form-control text-end" readonly
                                                value="0.00">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ __('common.discount') }}
                                        </th>
                                        <td>
                                            <input type="number" name="discount" id="discount"
                                                value="{{ old('discount', $receipt->discount ?? 0) }}"
                                                class="form-control text-end" min="0">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="d-flex flex-wrap align-items-center gap-2">
                                            <span>{{ __('common.vat') }}</span>
                                            <i class="fa-solid fa-circle-info mt-1"
                                                title="{{ __('common.vat_count_percentage') }}"></i>
                                        </th>
                                        <td>
                                            <input type="number" name="vat" id="vat"
                                                value="{{ old('vat', $receipt->vat ?? 0) }}"
                                                class="form-control text-end" min="0">
                                        </td>
                                    </tr>
                                    <tr class="table-primary">
                                        <th>
                                            {{ __('common.grand_total') }}
                                        </th>
                                        <td>
                                            <input type="text" id="grand_total" class="form-control text-end fw-bold"
                                                readonly value="0.00">
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    {{-- ========================================= --}}
                    {{-- Right Sidebar --}}
                    {{-- ========================================= --}}
                    <div class="col-lg-3">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                <strong>
                                    {{ __('common.invoice_notes') }}
                                </strong>
                            </div>
                            <div class="card-body">
                                <textarea name="remarks" rows="6" class="form-control">{{ old('remarks', $receipt->remarks) }}</textarea>
                                <button type="submit" class="btn btn-success w-100 mt-3">
                                    <i class="fa fa-save me-2"></i>
                                    {{ __('common.update_invoice') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
<script>
    window.expenseEditData = {
        receiptItems: @json($receiptItems),
        categories: @json($categories),
        receiptBranchId: @json($receipt->branch_id),
        receiptCompanyId: @json($receipt->company_id),
        receiptPartyId: @json($receipt->party_id)
    };
</script>
@push('scripts')
    @include('BackEnd.Receipt.partials.edit-script')
@endpush
