@extends('BackEnd.Layouts.layout')

@section('title', __('party.manage_supplier_list'))

@section('content')
    <div class="p-5">
        <div class="card mt-3">
            <div class="card-header d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3">
                <h4><i class="fa-solid fa-list-ul me-2"></i> {{ __('party.supplier_list') }}</h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <form action="{{ route('supplier.index') }}" method="GET"
                        class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                        <div style="width: 200px;">
                            <select name="company_id" class="form-select select2 w-100">
                                <option value="">{{ __('party.select_company') }}</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="{{ __('party.search_supplier') }}">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search me-1"></i>
                            {{ __('common.search') }}
                        </button>
                        @if (request('search') || request('company_id'))
                            <a href="{{ route('supplier.index') }}" class="btn btn-secondary">
                                <i class="fa-solid fa-rotate-left me-1"></i>
                                {{ __('common.reset') }}
                            </a>
                        @endif
                    </form>
                    @can('supplier-create')
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#createSupplierModal">
                            <i class="fa fa-plus me-2"></i>
                            {{ __('party.add_supplier') }}
                        </button>
                    @endcan
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('common.sn') }}</th>
                            <th>{{ __('party.supplier_id') }}</th>
                            <th>{{ __('party.company') }}</th>
                            <th>{{ __('party.supplier_company') }}</th>
                            <th>{{ __('common.name') }}</th>
                            <th>{{ __('party.designation') }}</th>
                            <th>{{ __('common.phone') }}</th>
                            <th>{{ __('common.email') }}</th>
                            <th>{{ __('common.address') }}</th>
                            <th>{{ __('party.created_by') }}</th>
                            <th>{{ __('party.create_date') }}</th>
                            <th>{{ __('common.status') }}</th>
                            <th class="text-center">{{ __('common.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $supplier)
                            <tr>
                                <td>{{ $loop->iteration ?? '-' }}</td>
                                <td>{{ $supplier->party_id ?? '-' }}</td>
                                <td>{{ $supplier->company->name ?? '-' }}</td>
                                <td>{{ $supplier->customerCompany->name ?? '-' }}</td>
                                <td>{{ $supplier->name ?? '-' }}</td>
                                <td>{{ $supplier->designation ?? '-' }}</td>
                                <td>{{ $supplier->phone ?? '-' }}</td>
                                <td>{{ $supplier->email ?? '-' }}</td>
                                <td>{{ $supplier->address ?? '-' }}</td>
                                <td>{{ $supplier->creator->name ?? '-' }}</td>
                                <td>{{ date('d-m-Y', strtotime($supplier->created_at)) ?? '-' }}</td>
                                <td>{{ $supplier->status ? __('common.' . strtolower($supplier->status)) : '-' }}</td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow">
                                            <li class="mb-2">
                                                @can('supplier-edit')
                                                    <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                        data-bs-target="#editSupplierModal{{ $supplier->id }}">
                                                        <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                    </button>
                                                @endcan
                                            </li>
                                            <li>
                                                @can('supplier-delete')
                                                    <form action="{{ route('supplier.destroy', $supplier->id) }}"
                                                        method="POST" onsubmit="return confirm(@json(__('messages.are_you_sure_delete_supplier')));">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fa fa-trash me-1"></i> {{ __('common.delete') }}
                                                        </button>
                                                    </form>
                                                @endcan
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center">{{ __('party.no_supplier_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-3">
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>

    @include('BackEnd.Supplier.create')
    @include('BackEnd.Supplier.edit')
@endsection

@push('scripts')
    @if ($errors->getBag('add')->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('createSupplierModal');

                if (modalElement) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif

    @if ($errors->getBag('edit')->any() && session('edit_supplier_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const supplierId = @json(session('edit_supplier_id'));
                const modal = document.getElementById('editSupplierModal' + supplierId);

                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
@endpush
