{{-- What was returned and refunded on an order, so total, paid and due add up --}}
@php
    $completedReturns = $order->returns->where('status', 'Completed');
    $returnRows = $completedReturns->isEmpty() ? [] : array_filter([
        __('common.returned_amount') => (float) $completedReturns->sum('total_amount'),
        __('common.refunded_amount') => (float) $completedReturns->sum('paid_amount'),
    ]);
@endphp
@foreach ($returnRows as $label => $value)
    @if ($asRow ?? true)
        <tr>
            <td>{{ $label }}</td>
            <td class="number text-end">{{ $loop->first ? '- ' : '' }}{{ format_number($value, 2) }}</td>
        </tr>
    @else
        <div class="summary-row">
            <span>{{ $label }}</span>
            <strong>{{ $loop->first ? '- ' : '' }}{{ format_number($value, 2) }}</strong>
        </div>
    @endif
@endforeach
