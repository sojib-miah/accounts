@extends('BackEnd.Layouts.layout')

@section('title', __('party.customer_company_list'))

@section('content')
    <div class="p-5 expense-customer-index-page">
        <div class="mt-3">
            {{-- HEADER --}}
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0">
                        {{ __('party.customer_company') }}
                    </h4>
                    <small class="text-muted">
                        {{ __('party.manage_customer_companies') }}
                    </small>
                </div>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <form action="{{ route('customer-expense.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                        <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="{{ __('common.search_customer_company') }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search me-1"></i>
                            {{ __('common.search') }}
                        </button>
                        <a href="{{ route('customer-expense.index') }}" class="btn btn-secondary">
                            <i class="fa fa-refresh me-1"></i>
                            {{ __('common.reset') }}
                        </a>
                    </form>
                    <button type="button" class="btn btn-primary" id="addCustomerCompany">
                        <i class="fa fa-plus me-1"></i>
                        {{ __('party.add_customer_company') }}
                    </button>
                </div>
            </div>
            {{-- TABLE --}}
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle" id="customerCompanyTable">
                            <thead>
                                <tr>
                                    <th width="60">SL</th>
                                    <th>
                                        {{ __('party.company_name') }}
                                    </th>

                                    <th>
                                        {{ __('party.email') }}
                                    </th>

                                    <th>
                                        {{ __('party.phone') }}
                                    </th>

                                    <th>
                                        {{ __('party.address') }}
                                    </th>

                                    <th width="100">
                                        {{ __('party.status') }}
                                    </th>

                                    <th width="130">
                                        {{ __('party.action') }}
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($customerCompanies as $key => $company)
                                    <tr id="row-{{ $company->id }}">

                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $company->name }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $company->email ?: '-' }}
                                        </td>

                                        <td>
                                            {{ $company->phone ?: '-' }}
                                        </td>

                                        <td>
                                            {{ $company->address ?: '-' }}
                                        </td>

                                        <td>

                                            @if ($company->status === 'Sales')
                                                <span class="badge bg-success">
                                                    {{ __('common.sales') }}
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark">
                                                    {{ __('common.expense') }}
                                                </span>
                                            @endif

                                        </td>

                                        <td class="text-center">

                                            <button type="button" class="btn btn-sm btn-info editCompany"
                                                data-id="{{ $company->id }}">

                                                <i class="fa fa-edit"></i>

                                            </button>


                                            <button type="button" class="btn btn-sm btn-danger deleteCompany"
                                                data-id="{{ $company->id }}" data-name="{{ $company->name }}">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7" class="text-center text-muted py-4">
                                            {{ __('party.no_customer_company_found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- ADD / EDIT MODAL --}}
    <div class="modal fade" id="customerCompanyModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="customerCompanyModalTitle">
                        <i class="fa fa-building me-2"></i>
                        {{ __('party.add_customer_company') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="customerCompanyForm">
                    @csrf
                    <input type="hidden" id="company_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    {{ __('party.company_name') }}
                                    <span class="text-danger">
                                        *
                                    </span>
                                </label>
                                <input type="text" name="name" id="company_name" class="form-control"
                                    placeholder="{{ __('common.enter_company_name_plain') }}" required>
                                <div class="invalid-feedback" id="error-name"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    {{ __('party.email') }}
                                </label>
                                <input type="email" name="email" id="company_email" class="form-control"
                                    placeholder="{{ __('party.company_email') }}">
                                <div class="invalid-feedback" id="error-email"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    {{ __('party.phone') }}
                                </label>
                                <input type="text" name="phone" id="company_phone" class="form-control"
                                    placeholder="{{ __('common.enter_phone_number') }}">
                                <div class="invalid-feedback" id="error-phone"></div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    {{ __('party.address') }}
                                </label>
                                <textarea name="address" id="company_address" class="form-control" rows="3"
                                    placeholder="{{ __('common.enter_company_address') }}"></textarea>
                                <div class="invalid-feedback" id="error-address"></div>
                            </div>
                        </div>
                    </div>
                    {{-- FOOTER --}}
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ __('common.close') }}
                        </button>
                        <button type="submit" class="btn btn-primary" id="saveCompanyBtn">
                            <i class="fa fa-save me-1"></i>
                            <span id="saveCompanyText">
                                {{ __('common.save') }}
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        $(document).ready(function() {
            let editMode = false;
            $('#addCustomerCompany').on('click', function() {
                editMode = false;
                $('#customerCompanyForm')[0].reset();
                $('#company_id').val('');
                clearErrors();
                $('#customerCompanyModalTitle').html(
                    '<i class="fa fa-building me-2"></i> ' + @json(__('common.add_customer_company'))
                );
                $('#saveCompanyText').text(@json(__('common.save')));
                $('#customerCompanyModal')
                    .modal('show');
            });

            $(document).on('click', '.editCompany', function() {
                let id = $(this).data('id');
                editMode = true;
                clearErrors();
                $('#customerCompanyForm')[0].reset();
                $('#customerCompanyModalTitle').html(
                    '<i class="fa fa-edit me-2"></i> ' + @json(__('common.edit_customer_company'))
                );
                $('#saveCompanyText').text(@json(__('common.update')));
                $('#customerCompanyModal')
                    .modal('show');
                $.ajax({
                    url: "{{ url('admin/customer-expense') }}/" +
                        id,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            let data = response.data;
                            $('#company_id')
                                .val(data.id);

                            $('#company_name')
                                .val(data.name);

                            $('#company_email')
                                .val(data.email);

                            $('#company_phone')
                                .val(data.phone);

                            $('#company_address')
                                .val(data.address);

                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: @json(__('messages.error')),
                                text: response.message
                            });

                        }

                    },

                    error: function() {

                        Swal.fire({
                            icon: 'error',
                            title: @json(__('messages.error')),
                            text: @json(__('messages.unable_to_load_customer_company'))
                        });

                    }

                });

            });

            $('#customerCompanyForm').on(
                'submit',
                function(e) {

                    e.preventDefault();

                    clearErrors();

                    let id = $('#company_id').val();

                    let url = editMode ?
                        "{{ url('admin/customer-expense') }}/" + id :
                        "{{ route('customer-expense.store') }}";

                    let method = editMode ?
                        'PUT' :
                        'POST';


                    let formData = {
                        _token: "{{ csrf_token() }}",
                        name: $('#company_name').val(),
                        email: $('#company_email').val(),
                        phone: $('#company_phone').val(),
                        address: $('#company_address').val(),
                    };
                    if (editMode) {
                        formData._method = 'PUT';
                    }
                    $('#saveCompanyBtn')
                        .prop('disabled', true);
                    $('#saveCompanyText')
                        .text(
                            editMode ?
                            @json(__('messages.updating')) :
                            @json(__('messages.saving'))
                        );
                    $.ajax({

                        url: url,

                        type: 'POST',

                        data: formData,

                        success: function(response) {

                            if (response.success) {

                                $('#customerCompanyModal')
                                    .modal('hide');
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    text: response.message,
                                    timer: 3000,
                                    showConfirmButton: false,
                                    timerProgressBar: true
                                }).then(function() {

                                    location.reload();

                                });

                            }

                        },

                        error: function(xhr) {

                            if (xhr.status === 422) {

                                let errors =
                                    xhr.responseJSON.errors;

                                $.each(
                                    errors,
                                    function(field, messages) {

                                        let input =
                                            $('[name="' + field + '"]');

                                        input.addClass(
                                            'is-invalid'
                                        );

                                        $('#error-' + field)
                                            .text(messages[0]);

                                    }
                                );

                            } else {

                                Swal.fire({
                                    icon: 'error',
                                    title: @json(__('messages.error')),
                                    text: xhr.responseJSON?.message ||
                                        @json(__('common.something_went_wrong'))
                                });

                            }

                        },

                        complete: function() {

                            $('#saveCompanyBtn')
                                .prop('disabled', false);

                            $('#saveCompanyText')
                                .text(
                                    editMode ?
                                    @json(__('common.update')) :
                                    @json(__('common.save'))
                                );

                        }

                    });

                }
            );

            $(document).on(
                'click',
                '.deleteCompany',
                function() {

                    let id = $(this).data('id');

                    let name = $(this).data('name');


                    Swal.fire({
                        icon: 'warning',
                        title: @json(__('messages.delete_company')),
                        text: @json(__('messages.are_you_sure_delete_company_prefix')) +
                            name +
                            '"?',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',

                        confirmButtonText: @json(__('messages.yes_delete')),

                        cancelButtonText: @json(__('messages.cancel_button'))

                    }).then(function(result) {

                        if (!result.isConfirmed) {
                            return;
                        }


                        $.ajax({

                            url: "{{ url('admin/customer-expense') }}/" +
                                id,

                            type: 'POST',

                            data: {

                                _token: "{{ csrf_token() }}",

                                _method: 'DELETE'

                            },

                            success: function(response) {

                                if (response.success) {

                                    $('#row-' + id)
                                        .fadeOut(
                                            300,
                                            function() {

                                                $(this).remove();

                                            }
                                        );


                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        icon: 'success',
                                        text: response.message,
                                        timer: 3000,
                                        showConfirmButton: false,
                                        timerProgressBar: true
                                    });

                                }

                            },

                            error: function(xhr) {

                                Swal.fire({
                                    icon: 'error',
                                    title: @json(__('messages.error')),
                                    text: xhr.responseJSON?.message ||
                                        @json(__('common.unable_to_delete_company'))
                                });
                            }
                        });

                    });

                }
            );

            function clearErrors() {
                $('.is-invalid')
                    .removeClass('is-invalid');
                $('.invalid-feedback')
                    .text('');
            }

            $(document).on(
                'input change',
                '#customerCompanyForm input, #customerCompanyForm textarea, #customerCompanyForm select',
                function() {
                    $(this)
                        .removeClass('is-invalid');

                }
            );

        });
    </script>
@endpush

@push('styles')
    <style>
        @media (max-width: 767.98px) {
            .expense-customer-index-page {
                padding: 1rem !important;
            }

            .expense-customer-index-page .mt-3>.d-flex {
                align-items: stretch !important;
                flex-direction: column;
                gap: 1rem;
            }

            .expense-customer-index-page .mt-3>.d-flex>div:last-child,
            .expense-customer-index-page .mt-3>.d-flex>div:last-child>form,
            .expense-customer-index-page .mt-3>.d-flex>div:last-child>button {
                width: 100%;
            }

            .expense-customer-index-page .mt-3>.d-flex>div:last-child {
                align-items: stretch !important;
                flex-direction: column;
            }

            .expense-customer-index-page .mt-3>.d-flex form {
                flex-wrap: wrap;
            }

            .expense-customer-index-page .mt-3>.d-flex form>button,
            .expense-customer-index-page .mt-3>.d-flex form>a {
                flex: 1 1 100%;
                width: 100%;
            }
        }
    </style>
@endpush
