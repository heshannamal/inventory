<div class="modal_gray_card">
    <div class="row" style="margin: unset;">
        <div class="col-auto">
            <i class="fa-regular fas fa-file-zipper" style="color: white;"></i>
        </div>

        <div class="col-auto">
            <span class="font_12_white">Order #{{ $odHelper->order_number($order->id) }}</span>
            @if($order->shopifyOrderMatch)
                <span class="badge bg-info">POS {{ $order->shopifyOrderMatch->order_number }}</span>
            @endif
        </div>

        {{-- <div class="col-auto ml-auto">
            <span class="font_12_white"><i class="fa-solid fas fa-share" style="color: white;"></i> Share </span>
            <span class="font_12_white"> | </span>
            <span class="font_12_white"><i class="fa-solid fas fa-download" style="color: white;"></i> Download </span>
            <span class="font_12_white"> | </span>
            <span class="font_12_white"><i class="fa-solid fas fa-print" style="color: white;"></i> Print </span>
        </div> --}}
    </div>
</div>

<div style="padding-top: 25px; padding-bottom: 15px;">
    <div class="row" style="margin: unset;">
        <div class="col-lg-4">
            <div class="row" style="margin: unset;">
                <div class="col-md-6 col-sm-4 view-modal-label">
                    <div class="modal_details_1">
                        <span>Billing Name:</span>
                    </div>
                </div>
                <div class="col-md-6 col-sm-8 view-modal-value">
                    <div class="modal_details_2">
                        <span>{{ $order->userDetails->name ?? '' }}</span>
                    </div>
                </div>
            </div>
            <div class="row" style="margin: unset;">
                <div class="col-md-6 col-sm-4 view-modal-label">
                    <div class="modal_details_1">
                        <span>Payment Method:</span>
                    </div>
                </div>
                <div class="col-md-6 col-sm-8 view-modal-value">
                    <div class="modal_details_2">
                        <span>{{ $order->paymentMethodDetail->name ?? '' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="row" style="margin: unset;">
                <div class="col-md-6 col-sm-4 view-modal-label">
                    <div class="modal_details_1">
                        <span>Order Date:</span>
                    </div>
                </div>
                <div class="col-md-6 col-sm-8 view-modal-value">
                    <div class="modal_details_2">
                        <span>{{ $odHelper->order_date($order->created_at, 'd M Y (h:i a)') }}</span>
                    </div>
                </div>
            </div>
            <div class="row" style="margin: unset;">
                <div class="col-md-6 col-sm-4 view-modal-label">
                    <div class="modal_details_1">
                        <span>Shipping Method:</span>
                    </div>
                </div>
                <div class="col-md-6 col-sm-8 view-modal-value">
                    <div class="modal_details_2">
                        <span>{{ $order->shippingMethodDetail->name ?? '' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="row" style="margin: unset;">
                <div class="col-md-6 col-sm-4 view-modal-label">
                    <div class="modal_details_1">
                        <span>Shipping Address: </span>
                    </div>
                </div>
                <div class="col-md-6 col-sm-8 view-modal-value">
                    <div class="modal_details_2">
                        <span>{!! $odHelper->getOrderAddress($order) !!}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@if ($order->shipping_method_id == 2)
    <div class="row" style="margin: unset;">
        <div class="col-md-6 col-sm-12">
            <div class="row" style="margin: unset;">
                <div class="align-items-center col-md-6 col-sm-4 view-modal-label d-flex justify-content-end">
                    <div class="modal_details_1">
                        <span>Shipment Status:</span>
                    </div>
                </div>
                <div class="col-md-6 col-sm-8 view-modal-value">
                    <div class="modal_details_2">
                        @if (isset($order->shippingLabel))
                            @if ($order->shippingLabel->is_shipped == 1)
                                <span class="badge badge-success p-2 rounded-4">Shipped</span>
                            @else
                                <button type="button" class="badge btn btn-warning fullfill-label-btn p-2 rounded-4"
                                    data-order-id="{{ $order->shippingLabel->id }}" title="Click to ship this order">
                                    Shipment Ready
                                </button>
                            @endif
                        @else
                            <span class="badge badge-secondary p-2 rounded-4">Shipment Not Ready</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-sm-12">
            <div class="col-md-auto col-sm-12 text-end">
                <div class="modal_details_2 d-flex justify-content-end gap-2 flex-wrap">
                    @if (isset($order->shippingLabel))
                        <a href="{{ route('usps.label.manage', ['id' => $order->shippingLabel->id]) }}" class="btn btn-primary view-modal-btn" style="font-size: 12px;">
                            <i class="fa fa-tag mr-1"></i>{{ empty($order->shippingLabel->tracking_number) ? 'Create / Edit Label' : 'Manage Label' }}
                        </a>
                        @if (!empty($order->shippingLabel->label_url))
                            <a href="{{ $order->shippingLabel->label_url }}" target="_blank" class="btn btn-secondary view-modal-btn" style="font-size: 12px;">
                                <i class="fa fa-eye mr-1"></i>View Shipping Label
                            </a>
                        @endif
                    @else
                        <a href="{{ route('usps.create_shipment', ['order_id' => $order->id]) }}"
                            class="btn btn-primary view-modal-btn" style="font-size: 12px;">
                            <i class="fa fa-plus mr-1"></i>Create Shipment
                        </a>
                    @endif
                </div>
            </div>
        </div>

    </div>
@endif

<div style="padding: 20px 13px; overflow-x: auto; width: 100%;">
    <table class="table align-items-center" id="" style="min-width: 100%;">
        <thead style="background-color: #717070;">
            <th scope="col" class="modal_table_header_text"></th>
            <th scope="col" class="modal_table_header_text">Product</th>
            <th scope="col" class="modal_table_header_text">Color</th>
            <th scope="col" class="modal_table_header_text" style="text-align: right;">Size</th>
            <th scope="col" class="modal_table_header_text" style="text-align: right;">QTY</th>
            <th scope="col" class="modal_table_header_text" style="text-align: right;">Paid ($)</th>
        </thead>

        <tbody id="pending_orders">
            @php
                $totalQty = 0;
                $totalAmount = 0;
            @endphp
            @foreach ($order->orderItems as $orderItem)
                @php
                    $totalQty = $totalQty + $orderItem->quantity;
                    $totalAmount = $totalAmount + $orderItem->total_price;
                @endphp
                <tr style="border-bottom: 1px solid #DEDEDE;">
                    <td scope="col" class="table_body_text_2">
                        @php
                            if (isset($orderItem->subProductDetail) && $orderItem->subProductDetail->mockup_img_1) {
                                $imageUrl = ec_asset($orderItem->subProductDetail->mockup_img_1);
                            } else {
                                $imageUrl = asset('assets/product_img/test_product.png');
                            }
                        @endphp
                        <img src="{{ $imageUrl }}" alt="image"
                            style="object-fit: cover; border-radius: 8px; width: 40px; height: 40px;">
                    </td>
                    <td scope="col" class="table_body_text_2">
                        {{ $orderItem->subProductDetail->product_name ?? '' }}
                        @if(($orderItem->item_type ?? 'original') === 'exchange')
                            <span class="badge bg-info text-dark ms-1" style="font-size:10px;">Exchange</span>
                        @endif
                        @if((int) ($orderItem->returned_quantity ?? 0) > 0)
                            <span class="badge bg-danger ms-1" style="font-size:10px;">{{ $orderItem->returned_quantity }} Returned</span>
                        @endif
                    </td>
                    <td scope="col" class="table_body_text_2">{{ $orderItem->colorDetail->pantone_code ?? '' }}</td>
                    <td scope="col" class="table_body_text_2" style="text-align: right;">
                        {{ $orderItem->sizeDetail->size_name ?? '' }}
                    </td>
                    <td scope="col" class="table_body_text_2" style="text-align: right;">
                        {{ $orderItem->quantity }}
                        @if((int) ($orderItem->returned_quantity ?? 0) > 0)
                            <br><small class="text-danger">(Active: {{ $orderItem->returnable_quantity }})</small>
                        @endif
                    </td>
                    <td scope="col" class="table_body_text_2" style="text-align: right;">{{ number_format((float) $orderItem->total_price, 2) }}</td>
                </tr>
            @endforeach
            <tr style="border-bottom: 1px solid #DEDEDE;">
                <td scope="col" class="table_body_text_2" colspan="3"></td>
                <td scope="col" class="table_body_text_2" style="text-align: right;"><strong>Original Items Total</strong></td>
                <td scope="col" class="table_body_text_2" style="text-align: right;"><strong>{{ $order->items_count }}</strong></td>
                <td scope="col" class="table_body_text_2" style="text-align: right;">
                    <strong>${{ number_format((float) $order->sub_total, 2) }}</strong>
                </td>
            </tr>
            @if((float) ($order->discount_amount ?? 0) > 0)
                <tr style="border-bottom: 1px solid #DEDEDE;">
                    <td colspan="4"></td>
                    <td class="table_body_text_2" style="text-align: right;">Discount</td>
                    <td class="table_body_text_2" style="text-align: right;">-${{ number_format((float) $order->discount_amount, 2) }}</td>
                </tr>
            @endif
            @if((float) ($order->sales_tax ?? 0) > 0)
                <tr style="border-bottom: 1px solid #DEDEDE;">
                    <td colspan="4"></td>
                    <td class="table_body_text_2" style="text-align: right;">Sales Tax</td>
                    <td class="table_body_text_2" style="text-align: right;">+${{ number_format((float) $order->sales_tax, 2) }}</td>
                </tr>
            @endif
            @if((float) ($order->shipping_fee ?? 0) > 0)
                <tr style="border-bottom: 1px solid #DEDEDE;">
                    <td colspan="4"></td>
                    <td class="table_body_text_2" style="text-align: right;">Shipping Fee</td>
                    <td class="table_body_text_2" style="text-align: right;">+${{ number_format((float) $order->shipping_fee, 2) }}</td>
                </tr>
            @endif
            @if((float) ($order->other_fee ?? 0) > 0)
                <tr style="border-bottom: 1px solid #DEDEDE;">
                    <td colspan="4"></td>
                    <td class="table_body_text_2" style="text-align: right;">Other Fee</td>
                    <td class="table_body_text_2" style="text-align: right;">+${{ number_format((float) $order->other_fee, 2) }}</td>
                </tr>
            @endif
            <tr style="border-bottom: 1px solid #DEDEDE; background: #f8f9fa;">
                <td colspan="4"></td>
                <td class="table_body_text_2" style="text-align: right;"><strong>Original Sale Total</strong></td>
                <td class="table_body_text_2" style="text-align: right;"><strong>${{ number_format((float) $order->invoice_total, 2) }}</strong></td>
            </tr>

            @if($order->has_returns)
                @if((float) ($order->returned_total ?? 0) > 0)
                    <tr style="border-bottom: 1px solid #DEDEDE;">
                        <td colspan="4"></td>
                        <td class="table_body_text_2 text-danger" style="text-align: right;">Returned Credit ({{ (int) ($order->returned_items_count ?? 0) }} items)</td>
                        <td class="table_body_text_2 text-danger" style="text-align: right;">-${{ number_format((float) $order->returned_total, 2) }}</td>
                    </tr>
                @endif
                @if((float) ($order->exchange_total ?? 0) > 0)
                    <tr style="border-bottom: 1px solid #DEDEDE;">
                        <td colspan="4"></td>
                        <td class="table_body_text_2 text-primary" style="text-align: right;">Exchange Items Added ({{ (int) ($order->exchange_items_count ?? 0) }} items)</td>
                        <td class="table_body_text_2 text-primary" style="text-align: right;">+${{ number_format((float) $order->exchange_total, 2) }}</td>
                    </tr>
                @endif
                @if((float) ($order->returned_sales_tax ?? 0) > 0 || (float) ($order->exchange_sales_tax ?? 0) > 0)
                    <tr style="border-bottom: 1px solid #DEDEDE;">
                        <td colspan="4"></td>
                        <td class="table_body_text_2" style="text-align: right; color:#92400e;">
                            {{ $order->net_tax_adjustment < 0 ? 'Sales Tax Refunded' : ($order->net_tax_adjustment > 0 ? 'Sales Tax Collected (Exchange)' : 'Sales Tax Adjustment') }}
                            <small class="text-muted">(Net Tax: ${{ number_format((float) $order->net_sales_tax, 2) }})</small>
                        </td>
                        <td class="table_body_text_2" style="text-align: right; color:#92400e;">
                            {{ $order->net_tax_adjustment < 0 ? '-' : ($order->net_tax_adjustment > 0 ? '+' : '') }}${{ number_format(abs((float) $order->net_tax_adjustment), 2) }}
                        </td>
                    </tr>
                @endif
                @if((float) ($order->refunded_amount ?? 0) > 0)
                    <tr style="border-bottom: 1px solid #DEDEDE;">
                        <td colspan="4"></td>
                        <td class="table_body_text_2 text-danger" style="text-align: right;">Refunded to Customer</td>
                        <td class="table_body_text_2 text-danger" style="text-align: right;">${{ number_format((float) $order->refunded_amount, 2) }}</td>
                    </tr>
                @endif
                @if((float) ($order->additional_paid_amount ?? 0) > 0)
                    <tr style="border-bottom: 1px solid #DEDEDE;">
                        <td colspan="4"></td>
                        <td class="table_body_text_2 text-success" style="text-align: right;">Additional Balance Paid</td>
                        <td class="table_body_text_2 text-success" style="text-align: right;">+${{ number_format((float) $order->additional_paid_amount, 2) }}</td>
                    </tr>
                @endif
                <tr style="border-bottom: 2px solid #212529; background: #eef2f7;">
                    <td colspan="3"></td>
                    <td class="table_body_text_2" style="text-align: right;"><strong>Net Order Summary</strong></td>
                    <td class="table_body_text_2" style="text-align: right;"><strong>{{ $order->net_items_count }} active</strong></td>
                    <td class="table_body_text_2" style="text-align: right;"><strong>${{ number_format((float) $order->net_invoice_total, 2) }}</strong></td>
                </tr>
            @endif

        </tbody>

    </table>

    @if($order->returns && $order->returns->count() > 0)
        <div class="mt-3 pt-3 border-top">
            <h6 style="font-weight:700; font-size:13px; color:#1e293b; margin-bottom:10px;">
                <i class="fa fa-undo me-1"></i> Return &amp; Exchange History ({{ $order->returns->count() }})
            </h6>
            <table class="table table-sm table-bordered mb-0" style="font-size:12px;">
                <thead style="background:#f1f5f9;">
                    <tr>
                        <th>Return #</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th style="text-align:right;">Return Credit</th>
                        <th style="text-align:right;">Exchange Total</th>
                        <th style="text-align:right;">Tax Adj.</th>
                        <th style="text-align:right;">Settlement</th>
                        <th>Processed By</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->returns as $ret)
                        @php
                            $retNetTax = (float) ($ret->net_tax_amount ?? ((float) ($ret->exchange_tax ?? 0) - (float) ($ret->returned_tax ?? 0)));
                        @endphp
                        <tr>
                            <td><strong>{{ $ret->return_no }}</strong></td>
                            <td>{{ $ret->created_at ? $ret->created_at->format('d M Y, h:i A') : '-' }}</td>
                            <td>
                                <span class="badge {{ $ret->return_type === 'exchange' ? 'bg-info text-dark' : 'bg-danger' }}">
                                    {{ ucfirst($ret->return_type) }}
                                </span>
                            </td>
                            <td style="text-align:right;">${{ number_format((float) $ret->return_credit_total, 2) }}</td>
                            <td style="text-align:right;">${{ number_format((float) $ret->exchange_total, 2) }}</td>
                            <td style="text-align:right; color:#92400e;">
                                @if(abs($retNetTax) >= 0.01)
                                    {{ $retNetTax < 0 ? '-' : '+' }}${{ number_format(abs($retNetTax), 2) }}
                                @else
                                    $0.00
                                @endif
                            </td>
                            <td style="text-align:right;">
                                @if((float) $ret->refunded_amount > 0)
                                    <span class="text-danger">Refunded ${{ number_format((float) $ret->refunded_amount, 2) }} ({{ strtoupper($ret->settlement_method ?? 'CASH') }})</span>
                                @elseif((float) $ret->additional_paid_amount > 0)
                                    <span class="text-success">Paid +${{ number_format((float) $ret->additional_paid_amount + (float) ($ret->processing_fee ?? 0), 2) }} ({{ strtoupper($ret->settlement_method ?? 'CASH') }})</span>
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
</div>