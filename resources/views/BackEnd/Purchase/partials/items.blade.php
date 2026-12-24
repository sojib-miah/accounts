<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead>
            <tr>
                <th width="10%">{{ __('common.product') }}</th>
                <th width="15%">{{ __('common.description') }}</th>
                <th width="10%">{{ __('common.serial_no') }}</th>
                <th width="10%">{{ __('common.unit') }}</th>
                <th width="10%">{{ __('common.stock') }}</th>
                <th width="10%">{{ __('common.qty') }}</th>
                <th width="12%">{{ __('common.unit_price') }}</th>
                <th width="13%">{{ __('common.total_price') }}</th>
                <th width="10%" class="text-center">{{ __('common.action') }}</th>
            </tr>
        </thead>
        @php
            $purchaseRows = old('product_id')
                ? collect(old('product_id'))->map(function ($productId, $index) {
                    $serialInput = old('serial_json.' . $index, '[]');

                    return [
                        'product_id' => $productId,
                        'qty' => old('qty.' . $index, 1),
                        'rate' => old('rate.' . $index, 0),
                        'serials' => is_array($serialInput) ? $serialInput : (json_decode((string) $serialInput, true) ?: []),
                    ];
                })
                : collect([['product_id' => null, 'qty' => old('qty.0', 0), 'rate' => old('rate.0', 0), 'serials' => []]]);
        @endphp
        <tbody id="purchaseBody">
            @foreach ($purchaseRows as $row)
            <tr>
                <td>
                    <select name="product_id[]" class="form-select product select2" required>
                        <option value="">
                            {{ __('common.select_product') }}
                        </option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected($row['product_id'] == $product->id) data-unit="{{ $product->unit }}"
                                data-stock="{{ $product->current_stock }}" data-rate="{{ $product->purchase_price }}"
                                data-description="{{ $product->description }}">
                                {{ $product->sku }}
                                - {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="description[]" class="form-control description" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-info serialBtn">
                        <i class="fa fa-barcode"></i>
                    </button>
                    <input type="hidden" name="serial_json[]" class="serial_json" value="{{ json_encode($row['serials']) }}">
                </td>
                <td>
                    <input type="text" name="unit[]" class="form-control unit" readonly>
                </td>
                <td>
                    <input type="text" class="form-control stock text-end" readonly>
                </td>
                <td>
                    <input type="number" min="1" value="{{ $row['qty'] }}" name="qty[]"
                        class="form-control qty text-end">
                </td>
                <td>
                    <input type="number" step="1" min="0" name="rate[]" value="{{ $row['rate'] }}"
                        class="form-control rate text-end" required>
                </td>
                <td>
                    <input type="text" name="amount[]" class="form-control amount text-end" readonly>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger removeRow">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{-- Row Template --}}
<script type="text/template" id="purchaseRowTemplate">
<tr>
<td>
<select name="product_id[]" class="form-select product select2" required>
    <option value="">{{ __('common.select_product') }}</option>
    @foreach($products as $product)
        <option value="{{ $product->id }}" data-unit="{{ $product->unit }}" data-stock="{{ $product->current_stock }}" data-rate="{{ $product->purchase_price }}" data-description="{{ $product->description }}">
           {{ $product->sku }} - {{ $product->name }}
        </option>
    @endforeach
</select>
</td>
<td>
    <input type="text" name="description[]" class="form-control description" readonly>
</td>
<td>
   <button type="button" class="btn btn-info serialBtn">
        <i class="fa fa-barcode"></i>
    </button>
    <input type="hidden" name="serial_json[]" class="serial_json" value="[]">
</td>
<td>
    <input type="text" name="unit[]" class="form-control unit" readonly>
</td>
<td>
    <input type="text" class="form-control stock" readonly>
</td>
<td>
    <input type="number" min="1" value="0" name="qty[]" class="form-control qty">
</td>
<td>
    <input type="number" step="0.01" min="0" name="rate[]" class="form-control rate" required>
</td>
<td>
    <input type="text" name="amount[]" class="form-control amount" readonly>
</td>
<td class="text-center">
    <button type="button" class="btn btn-danger removeRow">
        <i class="fa fa-trash"></i>
    </button>
</td>
</tr>
</script>
