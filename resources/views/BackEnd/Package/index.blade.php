@extends('BackEnd.Layouts.layout')

@section('title', __('common.package'))

@section('content')
    <div class="p-5 package-index-page">
        <div class="card mt-5">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <h4 class="mb-0">
                            <i class="fa-solid fa-list-ul me-2"></i>
                            {{ __('common.package_list') }}
                        </h4>
                    </div>
                    <div class="col-md-8">
                        <form method="GET">
                            <div class="d-flex flex-wrap justify-content-end align-items-center gap-2">
                                <div>
                                    <input type="text" name="search" class="form-control"
                                        placeholder="{{ __('common.search_package') }}" value="{{ request('search') }}">
                                </div>
                                <div>
                                    <button class="btn btn-primary w-100" type="submit">
                                        <i class="fa fa-search me-2"></i>
                                        {{ __('common.search') }}
                                    </button>
                                </div>
                                <div>
                                    @if (request('search'))
                                        <a href="{{ route('package.index') }}" class="btn btn-secondary w-100">
                                            {{ __('common.reset') }}
                                        </a>
                                    @endif
                                </div>
                                <div>
                                    <button type="button" class="btn btn-success w-100" data-bs-toggle="modal"
                                        data-bs-target="#addPackageModal">
                                        <i class="fa fa-plus me-2"></i>
                                        {{ __('common.add') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.package') }}</th>
                                <th>{{ __('common.price') }}</th>
                                <th>{{ __('common.company') }}</th>
                                <th>{{ __('common.branch') }}</th>
                                <th>{{ __('common.user') }}</th>
                                <th>{{ __('common.supplier') }}</th>
                                <th>{{ __('common.customer') }}</th>
                                <th>{{ __('common.payment_type') }}</th>
                                <th>{{ __('common.account') }}</th>
                                <th>{{ __('common.product') }}</th>
                                <th>{{ __('common.sales_order') }}</th>
                                <th>{{ __('common.storage') }}</th>
                                <th>{{ __('common.status_label') }}</th>
                                <th class="text-center">{{ __('common.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($packages as $key=>$package)
                                <tr>
                                    <td>
                                        {{ $packages->firstItem() + $key }}
                                    </td>
                                    <td>
                                        <strong>
                                            {{ $package->name }}
                                        </strong>
                                    </td>
                                    <td>
                                        {{ format_number($package->price, 2) }}
                                    </td>
                                    <td>
                                        {{ $package->company_limit }}
                                    </td>
                                    <td>
                                        {{ $package->branch_limit }}
                                    </td>
                                    <td>
                                        {{ $package->user_limit }}
                                    </td>
                                    <td>
                                        {{ $package->supplier_limit }}
                                    </td>
                                    <td>
                                        {{ $package->customer_limit }}
                                    </td>
                                    <td>{{ $package->payment_type_limit }}</td>
                                    <td>{{ $package->account_limit }}</td>
                                    <td>{{ $package->product_limit }}</td>
                                    <td>{{ $package->sales_order_limit }}</td>
                                    <td>
                                        {{ $package->storage_limit }}
                                    </td>
                                    <td>
                                        @if ($package->is_active)
                                            <span class="badge bg-success">
                                                {{ __('common.active') }}
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                {{ __('common.inactive') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                <li>
                                                    <a href="{{ route('package.show', $package->id) }}"
                                                        class="dropdown-item"
                                                        title="{{ __('common.view_package_details') }}">
                                                        <i class="fa fa-eye"></i> {{ __('common.view') }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <button class="dropdown-item editBtn" data-id="{{ $package->id }}"
                                                        data-name="{{ $package->name }}"
                                                        data-price="{{ $package->price }}"
                                                        data-company="{{ $package->company_limit }}"
                                                        data-branch="{{ $package->branch_limit }}"
                                                        data-user="{{ $package->user_limit }}"
                                                        data-supplier="{{ $package->supplier_limit }}"
                                                        data-customer="{{ $package->customer_limit }}"
                                                        data-payment="{{ $package->payment_type_limit }}"
                                                        data-account="{{ $package->account_limit }}"
                                                        data-product="{{ $package->product_limit }}"
                                                        data-sales="{{ $package->sales_order_limit }}"
                                                        data-storage="{{ $package->storage_limit }}"
                                                        data-status="{{ $package->is_active }}"
                                                        data-remarks="{{ $package->remarks }}">
                                                        <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                    </button>
                                                </li>
                                                <li>
                                                    <form action="{{ route('package.destroy', $package->id) }}"
                                                        method="POST" class="deleteForm">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="dropdown-item text-danger" type="submit"
                                                            onclick="return confirm(@json(__('messages.delete_package_confirm')))">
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

                                    <td colspan="14" class="text-center py-5">
                                        <h5 class="text-muted">
                                            {{ __('common.no_package_found') }}
                                        </h5>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-3">
                        {{ $packages->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Add Modal --}}
    @include('BackEnd.Package.create')

    {{-- Edit Modal --}}
    @include('BackEnd.Package.edit')

@endsection

@push('styles')
    <style>
        @media (max-width: 767.98px) {
            .package-index-page .card-header form>.d-flex {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr);
                gap: .75rem !important;
            }

            .package-index-page .card-header form>.d-flex>div {
                width: 100%;
                min-width: 0;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        $('.editBtn').click(function() {
            let id = $(this).data('id');
            $('#editForm').attr(
                'action',
                "{{ url('admin/package') }}/" + id
            );
            $('#edit_name').val($(this).data('name'));
            $('#edit_price').val($(this).data('price'));
            $('#edit_company_limit').val($(this).data('company'));
            $('#edit_branch_limit').val($(this).data('branch'));
            $('#edit_user_limit').val($(this).data('user'));
            $('#edit_supplier_limit').val($(this).data('supplier'));
            $('#edit_customer_limit').val($(this).data('customer'));
            $('#edit_payment_type_limit').val($(this).data('payment'));
            $('#edit_account_limit').val($(this).data('account'));
            $('#edit_product_limit').val($(this).data('product'));
            $('#edit_sales_order_limit').val($(this).data('sales'));
            $('#edit_storage_limit').val($(this).data('storage'));
            $('#edit_status').val($(this).data('status'));
            $('#edit_remarks').val($(this).data('remarks'));
            $('#editPackageModal').modal('show');
        });

        $('.deleteForm').submit(function(e) {
            e.preventDefault();
            let form = this;
            Swal.fire({
                title: @json(__('messages.delete_package')),
                text: @json(__('messages.you_wont_be_able_to_recover_it')),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: @json(__('messages.yes_delete'))
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>

    @if ($errors->add->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('addPackageModal')).show();
            });
        </script>
    @endif

    @if ($errors->edit->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('editPackageModal')).show();
            });
        </script>
    @endif
@endpush
