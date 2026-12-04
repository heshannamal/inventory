
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Encore E-Bill</title>
</head>

<body style="
    margin:0;
    padding:30px 15px;
    background:#f3f3f3;
    font-family:Arial, Helvetica, sans-serif;
">

<div style="
    max-width:700px;
    margin:auto;
    background:#ffffff;
    padding:40px;
">

    <!-- HEADER -->

    <table width="100%" cellspacing="0" cellpadding="0">

        <tr>

            <td align="left">

                <img
                    src="{{ asset('assets') }}/pos/logo/logo_dark.png"
                    style="width:140px;"
                >

                <h2 style="margin-top:10px;">
                    ENCORE
                </h2>

                <p>
                    {{ $order->created_at }}
                </p>

            </td>

            <td align="right">

                <div style="
                    font-size:14px;
                    color:#777;
                ">
                    ORDER #{{ $order->id }}
                </div>

            </td>

        </tr>

    </table>

    <!-- THANK YOU -->

    <div style="margin-top:40px;">

        <h1 style="
            margin:0;
            font-size:34px;
            font-weight:600;
            color:#222;
        ">
            Thank you for your order!
        </h1>

        <p style="
            margin-top:10px;
            color:#777;
            font-size:15px;
            line-height:24px;
        ">
            Your order has been confirmed successfully.
            Below is your e-bill summary.
        </p>

    </div>

    <!-- ORDER SUMMARY -->

    <div style="
        margin-top:50px;
        font-size:24px;
        font-weight:600;
        color:#222;
    ">
        Order summary
    </div>

    <!-- PRODUCTS -->

    @foreach($order->orderItems as $item)

    <table width="100%"
           cellspacing="0"
           cellpadding="0"
           style="
                margin-top:25px;
                border-bottom:1px solid #e5e5e5;
                padding-bottom:20px;
           ">

        <tr>

            <!-- IMAGE -->

            <td width="90">

                @if($item->subProduct->mockup_img_1 ?? false)

                    <img
                        src="{{ asset('assets') }}{{ $item->subProduct->mockup_img_1 }}"
                        style="
                            width:75px;
                            height:75px;
                            object-fit:cover;
                            border-radius:8px;
                            border:1px solid #ddd;
                        "
                    >

                @endif

            </td>

            <!-- DETAILS -->

            <td style="padding-left:15px;">

                <div style="
                    font-size:16px;
                    color:#222;
                    font-weight:600;
                ">

                    {{ $item->subProduct->product_name ?? 'Product' }}

                    × {{ $item->quantity }}

                    @if(($item->item_type ?? 'original') === 'exchange')
                        <span style="font-size:12px; color:#1d4ed8; font-weight:600;">(Exchange)</span>
                    @endif

                    @if((int) ($item->returned_quantity ?? 0) > 0)
                        <span style="font-size:12px; color:#b91c1c; font-weight:600;">({{ $item->returned_quantity }} Returned)</span>
                    @endif

                </div>

                <div style="
                    margin-top:6px;
                    color:#777;
                    font-size:14px;
                ">

                    Size:
                    {{ $item->sizeDetail->size_name ?? '-' }}

                </div>

                <div style="
                    margin-top:3px;
                    color:#777;
                    font-size:14px;
                ">

                    Color:
                    {{ $item->colorDetail->pantone_code ?? '-' }}

                </div>

            </td>

            <!-- PRICE -->

            <td align="right">

                <div style="
                    font-size:18px;
                    font-weight:600;
                    color:#222;
                ">

                    Rs.
                    {{ number_format(
                        $item->quantity * $item->unit_price,
                        2
                    ) }}

                </div>

            </td>

        </tr>

    </table>

    @endforeach

    <!-- TOTALS -->

    <table width="100%"
           cellspacing="0"
           cellpadding="0"
           style="margin-top:40px;">

        <tr>

            <td style="
                padding:8px 0;
                color:#555;
                font-size:15px;
            ">
                Subtotal
            </td>

            <td align="right"
                style="
                    color:#222;
                    font-size:15px;
                ">

                Rs.
                {{ number_format($order->sub_total, 2) }}

            </td>

        </tr>

        @if($order->discount_amount > 0)

        <tr>

            <td style="
                padding:8px 0;
                color:#555;
                font-size:15px;
            ">

                Discount

                @if($order->discount_type == 'percent')

                    ({{ $order->discount_value }}%)

                @else

                    (Rs.
                    {{ number_format($order->discount_value, 2) }})
                @endif

            </td>

            <td align="right"
                style="
                    color:#222;
                    font-size:15px;
                ">

                - Rs.
                {{ number_format($order->discount_amount, 2) }}

            </td>

        </tr>

        @endif

        @if($order->other_fee > 0)

        <tr>

            <td style="
                padding:8px 0;
                color:#555;
                font-size:15px;
            ">
                Other Charges
            </td>

            <td align="right"
                style="
                    color:#222;
                    font-size:15px;
                ">

                Rs.
                {{ number_format($order->other_fee, 2) }}

            </td>

        </tr>

        @endif

        @if($order->payment_method == 'cash')

        <tr>

            <td style="
                padding:8px 0;
                color:#555;
                font-size:15px;
            ">
                Customer Cash
            </td>

            <td align="right"
                style="
                    color:#222;
                    font-size:15px;
                ">

                Rs.
                {{ number_format($order->customer_cash, 2) }}

            </td>

        </tr>

        <tr>

            <td style="
                padding:8px 0;
                color:#555;
                font-size:15px;
            ">
                Balance
            </td>

            <td align="right"
                style="
                    color:#222;
                    font-size:15px;
                ">

                Rs.
                {{ number_format($order->balance, 2) }}

            </td>

        </tr>

        @endif

        @if($order->payment_method == 'card')

        <tr>

            <td style="
                padding:8px 0;
                color:#555;
                font-size:15px;
            ">
                Card
            </td>

            <td align="right"
                style="
                    color:#222;
                    font-size:15px;
                ">

                {{ $order->card_type }}
                ****{{ $order->card_last_four }}

            </td>

        </tr>

        @endif

        @if($order->has_returns)

        <tr>
            <td style="padding:8px 0; color:#555; font-size:15px;">
                Original Sale Total
            </td>
            <td align="right" style="color:#222; font-size:15px; font-weight:600;">
                $ {{ number_format((float) $order->invoice_total, 2) }}
            </td>
        </tr>

        @if((float) ($order->returned_total ?? 0) > 0)
        <tr>
            <td style="padding:8px 0; color:#b91c1c; font-size:15px;">
                Returned Items Credit
            </td>
            <td align="right" style="color:#b91c1c; font-size:15px;">
                - $ {{ number_format((float) $order->returned_total, 2) }}
            </td>
        </tr>
        @endif

        @if((float) ($order->exchange_total ?? 0) > 0)
        <tr>
            <td style="padding:8px 0; color:#1d4ed8; font-size:15px;">
                Exchange Items Added
            </td>
            <td align="right" style="color:#1d4ed8; font-size:15px;">
                + $ {{ number_format((float) $order->exchange_total, 2) }}
            </td>
        </tr>
        @endif

        @if((float) ($order->refunded_amount ?? 0) > 0)
        <tr>
            <td style="padding:8px 0; color:#b91c1c; font-size:14px;">
                Refunded to Customer
            </td>
            <td align="right" style="color:#b91c1c; font-size:14px;">
                $ {{ number_format((float) $order->refunded_amount, 2) }}
            </td>
        </tr>
        @endif

        @if((float) ($order->additional_paid_amount ?? 0) > 0)
        <tr>
            <td style="padding:8px 0; color:#15803d; font-size:14px;">
                Additional Balance Paid
            </td>
            <td align="right" style="color:#15803d; font-size:14px;">
                + $ {{ number_format((float) $order->additional_paid_amount, 2) }}
            </td>
        </tr>
        @endif

        @endif

        <!-- FINAL TOTAL -->

        <tr>

            <td colspan="2">
                <div style="
                    border-top:1px solid #ddd;
                    margin-top:15px;
                "></div>
            </td>

        </tr>

        <tr>

            <td style="
                padding-top:20px;
                font-size:22px;
                font-weight:700;
                color:#222;
            ">
                {{ $order->has_returns ? 'Net Total' : 'Total' }}
            </td>

            <td align="right"
                style="
                    padding-top:20px;
                    font-size:30px;
                    font-weight:700;
                    color:#222;
                ">

                $
                {{ number_format((float) $order->net_invoice_total, 2) }}

            </td>

        </tr>

    </table>

    <!-- FOOTER -->

    <div style="
        margin-top:60px;
        text-align:center;
        color:#888;
        font-size:14px;
        line-height:24px;
    ">

        Thank you for shopping with Encore.


    </div>

</div>

</body>
</html>
