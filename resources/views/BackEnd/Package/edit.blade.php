<div class="modal fade" id="editPackageModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl">
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-white">
                        <i class="fa fa-edit me-2"></i>
                        {{ __('common.edit_package') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>{{ __('common.package_name') }}</label>
                            <input type="text" class="form-control" name="name" id="edit_name" required
                                placeholder="{{ __('common.enter_package_name') }}">
                            @error('name', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>{{ __('common.price') }}</label>
                            <input type="number" step="any" min="0" class="form-control" name="price"
                                id="edit_price" placeholder="{{ __('common.enter_price') }}" required>
                            @error('price', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.company_limit') }}</label>
                            <input type="text" class="form-control" name="company_limit" id="edit_company_limit"
                                required placeholder="{{ __('common.enter_company_limit') }}">
                            @error('company_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.branch_limit') }}</label>
                            <input type="text" class="form-control" name="branch_limit" id="edit_branch_limit"
                                required placeholder="{{ __('common.enter_branch_limit') }}">
                            @error('branch_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.user_limit') }}</label>
                            <input type="text" class="form-control" name="user_limit" id="edit_user_limit" required
                                placeholder="{{ __('common.enter_user_limit') }}">
                            @error('user_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.supplier_limit') }}</label>
                            <input type="text" class="form-control" name="supplier_limit" id="edit_supplier_limit"
                                required placeholder="{{ __('common.enter_supplier_limit') }}">
                            @error('supplier_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.customer_limit') }}</label>
                            <input type="text" class="form-control" name="customer_limit" id="edit_customer_limit"
                                required placeholder="{{ __('common.enter_customer_limit') }}">
                            @error('customer_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.payment_type_limit') }}</label>
                            <input type="text" name="payment_type_limit" class="form-control"
                                id="edit_payment_type_limit" required placeholder="{{ __('common.enter_payment_type_limit') }}">
                            @error('payment_type_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.account_limit') }}</label>
                            <input type="text" class="form-control" name="account_limit" id="edit_account_limit"
                                required placeholder="{{ __('common.enter_account_limit') }}">
                            @error('account_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.product_limit') }}</label>
                            <input type="text" name="product_limit" class="form-control" id="edit_product_limit"
                                required placeholder="{{ __('common.enter_product_limit') }}">
                            @error('product_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.sales_order_limit') }}</label>
                            <input type="text" name="sales_order_limit" class="form-control"
                                id="edit_sales_order_limit" required placeholder="{{ __('common.enter_sales_order_limit') }}">
                            @error('sales_order_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.storage_limit_mb') }}</label>
                            <input type="number" class="form-control" name="storage_limit" id="edit_storage_limit"
                                value="0" required placeholder="{{ __('common.enter_storage_limit') }}">
                            @error('storage_limit', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>{{ __('common.status_label') }}</label>
                            <select class="form-select" name="is_active" id="edit_status">
                                <option value="1">{{ __('common.active') }}</option>
                                <option value="0">{{ __('common.inactive') }}</option>
                            </select>
                            @error('is_active', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label>{{ __('common.remarks') }}</label>
                            <textarea class="form-control" rows="4" name="remarks" id="edit_remarks" placeholder="{{ __('common.enter_remarks') }}"></textarea>
                            @error('remarks', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-warning">
                        <i class="fa fa-save me-2"></i>
                        {{ __('common.update_package') }}
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-close me-2"></i> {{ __('common.close') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
