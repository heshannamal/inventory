@extends('layouts.app')

@section('content')

    <style>
        .top_main_cards {
            background-color: transparent;
            border-color: unset;
            border: unset;
            box-shadow: unset;
            font-size: revert;
        }

        .detail_card_padding {
            padding: 8px;
        }

        .main_card_topic {
            font-weight: 200;
            font-size: 14px;
        }

        .card_per {
            color: #03AF28;
            font-size: 12px;
        }

        .card_per_red {
            color: #FF0004;
            font-size: 12px;
        }

        .pending_color_box {
            border-radius: 2px;
            background-color: #47D6B6;
            width: 7px;
            height: 7px;
        }

        .order_color_box {
            border-radius: 2px;
            background-color: #ABFF7D;
            width: 7px;
            height: 7px;
        }

        .out_stock_color_box {
            border-radius: 2px;
            background-color: #FF2D6F;
            width: 7px;
            height: 7px;
        }

        .card_center {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .popular_product_top {
            padding-bottom: 10px;
            border-bottom: 1px solid rgb(230, 230, 230);
        }

        .table_header_text {
            border: unset;
            background-color: #333F48 !important;
            color: white !important;
            font-size: 11px;
            font-weight: 400;
        }

        .table thead th {
            border: unset !important;
        }

        .table_body_text {
            border: unset !important;
            vertical-align: middle;
        }

        .order_id_link {
            color: #14191D !important;
            font-size: 12px;
            font-weight: 600;
            text-decoration: unset !important;
        }

        .table_body_text_2 {
            color: #14191D !important;
            font-size: 12px;
            font-weight: 300;
            border: unset !important;
            vertical-align: middle !important;
        }

        .paid_card {
            background-color: #EEFEC6;
            padding: 3px 10px;
            color: #84994F;
            border-radius: 9px;
        }

        .unfulfilled_card {
            color: #F4991A;
            background-color: #FFECD1;
            padding: 3px 10px;
            border-radius: 9px;
        }

        /* modal Css */
        .modal_gray_card {
            margin-top: 5px;
            padding: 5px;
            background-color: #858585;
        }

        .font_12_white {
            color: white;
            font-size: 12px;
        }

        .modal_width {
            min-width: 70%;
        }

        .modal_details_1 {
            color: #555555;
            font-size: 12px;
            padding: 10px 0px;
        }

        .modal_details_2 {
            /* color: #555555; */
            font-size: 12px;
            padding: 10px 0px;
        }

        /* End modal Css */

        /* Search results dropdown styling */
        .search-result-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            text-decoration: none !important;
            color: #1e293b !important;
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.2s ease;
        }

        .search-result-item:last-child {
            border-bottom: none;
        }

        .search-result-item:hover {
            background-color: #f8fafc;
        }

        .search-result-img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .search-result-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .search-result-name {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-result-meta {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }

        .search-result-stock {
            flex-shrink: 0;
            text-align: right;
            padding-left: 10px;
        }

        .search-result-stock-pill {
            font-size: 11px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 12px;
            display: inline-block;
        }

        .search-result-stock-pill.in-stock {
            background-color: #ecfdf5;
            color: #10b981;
        }

        .search-result-stock-pill.out-of-stock {
            background-color: #fef2f2;
            color: #ef4444;
        }

        .highlight-text {
            background-color: #fffbeb;
            color: #d97706;
            font-weight: 700;
            padding: 0 1px;
            border-radius: 2px;
        }
    </style>
    @section('topic')
        <div>
            <span class="top_topic_text">Dashboard</span>
        </div>
    @endsection

    <div class="col-lg-12 col-content">
        <div class="row" style="margin: unset">
            <div class="col-md-3 col-sm-12">
                <div>
                    <span style="font-size: 19px;">Welcome Back, {{ Auth::user()->name }}!</span>
                </div>
                <div>
                    <span style="font-size: 13px; font-weight: 300;">Here's what happening with your store today</span>
                </div>
            </div>

            <div class="col-md-6 col-sm-12 d-flex align-items-center">
                <div class="search-container" style="position: relative; width: 100%;">
                    <i class="fa fa-search"
                        style="font-size: 19px;color: #B3B3B3;position: absolute; left: 15px; top: 50%; transform: translateY(-50%); z-index: 2;">
                    </i>
                    <input type="text" id="search_input" class="form-control" placeholder="Search items..."
                        style="height: 40px; font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;"
                        autocomplete="off">

                    <!-- Search Results Dropdown -->
                    <div class="dropdown-menu dropdown-menu-custom w-100 mt-1" id="search_dropdown"
                        style="display: none; position: absolute; top: 100%; left: 0; z-index: 1050; max-height: 400px; overflow-y: auto; box-shadow: 0 8px 24px rgba(0,0,0,0.15); border-radius: 8px; border: 1px solid #eef1f6; padding: 0; background: #fff;">
                        <div class="p-3 text-center text-muted" id="search_status" style="font-size: 13px;">
                            <i class="fas fa-keyboard mr-1"></i> Type at least 2 characters to search...
                        </div>
                        <div class="list-group list-group-flush" id="search_results_list" style="margin: 0; padding: 0;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-12 d-flex align-items-center justify-content-end">
                <div class="col-auto">
                    <select name="top_main_cards" id="top_main_cards" class="top_main_cards">
                        <option value="this_month" selected>This Month</option>
                        <option value="this_year">This Year</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12 col-content">
        <div class="row" style="margin: unset">
            <div class="col-lg-3 col-md-6 col-sm-12 detail_card_padding">
                <div class="card" style="padding: 10px; border: 1px solid #D9D9D9;">
                    <div class="row " style="margin: unset;">
                        <div class="col-auto">
                            <span class="main_card_topic">POS Orders</span>
                        </div>
                        <div class="col-auto ml-auto">
                            <a href="{{ route('pos') }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                        <div>
                            <span id="pos_orders_val" style="font-size: 25px;">$0.00</span>
                        </div>
                        {{-- <div class="col-auto" style="padding-top: 4px;">
                            <span><i class="fa fas fa-sort-up"></i></span>
                        </div> --}}
                        {{-- <div class="col-auto" style="padding: unset;">
                            <span class="card_per">25.2% last week</span>
                        </div> --}}
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 detail_card_padding">
                <div class="card" style="padding: 10px; border: 1px solid #D9D9D9;">
                    <div class="row card_center" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="pending_color_box"></div>
                        </div>
                        <div class="col-auto">
                            <span class="main_card_topic">Ecommers Orders</span>
                        </div>
                        <div class="col-auto ml-auto">
                            <a href="{{ route('orders', ['sales_channel' => '1']) }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                        <div>
                            <span id="ecom_orders_val" style="font-size: 25px;">$0.00</span>
                        </div>
                        {{-- <div class="col-auto" style="padding-top: 4px;">
                            <span><i class="fa fas fa-sort-up"></i></span>
                        </div> --}}
                        {{-- <div class="col-auto" style="padding: unset;">
                            <span class="card_per">25.2% last week</span>
                        </div> --}}
                    </div>
                </div>
            </div>


            <div class="col-lg-3 col-md-6 col-sm-12 detail_card_padding">
                <div class="card" style="padding: 10px; border: 1px solid #D9D9D9;">
                    <div class="row card_center" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="order_color_box"></div>
                        </div>
                        <div class="col-auto">
                            <span class="main_card_topic">Orders</span>
                        </div>
                        <div class="col-auto ml-auto">
                            <a href="{{ route('orders') }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                        <div>
                            <span id="total_orders_val" style="font-size: 25px;">0</span>
                        </div>
                        {{-- <div class="col-auto" style="padding-top: 4px;">
                            <span><i class="fa fas fa-sort-up"></i></span>
                        </div> --}}
                        {{-- <div class="col-auto" style="padding: unset;">
                            <span class="card_per">30.4% last week</span>
                        </div> --}}
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 detail_card_padding">
                <div class="card" style="padding: 10px; border: 1px solid #D9D9D9;">
                    <div class="row card_center" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="out_stock_color_box"></div>
                        </div>
                        <div class="col-auto">
                            <span class="main_card_topic">Out of stock product</span>
                        </div>
                        <div class="col-auto ml-auto">
                            <a href="{{ route('inventory', ['stock_filter' => 'out_of_stock']) }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                        <div>
                            <span id="out_of_stock_val" style="font-size: 25px;">0</span>
                        </div>
                        {{-- <div class="col-auto" style="padding-top: 4px;">
                            <span><i class="fa fas fa-sort-up"></i></span>
                        </div> --}}
                        {{-- <div class="col-auto" style="padding: unset;">
                            <span class=" card_per_red">5.2% last week</span>
                        </div> --}}
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="col-lg-12 col-content">
        <div class="row" style="margin: unset">
            <div class="col-lg-9 col-md-12 col-sm-12 mb-3 detail_card_padding" style="margin-bottom: unset !important;">
                <div class="card"
                    style="padding: 15px; box-shadow: 0px 2px 6px 0px #0D0A2C14; border: unset; height: 100%;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                        <h2 style="margin: 0; font-size: 18px;">Summary</h2>
                        <div>
                            <select id="summary_chart_period" class="top_main_cards"
                                style="padding: 4px 8px; border-radius: 6px; border: 1px solid #ccc;">
                                <option value="this_month">THIS MONTH</option>
                                <option value="this_year">THIS YEAR</option>
                            </select>

                            <select id="summary_chart_interval" class="top_main_cards"
                                style="padding: 4px 8px; border-radius: 6px; border: 1px solid #ccc;">
                                <option value="weekly">WEEKLY</option>
                                <option value="daily">DAILY</option>
                            </select>
                        </div>
                    </div>
                    <div id="curve_chart" style="width: 100%; height: 400px;"></div>
                </div>
            </div>

            <div class="col-lg-3 col-md-12 col-sm-12 detail_card_padding">
                <div class="card"
                    style="padding: 10px; box-shadow: 0px 2px 6px 0px #0D0A2C14; border: unset; height: 100%;">
                    <div class="row card_center popular_product_top" style="margin: unset;">
                        <div class="col-auto">
                            <span class="most_selling_product_topic">Most Selling Products</span>
                        </div>
                        <div class="col-auto ml-auto">
                            <a href="{{ route('inventory_report') }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                    </div>

                    @forelse($mostSellingProducts as $item)
                        @php
                            $detail = $item->subProductDetail;
                            $img = $detail?->mockup_img_1;
                            $imageUrl = $img ? ec_asset($img) : asset('assets/product_img/test_product.png');
                        @endphp
                        <div class="card_center"
                            style="display: flex; align-items: center; margin: unset; padding: 10px; border-bottom: 1px solid rgb(230, 230, 230);">
                            <div style="flex: 0 0 auto;">
                                <img src="{{ $imageUrl }}" alt="image"
                                    onerror="this.onerror=null; this.src='{{ asset('assets/product_img/test_product.png') }}';"
                                    style="object-fit: cover; border-radius: 8px; width: 40px;">
                            </div>
                            <div style="flex: 1; padding-left: 10px;">
                                <span style="font-size: 12px; color: #898989; line-height: 1; word-break: break-word;">
                                    {{ $detail?->product_name ?? ('Sub Product #' . $item->sub_product_id) }}
                                </span>
                                <div style="font-size: 11px; color: #14191D; margin-top: 4px;">
                                    {{ $item->total_quantity }} items in {{ $item->total_orders }} orders
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="padding: 10px; font-size: 12px; color: #999;">
                            No sales data available yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <div class="row" style="margin: unset">
            <div class="col-lg-12 col-md-12 col-sm-12 detail_card_padding">
                <div class="card" style="padding: 10px; box-shadow: 0px 2px 6px 0px #0D0A2C14; border: unset;">
                    <div class="row card_center"
                        style="margin: unset; display:flex; justify-content:space-between; align-items:center;">
                        <div class="col-auto">
                            <h2 style="margin:0; font-size:18px;">Unfulfilled Order</h2>
                        </div>
                        <div class="col-auto ml-auto">
                            <a href="{{ route('orders', ['status' => '0']) }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                    </div>

                    <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                        <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                            <thead style="background-color: #717070;">
                                <th scope="col" class="table_header_text">Order ID</th>
                                <th scope="col" class="table_header_text">Date</th>
                                <th scope="col" class="table_header_text">Customer</th>
                                <th scope="col" class="table_header_text" style="text-align: right;"> Total Amount</th>
                                <th scope="col" class="table_header_text" style="text-align: right;">Items</th>
                                <th scope="col" class="table_header_text">Payment Status</th>
                                <th scope="col" class="table_header_text" style="text-align: center;">Fulfillment Status
                                </th>
                            </thead>

                            <tbody id="pending_orders">
                                @forelse($unfulfilledOrders as $order)
                                    <tr>
                                        <td scope="col" class="table_body_text">
                                            <a href="javascript:void(0);" class="order_id_link view-order"
                                                data-id="{{ $order->id }}">
                                                #{{ $odHelper->order_number($order->id) }}
                                            </a>
                                        </td>
                                        <td scope="col" class="table_body_text_2">
                                            {{ $odHelper->order_date($order->created_at, 'd M, Y') }}
                                        </td>
                                        <td scope="col" class="table_body_text_2">
                                            {{ $order->userDetails->email ?? '' }}
                                        </td>
                                        <td scope="col" class="table_body_text_2" style="text-align: right;">
                                            ${{ number_format($order->sub_total, 2) }}
                                        </td>
                                        <td scope="col" class="table_body_text_2" style="text-align: right;">
                                            {{ $order->items_count }} items
                                        </td>
                                        <td scope="col" class="table_body_text_2">
                                            {!! $odHelper->payment_status($order->payment_status ?? 0) !!}
                                        </td>
                                        <td scope="col" class="table_body_text_2" style="text-align: center;">
                                            {!! $odHelper->fulfillment_status($order->fulfillment_status ?? 0) !!}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="table_body_text_2" style="text-align: center;">
                                            No unfulfilled orders found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @include('pages.orders.view')

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load('current', { packages: ['corechart'] });
        google.charts.setOnLoadCallback(drawChart);

        function drawChart(summaryData = [['Date', 'Order'], [0, 0]]) {
            // console.log(summaryData);

            // var data = google.visualization.arrayToDataTable([
            //     ['Date', 'Order', 'Income Growth'],
            //     ['Aug 20', 6000, 7000],
            //     ['Aug 23', 2000, 9000],
            //     ['Aug 29', 13000, 5000],
            //     ['Sep 1', 10000, 6000],
            //     ['Sep 8', 12000, 8000],
            //     ['Sep 12', 8000, 7000],
            //     ['Sep 20', 1000, 5000]
            // ]);
            var data = google.visualization.arrayToDataTable(summaryData);

            var options = {
                curveType: 'function',
                legend: {
                    position: 'top',
                    alignment: 'end',
                    textStyle: { color: '#444', fontSize: 13 }
                },
                chartArea: { left: 90, top: 60, width: '85%', height: '65%' },
                hAxis: { textStyle: { color: '#666' }, gridlines: { color: 'transparent' } },
                vAxis: { title: "Sales Amount ($)", minValue: 0, format: '$#,###', gridlines: { color: '#e8ebf0' }, textStyle: { color: '#666' } },
                colors: ['#007BCE', '#A3C8DA', '#C96C37'],
                lineWidth: 3,
                pointSize: 6,
                pointsVisible: true,
                backgroundColor: '#ffffff'
            };

            var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));
            chart.draw(data, options);

            // 🔁 Make chart responsive
            window.addEventListener('resize', () => chart.draw(data, options));
        }

        function setSummaryChartInterval(period) {
            if (period == 'this_month') {
                $('#summary_chart_interval').html('<option value="weekly">WEEKLY</option><option value="daily">DAILY</option>');
            } else {
                $('#summary_chart_interval').html('<option value="monthly">MONTHLY</option><option value="quarterly">QUARTERLY</option>');
            }
        }

        function getSummaryChartData() {
            let period = $('#summary_chart_period').val();
            let interval = $('#summary_chart_interval').val();
            // console.log(period, interval);

            $.ajax({
                url: '{{ route("dashboard.api.summary") }}',
                type: 'GET',
                data: {
                    period: period,
                    interval: interval
                },
                success: function (response) {
                    // console.log(response);
                    if (response.data.length > 0) {
                        drawChart(response.data);
                    }
                }
            });
        }

        function getDashboardCardData() {
            let period = $('#top_main_cards').val();
            $.ajax({
                url: '{{ route("dashboard.api.cards") }}',
                type: 'GET',
                data: {
                    period: period
                },
                success: function (response) {
                    if (response.status === 'success') {
                        $('#pos_orders_val').text(response.data.pos_orders_amount_formatted);
                        $('#ecom_orders_val').text(response.data.ecom_orders_amount_formatted);
                        $('#total_orders_val').text(response.data.total_orders_formatted);
                        $('#out_of_stock_val').text(response.data.out_of_stock_formatted);
                    }
                },
                error: function (xhr) {
                    console.error('Failed to load card data:', xhr);
                }
            });
        }

        $(document).ready(function () {
            setSummaryChartInterval('this_month');
            getSummaryChartData();
            getDashboardCardData();

            $('#summary_chart_period').change(function () {
                let period = $(this).val();
                setSummaryChartInterval(period);
                getSummaryChartData();
            });

            $('#summary_chart_interval').change(function () {
                getSummaryChartData();
            });

            $('#top_main_cards').change(function () {
                getDashboardCardData();
            });

            // --- Autocomplete Product Search ---
            const $searchInput = $('#search_input');
            const $searchDropdown = $('#search_dropdown');
            const $searchResultsList = $('#search_results_list');
            const $searchStatus = $('#search_status');

            // Show dropdown on focus
            $searchInput.on('focus', function () {
                $searchDropdown.show();
            });

            // Hide dropdown when clicking outside
            $(document).on('click', function (event) {
                if (!$searchDropdown.is(event.target) &&
                    $searchDropdown.has(event.target).length === 0 &&
                    !$searchInput.is(event.target)) {
                    $searchDropdown.hide();
                }
            });

            let searchTimeout;

            $searchInput.on('keyup', function () {
                const query = $(this).val().trim();

                clearTimeout(searchTimeout);

                if (query.length < 2) {
                    $searchResultsList.empty();
                    $searchStatus.html('<i class="fas fa-keyboard mr-1"></i> Type at least 2 characters to search...').show();
                    return;
                }

                $searchStatus.html('<i class="fas fa-spinner fa-spin mr-1"></i> Searching products...').show();
                $searchResultsList.empty();

                searchTimeout = setTimeout(function () {
                    const productsUrl = '{{ route("inventory.api.products") }}';
                    $.ajax({
                        url: productsUrl,
                        type: 'GET',
                        dataType: 'json',
                        data: {
                            search: query,
                            stock_filter: 'all', // Search all stock levels
                            page: 1,
                            per_page: 10
                        },
                        success: function (response) {
                            if (response.status === 'success' && response.data && response.data.length > 0) {
                                $searchStatus.hide();
                                let html = '';

                                response.data.forEach(function (product) {
                                    // Highlight query text in product name
                                    const rawName = product.product_name || 'N/A';
                                    const highlightedName = highlightText(rawName, query);

                                    const stockClass = product.total_stock > 0 ? 'in-stock' : 'out-of-stock';
                                    const stockText = product.total_stock > 0 ? `${product.total_stock} in stock` : 'Out of Stock';

                                    // Construct redirection URL to inventory index with query
                                    const redirectUrl = `{{ route("inventory") }}?search=${encodeURIComponent(product.product_name)}`;

                                    html += `
                                            <a href="${redirectUrl}" class="search-result-item">
                                                <img src="${product.image}" class="search-result-img" onerror="this.src='${product.default_image}'" alt="${product.product_name}">
                                                <div class="search-result-info">
                                                    <span class="search-result-name">${highlightedName}</span>
                                                    <span class="search-result-meta">${product.product_no || ''} &bull; ${product.category || 'No Category'}</span>
                                                </div>
                                                <div class="search-result-stock">
                                                    <span class="search-result-stock-pill ${stockClass}">
                                                        ${stockText}
                                                    </span>
                                                </div>
                                            </a>
                                        `;
                                });
                                $searchResultsList.html(html);
                            } else {
                                $searchResultsList.empty();
                                $searchStatus.html('<i class="fas fa-exclamation-circle mr-1"></i> No results found').show();
                            }
                        },
                        error: function (xhr) {
                            console.error('Search request failed:', xhr);
                            $searchResultsList.empty();
                            $searchStatus.html('<i class="fas fa-exclamation-triangle mr-1"></i> Search error').show();
                        }
                    });
                }, 400); // 400ms debounce
            });

            function highlightText(text, search) {
                if (!search) return text;
                const escapedSearch = search.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                const regex = new RegExp(`(${escapedSearch})`, 'gi');
                return text.replace(regex, '<span class="highlight-text">$1</span>');
            }
        });
    </script>

@endsection
