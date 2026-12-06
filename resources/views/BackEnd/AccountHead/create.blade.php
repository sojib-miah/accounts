<!-- Add Expense Modal -->
<div class="modal fade" id="addAccountHeadModal" tabindex="-1" aria-labelledby="addAccountHeadModalLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('account-head.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addAccountHeadModalLabel"><i class="fa fa-plus me-2"></i> {{ __('common.add_expense') }}
                        {{ __('common.description') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Category -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">{{ __('common.category') }} <span class="text-danger">*</span></label>
                            <select name="category_id"
                                class="form-select select2 @error('category_id', 'add') is-invalid @enderror" required>
                                <option value="">{{ __('common.select_category') }}</option>
                                @foreach ($categories as $category)
                                    <option {{ old('category_id') == $category->id ? 'selected' : '' }}
                                        value="{{ $category->id }}">
                                        {{ $category->name }}
                                        ({{ __('common.' . strtolower($category->type)) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id', 'add')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Expense Name -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">{{ __('common.expense_name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                class="form-control @error('name', 'add') is-invalid @enderror"
                                placeholder="{{ __('common.enter_expense_name') }}" required value="{{ old('name') }}">
                            @error('name', 'add')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- Status -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">{{ __('common.status_label') }} <span class="text-danger">*</span></label>
                            <select name="status"
                                class="form-select select2 @error('status', 'add') is-invalid @enderror" required>
                                <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                                    {{ __('common.active') }}</option>
                                <option value="Inactive" {{ old('status', 'Active') == 'Inactive' ? 'selected' : '' }}>
                                    {{ __('common.inactive') }}</option>
                            </select>
                            @error('status', 'add')
                                <small class="text-danger">{{ $message }}</small>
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
                        {{ __('common.save_expense') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
