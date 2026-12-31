@php
    $totalQty = 0;
    $totalAmount = 0;
    $hasReturnableItems = false;
    if ($order->orderItems) {
        foreach ($order->orderItems as $oiCheck) {
            if (max(0, (int) $oiCheck->quantity - (int) ($oiCheck->returned_quantity ?? 0)) > 0) {
                $hasReturnableItems = true;
                break;
            }
        }
    }
@endphp

<div class="modal-header">
    <h5 class="modal-title" id="orderDetailsModalLabel">Order - #{{ $odHelper->order_number($order->id) }}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body">

    {{-- ===== Order Information ===== --}}
    <div class="od-section od-sec-info">
    <div class="od-title od-sec-head">Order Information <i class="fa-solid fa-chevron-right od-chev"></i></div>
    <div class="row g-3 mb-4 od-sec-body">
        <div class="col-md-4">
            <div class="od-info">
                <span class="od-label">Billing Name:</span>
                <span class="od-value">{{ $order->userDetails->name ?? '' }}</span>

                <span class="od-label">Payment Method:</span>
                <span class="od-value">{{ $order->paymentMethodDetail->name ?? '' }}</span>

                <span class="od-label">Order Date:</span>
                <span class="od-value">{{ $odHelper->order_date($order->created_at, 'm/d/Y · h:i A') }}</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="od-info">
                <span class="od-label">Shipping Method:</span>
                <span class="od-value">{{ $order->shippingMethodDetail->name ?? '' }}</span>

                @if ($order->isShopifyPosOrder())
                    <span class="od-label">Shipping Status:</span>
                    <span class="od-status"><span class="od-pill od-pill-done">Not Required</span></span>
                @elseif ($order->shipping_method_id == 2)
                    <span class="od-label">Shipping Status:</span>
                    <div class="od-ship-wrap">
                        <span class="od-status">
                            @if (isset($order->shippingLabel))
                                @if ($order->shippingLabel->is_shipped == 1)
                                    <span class="od-pill od-pill-done">Shipped</span>
                                @else
                                    <button type="button" class="od-pill od-pill-ready fullfill-label-btn"
                                        data-order-id="{{ $order->shippingLabel->id }}" title="Click to ship this order">
                                        Shipment Ready
                                    </button>
                                @endif
                            @else
                                <span class="od-pill od-pill-muted">Shipment Not Ready</span>
                            @endif
                        </span>
                        <div class="od-ship-links">
                            @if (isset($order->shippingLabel))
                                <a href="{{ route('usps.label.manage', ['id' => $order->shippingLabel->id]) }}" class="od-link">
                                    <i class="fa fa-plus me-1"></i>{{ empty($order->shippingLabel->tracking_number) ? 'Create/Edit Label' : 'Manage Label' }}
                                </a>
                                @if (!empty($order->shippingLabel->label_url))
                                    <a href="{{ $order->shippingLabel->label_url }}" target="_blank" class="od-link">
                                        <i class="fa fa-eye me-1"></i>View Label
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('usps.create_shipment', ['order_id' => $order->id]) }}" class="od-link">
                                    <i class="fa fa-plus me-1"></i>Create Shipment
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="od-info">
                <span class="od-label">Shipping Address:</span>
                <div class="od-value">{!! $odHelper->getOrderAddress($order) !!}</div>
            </div>
        </div>
    </div>
    </div>

    {{-- ===== Order Items ===== --}}
    <div class="od-section od-sec-items">
    <div class="od-title od-sec-head">Order Items <i class="fa-solid fa-chevron-right od-chev"></i></div>
    <div class="overflow-auto od-items-wrap">
        <table class="table od-table od-items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th class="text-end">Quantity</th>
                    <th class="text-end">Total ($)</th>
                </tr>
            </thead>

            <tbody id="pending_orders">
                @foreach ($order->orderItems as $orderItem)
                    @php
                        $totalQty = $totalQty + $orderItem->quantity;
                        $totalAmount = $totalAmount + $orderItem->total_price;
                        if (isset($orderItem->subProductDetail) && $orderItem->subProductDetail->mockup_img_1) {
                            $imageUrl = ec_asset($orderItem->subProductDetail->mockup_img_1);
                        } else {
                            $imageUrl = asset('assets/product_img/test_product.png');
                        }
                    @endphp
                    <tr class="od-row od-item{{ $loop->last ? ' od-item-last' : '' }}">
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ $imageUrl }}" alt="image">
                                <span>
                                    {{ $orderItem->subProductDetail->product_name ?? '' }}
                                    @if (($orderItem->item_type ?? 'original') === 'exchange')
                                        <span class="badge bg-info text-dark ms-1" style="font-size: 10px;">Exchange</span>
                                    @endif
                                    @if ((int) ($orderItem->returned_quantity ?? 0) > 0)
                                        <span class="badge bg-danger ms-1" style="font-size: 10px;">{{ $orderItem->returned_quantity }} Returned</span>
                                    @endif
                                </span>
                            </div>
                        </td>
                        <td>{{ $orderItem->sizeDetail->size_name ?? '' }}</td>
                        <td>{{ $orderItem->colorDetail->pantone_code ?? '' }}</td>
                        <td class="text-end">
                            {{ $orderItem->quantity }}
                            @if ((int) ($orderItem->returned_quantity ?? 0) > 0)
                                <br><small class="text-danger">(Active: {{ $orderItem->returnable_quantity }})</small>
                            @endif
                        </td>
                        <td class="text-end">{{ number_format((float) $orderItem->total_price, 2) }}</td>
                    </tr>
                @endforeach

                <tr class="od-row od-sum-first">
                    <td colspan="2"></td>
                    <td class="text-end">Original Item Total</td>
                    <td class="text-end">{{ $order->items_count }}</td>
                    <td class="text-end">{{ number_format((float) $order->sub_total, 2) }}</td>
                </tr>

                @if ((float) ($order->discount_amount ?? 0) > 0)
                    <tr class="od-sum">
                        <td colspan="4" class="text-end">Discount ($):</td>
                        <td class="text-end">-{{ number_format((float) $order->discount_amount, 2) }}</td>
                    </tr>
                @endif
                @if ((float) ($order->sales_tax ?? 0) > 0)
                    <tr class="od-sum">
                        <td colspan="4" class="text-end">Sales Tax Fee ($):</td>
                        <td class="text-end">{{ number_format((float) $order->sales_tax, 2) }}</td>
                    </tr>
                @endif
                @if ((float) ($order->shipping_fee ?? 0) > 0)
                    <tr class="od-sum">
                        <td colspan="4" class="text-end">Shipping Fee ($):</td>
                        <td class="text-end">{{ number_format((float) $order->shipping_fee, 2) }}</td>
                    </tr>
                @endif
                @if ((float) ($order->other_fee ?? 0) > 0)
                    <tr class="od-sum">
                        <td colspan="4" class="text-end">Other Fee ($):</td>
                        <td class="text-end">{{ number_format((float) $order->other_fee, 2) }}</td>
                    </tr>
                @endif
                <tr class="od-sum od-bold">
                    <td colspan="4" class="text-end">Original Sales Total ($):</td>
                    <td class="text-end">{{ number_format((float) $order->invoice_total, 2) }}</td>
                </tr>

                @if ($order->has_returns)
                    @if ((float) ($order->returned_total ?? 0) > 0)
                        <tr class="od-sum text-danger">
                            <td colspan="4" class="text-end text-danger">Returned Credit ({{ (int) ($order->returned_items_count ?? 0) }} items) ($):</td>
                            <td class="text-end text-danger">-{{ number_format((float) $order->returned_total, 2) }}</td>
                        </tr>
                    @endif
                    @if ((float) ($order->exchange_total ?? 0) > 0)
                        <tr class="od-sum">
                            <td colspan="4" class="text-end text-primary">Exchange Items Added ({{ (int) ($order->exchange_items_count ?? 0) }} items) ($):</td>
                            <td class="text-end text-primary">+{{ number_format((float) $order->exchange_total, 2) }}</td>
                        </tr>
                    @endif
                    @if ((float) ($order->returned_sales_tax ?? 0) > 0 || (float) ($order->exchange_sales_tax ?? 0) > 0)
                        <tr class="od-sum">
                            <td colspan="4" class="text-end" style="color: #92400e;">
                                {{ $order->net_tax_adjustment < 0 ? 'Sales Tax Refunded' : ($order->net_tax_adjustment > 0 ? 'Sales Tax Collected (Exchange)' : 'Sales Tax Adjustment') }}
                                <small class="text-muted">(Net Tax: ${{ number_format((float) $order->net_sales_tax, 2) }})</small> ($):
                            </td>
                            <td class="text-end" style="color: #92400e;">
                                {{ $order->net_tax_adjustment < 0 ? '-' : ($order->net_tax_adjustment > 0 ? '+' : '') }}{{ number_format(abs((float) $order->net_tax_adjustment), 2) }}
                            </td>
                        </tr>
                    @endif
                    @if ((float) ($order->refunded_amount ?? 0) > 0)
                        <tr class="od-sum">
                            <td colspan="4" class="text-end text-danger">Refunded to Customer ($):</td>
                            <td class="text-end text-danger">{{ number_format((float) $order->refunded_amount, 2) }}</td>
                        </tr>
                    @endif
                    @if ((float) ($order->additional_paid_amount ?? 0) > 0)
                        <tr class="od-sum">
                            <td colspan="4" class="text-end text-success">Additional Balance Paid ($):</td>
                            <td class="text-end text-success">+{{ number_format((float) $order->additional_paid_amount, 2) }}</td>
                        </tr>
                    @endif
                    <tr class="od-sum od-bold" style="border-top: 1px solid #14191D;">
                        <td colspan="2"></td>
                        <td class="text-end">Net Order Summary ($):</td>
                        <td class="text-end">{{ $order->net_items_count }} active</td>
                        <td class="text-end">{{ number_format((float) $order->net_invoice_total, 2) }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    </div>

    {{-- ===== Return & Exchange History ===== --}}
    @if ($order->returns && $order->returns->count() > 0)
        <div class="od-title mt-4"><i class="fa fa-undo me-1"></i> Return &amp; Exchange History ({{ $order->returns->count() }})</div>
        <div class="overflow-auto">
            <table class="table od-table">
                <thead>
                    <tr>
                        <th>Return #</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th class="text-end">Return Credit</th>
                        <th class="text-end">Exchange Total</th>
                        <th class="text-end">Tax Adj.</th>
                        <th class="text-end">Settlement</th>
                        <th>Processed By</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->returns as $ret)
                        @php
                            $retNetTax = (float) ($ret->net_tax_amount ?? ((float) ($ret->exchange_tax ?? 0) - (float) ($ret->returned_tax ?? 0)));
                            $statusBadgeMap = [
                                'requested' => 'bg-warning text-dark',
                                'approved' => 'bg-primary',
                                'label_created' => 'bg-info text-dark',
                                'in_transit' => 'bg-info text-dark',
                                'received' => 'bg-secondary',
                                'completed' => 'bg-success',
                                'rejected' => 'bg-danger',
                                'cancelled' => 'bg-dark',
                            ];
                            $retStatusBadge = $statusBadgeMap[$ret->status] ?? 'bg-secondary';
                        @endphp
                        <tr class="od-row">
                            <td>
                                <a href="{{ route('admin.returns.show', $ret->id) }}" class="fw-bold text-decoration-none">
                                    {{ $ret->return_no }}
                                </a>
                                @if (!empty($ret->tracking_number))
                                    <div class="small text-secondary">{{ $ret->tracking_number }}</div>
                                @endif
                            </td>
                            <td>{{ $ret->created_at ? $ret->created_at->format('d M Y, h:i A') : '-' }}</td>
                            <td>
                                <span class="badge {{ $retStatusBadge }}">
                                    {{ \App\Services\OrderReturnService::ONLINE_STATUS_LABELS[$ret->status] ?? ucfirst((string) $ret->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $ret->return_type === 'exchange' ? 'bg-info text-dark' : 'bg-danger' }}">
                                    {{ ucfirst($ret->return_type) }}
                                </span>
                            </td>
                            <td class="text-end">${{ number_format((float) $ret->return_credit_total, 2) }}</td>
                            <td class="text-end">${{ number_format((float) $ret->exchange_total, 2) }}</td>
                            <td class="text-end" style="color: #92400e;">
                                @if (abs($retNetTax) >= 0.01)
                                    {{ $retNetTax < 0 ? '-' : '+' }}${{ number_format(abs($retNetTax), 2) }}
                                @else
                                    $0.00
                                @endif
                            </td>
                            <td class="text-end">
                                @if ((float) $ret->refunded_amount > 0)
                                    <span class="text-danger">Refunded ${{ number_format((float) $ret->refunded_amount, 2) }} ({{ strtoupper($ret->settlement_method ?? 'CASH') }})</span>
                                @elseif ((float) $ret->additional_paid_amount > 0)
                                    <span class="text-success">Paid +${{ number_format((float) $ret->additional_paid_amount + (float) ($ret->processing_fee ?? 0), 2) }} ({{ strtoupper($ret->settlement_method ?? 'CASH') }})</span>
                                @elseif ($ret->status !== 'completed')
                                    <span class="text-muted">Pending</span>
                                @else
                                    <span>Even ($0.00)</span>
                                @endif
                            </td>
                            <td>{{ $ret->processedByUser->name ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- ===== Buttons ===== --}}
    <div class="d-flex justify-content-end gap-2 pt-4 od-footer">
        <button type="button" class="od-btn od-btn-gray" data-bs-dismiss="modal">Cancel</button>
        @if ($hasReturnableItems && ((int) ($order->payment_status ?? 0) === 1 || (float) ($order->paid_amount ?? 0) > 0))
            <a href="{{ route('admin.returns.create', $order->id) }}" class="od-btn od-btn-red">
                <i class="fa fa-rotate-right"></i> Create Return/RMA
            </a>
        @endif
    </div>
</div>
