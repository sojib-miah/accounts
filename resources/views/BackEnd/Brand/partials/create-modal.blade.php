<div class="modal fade" id="addBrandModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('brand.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-plus-circle me-2"></i> {{ __('common.add_brand') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">{{ __('common.brand_name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                class="form-control @error('name', 'add') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="{{ __('common.enter_brand_name') }}" required>
                            @error('name', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                {{ __('product.description') }}
                            </label>
                            <textarea name="description" rows="4" class="form-control @error('description', 'add') is-invalid @enderror"
                                placeholder="{{ __('common.brand_description_placeholder') }}">{{ old('description') }}</textarea>
                            @error('description', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('common.status_label') }} <span class="text-danger">*</span></label>
                            <select name="status"
                                class="form-select select2 @error('status', 'add') is-invalid @enderror">
                                <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                                    {{ __('common.active') }}</option>
                                <option value="Inactive" {{ old('status', 'Active') == 'Inactive' ? 'selected' : '' }}>
                                    {{ __('common.inactive') }}</option>
                            </select>
                            @error('status', 'add')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times me-2"></i>
                        {{ __('common.close') }}
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save me-2"></i>
                        {{ __('common.save_brand') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
