{{-- Discount and VAT, each with its percent --}}
@php
    $formatAmount ??= fn($amount) => format_number((float) $amount, 2);
    $formatPercent = fn(float $percent) => rtrim(rtrim(number_format($percent, 2), '0'), '.') . '%';
    $discountPercent = $order->sub_total > 0 ? ((float) $order->discount / (float) $order->sub_total) * 100 : 0;
@endphp
<tr>
    <td>{{ __('common.discount') }} ({{ $formatPercent($discountPercent) }})</td>
    <td class="number">{{ $formatAmount($order->discount) }}</td>
</tr>
<tr>
    <td>{{ __('common.total_vat') }} ({{ implode(', ', array_map($formatPercent, $order->vatPercents())) }})</td>
    <td class="number">{{ $formatAmount($order->vat_total) }}</td>
</tr>
