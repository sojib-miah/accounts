@foreach ($products as $product)
    <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form action="{{ route('product.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_product_id">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-edit me-2"></i> {{ __('product.edit_product') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            {{-- Product Code --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('product.product_code') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control @error('product_code', 'edit') is-invalid @enderror"
                                    name="product_code"
                                    value="{{ session('edit_product_id') == $product->id && $errors->getBag('edit')->any() ? old('product_code', $product->product_code) : $product->product_code }}"
                                    placeholder="{{ __('common.product_code_placeholder') }}" required>
                                @error('product_code', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Category --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('product.product_category') }} <span
                                        class="text-danger">*</span></label>
                                <select name="category_id"
                                    class="form-select select2 @error('category_id', 'edit') is-invalid @enderror"
                                    required>
                                    <option value="">{{ __('product.select_category') }}</option>
                                    @foreach ($categories as $category)
                                        <option
                                            {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}
                                            value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id', 'edit')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Brand --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.product_brand') }} <span
                                        class="text-danger">*</span></label>
                                <select name="brand_id"
                                    class="form-select select2 @error('brand_id', 'edit') is-invalid @enderror"
                                    required>
                                    <option value="">{{ __('product.select_brand') }}</option>
                                    @foreach ($brands as $brand)
                                        <option
                                            {{ (string) old('brand_id', $product->brand_id) === (string) $brand->id ? 'selected' : '' }}
                                            value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                                @error('brand_id', 'edit')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Product Name --}}
                            <div class="col-md-6 mb-3">
                                <label>{{ __('product.product_name') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name', 'edit') is-invalid @enderror"
                                    name="name"
                                    value="{{ session('edit_product_id') == $product->id && $errors->getBag('edit')->any() ? old('name', $product->name) : $product->name }}"
                                    placeholder="{{ __('common.product_name_placeholder') }}" required>
                                @error('name', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Model No --}}
                            <div class="col-md-6 mb-3">
                                <label>{{ __('common.model_number') }} <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control @error('model_no', 'edit') is-invalid @enderror" name="model_no"
                                    value="{{ session('edit_product_id') == $product->id && $errors->getBag('edit')->any() ? old('model_no', $product->model_no) : $product->model_no }}"
                                    placeholder="{{ __('common.model_no') }}" required>
                                @error('model_no', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Barcode --}}
                            <div class="col-md-6 mb-3">
                                <label>{{ __('common.barcode') }}</label>
                                <input type="text"
                                    class="form-control @error('barcode', 'edit') is-invalid @enderror" name="barcode"
                                    value="{{ session('edit_product_id') == $product->id && $errors->getBag('edit')->any() ? old('barcode', $product->barcode) : $product->barcode }}"
                                    placeholder="{{ __('common.enter_barcode') }}">
                                @error('barcode', 'edit')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            {{-- SKU --}}
                            <div class="col-md-6 mb-3">
                                <label>{{ __('common.sku') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('sku', 'edit') is-invalid @enderror"
                                    name="sku"
                                    value="{{ session('edit_product_id') == $product->id && $errors->getBag('edit')->any() ? old('sku', $product->sku) : $product->sku }}"
                                    placeholder="{{ __('common.enter_sku') }}" required>
                                @error('sku', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Unit --}}
                            <div class="col-md-6 mb-3">
                                <label>{{ __('common.unit') }} <span class="text-danger">*</span></label>
                                <select name="unit"
                                    class="form-select select2 @error('unit', 'edit') is-invalid @enderror" required>
                                    <option value="PCS"
                                        {{ old('unit', $product->unit) == 'PCS' ? 'selected' : '' }}>
                                        {{ __('common.pcs') }}</option>
                                    <option value="KG" {{ old('unit', $product->unit) == 'KG' ? 'selected' : '' }}>
                                        {{ __('common.kg') }}</option>
                                    <option value="LTR"
                                        {{ old('unit', $product->unit) == 'LTR' ? 'selected' : '' }}>
                                        {{ __('common.ltr') }}</option>
                                    <option value="BOX"
                                        {{ old('unit', $product->unit) == 'BOX' ? 'selected' : '' }}>
                                        {{ __('common.box') }}</option>
                                    <option value="PACK"
                                        {{ old('unit', $product->unit) == 'PACK' ? 'selected' : '' }}>
                                        {{ __('common.pack') }}</option>
                                </select>
                                @error('unit', 'edit')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Minimum Stock --}}
                            <div class="col-md-6 mb-3">
                                <label>{{ __('product.minimum_stock') }} <span class="text-danger">*</span></label>
                                <input type="number" step="1"
                                    class="form-control @error('minimum_stock', 'edit') is-invalid @enderror"
                                    name="minimum_stock"
                                    value="{{ session('edit_product_id') == $product->id && $errors->getBag('edit')->any() ? old('minimum_stock', $product->minimum_stock) : $product->minimum_stock }}">
                                @error('minimum_stock', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- start_warranty --}}
                            <div class="col-md-6 mb-3">
                                <label>{{ __('product.start_warranty') }}</label>
                                <input type="date"
                                    class="form-control @error('start_warranty', 'edit') is-invalid @enderror"
                                    name="start_warranty"
                                    value="{{ session('edit_product_id') == $product->id && $errors->getBag('edit')->any()
                                        ? old('start_warranty')
                                        : ($product->start_warranty
                                            ? \Carbon\Carbon::parse($product->start_warranty)->format('Y-m-d')
                                            : '') }}">
                                @error('start_warranty', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- end_warranty --}}
                            <div class="col-md-6 mb-3">
                                <label>{{ __('product.end_warranty') }}</label>
                                <input type="date"
                                    class="form-control @error('end_warranty', 'edit') is-invalid @enderror"
                                    name="end_warranty"
                                    value="{{ session('edit_product_id') == $product->id && $errors->getBag('edit')->any()
                                        ? old('end_warranty')
                                        : ($product->end_warranty
                                            ? \Carbon\Carbon::parse($product->end_warranty)->format('Y-m-d')
                                            : '') }}">
                                @error('end_warranty', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Status --}}
                            <div class="col-md-6 mb-3">
                                <label>{{ __('common.status_label') }} <span class="text-danger">*</span></label>
                                <select name="status"
                                    class="form-select select2 @error('status', 'edit') is-invalid @enderror"
                                    required>
                                    <option value="Active"
                                        {{ old('status', $product->status) == 'Active' ? 'selected' : '' }}>
                                        {{ __('common.active') }}
                                    </option>
                                    <option value="Inactive"
                                        {{ old('status', $product->status) == 'Inactive' ? 'selected' : '' }}>
                                        {{ __('common.inactive') }}
                                    </option>
                                </select>
                                @error('status', 'edit')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Description --}}
                            <div class="col-md-12 mb-3">
                                <label>{{ __('product.description') }}</label>
                                <textarea rows="4" class="form-control @error('description', 'edit') is-invalid @enderror" name="description"
                                    placeholder="{{ __('common.enter_product_descriptions') }}">{{ session('edit_product_id') == $product->id && $errors->getBag('edit')->any() ? old('description', $product->description) : $product->description }}</textarea>
                                @error('description', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fa-solid fa-xmark me-1"></i> {{ __('common.close') }}
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save me-1"></i>
                            {{ __('common.update_product') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
