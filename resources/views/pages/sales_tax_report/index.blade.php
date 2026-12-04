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
            background: #FFFFFF;
        }

        .main_filter_card {
            padding: 5px;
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
            font-size: 12px;
            cursor: pointer;
        }

        .gray_button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .green_button {
            background-color: #47D6B6;
            padding: 4px 10px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            border-radius: 5px;
            color: #FFFFFF;
            border: unset;
            font-size: 12px;
            font-weight: 500;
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

        .details_card {
            background: #FFFFFF;
            border: .1px solid #ebebeb;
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

        .padding_5px_lr {
            padding: 0px 5px;
            display: flex;
        }

        .text_link {
            color: black;
            font-weight: 500;
            text-decoration: unset;
        }

        .text_link:hover {
            color: #0066cc;
            text-decoration: underline;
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

        .select2-container--default .select2-selection--single {
            border: unset !important;
            background: transparent !important;
            font-size: 11px;
            height: auto !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: gray !important;
            line-height: inherit !important;
            padding-left: 0 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100% !important;
        }

        /* Outer (full) card */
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
        /* Select2 container: label ekata samanawa vertically center */
        .filter_card .select2-container {
            display: flex !important;
            align-items: center;
            flex: 1 1 0;
            min-width: 0;
            width: auto !important;   /* kalin `width: 100% !important` override */
            margin: 0;
            vertical-align: middle;
        }

        .filter_card .select2-container .selection {
            display: flex;
            align-items: center;
            width: 100%;
        }

        .filter_card .select2-container--default .select2-selection--single {
            display: flex !important;
            align-items: center;
            width: 100%;
            height: 16px !important;
            margin: 0;
            padding: 0;
            border: 0 !important;
            background: transparent !important;
        }

        /* Select karapu value eka */
        .filter_card .select2-container--default .select2-selection--single .select2-selection__rendered {
            flex: 1 1 auto;
            min-width: 0;
            margin: 0;
            padding: 0 16px 0 0 !important;
            line-height: 1.2 !important;
            font-size: 11px;
            color: gray !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Dropdown arrow eka madata */
        .filter_card .select2-container--default .select2-selection--single .select2-selection__arrow {
            position: absolute;
            top: 50% !important;
            right: 0;
            height: auto !important;
            transform: translateY(-50%);
        }

        /* Label ekath same line-height */
        .filter_card > .filter_text {
            line-height: 1.2;
        }
        /* Clear (x) button: right konen */
        .filter_card .select2-container--default .select2-selection--single .select2-selection__clear {
            position: absolute;
            top: 50%;
            right: 16px;              /* arrow ekata thawa thaena dila */
            left: auto !important;
            float: none !important;   /* default float: right override */
            margin: 0;
            padding: 0;
            height: auto;
            line-height: 1;
            font-size: 14px;
            font-weight: 400;
            color: #9aa1a9;
            transform: translateY(-50%);
            cursor: pointer;
            z-index: 2;
        }

        .filter_card .select2-container--default .select2-selection--single .select2-selection__clear:hover {
            color: #dc3545;
        }

        /* Value eka x ekata yata wetenna epa */
        .filter_card .select2-container--default .select2-selection--single .select2-selection__rendered {
            padding-right: 34px !important;   /* x + arrow walata thaena */
        }

        /* Select2 selection eka positioning context eka */
        .filter_card .select2-container--default .select2-selection--single {
            position: relative;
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
            <span class="top_topic_text">Sales Tax Report</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('dashboard') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Home
        </a>
    @endsection

    <!-- Top Summary Cards -->
    <div class="col-lg-12 padding_tleftu_top25 stat-strip" style="padding-top: 5px; padding-bottom: 10px;">
        <div class="row" style="margin: unset;">

            <!-- Card 1: Total Sales Tax -->
            <div class="col-sm-12 col-md mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="pending_color_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Total Sales Tax</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="card-total-tax-month" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="card-total-tax-year" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Taxed Payments -->
            <div class="col-sm-12 col-md mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="order_color_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Taxed Payments</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="card-taxed-count-month" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="card-taxed-count-year" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Average Sales Tax -->
            <div class="col-sm-12 col-md mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="gray_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Average Sales Tax</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="card-avg-tax-month" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="card-avg-tax-year" style="font-size: 25px;">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Total Payments -->
            <div class="col-sm-12 col-md mt-1 mb-1 card_padding">
                <div class="details_card">
                    <div class="d-flex flex-wrap" style="margin: unset;">
                        <div class="col-auto" style="padding: unset;">
                            <div class="out_stock_color_box"></div>
                        </div>
                        <div class="col-md-12">
                            <span class="main_card_topic">Total Payments</span>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per">This Month</span>
                            <div style="border-right: 2px solid #00000029;">
                                <span id="card-total-count-month" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                        <div class="col-6 text-center" style="padding: unset;">
                            <span class="card_per_red">This Year</span>
                            <div>
                                <span id="card-total-count-year" style="font-size: 25px;">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Filters Section -->
    {{-- <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row" style="margin: unset">

                <!-- Mobile Export Button -->
                <div class="col-md-3 col-sm-12 justify-content-end mb-1 mt-1 d-flex align-items-center padding_5px_lr d-block d-md-none" style="padding: unset;">
                    <div class="justify-content-end row" style="margin: unset;">
                        <div class="col-auto">
                            <button class="gray_button export-btn" onclick="exportSalesTax()">Export</button>
                        </div>
                    </div>
                </div>

                <!-- Date Range Filter -->
                <div class="col-md-3 col-sm-8 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr" style="margin: unset;">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Select Date Range |</span>
                        <div class="calendar_div col-sm-7 p-0" style="display: flex; align-items: center; gap: 6px;">
                            <i class="fa fa-calendar" style="color: #47D6B6;"></i>
                            <span id="selected-range" style="cursor: pointer;"></span>
                        </div>
                    </div>
                </div>

                <!-- Search Input -->
                <div class="col-md-6 col-sm-12 d-flex align-items-center justify-content-center mb-1 mt-1 padding_5px_lr">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px; color: #B3B3B3; position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" name="search" id="search" class="form-control" placeholder="Search items..."
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>

                <!-- Desktop Export Button -->
                <div class="col-md-3 col-sm-12 justify-content-end mb-1 mt-1 d-flex align-items-center padding_5px_lr d-none d-md-block" style="padding: unset;">
                    <div class="justify-content-end row" style="margin: unset;">
                        <div class="col-auto">
                            <button class="gray_button export-btn" onclick="exportSalesTax()">Export</button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Second Filter Row: Dropdowns -->
            <div class="row mt-3" style="margin: unset">

                <!-- Inventory Type Filter -->
                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-4 p-0 text-end">Inventory Type |</span>
                        <select class="filter_text col-sm-8 p-0" name="inventory_type_id" id="inventory_type_id">
                            <option class="filter_text" value="">All</option>
                            @foreach($inventoryTypes as $inventoryType)
                                <option class="filter_text" value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Sales Channel Filter -->
                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-4 p-0 text-end">Sales Channel |</span>
                        <select class="filter_text col-sm-8 p-0" name="sales_channel_id" id="sales_channel_id">
                            <option class="filter_text" value="">All</option>
                            @foreach($salesChannels as $salesChannel)
                                <option class="filter_text" value="{{ $salesChannel->id }}">{{ $salesChannel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Tax Amount Filter -->
                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-4 p-0 text-end">Tax Filter |</span>
                        <select class="filter_text col-sm-8 p-0" name="tax_filter" id="tax_filter">
                            <option class="filter_text" value="">All</option>
                            <option class="filter_text" value="with_tax">With Tax Only (> $0.00)</option>
                            <option class="filter_text" value="zero_tax">Zero Tax ($0.00)</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
    </div> --}}
    <div class="col-lg-12">
    <div class="card main_filter_card sales-filters" style="padding: 10px;">

        <!-- Row 1: Search + Export -->
        {{-- <div class="row" style="margin: unset">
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
                <button class="gray_button export-btn" onclick="exportSalesTax()">Export</button>
            </div>
        </div> --}}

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

            <!-- Inventory Type -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100">
                    <span class="filter_text">Inventory Type |</span>
                    <select class="filter_text" name="inventory_type_id" id="inventory_type_id">
                        <option class="filter_text" value="">All</option>
                        @foreach($inventoryTypes as $inventoryType)
                            <option class="filter_text" value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Sales Channel -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100">
                    <span class="filter_text">Sales Channel |</span>
                    <select class="filter_text" name="sales_channel_id" id="sales_channel_id">
                        <option class="filter_text" value="">All</option>
                        @foreach($salesChannels as $salesChannel)
                            <option class="filter_text" value="{{ $salesChannel->id }}">{{ $salesChannel->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Tax Filter -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100">
                    <span class="filter_text">Tax Filter |</span>
                    <select class="filter_text" name="tax_filter" id="tax_filter">
                        <option class="filter_text" value="">All</option>
                        <option class="filter_text" value="with_tax">With Tax Only (> $0.00)</option>
                        <option class="filter_text" value="zero_tax">Zero Tax ($0.00)</option>
                    </select>
                </div>
            </div>

        </div>
    </div>
</div>

    <!-- Table Section -->
    <div class="col-lg-12" style="margin-top: 10px;">
        <div class="card main_filter_card" style="padding: 10px;">

            <div class="row" style="margin: unset">
                {{-- <div class="col-md-3"></div> --}}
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
                    <button class="gray_button export-btn" onclick="exportSalesTax()">Export</button>
                </div>
            </div>

            <div class="recent_order" style="padding: 5px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <tr>
                            <th scope="col" class="table_header_text" style="width: 40px; text-align:center;">
                                <input type="checkbox" id="selectAll" />
                            </th>
                            <th scope="col" class="table_header_text">Payout Date</th>
                            <th scope="col" class="table_header_text">Order ID</th>
                            <th scope="col" class="table_header_text">Inventory Type</th>
                            <th scope="col" class="table_header_text">Sales Channel</th>
                            <th scope="col" class="table_header_text" style="text-align: right; padding-right: 20px;">Tax Amount</th>
                        </tr>
                    </thead>

                    <tbody id="sales_tax_tbody">
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px;" class="table_body_text_2">
                                <span>Loading sales tax reports...</span>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <!-- Pagination Bar matching order_reports -->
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

    @include('pages.orders.view')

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

        $(function () {
            // Default start = past 30 days, end = today
            const start = moment().subtract(29, 'days');
            const end = moment();

            currentStartDate = start.format('YYYY-MM-DD');
            currentEndDate = end.format('YYYY-MM-DD');

            function updateDisplay(startDate, endDate) {
                $('#selected-range').html(startDate.format('DD MMM YY') + ' – ' + endDate.format('DD MMM YY'));
                currentStartDate = startDate.format('YYYY-MM-DD');
                currentEndDate = endDate.format('YYYY-MM-DD');
                currentPage = 1;
                loadSalesTaxReports();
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

            // Initialize Select2 filters matching order_reports
            $('#inventory_type_id, #sales_channel_id, #tax_filter').select2({
                allowClear: true,
                placeholder: 'All',
                width: 'resolve'
            });

            // Trigger load when select2 or inputs change
            $('#inventory_type_id, #sales_channel_id, #tax_filter').on('change', function () {
                currentPage = 1;
                loadSalesTaxReports();
            });

            // Search input with debounce
            let searchTimer = null;
            $('#search').on('input', function () {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function () {
                    currentPage = 1;
                    loadSalesTaxReports();
                }, 350);
            });

            // Initial display and load
            $('#selected-range').html(start.format('DD MMM YY') + ' – ' + end.format('DD MMM YY'));
            loadSalesTaxReports();
        });

        // Load Sales Tax Reports via AJAX
        function loadSalesTaxReports(page = null) {
            if (page !== null) {
                currentPage = page;
            }

            const tbody = $('#sales_tax_tbody');
            tbody.html('<tr><td colspan="6" style="text-align: center; padding: 20px;" class="table_body_text_2"><span>Loading sales tax reports...</span></td></tr>');

            const inventoryTypeId = $('#inventory_type_id').val();
            const salesChannelId = $('#sales_channel_id').val();
            const taxFilter = $('#tax_filter').val();
            const search = $('#search').val();

            $.ajax({
                url: '{{ route("sales_tax_report.api.get_taxes") }}',
                type: 'GET',
                data: {
                    page: currentPage,
                    per_page: perPage,
                    start_date: currentStartDate,
                    end_date: currentEndDate,
                    inventory_type_id: inventoryTypeId,
                    sales_channel_id: salesChannelId,
                    tax_filter: taxFilter,
                    search: search
                },
                success: function (response) {
                    renderTable(response.data);
                    updatePagination(response);

                    // Update Top Cards
                    if (response.cards) {
                        $('#card-total-tax-month').text('$' + response.cards.total_tax_month);
                        $('#card-total-tax-year').text('$' + response.cards.total_tax_year);
                        $('#card-taxed-count-month').text(response.cards.taxed_count_month);
                        $('#card-taxed-count-year').text(response.cards.taxed_count_year);
                        $('#card-avg-tax-month').text('$' + response.cards.avg_tax_month);
                        $('#card-avg-tax-year').text('$' + response.cards.avg_tax_year);
                        $('#card-total-count-month').text(response.cards.total_count_month);
                        $('#card-total-count-year').text(response.cards.total_count_year);
                    }
                },
                error: function (xhr) {
                    tbody.html('<tr><td colspan="6" style="text-align: center; padding: 20px;" class="table_body_text_2"><span style="color:red;">Error loading report data. Please try again.</span></td></tr>');
                    console.error('Error loading sales tax reports:', xhr);
                }
            });
        }

        // Render table rows
        function renderTable(data) {
            const tbody = $('#sales_tax_tbody');

            if (!data || data.length === 0) {
                tbody.html('<tr><td colspan="6" style="text-align: center; padding: 20px;" class="table_body_text_2"><span>No records found</span></td></tr>');
                return;
            }

            let html = '';
            data.forEach(function (item) {
                html += '<tr style="border-bottom: 1px solid #DEDEDE;">';
                html += '<td style="text-align:center;">';
                html += '<input type="checkbox" class="rowCheckbox" value="' + item.order_id + '" />';
                html += '</td>';
                html += '<td scope="col" class="table_body_text_2">' + item.payout_date + '</td>';
                html += '<td scope="col" class="table_body_text_2">';
                html += '<a href="javascript:void(0);" class="text_link view-order" data-id="' + item.order_id + '">';
                html += item.order_number;
                html += '</a>';
                html += '</td>';
                html += '<td scope="col" class="table_body_text_2">' + item.inventory_type + '</td>';
                html += '<td scope="col" class="table_body_text_2">' + item.sales_channel + '</td>';
                html += '<td scope="col" class="table_body_text_2" style="text-align: right; padding-right: 20px; font-weight: 500;">' + item.tax_amount + '</td>';
                html += '</tr>';
            });

            tbody.html(html);
        }

        // Update pagination controls (matching order_reports)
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

        // Go to specific page
        function goToPage(page) {
            currentPage = page;
            loadSalesTaxReports(page);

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

        // If any single row checkbox changes -> update header checkbox state
        $(document).on('change', '.rowCheckbox', function () {
            const all = $('.rowCheckbox').length;
            const checked = $('.rowCheckbox:checked').length;
            $('#selectAll').prop('checked', all > 0 && all === checked);
        });

        // Export sales tax report to Excel for current filters
        function exportSalesTax() {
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

            const search = $('#search').val();
            const inventoryTypeId = $('#inventory_type_id').val();
            const salesChannelId = $('#sales_channel_id').val();
            const taxFilter = $('#tax_filter').val();

            if (search) params.append('search', search);
            if (inventoryTypeId) params.append('inventory_type_id', inventoryTypeId);
            if (salesChannelId) params.append('sales_channel_id', salesChannelId);
            if (taxFilter) params.append('tax_filter', taxFilter);

            const exportUrl = '{{ route("sales_tax_report.export") }}' + '?' + params.toString();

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
    </script>

@endsection
