/* DomPDF multiplies line-height by the height of the font, so 1 is normal text spacing. */
.sheet .company-info h1,
.sheet .company-info p,
.sheet .document-title,
.sheet h3,
.sheet .information-card h4,
.sheet .information-row,
.sheet .items th,
.sheet .items td,
.sheet .items .product-details,
.sheet .items .vat-detail,
.sheet .pos-item-meta,
.sheet .amount-words,
.sheet .amount-words strong,
.sheet .amount-words-value,
.sheet .amount-words p,
.sheet .payment-status,
.sheet .totals td,
.sheet .payment-table th,
.sheet .payment-table td,
.sheet .remarks-box {
    line-height: 1;
}

@unless ($narrow)
@page {
    margin: 10mm;
}

html {
    margin: 10mm;
}

.sheet {
    position: static;
    width: 100%;
    max-width: none;
    min-height: 0;
    padding: 0;
}

.without-header.sheet,
.header-hidden.sheet {
    padding-top: {{ $letterheadTop ?? 82 }}px;
    padding-bottom: 0;
}

/* Keeps room for the signatures, which stand at the bottom of the last page. */
.signature-area {
    height: {{ ($header ?? 'yes') === 'no' ? 127 : 95 }}px;
    page-break-inside: avoid;
}

.signature-area .signature-holder {
    position: absolute;
    left: 0;
    bottom: {{ ($header ?? 'yes') === 'no' ? 32 : 0 }}px;
    width: 100%;
    height: 46px;
}

.signature-area .signature-section,
.signature-area .signature-line {
    margin-top: 0;
}

.signature-area .signature-section {
    padding-top: 0;
}

.company-header,
.company-header table {
    table-layout: auto;
}

.company-header .company-logo-cell,
.company-header td.logo-cell {
    width: 1%;
    padding-right: 14px;
}

.company-header .company-info {
    width: 99%;
}

.company-info h1 {
    margin: 0 0 2px;
}

.company-info p {
    margin: 0;
}

.document-title {
    margin: 0 0 2px;
}

.information-card {
    min-height: {{ $cardHeight }}px;
}

.information-card h4 {
    margin-bottom: 5px;
}

.information-row {
    margin-bottom: 2px;
}

.information-row span:first-child {
    white-space: nowrap;
}

.items th,
.items td,
.totals td,
.payment-table th,
.payment-table td {
    padding-top: 4px;
    padding-bottom: 4px;
}

.items .product-details,
.items .vat-detail,
.pos-item-meta {
    margin-top: 1px;
}

.amount-words,
.amount-words p {
    margin-bottom: 6px;
}

.amount-words-value,
.payment-status {
    margin-top: 3px;
}

.payment-section,
.remarks-box {
    margin-top: 12px;
}

.remarks-box {
    min-height: 0;
    padding: 6px 10px;
}
@endunless
