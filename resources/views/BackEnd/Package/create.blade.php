<div class="modal fade" id="addPackageModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl">
        <form action="{{ route('package.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-plus me-2"></i>
                        {{ __('common.add_package') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                {{ __('common.package_name') }}
                            </label>
                            <input type="text" name="name" class="form-control" required
                                value="{{ old('name') }}" placeholder="{{ __('common.enter_package_name') }}">
                            @error('name', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                {{ __('common.price') }}
                            </label>
                            <input type="number" step="any" min="0" name="price" class="form-control"
                                value="0" placeholder="{{ __('common.enter_price') }}" required>
                            @error('price', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.company_limit') }}</label>
                            <input type="text" name="company_limit" class="form-control"
                                placeholder="{{ __('common.enter_company_limit') }}" required>
                            @error('company_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.branch_limit') }}</label>
                            <input type="text" name="branch_limit" class="form-control"
                                placeholder="{{ __('common.enter_branch_limit') }}" required>
                            @error('branch_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.user_limit') }}</label>
                            <input type="text" name="user_limit" class="form-control"
                                placeholder="{{ __('common.enter_user_limit') }}" required>
                            @error('user_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.supplier_limit') }}</label>
                            <input type="text" name="supplier_limit" class="form-control"
                                placeholder="{{ __('common.enter_supplier_limit') }}" required>
                            @error('supplier_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.customer_limit') }}</label>
                            <input type="text" name="customer_limit" class="form-control"
                                placeholder="{{ __('common.enter_customer_limit') }}" required>
                            @error('customer_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.payment_type_limit') }}</label>
                            <input type="text" name="payment_type_limit" class="form-control"
                                placeholder="{{ __('common.enter_payment_type_limit') }}" required>
                            @error('payment_type_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.account_limit') }}</label>
                            <input type="text" name="account_limit" class="form-control"
                                placeholder="{{ __('common.enter_account_limit') }}" required>
                            @error('account_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.product_limit') }}</label>
                            <input type="text" name="product_limit" class="form-control"
                                placeholder="{{ __('common.enter_product_limit') }}" required>
                            @error('product_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.sales_order_limit') }}</label>
                            <input type="text" name="sales_order_limit" class="form-control"
                                placeholder="{{ __('common.enter_sales_order_limit') }}" required>
                            @error('sales_order_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.storage_limit_mb') }}</label>
                            <input type="number" name="storage_limit" class="form-control" value="0"
                                placeholder="{{ __('common.enter_storage_limit') }}" required>
                            @error('storage_limit', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.status_label') }}</label>
                            <select name="is_active" class="form-select select2">
                                <option value="1">{{ __('common.active') }}</option>
                                <option value="0">{{ __('common.inactive') }}</option>
                            </select>
                            @error('is_active', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <label>{{ __('common.remarks') }}</label>
                            <textarea name="remarks" rows="4" class="form-control" placeholder="{{ __('common.enter_remarks') }}">{{ old('remarks') }}</textarea>
                            @error('remarks', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">
                        <i class="fa fa-save me-2"></i>
                        {{ __('common.save_package') }}
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-close me-2"></i> {{ __('common.close') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
