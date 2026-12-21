@extends('layouts.pos.app')

@section('posContent')

<style>
    .search_section_hide {
        display: none;
    }

    .return_workspace_wrap {
        padding: 16px 0 40px;
    }

    .return_header_card {
        background: #fff;
        border-radius: 14px;
        padding: 18px 22px;
        margin-top: 16px;
        margin-bottom: 18px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
    }

    .return_back_btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #1e293b;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }

    .return_back_btn:hover {
        background: #e2e8f0;
        color: #0f172a;
        text-decoration: none;
    }

    .return_card {
        background: #fff;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 18px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        border: 1px solid #f0f0f0;
    }

    .return_card_title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .return_item_row {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 12px;
        transition: border-color 0.15s, background-color 0.15s;
    }

    .return_item_row.is-selected {
        border-color: #212529;
        background: #fafafa;
    }

    .return_item_row.is-disabled {
        opacity: 0.6;
        background: #f8fafc;
    }

    .return_item_top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .return_item_checkbox {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        accent-color: #212529;
        cursor: pointer;
        flex-shrink: 0;
    }

    .return_controls_grid {
        display: grid;
        grid-template-columns: 120px 1fr 1fr;
        gap: 10px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px dashed #e5e7eb;
    }

    @media (max-width: 768px) {
        .return_controls_grid {
            grid-template-columns: 1fr;
        }
    }

    .qty_stepper {
        display: inline-flex;
        align-items: center;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        height: 36px;
    }

    .qty_stepper button {
        border: none;
        background: #f8fafc;
        width: 34px;
        height: 100%;
        font-weight: 600;
        cursor: pointer;
        color: #1e293b;
    }

    .qty_stepper button:hover {
        background: #e2e8f0;
    }

    .qty_stepper input {
        width: 44px;
        border: none;
        text-align: center;
        font-weight: 600;
        font-size: 14px;
        outline: none;
    }

    .return_select {
        width: 100%;
        height: 36px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0 10px;
        font-size: 13px;
        background: #fff;
        color: #1e293b;
    }

    .mode_tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 16px;
    }

    .mode_tab_btn {
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 10px;
        padding: 12px 14px;
        text-align: left;
        cursor: pointer;
        transition: 0.2s;
    }

    .mode_tab_btn:hover {
        border-color: #94a3b8;
    }

    .mode_tab_btn.active {
        border-color: #212529;
        background: #212529;
        color: #fff;
    }

    .mode_tab_btn .mode_sub {
        font-size: 11px;
        opacity: 0.78;
        display: block;
        margin-top: 2px;
    }

    .exchange_search_row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 14px;
    }

    @media (max-width: 768px) {
        .exchange_search_row {
            grid-template-columns: 1fr;
        }
    }

    .exchange_input {
        width: 100%;
        height: 40px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        padding: 0 12px 0 36px;
        font-size: 13px;
        outline: none;
    }

    .exchange_input:focus {
        border-color: #212529;
    }

    .exchange_input_wrap {
        position: relative;
    }

    .exchange_input_wrap i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 14px;
    }

    .exchange_catalog_grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        max-height: 360px;
        overflow-y: auto;
        padding-right: 4px;
    }

    @media (max-width: 1200px) {
        .exchange_catalog_grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .ex_prod_card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        cursor: pointer;
        transition: 0.2s;
        display: flex;
        flex-direction: column;
    }

    .ex_prod_card:hover {
        border-color: #212529;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }

    .ex_prod_img {
        width: 100%;
        height: 110px;
        object-fit: cover;
        background: #f8fafc;
    }

    .ex_prod_body {
        padding: 10px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .ex_prod_name {
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 32px;
    }

    .exchange_cart_item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 8px;
    }

    .settlement_sticky {
        position: sticky;
        top: 18px;
    }

    .summary_line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: #475569;
        margin-bottom: 8px;
    }

    .summary_line strong {
        color: #0f172a;
    }

    .net_banner {
        border-radius: 12px;
        padding: 14px 16px;
        margin: 14px 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .net_banner_refund {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .net_banner_collect {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e40af;
    }

    .net_banner_even {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .method_pills {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 12px;
    }

    .method_pill {
        border: 1.5px solid #d1d5db;
        border-radius: 9px;
        padding: 10px;
        text-align: center;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        background: #fff;
        color: #334155;
        transition: 0.15s;
    }

    .method_pill.active {
        border-color: #212529;
        background: #212529;
        color: #fff;
    }

    .complete_return_btn {
        width: 100%;
        border: none;
        border-radius: 10px;
        padding: 13px 16px;
        font-size: 15px;
        font-weight: 600;
        color: #fff;
        background: #b34646;
        cursor: pointer;
        transition: 0.2s;
    }

    .complete_return_btn:hover:not(:disabled) {
        background: #963636;
        box-shadow: 0 6px 18px rgba(179, 70, 70, 0.28);
    }

    .complete_return_btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .complete_return_btn.mode-collect {
        background: #198754;
    }

    .complete_return_btn.mode-collect:hover:not(:disabled) {
        background: #157347;
        box-shadow: 0 6px 18px rgba(25, 135, 84, 0.28);
    }

    .complete_return_btn.mode-even {
        background: #212529;
    }

    /* Variant modal */
    .variant_modal_overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.6);
        z-index: 100001;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .variant_modal_box {
        background: #fff;
        border-radius: 16px;
        width: 440px;
        max-width: 100%;
        padding: 22px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
    }

    .var_pill {
        padding: 6px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        background: #fff;
        transition: 0.15s;
    }

    .var_pill.active {
        background: #212529;
        color: #fff;
        border-color: #212529;
    }

    .color_swatch_pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        cursor: pointer;
        font-size: 12px;
        background: #fff;
    }

    .color_swatch_pill.active {
        border-color: #212529;
        background: #f1f5f9;
        font-weight: 600;
    }

    .badge_soft {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
    }
</style>

<div class="row" style="margin: unset;">
    <div class="col-lg-12 padding_unset">

        <div class="top_nav_bar">
            @include('layouts.pos.navbar.topbar')
        </div>

        <div class="return_workspace_wrap">

            @if(!$isShopOpen)
                <div class="alert alert-danger d-flex align-items-center justify-content-between" style="border-radius:12px;">
                    <div>
                        <i class="fa-solid fa-lock me-2"></i>
                        <strong>POS Shop is currently closed.</strong> You must open today's daily balance before completing a return or exchange.
                    </div>
                    <button type="button" class="btn btn-sm btn-dark" onclick="openShopModal()">Open Shop</button>
                </div>
            @endif

            <!-- HEADER -->
            <div class="return_header_card">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <a href="{{ route('posOrder') }}" class="return_back_btn">
                        <i class="fa-solid fa-arrow-left"></i> Back to Orders
                    </a>
                    <div>
                        <div style="font-size:20px; font-weight:600; color:#0f172a;">
                            Return &amp; Exchange &mdash; Order #{{ $order->id }}
                        </div>
                        <div style="font-size:12px; color:#64748b;">
                            Date: {{ $order->created_at->format('m-d-Y h:i A') }}
                            &bull; Original Payment: <strong class="text-uppercase">{{ $order->payment_method ?? 'N/A' }}</strong>
                            &bull; Original Sale Total: <strong>${{ number_format((float) $order->invoice_total, 2) }}</strong>
                            @if($order->has_returns)
                                &bull; Current Net Total: <strong style="color:#0f172a;">${{ number_format((float) $order->net_invoice_total, 2) }}</strong>
                            @endif
                            @if($effectiveTaxRate > 0)
                                &bull; Tax Rate: <strong>{{ number_format((float) $effectiveTaxRate, 2) }}%</strong>
                                &bull; Remaining Tax: <strong>${{ number_format((float) $order->net_sales_tax, 2) }}</strong>
                            @endif
                        </div>
                    </div>
                </div>
                <div>
                    @if($order->return_status && $order->return_status !== 'none')
                        <span class="badge_soft" style="background:#fef3c7; color:#92400e;">
                            Status: {{ ucfirst($order->return_status) }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="row g-3">
                <!-- LEFT COLUMN: RETURN ITEMS + EXCHANGE BROWSER -->
                <div class="col-lg-8">

                    <!-- 1. RETURN ITEMS SELECTION -->
                    <div class="return_card">
                        <div class="return_card_title">
                            <span>
                                <i class="fa-solid fa-rotate-left me-1" style="color:#b34646;"></i>
                                1. Select Items to Return
                            </span>
                            <span style="font-size:12px; font-weight:500; color:#64748b;" id="returnItemsSelectedBadge">
                                0 item(s) selected
                            </span>
                        </div>

                        <div id="returnItemsList">
                            @foreach($order->orderItems as $item)
                                @php
                                    $returnedQty = (int) ($item->returned_quantity ?? 0);
                                    $returnableQty = max(0, (int) $item->quantity - $returnedQty);
                                    $isPreselected = $returnableQty > 0 && (
                                        in_array($item->id, $preselectedIds, true)
                                        || (empty($preselectedIds) && $order->orderItems->count() === 1)
                                    );
                                @endphp

                                <div class="return_item_row {{ $isPreselected ? 'is-selected' : '' }} {{ $returnableQty <= 0 ? 'is-disabled' : '' }}"
                                     data-order-item-id="{{ $item->id }}"
                                     data-unit-price="{{ (float) $item->unit_price }}"
                                     data-max-qty="{{ $returnableQty }}">

                                    <div class="return_item_top">
                                        <div class="d-flex align-items-start gap-2" style="flex:1; min-width:0;">
                                            <input type="checkbox"
                                                   class="return_item_checkbox js-return-check"
                                                   value="{{ $item->id }}"
                                                   {{ $isPreselected ? 'checked' : '' }}
                                                   {{ $returnableQty <= 0 ? 'disabled' : '' }}>
                                            <div style="flex:1; min-width:0;">
                                                <div style="font-weight:600; font-size:14px; color:#1e293b;">
                                                    {{ $item->subProduct?->product_name ?? 'N/A' }}
                                                    @if(($item->item_type ?? 'original') === 'exchange')
                                                        <span class="badge_soft ms-1" style="background:#dbeafe; color:#1d4ed8;">Exchange Item</span>
                                                    @endif
                                                </div>
                                                <div style="font-size:12px; color:#64748b; margin-top:2px; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                                    <span>Unit Price: <strong>${{ number_format((float) $item->unit_price, 2) }}</strong></span>
                                                    <span>&bull; Purchased: <strong>{{ $item->quantity }}</strong></span>
                                                    @if($returnedQty > 0)
                                                        <span style="color:#b91c1c;">&bull; Already Returned: <strong>{{ $returnedQty }}</strong></span>
                                                    @endif
                                                    <span>&bull; Size: <strong>{{ $item->sizeDetail?->size_name ?? '-' }}</strong></span>
                                                    @if($item->colorDetail && $item->colorDetail->hex)
                                                        <span class="d-inline-flex align-items-center gap-1">
                                                            &bull; Color:
                                                            <span style="width:14px; height:12px; display:inline-block; border-radius:3px; border:1px solid #cbd5e1; background:#{{ $item->colorDetail->hex }};"></span>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="text-end">
                                            @if($returnableQty > 0)
                                                <div style="font-size:11px; color:#64748b;">Est. Refund</div>
                                                <strong class="js-line-credit" style="font-size:15px; color:#15803d;">$0.00</strong>
                                            @else
                                                <span class="badge_soft" style="background:#fee2e2; color:#991b1b;">Fully Returned</span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($returnableQty > 0)
                                        <div class="return_controls_grid js-return-controls" style="{{ $isPreselected ? '' : 'display:none;' }}">
                                            <div>
                                                <label style="font-size:11px; font-weight:600; color:#64748b; display:block; margin-bottom:4px;">
                                                    Return Qty (Max {{ $returnableQty }})
                                                </label>
                                                <div class="qty_stepper">
                                                    <button type="button" class="js-ret-qty-dec">&minus;</button>
                                                    <input type="number"
                                                           class="js-ret-qty-input"
                                                           value="{{ $returnableQty }}"
                                                           min="1"
                                                           max="{{ $returnableQty }}">
                                                    <button type="button" class="js-ret-qty-inc">+</button>
                                                </div>
                                            </div>

                                            <div>
                                                <label style="font-size:11px; font-weight:600; color:#64748b; display:block; margin-bottom:4px;">
                                                    Return Reason
                                                </label>
                                                <select class="return_select js-ret-reason">
                                                    @foreach($reasons as $key => $label)
                                                        <option value="{{ $key }}">{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div>
                                                <label style="font-size:11px; font-weight:600; color:#64748b; display:block; margin-bottom:4px;">
                                                    Condition &amp; Stock Action
                                                </label>
                                                <select class="return_select js-ret-condition">
                                                    @foreach($conditions as $key => $label)
                                                        <option value="{{ $key }}">{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    @endif

                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2. RESOLUTION MODE: REFUND ONLY OR EXCHANGE / BUY NEW PRODUCTS -->
                    <div class="return_card">
                        <div class="return_card_title">
                            <span>
                                <i class="fa-solid fa-arrows-rotate me-1" style="color:#0d6efd;"></i>
                                2. Refund or Exchange for New Products
                            </span>
                        </div>

                        <div class="mode_tabs">
                            <button type="button" class="mode_tab_btn active" id="modeRefundBtn" data-mode="refund">
                                <div style="font-weight:600; font-size:14px;">
                                    <i class="fa-solid fa-money-bill-wave me-1"></i> Direct Refund Only
                                </div>
                                <span class="mode_sub">Give cash or card refund back for returned items</span>
                            </button>

                            <button type="button" class="mode_tab_btn" id="modeExchangeBtn" data-mode="exchange">
                                <div style="font-weight:600; font-size:14px;">
                                    <i class="fa-solid fa-bag-shopping me-1"></i> Exchange / Buy New Items
                                </div>
                                <span class="mode_sub">Apply return credit toward new products &amp; settle difference</span>
                            </button>
                        </div>

                        <div id="exchangeSection" style="display:none;">
                            <div class="exchange_search_row">
                                <div class="exchange_input_wrap">
                                    <i class="fa-solid fa-barcode"></i>
                                    <input type="text"
                                           id="exchangeBarcodeInput"
                                           class="exchange_input"
                                           placeholder="Scan barcode &amp; press Enter..."
                                           autocomplete="off">
                                </div>

                                <div class="exchange_input_wrap">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input type="text"
                                           id="exchangeProductSearch"
                                           class="exchange_input"
                                           placeholder="Search POS products by name or code..."
                                           autocomplete="off">
                                </div>
                            </div>

                            <!-- SELECTED EXCHANGE ITEMS CART -->
                            <div id="exchangeCartWrap" style="display:none; margin-bottom:16px;">
                                <div style="font-size:13px; font-weight:600; color:#1e293b; margin-bottom:8px;">
                                    Replacement / Newly Bought Items (<span id="exchangeCartCount">0</span>)
                                </div>
                                <div id="exchangeCartItems"></div>
                            </div>

                            <!-- CATALOG GRID -->
                            <div style="font-size:12px; font-weight:600; color:#64748b; margin-bottom:8px;">
                                Available POS Inventory (click a product to choose size / color)
                            </div>
                            <div class="exchange_catalog_grid" id="exchangeCatalogGrid"></div>
                        </div>

                        <div id="refundOnlyHint" style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:10px; padding:12px 14px; font-size:13px; color:#475569;">
                            <i class="fa-solid fa-circle-info me-1 text-secondary"></i>
                            Customer will receive a direct refund for the selected returned items. Switch to <strong>Exchange / Buy New Items</strong> above if they want to pick replacement products.
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: LIVE SETTLEMENT PANEL -->
                <div class="col-lg-4">
                    <div class="return_card settlement_sticky">
                        <div class="return_card_title">
                            <span>
                                <i class="fa-solid fa-calculator me-1"></i>
                                Settlement Summary
                            </span>
                        </div>

                        <!-- RETURN CREDIT BREAKDOWN -->
                        <div style="background:#f8fafc; border-radius:10px; padding:12px 14px; margin-bottom:12px;">
                            <div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase; margin-bottom:8px;">
                                Return Credit
                            </div>
                            <div class="summary_line">
                                <span>Returned Items Subtotal</span>
                                <strong id="sumReturnedSub">$0.00</strong>
                            </div>
                            <div class="summary_line" id="rowReturnedDiscount" style="display:none;">
                                <span>Pro-rated Order Discount</span>
                                <strong style="color:#b91c1c;" id="sumReturnedDiscount">-$0.00</strong>
                            </div>
                            <div class="summary_line" id="rowReturnedTax" style="display:none;">
                                <span id="labelReturnedTax">Proportional Sales Tax</span>
                                <strong id="sumReturnedTax">+$0.00</strong>
                            </div>
                            <hr style="margin:8px 0;">
                            <div class="summary_line mb-0" style="font-size:14px;">
                                <span style="font-weight:600; color:#0f172a;">Total Return Credit</span>
                                <strong style="color:#15803d; font-size:16px;" id="sumReturnCredit">$0.00</strong>
                            </div>
                        </div>

                        <!-- EXCHANGE TOTAL BREAKDOWN -->
                        <div id="sumExchangeBox" style="display:none; background:#f8fafc; border-radius:10px; padding:12px 14px; margin-bottom:12px;">
                            <div style="font-size:12px; font-weight:600; color:#64748b; text-transform:uppercase; margin-bottom:8px;">
                                Newly Bought Items
                            </div>
                            <div class="summary_line">
                                <span>New Items Subtotal</span>
                                <strong id="sumExchangeSub">$0.00</strong>
                            </div>
                            <div class="summary_line" id="rowExchangeTax" style="display:none;">
                                <span>New Items Sales Tax (<span id="sumExchangeTaxRate">0</span>%)</span>
                                <strong id="sumExchangeTax">+$0.00</strong>
                            </div>
                            <hr style="margin:8px 0;">
                            <div class="summary_line mb-0" style="font-size:14px;">
                                <span style="font-weight:600; color:#0f172a;">New Items Total</span>
                                <strong style="color:#1e40af; font-size:16px;" id="sumExchangeTotal">$0.00</strong>
                            </div>
                        </div>

                        <!-- EXPLICIT SALES TAX SETTLEMENT CALLOUT -->
                        <div id="taxSettlementBox" style="display:none; background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:10px 13px; margin-bottom:12px; font-size:12px;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span style="font-weight:600; color:#92400e;" id="taxSettlementTitle">Sales Tax Settlement</span>
                                <strong id="taxSettlementAmount" style="font-size:14px; color:#92400e;">$0.00</strong>
                            </div>
                            <div id="taxSettlementSub" style="font-size:11px; color:#78350f; margin-top:3px;"></div>
                        </div>

                        <!-- NET SETTLEMENT BANNER -->
                        <div id="netSettlementBanner" class="net_banner net_banner_refund">
                            <div>
                                <div style="font-size:11px; font-weight:600; text-transform:uppercase;" id="netBannerLabel">
                                    Refund Due to Customer
                                </div>
                                <div style="font-size:11px; opacity:0.85;" id="netBannerSub">
                                    Select items to calculate
                                </div>
                            </div>
                            <div style="font-size:22px; font-weight:600;" id="netBannerAmount">$0.00</div>
                        </div>

                        <!-- SETTLEMENT METHOD CONTROLS -->
                        <div id="settlementControlsWrap">
                            <label style="font-size:12px; font-weight:600; color:#334155; display:block; margin-bottom:6px;" id="settlementMethodLabel">
                                Refund Method
                            </label>
                            <div class="method_pills">
                                <button type="button" class="method_pill active" data-method="cash" id="methodCashBtn">
                                    <i class="fa-solid fa-money-bill me-1"></i> Cash
                                </button>
                                <button type="button" class="method_pill" data-method="card" id="methodCardBtn">
                                    <i class="fa-solid fa-credit-card me-1"></i> Card
                                </button>
                            </div>

                            <!-- CASH COLLECT FIELDS (only when net > 0 and cash) -->
                            <div id="cashCollectFields" style="display:none; margin-bottom:12px;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label style="font-size:12px; font-weight:600; color:#475569; margin:0;">Cash Tendered ($)</label>
                                    <button type="button" id="fillExactCashBtn" style="border:none; background:none; color:#0d6efd; font-size:12px; font-weight:600; cursor:pointer; padding:0;">
                                        Exact Amount
                                    </button>
                                </div>
                                <input type="number" step="0.01" min="0" id="customerCashInput" class="form-control mb-2" placeholder="Enter cash received">
                                <div class="summary_line mb-0" style="background:#f1f5f9; padding:8px 10px; border-radius:8px;">
                                    <span>Change to Return</span>
                                    <strong id="cashChangeDisplay">$0.00</strong>
                                </div>
                            </div>

                            <!-- CARD FIELDS -->
                            <div id="cardFields" style="display:none; margin-bottom:12px;">
                                <div id="cardFeeNotice" style="display:none; background:#fffbeb; border:1px solid #fde68a; color:#92400e; border-radius:8px; padding:8px 10px; font-size:12px; margin-bottom:10px;">
                                    3% Card Processing Fee: <strong id="cardFeeAmount">$0.00</strong>
                                    &bull; Total Card Charge: <strong id="cardTotalWithFee">$0.00</strong>
                                </div>
                                <div class="row g-2">
                                    <div class="col-7">
                                        <label style="font-size:11px; font-weight:600; color:#475569;">Card Type</label>
                                        <select id="cardTypeInput" class="return_select">
                                            <option value="">Select Card</option>
                                            <option value="Visa" {{ $order->card_type === 'Visa' ? 'selected' : '' }}>Visa</option>
                                            <option value="Master" {{ $order->card_type === 'Master' ? 'selected' : '' }}>Master</option>
                                            <option value="American Express" {{ $order->card_type === 'American Express' ? 'selected' : '' }}>American Express</option>
                                        </select>
                                    </div>
                                    <div class="col-5">
                                        <label style="font-size:11px; font-weight:600; color:#475569;">Last 4 Digits</label>
                                        <input type="text"
                                               id="cardLastFourInput"
                                               maxlength="4"
                                               class="form-control"
                                               style="height:36px;"
                                               value="{{ $order->card_last_four ?? '' }}"
                                               placeholder="1234">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- NOTES -->
                        <div class="mb-3">
                            <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:4px;">
                                Return / Exchange Notes (Optional)
                            </label>
                            <textarea id="returnNotesInput"
                                      rows="2"
                                      class="form-control"
                                      style="font-size:13px;"
                                      placeholder="Optional note for this return or exchange..."></textarea>
                        </div>

                        <!-- SUBMIT -->
                        <button type="button"
                                id="completeReturnBtn"
                                class="complete_return_btn"
                                {{ !$isShopOpen ? 'disabled' : '' }}>
                            <i class="fa-solid fa-check-circle me-1"></i>
                            <span id="completeReturnBtnText">Complete Return &amp; Refund</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- VARIANT PICKER MODAL -->
<div class="variant_modal_overlay" id="variantModal">
    <div class="variant_modal_box">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0" style="font-size:16px; font-weight:600;" id="varModalTitle">Select Variant</h5>
            <button type="button" id="closeVariantModal" style="border:none; background:#f1f5f9; width:30px; height:30px; border-radius:50%; cursor:pointer;">&times;</button>
        </div>

        <div class="mb-3">
            <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:6px;">Size</label>
            <div id="varSizesContainer" class="d-flex flex-wrap gap-2"></div>
        </div>

        <div class="mb-3" id="varColorsWrap" style="display:none;">
            <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:6px;">Color</label>
            <div id="varColorsContainer" class="d-flex flex-wrap gap-2"></div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3 p-2" style="background:#f8fafc; border-radius:8px;">
            <div>
                <div style="font-size:11px; color:#64748b;">Selected Variant</div>
                <strong id="varSelectedMeta" style="font-size:13px;">Choose a size</strong>
            </div>
            <div class="qty_stepper">
                <button type="button" id="varQtyDec">&minus;</button>
                <input type="number" id="varQtyInput" value="1" min="1">
                <button type="button" id="varQtyInc">+</button>
            </div>
        </div>

        <button type="button" id="confirmAddExchangeItemBtn" class="btn btn-dark w-100" style="font-weight:600; border-radius:9px; padding:10px;">
            <i class="fa-solid fa-plus me-1"></i> Add to Exchange Cart
        </button>
    </div>
</div>

<script>
(function () {
    const ORDER_META = {
        id: {{ $order->id }},
        sub_total: Number({{ round((float) $order->net_sub_total, 2) }}),
        discount_amount: Number({{ round((float) $order->net_discount_amount, 2) }}),
        sales_tax: Number({{ round((float) $order->net_sales_tax, 2) }}),
        sales_tax_rate: Number({{ round((float) ($effectiveTaxRate ?? 0), 4) }}),
        invoice_total: Number({{ round((float) ($order->invoice_total ?? 0), 2) }}),
        net_invoice_total: Number({{ round((float) $order->net_invoice_total, 2) }}),
        total_returnable_qty: {{ $order->orderItems->sum(fn ($i) => max(0, (int) $i->quantity - (int) ($i->returned_quantity ?? 0))) }},
        is_shop_open: @json($isShopOpen),
        default_img: "{{ asset('assets/img/products/default_product.png') }}"
    };

    const EXCHANGE_CATALOG = @json($exchangeCatalog);

    let currentMode = 'refund'; // 'refund' | 'exchange'
    let settlementMethod = 'cash'; // 'cash' | 'card'
    let exchangeCart = [];
    let latestCalc = null;

    // Variant modal state
    let modalProduct = null;
    let modalSizeId = null;
    let modalColorId = null;

    // =========================================
    // HELPERS
    // =========================================
    function money(n) {
        return '$' + Number(n || 0).toFixed(2);
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // =========================================
    // COLLECT RETURN ITEMS
    // =========================================
    function getSelectedReturnItems() {
        const items = [];
        $('#returnItemsList .return_item_row').each(function () {
            const $row = $(this);
            const $chk = $row.find('.js-return-check');
            if (!$chk.is(':checked') || $chk.is(':disabled')) return;

            const maxQty = Number($row.data('max-qty') || 0);
            let qty = parseInt($row.find('.js-ret-qty-input').val(), 10) || 1;
            qty = Math.max(1, Math.min(maxQty, qty));

            const condition = $row.find('.js-ret-condition').val() || 'good';
            const reason = $row.find('.js-ret-reason').val() || 'changed_mind';

            items.push({
                order_item_id: Number($row.data('order-item-id')),
                unit_price: Number($row.data('unit-price') || 0),
                quantity: qty,
                reason: reason,
                condition: condition,
                restock: condition === 'good'
            });
        });
        return items;
    }

    // =========================================
    // LIVE CALCULATION (mirrors OrderReturnService::calculateTotals)
    // =========================================
    function recalculateAll() {
        const retItems = getSelectedReturnItems();
        $('#returnItemsSelectedBadge').text(`${retItems.length} item(s) selected`);

        // Clear all row credit labels first
        $('#returnItemsList .js-line-credit').text('$0.00');

        let requestedTotalQty = 0;
        let returnedSubTotal = 0;
        retItems.forEach(item => {
            item.line_sub_total = Number((item.quantity * item.unit_price).toFixed(2));
            requestedTotalQty += item.quantity;
            returnedSubTotal = Number((returnedSubTotal + item.line_sub_total).toFixed(2));
        });

        const isAllRemaining = requestedTotalQty >= ORDER_META.total_returnable_qty && ORDER_META.total_returnable_qty > 0;
        const activeTaxableBase = Number(Math.max(0, ORDER_META.sub_total - ORDER_META.discount_amount).toFixed(2));

        // Pass 1: Discount allocation (mirrors OrderReturnService::calculateTotals)
        let targetDisc = 0;
        if (ORDER_META.discount_amount > 0 && ORDER_META.sub_total > 0) {
            targetDisc = isAllRemaining
                ? ORDER_META.discount_amount
                : Math.min(
                    ORDER_META.discount_amount,
                    Number((ORDER_META.discount_amount * Math.min(1, returnedSubTotal / ORDER_META.sub_total)).toFixed(2))
                );
        }

        let allocDisc = 0;
        let totalTaxableReturned = 0;
        retItems.forEach((line, idx) => {
            const isLast = idx === retItems.length - 1;
            let lineDisc = 0;
            if (targetDisc > 0 && returnedSubTotal > 0) {
                lineDisc = isLast
                    ? Number(Math.max(0, targetDisc - allocDisc).toFixed(2))
                    : Math.min(
                        Number((targetDisc * (line.line_sub_total / returnedSubTotal)).toFixed(2)),
                        Number(Math.max(0, targetDisc - allocDisc).toFixed(2))
                    );
            }
            allocDisc = Number((allocDisc + lineDisc).toFixed(2));
            line.prorated_discount = lineDisc;
            line.taxable_returned = Number(Math.max(0, line.line_sub_total - lineDisc).toFixed(2));
            totalTaxableReturned = Number((totalTaxableReturned + line.taxable_returned).toFixed(2));
        });

        // Pass 2: Proportional sales tax (Scenario 1: all remaining tax; Scenario 2: exact proportional tax)
        let targetTax = 0;
        if (ORDER_META.sales_tax > 0) {
            if (isAllRemaining) {
                targetTax = ORDER_META.sales_tax;
            } else if (totalTaxableReturned > 0) {
                if (activeTaxableBase > 0) {
                    targetTax = Number((ORDER_META.sales_tax * Math.min(1, totalTaxableReturned / activeTaxableBase)).toFixed(2));
                } else if (ORDER_META.sales_tax_rate > 0) {
                    targetTax = Number(((totalTaxableReturned * ORDER_META.sales_tax_rate) / 100).toFixed(2));
                }
                targetTax = Math.min(targetTax, ORDER_META.sales_tax);
            }
        }

        let allocTax = 0;
        retItems.forEach((line, idx) => {
            const isLast = idx === retItems.length - 1;
            let lineTax = 0;
            if (targetTax > 0 && totalTaxableReturned > 0) {
                lineTax = isLast
                    ? Number(Math.max(0, targetTax - allocTax).toFixed(2))
                    : Math.min(
                        Number((targetTax * (line.taxable_returned / totalTaxableReturned)).toFixed(2)),
                        Number(Math.max(0, targetTax - allocTax).toFixed(2))
                    );
            }
            allocTax = Number((allocTax + lineTax).toFixed(2));
            line.prorated_tax = lineTax;
            line.refund_line_total = Number((line.taxable_returned + lineTax).toFixed(2));
            $(`#returnItemsList .return_item_row[data-order-item-id="${line.order_item_id}"] .js-line-credit`)
                .text(money(line.refund_line_total));
        });

        const returnCredit = Number(Math.max(0, returnedSubTotal - allocDisc + allocTax).toFixed(2));

        // Exchange cart totals (Scenario 3)
        const activeExchangeItems = currentMode === 'exchange' ? exchangeCart : [];
        let exchangeSub = 0;
        activeExchangeItems.forEach(ex => {
            exchangeSub = Number((exchangeSub + ex.qty * ex.price).toFixed(2));
        });

        const exTaxRate = ORDER_META.sales_tax_rate;
        let exchangeTax = 0;
        if (exchangeSub > 0 && exTaxRate > 0) {
            if (Math.abs(exchangeSub - totalTaxableReturned) < 0.005 && allocTax > 0) {
                exchangeTax = allocTax;
            } else {
                exchangeTax = Number(((exchangeSub * exTaxRate) / 100).toFixed(2));
            }
        }
        const exchangeTotal = Number((exchangeSub + exchangeTax).toFixed(2));

        // Net tax adjustment: exchangeTax - returnedTax (< 0 pay back tax, > 0 collect tax, 0 even)
        const netTaxAmount = Number((exchangeTax - allocTax).toFixed(2));
        const netAmount = Number((exchangeTotal - returnCredit).toFixed(2));
        const processingFee = (netAmount > 0 && settlementMethod === 'card')
            ? Number(((netAmount * 3) / 100).toFixed(2))
            : 0;
        const cardChargeTotal = netAmount > 0 ? Number((netAmount + processingFee).toFixed(2)) : 0;

        latestCalc = {
            retItems,
            activeExchangeItems,
            isAllRemaining,
            returnedSubTotal,
            returnedDiscount: allocDisc,
            returnedTax: allocTax,
            returnCredit,
            exchangeSub,
            exchangeTax,
            netTaxAmount,
            exchangeTotal,
            netAmount,
            processingFee,
            cardChargeTotal
        };

        // Update UI summary
        $('#sumReturnedSub').text(money(returnedSubTotal));
        $('#rowReturnedDiscount').toggle(allocDisc > 0);
        $('#sumReturnedDiscount').text('-' + money(allocDisc));
        $('#rowReturnedTax').toggle(allocTax > 0);
        $('#labelReturnedTax').text(
            isAllRemaining
                ? `Applicable Sales Tax (${exTaxRate.toFixed(2)}%)`
                : `Proportional Sales Tax (${exTaxRate.toFixed(2)}%)`
        );
        $('#sumReturnedTax').text('+' + money(allocTax));
        $('#sumReturnCredit').text(money(returnCredit));

        $('#sumExchangeBox').toggle(activeExchangeItems.length > 0);
        $('#sumExchangeSub').text(money(exchangeSub));
        $('#rowExchangeTax').toggle(exchangeTax > 0);
        $('#sumExchangeTaxRate').text(exTaxRate.toFixed(2));
        $('#sumExchangeTax').text('+' + money(exchangeTax));
        $('#sumExchangeTotal').text(money(exchangeTotal));

        // Update explicit Sales Tax Settlement callout
        const showTaxBox = retItems.length > 0 && (allocTax > 0 || exchangeTax > 0);
        $('#taxSettlementBox').toggle(showTaxBox);
        if (showTaxBox) {
            if (activeExchangeItems.length > 0) {
                if (netTaxAmount < 0) {
                    $('#taxSettlementTitle').text('Exchange Sales Tax — Pay Back');
                    $('#taxSettlementAmount').text('-' + money(Math.abs(netTaxAmount))).css('color', '#b91c1c');
                    $('#taxSettlementSub').text(`Returned tax (${money(allocTax)}) − New item tax (${money(exchangeTax)}) = ${money(Math.abs(netTaxAmount))} tax refunded to customer.`);
                } else if (netTaxAmount > 0) {
                    $('#taxSettlementTitle').text('Exchange Sales Tax — Collect');
                    $('#taxSettlementAmount').text('+' + money(netTaxAmount)).css('color', '#1e40af');
                    $('#taxSettlementSub').text(`New item tax (${money(exchangeTax)}) − Returned tax (${money(allocTax)}) = ${money(netTaxAmount)} additional tax collected.`);
                } else {
                    $('#taxSettlementTitle').text('Exchange Sales Tax — Even');
                    $('#taxSettlementAmount').text('$0.00').css('color', '#065f46');
                    $('#taxSettlementSub').text(`Returned tax (${money(allocTax)}) matches new item tax (${money(exchangeTax)}).`);
                }
            } else if (isAllRemaining) {
                $('#taxSettlementTitle').text('Full Return — Sales Tax Refunded');
                $('#taxSettlementAmount').text('-' + money(allocTax)).css('color', '#b91c1c');
                $('#taxSettlementSub').text(`All remaining items returned: 100% of remaining collected sales tax (${money(allocTax)}) is refunded.`);
            } else {
                $('#taxSettlementTitle').text('Partial Return — Proportional Tax Refunded');
                $('#taxSettlementAmount').text('-' + money(allocTax)).css('color', '#b91c1c');
                $('#taxSettlementSub').text(`Proportional share of collected sales tax (${exTaxRate.toFixed(2)}%) included in refund.`);
            }
        }

        const $banner = $('#netSettlementBanner');
        const $submitBtn = $('#completeReturnBtn');
        $banner.removeClass('net_banner_refund net_banner_collect net_banner_even');
        $submitBtn.removeClass('mode-collect mode-even');

        if (retItems.length === 0) {
            $banner.addClass('net_banner_refund');
            $('#netBannerLabel').text('No Return Items Selected');
            $('#netBannerSub').text('Check at least one item on the left');
            $('#netBannerAmount').text('$0.00');
            $('#settlementControlsWrap').hide();
            $('#completeReturnBtnText').text('Select Items to Return');
            $submitBtn.prop('disabled', true);
            return;
        }

        if (netAmount < 0) {
            const refundDue = Math.abs(netAmount);
            $banner.addClass('net_banner_refund');
            $('#netBannerLabel').text(activeExchangeItems.length > 0 ? 'Refund Balance to Customer' : 'Refund Due to Customer');
            $('#netBannerSub').text(activeExchangeItems.length > 0
                ? 'New items are lower than return credit'
                : 'Give back to customer');
            $('#netBannerAmount').text(money(refundDue));
            $('#settlementMethodLabel').text('Refund Method');
            $('#settlementControlsWrap').show();
            $('#cashCollectFields').hide();
            $('#cardFeeNotice').hide();
            $('#cardFields').toggle(settlementMethod === 'card');
            $('#completeReturnBtnText').text(
                activeExchangeItems.length > 0
                    ? `Complete Exchange & Refund ${money(refundDue)}`
                    : `Complete Return & Refund ${money(refundDue)}`
            );
            $submitBtn.prop('disabled', !ORDER_META.is_shop_open);
        } else if (netAmount > 0) {
            $banner.addClass('net_banner_collect');
            $submitBtn.addClass('mode-collect');
            $('#netBannerLabel').text('Customer Pays Balance');
            $('#netBannerSub').text('New items exceed return credit');
            $('#netBannerAmount').text(money(netAmount));
            $('#settlementMethodLabel').text('Balance Payment Method');
            $('#settlementControlsWrap').show();
            $('#cashCollectFields').toggle(settlementMethod === 'cash');
            $('#cardFields').toggle(settlementMethod === 'card');
            $('#cardFeeNotice').toggle(settlementMethod === 'card');
            $('#cardFeeAmount').text(money(processingFee));
            $('#cardTotalWithFee').text(money(cardChargeTotal));

            const cashVal = parseFloat($('#customerCashInput').val()) || 0;
            const change = Math.max(0, cashVal - netAmount);
            $('#cashChangeDisplay').text(money(change));

            const payable = settlementMethod === 'card' ? cardChargeTotal : netAmount;
            $('#completeReturnBtnText').text(`Collect ${money(payable)} & Complete Exchange`);
            $submitBtn.prop('disabled', !ORDER_META.is_shop_open);
        } else {
            $banner.addClass('net_banner_even');
            $submitBtn.addClass('mode-even');
            $('#netBannerLabel').text('Even Exchange');
            $('#netBannerSub').text('Return credit equals new items total');
            $('#netBannerAmount').text('$0.00');
            $('#settlementControlsWrap').hide();
            $('#completeReturnBtnText').text('Complete Even Exchange');
            $submitBtn.prop('disabled', !ORDER_META.is_shop_open);
        }
    }

    // =========================================
    // RETURN ITEM EVENTS
    // =========================================
    $(document).on('change', '.js-return-check', function () {
        const $row = $(this).closest('.return_item_row');
        const checked = $(this).is(':checked');
        $row.toggleClass('is-selected', checked);
        $row.find('.js-return-controls').toggle(checked);
        recalculateAll();
    });

    $(document).on('click', '.js-ret-qty-dec', function () {
        const $input = $(this).siblings('.js-ret-qty-input');
        const val = parseInt($input.val(), 10) || 1;
        if (val > 1) {
            $input.val(val - 1).trigger('change');
        }
    });

    $(document).on('click', '.js-ret-qty-inc', function () {
        const $input = $(this).siblings('.js-ret-qty-input');
        const max = Number($input.attr('max') || 1);
        const val = parseInt($input.val(), 10) || 1;
        if (val < max) {
            $input.val(val + 1).trigger('change');
        }
    });

    $(document).on('change input', '.js-ret-qty-input, .js-ret-reason, .js-ret-condition', function () {
        const $input = $(this);
        if ($input.hasClass('js-ret-qty-input')) {
            const max = Number($input.attr('max') || 1);
            let val = parseInt($input.val(), 10) || 1;
            if (val < 1) val = 1;
            if (val > max) val = max;
            $input.val(val);
        }
        recalculateAll();
    });

    // =========================================
    // MODE & METHOD TOGGLES
    // =========================================
    $(document).on('click', '.mode_tab_btn', function () {
        $('.mode_tab_btn').removeClass('active');
        $(this).addClass('active');
        currentMode = $(this).data('mode');

        $('#exchangeSection').toggle(currentMode === 'exchange');
        $('#refundOnlyHint').toggle(currentMode === 'refund');
        recalculateAll();
    });

    $(document).on('click', '.method_pill', function () {
        $('.method_pill').removeClass('active');
        $(this).addClass('active');
        settlementMethod = $(this).data('method');
        recalculateAll();
    });

    $('#customerCashInput').on('input', function () {
        recalculateAll();
    });

    $('#fillExactCashBtn').on('click', function () {
        if (latestCalc && latestCalc.netAmount > 0) {
            $('#customerCashInput').val(latestCalc.netAmount.toFixed(2));
            recalculateAll();
        }
    });

    // =========================================
    // EXCHANGE CATALOG & CART
    // =========================================
    function renderCatalog(filterText = '') {
        const q = filterText.trim().toLowerCase();
        const filtered = EXCHANGE_CATALOG.filter(p => {
            if (!q) return true;
            return (p.name || '').toLowerCase().includes(q)
                || (p.sub_product_no || '').toLowerCase().includes(q);
        });

        const $grid = $('#exchangeCatalogGrid');
        if (filtered.length === 0) {
            $grid.html('<div class="text-muted text-center py-4" style="grid-column:1/-1; font-size:13px;">No matching POS products in stock.</div>');
            return;
        }

        let html = '';
        filtered.slice(0, 48).forEach(prod => {
            html += `
                <div class="ex_prod_card js-open-variant" data-prod-id="${prod.id}">
                    <img src="${escapeHtml(prod.img)}"
                         class="ex_prod_img"
                         onerror="this.src='${ORDER_META.default_img}'">
                    <div class="ex_prod_body">
                        <div class="ex_prod_name">${escapeHtml(prod.name)}</div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <strong style="font-size:13px; color:#0f172a;">${money(prod.price)}</strong>
                            <span style="font-size:11px; color:#64748b;">Stock: ${prod.total_stock}</span>
                        </div>
                    </div>
                </div>
            `;
        });
        $grid.html(html);
    }

    function renderExchangeCart() {
        const $wrap = $('#exchangeCartWrap');
        const $list = $('#exchangeCartItems');
        $('#exchangeCartCount').text(exchangeCart.reduce((s, i) => s + i.qty, 0));

        if (exchangeCart.length === 0) {
            $wrap.hide();
            $list.html('');
            recalculateAll();
            return;
        }

        $wrap.show();
        let html = '';
        exchangeCart.forEach((item, idx) => {
            html += `
                <div class="exchange_cart_item">
                    <div style="flex:1; min-width:0;">
                        <div style="font-weight:600; font-size:13px; color:#1e293b;">${escapeHtml(item.name)}</div>
                        <div style="font-size:11px; color:#64748b; display:flex; align-items:center; gap:6px;">
                            <span>${money(item.price)}</span>
                            <span>&bull; ${escapeHtml(item.size_name || 'Standard')}</span>
                            ${item.color_hex ? `<span style="width:12px; height:12px; border-radius:3px; border:1px solid #cbd5e1; background:#${escapeHtml(item.color_hex)}; display:inline-block;"></span>` : ''}
                        </div>
                    </div>
                    <div class="qty_stepper" style="height:30px;">
                        <button type="button" class="js-ex-dec" data-idx="${idx}" style="width:26px;">&minus;</button>
                        <input type="text" value="${item.qty}" readonly style="width:32px; font-size:12px;">
                        <button type="button" class="js-ex-inc" data-idx="${idx}" style="width:26px;">+</button>
                    </div>
                    <strong style="font-size:13px; min-width:62px; text-align:right;">${money(item.qty * item.price)}</strong>
                    <button type="button" class="js-ex-remove" data-idx="${idx}" style="border:none; background:none; color:#b91c1c; cursor:pointer; font-size:14px;">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </div>
            `;
        });
        $list.html(html);
        recalculateAll();
    }

    function addVariantToExchangeCart(itemObj) {
        const key = `${itemObj.sub_product_id}_${itemObj.stock_id || '0'}_${itemObj.size_id || '0'}_${itemObj.color_id || '0'}`;
        const existing = exchangeCart.find(i => i.key === key);
        if (existing) {
            if (existing.qty + itemObj.qty > itemObj.stock) {
                posAlert('warning', 'Stock Limit Reached', `Only ${itemObj.stock} unit(s) available in stock.`);
                return false;
            }
            existing.qty += itemObj.qty;
        } else {
            if (itemObj.qty > itemObj.stock) {
                posAlert('warning', 'Stock Limit Reached', `Only ${itemObj.stock} unit(s) available in stock.`);
                return false;
            }
            exchangeCart.push({ ...itemObj, key });
        }
        renderExchangeCart();
        return true;
    }

    $('#exchangeProductSearch').on('input', function () {
        renderCatalog($(this).val());
    });

    // Barcode scanning inside exchange mode
    $('#exchangeBarcodeInput').on('keypress', function (e) {
        if (e.which !== 13) return;
        e.preventDefault();
        const barcode = $(this).val().trim();
        if (!barcode) return;

        showEncoreLoader();
        $.ajax({
            url: "{{ route('searchBarcode') }}",
            method: 'GET',
            data: { barcode },
            success: function (res) {
                hideEncoreLoader();
                if (!res || !res.success || !res.product) {
                    posAlert('warning', 'Barcode Not Found', res?.message || 'No matching POS stock found for this barcode.');
                    return;
                }
                const p = res.product;
                const stockRow = p.matched_stock || {};
                const added = addVariantToExchangeCart({
                    sub_product_id: Number(p.id),
                    stock_id: stockRow.id ? Number(stockRow.id) : null,
                    barcode: p.barcode || barcode,
                    name: p.name || 'Product',
                    size_id: p.size_id ? Number(p.size_id) : null,
                    size_name: p.size_name || 'Standard',
                    color_id: p.color_master_id ? Number(p.color_master_id) : null,
                    color_hex: p.color_name || null,
                    price: Number(p.price || 0),
                    qty: 1,
                    stock: Number(p.stock || 0)
                });
                if (added) {
                    $('#exchangeBarcodeInput').val('');
                }
            },
            error: function () {
                hideEncoreLoader();
                posAlert('error', 'Scan Error', 'Could not look up the scanned barcode.');
            }
        });
    });

    // Open variant modal
    $(document).on('click', '.js-open-variant', function () {
        const prodId = Number($(this).data('prod-id'));
        modalProduct = EXCHANGE_CATALOG.find(p => Number(p.id) === prodId);
        if (!modalProduct) return;

        modalSizeId = null;
        modalColorId = null;
        $('#varModalTitle').text(modalProduct.name);
        $('#varQtyInput').val(1);
        $('#varColorsWrap').hide();
        $('#varColorsContainer').html('');
        $('#varSelectedMeta').text('Choose a size');

        const uniqueSizes = [];
        modalProduct.stocks.forEach(st => {
            if (!uniqueSizes.find(s => String(s.id) === String(st.size_id))) {
                uniqueSizes.push({ id: st.size_id, name: st.size_name || 'Standard' });
            }
        });

        let sizeHtml = '';
        uniqueSizes.forEach(s => {
            sizeHtml += `<button type="button" class="var_pill js-var-size" data-size-id="${s.id ?? ''}">${escapeHtml(s.name)}</button>`;
        });
        $('#varSizesContainer').html(sizeHtml);

        // Auto-select first size for faster cashier workflow
        if (uniqueSizes.length === 1) {
            $('#varSizesContainer .js-var-size').first().trigger('click');
        }

        $('#variantModal').css('display', 'flex');
    });

    $(document).on('click', '.js-var-size', function () {
        $('.js-var-size').removeClass('active');
        $(this).addClass('active');
        modalSizeId = $(this).data('size-id');
        modalColorId = null;

        const matching = modalProduct.stocks.filter(st => String(st.size_id ?? '') === String(modalSizeId ?? ''));
        const colors = [];
        matching.forEach(st => {
            if (st.color_master_id) {
                if (!colors.find(c => String(c.id) === String(st.color_master_id))) {
                    colors.push({
                        id: st.color_master_id,
                        hex: st.color_hex,
                        name: st.color_name || st.color_hex || 'Color'
                    });
                }
            }
        });

        if (colors.length > 0) {
            $('#varColorsWrap').show();
            let cHtml = '';
            colors.forEach(c => {
                cHtml += `
                    <button type="button" class="color_swatch_pill js-var-color" data-color-id="${c.id}">
                        ${c.hex ? `<span style="width:15px; height:15px; border-radius:50%; background:#${escapeHtml(c.hex)}; border:1px solid #cbd5e1; display:inline-block;"></span>` : ''}
                        <span>${escapeHtml(c.name)}</span>
                    </button>
                `;
            });
            $('#varColorsContainer').html(cHtml);
            if (colors.length === 1) {
                $('#varColorsContainer .js-var-color').first().trigger('click');
            } else {
                $('#varSelectedMeta').text('Choose a color');
            }
        } else {
            $('#varColorsWrap').hide();
            $('#varColorsContainer').html('');
            const st = matching[0];
            if (st) {
                $('#varSelectedMeta').text(`${money(st.unit_price)} • Stock: ${st.stock_qty}`);
            }
        }
    });

    $(document).on('click', '.js-var-color', function () {
        $('.js-var-color').removeClass('active');
        $(this).addClass('active');
        modalColorId = $(this).data('color-id');

        const st = modalProduct.stocks.find(s =>
            String(s.size_id ?? '') === String(modalSizeId ?? '')
            && String(s.color_master_id ?? '') === String(modalColorId ?? '')
        );
        if (st) {
            $('#varSelectedMeta').text(`${money(st.unit_price)} • Stock: ${st.stock_qty}`);
        }
    });

    $('#varQtyDec').on('click', function () {
        const v = parseInt($('#varQtyInput').val(), 10) || 1;
        if (v > 1) $('#varQtyInput').val(v - 1);
    });
    $('#varQtyInc').on('click', function () {
        const v = parseInt($('#varQtyInput').val(), 10) || 1;
        $('#varQtyInput').val(v + 1);
    });
    $('#closeVariantModal').on('click', function () {
        $('#variantModal').hide();
    });

    $('#confirmAddExchangeItemBtn').on('click', function () {
        if (!modalProduct) return;
        if (modalSizeId === null) {
            posAlert('warning', 'Select Size', 'Please choose a size first.');
            return;
        }
        const matching = modalProduct.stocks.filter(st => String(st.size_id ?? '') === String(modalSizeId ?? ''));
        const hasColors = matching.some(st => st.color_master_id);
        if (hasColors && !modalColorId) {
            posAlert('warning', 'Select Color', 'Please choose a color first.');
            return;
        }

        const st = matching.find(s => !hasColors || String(s.color_master_id) === String(modalColorId));
        if (!st) {
            posAlert('error', 'Unavailable', 'No stock found for this variant.');
            return;
        }

        const qty = Math.max(1, parseInt($('#varQtyInput').val(), 10) || 1);
        const added = addVariantToExchangeCart({
            sub_product_id: Number(modalProduct.id),
            stock_id: Number(st.stock_id),
            barcode: st.barcode || null,
            name: modalProduct.name,
            size_id: st.size_id ? Number(st.size_id) : null,
            size_name: st.size_name || 'Standard',
            color_id: st.color_master_id ? Number(st.color_master_id) : null,
            color_hex: st.color_hex || null,
            price: Number(st.unit_price || 0),
            qty: qty,
            stock: Number(st.stock_qty || 0)
        });

        if (added) {
            $('#variantModal').hide();
        }
    });

    $(document).on('click', '.js-ex-dec', function () {
        const idx = Number($(this).data('idx'));
        if (exchangeCart[idx]) {
            if (exchangeCart[idx].qty > 1) {
                exchangeCart[idx].qty--;
            } else {
                exchangeCart.splice(idx, 1);
            }
            renderExchangeCart();
        }
    });

    $(document).on('click', '.js-ex-inc', function () {
        const idx = Number($(this).data('idx'));
        if (exchangeCart[idx]) {
            if (exchangeCart[idx].qty + 1 > exchangeCart[idx].stock) {
                posAlert('warning', 'Stock Limit Reached', `Only ${exchangeCart[idx].stock} unit(s) available.`);
                return;
            }
            exchangeCart[idx].qty++;
            renderExchangeCart();
        }
    });

    $(document).on('click', '.js-ex-remove', function () {
        const idx = Number($(this).data('idx'));
        exchangeCart.splice(idx, 1);
        renderExchangeCart();
    });

    // =========================================
    // SUBMIT RETURN / EXCHANGE
    // =========================================
    $('#completeReturnBtn').on('click', function () {
        if (!ORDER_META.is_shop_open) {
            posAlert('warning', 'Shop Closed', 'Please open today\'s daily balance first.');
            return;
        }

        recalculateAll();
        if (!latestCalc || latestCalc.retItems.length === 0) {
            posAlert('warning', 'No Items Selected', 'Please select at least one item to return.');
            return;
        }

        const net = latestCalc.netAmount;
        let customerCash = 0;
        let cardType = '';
        let cardLastFour = '';

        if (net > 0) {
            if (settlementMethod === 'cash') {
                customerCash = parseFloat($('#customerCashInput').val()) || 0;
                if (customerCash < net) {
                    posAlert('warning', 'Insufficient Cash', `Cash tendered (${money(customerCash)}) must be at least ${money(net)}.`);
                    return;
                }
            } else if (settlementMethod === 'card') {
                cardType = $('#cardTypeInput').val() || '';
                cardLastFour = ($('#cardLastFourInput').val() || '').replace(/\D/g, '');
                if (!cardType || cardLastFour.length !== 4) {
                    posAlert('warning', 'Card Details Required', 'Please select a card type and enter the last 4 digits.');
                    return;
                }
            }
        } else if (net < 0 && settlementMethod === 'card') {
            cardType = $('#cardTypeInput').val() || '';
            cardLastFour = ($('#cardLastFourInput').val() || '').replace(/\D/g, '');
        }

        const actionSummary = net < 0
            ? `Refund ${money(Math.abs(net))} via ${settlementMethod.toUpperCase()} to customer`
            : (net > 0
                ? `Collect ${money(settlementMethod === 'card' ? latestCalc.cardChargeTotal : net)} via ${settlementMethod.toUpperCase()} from customer`
                : 'Complete even exchange ($0.00 balance)');

        PosSwal.fire({
            icon: 'question',
            title: latestCalc.activeExchangeItems.length > 0 ? 'Confirm Exchange?' : 'Confirm Return & Refund?',
            text: `${actionSummary}. Inventory, order totals, and daily cash balance will be updated.`,
            showCancelButton: true,
            confirmButtonText: 'Yes, Complete',
            cancelButtonText: 'Cancel'
        }).then(result => {
            if (!result.isConfirmed) return;

            showEncoreLoader();

            $.ajax({
                url: "{{ route('posOrder.return.process', $order->id) }}",
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    returned_items: latestCalc.retItems.map(i => ({
                        order_item_id: i.order_item_id,
                        quantity: i.quantity,
                        reason: i.reason,
                        condition: i.condition,
                        restock: i.restock ? 1 : 0
                    })),
                    exchange_items: latestCalc.activeExchangeItems.map(ex => ({
                        sub_product_id: ex.sub_product_id,
                        stock_id: ex.stock_id,
                        barcode: ex.barcode,
                        size_id: ex.size_id,
                        color_id: ex.color_id,
                        qty: ex.qty,
                        price: ex.price
                    })),
                    settlement_method: net === 0 ? 'none' : settlementMethod,
                    customer_cash: customerCash,
                    card_type: cardType,
                    card_last_four: cardLastFour,
                    exchange_tax_rate: ORDER_META.sales_tax_rate,
                    notes: $('#returnNotesInput').val() || ''
                },
                success: function (res) {
                    hideEncoreLoader();
                    if (!res || !res.success) {
                        posAlert('error', 'Failed', res?.message || 'Return could not be processed.');
                        return;
                    }

                    const ret = res.order_return;
                    const receiptUrl = res.receipt_url;
                    const sendEBillUrl = res.send_ebill_url;

                    PosSwal.fire({
                        icon: 'success',
                        title: `${ret.return_type === 'exchange' ? 'Exchange' : 'Return'} Completed`,
                        html: `
                            <div style="text-align:left; font-size:13px; background:#f8fafc; padding:12px; border-radius:10px; border:1px solid #e2e8f0;">
                                <div><strong>Return #:</strong> ${escapeHtml(ret.return_no)}</div>
                                <div><strong>Order #:</strong> #${ret.order_id}</div>
                                <div><strong>Return Credit:</strong> ${money(ret.return_credit_total)}</div>
                                ${Number(ret.exchange_total) > 0 ? `<div><strong>New Items Total:</strong> ${money(ret.exchange_total)}</div>` : ''}
                                ${Number(ret.net_tax_amount) < 0 ? `<div style="color:#92400e;"><strong>Sales Tax Refunded:</strong> -${money(Math.abs(ret.net_tax_amount))}</div>` : (Number(ret.net_tax_amount) > 0 ? `<div style="color:#1e40af;"><strong>Sales Tax Collected:</strong> +${money(ret.net_tax_amount)}</div>` : '')}
                                ${Number(ret.refunded_amount) > 0 ? `<div style="color:#b91c1c;"><strong>Refunded to Customer:</strong> ${money(ret.refunded_amount)} (${escapeHtml((ret.settlement_method || '').toUpperCase())})</div>` : ''}
                                ${Number(ret.additional_paid_amount) > 0 ? `<div style="color:#15803d;"><strong>Balance Collected:</strong> ${money(Number(ret.additional_paid_amount) + Number(ret.processing_fee || 0))} (${escapeHtml((ret.settlement_method || '').toUpperCase())})</div>` : ''}
                                <div class="mt-2 pt-2 border-top"><strong>Original Sale Total:</strong> ${money(ret.order?.invoice_total ?? 0)}</div>
                                <div><strong>Net Order Total:</strong> ${money(ret.order?.net_invoice_total ?? ret.order?.invoice_total ?? 0)}</div>
                            </div>
                            <div style="margin-top:12px; text-align:left;">
                                <label style="font-size:12px; font-weight:600; color:#475569; display:block; margin-bottom:4px;">Send Return E-Bill to Customer (Optional)</label>
                                <div style="display:flex; gap:6px;">
                                    <input type="email" id="swalReturnEBillEmail" placeholder="customer@email.com" style="flex:1; padding:8px 10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;">
                                    <button type="button" id="swalSendReturnEBillBtn" style="border:none; background:#111518; color:#fff; padding:8px 12px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; white-space:nowrap;">Send E-Bill</button>
                                </div>
                                <div id="swalReturnEBillMsg" style="font-size:12px; margin-top:5px;"></div>
                            </div>
                        `,
                        didOpen: () => {
                            const btn = document.getElementById('swalSendReturnEBillBtn');
                            const emailEl = document.getElementById('swalReturnEBillEmail');
                            const msgEl = document.getElementById('swalReturnEBillMsg');
                            if (btn && sendEBillUrl) {
                                btn.addEventListener('click', function () {
                                    const email = (emailEl.value || '').trim();
                                    if (!email) {
                                        msgEl.style.color = '#b91c1c';
                                        msgEl.textContent = 'Please enter a valid email address.';
                                        return;
                                    }
                                    btn.disabled = true;
                                    btn.textContent = 'Sending...';
                                    msgEl.textContent = '';

                                    $.ajax({
                                        url: sendEBillUrl,
                                        method: 'POST',
                                        data: {
                                            _token: $('meta[name="csrf-token"]').attr('content'),
                                            email: email
                                        },
                                        success: function (ebRes) {
                                            btn.disabled = false;
                                            btn.textContent = 'Send E-Bill';
                                            if (ebRes && ebRes.success) {
                                                msgEl.style.color = '#15803d';
                                                msgEl.textContent = ebRes.message || 'Return E-Bill sent successfully.';
                                            } else {
                                                msgEl.style.color = '#b91c1c';
                                                msgEl.textContent = ebRes?.message || 'Failed to send E-Bill.';
                                            }
                                        },
                                        error: function (xhr) {
                                            btn.disabled = false;
                                            btn.textContent = 'Send E-Bill';
                                            msgEl.style.color = '#b91c1c';
                                            msgEl.textContent = xhr.responseJSON?.message || 'Failed to send E-Bill.';
                                        }
                                    });
                                });
                            }
                        },
                        showCancelButton: true,
                        confirmButtonText: 'Print Receipt',
                        cancelButtonText: 'Back to Orders',
                        allowOutsideClick: false
                    }).then(r => {
                        if (r.isConfirmed && receiptUrl) {
                            window.open(receiptUrl, '_blank');
                        }
                        window.location.href = "{{ route('posOrder') }}";
                    });
                },
                error: function (xhr) {
                    hideEncoreLoader();
                    const msg = xhr.responseJSON?.message || 'Failed to process return & refund.';
                    posAlert('error', 'Process Failed', msg);
                }
            });
        });
    });

    // Initial render
    renderCatalog();
    recalculateAll();
})();
</script>

@endsection
