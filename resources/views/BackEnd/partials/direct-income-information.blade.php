{{-- Customer and invoice boxes of the direct sales print and PDF, laid out like the sales order --}}
@php
    $customerCompany = $receipt->customerCompany;
    $party = $receipt->party;
    $customerName = $receipt->customer_name ?: ($customerCompany->name ?? ($party->name ?? 'Walk-in Customer'));
    $contactPerson = $party && $party->name !== $customerName ? $party->name : null;
    $customerRows = array_filter([
        __('common.customer') => $customerName,
        __('common.contact') => $contactPerson,
        __('common.address') => ($customerCompany?->address ?: $party?->address) ?: '—',
        __('common.phone') => ($receipt->customer_phone ?: ($party?->phone ?: $customerCompany?->phone)) ?: '—',
        __('common.email') => ($party?->email ?: $customerCompany?->email) ?: '—',
        __('common.customer_id') => $receipt->customer_company_id,
    ]);
    $invoiceRows = [
        __('common.invoice_no') => document_number($receipt->receipt_no, 'DI-'),
        __('common.receipt_no') => document_number($receipt->receipt_no, 'RC-'),
        __('common.date') => \Illuminate\Support\Carbon::parse($receipt->receipt_date)->format('d-M-Y'),
        __('common.branch') => $receipt->branch->name ?? '—',
        __('common.prepared_by_label') => $receipt->creator->name ?? '—',
    ];
@endphp
<section class="information-grid">
    @foreach (['Customer Information' => $customerRows, 'Invoice Information' => $invoiceRows] as $title => $rows)
        <div class="information-cell">
            <div class="information-card">
                <h4>{{ $title }}</h4>
                @foreach ($rows as $label => $value)
                    <div class="information-row">
                        <span>{{ $label }}</span><span>:</span><strong>{{ $value }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</section>
