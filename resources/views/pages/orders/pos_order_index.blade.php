@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">POS Orders</span>
    </div>
@endsection

@section('content')

    <style>
        /* ===== POS Orders page (Figma — same look as the Orders page) ===== */
        .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
        .op-card + .op-card { margin-top: 12px; }
        .op-list { min-height: calc(100vh - 200px); }

        /* Filter chips */
        .op-chip {
            --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
            display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
            background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px;
            font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
        }
        .op-chip:focus-within { border-color: #47D6B6; }
        .op-chip input, .op-chip select { border: 0; outline: 0; padding: 0; background-color: transparent; font-size: 13px; color: #333F48; cursor: pointer; }
        .op-chip select { appearance: none; max-width: 150px; padding-right: 14px; background: var(--chev) right center / 9px no-repeat; }
        .op-chip input::-webkit-calendar-picker-indicator { width: 9px; height: 9px; margin-left: 4px; background: var(--chev) center / 9px no-repeat; }
        .op-clear { font-size: 14px; }

        /* Search */
        .op-search { position: relative; width: 300px; max-width: 100%; }
        .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
        .op-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
        .op-search input:focus { border-bottom-color: #47D6B6; }

        /* Table */
        #recent_pending_table { min-width: 900px; margin: 0; }
        .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
        .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 10px !important; border: 0 !important; vertical-align: middle !important; white-space: nowrap; }
        #orders_table_body tr { border-bottom: 1px solid #ECEDEE; }
        #recent_pending_table th:nth-child(5), #recent_pending_table td:nth-child(5) { text-align: right; } /* Items */
        .text_link { color: #14191D; font-weight: 600; text-decoration: none; }
        .text_link:hover { color: #2fb698; }

        /* Status pills */
        .paid_card, .pending_card, .unfulfilled_card, .withdrawn_card { display: inline-block; padding: 2px 10px; border: 1px solid; border-radius: 20px; font-size: 12px; }
        .paid_card { color: #3BAA6B; background: #E8F8EE; border-color: #CDEFD9; }
        .pending_card, .unfulfilled_card { color: #E0A800; background: #FFF6D6; border-color: #FBE6A2; }
        .withdrawn_card { color: #7A8187; background: #EFF0F1; border-color: #E1E3E5; }

        /* Pagination */
        #pagination_container .page-link { color: #5C656D; font-size: 13px; }
        #pagination_container .active .page-link { background: #47D6B6; border-color: #47D6B6; color: #fff; }

        /* ===== Filters fit on ONE line, no scrollbar: dropdown chips share the width and shrink ===== */
        .op-filters { flex-wrap: nowrap !important; overflow: hidden !important; }
        .op-filters .op-chip { flex: 1 1 0; min-width: 0; overflow: hidden; }
        .op-filters .op-chip:has(input[type="date"]) { flex: 0 0 auto; }          /* dates keep their full width */
        .op-filters .op-chip select { flex: 1 1 auto; min-width: 48px; width: 100%; max-width: none !important; text-overflow: ellipsis; overflow: hidden; }   /* always room for "All" */
        .op-filters .op-chip { min-width: max-content; }   /* a chip never shrinks smaller than its label + short value */
        .op-filters .op-chip:has(select) { min-width: min-content; }   /* shrink, but never below: label + "All" */
        .op-filters .op-chip input[type="date"] { width: 104px; min-width: 104px; }   /* compact dates: no extra empty space */
        .op-filters #clear_filters, .op-filters #clear_filters_container, .op-filters .sa-clear { flex: 0 0 auto; position: static !important; margin-left: 8px; }
        @media (max-width: 1400px) {
            .op-filters { gap: 6px !important; }
            .op-filters .op-chip { padding: 4px 9px; font-size: 12px; }
            .op-filters .op-chip input, .op-filters .op-chip select { font-size: 12px; }
            .op-filters #clear_filters, .op-filters #clear_filters_btn, .op-filters .sa-clear { font-size: 12px !important; }
        }
        /* Tablets and phones: wrap neatly into rows instead */
        @media (max-width: 991.98px) {
            .op-filters { flex-wrap: wrap !important; }
            .op-filters .op-chip, .op-filters .op-chip:has(input[type="date"]) { flex: 1 1 calc(33.33% - 6px); }
        }
        @media (max-width: 575.98px) {
            .op-filters .op-chip, .op-filters .op-chip:has(input[type="date"]) { flex: 1 1 calc(50% - 6px); }
        }

        @media (max-width: 1440px) {
            .op-filters .op-chip input[type="date"] { width: 96px; min-width: 96px; }
            .op-filters .op-chip select { min-width: 44px; }
        }
        /* Too narrow for one line: wrap neatly instead of cutting words off */
        @media (max-width: 1199.98px) {
            .op-filters { flex-wrap: wrap !important; }
            .op-filters .op-chip:has(select) { flex: 0 0 auto; }
        }

        /* Laptop screens: Clear Filters becomes a small round "x" so the whole row fits on one line */
        @media (max-width: 1440px) {
            .op-filters { gap: 5px !important; }
            .op-filters .op-chip { padding: 4px 8px; }
            .op-filters .op-chip select { padding-right: 12px; background-size: 8px; }
            .op-filters .op-clear-text { display: none; }
            .op-filters #clear_filters, .op-filters #clear_filters_btn, .op-filters .sa-clear {
                display: inline-flex !important; align-items: center; justify-content: center;
                width: 28px; height: 28px; margin-left: 4px !important; padding: 0 !important;
                border: 1px solid #E1E3E5 !important; border-radius: 50% !important; background: #F4F5F6 !important;
            }
            .op-filters #clear_filters i, .op-filters #clear_filters_btn i, .op-filters .sa-clear i { margin: 0 !important; }
            .op-filters #clear_filters:hover, .op-filters #clear_filters_btn:hover, .op-filters .sa-clear:hover { border-color: #E5484D !important; }
        }

        /* Desktop: mobile-only parts hidden */
        .pos-mobile-head, .pos-mobile-filter { display: none; }

        /* =====================================================================
           MOBILE ONLY (up to 767px) 
           ===================================================================== */
        @media (max-width: 767.98px) {
            .pos-mobile-head { display: block; margin: 0 12px; padding: 16px 0 12px; font-size: 18px; font-weight: 600; color: #14191D; }
            .content-div > .op-card.op-filters, .content-div > .op-card.op-list { margin-left: 12px; margin-right: 12px; }

            /* filter card: 2 boxes per row, Delivery Method full width, then Clear + Filter */
            body .op-card.op-filters { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px !important; padding: 10px; border-radius: 8px; overflow: visible !important; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
            body .op-filters .op-chip, body .op-filters .op-chip:has(input[type="date"]), body .op-filters .op-chip:has(select) {
                position: relative; display: flex; min-width: 0 !important; height: 30px; margin: 0; padding: 0 !important;
                border: 1px solid #D6D8DA; border-radius: 4px; background: #fff; font-size: 0 !important; overflow: hidden;
            }
            body .op-filters .op-chip:nth-child(5) { grid-column: 1 / -1; }
            body .op-filters .op-chip input, body .op-filters .op-chip select {
                flex: 1 1 auto; width: 100% !important; min-width: 0 !important; max-width: none !important; height: 100%;
                padding: 0 8px !important; font-size: 12px !important; color: #14191D;
            }
            body .op-filters .op-chip select { padding-right: 24px !important; background-position: right 8px center !important; background-size: 9px !important; }
            /* field name shown inside the empty box */
            body .op-filters .op-chip::before {
                position: absolute; left: 1px; top: 1px; bottom: 1px; right: 26px; z-index: 1;
                display: flex; align-items: center; padding: 0 8px; background: #fff;
                font-size: 12px; color: #8A9198; pointer-events: none;
            }
            body .op-filters .op-chip:nth-child(1)::before { content: "Start Date"; }
            body .op-filters .op-chip:nth-child(2)::before { content: "End Date"; }
            body .op-filters .op-chip:nth-child(3)::before { content: "Payment Status"; }
            body .op-filters .op-chip:nth-child(4)::before { content: "Order Status"; }
            body .op-filters .op-chip:nth-child(5)::before { content: "Delivery Method"; }
            body .op-filters .op-chip.op-has-value::before { display: none; }

            body .op-filters #clear_filters, body .op-filters .pos-mobile-filter {
                display: inline-flex !important; align-items: center; justify-content: center;
                width: 100% !important; height: 32px !important; margin: 0 !important; padding: 0 12px !important;
                border-radius: 4px !important; font-size: 12px !important; text-transform: none !important;
            }
            body .op-filters #clear_filters { border: 1px solid #D6D8DA !important; background: #fff !important; color: #14191D !important; }
            body .op-filters #clear_filters .op-clear-text { display: inline !important; }
            body .op-filters #clear_filters i { margin-right: 6px !important; }
            body .op-filters .pos-mobile-filter { border: 1px solid #14191D; background: #14191D; color: #fff; font-weight: 600; }

            /* list area: search in its own card, then the count, then order cards */
            .content-div > .op-card.op-list { min-height: 0; margin-top: 12px; padding: 0; background: transparent; }
            .pos-toolbar { margin: 0 !important; padding-bottom: 0 !important; --bs-gutter-x: 0; }
            .pos-toolbar > [class*="col"] { padding: 0 !important; }
            .pos-toolbar > .pos-search-col { order: 1 !important; padding: 12px !important; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
            .pos-toolbar > .pos-count-col { order: 2 !important; flex: 0 0 100%; max-width: 100%; margin-top: 12px; }
            .pos-toolbar > .pos-empty-col { display: none; }
            .pos-toolbar #orders_count { font-size: 12px !important; color: #5C656D !important; }
            .op-search { width: 100%; }
            .op-search i { left: 12px; font-size: 13px; color: #5C656D; }
            .op-search input { height: 36px; padding: 0 10px 0 32px; border: 1px solid #E1E3E5; border-radius: 6px; background: #F4F5F6; font-size: 12px; }

            .op-list .recent_order { overflow: visible !important; margin-top: 8px; }
            #recent_pending_table, #recent_pending_table tbody { display: block; min-width: 0; width: 100%; }
            #recent_pending_table thead { display: none; }
            #orders_table_body > tr {
                display: flex; flex-wrap: wrap; align-items: center; gap: 6px;
                margin-bottom: 10px; padding: 12px; border: 0 !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08);
            }
            body #orders_table_body > tr > td { display: block; width: auto; padding: 0 !important; border: 0 !important; font-size: 12px !important; white-space: normal; text-align: left !important; }
            body #orders_table_body > tr > td[colspan] { flex: 1 1 100%; padding: 8px !important; text-align: center !important; }

            /* top line: order no (+ Returned badge), payment, fulfillment */
            #orders_table_body > tr > td:nth-child(1) { order: 1; flex: 1 1 auto; }
            #orders_table_body > tr > td:nth-child(1) .text_link { font-size: 14px; }
            #orders_table_body > tr > td:nth-child(1) .badge { padding: 2px 8px; border: 1px solid #F8C9CB; border-radius: 20px; background: #FDECEC !important; color: #E5484D !important; font-size: 10px !important; font-weight: 400; }
            #orders_table_body > tr > td:nth-child(6) { order: 2; }
            #orders_table_body > tr > td:nth-child(7) { order: 3; }
            body #orders_table_body > tr > td:nth-child(6) span, body #orders_table_body > tr > td:nth-child(7) span { min-width: 0 !important; padding: 1px 8px !important; font-size: 10px !important; }

            /* label (left) + value (right) rows */
            #orders_table_body > tr > td:nth-child(2),
            #orders_table_body > tr > td:nth-child(3),
            #orders_table_body > tr > td:nth-child(8) { flex: 0 0 100%; display: flex !important; justify-content: space-between; gap: 10px; color: #14191D !important; text-align: right !important; word-break: break-all; }
            #orders_table_body > tr > td:nth-child(2)::before,
            #orders_table_body > tr > td:nth-child(3)::before,
            #orders_table_body > tr > td:nth-child(8)::before { flex: 0 0 auto; color: #5C656D; text-align: left; word-break: normal; }
            #orders_table_body > tr > td:nth-child(2) { order: 4; }
            #orders_table_body > tr > td:nth-child(2)::before { content: "Date"; }
            #orders_table_body > tr > td:nth-child(3) { order: 5; }
            #orders_table_body > tr > td:nth-child(3)::before { content: "Customer"; }
            #orders_table_body > tr > td:nth-child(8) { order: 6; }
            #orders_table_body > tr > td:nth-child(8)::before { content: "Delivery Method"; }

            /* Total Amount + Item Quantity: two gray boxes */
            #orders_table_body > tr > td:nth-child(4) { order: 7; }
            #orders_table_body > tr > td:nth-child(5) { order: 8; }
            body #orders_table_body > tr > td:nth-child(4),
            body #orders_table_body > tr > td:nth-child(5) { flex: 1 1 0; min-width: 0; align-self: stretch; margin-top: 4px; padding: 6px 8px !important; border-radius: 4px; background: #F4F5F6 !important; color: #14191D !important; }
            #orders_table_body > tr > td:nth-child(4)::before,
            #orders_table_body > tr > td:nth-child(5)::before { display: block; margin-bottom: 2px; font-size: 11px; color: #5C656D; }
            #orders_table_body > tr > td:nth-child(4)::before { content: "Total Amount ($)"; }
            #orders_table_body > tr > td:nth-child(5)::before { content: "Item Quantity"; }
            #orders_table_body > tr > td:nth-child(4) small, #orders_table_body > tr > td:nth-child(5) small { font-size: 10px; }

            #pagination_container { justify-content: center !important; }
        }
    </style>

    {{-- Mobile only: page title (the top bar hides it on phones) --}}
    <div class="pos-mobile-head">POS Orders</div>

    {{-- ===== Filters ===== --}}
    {{-- No "Sales Channel" filter here: POS orders always use the Shop channel (posSalesChannelId) --}}
    <div class="op-card op-filters d-flex align-items-center gap-2">
        <label class="op-chip" for="start_date">
            Start Date | <input type="date" id="start_date" name="start_date">
        </label>
        <label class="op-chip" for="end_date">
            End Date | <input type="date" id="end_date" name="end_date">
        </label>
        <label class="op-chip" for="payment_status">
            Payment Status |
            <select id="payment_status">
                <option value="all">All</option>
                <option value="0">Not Paid</option>
                <option value="1">Paid</option>
                <option value="2">Partially Paid</option>
                <option value="3">Refunded</option>
            </select>
        </label>
        <label class="op-chip" for="status">
            Order Status |
            <select id="status">
                <option value="all">All</option>
                <option value="0">Unfulfilled</option>
                <option value="1">Fulfilled</option>
            </select>
        </label>
        <label class="op-chip" for="delivery_method">
            Delivery Method |
            <select id="delivery_method">
                <option value="all">All</option>
                @foreach ($shippingMethods as $method)
                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                @endforeach
            </select>
        </label>

        <button type="button" id="clear_filters" title="Clear Filters"
            class="btn btn-link op-clear p-0 ms-auto text-dark text-uppercase fw-bold text-decoration-none">
            <i class="fa-solid fa-xmark me-1"></i><span class="op-clear-text">Clear Filters</span>
        </button>
        {{-- mobile only: runs the same order search with the chosen filters --}}
        <button type="button" id="pos_mobile_filter" class="pos-mobile-filter">
            <i class="fa-solid fa-filter me-1"></i>Filter
        </button>
    </div>

    {{-- ===== Orders list ===== --}}
    <div class="op-card op-list">
        <div class="row g-2 align-items-center pb-3 pos-toolbar">
            <div class="col-6 col-md-4 pos-count-col">
                <span class="text-secondary" id="orders_count" style="font-size: 15px;">0 Orders</span>
            </div>
            <div class="col-12 col-md-4 order-last order-md-0 d-flex justify-content-center pos-search-col">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="search_input" placeholder="Order Search" autocomplete="off">
                </div>
            </div>
            <div class="col-6 col-md-4 pos-empty-col"></div>
        </div>

        <div class="recent_order overflow-auto">
            <table class="table" id="recent_pending_table">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Date</th>
                        <th scope="col" class="table_header_text">Customer</th>
                        <th scope="col" class="table_header_text text-end">Total Amount ($)</th>
                        <th scope="col" class="table_header_text">Items</th>
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text">Fulfillment Status</th>
                        <th scope="col" class="table_header_text">Delivery Method</th>
                    </tr>
                </thead>
                <tbody id="orders_table_body">
                    <tr>
                        <td colspan="8" class="text-center table_body_text_2 p-3">
                            <span class="spinner-border spinner-border-sm" role="status"></span> Loading...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="pagination_container" class="d-flex justify-content-end mt-3"></div>
    </div>

    @include('pages.orders.view')

    <script>
        const posSalesChannelId = {{ $posSalesChannelId ?? 4 }};
        $(document).ready(function () {
            let currentPage = 1;

            function loadOrders(page) {
                page = page || 1;
                currentPage = page;

                var startDate      = $('#start_date').val();
                var endDate        = $('#end_date').val();
                var paymentStatus  = $('#payment_status').val();
                var status         = $('#status').val();
                var deliveryMethod = $('#delivery_method').val();
                var search         = $('#search_input').val();

                $('#orders_table_body').html(
                    '<tr><td colspan="8" class="text-center table_body_text_2 p-3">' +
                    '<span class="spinner-border spinner-border-sm" role="status"></span> Loading...</td></tr>'
                );

                $.ajax({
                    url: "{{ route('orders.api.get_orders') }}",
                    type: 'GET',
                    data: {
                        page:           page,
                        start_date:     startDate,
                        end_date:       endDate,
                        payment_status: paymentStatus,
                        sales_channel:  posSalesChannelId,
                        status:         status,
                        delivery_method: deliveryMethod,
                        search:         search
                    },
                    success: function (response) {
                        $('#orders_count').text(response.total + ' Orders');

                        var tbody = $('#orders_table_body');
                        tbody.empty();

                        if (response.data.length === 0) {
                            tbody.append(
                                '<tr><td colspan="8" class="text-center table_body_text_2 p-3">No orders found</td></tr>'
                            );
                        } else {
                            $.each(response.data, function (index, item) {
                                var tr =
                                    '<tr style="border-bottom: 1px solid #DEDEDE;">' +
                                        '<td scope="col" class="table_body_text_2">' +
                                            '<a href="javascript:void(0);" class="text_link view-order" data-id="' + item.id + '">' +
                                                item.order_number +
                                            '</a>' +
                                        '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.date + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.customer + '</td>' +
                                        '<td scope="col" class="table_body_text_2" style="text-align: right;">' + item.sub_total + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.items_count + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.payment_status_html + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.fulfillment_status_html + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.delivery_method + '</td>' +
                                    '</tr>';
                                tbody.append(tr);
                            });
                        }

                        renderPagination(response);
                    },
                    error: function (xhr) {
                        $('#orders_table_body').html(
                            '<tr><td colspan="8" class="text-center table_body_text_2 p-3 text-danger">Error loading orders. Please try again.</td></tr>'
                        );
                        console.log(xhr.responseText);
                    }
                });
            }

            function renderPagination(response) {
                var container = $('#pagination_container');
                container.empty();

                if (response.last_page <= 1) return;

                var html = '<ul class="pagination pagination-sm">';

                // Prev
                if (response.current_page > 1) {
                    html += '<li class="page-item"><a class="page-link" href="#" data-page="' + (response.current_page - 1) + '">&laquo;</a></li>';
                } else {
                    html += '<li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>';
                }

                // Page numbers (show up to 7 around current page)
                var startPage = Math.max(1, response.current_page - 3);
                var endPage   = Math.min(response.last_page, response.current_page + 3);

                if (startPage > 1) {
                    html += '<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>';
                    if (startPage > 2) {
                        html += '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
                    }
                }

                for (var i = startPage; i <= endPage; i++) {
                    if (i === response.current_page) {
                        html += '<li class="page-item active"><a class="page-link" href="#">' + i + '</a></li>';
                    } else {
                        html += '<li class="page-item"><a class="page-link" href="#" data-page="' + i + '">' + i + '</a></li>';
                    }
                }

                if (endPage < response.last_page) {
                    if (endPage < response.last_page - 1) {
                        html += '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
                    }
                    html += '<li class="page-item"><a class="page-link" href="#" data-page="' + response.last_page + '">' + response.last_page + '</a></li>';
                }

                // Next
                if (response.current_page < response.last_page) {
                    html += '<li class="page-item"><a class="page-link" href="#" data-page="' + (response.current_page + 1) + '">&raquo;</a></li>';
                } else {
                    html += '<li class="page-item disabled"><a class="page-link" href="#">&raquo;</a></li>';
                }

                html += '</ul>';
                container.html(html);
            }

            // Pagination click
            $(document).on('click', '.page-link', function (e) {
                e.preventDefault();
                var page = $(this).data('page');
                if (page) {
                    loadOrders(page);
                }
            });

            // Filter change events
            $('#start_date, #end_date, #payment_status, #status, #delivery_method').on('change', function () {
                loadOrders(1);
            });

            // Search with debounce
            var searchTimeout;
            $('#search_input').on('keyup', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function () {
                    loadOrders(1);
                }, 500);
            });

            // Clear filters
            $('#clear_filters').on('click', function () {
                $('#start_date').val('');
                $('#end_date').val('');
                $('#payment_status').val('all');
                $('#status').val('all');
                $('#delivery_method').val('all');
                $('#search_input').val('');
                loadOrders(1);
            });

            // Mobile only (UI): the field name shows inside an empty filter box, like a placeholder
            function markFilledFilters() {
                $('.op-filters .op-chip').each(function () {
                    var v = $(this).find('input, select').val();
                    $(this).toggleClass('op-has-value', !!v && v !== 'all');
                });
            }
            $('#start_date, #end_date, #payment_status, #status, #delivery_method').on('change input', markFilledFilters);
            $('#clear_filters').on('click', function () { setTimeout(markFilledFilters, 0); });
            $('#pos_mobile_filter').on('click', function () { loadOrders(1); });
            markFilledFilters();

            // Initial load
            loadOrders(1);
        });
    </script>

@endsection
