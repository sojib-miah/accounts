@extends('BackEnd.Layouts.layout')

@section('title', __('common.warehouse_receive'))

@section('content')
    <div class="p-5">
        <div class="card shadow-sm mb-4 mt-3">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fa fa-warehouse me-2"></i>
                    {{ __('common.warehouse_receive') }}
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- {{ __('common.po_no') }} --}}
                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">
                            {{ __('common.po_no') }}
                        </label>
                        <input class="form-control" readonly value="{{ document_number($receipt->po_no, 'PO-') }}">
                    </div>
                    {{-- Purchase Date --}}
                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">
                            {{ __('common.purchase_date') }}
                        </label>
                        <input class="form-control" readonly value="{{ date('d-M-Y', strtotime($receipt->receipt_date)) }}">
                    </div>
                    {{-- Supplier --}}
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">
                            {{ __('common.supplier') }}
                        </label>
                        <input class="form-control" readonly value="{{ $receipt->supplier->customerCompany->name ?? '' }}">
                    </div>
                    {{-- Remarks --}}
                    <div class="col-md-12">
                        <label class="fw-bold">
                            {{ __('common.remarks') }}
                        </label>
                        <textarea class="form-control" rows="2" readonly>{{ $receipt->remarks }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header">
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fa fa-boxes me-2"></i>
                        {{ __('common.product_details') }}
                    </h5>
                    @if (!$receipt->is_receive)
                        <span class="badge bg-warning text-dark">
                            {{ __('common.waiting_receive') }}
                        </span>
                    @else
                        <span class="badge bg-success">
                            {{ __('common.received') }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="50">{{ __('common.sn') }}</th>
                                <th>{{ __('common.product_code') }}</th>
                                <th>{{ __('common.product') }}</th>
                                <th>{{ __('common.description') }}</th>
                                <th>{{ __('common.part_no') }}</th>
                                <th>{{ __('common.serial_number') }}</th>
                                <th width="100">{{ __('common.unit') }}</th>
                                <th width="100" class="text-end">{{ __('common.qty') }}</th>
                                <th width="120" class="text-end">{{ __('common.rate') }}</th>
                                <th width="140" class="text-end">{{ __('common.amount') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalQty = 0;
                                $totalAmount = 0;
                            @endphp
                            @forelse($receipt->items as $item)
                                @php
                                    $totalQty += $item->qty;
                                    $totalAmount += $item->amount;
                                    $serials = $item->serialNumbers->pluck('serial_no')->values();
                                @endphp
                                <tr>
                                    {{-- SL --}}
                                    <td>{{ $loop->iteration }}</td>
                                    {{-- Product Code --}}
                                    <td>{{ $item->product->product_code ?? ($item->product->sku ?? '-') }}</td>
                                    {{-- Product --}}
                                    <td><strong>{{ $item->product->name }}</strong></td>
                                    <td><strong>{{ $item->product->description }}</strong></td>
                                    {{-- part no --}}
                                    <td>
                                        <div>
                                            {{ $item->product->sku }}@if (!$loop->last)
                                                ,
                                            @endif
                                        </div>
                                    </td>
                                    {{-- Serial --}}
                                    <td>
                                        @if ($serials->count() > 0)
                                            <div style="max-width: 350px; white-space: normal; word-break: break-word;">
                                                @foreach ($serials as $serial)
                                                    <span class="badge bg-light text-dark border me-1 mb-1">
                                                        {{ $serial }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted">{{ __('common.no_serial') }}</span>
                                        @endif
                                        <button type="button" class="btn btn-info btn-sm serialBtn" data-bs-toggle="modal"
                                            data-bs-target="#serialModal" data-item-id="{{ $item->id }}"
                                            data-product-name="{{ $item->product->name }}"
                                            data-qty="{{ (int) $item->qty }}" data-serials='@json($serials->values()->toArray())'>
                                            <i class="fa fa-barcode me-1">
                                            </i>
                                            @if ($serials->count())
                                                {{ __('common.update_serial') }}
                                            @else
                                                {{ __('common.add_serial') }}
                                            @endif
                                        </button>
                                    </td>
                                    <td>{{ $item->product->unit }}</td>
                                    <td class="text-end">{{ format_number($item->qty) }}</td>
                                    <td class="text-end">{{ format_number($item->rate, 2) }}</td>
                                    <td class="text-end">{{ format_number($item->amount, 2) }}</td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-danger">{{ __('common.no_product_found') }}.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="7" class="text-end">{{ __('common.total') }}</th>
                                    <th class="text-end">{{ format_number($totalQty) }}</th>
                                    <th></th>
                                    <th class="text-end">{{ format_number($totalAmount, 2) }}</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th colspan="9" class="text-end">{{ __('common.discount') }}</th>
                                    <th class="text-end">{{ format_number($receipt->discount ?? 0, 2) }}</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th colspan="9" class="text-end">
                                        VAT
                                        ({{ $receipt->vat ?? 0 }}%)
                                    </th>
                                    <th class="text-end">
                                        {{ format_number(((($receipt->sub_total ?? 0) - ($receipt->discount ?? 0)) * ($receipt->vat ?? 0)) / 100, 2) }}
                                    </th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <th colspan="9" class="text-end">{{ __('common.grand_total') }}</th>
                                    <th class="text-end">
                                        {{ format_number($receipt->total_amount ?? 0, 2) }}
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="text-end mt-4">
                        <a href="{{ route('warehouse.index') }}" class="btn btn-secondary">
                            <i class="fa fa-arrow-left me-2"></i>
                            {{ __('common.back') }}
                        </a>
                        @if (!$receipt->is_receive)
                            <form action="{{ route('warehouse.receive', $receipt) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success"
                                    onclick="return confirm(@json(__('messages.receive_this_purchase'))
                            )">
                                    <i class="fa fa-check me-2"></i>
                                    {{ __('common.receive_goods') }}
                                </button>
                            </form>
                        @else
                            <button class="btn btn-success" disabled>
                                <i class="fa fa-check me-2"></i>
                                {{ __('common.received') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- SERIAL MODAL --}}
        <div class="modal fade" id="serialModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
            data-bs-keyboard="false">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    {{-- HEADER --}}
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title mb-1">
                                <i class="fa fa-barcode me-2"></i>
                                {{ __('common.serial_number') }}
                            </h5>
                            <small class="text-muted" id="modalProductName"></small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    {{-- BODY --}}
                    <div class="modal-body">
                        {{-- Quantity Information --}}
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <small class="text-muted">{{ __('common.product_qty') }}</small>
                                    <h5 class="mb-0" id="modalQty">0</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <small class="text-muted">{{ __('common.serial_added_label') }}</small>
                                    <h5 class="mb-0" id="serialCount">0</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <small class="text-muted">{{ __('common.status_label') }}</small>
                                    <h5 class="mb-0" id="serialStatus">{{ __('common.no_serial') }}</h5>
                                </div>
                            </div>
                        </div>
                        {{-- Add / {{ __('common.edit_serial') }} --}}
                        <div class="input-group mb-3">
                            <input type="text" id="serialInput" class="form-control"
                                placeholder="{{ __('common.enter_serial_number') }}">
                            <button type="button" class="btn btn-primary" id="addSerial">
                                <i class="fa fa-plus me-1"></i>
                                <span id="serialActionText">{{ __('common.add') }}</span>
                            </button>
                            {{-- Cancel Edit --}}
                            <button type="button" class="btn btn-secondary d-none" id="cancelEditSerial">
                                <i class="fa fa-times me-1"></i>
                                {{ __('common.cancel') }}
                            </button>
                        </div>
                        {{-- Serial Table --}}
                        <div class="table-responsive" style="height: 300px;">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th width="70">{{ __('common.sn') }}</th>
                                        <th>{{ __('common.serial_number') }}</th>
                                        <th width="150" class="text-center">{{ __('common.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="serialList"></tbody>
                            </table>
                        </div>
                        <div class="alert alert-warning mb-0">
                            <i class="fa fa-info-circle me-1"></i>
                            {{ __('common.serial_number_required') }}
                            {{ __('messages.serial_count_must_match_product_qty') }}
                        </div>
                    </div>
                    {{-- FOOTER --}}
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ __('common.close') }}
                        </button>
                        <button type="button" class="btn btn-success" id="saveSerial">
                            <i class="fa fa-save me-1"></i>
                            {{ __('common.save_serial') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('scripts')
        <script>
            $(function() {
                let currentItemId = null;
                let currentQty = 0;
                let serialArray = [];
                let originalSerialArray = [];
                let serialSaved = false;
                let editingIndex = null;
                $(document).on('click', '.serialBtn', function() {
                    let button = $(this);
                    currentItemId = button.data('item-id');
                    currentQty = parseInt(button.data('qty')) || 0;
                    let productName = button.data('product-name');
                    let serialData = button.attr('data-serials');
                    try {
                        serialArray = JSON.parse(serialData || '[]');
                    } catch (e) {
                        serialArray = [];
                    }
                    serialArray = serialArray
                        .map(function(serial) {
                            return String(serial).trim().toUpperCase();
                        })
                        .filter(function(serial) {
                            return serial !== '';
                        });
                    originalSerialArray = [...serialArray];
                    serialSaved = false;
                    editingIndex = null;
                    $('#modalProductName').text(productName);
                    $('#modalQty').text(currentQty);
                    resetSerialInput();
                    renderSerialList();
                    setTimeout(function() {
                        $('#serialInput').focus();
                    }, 300);
                });

                function renderSerialList() {
                    let html = '';
                    if (serialArray.length === 0) {
                        html = `
                                <tr>

                                    <td colspan="3" class="text-center text-muted">
                                        <i class="fa fa-barcode me-1"></i>{{ __('common.no_serial_added') }}</td>
                                </tr>
                            `;

                    } else {
                        serialArray.forEach(
                            function(serial, index) {
                                html += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>
                                        <strong>${escapeHtml(serial)}</strong>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group"
                                            role="group">
                                            {{-- EDIT --}}
                                            <button
                                                type="button"
                                                class="btn btn-warning btn-sm editSerial"
                                                data-index="${index}"
                                                title="{{ __('common.edit_serial') }}">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            {{-- DELETE --}}
                                            <button
                                                type="button"
                                                class="btn btn-danger btn-sm removeSerial"
                                                data-index="${index}"
                                                title="{{ __('common.delete_serial') }}">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `;
                            }
                        );
                    }
                    $('#serialList').html(html);
                    $('#serialCount').text(serialArray.length);
                    updateSerialStatus();
                }

                function updateSerialStatus() {
                    if (serialArray.length === 0) {
                        $('#serialStatus')
                            .removeClass('text-success text-danger')
                            .addClass('text-warning')
                            .text('{{ __('common.no_serial') }}');
                        return;
                    }
                    if (serialArray.length === currentQty) {
                        $('#serialStatus')
                            .removeClass('text-warning text-danger')
                            .addClass('text-success')
                            .text('{{ __('common.complete') }}');
                    } else {
                        $('#serialStatus')
                            .removeClass('text-success text-warning')
                            .addClass('text-danger')
                            .text('{{ __('common.serial_incomplete') }}');
                    }
                }
                $('#addSerial').on('click', function() {
                    let serial = $('#serialInput').val().trim().toUpperCase();
                    if (serial === '') {
                        Swal.fire({
                            icon: 'warning',
                            title: @json(__('messages.serial_required')),
                            text: @json(__('messages.please_enter_serial_number'))
                        });
                        $('#serialInput').focus();
                        return;
                    }
                    let duplicate = serialArray.some(function(item, index) {
                        if (
                            editingIndex !== null &&
                            index === editingIndex
                        ) {
                            return false;
                        }
                        return String(item).trim().toUpperCase() === serial;
                    });
                    if (duplicate) {
                        Swal.fire({
                            icon: 'warning',
                            title: @json(__('messages.duplicate_serial')),
                            text: @json(__('messages.serial_number_already_added'))
                        });
                        $('#serialInput')
                            .val('')
                            .focus();

                        return;
                    }
                    if (
                        editingIndex === null &&
                        serialArray.length >= currentQty
                    ) {
                        Swal.fire({
                            icon: 'warning',
                            title: @json(__('messages.serial_limit_reached')),
                            text: @json(__('messages.you_can_add_only')) +
                                currentQty +
                                ' ' + @json(__('common.serial_number_plural'))
                        });
                        return;
                    }
                    let button = $(this);
                    let oldButtonHtml = button.html();
                    button
                        .prop('disabled', true)
                        .html(
                            '<i class="fa fa-spinner fa-spin me-1"></i> {{ __('common.check_serial') }}'
                        );
                    $.ajax({
                        url: "{{ route('warehouse.serial.check') }}",
                        type: "GET",
                        data: {
                            serial_no: serial,
                            receipt_item_id: currentItemId
                        },
                        success: function(response) {
                            button
                                .prop('disabled', false)
                                .html(oldButtonHtml);
                            if (
                                response.exists &&
                                response.allowed === false
                            ) {
                                Swal.fire({
                                    icon: 'error',
                                    title: @json(__('messages.serial_already_exists')),
                                    text: response.message ||
                                        @json(__('messages.serial_number_already_exists')),
                                    confirmButtonText: @json(__('messages.ok'))
                                });
                                $('#serialInput')
                                    .val('')
                                    .focus();

                                return;
                            }
                            if (editingIndex !== null) {
                                serialArray[editingIndex] = serial;
                                editingIndex = null;
                                resetSerialInput();
                                renderSerialList();
                                Swal.fire({
                                    toast: true,
                                    icon: 'success',
                                    position: 'top-end',
                                    text: @json(__('messages.serial_number_updated_successfully')),
                                    timer: 1200,
                                    showConfirmButton: false,
                                    timerProgressBar: true
                                });
                                $('#serialInput').focus();
                                return;
                            }
                            serialArray.push(serial);
                            renderSerialList();
                            $('#serialInput')
                                .val('')
                                .focus();
                            Swal.fire({
                                toast: true,
                                icon: 'success',
                                position: 'top-end',
                                text: @json(__('messages.serial_number_added')),
                                timer: 1000,
                                showConfirmButton: false
                            });

                        },

                        error: function(xhr) {
                            button
                                .prop('disabled', false)
                                .html(oldButtonHtml);
                            let message =
                                @json(__('messages.unable_to_check_serial_number_please_try_again'));
                            if (
                                xhr.responseJSON &&
                                xhr.responseJSON.message
                            ) {
                                message = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: @json(__('messages.serial_check_failed')),
                                text: message
                            });

                        }

                    });

                });
                $(document).on('click', '.editSerial', function() {
                    let index = parseInt($(this).data('index'));
                    if (isNaN(index)) {
                        return;
                    }
                    if (!serialArray[index]) {
                        return;
                    }
                    editingIndex = index;
                    $('#serialInput')
                        .val(serialArray[index]).focus();
                    $('#serialActionText').text(@json(__('common.update')));
                    $('#addSerial').removeClass('btn-primary').addClass('btn-warning');
                    $('#cancelEditSerial').removeClass('d-none');
                    $('#serialInput').addClass('border-warning');
                });
                $('#cancelEditSerial').on('click', function() {
                    resetSerialInput();
                    $('#serialInput').focus();
                });
                $(document).on('click', '.removeSerial', function() {
                    let index = parseInt($(this).data('index'));
                    if (isNaN(index)) {
                        return;
                    }
                    let serial = serialArray[index];
                    if (editingIndex === index) {
                        resetSerialInput();
                    }
                    Swal.fire({
                        icon: 'warning',
                        title: @json(__('messages.remove_serial')),
                        html: @json(__('messages.are_you_sure_remove_serial_html')) + '<strong>' + escapeHtml(serial) +
                            '</strong>?',
                        showCancelButton: true,
                        confirmButtonText: @json(__('messages.yes_remove')),
                        cancelButtonText: @json(__('messages.cancel_button'))
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            serialArray.splice(index, 1);
                            if (editingIndex !== null) {
                                if (editingIndex === index) {
                                    resetSerialInput();
                                } else if (
                                    editingIndex > index
                                ) {
                                    editingIndex--;
                                }
                            }
                            renderSerialList();
                        }
                    });

                });
                $('#serialInput').on('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        $('#addSerial').trigger('click');
                    }
                    if (e.key === 'Escape' && editingIndex !== null) {
                        e.preventDefault();
                        resetSerialInput();
                    }
                });
                $('#saveSerial').on('click', function() {
                    if (serialArray.length !== currentQty) {
                        Swal.fire({
                            icon: 'warning',
                            title: @json(__('messages.serial_number_required')),
                            text: @json(__('messages.serial_number_must_match_product_quantity')) +
                                @json(__('messages.product_qty_serial_count_prefix')) + currentQty +
                                @json(__('messages.serial_count_label')) + serialArray.length,
                            confirmButtonText: @json(__('messages.ok'))
                        });
                        return;
                    }

                    let action =
                        '{{ route('warehouse.serial.update', ['receipt' => $receipt->id, 'receiptItem' => '__ITEM__']) }}'
                        .replace('__ITEM__', currentItemId);
                    let form = $('<form>', {
                        method: 'POST',
                        action: action
                    });
                    form.append(
                        $('<input>', {
                            type: 'hidden',
                            name: '_token',
                            value: '{{ csrf_token() }}'
                        })
                    );
                    form.append(
                        $('<input>', {
                            type: 'hidden',
                            name: 'serial_json',
                            value: JSON.stringify(
                                serialArray
                            )
                        })
                    );
                    $('body').append(form);
                    serialSaved = true;
                    form.submit();
                });
                $('#serialModal').on('hidden.bs.modal', function() {
                    serialArray = [];
                    originalSerialArray = [];
                    currentItemId = null;
                    currentQty = 0;
                    serialSaved = false;
                    editingIndex = null;
                    resetSerialInput();
                });

                function resetSerialInput() {
                    editingIndex = null;
                    $('#serialInput').val('').removeClass('border-warning');
                    $('#serialActionText').text(@json(__('common.add')));
                    $('#addSerial').removeClass('btn-warning').addClass('btn-primary');
                    $('#cancelEditSerial').addClass('d-none');
                }

                function escapeHtml(text) {
                    return $('<div>').text(text).html();
                }
            });
        </script>
    @endpush
