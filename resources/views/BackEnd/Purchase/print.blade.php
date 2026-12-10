<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ __('common.purchase_details') }} - {{ $purchase->receipt_no }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 portrait; margin: 20mm 12mm 24mm; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: #eef1f6; color: #202938; font: 13px "Noto Sans Bengali", "Nirmala UI", sans-serif; }
        .toolbar { max-width: 1000px; margin: 0 auto 14px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; background: white; padding: 12px; border-radius: 8px; }
        .sheet { width: 210mm; min-height: 297mm; margin: auto; padding: 18mm 12mm 24mm; background: white; }
        .top { display: flex; justify-content: space-between; gap: 16px; border-bottom: 2px solid #2459a9; padding-bottom: 12px; }
        .details, .items, .totals { width: 100%; border-collapse: collapse; margin-top: 14px; }
        .details td { width: 50%; padding: 5px; }
        .items th, .items td { border: 1px solid #d7dde7; padding: 7px 5px; text-align: left; }
        .items th { background: #edf2fa; }
        .number { text-align: right !important; white-space: nowrap; }
        .totals { width: 48%; margin-left: auto; }
        .totals td { padding: 6px; border-bottom: 1px solid #e4e7ec; }
        .design-classic .top { border-bottom: 4px double #222; }
        .design-classic .items th { background: #eee; }
        .design-compact { font-size: 10px; }
        .design-compact .items td, .design-compact .items th { padding: 3px; }
        @media (max-width: 700px) { body { padding: 10px; } .sheet { width: 100%; min-height: 0; padding: 18px 12px; overflow-x: auto; } .items { min-width: 680px; } .top { flex-wrap: wrap; } }
        @media print { body { padding: 0; background: white; } .toolbar { display: none !important; } .sheet { width: 100%; min-height: 0; margin: 0; padding: 0; } thead { display: table-header-group; } tr { break-inside: avoid; } }
    </style>
</head>
<body>
    <div class="toolbar no-print"><label for="design">{{ __('common.invoice_design') }}</label><select id="design" data-pdf-base="{{ route('purchase.pdf', ['purchase' => $purchase->id]) }}" onchange="const selector=this;document.querySelector('.sheet').className='sheet design-'+selector.value;document.getElementById('purchase-pdf-link').href=selector.dataset.pdfBase+'?design='+encodeURIComponent(selector.value)"><option value="modern" @selected($design === 'modern')>{{ __('common.modern') }}</option><option value="classic" @selected($design === 'classic')>{{ __('common.classic') }}</option><option value="compact" @selected($design === 'compact')>{{ __('common.compact') }}</option></select><button type="button" onclick="window.print()">{{ __('common.print_invoice') }}</button><a id="purchase-pdf-link" href="{{ route('purchase.pdf', ['purchase' => $purchase->id, 'design' => $design]) }}">{{ __('common.download_pdf') }}</a></div>
    <main class="sheet design-{{ $design }}"><header class="top"><div><h1>{{ $purchase->company->name ?? config('app.name') }}</h1>{{ $purchase->branch->name ?? '' }}</div><div class="number"><strong>{{ __('common.purchase_order') }}</strong><br>{{ $purchase->receipt_no }}<br>{{ $purchase->receipt_date }}</div></header>
    <table class="details"><tr><td><strong>{{ __('common.supplier') }}:</strong> {{ $purchase->supplier->name ?? $purchase->customerCompany->name ?? '—' }}<br>{{ $purchase->supplier->phone ?? '' }}</td><td class="number"><strong>{{ __('common.payment_status') }}:</strong> {{ $purchase->payment_status }}<br><strong>{{ __('common.status_label') }}:</strong> {{ $purchase->status }}</td></tr></table>
    <table class="items"><thead><tr><th>#</th><th>{{ __('common.item_name') }}</th><th>{{ __('common.description') }}</th><th>{{ __('common.serial_no') }}</th><th class="number">{{ __('common.qty') }}</th><th class="number">{{ __('common.rate') }}</th><th class="number">{{ __('common.amount') }}</th></tr></thead><tbody>@foreach ($purchase->items as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ $item->product->name ?? '—' }}</td><td>{{ $item->product->description ?? '—' }}</td><td>{{ $item->serialNumbers->pluck('serial_no')->implode(', ') ?: '—' }}</td><td class="number">{{ number_format($item->qty, 2) }}</td><td class="number">{{ number_format($item->rate, 2) }}</td><td class="number">{{ number_format($item->amount, 2) }}</td></tr>@endforeach</tbody></table>
    <table class="totals"><tr><td>{{ __('common.sub_total') }}</td><td class="number">{{ number_format($purchase->sub_total, 2) }}</td></tr><tr><td>{{ __('common.discount') }}</td><td class="number">{{ number_format($purchase->discount, 2) }}</td></tr><tr><td>{{ __('common.vat') }}</td><td class="number">{{ number_format($purchase->vat, 2) }}</td></tr><tr><td>{{ __('common.grand_total') }}</td><td class="number">{{ number_format($purchase->total_amount, 2) }}</td></tr><tr><td>{{ __('common.paid') }}</td><td class="number">{{ number_format($purchase->paid_amount, 2) }}</td></tr><tr><td>{{ __('common.due') }}</td><td class="number">{{ number_format($purchase->due_amount, 2) }}</td></tr></table>
    @if ($purchase->remarks)<p><strong>{{ __('common.remarks') }}:</strong> {{ $purchase->remarks }}</p>@endif</main>
</body>
</html>
