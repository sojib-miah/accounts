@extends('BackEnd.Layouts.layout')

@section('title', __('common.brand_list'))

@section('content')
    <div class="p-5">
        <div class="card shadow-sm mt-3">
            <div class="card-header d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="fa fa-tags me-2"></i>{{ __('common.brand_list') }}</h4>
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                    <form action="{{ route('brand.index') }}" method="GET"
                        class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                        <div style="width: 200px;">
                            <select name="company_id" class="form-select select2 w-100">
                                <option value="">{{ __('common.select_company') }}</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <input type="text" name="search" class="form-control"
                                placeholder="{{ __('common.search_brand') }}" value="{{ request('search') }}">
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-search me-2"></i>
                            {{ __('common.search') }}
                        </button>
                        @if (request('search') || request('company_id'))
                            <a href="{{ route('brand.index') }}" class="btn btn-secondary">
                                <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                            </a>
                        @endif
                    </form>

                    <button type="button" class="btn ms-3 btn-primary" data-bs-toggle="modal"
                        data-bs-target="#addBrandModal">
                        <i class="fa fa-plus me-2"></i>
                        {{ __('common.add_brand') }}
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.company_name') }}</th>
                                <th>{{ __('common.brand_name') }}</th>
                                <th>{{ __('product.description') }}</th>
                                <th>{{ __('common.status_label') }}</th>
                                <th class="text-center">{{ __('common.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($brands as $brand)
                                <tr>
                                    <td>{{ $brands->firstItem() + $loop->index }}</td>
                                    <td>{{ $brand->company->name ?? '-' }}</td>
                                    <td>{{ $brand->name ?? '-' }}</td>
                                    <td>{{ $brand->description ?? '-' }}</td>
                                    <td>
                                        @if ($brand->status == 'Active')
                                            <span class="badge bg-success">{{ __('common.active') }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ __('common.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                <li class="mb-2">
                                                    <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                        data-bs-target="#editBrandModal{{ $brand->id }}">
                                                        <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                    </button>
                                                </li>
                                                <li>
                                                    <form action="{{ route('brand.destroy', $brand->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm(@json(__('messages.delete_brand_confirm')))">
                                                            <i class="fa fa-trash"></i> {{ __('common.delete') }}
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-danger">{{ __('common.no_brand_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $brands->links() }}
                </div>
            </div>
        </div>
    </div>

    @include('BackEnd.Brand.partials.create-modal')
    @include('BackEnd.Brand.partials.edit-modal')
@endsection

@push('scripts')
    @if ($errors->getBag('add')->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('addBrandModal');

                if (modalElement) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif

    @if ($errors->getBag('edit')->any() && session('edit_brand_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const brandId = @json(session('edit_brand_id'));
                const modal = document.getElementById('editBrandModal' + brandId);

                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
@endpush
