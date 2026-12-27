<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle" style="table-layout: fixed; min-width: 1570px">
        <thead>
            <tr>
                <th class="text-center" style="width: 50px">{{ __('common.sn') }}</th>
                <th style="width: 240px">{{ __('common.product') }}</th>
                <th style="width: 170px">{{ __('common.description') }}</th>
                <th style="width: 80px">{{ __('common.serial_no') }}</th>
                <th style="width: 80px">{{ __('common.unit') }}</th>
                <th style="width: 90px">{{ __('common.stock') }}</th>
                <th style="width: 90px">{{ __('common.qty') }}</th>
                <th style="width: 120px">{{ __('common.po_value') }} (Unit)</th>
                <th style="width: 90px">{{ __('common.vat_percentage') }}</th>
                <th style="width: 120px">{{ __('common.base_price') }}</th>
                <th style="width: 120px">{{ __('common.vat_amount') }}</th>
                <th style="width: 120px">{{ __('common.unit_price') }}</th>
                <th style="width: 130px">{{ __('common.total_price') }}</th>
                <th class="text-center" style="width: 75px">{{ __('common.action') }}</th>
            </tr>
        </thead>
        <tbody id="purchaseBody">
            @foreach ($formItems as $row)
                @include('BackEnd.Purchase.partials.item-row', ['row' => $row])
            @endforeach
        </tbody>
    </table>
</div>
{{-- Row Template --}}
<script type="text/template" id="purchaseRowTemplate">
    @include('BackEnd.Purchase.partials.item-row', ['row' => null])
</script>
