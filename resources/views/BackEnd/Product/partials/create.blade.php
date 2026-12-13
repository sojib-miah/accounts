<div class="modal fade" id="createProductModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form action="{{ route('product.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-plus me-2"></i> {{ __('product.add_product') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        {{-- Product Code --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('product.product_code') }} <span
                                    class="text-danger">*</span></label>
                            <input type="text"
                                class="form-control @error('product_code', 'add') is-invalid @enderror"
                                name="product_code" required value="{{ old('product_code') }}"
                                placeholder="{{ __('common.product_code_placeholder') }}">
                            @error('product_code', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Category --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('product.product_category') }} <span
                                    class="text-danger">*</span></label>
                            <select name="category_id"
                                class="form-select select2 @error('category_id', 'add') is-invalid @enderror" required>
                                <option value="">{{ __('product.select_category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id', 'add')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Brand --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('common.product_brand') }} <span
                                    class="text-danger">*</span></label>
                            <select name="brand_id"
                                class="form-select select2 @error('brand_id', 'add') is-invalid @enderror" required>
                                <option value="">{{ __('product.select_brand') }}</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id', 'add')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Product Name --}}
                        <div class="col-md-6 mb-3">
                            <label>{{ __('product.product_name') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name', 'add') is-invalid @enderror"
                                name="name" required value="{{ old('name') }}"
                                placeholder="{{ __('common.product_name_placeholder') }}">
                            @error('name', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Model --}}
                        <div class="col-md-6 mb-3">
                            <label>{{ __('common.model_number') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('model_no', 'add') is-invalid @enderror"
                                name="model_no" value="{{ old('model_no') }}" required
                                placeholder="{{ __('common.model_no') }}">
                            @error('model_no', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Barcode --}}
                        <div class="col-md-6 mb-3">
                            <label>{{ __('common.barcode') }}</label>
                            <input type="text" class="form-control @error('barcode', 'add') is-invalid @enderror"
                                name="barcode" value="{{ old('barcode') }}"
                                placeholder="{{ __('common.barcode_placeholder') }}">
                            @error('barcode', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- SKU --}}
                        <div class="col-md-6 mb-3">
                            <label>{{ __('common.sku') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('sku', 'add') is-invalid @enderror"
                                name="sku" value="{{ old('sku') }}"
                                placeholder="{{ __('common.sku_placeholder') }}" required>
                            @error('sku', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Unit --}}
                        <div class="col-md-6 mb-3">
                            <label>{{ __('common.unit') }} <span class="text-danger">*</span></label>
                            <select name="unit"
                                class="form-select select2 @error('unit', 'add') is-invalid @enderror" required>
                                <option value="PCS" {{ old('unit', 'PCS') == 'PCS' ? 'selected' : '' }}>
                                    {{ __('common.pcs') }}</option>
                                <option value="KG" {{ old('unit', 'PCS') == 'KG' ? 'selected' : '' }}>
                                    {{ __('common.kg') }}</option>
                                <option value="LTR" {{ old('unit', 'PCS') == 'LTR' ? 'selected' : '' }}>
                                    {{ __('common.ltr') }}</option>
                                <option value="BOX" {{ old('unit', 'PCS') == 'BOX' ? 'selected' : '' }}>
                                    {{ __('common.box') }}</option>
                                <option value="PACK" {{ old('unit', 'PCS') == 'PACK' ? 'selected' : '' }}>
                                    {{ __('common.pack') }}
                                </option>
                            </select>
                            @error('unit', 'add')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Minimum Stock --}}
                        <div class="col-md-6 mb-3">
                            <label>{{ __('product.minimum_stock') }} <span class="text-danger">*</span></label>
                            <input type="number" step="1"
                                class="form-control @error('minimum_stock', 'add') is-invalid @enderror"
                                name="minimum_stock" value="0" required>
                            @error('minimum_stock', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Start Warranty --}}
                        <div class="col-md-6 mb-3">
                            <label>{{ __('product.start_warranty') }}</label>
                            <input type="date"
                                class="form-control @error('start_warranty', 'add') is-invalid @enderror"
                                name="start_warranty" value="{{ old('start_warranty') }}">
                            @error('start_warranty', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- End Warranty --}}
                        <div class="col-md-6 mb-3">
                            <label>{{ __('product.end_warranty') }}</label>
                            <input type="date"
                                class="form-control @error('end_warranty', 'add') is-invalid @enderror"
                                name="end_warranty" value="{{ old('end_warranty') }}">
                            @error('end_warranty', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Status --}}
                        <div class="col-md-6 mb-3">
                            <label>{{ __('common.status_label') }} <span class="text-danger">*</span></label>
                            <select name="status"
                                class="form-select select2 @error('status', 'add') is-invalid @enderror">
                                <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                                    {{ __('common.active') }}</option>
                                <option value="Inactive"
                                    {{ old('status', 'Active') == 'Inactive' ? 'selected' : '' }}>
                                    {{ __('common.inactive') }}</option>
                            </select>
                            @error('status', 'add')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Description --}}
                        <div class="col-md-12 mb-3">
                            <label>{{ __('product.description') }}</label>
                            <textarea rows="4" class="form-control @error('description', 'add') is-invalid @enderror" name="description"
                                placeholder="{{ __('common.enter_product_descriptions') }}">{{ old('description') }}</textarea>
                            @error('description', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> {{ __('common.close') }}
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i>
                        {{ __('common.save_product') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
