@php
    $rawPoNumber = old('po_no', $poNo ?? $receiptNo);
    $poPreviewNumber = str_starts_with((string) $rawPoNumber, 'PO-') ? $rawPoNumber : 'PO-' . $rawPoNumber;
@endphp
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="mb-0"><i class="fa-solid fa-circle-info me-2"></i> {{ __('common.purchase_information') }}</h5>
    </div>
    <div class="card-body">
        <div class="row">
            {{-- PO No --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">{{ __('common.po_no') }}</label>
                <input type="text" class="form-control" value="{{ $poPreviewNumber }}" readonly>
                <input type="hidden" name="receipt_no" value="{{ old('receipt_no', $receiptNo) }}">
                <input type="hidden" name="po_no" value="{{ old('po_no', $poNo ?? $receiptNo) }}">
            </div>
            {{-- Purchase Date --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">{{ __('common.purchase_date') }}</label>
                <input type="date" name="receipt_date"
                    class="form-control @error('receipt_date') is-invalid @enderror"
                    value="{{ old('receipt_date', date('Y-m-d')) }}" required>
                @error('receipt_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            {{-- Supplier Company --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">{{ __('common.supplier_company') }}</label>
                <select name="customer_company_id" id="customer_company_id"
                    class="form-select select2 @error('customer_company_id') is-invalid @enderror" required>
                    <option value="">{{ __('common.select_supplier_company') }}</option>
                    @foreach ($customerCompanies as $company)
                        <option value="{{ $company->id }}" @selected(old('customer_company_id') == $company->id)>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
                @error('customer_company_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            {{-- Supplier --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">{{ __('party.supplier_name') }}</label>
                <select name="party_id" id="party_id"
                    class="form-select select2 @error('party_id') is-invalid @enderror" required>
                    <option value="">{{ __('common.select_supplier') }}</option>
                </select>
                @error('party_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>
