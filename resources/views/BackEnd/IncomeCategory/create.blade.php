<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('income.category.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ __('common.add_sales_category') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Category Name -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                {{ __('common.category_name') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" placeholder="{{ __('common.enter_category_name_plain') }}"
                                required value="{{ old('name') }}">
                            @error('name', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Status -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                {{ __('common.status_label') }}
                            </label>
                            <select name="status" class="form-select select2">
                                <option value="Active" selected>
                                    {{ __('common.active') }}
                                </option>
                                <option value="Inactive">
                                    {{ __('common.inactive') }}
                                </option>
                            </select>
                            @error('status', 'add')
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
                        {{ __('common.save_category') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
