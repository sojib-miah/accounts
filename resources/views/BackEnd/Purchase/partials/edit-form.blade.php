<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h5 class="mb-0">{{ __('common.purchase_information') }}</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">{{ __('common.po_no') }}</label>
                @php
                    $rawPoNumber = old('po_no', $purchase->po_no ?? $purchase->receipt_no);
                    $poPreviewNumber = str_starts_with((string) $rawPoNumber, 'PO-') ? $rawPoNumber : 'PO-' . $rawPoNumber;
                @endphp
                <input type="text" class="form-control" value="{{ $poPreviewNumber }}" readonly>
                <input type="hidden" name="receipt_no" value="{{ $purchase->receipt_no }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">{{ __('common.purchase_date') }}</label>
                <input type="date" name="receipt_date"
                    class="form-control @error('receipt_date') is-invalid @enderror"
                    value="{{ old('receipt_date', $purchase->receipt_date) }}" required>
                @error('receipt_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            {{-- Supplier Company --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">
                    {{ __('common.supplier_company') }}
                </label>

                <select name="customer_company_id" id="customer_company_id"
                    class="form-select select2 @error('customer_company_id') is-invalid @enderror" required>

                    <option value="">{{ __('common.select_supplier_company') }}</option>

                    @foreach ($customerCompanies as $company)
                        <option value="{{ $company->id }}"
                            {{ old('customer_company_id', $purchase->customer_company_id) == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach

                </select>

                @error('customer_company_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            {{-- Supplier --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">
                    {{ __('common.supplier') }}
                </label>

                <select name="party_id" id="party_id"
                    class="form-select select2 @error('party_id') is-invalid @enderror" required>

                    <option value="">{{ __('common.select_supplier') }}</option>

                </select>

                @error('party_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
    </div>
</div>
