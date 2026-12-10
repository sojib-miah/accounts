<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="UTF-8">
        <title>{{ __('common.stock_report') }}</title>
        <style>
            @page {
                size: A4 landscape;
                margin: 20mm 12mm 24mm;
            }

            * {
                box-sizing: border-box;
            }

            body {
                font-family: "Noto Sans Bengali", sans-serif;
                font-size: 9px;
                color: #111;
                margin: 0;
                padding: 0;
            }

            .header {
                text-align: center;
                margin-bottom: 12px;
            }

            .header h2 {
                margin: 0;
                font-size: 18px;
            }

            .header p {
                margin: 3px 0;
                font-size: 10px;
            }

            .period {
                font-size: 9px;
                margin-top: 4px;
            }

            .summary {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 12px;
            }

            .summary td {
                width: 25%;
                border: 1px solid #777;
                padding: 6px;
            }

            .summary-title {
                font-size: 8px;
            }

            .summary-value {
                font-size: 12px;
                font-weight: bold;
                margin-top: 2px;
            }

            .report {
                width: 100%;
                border-collapse: collapse;
                table-layout: fixed;
            }

            .report th,
            .report td {
                border: 1px solid #555;
                padding: 4px 3px;
                vertical-align: middle;
            }

            .report th {
                background-color: #eeeeee;
                font-weight: bold;
                text-align: center;
            }

            .report td {
                word-wrap: break-word;
                overflow-wrap: break-word;
            }

            .text-end {
                text-align: right;
            }

            .text-center {
                text-align: center;
            }

            .footer {
                margin-top: 10px;
                font-size: 7px;
            }
        </style>
    </head>

    <body>
        {{-- HEADER --}}
        <div class="header">
            <h2>
                {{ __('common.stock_report_upper') }}
            </h2>
            <p>
                {{ __('common.inventory_stock_statement') }}
            </p>
            <div class="period">
                @if (request('from_date') || request('to_date'))
                    {{ __('common.period_colon') }}
                    {{ request('from_date') ? \Carbon\Carbon::parse(request('from_date'))->format('d-M-Y') : __('common.beginning') }}
                    -
                    {{ request('to_date') ? \Carbon\Carbon::parse(request('to_date'))->format('d-M-Y') : __('common.present') }}
                @else
                    {{ __('common.all_received_stock') }}
                @endif
            </div>
        </div>
        {{-- SUMMARY --}}
        <table class="summary">
            <tr>
                <td>
                    <div class="summary-title">
                        {{ __('common.total_products') }}
                    </div>
                    <div class="summary-value">
                        {{ number_format($totalProducts) }}
                    </div>
                </td>
                <td>
                    <div class="summary-title">
                        {{ __('common.received_qty') }}
                    </div>
                    <div class="summary-value">
                        {{ number_format($totalReceivedQty, 2) }}
                    </div>
                </td>
                <td>
                    <div class="summary-title">
                        {{ __('common.current_stock') }}
                    </div>
                    <div class="summary-value">
                        {{ number_format($totalCurrentStock, 2) }}
                    </div>
                </td>
                <td>
                    <div class="summary-title">
                        {{ __('common.stock_value') }}
                    </div>
                    <div class="summary-value">
                        {{ number_format($totalStockValue, 2) }}
                    </div>
                </td>
            </tr>
        </table>
        {{-- TABLE --}}
        <table class="report">
            <thead>
                <tr>
                    <th style="width:4%;">
                        SL
                    </th>
                    <th style="width:10%;">
                        {{ __('common.product_code') }}
                    </th>
                    <th style="width:20%;">
                        {{ __('common.product') }}
                    </th>
                    <th style="width:11%;">
                        {{ __('common.category') }}
                    </th>
                    <th style="width:10%;">
                        {{ __('common.brand') }}
                    </th>
                    <th style="width:6%;">
                        {{ __('common.unit') }}
                    </th>
                    <th style="width:8%;">
                        {{ __('common.received_qty') }}
                    </th>
                    <th style="width:9%;">
                        {{ __('common.purchase') }}
                    </th>
                    <th style="width:9%;">
                        {{ __('common.sale_price') }}
                    </th>
                    <th style="width:8%;">
                        {{ __('common.current_stock') }}
                    </th>
                    <th style="width:10%;">
                        {{ __('common.stock_value') }}
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    @php
                        $receivedQty = $product->receiptItems
                            ->filter(function ($item) {
                                return $item->receipt &&
                                    $item->receipt->type === 'Purchase-Order' &&
                                    $item->receipt->is_receive == true;
                            })
                            ->sum('qty');
                        $stockValue = $product->current_stock * $product->purchase_price;
                    @endphp
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>
                            {{ $product->product_code ?? ($product->sku ?? '-') }}
                        </td>
                        <td>
                            {{ $product->name }}
                        </td>
                        <td>
                            {{ $product->category->name ?? '-' }}
                        </td>
                        <td>
                            {{ $product->brand->name ?? '-' }}
                        </td>
                        <td class="text-center">
                            {{ $product->unit ?? '-' }}
                        </td>
                        <td class="text-end">
                            {{ number_format($receivedQty, 2) }}
                        </td>
                        <td class="text-end">
                            {{ number_format($product->purchase_price, 2) }}
                        </td>
                        <td class="text-end">
                            {{ number_format($product->sale_price, 2) }}
                        </td>
                        <td class="text-end">
                            {{ number_format($product->current_stock, 2) }}
                        </td>
                        <td class="text-end">
                            {{ number_format($stockValue, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-end">
                        {{ __('common.total') }}
                    </th>
                    <th class="text-end">
                        {{ number_format(
                            $products->sum(function ($product) {
                                return $product->receiptItems->filter(function ($item) {
                                        return $item->receipt &&
                                            $item->receipt->type === 'Purchase-Order' &&
                                            $item->receipt->is_receive == true;
                                    })->sum('qty');
                            }),
                            2,
                        ) }}
                    </th>
                    <th colspan="2"></th>
                    <th class="text-end">
                        {{ number_format($products->sum('current_stock'), 2) }}
                    </th>
                    <th class="text-end">
                        {{ number_format(
                            $products->sum(function ($product) {
                                return $product->current_stock * $product->purchase_price;
                            }),
                            2,
                        ) }}
                    </th>
                </tr>
            </tfoot>
        </table>
        <div class="footer">
            {{ __('common.generated_colon') }}
            {{ now()->format('d-M-Y h:i A') }}
        </div>
    </body>

</html>
