{{-- Last row of a printed item table: "Total" with the quantity, then the amount before discount and VAT --}}
<tr>
    <td colspan="{{ $qtySpan }}" style="text-align: center;">
        <strong style="float: right;">{{ $qty }}</strong>
        <strong class="total-label">{{ __('common.total') }}</strong>
    </td>
    <td colspan="{{ $amountSpan }}" class="number"><strong>{{ $amount ?? '' }}</strong></td>
</tr>
