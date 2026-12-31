{{--
    Packing slip shown inside the "View Packing Slip" popup (and copied to the print window).
    All styles start with .ps-slip so they only change the slip, not the page behind it.
--}}
@php
    $orderDate = $packingSlip->order_created_at
        ? \Carbon\Carbon::parse($packingSlip->order_created_at)->format('m/d/Y · h:i A')
        : '';
    $itemCount = count($packingSlip->items);
    $countOfLoad = 0;
@endphp

<style>
    .ps-slip { font-family: Helvetica, sans-serif; font-size: 14px; color: #14191D; }
    .ps-slip .ps-print-title { display: none; font-size: 24px; font-weight: 600; margin-bottom: 12px; }
    .ps-slip .ps-section { font-size: 15px; font-weight: 600; margin-bottom: 10px; }
    .ps-slip .ps-grid { display: flex; flex-wrap: wrap; gap: 16px 0; margin-bottom: 22px; }
    .ps-slip .ps-col { flex: 1 1 33.33%; min-width: 230px; padding-right: 16px; }
    .ps-slip .ps-info { display: grid; grid-template-columns: 120px 1fr; row-gap: 8px; column-gap: 8px; }
    .ps-slip .ps-label { color: #14191D; }
    .ps-slip .ps-value { color: #5C656D; }
    .ps-slip table { width: 100%; border-collapse: collapse; margin-bottom: 22px; }
    .ps-slip th { background: #6F6F6F; color: #fff; padding: 12px 10px; font-size: 12px; font-weight: 600; text-transform: uppercase; text-align: left; }
    .ps-slip td { padding: 10px; border-bottom: 1px solid #ECEDEE; vertical-align: middle; }
    .ps-slip .text-end { text-align: right; }
    .ps-slip .ps-img { width: 28px; height: 28px; object-fit: cover; border-radius: 4px; margin-right: 10px; vertical-align: middle; }
    .ps-slip .ps-small { display: block; font-size: 12px; color: #8A9198; }
    /* Phone-only section headers / wrappers (used by the popup on phones; no effect on desktop or print) */
    .ps-slip .ps-m-only { display: none; }
    .ps-slip .ps-m-wrap { display: contents; }
    @media print {
        .ps-slip .ps-print-title { display: block; }
        .ps-slip th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>

<div class="ps-slip">
    {{-- Only shows on the printed page --}}
    <div class="ps-print-title">
        Packing Slip — {{ $packingSlip->customer_first_name }} {{ $packingSlip->customer_last_name }} ({{ $packingSlip->order_id }})
    </div>

    {{-- ===== Customer Information ===== --}}
    <div class="ps-section ps-d-only">Customer Information</div>
    <div class="ps-grid">
        <div class="ps-m-wrap ps-m-sec ps-m-open">
        <div class="ps-m-only ps-m-head">Customer Information</div>
        <div class="ps-col">
            <div class="ps-info">
                <span class="ps-label">Customer Name:</span>
                <span class="ps-value">{{ $packingSlip->customer_first_name }} {{ $packingSlip->customer_last_name }}</span>

                <span class="ps-label">Order Date:</span>
                <span class="ps-value">{{ $orderDate }}</span>

                @if ($packingSlip->customer_phone_number)
                    <span class="ps-label">Phone Number:</span>
                    <span class="ps-value">{{ $packingSlip->customer_phone_number }}</span>
                @endif

                @if ($packingSlip->customer_email)
                    <span class="ps-label">Email Address:</span>
                    <span class="ps-value">{{ $packingSlip->customer_email }}</span>
                @endif
            </div>
        </div>
        <div class="ps-col">
            <div class="ps-info">
                <span class="ps-label">Order ID:</span>
                <span class="ps-value">#{{ sprintf('%04d', $packingSlip->order_id) }}</span>

                <span class="ps-label">Shipping Method:</span>
                <span class="ps-value">{{ $packingSlip->shippingMethodDetail->name ?? 'Pick Up' }}</span>
            </div>
        </div>
        </div>
        <div class="ps-m-wrap ps-m-sec">
        <div class="ps-m-only ps-m-head">Shipping Address</div>
        <div class="ps-col">
            <div class="ps-info">
                <span class="ps-label">Shipping Address:</span>
                <span class="ps-value">
                    {{ $packingSlip->shipping_first_name }} {{ $packingSlip->shipping_last_name }}<br>
                    {{ $packingSlip->shipping_street }}<br>
                    {{ $packingSlip->shipping_city }}, {{ $packingSlip->shipping_state }} {{ $packingSlip->shipping_postal_code }}<br>
                    {{ $packingSlip->shipping_country }}
                </span>
            </div>
        </div>
        </div>
    </div>

    {{-- ===== Billing + Store Information ===== --}}
    <div class="ps-grid">
        <div class="ps-col ps-m-sec">
            <div class="ps-section ps-m-head">Billing Information</div>
            <div class="ps-info">
                <span class="ps-label">Name:</span>
                <span class="ps-value">{{ $packingSlip->billing_first_name }} {{ $packingSlip->billing_last_name }}</span>

                <span class="ps-label">Billing Address:</span>
                <span class="ps-value">
                    {{ $packingSlip->billing_street }}<br>
                    {{ $packingSlip->billing_city }}, {{ $packingSlip->billing_state }} {{ $packingSlip->billing_postal_code }}<br>
                    {{ $packingSlip->billing_country }}
                </span>
            </div>
        </div>
        <div class="ps-col ps-m-sec">
            <div class="ps-section ps-m-head">Store Information</div>
            <div class="ps-value">
                @if ($packingSlip->store_name || $packingSlip->store_code)
                    {{ $packingSlip->store_name }}<br>
                    {{ $packingSlip->store_code ?? '' }}
                @else
                    N/A
                @endif
            </div>
        </div>
        <div class="ps-col"></div>
    </div>

    {{-- ===== Order Items ===== --}}
    <div class="ps-m-sec">
    <div class="ps-section ps-m-head">Order Items</div>
    <table>
        <thead>
            <tr>
                <th style="width: 45%;">Product</th>
                <th>Size</th>
                <th>Color</th>
                <th class="text-end">Quantity ({{ $itemCount }})</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($packingSlip->items as $item)
                <tr>
                    <td>
                        @if ($item->product_image_url ?? '')
                            <img src="{{ $item->product_image_url ?? '' }}" alt="Product Image" class="ps-img">
                        @endif
                        {{ $item->subProductDetail->product_name ?? '' }}
                    </td>
                    <td>{{ $item->sizeDetail->size_name ?? '-' }}</td>
                    <td>{{ $item->colorDetail->pantone_code ?? '-' }}</td>
                    <td class="text-end">
                        {{ $item->quantity }}
                        <span class="ps-small">(Item {{ $countOfLoad + 1 }} of {{ $itemCount }})</span>
                    </td>
                </tr>
                @php $countOfLoad++; @endphp
            @endforeach
        </tbody>
    </table>
    </div>

    {{-- ===== Dealer Information ===== --}}
    <div class="ps-m-sec">
    <div class="ps-section ps-m-head">Dealer Information</div>
    <div class="ps-grid" style="margin-bottom: 0;">
        <div class="ps-col">
            <div class="ps-info">
                <span class="ps-label">Email Address:</span>
                <span class="ps-value">{{ $packingSlip->dealer_email }}</span>
            </div>
        </div>
        <div class="ps-col">
            <div class="ps-info">
                <span class="ps-label">Phone Number:</span>
                <span class="ps-value">{{ $packingSlip->dealer_phone_number }}</span>
            </div>
        </div>
        <div class="ps-col">
            <div class="ps-info">
                <span class="ps-label">Website:</span>
                <span class="ps-value">{{ $packingSlip->dealer_website }}</span>
            </div>
        </div>
    </div>
    </div>
</div>
