<!-- Edit Party Modal -->
<div class="modal fade" id="editPartyModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editPartyForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('common.edit_customer') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- company Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                {{ __('party.customer_company') }}
                            </label>
                            <select name="customer_company_id" id="edit_customer_company_id"
                                class="form-select select2">
                                <option value="">{{ __('party.select_customer_company') }}</option>
                                @foreach ($customerCompanies as $company)
                                    <option value="{{ $company->id }}">
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_company_id', 'edit')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Customer Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                {{ __('party.customer_name') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                            @error('name', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- designation -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('party.designation') }}</label>
                            <input type="text" name="designation" id="edit_designation" class="form-control">
                            @error('designation', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Phone -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('party.phone') }}</label>
                            <input type="text" name="phone" id="edit_phone" class="form-control">
                            @error('phone', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('party.email') }}</label>
                            <input type="email" name="email" id="edit_email" class="form-control">
                            @error('email', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('party.status') }}</label>
                            <select name="status" id="edit_status" class="form-select select2">
                                <option value="Active">{{ __('party.active') }}</option>
                                <option value="Inactive">{{ __('party.inactive') }}</option>
                            </select>
                            @error('status', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Address -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">{{ __('party.address') }}</label>
                            <textarea name="address" id="edit_address" rows="3" class="form-control"></textarea>
                            @error('address', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('common.close') }}</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save me-1"></i>
                        {{ __('party.update_customer') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
