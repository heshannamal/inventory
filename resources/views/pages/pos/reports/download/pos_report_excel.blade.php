<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>

{{-- ========================================= --}}
{{-- REPORT HEADER --}}
{{-- ========================================= --}}

<table>

    <tr>
        <td colspan="7"
            style="
                text-align:center;
                font-size:22px;
                font-weight:bold;
                background:#212529;
                color:#ffffff;
                height:35px;
            ">
            ENCORE
        </td>
    </tr>

    <tr>
        <td colspan="7"
            style="
                text-align:center;
                font-size:16px;
                font-weight:bold;
                background:#f2f2f2;
            ">
            POS SALES REPORT
        </td>
    </tr>

    <tr>
        <td colspan="7"
            style="
                text-align:center;
                font-size:11px;
            ">
            Generated :
            {{ now()->format('Y-m-d h:i A') }}
        </td>
    </tr>

</table>

<br>

{{-- ========================================= --}}
{{-- SUMMARY --}}
{{-- ========================================= --}}
{{-- {{ dd($summary['total_other_fee']) }} --}}
<table border="1" style="width:100%; table-layout:fixed;">

    <tr style="background:#212529;color:#ffffff;font-weight:bold; height:38px;">

        <td style="background:#b4b4b4; color:#ffffff; padding:10px 12px;">Total Orders</td>

        <td style="text-align: left;">{{ $summary['total_orders'] }}</td>

    </tr>

    <tr>

        <td style="background:#b4b4b4; color:#ffffff; padding:10px 12px;">Sub Sales</td>

        <td style="text-align: right;">
            {{ number_format($summary['sub_total_sales'],2) }}
        </td>

    </tr>
    <tr>

        <td style="background:#b4b4b4; color:#ffffff; padding:10px 12px;">Discount</td>

        <td  style="text-align: right;">
            {{ number_format($summary['total_discount'],2) }}
        </td>

    </tr>
    <tr>

        <td style="background:#b4b4b4; color:#ffffff; padding:10px 12px;">Other Fee</td>

        <td  style="text-align: right;">
            {{ $summary['total_other_fee'] }}
        </td>

    </tr>
    <tr>

        <td style="background:#b4b4b4; color:#ffffff; padding:10px 12px;">Gross Sales</td>

        <td  style="text-align: right;">
            {{ number_format($summary['gross_sales'] ?? $summary['total_sales'], 2) }}
        </td>

    </tr>
    <tr>

        <td style="background:#b4b4b4; color:#ffffff; padding:10px 12px;">Total Refunded</td>

        <td  style="text-align: right;">
            -{{ number_format($summary['total_refunded'] ?? 0, 2) }}
        </td>

    </tr>
    <tr>

        <td style="background:#b4b4b4; color:#ffffff; padding:10px 12px;">Net Total Sales</td>

        <td  style="text-align: right;">
            {{ number_format($summary['total_sales'], 2) }}
        </td>

    </tr>
    <tr>

        <td style="background:#b4b4b4; color:#ffffff; padding:10px 12px;">Cash Sales</td>

        <td  style="text-align: right;">
            {{ number_format($summary['cash_sales'],2) }}
        </td>

    </tr>
    <tr>

        <td style="background:#b4b4b4; color:#ffffff; padding:10px 12px;">Card Sales</td>

        <td  style="text-align: right;">
            {{ number_format($summary['card_sales'],2) }}
        </td>

    </tr>

</table>

<br>

{{-- ========================================= --}}
{{-- ORDERS --}}
{{-- ========================================= --}}

@forelse($orders as $order)

    {{-- ORDER HEADER --}}
<table border="1" style="width:100%; table-layout:fixed;">

        <tr style="
                background:#212529;
                color:#ffffff;
                font-weight:bold;
            ">

            <td width="10%" style="background:#212529; color:#ffffff; padding:10px 12px;">
                Order #
            </td>

            <td width="15%" style="background:#212529; color:#ffffff; padding:10px 12px;">
                Date
            </td>

            <td width="15%" style="background:#212529; color:#ffffff; padding:10px 12px;">
                Payment
            </td>

            <td width="15%" style="background:#212529; color:#ffffff; padding:10px 12px;">
                Qty
            </td>

            <td width="15%" style="background:#212529; color:#ffffff; padding:10px 12px;">
                Other Fee
            </td>

            <td width="15%" style="background:#212529; color:#ffffff; padding:10px 12px;">
                Discount
            </td>

            <td width="15%" style="background:#212529; color:#ffffff; padding:10px 12px;">
                Total
            </td>

        </tr>

        <tr style="background:#f8f9fa;">

            <td>
                #{{ $order->id }}
            </td>

            <td>
                {{ $order->created_at->format('Y-m-d') }}
            </td>

            <td>
                {{ ucfirst($order->payment_method) }}
            </td>

            <td>
                {{ $order->net_items_count }}
            </td>

            <td>
                {{ number_format($order->other_fee,2) }}
            </td>

            <td>
                {{ number_format($order->discount_amount,2) }}
            </td>

            <td>
                <strong>
                    {{ number_format($order->net_invoice_total,2) }}
                </strong>
                @if($order->has_returns)
                    (Sale: {{ number_format($order->invoice_total, 2) }}, Ref: {{ number_format($order->refunded_amount ?? 0, 2) }})
                @endif
            </td>

        </tr>

    </table>

    {{-- ITEM TABLE --}}
<table border="1" style="width:100%; table-layout:fixed;">

        <tr style="
                background:#e9ecef;
                font-weight:bold;
            ">

            <td colspan="2" width="35%" style="background:#585858; color:#ffffff; padding:10px 12px;">
                Product
            </td>

            <td width="15%" style="background:#585858; color:#ffffff; padding:10px 12px;">
                Size
            </td>

            <td width="15%" style="background:#585858; color:#ffffff; padding:10px 12px;">
                Color
            </td>

            <td width="10%" style="background:#585858; color:#ffffff; padding:10px 12px;">
                Qty
            </td>

            <td width="12%" style="background:#585858; color:#ffffff; padding:10px 12px;">
                Unit Price
            </td>

            <td width="13%" style="background:#585858; color:#ffffff; padding:10px 12px;">
                Line Total
            </td>

        </tr>

        @foreach($order->orderItems as $item)

            <tr>

                <td colspan="2">
                    {{ optional($item->subProduct)->product_name }}
                </td>

                <td>
                    {{ optional($item->sizeDetail)->size_name }}
                </td>

                <td>
                    {{ optional($item->colorDetail)->pantone_code }}
                </td>

                <td>
                    {{ $item->quantity }}
                </td>

                <td>
                    {{ number_format($item->unit_price,2) }}
                </td>

                <td>
                    {{ number_format(
                        $item->quantity * $item->unit_price,
                        2
                    ) }}
                </td>

            </tr>

        @endforeach

    </table>

    {{-- SPACE BETWEEN ORDERS --}}
    <table>
        <tr>
            <td height="2"></td>
        </tr>
    </table>

@empty

    <table border="1" width="100%">

        <tr>

            <td style="
                    text-align:center;
                    font-weight:bold;
                    padding:15px;
                ">

                No Records Found

            </td>

        </tr>

    </table>

@endforelse

</body>
</html>
