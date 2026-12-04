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
        border-radius: 5px;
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
        border: 1px solid #D9D9D9;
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
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .daterangepicker {
    border-radius: 8px !important;
    font-size: 13px;
    }
    .stat-strip > .row {
        margin: 0 !important;
        padding: 5px 5px;
        background: #fff;
        /* border: 1px solid #e6eaf0; */
        border-radius: 7px;
        box-shadow: 0 2px 10px rgba(20, 25, 29, 0.03);
    }
    .main-content {
        margin-top: 35px;
    }
    .sales-filters .filter_card {
        display: flex;
        align-items: center;
        gap: 6px;
        min-height: 34px;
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
    .payments-toolbar {
        display: grid;
        grid-template-columns: 1fr minmax(240px, 420px) 1fr;
        align-items: center;
        gap: 16px;
        padding: 0 5px 10px;
        border-bottom: 1px solid #D6D8DA;
    }

    /* left: count */
    .payments-toolbar > #payments_count {
        justify-self: start;
        white-space: nowrap;
    }

    /* center: search */
    .payments-toolbar__search {
        position: relative;
        width: 100%;
    }

    /* right: export */
    .payments-toolbar > .export_report {
        justify-self: end;
    }

    /* Mobile: ekak pahalata ekak */
    @media (max-width: 767px) {
        .payments-toolbar {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .payments-toolbar > #payments_count,
        .payments-toolbar > .export_report {
            justify-self: stretch;
        }

        .payments-toolbar > .export_report {
            width: 100%;
        }
    }
    /* Header: hama th ekatama thani row ekakata */
    #recent_pending_table thead th {
        white-space: nowrap;
    }
    #recent_pending_table tbody td {
        white-space: nowrap;
    }
</style>

    @section('topic')
        <div>
            <span class="top_topic_text">Payments Reports</span>
        </div>
    @endsection

    {{-- <div class="col-lg-12" style="padding: 0px 10px;">
        <div class="row" style="margin: unset">
            <div class="ml-auto col-auto">
                <select name="top_main_cards" id="top_main_cards" class="top_main_cards">
                    <option value="this_month">This Month</option>
                    <option value="this_year" selected>This Year</option>
                </select>
            </div>
        </div>
    </div> --}}

    <div class="col-lg-12 padding_tleftu_top25 stat-strip" style="padding-top: 5px;">
        <div class="row" style="margin: unset;">

            <!-- Card 1 -->
            <div class="col-sm-12 col-md-3 mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-md-12">
                            <span class="main_card_topic">All Payments</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="card_total_payments_month" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="card_total_payments_year" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-sm-12 col-md-3 mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="pending_color_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Complete Payments</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="card_complete_payments_month" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="card_complete_payments_year" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-sm-12 col-md-3 mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="order_color_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Pending Payments</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="card_pending_payments_month" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="card_pending_payments_year" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-sm-12 col-md-3 mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="out_stock_color_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Cancel Payments</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="card_cancel_payments_month" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="card_cancel_payments_year" style="font-size: 25px;">$0.00</span>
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
                        <input type="text" name="search_input" id="search_input" class="form-control" placeholder="Search items..."
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>


                <div class="col-md-3 col-sm-12 justify-content-end mb-1 mt-1 d-flex align-items-center padding_5px_lr d-none d-md-block" style="padding: unset;">
                    <div class="justify-content-end row" style="margin: unset;">
                        <div class="col-auto">
                            <button type="button" class="gray_button export_report">Export</button>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row" style="margin: unset">
                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text w-50 col-sm-4 p-0 text-end" style="min-width: 110px;">Payment Method |</span>
                        <select class="filter_text col-sm-8 p-0" name="payment_method" id="payment_method" style="border: none; outline:none; background:transparent;">
                            <option class="filter_text" value="all">All</option>
                            @foreach($paymentMethods as $method)
                                <option class="filter_text" value="{{ $method }}">{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text w-50 col-sm-4 p-0 text-end" style="min-width: 110px;">Payment Status |</span>
                        <select class="filter_text col-sm-8 p-0" name="payment_status" id="payment_status"
                            style="border: none; outline:none; background:transparent;">
                            <option class="filter_text" value="all">All</option>
                            <option class="filter_text" value="0">Pending</option>
                            <option class="filter_text" value="1">Paid</option>
                            <option class="filter_text" value="2">Failed</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text w-50 col-sm-4 p-0 text-end" style="min-width: 110px;">Delivery Method |</span>
                        <select class="filter_text col-sm-8 p-0" name="delivery_method" id="delivery_method"
                            style="border: none; outline:none; background:transparent;">
                            <option class="filter_text" value="all">All</option>
                            @foreach($deliveryMethods as $method)
                                <option class="filter_text" value="{{ $method->id }}">{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <div class="col-lg-12">
        <div class="card main_filter_card sales-filters" style="padding: 5px;">

            <!-- Row 1: Search + Export -->
            <div class="row" style="margin: unset">
                {{-- <div class="col-md-9 col-sm-12 d-flex align-items-center mb-1 mt-1 padding_5px_lr">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px; color: #B3B3B3; position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" name="search_input" id="search_input" class="form-control" placeholder="Search items..."
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>

                <div class="col-md-3 col-sm-12 d-flex align-items-center justify-content-end mb-1 mt-1 padding_5px_lr">
                    <button type="button" class="gray_button export_report">Export</button>
                </div> --}}
            </div>

            <!-- Row 2: Date range + dropdown filters -->
            <div class="row " style="margin: unset">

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

                <!-- Payment Method -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100">
                        <span class="filter_text">Payment Method |</span>
                        <select class="filter_text" name="payment_method" id="payment_method">
                            <option class="filter_text" value="all">All</option>
                            @foreach($paymentMethods as $method)
                                <option class="filter_text" value="{{ $method }}">{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Payment Status -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100">
                        <span class="filter_text">Payment Status |</span>
                        <select class="filter_text" name="payment_status" id="payment_status">
                            <option class="filter_text" value="all">All</option>
                            <option class="filter_text" value="0">Pending</option>
                            <option class="filter_text" value="1">Paid</option>
                            <option class="filter_text" value="2">Failed</option>
                        </select>
                    </div>
                </div>

                <!-- Delivery Method -->
                <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100">
                        <span class="filter_text">Delivery Method |</span>
                        <select class="filter_text" name="delivery_method" id="delivery_method">
                            <option class="filter_text" value="all">All</option>
                            @foreach($deliveryMethods as $method)
                                <option class="filter_text" value="{{ $method->id }}">{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 10px;">
        <div class="card main_filter_card" style="padding: 10px;" >
            {{-- <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-auto">
                     <span class="font_13_gray" id="payments_count">0 Payments</span>
                </div>
                <div class="col-auto ml-auto d-block d-md-none" style="padding: unset;">
                    <div class="row" style="margin: unset;">
                        <div class="col-auto">
                            <button class="gray_button export_report">Export</button>
                        </div>

                    </div>
                </div>

            </div> --}}
            <div class="payments-toolbar">
                <span class="font_13_gray" id="payments_count">0 Payments</span>

                <div class="search-container payments-toolbar__search">
                    <i class="fa fa-search"
                        style="font-size: 19px; color: #B3B3B3; position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                    </i>
                    <input type="text" name="search_input" id="search_input" class="form-control" placeholder="Search items..."
                        style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                </div>

                <button type="button" class="gray_button export_report">Export</button>
            </div>

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text" style="width: 40px; text-align:center;">
                            <input type="checkbox" id="selectAll" />
                        </th>
                        <th scope="col" class="table_header_text">Payout Date</th>
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Sales Channel</th>
                        <th scope="col" class="table_header_text">Payment Method</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Sub Total</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Shipping Fee Rate</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Shipping Fee</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Sales Tax Rate</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Sales Tax</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Invoice Total</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Processing Fee</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Paid Amount</th>
                    </thead>

                    <tbody id="pending_orders">
                    </tbody>

                </table>
            </div>
            <div id="pagination_container" style="display: flex; justify-content: flex-end; margin-top: 15px;">
            </div>
        </div>
    </div>

    @include('pages.orders.view')

    <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Moment.js -->
<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

<!-- Daterangepicker -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
    $(document).ready(function() {
        let currentPage = 1;

        // Default start = today, end = 30 days from today
        const start = moment().subtract(29, 'days');
        const end = moment();

        function updateDisplay(startDate, endDate) {
            $('#selected-range').html(startDate.format('DD MMM YY') + ' – ' + endDate.format('DD MMM YY'));
            $('#selected-range').data('start', startDate.format('YYYY-MM-DD'));
            $('#selected-range').data('end', endDate.format('YYYY-MM-DD'));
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
        }, function(start, end) {
            updateDisplay(start, end);
            loadPayments(1);
        });

        // Set initial range display
        updateDisplay(start, end);

        // When header checkbox clicked → toggle all
        document.getElementById("selectAll").addEventListener("change", function () {
            const isChecked = this.checked;
            document.querySelectorAll(".rowCheckbox").forEach(cb => cb.checked = isChecked);
        });

        $(document).on("change", ".rowCheckbox", function () {
            const all = document.querySelectorAll(".rowCheckbox").length;
            const checked = document.querySelectorAll(".rowCheckbox:checked").length;
            document.getElementById("selectAll").checked = (all === checked && all > 0);
        });

        // Load payments via AJAX
        function loadPayments(page = 1) {
            currentPage = page;
            let startDate = $('#selected-range').data('start') || '';
            let endDate = $('#selected-range').data('end') || '';
            let paymentStatus = $('#payment_status').val();
            let paymentMethod = $('#payment_method').val();
            let deliveryMethod = $('#delivery_method').val();
            let search = $('#search_input').val();

            $.ajax({
                url: "{{ route('payment_report.api.get_payments') }}",
                type: "GET",
                data: {
                    page: page,
                    start_date: startDate,
                    end_date: endDate,
                    payment_status: paymentStatus,
                    payment_method: paymentMethod,
                    delivery_method: deliveryMethod,
                    search: search
                },
                success: function(response) {
                    $('#payments_count').text(response.total + ' Payments');

                    // Update Top Cards
                    if(response.cards) {
                        $('#card_total_payments_month').text('$' + response.cards.total_sum_month);
                        $('#card_complete_payments_month').text('$' + response.cards.complete_sum_month);
                        $('#card_pending_payments_month').text('$' + response.cards.pending_sum_month);
                        $('#card_cancel_payments_month').text('$' + response.cards.cancel_sum_month);

                        $('#card_total_payments_year').text('$' + response.cards.total_sum_year);
                        $('#card_complete_payments_year').text('$' + response.cards.complete_sum_year);
                        $('#card_pending_payments_year').text('$' + response.cards.pending_sum_year);
                        $('#card_cancel_payments_year').text('$' + response.cards.cancel_sum_year);
                    }

                    let tbody = $('#pending_orders');
                    tbody.empty();

                    if(response.data.length === 0) {
                        tbody.append('<tr><td colspan="11" class="text-center table_body_text_2 p-3">No payments found</td></tr>');
                    } else {
                        $.each(response.data, function(index, item) {
                            let tr = `<tr style="border-bottom: 1px solid #DEDEDE;">
                                <td style="text-align:center;">
                                    <input type="checkbox" class="rowCheckbox" />
                                </td>
                                <td scope="col" class="table_body_text_2">${item.date}</td>
                                <td scope="col" class="table_body_text_2">${item.status_html}</td>
                                <td scope="col" class="table_body_text_2">
                                    <a href="javascript:void(0);" class="text_link view-order" data-id="${item.order_id}">
                                        ${item.order_number}
                                    </a>
                                </td>
                                <td scope="col" class="table_body_text_2">${item.sales_channel}</td>
                                <td scope="col" class="table_body_text_2">${item.payment_method}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.sub_total}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.shipping_fee_rate}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.shipping_fee}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.sales_tax_rate}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.tax}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.invoice_total}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.processing_fee}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.paid_amount}</td>
                            </tr>`;
                            tbody.append(tr);
                        });
                    }

                    document.getElementById("selectAll").checked = false;
                    renderPagination(response);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        }

        function renderPagination(response) {
            let container = $('#pagination_container');
            container.empty();

            if (response.last_page <= 1) return;

            let html = '<ul class="pagination pagination-sm">';

            // Prev button
            if (response.current_page > 1) {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page - 1}">&laquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>`;
            }

            // Pages
            for(let i=1; i<=response.last_page; i++) {
                if (i === response.current_page) {
                    html += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
                } else {
                    html += `<li class="page-item"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
                }
            }

            // Next button
            if (response.current_page < response.last_page) {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page + 1}">&raquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&raquo;</a></li>`;
            }

            html += '</ul>';
            container.append(html);
        }

        // Pagination click event
        $(document).on('click', '.page-link', function(e) {
            e.preventDefault();
            let page = $(this).data('page');
            if (page) {
                loadPayments(page);
            }
        });

        // Filters events
        $('#payment_status, #payment_method, #delivery_method').on('change', function() {
            loadPayments(1);
        });

        // Search event (with simple debounce)
        let searchTimeout;
        $('#search_input').on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                loadPayments(1);
            }, 500);
        });

        // Clear filters
        $('#clear_filters').on('click', function() {
            $('#payment_status').val('all');
            $('#payment_method').val('all');
            $('#delivery_method').val('all');
            $('#search_input').val('');

            // Reset dates
            const start = moment().subtract(29, 'days');
            const end = moment();
            updateDisplay(start, end);
            $('#selected-range').data('daterangepicker').setStartDate(start);
            $('#selected-range').data('daterangepicker').setEndDate(end);

            loadPayments(1);
        });

        // Export Report
        $('.export_report').on('click', function() {
            let picker = $('#selected-range').data('daterangepicker');
            let start_date = picker && picker.startDate ? picker.startDate.format('YYYY-MM-DD') : '';
            let end_date = picker && picker.endDate ? picker.endDate.format('YYYY-MM-DD') : '';
            let search = $('#search_input').val() || '';
            let payment_status = $('#payment_status').val() || 'all';
            let payment_method = $('#payment_method').val() || 'all';
            let delivery_method = $('#delivery_method').val() || 'all';

            let queryParams = [
                'start_date=' + encodeURIComponent(start_date),
                'end_date=' + encodeURIComponent(end_date),
                'search=' + encodeURIComponent(search),
                'payment_status=' + encodeURIComponent(payment_status),
                'payment_method=' + encodeURIComponent(payment_method),
                'delivery_method=' + encodeURIComponent(delivery_method)
            ].join('&');

            window.location.href = '{{ route("payment_report.export") }}?' + queryParams;
        });

        // Initial load
        loadPayments(1);
    });
</script>


@endsection
