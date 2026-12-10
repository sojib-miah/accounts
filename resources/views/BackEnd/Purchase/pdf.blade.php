<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('common.purchase_details') }} - {{ $purchase->receipt_no }}</title>
    <style>
        @page { size: A4 portrait; margin: 20mm 12mm 24mm; }
        * { box-sizing: border-box; }
        body { color: #202938; font: 10px "Noto Sans Bengali", sans-serif; }
        h1 { margin: 0 0 5px; font-size: 22px; }
        .top { display: flex; justify-content: space-between; border-bottom: 2px solid #2459a9; padding-bottom: 12px; }
        .muted { color: #667085; }
        .details, .items, .totals { width: 100%; border-collapse: collapse; margin-top: 14px; }
        .details td { width: 50%; padding: 4px; vertical-align: top; }
        .items th, .items td { border: 1px solid #d7dde7; padding: 7px 5px; text-align: left; }
        .items th { background: #edf2fa; }
        .number { text-align: right !important; white-space: nowrap; }
        .totals { width: 48%; margin-left: auto; }
        .totals td { padding: 6px; border-bottom: 1px solid #e4e7ec; }
        .grand { font-weight: bold; font-size: 12px; }
        .design-classic .top { border-bottom: 4px double #222; }
        .design-classic .items th { background: #eee; color: #111; }
        .design-compact { font-size: 8px; }
        .design-compact .items th, .design-compact .items td { padding: 3px; }
    </style>
</head>
<body class="design-{{ $design }}">
    <header class="top">
        <div><h1>{{ $purchase->company->name ?? config('app.name') }}</h1><div>{{ $purchase->branch->name ?? '' }}</div></div>
        <div class="number"><strong>{{ __('common.purchase_order') }}</strong><br>{{ $purchase->receipt_no }}<br>{{ $purchase->receipt_date }}</div>
    </header>
    <table class="details"><tr><td><strong>{{ __('common.supplier') }}:</strong> {{ $purchase->supplier->name ?? $purchase->customerCompany->name ?? '—' }}<br>{{ $purchase->supplier->phone ?? '' }}</td><td class="number"><strong>{{ __('common.payment_status') }}:</strong> {{ $purchase->payment_status }}<br><strong>{{ __('common.status_label') }}:</strong> {{ $purchase->status }}</td></tr></table>
    <table class="items"><thead><tr><th>#</th><th>{{ __('common.item_name') }}</th><th>{{ __('common.description') }}</th><th>{{ __('common.serial_no') }}</th><th class="number">{{ __('common.qty') }}</th><th class="number">{{ __('common.rate') }}</th><th class="number">{{ __('common.amount') }}</th></tr></thead><tbody>
        @foreach ($purchase->items as $item)
            <tr><td>{{ $loop->iteration }}</td><td>{{ $item->product->name ?? '—' }}</td><td>{{ $item->product->description ?? '—' }}</td><td>{{ $item->serialNumbers->pluck('serial_no')->implode(', ') ?: '—' }}</td><td class="number">{{ number_format($item->qty, 2) }}</td><td class="number">{{ number_format($item->rate, 2) }}</td><td class="number">{{ number_format($item->amount, 2) }}</td></tr>
        @endforeach
    </tbody></table>
    <table class="totals"><tr><td>{{ __('common.sub_total') }}</td><td class="number">{{ number_format($purchase->sub_total, 2) }}</td></tr><tr><td>{{ __('common.discount') }}</td><td class="number">{{ number_format($purchase->discount, 2) }}</td></tr><tr><td>{{ __('common.vat') }}</td><td class="number">{{ number_format($purchase->vat, 2) }}</td></tr><tr class="grand"><td>{{ __('common.grand_total') }}</td><td class="number">{{ number_format($purchase->total_amount, 2) }}</td></tr><tr><td>{{ __('common.paid') }}</td><td class="number">{{ number_format($purchase->paid_amount, 2) }}</td></tr><tr><td>{{ __('common.due') }}</td><td class="number">{{ number_format($purchase->due_amount, 2) }}</td></tr></table>
    @if ($purchase->remarks)<p><strong>{{ __('common.remarks') }}:</strong> {{ $purchase->remarks }}</p>@endif
</body>
</html>
