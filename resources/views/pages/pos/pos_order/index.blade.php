@extends('layouts.pos.app')

@section('posContent')

<style>
    .draft_orders_main_div {
        padding: 15px;
        background-color: white;
        margin-top: 20px;
        border-radius: 5px;
    }
    .draft_order_topic {
        font-size: 25px;
        font-weight: 600;
    }
    /* Remove borders */
    .table.no-border,
    .table.no-border th,
    .table.no-border td {
        border: none !important;
    }

    /* Alternate row colors */
    .table.no-border tbody tr:nth-child(odd) {
        background-color: #f5f5f5;
    }

    .table.no-border tbody tr:nth-child(even) {
        background-color: #ffffff;
    }
    .table.no-border tbody tr td{
        background-color: transparent;
    }

    /* Optional: hover effect */
    .table.no-border tbody tr:hover {
        background-color: #eaeaea;
    }
    .table_head tr th {
        background-color: #212529;
        color: white;
        font-weight: 100;
        font-size: 13px;
    }
    .t_body tr td {
        font-weight: 100;
        font-size: 14px;
    }
    .text_center {
        text-align: center;
    }
    .text_right {
        text-align: right;
    }
    .search_section_hide {
        display: none;
    }
    .main-content {
        width: 100%;
    }

#pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    margin-top: 20px;
    flex-wrap: wrap;
    padding: 10px 0;
}

/* All buttons */
#pagination button {
    padding: 7px 12px;
    border: 1px solid #e5e5e5;
    background: #ffffff;
    color: #9e9e9e;
    font-size: 13px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    min-width: 38px;
}

/* Hover effect */
#pagination button:hover {
    background: #111;
    color: #000000;
    border-color: #111;
    transform: translateY(-1px);
}

/* Active page */
#pagination button.active {
    background: #111;
    color: #000000;
    border-color: #111;
    font-weight: 600;
}

/* Disabled buttons (Prev/Next) */
#pagination button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    transform: none;
}

/* Smooth shadow effect */
#pagination button {
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

#pagination button:hover {
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

/* Order item selection & Refund button */
.pos-order-item-card {
    border: 1px solid #e5e5e5;
    border-radius: 10px;
    padding: 10px 12px;
    margin-bottom: 10px;
    transition: border-color 0.15s ease, background-color 0.15s ease;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}
.pos-order-item-card.is-selected {
    border-color: #212529;
    background-color: #f8f9fa;
}
.pos-order-item-checkbox,
.pos-select-all-checkbox {
    width: 17px;
    height: 17px;
    margin-top: 2px;
    cursor: pointer;
    accent-color: #212529;
    flex-shrink: 0;
}
.pos-select-all-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
    padding: 4px 2px;
    font-size: 13px;
    color: #555;
}
.pos-select-all-label {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    user-select: none;
    margin: 0;
    font-weight: 500;
}
.pos-refund-action-wrap {
    display: none;
    margin-top: 14px;
}
.pos-refund-btn {
    width: 100%;
    border: none;
    background-color: #b34646;
    color: #ffffff;
    padding: 11px 16px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
}
.pos-refund-btn:hover {
    background-color: #963636;
    box-shadow: 0 6px 16px rgba(179, 70, 70, 0.24);
}
.pos-refund-btn:active {
    transform: scale(0.99);
}
.pos-status-pill {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    margin-left: 6px;
}
.pos-status-full {
    background: #fee2e2;
    color: #991b1b;
}
.pos-status-partial {
    background: #fef3c7;
    color: #92400e;
}
.pos-status-exchanged {
    background: #dbeafe;
    color: #1d4ed8;
}
.pos-order-item-card.is-returned {
    opacity: 0.65;
    background-color: #fafafa;
}
.pos-return-history-box {
    margin-top: 16px;
    border-top: 1px solid #e5e7eb;
    padding-top: 12px;
}
.pos-return-history-item {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px;
    margin-bottom: 8px;
    font-size: 12px;
    background: #fff;
}
</style>


<div class="row layout_wrapper" id="layoutWrapper" style="margin: unset;">
    <div class="left_content padding_unset">

        <!-- TOP NAV -->
        <div class="top_nav_bar">
            @include('layouts.pos.navbar.topbar')
        </div>

        <div class="draft_orders_main_div">
            <div style="padding-bottom: 15px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">

                <!-- LEFT -->
                <span class="draft_order_topic">ORDERS</span>

                <!-- RIGHT -->
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">

                    <select id="rowsPerPage" style="
                        padding:6px 10px;
                        border-radius:5px;
                        border:1px solid #ccc;
                        font-size:13px;
                    ">
                        <option value="25" selected>25 Per Page</option>
                        <option value="50">50 Per Page</option>
                        <option value="100">100 Per Page</option>
                    </select>

                    <!-- 🔍 Search by ID -->
                    <input type="text" id="searchId"
                        placeholder="Search ID"
                        style="padding:6px 10px; border-radius:5px; border:1px solid #ccc; font-size:13px; width:200px;">

                </div>

            </div>

            <div>
                <table class="table no-border custom-table">
                    <thead class="table_head">
                        <tr>
                            <th>Order ID</th>
                            <th>Items</th>
                            <th>Payment Method</th>
                            <th>Date</th>
                            {{-- <th>Time</th> --}}
                            <th class="text_right">Order Total</th>
                        </tr>
                    </thead>

                    <tbody class="t_body" id="ordersTableBody">
                        @foreach($orders as $order)
                            <tr class="order-row">

                                <td>
                                    <a href="javascript:void(0)"
                                        class="viewOrderDetails"
                                        data-id="{{ $order->id }}"
                                        style="text-decoration:none; color:black; font-weight:600;">

                                            #{{ $order->id }}

                                    </a>
                                    @if(($order->return_status ?? 'none') === 'full')
                                        <span class="pos-status-pill pos-status-full">Returned</span>
                                    @elseif(($order->return_status ?? 'none') === 'partial')
                                        <span class="pos-status-pill pos-status-partial">Partial Return</span>
                                    @elseif(($order->return_status ?? 'none') === 'exchanged')
                                        <span class="pos-status-pill pos-status-exchanged">Exchanged</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $order->net_items_count }} Items
                                    @if((int) ($order->returned_items_count ?? 0) > 0)
                                        <small style="color:#b91c1c; display:block; font-size:11px;">
                                            Orig: {{ $order->items_count }} &bull; Ret: {{ $order->returned_items_count }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    {{ $order->payment_method }}
                                </td>

                                <td>
                                    {{ $order->created_at->format('m-d-Y') }}
                                </td>

                                {{-- <td>
                                    {{ $order->created_at->format('h:i A') }}
                                </td> --}}

                                <td class="text_right">
                                    <strong>$ {{ number_format((float) $order->net_invoice_total, 2) }}</strong>
                                    @if($order->has_returns)
                                        <small style="color:#64748b; display:block; font-size:11px;">
                                            Sale: $ {{ number_format((float) $order->invoice_total, 2) }}
                                        </small>
                                        @if((float) ($order->refunded_amount ?? 0) > 0)
                                            <small style="color:#b91c1c; display:block; font-size:11px;">
                                                Refunded: -$ {{ number_format((float) $order->refunded_amount, 2) }}
                                            </small>
                                        @endif
                                        @if((float) ($order->additional_paid_amount ?? 0) > 0)
                                            <small style="color:#15803d; display:block; font-size:11px;">
                                                Exch. Paid: +$ {{ number_format((float) $order->additional_paid_amount, 2) }}
                                            </small>
                                        @endif
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div id="pagination" style="
                display:flex;
                justify-content:center;
                align-items:center;
                gap:5px;
                margin-top:20px;
                flex-wrap:wrap;
            "></div>

        </div>

    </div>

    <div class="rightbar_wrapper " style="padding-right: unset;  height: 100vh;" id="rightBarWrapper">
        @include('layouts.pos.navbar.rightbar')
    </div>

</div>

<script>

    let rowsPerPage = parseInt(document.getElementById("rowsPerPage").value);

    const rows = document.querySelectorAll(".order-row");
    const pagination = document.getElementById("pagination");

    let currentPage = 1;

    function displayRows(page) {

        currentPage = page;

        let visibleRows = $('.order-row').filter(function () {

            return $(this).attr('data-search') !== 'hide';

        });

        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;

        $('.order-row').hide();

        visibleRows.slice(start, end).show();

        renderPagination(visibleRows.length);
    }

    function renderPagination(totalRows) {

        pagination.innerHTML = "";

        const pageCount = Math.ceil(totalRows / rowsPerPage);

        // PREV
        const prevBtn = document.createElement("button");

        prevBtn.innerText = "Prev";

        prevBtn.disabled = currentPage === 1;

        styleButton(prevBtn);

        prevBtn.addEventListener("click", () => {

            if(currentPage > 1){
                displayRows(currentPage - 1);
            }

        });

        pagination.appendChild(prevBtn);

        // PAGE NUMBERS
        for(let i = 1; i <= pageCount; i++) {

            const btn = document.createElement("button");

            btn.innerText = i;

            styleButton(btn);

            if(i === currentPage){
                btn.classList.add("active");
            }

            btn.addEventListener("click", () => {

                displayRows(i);

            });

            pagination.appendChild(btn);
        }

        // NEXT
        const nextBtn = document.createElement("button");

        nextBtn.innerText = "Next";

        nextBtn.disabled = currentPage === pageCount || pageCount === 0;

        styleButton(nextBtn);

        nextBtn.addEventListener("click", () => {

            if(currentPage < pageCount){
                displayRows(currentPage + 1);
            }

        });

        pagination.appendChild(nextBtn);
    }

    function styleButton(button){

        button.style.padding = "5px 10px";
        button.style.border = "1px solid #ccc";
        button.style.background = "white";
        button.style.cursor = "pointer";
        button.style.borderRadius = "4px";

    }

    // CHANGE ROWS PER PAGE
    document.getElementById("rowsPerPage").addEventListener("change", function(){

        rowsPerPage = parseInt(this.value);

        currentPage = 1;

        displayRows(currentPage);

    });

    $('.order-row').attr('data-search', 'show');

    displayRows(1);


    $(document).on('click', '.viewOrderDetails', function () {

        let orderId = $(this).data('id');

        let url = "{{ route('getOrderDetails', ':id') }}";
        url = url.replace(':id', orderId);

        // SHOW LOADER
        showEncoreLoader();

        $.ajax({

            url: url,
            method: 'GET',

            success: function (response) {

                hideEncoreLoader(); // HIDE LOADER

                if (!response.success) return;

                let order = response.order;
                window.currentPosOrder = order;
                console.log(order);
                let itemsHtml = '';
                let selectableItemsCount = 0;

                order.order_items.forEach(item => {

                    let subtotal =
                        Number(item.quantity) *
                        Number(item.unit_price);

                    let returnedQty = Number(item.returned_quantity || 0);
                    let returnableQty = Math.max(0, Number(item.quantity) - returnedQty);
                    let isReturnable = returnableQty > 0;
                    let isExchangeItem = (item.item_type || 'original') === 'exchange';

                    if (isReturnable) {
                        selectableItemsCount++;
                    }

                    let itemBadgeHtml = '';
                    if (isExchangeItem) {
                        itemBadgeHtml += `<span class="pos-status-pill pos-status-exchanged" style="margin-left:4px;">Exchange</span>`;
                    }
                    if (!isReturnable) {
                        itemBadgeHtml += `<span class="pos-status-pill pos-status-full" style="margin-left:4px;">Returned</span>`;
                    } else if (returnedQty > 0) {
                        itemBadgeHtml += `<span class="pos-status-pill pos-status-partial" style="margin-left:4px;">${returnedQty} of ${item.quantity} Returned</span>`;
                    }

                    itemsHtml += `

                        <div class="pos-order-item-card ${isReturnable ? '' : 'is-returned'}" data-item-id="${item.id}">

                            <input
                                type="checkbox"
                                class="pos-order-item-checkbox"
                                value="${item.id}"
                                data-order-id="${order.id}"
                                data-item-id="${item.id}"
                                data-sub-product-id="${item.sub_product_id ?? ''}"
                                data-product-name="${String(item.sub_product?.product_name ?? 'N/A').replace(/"/g, '&quot;')}"
                                data-quantity="${returnableQty}"
                                data-unit-price="${Number(item.unit_price || 0)}"
                                ${isReturnable ? '' : 'disabled'}
                            >

                            <div style="flex:1; min-width:0;">

                                <div style="
                                    font-weight:600;
                                    margin-bottom:5px;
                                ">
                                    ${item.sub_product?.product_name ?? 'N/A'}
                                    ${itemBadgeHtml}
                                </div>

                                <div style="
                                    font-size:13px;
                                    color:#777;
                                    margin-bottom:5px;
                                ">

                                    Qty : ${item.quantity}${returnedQty > 0 ? ` (Active: ${returnableQty})` : ''}

                                    <br>

                                    Price : $ ${Number(item.unit_price || 0).toFixed(2)}

                                </div>

                                <div style="
                                    display:flex;
                                    justify-content:space-between;
                                    align-items:center;
                                ">

                                    <div style="
                                        font-size:12px;
                                        color:#999;
                                    ">

                                        ${item.size_detail?.size_name ?? '-'}

                                        ${item.color_detail && item.color_detail.hex ? `

                                            <span>/</span>

                                            <span style="
                                                width:16px;
                                                height:14px;
                                                background:#${item.color_detail.hex};
                                                display:inline-block;
                                                border:1px solid #d0d0d0;
                                                border-radius:3px;
                                            "></span>

                                        ` : ''}

                                    </div>

                                    <strong>
                                        $ ${subtotal.toFixed(2)}
                                    </strong>

                                </div>

                            </div>

                        </div>
                    `;
                });

                let rightBar =
                    document.getElementById("rightBarContent");

                rightBar.innerHTML = `

                    <div style="padding:15px;">

                        <!-- HEADER -->
                        <div class="d-flex align-items-center justify-content-between mb-3">

                        <!-- LEFT -->
                        <div>

                            <div style="
                                font-size:22px;
                                font-weight:600;
                            ">
                                Order #${order.id}
                            </div>

                            <div style="
                                font-size:13px;
                                color:#777;
                            ">
                                ${new Date(order.created_at).toLocaleDateString('en-US')}
                            </div>

                        </div>

                        <!-- RIGHT -->
                        <button
                            class="openEBillModal"
                            data-order-id="${order.id}"
                            style="
                                border:none;
                                background:#000;
                                color:#fff;
                                padding:8px 14px;
                                border-radius:6px;
                                font-size:13px;
                                cursor:pointer;
                            "
                        >
                            E-Bill
                        </button>

                    </div>

                        <hr>

                        ${selectableItemsCount > 0 ? `
                        <!-- SELECT ALL BAR -->
                        <div class="pos-select-all-bar">
                            <label class="pos-select-all-label" for="selectAllOrderItems">
                                <input
                                    type="checkbox"
                                    id="selectAllOrderItems"
                                    class="pos-select-all-checkbox"
                                    style="margin-top:0;"
                                >
                                <span>Select all items</span>
                            </label>
                            <span id="selectedItemsCount" style="font-size:12px; color:#777;">
                                0 selected
                            </span>
                        </div>
                        ` : ''}

                        <!-- ITEMS -->
                        <div style="
                            max-height:400px;
                            overflow:auto;
                            margin-bottom:20px;
                        ">

                            ${itemsHtml}

                        </div>

                        <!-- PAYMENT SUMMARY -->
                        <div style="
                            background:#f7f7f7;
                            border-radius:10px;
                            padding:15px;
                        ">

                            <div class="d-flex justify-content-between mb-2">
                                <span>Payment Method</span>
                                <strong>
                                    ${order.payment_method}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Original Subtotal</span>
                                <strong>
                                    $ ${Number(order.sub_total || 0).toFixed(2)}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>
                                    Discount
                                    ${order.discount_type === 'percent'
                                        ? ` (${order.discount_value}%)`
                                        : ''
                                    }
                                </span>

                                <strong>
                                    $ ${Number(order.discount_amount || 0).toFixed(2)}
                                </strong>
                            </div>

                            ${Number(order.sales_tax || 0) > 0 ? `
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sales Tax (${Number(order.sales_tax_rate || 0).toFixed(2)}%)</span>
                                <strong>
                                    $ ${Number(order.sales_tax || 0).toFixed(2)}
                                </strong>
                            </div>
                            ` : ''}

                            <div class="d-flex justify-content-between mb-2">
                                <span>Other Charges</span>
                                <strong>
                                    $ ${Number(order.other_fee || 0).toFixed(2)}
                                </strong>
                            </div>

                            ${order.has_returns ? `
                            <hr>

                            <div class="d-flex justify-content-between mb-2" style="font-weight:600;">
                                <span>Original Sale Total</span>
                                <strong>$ ${Number(order.invoice_total || 0).toFixed(2)}</strong>
                            </div>

                            ${Number(order.returned_total || 0) > 0 ? `
                            <div class="d-flex justify-content-between mb-2" style="color:#b91c1c;">
                                <span>Returned Items Credit</span>
                                <strong>- $ ${Number(order.returned_total || 0).toFixed(2)}</strong>
                            </div>
                            ` : ''}

                            ${Number(order.exchange_total || 0) > 0 ? `
                            <div class="d-flex justify-content-between mb-2" style="color:#1d4ed8;">
                                <span>Exchange Items Added</span>
                                <strong>+ $ ${Number(order.exchange_total || 0).toFixed(2)}</strong>
                            </div>
                            ` : ''}

                            ${(Number(order.returned_sales_tax || 0) > 0 || Number(order.exchange_sales_tax || 0) > 0) ? `
                            <div class="d-flex justify-content-between mb-2" style="color:#92400e; font-size:13px;">
                                <span>${Number(order.net_tax_adjustment || 0) < 0 ? 'Sales Tax Refunded' : (Number(order.net_tax_adjustment || 0) > 0 ? 'Sales Tax Collected' : 'Net Sales Tax Change')}</span>
                                <strong>${Number(order.net_tax_adjustment || 0) < 0 ? '- ' : (Number(order.net_tax_adjustment || 0) > 0 ? '+ ' : '')}$ ${Math.abs(Number(order.net_tax_adjustment || 0)).toFixed(2)}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2" style="color:#475569; font-size:12px;">
                                <span>Net Sales Tax Retained</span>
                                <span>$ ${Number(order.net_sales_tax || 0).toFixed(2)}</span>
                            </div>
                            ` : ''}

                            ${Number(order.refunded_amount || 0) > 0 ? `
                            <div class="d-flex justify-content-between mb-2" style="color:#b91c1c; font-size:13px;">
                                <span>Refunded to Customer</span>
                                <span>$ ${Number(order.refunded_amount || 0).toFixed(2)}</span>
                            </div>
                            ` : ''}

                            ${Number(order.additional_paid_amount || 0) > 0 ? `
                            <div class="d-flex justify-content-between mb-2" style="color:#15803d; font-size:13px;">
                                <span>Additional Balance Paid</span>
                                <span>+ $ ${Number(order.additional_paid_amount || 0).toFixed(2)}</span>
                            </div>
                            ` : ''}
                            ` : ''}

                            <hr>

                            <div class="d-flex justify-content-between">

                                <span style="
                                    font-size:17px;
                                    font-weight:600;
                                ">
                                    ${order.has_returns ? 'Net Order Total' : 'Final Total'}
                                </span>

                                <strong style="
                                    font-size:20px;
                                ">

                                    $ ${Number(order.net_invoice_total ?? order.invoice_total).toFixed(2)}

                                </strong>

                            </div>

                        </div>

                        <!-- REFUND ACTION (SHOWN WHEN AT LEAST ONE ITEM IS CHECKED) -->
                        <div id="refundActionContainer" class="pos-refund-action-wrap">
                            <button
                                type="button"
                                id="initiateRefundBtn"
                                class="pos-refund-btn"
                                data-order-id="${order.id}"
                            >
                                <i class="fa-solid fa-rotate-left"></i>
                                <span id="initiateRefundBtnText">Refund</span>
                            </button>
                        </div>

                        ${(order.returns && order.returns.length > 0) ? `
                        <!-- RETURN & EXCHANGE HISTORY -->
                        <div class="pos-return-history-box">
                            <div style="font-size:13px; font-weight:600; color:#1e293b; margin-bottom:8px;">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i> Return &amp; Exchange History (${order.returns.length})
                            </div>
                            ${order.returns.map(ret => {
                                let receiptUrl = "{{ route('posOrder.return.receipt', ':retId') }}".replace(':retId', ret.id);
                                let badgeClass = ret.return_type === 'exchange' ? 'pos-status-exchanged' : 'pos-status-full';
                                let badgeLabel = ret.return_type === 'exchange' ? 'Exchange' : 'Refund';
                                let netText = Number(ret.refunded_amount || 0) > 0
                                    ? `<span style="color:#b91c1c; font-weight:600;">Refunded $${Number(ret.refunded_amount).toFixed(2)} (${(ret.settlement_method || '').toUpperCase()})</span>`
                                    : (Number(ret.additional_paid_amount || 0) > 0
                                        ? `<span style="color:#15803d; font-weight:600;">Collected $${(Number(ret.additional_paid_amount) + Number(ret.processing_fee || 0)).toFixed(2)} (${(ret.settlement_method || '').toUpperCase()})</span>`
                                        : `<span style="color:#065f46; font-weight:600;">Even Exchange ($0.00)</span>`);
                                let netTax = Number(ret.net_tax_amount ?? (Number(ret.exchange_tax || 0) - Number(ret.returned_tax || 0)));
                                let taxLine = Math.abs(netTax) >= 0.01
                                    ? `<div style="color:#92400e; font-size:11px; margin-top:2px;">${netTax < 0 ? 'Tax Refunded' : 'Tax Collected'}: ${netTax < 0 ? '-' : '+'}$${Math.abs(netTax).toFixed(2)}</div>`
                                    : '';
                                return `
                                    <div class="pos-return-history-item">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <div>
                                                <strong>${ret.return_no}</strong>
                                                <span class="pos-status-pill ${badgeClass}">${badgeLabel}</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="javascript:void(0)" class="sendReturnEBillBtn" data-return-id="${ret.id}" data-return-no="${ret.return_no}" style="font-size:11px; font-weight:600; color:#111518; text-decoration:none;">
                                                    <i class="fa-regular fa-envelope"></i> E-Bill
                                                </a>
                                                <a href="${receiptUrl}" target="_blank" style="font-size:11px; font-weight:600; color:#0d6efd; text-decoration:none;">
                                                    <i class="fa-solid fa-receipt"></i> Receipt
                                                </a>
                                            </div>
                                        </div>
                                        <div style="color:#64748b; font-size:11px; margin-bottom:4px;">
                                            ${new Date(ret.created_at).toLocaleDateString('en-US')}
                                            ${ret.processed_by_user ? ' &bull; ' + ret.processed_by_user.name : ''}
                                        </div>
                                        <div>${netText}</div>
                                        ${taxLine}
                                    </div>
                                `;
                            }).join('')}
                        </div>
                        ` : ''}

                    </div>
                `;
            },

            error: function (xhr) {

                console.log(xhr.responseText);
                hideEncoreLoader();

                posAlert('error', 'Load Failed', xhr.responseJSON?.message || 'Failed to load order details.');
            }
        });
    });


// =========================
// SEARCH ORDER ID
// =========================

$('#searchId').on('keyup', function () {

    let value = $(this).val().toLowerCase().trim();

    $('.order-row').each(function () {

        let orderId = $(this)
            .find('.viewOrderDetails')
            .text()
            .toLowerCase();

        if (orderId.includes(value)) {

            $(this).attr('data-search', 'show');

        } else {

            $(this).attr('data-search', 'hide');
        }

    });

    currentPage = 1;

    displayRows(currentPage);

});

// =========================
// OPEN E-BILL MODAL
// =========================

$(document).on('click', '.openEBillModal', function () {

    let orderId = $(this).data('order-id');

    // SAVE CURRENT ORDER
    window.currentOrderForEmail = {
        id: orderId
    };

    console.log(window.currentOrderForEmail);

    // OPEN MODAL
    $('#emailModal').css('display', 'flex');

});

// =========================
// SEND RETURN / EXCHANGE E-BILL
// =========================

$(document).on('click', '.sendReturnEBillBtn', function () {
    let returnId = $(this).data('return-id');
    let returnNo = $(this).data('return-no');

    PosSwal.fire({
        icon: 'info',
        title: `Send Return E-Bill (${returnNo})`,
        text: 'Enter the customer email address to send the Return / Exchange E-Bill receipt.',
        input: 'email',
        inputPlaceholder: 'customer@email.com',
        showCancelButton: true,
        confirmButtonText: 'Send E-Bill',
        cancelButtonText: 'Cancel',
        inputValidator: (value) => {
            if (!value) {
                return 'Please enter a customer email address.';
            }
        }
    }).then((result) => {
        if (!result.isConfirmed || !result.value) return;

        let url = "{{ route('posOrder.return.sendEBill', ':retId') }}".replace(':retId', returnId);
        showEncoreLoader();

        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                email: result.value
            },
            success: function (res) {
                hideEncoreLoader();
                posAlert(
                    res.success === false ? 'error' : 'success',
                    res.success === false ? 'Sending Failed' : 'Return E-Bill Sent',
                    res.message || 'Return E-Bill sent successfully.'
                );
            },
            error: function (xhr) {
                hideEncoreLoader();
                posAlert('error', 'Sending Failed', xhr.responseJSON?.message || 'Failed to send Return E-Bill.');
            }
        });
    });
});

// =========================
// RETURN / REFUND ITEM SELECTION
// =========================

function updateRefundSelectionUI() {
    let $allCheckboxes = $('#rightBarContent .pos-order-item-checkbox:not(:disabled)');
    let $checked = $allCheckboxes.filter(':checked');
    let checkedCount = $checked.length;
    let totalCount = $allCheckboxes.length;

    // Highlight selected cards
    $('#rightBarContent .pos-order-item-card').each(function () {
        let isChecked = $(this).find('.pos-order-item-checkbox').is(':checked');
        $(this).toggleClass('is-selected', isChecked);
    });

    // Update Select All checkbox state
    let selectAllEl = document.getElementById('selectAllOrderItems');
    if (selectAllEl) {
        selectAllEl.checked = totalCount > 0 && checkedCount === totalCount;
        selectAllEl.indeterminate = checkedCount > 0 && checkedCount < totalCount;
    }

    // Update selected count label
    $('#selectedItemsCount').text(`${checkedCount} selected`);

    // Show / hide Refund button
    if (checkedCount > 0) {
        let label = checkedCount === 1 ? 'Refund (1 Item)' : `Refund (${checkedCount} Items)`;
        $('#initiateRefundBtnText').text(label);
        $('#refundActionContainer').show();
    } else {
        $('#initiateRefundBtnText').text('Refund');
        $('#refundActionContainer').hide();
    }
}

$(document).on('change', '#rightBarContent .pos-order-item-checkbox', function () {
    updateRefundSelectionUI();
});

$(document).on('change', '#selectAllOrderItems', function () {
    let isChecked = $(this).is(':checked');
    $('#rightBarContent .pos-order-item-checkbox:not(:disabled)').prop('checked', isChecked);
    updateRefundSelectionUI();
});

$(document).on('click', '#initiateRefundBtn', function () {
    let orderId = $(this).data('order-id');
    let selectedItemIds = [];

    $('#rightBarContent .pos-order-item-checkbox:checked').each(function () {
        selectedItemIds.push(Number($(this).data('item-id')));
    });

    if (selectedItemIds.length === 0) {
        posAlert('warning', 'No Items Selected', 'Please select at least one item to refund.');
        return;
    }

    let returnUrl = "{{ route('posOrder.return.create', ':id') }}".replace(':id', orderId);
    window.location.href = returnUrl + '?items=' + encodeURIComponent(selectedItemIds.join(','));
});

</script>

@endsection
