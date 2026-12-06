<!-- Edit Income Modal -->
<div class="modal fade" id="editAccountHeadModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editAccountHeadForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ __('common.edit_items') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Category -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                {{ __('common.category') }} <span class="text-danger">*</span>
                            </label>
                            <select name="category_id" id="edit_category_id" class="form-select select2" required>
                                <option value="">{{ __('common.select_category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Income Name -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                {{ __('common.item_description') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                            @error('name', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Status -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                {{ __('common.status_label') }}
                            </label>
                            <select name="status" id="edit_status" class="form-select select2">
                                <option value="Active">{{ __('common.active') }}</option>
                                <option value="Inactive">{{ __('common.inactive') }}</option>
                            </select>
                            @error('status', 'edit')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        {{ __('common.close') }}
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save me-1"></i>
                        {{ __('common.update_item') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
