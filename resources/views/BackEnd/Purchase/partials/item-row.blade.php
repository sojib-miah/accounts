{{-- One product row of the purchase form. $row is null for the empty row template. --}}
@php
    $selectedProduct = $products->firstWhere('id', $row['product_id'] ?? null);
@endphp
<tr>
    <td class="text-center sl"></td>
    <td>
        <select name="product_id[]" class="form-select product select2" required>
            <option value="">{{ __('common.select_product') }}</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected($selectedProduct?->id === $product->id)
                    data-unit="{{ $product->unit }}" data-stock="{{ $product->current_stock }}"
                    data-price="{{ $product->purchase_price }}" data-description="{{ $product->description }}">
                    {{ $product->sku }} - {{ $product->name }}
                </option>
            @endforeach
        </select>
    </td>
    <td>
        <input type="text" class="form-control description" value="{{ $selectedProduct?->description }}" readonly>
    </td>
    <td class="text-center">
        <button type="button" class="btn btn-info serialBtn">
            <i class="fa fa-barcode"></i>
        </button>
        <input type="hidden" name="serial_json[]" class="serial_json" value="{{ json_encode($row['serials'] ?? []) }}">
    </td>
    <td>
        <input type="text" class="form-control unit" value="{{ $selectedProduct?->unit }}" readonly>
    </td>
    <td>
        <input type="text" class="form-control stock text-end" value="{{ $selectedProduct?->current_stock }}" readonly>
    </td>
    <td>
        <input type="number" min="1" name="qty[]" class="form-control qty text-end" value="{{ $row['qty'] ?? 1 }}"
            required>
    </td>
    <td>
        <input type="number" step="any" min="0" name="po_value[]" class="form-control po_value text-end"
            value="{{ $row['po_value'] ?? 0 }}" required>
    </td>
    <td>
        <input type="number" step="any" min="0" max="100" name="vat_percent[]"
            class="form-control vat_percent text-end" value="{{ $row['vat_percent'] ?? 0 }}" required>
    </td>
    <td>
        <input type="text" class="form-control base_price text-end" value="0.00" readonly>
    </td>
    <td>
        <input type="text" class="form-control vat_amount text-end" value="0.00" readonly>
    </td>
    <td>
        <input type="text" class="form-control unit_price text-end" value="0.00" readonly>
    </td>
    <td>
        <input type="text" class="form-control total text-end" value="0.00" readonly>
    </td>
    <td class="text-center">
        <button type="button" class="btn btn-danger removeRow">
            <i class="fa fa-trash"></i>
        </button>
    </td>
</tr>
