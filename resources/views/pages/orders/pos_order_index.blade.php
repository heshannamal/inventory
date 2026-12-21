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
    </style>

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
    </div>

    {{-- ===== Orders list ===== --}}
    <div class="op-card op-list">
        <div class="row g-2 align-items-center pb-3">
            <div class="col-6 col-md-4">
                <span class="text-secondary" id="orders_count" style="font-size: 15px;">0 Orders</span>
            </div>
            <div class="col-12 col-md-4 order-last order-md-0 d-flex justify-content-center">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="search_input" placeholder="Order Search" autocomplete="off">
                </div>
            </div>
            <div class="col-6 col-md-4"></div>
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

            // Initial load
            loadOrders(1);
        });
    </script>

@endsection
