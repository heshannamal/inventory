@extends('layouts.app')

@section('content')


    <style>
        /* ===== Orders Report  ===== */
        .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
        .or-gap { margin-top: 12px; }
        .rp-list { display: flex; flex-direction: column; min-height: calc(100vh - 330px); }

        /* Summary cards */
        .or-stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; }
        .or-stat { background: #fff; border-radius: 6px; padding: 10px 12px; }
        .or-stat-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
        .or-stat-title { font-size: 12px; font-weight: 400; color: #14191D; text-transform: uppercase; white-space: nowrap; }
        .or-tag { width: 14px; height: 6px; border-radius: 2px; }
        .or-tag-green { background: #3BAA6B; } .or-tag-yellow { background: #F2B300; } .or-tag-red { background: #D91F26; }
        .or-boxes { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .or-box { display: flex; flex-direction: column; gap: 2px; padding: 6px 8px; border-radius: 4px; background: #F4F5F6; min-width: 0; }
        .or-box-year { background: #E6F6F1; }
        .or-box-label { font-size: 11px; color: #5C656D; white-space: nowrap; }
        .or-box-value { font-size: 18px; font-weight: 600; color: #14191D; line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Filter chips: "Label | Value v" */
        .op-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .op-chip {
            --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
            display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
            background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px;
            font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
        }
        .op-chip:focus-within { border-color: #47D6B6; }
        .or-range { display: inline-flex; gap: 8px; cursor: pointer; }
        .or-date { color: #333F48; padding-right: 14px; background: var(--chev) right center / 9px no-repeat; }
        .rp-clear { display: inline-flex; align-items: center; gap: 6px; margin-left: auto; padding: 0; border: 0; background: none; color: #14191D; font-size: 12px; text-transform: uppercase; white-space: nowrap; cursor: pointer; }
        .rp-clear:hover { color: #E5484D; }

        /* Toolbar: selected | search | export */
        .rp-toolbar { padding-bottom: 10px; border-bottom: 1px solid #ECEDEE; }
        .rp-count { font-size: 13px; color: #5C656D; }
        .op-search { position: relative; width: 100%; max-width: 320px; margin: 0 auto; }
        .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 14px; }
        .op-search input { width: 100%; padding: 6px 6px 6px 22px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 13px; color: #14191D; }
        .op-search input:focus { border-bottom-color: #47D6B6; }
        .cm-btn-outline {
            display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; font-size: 12px; text-transform: uppercase;
            color: #8A9198; background: #F4F5F6; border: 1px solid #D6D8DA; border-radius: 4px; cursor: pointer; white-space: nowrap;
        }
        .cm-btn-outline:hover { color: #14191D; border-color: #B3B3B3; }
        .cm-btn-outline:disabled { opacity: .6; cursor: default; }

        /* Table */
        .rp-table { margin: 0; }
        .rp-table thead th { white-space: nowrap; vertical-align: middle; }
        .rp-table td { white-space: nowrap; }
        .rp-table input[type="checkbox"] { accent-color: #47D6B6; }
        .rp-table .order-row:hover { background: #FAFBFB; }
        .or-id { color: #14191D; font-weight: 500; }
        body .rp-table .table_header_text { font-size: 12px !important; padding: 10px 8px !important; }
        body .rp-table .table_body_text_2 { font-size: 13px !important; padding: 9px 8px !important; }
        @media (max-width: 1440px) { body .rp-table .table_body_text_2 { font-size: 12px !important; } }

        /* Footer: "Showing 1 - 15 of 40 results" + pages */
        #pagination-container { margin-top: auto; padding-top: 14px; display: flex; justify-content: space-between; align-items: center; }
        .rp-showing { font-size: 12px; color: #8A9198; }
        #pagination-controls { display: flex; align-items: center; gap: 6px; }
        #pagination-controls .or-page {
            min-width: 28px; height: 28px; padding: 0 8px; display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid transparent; border-radius: 4px; background: none; color: #8A9198; font-size: 12px; cursor: pointer;
        }
        #pagination-controls .or-page:hover:not(:disabled) { background: #F4F5F6; }
        #pagination-controls .or-page.active { border-color: #D6D8DA; background: #F4F5F6; color: #14191D; }
        #pagination-controls .or-page:disabled { color: #D0D3D6; cursor: default; }
        #pagination-controls .or-dots { color: #8A9198; font-size: 12px; padding: 0 2px; }

        .daterangepicker { border-radius: 8px !important; font-size: 13px; }

        @media (max-width: 1199.98px) { .or-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 767.98px)  { .or-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 479.98px)  { .or-stats { grid-template-columns: 1fr; } }
    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">Orders Report</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('dashboard') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Home
        </a>
    @endsection

    {{-- <div class="col-lg-12" style="padding: 0px 10px;">
        <div class="row" style="margin: unset">


            <div class="ml-auto col-auto">
                <select name="top_main_cards" id="top_main_cards" class="top_main_cards">
                    <option value="this_month" selected>This Month</option>
                    <option value="this_year" selected>This Year</option>
                </select>
            </div>
        </div>
    </div> --}}

    {{-- ===== Summary cards ===== --}}
    <div class="or-stats">
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">All Orders</span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="all-orders-month">0</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="all-orders-year">0</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Total Sales</span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="total-sales-month">0</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="total-sales-year">0</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Completed Orders</span><span class="or-tag or-tag-green"></span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="complete-orders-month">0</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="complete-orders-year">0</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Pending Orders</span><span class="or-tag or-tag-yellow"></span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="pending-orders-month">0</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="pending-orders-year">0</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Cancel Orders</span><span class="or-tag or-tag-red"></span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="cancel-orders-month">0</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="cancel-orders-year">0</span></div>
            </div>
        </div>
    </div>

    {{-- ===== Filters ===== --}}
    <div class="op-card op-filters or-gap">
        {{-- one date-range picker, shown as two chips: From | To --}}
        <div class="or-range" id="selected-range" title="Select date range">
            <span class="op-chip">From | <span class="or-date" id="range-from">mm/dd/yyyy</span></span>
            <span class="op-chip">To | <span class="or-date" id="range-to">mm/dd/yyyy</span></span>
        </div>

        <label class="op-chip" for="sales_channel_id">
            Sales Channel |
            <select name="sales_channel_id" id="sales_channel_id">
                <option value="">All</option>
                @foreach($salesChannnels as $salesChannnel)
                    <option value="{{ $salesChannnel->id }}">{{ $salesChannnel->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="op-chip" for="fulfillment_status">
            Order Status |
            <select name="fulfillment_status" id="fulfillment_status">
                <option value="">All</option>
                <option value="0">Unfulfilled</option>
                <option value="1">Fulfilled</option>
            </select>
        </label>

        <label class="op-chip" for="shipping_method_id">
            Delivery Method |
            <select name="shipping_method_id" id="shipping_method_id">
                <option value="">All</option>
                @foreach($shippingMethods as $shippingMethod)
                    <option value="{{ $shippingMethod->id }}">{{ $shippingMethod->name }}</option>
                @endforeach
            </select>
        </label>

        <button type="button" id="or_clear_filters" class="rp-clear" title="Clear Filters">
            <i class="fa fa-times"></i> Clear Filters
        </button>
    </div>

    {{-- ===== Orders list ===== --}}
    <div class="op-card rp-list or-gap">
        <div class="row g-2 align-items-center rp-toolbar">
            <div class="col-6 col-md-3">
                <span class="rp-count"><span id="or_selected_count">0</span> Selected</span>
            </div>
            <div class="col-12 col-md-6 order-3 order-md-2">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" name="search" id="search" placeholder="Order Search">
                </div>
            </div>
            <div class="col-6 col-md-3 order-2 order-md-3 text-end">
                <button type="button" class="cm-btn-outline export-btn" onclick="exportOrders()"><i class="fa fa-download"></i> <span class="export-text">Export</span></button>
            </div>
        </div>

        <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center rp-table" id="recent_pending_table" style="min-width: 100%;">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text" style="width: 40px; text-align: center;">
                            <input type="checkbox" id="selectAll" />
                        </th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Date</th>
                        <th scope="col" class="table_header_text">Customer</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Total Amount ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Items</th>
                        <th scope="col" class="table_header_text">Sales Channel</th>
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text">Fulfilment Status</th>
                        <th scope="col" class="table_header_text">Delivery Method</th>
                    </tr>
                </thead>

                <tbody id="pending_orders">
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 20px;" class="table_body_text_2">
                            <span>Loading orders...</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="pagination-container">
            <span class="rp-showing" id="pagination-info">Showing 0 - 0 of 0 results</span>
            <div id="pagination-controls">
                <!-- Pagination buttons will be inserted here -->
            </div>
        </div>
    </div>

    {{-- <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row" style="margin: unset">

                <div class="col-md-3 col-sm-12 justify-content-end mb-1 mt-1 d-flex align-items-center padding_5px_lr d-block d-md-none" style="padding: unset;">
                    <div class="justify-content-end row" style="margin: unset;">
                        <div class="col-auto">
                            <button class="gray_button export-btn" onclick="exportOrders()">Export</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-8 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr" style="margin: unset;">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Select Date Range |</span>
                        <div class="calendar_div col-sm-7 p-0" style="display: flex; align-items: center; gap: 6px;">
                            <i class="fa fa-calendar" style="color: #47D6B6;"></i>
                            <span id="selected-range" style="cursor: pointer;"></span>
                        </div>
                    </div>

                </div>
                <div class="col-md-6 col-sm-12 d-flex align-items-center justify-content-center mb-1 mt-1 padding_5px_lr">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" name="search" id="search" class="form-control" placeholder="Search items..."
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>

                <div class="col-md-3 col-sm-12 justify-content-end mb-1 mt-1 d-flex align-items-center padding_5px_lr d-none d-md-block" style="padding: unset;">
                    <div class="justify-content-end row" style="margin: unset;">
                        <div class="col-auto">
                            <button class="gray_button export-btn" onclick="exportOrders()">Export</button>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mt-3" style="margin: unset">
                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-4 p-0 text-end">Sales Channel |</span>
                        <select class="filter_text col-sm-8 p-0" name="sales_channel_id" id="sales_channel_id">
                            <option class="filter_text" value="">All</option>
                            @foreach($salesChannnels as $salesChannnel)
                                <option class="filter_text" value="{{ $salesChannnel->id }}">{{ $salesChannnel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-4 p-0 text-end">Order Status |</span>
                        <select class="filter_text col-sm-8 p-0" name="fulfillment_status" id="fulfillment_status">
                            <option class="filter_text" value="">All</option>
                            <option class="filter_text" value="0">Unfulfilled</option>
                            <option class="filter_text" value="1">Fulfilled</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-4 p-0 text-end">Delivery Method |</span>
                        <select class="filter_text col-sm-8 p-0" name="shipping_method_id" id="shipping_method_id">
                            <option class="filter_text" value="">All</option>
                            @foreach($shippingMethods as $shippingMethod)
                                <option class="filter_text" value="{{ $shippingMethod->id }}">{{ $shippingMethod->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

        </div>
    </div> --}}

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Moment.js -->
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

    <!-- Daterangepicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        let currentPage = 1;
        let currentStartDate = null;
        let currentEndDate = null;
        const perPage = 15;

        // date range selection, filters + initial load
        $(function () {
            // Default start = today, end = 30 days from today
            const start = moment();
            const end = moment().add(30, 'days');

            currentStartDate = start.format('YYYY-MM-DD');
            currentEndDate = end.format('YYYY-MM-DD');

            function updateDisplay(start, end) {
                $('#range-from').text(start.format('MM/DD/YYYY'));
                $('#range-to').text(end.format('MM/DD/YYYY'));
                currentStartDate = start.format('YYYY-MM-DD');
                currentEndDate = end.format('YYYY-MM-DD');
                currentPage = 1; // Reset to first page when date changes
                loadOrders();
            }

            $('#selected-range').daterangepicker({
                startDate: start,
                endDate: end,
                opens: 'right',
                showDropdowns: true,
                alwaysShowCalendars: true,
                linkedCalendars: false,
                autoUpdateInput: false,
                locale: {
                    format: 'DD MMM YY',
                    cancelLabel: 'Clear'
                }
            }, function (start, end) {
                updateDisplay(start, end);
            });

            $('#sales_channel_id, #fulfillment_status, #shipping_method_id').select2({
                allowClear: true,
                placeholder: 'All',
                width: 'resolve'
            });

            // Initialize Select2 filters
            // $('#customer_id').select2({
            //     allowClear: true,
            //     placeholder: 'All',
            //     width: 'resolve',
            //     ajax: {
            //         url: '{{ route("order_report.api.customers") }}',
            //         dataType: 'json',
            //         delay: 250,
            //         data: function (params) {
            //             return {
            //                 search: params.term,
            //                 page: params.page || 1
            //             };
            //         },
            //         processResults: function (data) {
            //             return {
            //                 results: data.results
            //             };
            //         },
            //         cache: true
            //     },
            //     minimumInputLength: 1
            // });

            // $('#product_id').select2({
            //     allowClear: true,
            //     placeholder: 'All',
            //     width: 'resolve',
            //     ajax: {
            //         url: '{{ route("order_report.api.products") }}',
            //         dataType: 'json',
            //         delay: 250,
            //         data: function (params) {
            //             return {
            //                 search: params.term,
            //                 page: params.page || 1
            //             };
            //         },
            //         processResults: function (data) {
            //             return {
            //                 results: data.results
            //             };
            //         },
            //         cache: true
            //     },
            //     minimumInputLength: 1
            // });

            // $('#sub_product_id').select2({
            //     allowClear: true,
            //     placeholder: 'All',
            //     width: 'resolve',
            //     ajax: {
            //         url: '{{ route("order_report.api.sub_products") }}',
            //         dataType: 'json',
            //         delay: 250,
            //         data: function (params) {
            //             return {
            //                 search: params.term,
            //                 page: params.page || 1
            //             };
            //         },
            //         processResults: function (data) {
            //             return {
            //                 results: data.results
            //             };
            //         },
            //         cache: true
            //     },
            //     minimumInputLength: 1
            // });

            // Reload orders when filters change
            $('#search, #sales_channel_id, #fulfillment_status, #shipping_method_id')
                .on('change', function () {
                    currentPage = 1;
                    loadOrders();
                });

            // Clear Filters: search, dropdowns and date range back to the default (today -> +30 days)
            $('#or_clear_filters').on('click', function () {
                $('#search').val('');
                $('#sales_channel_id, #fulfillment_status, #shipping_method_id').val('').trigger('change.select2');
                const s = moment();
                const e = moment().add(30, 'days');
                const picker = $('#selected-range').data('daterangepicker');
                if (picker) { picker.setStartDate(s); picker.setEndDate(e); }
                updateDisplay(s, e);
            });

            // Set initial range display and load orders
            updateDisplay(start, end);
        });

        // Load orders from API
        function loadOrders() {
            const tbody = $('#pending_orders');
            tbody.html('<tr><td colspan="10" style="text-align: center; padding: 20px;" class="table_body_text_2"><span>Loading orders...</span></td></tr>');

            $.ajax({
                url: '{{ route("order_report.api.orders") }}',
                method: 'GET',
                data: {
                    start_date: currentStartDate,
                    end_date: currentEndDate,
                    page: currentPage,
                    per_page: perPage,
                    search: $('#search').val(),
                    // customer_id: $('#customer_id').val(),
                    sales_channel_id: $('#sales_channel_id').val(),
                    fulfillment_status: $('#fulfillment_status').val(),
                    shipping_method_id: $('#shipping_method_id').val(),
                    // product_id: $('#product_id').val(),
                    // sub_product_id: $('#sub_product_id').val()
                },
                success: function (response) {
                    displayOrders(response.data);
                    updatePagination(response);
                    updateOrderCount(response.total);
                },
                error: function (xhr) {
                    tbody.html('<tr><td colspan="10" style="text-align: center; padding: 20px; color: red;" class="table_body_text_2"><span>Error loading orders. Please try again.</span></td></tr>');
                    console.error('Error loading orders:', xhr);
                }
            });
        }

        // Display orders in table
        function displayOrders(orders) {
            // console.log(orders);

            const tbody = $('#pending_orders');

            if (!orders || orders.length === 0) {
                tbody.html('<tr><td colspan="10" style="text-align: center; padding: 20px;" class="table_body_text_2"><span>No orders found for the selected date range.</span></td></tr>');
                return;
            }

            let html = '';
            orders.forEach(function (order) {
                const orderId = order.id;
                const displayId = '#' + (orderId ?? '');
                const orderDate = order.created_at ? moment(order.created_at).format('DD MMM, YYYY') : '-';

                const user = order.user_details || order.userDetails || {};
                const customer = user.email || user.name || '-';

                const hasReturns = Boolean(order.has_returns);
                let returnBadge = '';
                if (order.return_status === 'full') {
                    returnBadge = ' <span class="badge bg-danger" style="font-size:10px;">Returned</span>';
                } else if (order.return_status === 'partial') {
                    returnBadge = ' <span class="badge bg-warning text-dark" style="font-size:10px;">Partial Return</span>';
                } else if (order.return_status === 'exchanged') {
                    returnBadge = ' <span class="badge bg-info text-dark" style="font-size:10px;">Exchanged</span>';
                }

                const origSub = parseFloat(order.sub_total || 0).toFixed(2);
                const netSub = parseFloat(order.net_sub_total ?? order.sub_total ?? 0).toFixed(2);
                const refundedAmt = parseFloat(order.refunded_amount || 0);
                const totalAmountHtml = hasReturns
                    ? '<strong>' + netSub + '</strong><br><small style="color:#64748b;">Sale: ' + origSub + (refundedAmt > 0 ? ' | <span style="color:#b91c1c;">Ref: -' + refundedAmt.toFixed(2) + '</span>' : '') + '</small>'
                    : origSub;

                const itemsCount = hasReturns
                    ? (order.net_items_count ?? order.items_count ?? 0) + ' items <small style="color:#b91c1c;">(Ret: ' + (order.returned_items_count || 0) + ')</small>'
                    : (order.items_count || 0) + ' items';

                const paymentStatus = order.payment_status;
                let paymentStatusText = 'Unknown';
                let paymentStatusClass = 'withdrawn_card';
                if (paymentStatus === 0 || paymentStatus === '0') {
                    paymentStatusText = 'Pending';
                    paymentStatusClass = 'pending_card';
                } else if (paymentStatus === 1 || paymentStatus === '1') {
                    paymentStatusText = 'Paid';
                    paymentStatusClass = 'paid_card';
                } else if (paymentStatus === 2 || paymentStatus === '2') {
                    paymentStatusText = 'Refunded';
                    paymentStatusClass = 'withdrawn_card';
                }

                const fulfillmentStatus = order.fulfillment_status;
                let fulfillmentText = 'Unknown';
                let fulfillmentClass = 'unfulfilled_card';
                if (fulfillmentStatus === 0 || fulfillmentStatus === '0') {
                    fulfillmentText = 'Unfulfilled';
                    fulfillmentClass = 'unfulfilled_card';
                } else if (fulfillmentStatus === 1 || fulfillmentStatus === '1') {
                    fulfillmentText = 'Fulfilled';
                    fulfillmentClass = 'paid_card';
                }

                const shippingMethod = order.shipping_method_detail || order.shippingMethodDetail || {};
                const deliveryMethod = shippingMethod.name || 'N/A';

                const salesChannelObj = order.sales_channel || order.salesChannel || {};
                const salesChannelName = salesChannelObj.name || '-';

                html += '<tr class="order-row" data-order-id="' + orderId + '" style="border-bottom: 1px solid #DEDEDE; cursor: pointer;">';
                html += '<td style="text-align:center;"><input type="checkbox" class="rowCheckbox" /></td>';
                html += '<td scope="col" class="table_body_text_2"><span class="or-id">' + displayId + '</span>' + returnBadge + '</td>';
                html += '<td scope="col" class="table_body_text_2">' + orderDate + '</td>';
                html += '<td scope="col" class="table_body_text_2">' + customer + '</td>';
                html += '<td scope="col" class="table_body_text_2" style="text-align: right;">' + totalAmountHtml + '</td>';
                html += '<td scope="col" class="table_body_text_2" style="text-align: right;">' + itemsCount + '</td>';
                html += '<td scope="col" class="table_body_text_2">' + salesChannelName + '</td>';
                html += '<td scope="col" class="table_body_text_2"><span class="' + paymentStatusClass + '">' + paymentStatusText + '</span></td>';
                html += '<td scope="col" class="table_body_text_2"><span class="' + fulfillmentClass + '">' + fulfillmentText + '</span></td>';
                html += '<td scope="col" class="table_body_text_2">' + deliveryMethod + '</td>';
                html += '</tr>';
            });

            tbody.html(html);
            $('#selectAll').prop('checked', false);
            updateSelectedCount();
        }

        // "0 Selected" in the toolbar
        function updateSelectedCount() {
            $('#or_selected_count').text($('.rowCheckbox:checked').length);
        }

        // Update pagination controls
        function updatePagination(response) {
            const container = $('#pagination-controls');
            const info = $('#pagination-info');

            // Update pagination info
            if (response.total > 0) {
                info.text('Showing ' + response.from + ' - ' + response.to + ' of ' + response.total + ' results');
            } else {
                info.text('No results found');
            }

            let html = '';
            const current = response.current_page;
            const lastPage = response.last_page;

            if (!response.total) {
                container.html('');
                return;
            }

            // Previous button
            if (current > 1) {
                html += '<button class="or-page" onclick="goToPage(' + (current - 1) + ')">&lsaquo;</button>';
            } else {
                html += '<button class="or-page" disabled>&lsaquo;</button>';
            }

            // Page numbers
            let startPage = Math.max(1, current - 2);
            let endPage = Math.min(lastPage, current + 2);

            if (startPage > 1) {
                html += '<button class="or-page" onclick="goToPage(1)">1</button>';
                if (startPage > 2) {
                    html += '<span class="or-dots">...</span>';
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                if (i === current) {
                    html += '<button class="or-page active">' + i + '</button>';
                } else {
                    html += '<button class="or-page" onclick="goToPage(' + i + ')">' + i + '</button>';
                }
            }

            if (endPage < lastPage) {
                if (endPage < lastPage - 1) {
                    html += '<span class="or-dots">...</span>';
                }
                html += '<button class="or-page" onclick="goToPage(' + lastPage + ')">' + lastPage + '</button>';
            }

            // Next button
            if (current < lastPage) {
                html += '<button class="or-page" onclick="goToPage(' + (current + 1) + ')">&rsaquo;</button>';
            } else {
                html += '<button class="or-page" disabled>&rsaquo;</button>';
            }

            container.html(html);
        }

        // Update order count
        function updateOrderCount(total) {
            $('#order-count').text(total + ' Order' + (total !== 1 ? 's' : ''));
        }

        // Go to specific page
        function goToPage(page) {
            currentPage = page;
            loadOrders();
            // Scroll to top of table
            $('html, body').animate({
                scrollTop: $('#recent_pending_table').offset().top - 100
            }, 300);
        }

        // Toggle all checkboxes when header checkbox clicked
        $(document).on('change', '#selectAll', function () {
            const isChecked = this.checked;
            $('.rowCheckbox').prop('checked', isChecked);
            updateSelectedCount();
        });

        // If any single row checkbox changes → update header checkbox state
        $(document).on('change', '.rowCheckbox', function () {
            const all = $('.rowCheckbox').length;
            const checked = $('.rowCheckbox:checked').length;
            $('#selectAll').prop('checked', all > 0 && all === checked);
            updateSelectedCount();
        });

        // Load order items when an order row is clicked
        $(document).on('click', '.order-row', function (e) {
            // Ignore clicks on checkboxes
            if ($(e.target).is('input, button, a, select, label')) {
                return;
            }

            const $row = $(this);
            const orderId = $row.data('order-id');

            // If details row already exists → toggle
            const existingDetailsRow = $('#order-items-row-' + orderId);
            if (existingDetailsRow.length) {
                existingDetailsRow.toggle();
                return;
            }

            // Insert a loading row
            const loadingRow = $('<tr id="order-items-row-' + orderId + '"><td colspan="10" class="table_body_text_2" style="background-color:#f9f9f9;"><span>Loading items...</span></td></tr>');
            $row.after(loadingRow);

            $.ajax({
                url: '{{ route("order_report.api.order_items", ["orderId" => ":id"]) }}'.replace(':id', orderId),
                method: 'GET',
                success: function (response) {
                    const items = response.data || [];
                    if (items.length === 0) {
                        loadingRow.find('span').text('No items found for this order.');
                        return;
                    }

                    let innerHtml = '<div style="padding:10px 5px;">';
                    innerHtml += '<table class="table table-sm" style="margin:0;">';
                    innerHtml += '<thead>';
                    innerHtml += '<tr>';
                    innerHtml += '<th class="table_header_text">Product</th>';
                    innerHtml += '<th class="table_header_text">Sub Product</th>';
                    innerHtml += '<th class="table_header_text">Size</th>';
                    innerHtml += '<th class="table_header_text">Color</th>';
                    innerHtml += '<th class="table_header_text" style="text-align:right;">Qty</th>';
                    innerHtml += '<th class="table_header_text" style="text-align:right;">Unit Price</th>';
                    innerHtml += '<th class="table_header_text" style="text-align:right;">Total</th>';
                    innerHtml += '</tr>';
                    innerHtml += '</thead>';
                    innerHtml += '<tbody>';

                    items.forEach(function (item) {
                        const product = (item.product_detail || item.productDetail || {}).product_name || '-';
                        const subProduct = (item.sub_product_detail || item.subProductDetail || {}).product_name || '-';
                        const size = (item.size_detail || item.sizeDetail || {}).size_name || '-';
                        const color = (item.color_detail || item.colorDetail || {}).pantone_code || '-';
                        const qty = item.quantity ?? item.qty ?? 0;
                        const unitPrice = parseFloat(item.unit_price || 0).toFixed(2);
                        const totalPrice = parseFloat(item.total_price || 0).toFixed(2);

                        innerHtml += '<tr>';
                        innerHtml += '<td class="table_body_text_2">' + product + '</td>';
                        innerHtml += '<td class="table_body_text_2">' + subProduct + '</td>';
                        innerHtml += '<td class="table_body_text_2">' + size + '</td>';
                        innerHtml += '<td class="table_body_text_2">' + color + '</td>';
                        innerHtml += '<td class="table_body_text_2" style="text-align:right;">' + qty + '</td>';
                        innerHtml += '<td class="table_body_text_2" style="text-align:right;">$' + unitPrice + '</td>';
                        innerHtml += '<td class="table_body_text_2" style="text-align:right;">$' + totalPrice + '</td>';
                        innerHtml += '</tr>';
                    });

                    innerHtml += '</tbody></table></div>';

                    loadingRow.find('td').html(innerHtml);
                },
                error: function (xhr) {
                    loadingRow.find('span').text('Error loading items. Please try again.');
                    console.error('Error loading order items:', xhr);
                }
            });
        });

        // Export orders (with full item details) to Excel for the selected date range
        function exportOrders() {
            if (!currentStartDate || !currentEndDate) {
                alert('Please select a date range before exporting.');
                return;
            }

            const exportBtn = $('.export-btn');
            const exportText = exportBtn.find('.export-text');
            const originalText = exportText.text();
            exportBtn.prop('disabled', true);
            exportText.text('Exporting...');

            const params = new URLSearchParams();
            params.append('start_date', currentStartDate);
            params.append('end_date', currentEndDate);

            // Include current filters in export
            // const customerId = $('#customer_id').val();
            const search = $('#search').val();
            const salesChannelId = $('#sales_channel_id').val();
            const fulfillmentStatus = $('#fulfillment_status').val();
            const shippingMethodId = $('#shipping_method_id').val();
            const productId = $('#product_id').val();
            const subProductId = $('#sub_product_id').val();

            // if (customerId) params.append('customer_id', customerId);
            if (search) params.append('search', search);
            if (salesChannelId) params.append('sales_channel_id', salesChannelId);
            // if (paymentStatus !== null && paymentStatus !== '') params.append('payment_status', paymentStatus);
            if (fulfillmentStatus !== null && fulfillmentStatus !== '') params.append('fulfillment_status', fulfillmentStatus);
            if (shippingMethodId) params.append('shipping_method_id', shippingMethodId);
            // if (productId) params.append('product_id', productId);
            // if (subProductId) params.append('sub_product_id', subProductId);

            const exportUrl = '{{ route("order_report.export") }}' + '?' + params.toString();

            const link = document.createElement('a');
            link.href = exportUrl;
            link.download = '';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            setTimeout(function () {
                exportBtn.prop('disabled', false);
                exportText.text(originalText);
            }, 1000);
        }
    // Load summary statistics for cards
        function loadSummary() {
            $.ajax({
                url: '{{ route("order_report.api.summary") }}',
                method: 'GET',
                success: function(response) {
                    $('#all-orders-month').text(response.all.month);
                    $('#all-orders-year').text(response.all.year);
                    $('#total-sales-month').text('$' + response.sales.month.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                    $('#total-sales-year').text('$' + response.sales.year.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                    $('#complete-orders-month').text(response.complete.month);
                    $('#complete-orders-year').text(response.complete.year);
                    $('#pending-orders-month').text(response.pending.month);
                    $('#pending-orders-year').text(response.pending.year);
                    $('#cancel-orders-month').text(response.cancel.month);
                    $('#cancel-orders-year').text(response.cancel.year);
                },
                error: function(xhr) {
                    console.error('Error loading summary stats:', xhr);
                }
            });
        }

        // Call loadSummary on page load
        $(document).ready(function() {
            loadSummary();
        });
    </script>


@endsection
