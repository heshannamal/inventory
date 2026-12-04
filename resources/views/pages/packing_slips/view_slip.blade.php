<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Packing Slip</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 10px;
        }

        .title {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 18px;
            margin-bottom: 24px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th {
            background: #f0f0f0;
            font-size: 12px;
            text-transform: uppercase;
            text-align: left;
            padding: 8px 6px;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 8px 6px;
            vertical-align: middle;
            border-bottom: 1px solid #eee;
        }

        .info-header td {
            font-size: 12px;
            border: 1px solid #e5e5e5;
            padding: 10px;
        }

        .info-label {
            font-weight: bold;
            color: #666;
            text-transform: uppercase;
            font-size: 11px;
            padding-bottom: 3px;
        }

        .product-image {
            width: 80px;
            height: auto;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 0px;
        }

        .small-grey {
            font-size: 11px;
            color: #777;
            display: block;
            margin-top: 2px;
        }

        .qty-box {
            border: 1px solid #999;
            width: 14px;
            height: 14px;
            display: inline-block;
            margin-left: 8px;
        }

        .item-count {
            font-size: 11px;
            color: #777;
            padding-top: 6px;
        }

        /* bottom three cells like screenshot */
        .footer-table td {
            background: #f0f0f0;
            font-size: 12px;
            text-transform: uppercase;
            padding: 8px 6px;
            border-top: 1px solid #ccc;
            font-weight: bold;
        }

        .dealer-info {
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.5;
        }
    </style>
</head>

<body>

    <div class="title">Packing Slip</div>
    <div class="subtitle">{{ $packingSlip->customer_first_name }} {{ $packingSlip->customer_last_name }}
        ({{ $packingSlip->order_id }})</div>

    <table style="width:100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background:#f0f0f0; text-transform:uppercase; font-size:12px; color:#555;">
                <th style="text-align:left; padding:8px 6px; font-weight:bold;">Customer Details</th>
                <th style="text-align:left; padding:8px 6px; font-weight:bold;">Order #</th>
                <th style="text-align:left; padding:8px 6px; font-weight:bold;">Shipping Method</th>
            </tr>
        </thead>

        <tbody>
            <tr style="border-bottom:1px solid #e5e5e5;">
                <td style="padding:10px 6px;">
                    {{ $packingSlip->customer_first_name }} {{ $packingSlip->customer_last_name }}<br>
                    {{ $packingSlip->customer_phone_number }}<br>
                    {{ $packingSlip->customer_email }}
                </td>

                <td style="padding:10px 6px;">
                    {{ $packingSlip->order_id }}<br>
                    {{ $packingSlip->order_created_at }}
                </td>

                <td style="padding:10px 6px;">
                    {{ $packingSlip->shippingMethodDetail->name ?? 'Pick Up' }}
                </td>
            </tr>
        </tbody>
    </table>

    <table style="width:100%; border-collapse: collapse; margin-top: 25px;">
        <thead>
            <tr style="background:#f0f0f0; text-transform:uppercase; font-size:12px; color:#555;">
                <th style="text-align:left; padding:8px 6px; font-weight:bold;">Shipping Details</th>
                <th style="text-align:left; padding:8px 6px; font-weight:bold;">Billing Details</th>
                <th style="text-align:left; padding:8px 6px; font-weight:bold;">Store Details</th>
            </tr>
        </thead>

        <tbody>
            <tr style="border-bottom:1px solid #e5e5e5;">
                <td style="padding:10px 6px;">
                    {{ $packingSlip->shipping_first_name }} {{ $packingSlip->shipping_last_name }}<br>
                    {{ $packingSlip->shipping_street }}<br>
                    {{ $packingSlip->shipping_city }}, {{ $packingSlip->shipping_state }}
                    {{ $packingSlip->shipping_postal_code }}<br>
                    {{ $packingSlip->shipping_country }}
                </td>

                <td style="padding:10px 6px;">
                    {{ $packingSlip->billing_first_name }} {{ $packingSlip->billing_last_name }}<br>
                    {{ $packingSlip->billing_street }}<br>
                    {{ $packingSlip->billing_city }}, {{ $packingSlip->billing_state }}
                    {{ $packingSlip->billing_postal_code }}<br>
                    {{ $packingSlip->billing_country }}
                </td>

                <td style="padding:10px 6px;">
                    {{ $packingSlip->store_name }}<br>
                    {{ $packingSlip->store_code ?? '' }}
                </td>
            </tr>
        </tbody>
    </table>

    @php
        // $sumOfItems = 0;
        // foreach ($packingSlip->orderItems as $item) {
        //     foreach ($item->OrderItemDetails as $detail) {
        //         $sumOfItems++;
        //     }
        // }
        $countOfLoad = 0;
    @endphp


    <table>
        <thead>
            <tr>
                <th width="15%"></th>
                <th width="30%">DETAIL</th>
                <th width="20%">SIZE</th>
                <th width="20%">OPTIONS</th>
                <th width="15%">QTY ({{ count($packingSlip->items) }})</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($packingSlip->items as $item)
                {{-- @foreach ($item->OrderItemDetails as $detail) --}}

                <tr>
                    <td>
                        @if ($item->product_image_url ?? '')
                            <img src="{{ $item->product_image_url ?? '' }}" alt="Product Image"
                                style="width:40px; height:auto;">
                        @endif
                    </td>
                    <td>
                        {{ $item->subProductDetail->product_name ?? '' }}
                    </td>

                    <td>{{ $item->sizeDetail->size_name ?? '-' }}</td>

                    <td>
                        {{ $item->colorDetail->pantone_code ?? '-' }}
                        {{-- @if($item->productDetail->set_individual_name == 1)
                        Name : {{ $item->player_name }}
                        @endif
                        <br>
                        @if($item->productDetail->set_individual_number == 1)
                        Number : {{ $item->player_number }}
                        @endif --}}
                    </td>

                    <td>
                        {{ $item->quantity }} <br>
                        (Item {{ $countOfLoad + 1 }} of {{ count($packingSlip->items) }})
                    </td>
                </tr>
                @php
                    $countOfLoad++;
                @endphp
                {{-- @endforeach --}}
            @endforeach

        </tbody>
    </table>

    <table class="footer-table" width="100%">
        <tr>
            <td width="33%">Dealer Info</td>
        </tr>
    </table>

    {{-- <div class="dealer-info">
        {{ $packingSlip->storeDetails->service_email ?? 'info@encr.co' }}<br>
        {{ $packingSlip->storeDetails->service_phone ?? '+1 888-501-4999' }}<br>
        {{ $packingSlip->storeDetails->service_website ?? 'www.encorecustom.com' }}<br>
    </div> --}}
    <div class="dealer-info">
        {{ $packingSlip->dealer_email }}<br>
        {{ $packingSlip->dealer_phone_number }}<br>
        {{ $packingSlip->dealer_website }}<br>
    </div>

</body>

</html>