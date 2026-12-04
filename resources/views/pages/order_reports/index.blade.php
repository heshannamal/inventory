@extends('layouts.app')

@section('content')


    <style>
        .filter_text {
            font-size: 11px;
            color: gray;
        }

        .filter_card {
            padding: 3px 17px;
            border: 1px solid rgb(228, 228, 228);
            border-radius: 23px;
        }

        .main_filter_card {
            padding: 5px;
            /* border-radius: initial; */
            border: unset;
            box-shadow: 0 2px 10px rgba(20, 25, 29, 0.04);
        }

        .font_13_gray {
            color: #5C656D;
            font-size: 13px;
        }

        .gray_button {
            background-color: #EFF1F4;
            border: 1px solid #D6D8DA;
            padding: 4px 10px;
            box-shadow: 0px 3px 8px 0px #9CA7A729;
            /* border-radius: 5px; */
            color: #5C656D;
        }

        .green_button {
            background-color: #47D6B6;
            padding: 5px 10px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            border-radius: 5px;
            color: #FFFFFF;
            border: unset;
        }

        .table_header_text {
            border: unset;
            background-color: rgba(50, 50, 50, 1) !important;
            color: white !important;
            font-size: 11px;
            font-weight: 400;
        }

        .table_body_text_2 {
            color: #14191D !important;
            font-size: 12px;
            font-weight: 300;
            border: unset !important;
            vertical-align: middle !important;
        }

        .table_body_text {
            border: unset !important;
            vertical-align: middle;
        }

        .pending_card {
            color: #F4991A;
            background-color: #FFECD1;
            padding: 3px 8px;
            border-radius: 15px;
        }

        .withdrawn_card {
            color: #5C656D;
            background-color: #EBECED;
            padding: 3px 8px;
            border-radius: 15px;
        }

        .unfulfilled_card {
            color: #F4991A;
            background-color: #FFECD1;
            padding: 3px 8px;
            border-radius: 15px;
        }

        .paid_card {
            color: #84994F;
            background-color: #EEFEC6;
            padding: 3px 8px;
            border-radius: 15px;
        }

        .padding_5px_lr {
            padding: 0px 5px;
            display: flex;
        }

        .text_link {
            color: black;
            font-weight: 500;
            text-decoration: unset;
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

        .modal_table_header_text {
            border: unset;
            background-color: #D6D8DA !important;
            color: #0A0A0A !important;
            font-size: 13px;
            font-weight: 400;
        }

        /* End modal Css */

        .top_main_cards {
            background-color: transparent;
            border-color: unset;
            border: unset;
            box-shadow: unset;
            font-size: revert;
        }

        .padding_tleftu_top25 {
            /* padding-left: unset; */
            padding: 10px 15px;
        }

        .details_card {
            background: #FFFFFF;
            border: .1px solid #e3e3e3;
            border-radius: 8px;
            padding: 5px;
            height: 100%;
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

        .gray_box {
            border-radius: 2px;
            background-color: #9291A5;
            width: 7px;
            height: 7px;
        }

        .card_padding {
            padding: 0px 5px;
        }

        .filter_text_topic {
            font-weight: 600;
        }

        .calendar_div {
            padding: 6px 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 11px;
        }

        .calendar_div:hover {
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .daterangepicker {
            border-radius: 8px !important;
            font-size: 13px;
        }

        .select2-container {
            width: 100% !important;
        }

        /* ---------- Outer (full) card ---------- */
        .stat-strip > .row {
            margin: 0 !important;
            padding: 5px 5px;
            background: #fff;
            /* border: 1px solid #e6eaf0; */
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(20, 25, 29, 0.04);
        }

        /* ---------- Font sizes: sub cards 5ma samanai ---------- */
        .stat-strip .main_card_topic {
            font-size: 13px;
            font-weight: 400;
            line-height: 1.3;
            white-space: nowrap;
        }

        .stat-strip .card_per,
        .stat-strip .card_per_red {
            font-size: 11px;
            font-weight: 400;
        }

        .stat-strip .details_card .col-6 span[id] {
            font-size: 22px !important;   /* inline 25px override */
            font-weight: 500;
            line-height: 1.2;
        }

        /* ---------- Colour dot nathi "All Orders" card eka align karanna ---------- */
        .stat-strip .details_card > .d-flex:not(:has(.col-auto)) {
            padding-top: 7px;             /* dot eke height eka (7px) */
        }
        .main-content {
            margin-top: 35px;
        }
        .sales-filters .filter_card {
            display: flex;
            align-items: center;
            gap: 6px;
            min-height: 25px;
        }

        .sales-filters .filter_card > .filter_text:first-child {
            flex: 0 0 auto;
            white-space: nowrap;
        }

        .sales-filters .filter_card > select,
        .sales-filters .filter_card > .calendar_div {
            flex: 1 1 0;
            min-width: 0;
            padding: 0;
            border: 0;
            outline: none;
            background: transparent;
            text-overflow: ellipsis;
        }

        .sales-filters .calendar_div {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 18px !important;
            position: absolute;
            top: 1px;
            right: 1px;
            width: 16px;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 18px !important;
        }
        .select2-container .select2-selection--single {
            height: 18px !important;
            user-select: none;
            -webkit-user-select: none;
            font-size: 12px;
        }
        .select2-container .select2-selection--single {
            height: 20px !important;
        }

    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">Order Report</span>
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

    <div class="col-lg-12 padding_tleftu_top25 stat-strip" style="padding-top: 5px;">
        <div class="row" style="margin: unset;">
            <div class="col-sm-12 col-md mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-md-12">
                            <span class="main_card_topic">All Orders</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="all-orders-month" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="all-orders-year" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="gray_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Total Sales </span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="total-sales-month" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="total-sales-year" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap " style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="pending_color_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Complete Orders</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="complete-orders-month" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="complete-orders-year" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap " style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="order_color_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Pending orders</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="pending-orders-month" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="pending-orders-year" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap " style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="out_stock_color_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Cancel orders</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="cancel-orders-month" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="cancel-orders-year" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                    </div>
                </div>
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
    <div class="col-lg-12">
        <div class="card main_filter_card sales-filters" style="padding: 10px;">

            <!-- Row 1: Search + Export -->
            <div class="row" style="margin: unset">
                <div class="col-md-9 col-sm-12 d-flex align-items-center mb-1 mt-1 padding_5px_lr">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px; color: #B3B3B3; position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" name="search" id="search" class="form-control" placeholder="Search items..."
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>

                <div class="col-md-3 col-sm-12 d-flex align-items-center justify-content-end mb-1 mt-1 padding_5px_lr">
                    <button class="gray_button export-btn" onclick="exportOrders()">Export</button>
                </div>
            </div>

            <!-- Row 2: Date range + dropdown filters -->
            <div class="row mt-2" style="margin: unset">

                <!-- Date Range -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100">
                        <span class="filter_text">Date Range |</span>
                        <div class="calendar_div">
                            <i class="fa fa-calendar" style="color: #47D6B6;"></i>
                            <span id="selected-range" style="cursor: pointer;"></span>
                        </div>
                    </div>
                </div>

                <!-- Sales Channel -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100">
                        <span class="filter_text">Sales Channel |</span>
                        <select class="filter_text" name="sales_channel_id" id="sales_channel_id">
                            <option class="filter_text" value="">All</option>
                            @foreach($salesChannnels as $salesChannnel)
                                <option class="filter_text" value="{{ $salesChannnel->id }}">{{ $salesChannnel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Order Status -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100">
                        <span class="filter_text">Order Status |</span>
                        <select class="filter_text" name="fulfillment_status" id="fulfillment_status">
                            <option class="filter_text" value="">All</option>
                            <option class="filter_text" value="0">Unfulfilled</option>
                            <option class="filter_text" value="1">Fulfilled</option>
                        </select>
                    </div>
                </div>

                <!-- Delivery Method -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100">
                        <span class="filter_text">Delivery Method |</span>
                        <select class="filter_text" name="shipping_method_id" id="shipping_method_id">
                            <option class="filter_text" value="">All</option>
                            @foreach($shippingMethods as $shippingMethod)
                                <option class="filter_text" value="{{ $shippingMethod->id }}">{{ $shippingMethod->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 10px;">
        <div class="card main_filter_card" style="padding: 10px;">

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text" style="width: 40px; text-align:center;">
                            <input type="checkbox" id="selectAll" />
                        </th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Date</th>
                        <th scope="col" class="table_header_text">Customer</th>
                        <th scope="col" class="table_header_text" style="text-align: right;"> Total Amount</th>
                        <th scope="col" class="table_header_text">Items</th>
                        <th scope="col" class="table_header_text">Sales Channel</th>
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text"> Fulfillment Status</th>
                        <th scope="col" class="table_header_text"> Delivery Method</th>
                    </thead>

                    <tbody id="pending_orders">
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 20px;" class="table_body_text_2">
                                <span>Loading orders...</span>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div id="pagination-container"
                style="padding: 15px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #D6D8DA;">
                <div>
                    <span class="font_13_gray" id="pagination-info">Showing 0 to 0 of 0 entries</span>
                </div>
                <div id="pagination-controls" style="display: flex; gap: 5px;">
                    <!-- Pagination buttons will be inserted here -->
                </div>
            </div>
        </div>
    </div>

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
                $('#selected-range').html(start.format('DD MMM YY') + ' – ' + end.format('DD MMM YY'));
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
                    tbody.html('<tr><td colspan="9" style="text-align: center; padding: 20px; color: red;" class="table_body_text_2"><span>Error loading orders. Please try again.</span></td></tr>');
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
                const orderDate = order.created_at ? moment(order.created_at).format('MM/DD/YYYY') : '-';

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
                    ? '<strong>$' + netSub + '</strong><br><small style="color:#64748b;">Sale: $' + origSub + (refundedAmt > 0 ? ' | <span style="color:#b91c1c;">Ref: -$' + refundedAmt.toFixed(2) + '</span>' : '') + '</small>'
                    : '$' + origSub;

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
                html += '<td scope="col" class="table_body_text_2">' + displayId + returnBadge + '</td>';
                html += '<td scope="col" class="table_body_text_2">' + orderDate + '</td>';
                html += '<td scope="col" class="table_body_text_2">' + customer + '</td>';
                html += '<td scope="col" class="table_body_text_2" style="text-align: right;">' + totalAmountHtml + '</td>';
                html += '<td scope="col" class="table_body_text_2">' + itemsCount + '</td>';
                html += '<td scope="col" class="table_body_text_2">' + salesChannelName + '</td>';
                html += '<td scope="col" class="table_body_text_2"><span class="' + paymentStatusClass + '">' + paymentStatusText + '</span></td>';
                html += '<td scope="col" class="table_body_text_2"><span class="' + fulfillmentClass + '">' + fulfillmentText + '</span></td>';
                html += '<td scope="col" class="table_body_text_2">' + deliveryMethod + '</td>';
                html += '</tr>';
            });

            tbody.html(html);
        }

        // Update pagination controls
        function updatePagination(response) {
            const container = $('#pagination-controls');
            const info = $('#pagination-info');

            // Update pagination info
            if (response.total > 0) {
                info.text('Showing ' + response.from + ' to ' + response.to + ' of ' + response.total + ' entries');
            } else {
                info.text('No entries found');
            }

            let html = '';
            const current = response.current_page;
            const lastPage = response.last_page;

            if (lastPage <= 1) {
                container.html('');
                return;
            }

            // Previous button
            if (current > 1) {
                html += '<button class="gray_button" onclick="goToPage(' + (current - 1) + ')">Previous</button>';
            } else {
                html += '<button class="gray_button" disabled>Previous</button>';
            }

            // Page numbers
            let startPage = Math.max(1, current - 2);
            let endPage = Math.min(lastPage, current + 2);

            if (startPage > 1) {
                html += '<button class="gray_button" onclick="goToPage(1)">1</button>';
                if (startPage > 2) {
                    html += '<span class="font_13_gray" style="padding: 0 5px;">...</span>';
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                if (i === current) {
                    html += '<button class="green_button" style="min-width: 35px;">' + i + '</button>';
                } else {
                    html += '<button class="gray_button" onclick="goToPage(' + i + ')">' + i + '</button>';
                }
            }

            if (endPage < lastPage) {
                if (endPage < lastPage - 1) {
                    html += '<span class="font_13_gray" style="padding: 0 5px;">...</span>';
                }
                html += '<button class="gray_button" onclick="goToPage(' + lastPage + ')">' + lastPage + '</button>';
            }

            // Next button
            if (current < lastPage) {
                html += '<button class="gray_button" onclick="goToPage(' + (current + 1) + ')">Next</button>';
            } else {
                html += '<button class="gray_button" disabled>Next</button>';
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
        });

        // If any single row checkbox changes → update header checkbox state
        $(document).on('change', '.rowCheckbox', function () {
            const all = $('.rowCheckbox').length;
            const checked = $('.rowCheckbox:checked').length;
            $('#selectAll').prop('checked', all > 0 && all === checked);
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
            const originalText = exportBtn.text();
            exportBtn.prop('disabled', true).text('Exporting...');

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
                exportBtn.prop('disabled', false).text(originalText);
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
