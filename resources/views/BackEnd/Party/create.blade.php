<!-- Add Party Modal -->
<div class="modal fade" id="addPartyModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('party.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('party.add_customer') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- company Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                {{ __('party.customer_company') }}
                            </label>
                            <select name="customer_company_id" class="form-select select2" id="add_customer_company_id">
                                <option value="">{{ __('party.select_customer_company') }}</option>
                                @foreach ($customerCompanies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ old('customer_company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_company_id', 'add')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- Party Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                {{ __('party.customer_name') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" placeholder="{{ __('common.enter_payee_name') }}"
                                required value="{{ old('name') }}">
                            @error('name', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- designation -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('party.designation') }}</label>
                            <input type="text" name="designation" class="form-control"
                                placeholder="{{ __('common.enter_designation') }}" value="{{ old('designation') }}">
                            @error('designation', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Phone -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('party.phone') }}</label>
                            <input type="text" name="phone" class="form-control" placeholder="{{ __('common.enter_phone_number') }}"
                                value="{{ old('phone') }}">
                            @error('phone', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('party.email') }}</label>
                            <input type="email" name="email" class="form-control" placeholder="{{ __('common.enter_email_address') }}"
                                value="{{ old('email') }}">
                            @error('email', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('party.status') }}</label>
                            <select name="status" class="form-select select2">
                                <option value="Active" selected>{{ __('party.active') }}</option>
                                <option value="Inactive">{{ __('party.inactive') }}</option>
                            </select>
                            @error('status', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Address -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">{{ __('party.address') }}</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="{{ __('common.enter_address') }}">{{ old('address') }}</textarea>
                            @error('address', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        {{ __('common.close') }}
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i>
                        {{ __('party.save_customer') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
