<!DOCTYPE html>

<html>

<head>
    <meta charset="utf-8">

<style>
    body{
        font-family: DejaVu Sans;
        font-size:12px;
        color:#333;
    }

    .header{
        text-align:center;
        border-bottom:2px solid #BA0009;
        padding-bottom:15px;
        margin-bottom:20px;
    }

    .logo{
        height:70px;
        margin-bottom:10px;
    }

    .report-title{
        font-size:22px;
        font-weight:bold;
    }

    .report-sub{
        color:#666;
        margin-top:5px;
    }

    .summary{
        width:100%;
        border-collapse:collapse;
        margin-bottom:25px;
    }

    .summary td{
        border:1px solid #ddd;
        padding:10px;
    }

    .summary-label{
        font-weight:bold;
        background:#f5f5f5;
    }

    .order-card{
        border:1px solid #ddd;
        margin-bottom:20px;
        page-break-inside:avoid;
    }

    .order-header{
        background:#BA0009;
        color:white;
        padding:10px;
        font-weight:bold;
    }

    .order-meta{
        padding:10px;
        background:#fafafa;
    }

    .items-table{
        width:100%;
        border-collapse:collapse;
    }

    .items-table th{
        background:#f2f2f2;
    }

    .items-table th,
    .items-table td{
        border:1px solid #ddd;
        padding:8px;
        text-align:left;
    }

    .totals{
        margin-top:10px;
        width:100%;
    }

    .totals td{
        padding:5px;
    }

    .right{
        text-align:right;
    }

    .grand-total{
        font-size:15px;
        font-weight:bold;
        color:#BA0009;
    }

    .image_width_logo {
        width:auto !important;
        height: 35px;
    }

    .main-table{
    width:100%;
    border-collapse:collapse;
    font-size:11px;
}

.main-table th,
.main-table td{
    border:1px solid #ddd;
    padding:6px;
}

.main-table thead th{
    background: #212529;
    color:#fff;
}

.order-row{
    background:#fafafa;
    font-weight:bold;
}

.sub-header td{
    background:#fff;
    padding:0;
}

.item-table{
    width:100%;
    border-collapse:collapse;
}

.item-table th,
.item-table td{
    border:1px solid #e5e5e5;
    padding:4px;
    font-size:10px;
}

.item-table th{
    background:#f2f2f2;
}

.summary{
    margin-bottom:15px;
}
</style>


</head>

<body>

<div class="header">


<img src="{{ public_path('assets/pos/logo/logo_dark.png') }}"
     alt="logo"
     style="height:35px;">

<div class="report-title">
    POS SALES REPORT
</div>

<div class="report-sub">
    Generated : {{ now()->format('Y-m-d H:i A') }}
</div>


</div>

<table class="summary">


<tr>
    <td class="summary-label">Total Orders</td>
    <td>{{ number_format($summary['total_orders']) }}</td>

    <td class="summary-label">Gross Sales</td>
    <td>{{ number_format($summary['gross_sales'] ?? $summary['total_sales'], 2) }}</td>
</tr>
<tr>

    <td class="summary-label">Net Sub Sales</td>
    <td>{{ number_format($summary['sub_total_sales'],2) }}</td>

    <td class="summary-label">Net Total Sales</td>
    <td><strong>{{ number_format($summary['total_sales'],2) }}</strong></td>
</tr>

<tr>
    <td class="summary-label">Returned Credit</td>
    <td>-{{ number_format($summary['total_returned'] ?? 0, 2) }}</td>

    <td class="summary-label">Total Refunded</td>
    <td>-{{ number_format($summary['total_refunded'] ?? 0, 2) }}</td>
</tr>

<tr>
    <td class="summary-label">Discount</td>
    <td>{{ number_format($summary['total_discount'],2) }}</td>

    <td class="summary-label">Other Fees</td>
    <td>{{ number_format($summary['total_other_fee'],2) }}</td>
</tr>

<tr>
    <td class="summary-label">Net Cash Sales</td>
    <td>{{ number_format($summary['cash_sales'],2) }}</td>

    <td class="summary-label">Net Card Sales</td>
    <td>{{ number_format($summary['card_sales'],2) }}</td>
</tr>


</table>


<table class="main-table">

    <thead>
        <tr>
            <th width="6%">Order #</th>
            <th width="12%">Date</th>
            <th width="10%">Payment</th>
            <th width="10%">Items</th>
            <th width="10%">Other Fee</th>
            <th width="10%">Discount</th>
            <th width="12%">Total</th>
        </tr>
    </thead>

    <tbody>

        @foreach($orders as $order)

        <tr class="order-row">

            <td>#{{ $order->id }}</td>

            <td>{{ $order->created_at->format('Y-m-d') }}</td>

            <td>{{ ucfirst($order->payment_method) }}</td>

            <td>{{ $order->net_items_count }} @if((int) ($order->returned_items_count ?? 0) > 0)<br><small>(Ret: {{ $order->returned_items_count }})</small>@endif</td>

            <td>{{ number_format($order->other_fee,2) }}</td>

            <td>{{ number_format($order->discount_amount,2) }}</td>

            <td>
                <strong>{{ number_format($order->net_invoice_total,2) }}</strong>
                @if($order->has_returns)
                    <br><small>Sale: {{ number_format($order->invoice_total, 2) }}</small>
                    @if((float) ($order->refunded_amount ?? 0) > 0)
                        <br><small>Ref: -{{ number_format($order->refunded_amount, 2) }}</small>
                    @endif
                @endif
            </td>

        </tr>

        <tr>
            <td colspan="7">

                <table class="item-table">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Size</th>
                            <th>Color</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($order->orderItems as $item)

                        <tr>
                            <td>{{ optional($item->subProduct)->product_name }}</td>
                            <td>{{ optional($item->sizeDetail)->size_name }}</td>
                            <td>{{ optional($item->colorDetail)->pantone_code }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->unit_price,2) }}</td>
                            <td>{{ number_format($item->quantity * $item->unit_price,2) }}</td>
                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </td>
        </tr>

        @endforeach

        </tbody>


</body>
</html>
