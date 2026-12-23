@extends('layouts.app')

@section('content')

    <style>
        /* ===== Sales Tax Report  ===== */
        .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
        .or-gap { margin-top: 12px; }
        .rp-list { display: flex; flex-direction: column; min-height: calc(100vh - 330px); }

        /* Summary cards */
        .or-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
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

        @media (max-width: 1199.98px) { .or-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 767.98px)  { .or-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 479.98px)  { .or-stats { grid-template-columns: 1fr; } }

        /* Payment Method logo (Visa / MasterCard / Amex): bigger, in a small white card like Figma */
        .rp-table td img[alt] {
            width: 30px !important; height: 20px; object-fit: contain; vertical-align: middle;
            margin-right: 6px !important; padding: 2px; background: #fff; border: 1px solid #E1E3E5; border-radius: 3px;
        }
        .rp-table .text_link { color: #14191D; font-weight: 500; text-decoration: none; }
        .rp-table .text_link:hover { color: #47D6B6; }
        .rp-sep { color: #D0D3D6; margin: 0 6px; }

        /* Footer */
        .rp-footer { margin-top: auto; padding-top: 14px; display: flex; justify-content: space-between; align-items: center; }
        #pagination_container .pagination { gap: 6px; margin: 0; }
        #pagination_container .page-link {
            min-width: 28px; height: 28px; padding: 0 8px !important; display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid transparent; border-radius: 4px !important; background: none !important; color: #8A9198 !important; font-size: 12px; box-shadow: none;
        }
        #pagination_container .page-item.active .page-link { border-color: #D6D8DA; background: #F4F5F6 !important; color: #14191D !important; }
        #pagination_container .page-item.disabled .page-link { color: #D0D3D6 !important; }
        #pagination_container .page-link:hover { background: #F4F5F6 !important; }
        .op-chip select { appearance: none; border: 0; outline: 0; padding: 0 14px 0 0; background: var(--chev) right center / 9px no-repeat; font-size: 13px; color: #333F48; cursor: pointer; }
        /* 14 columns: headers may use 2 lines so the whole table fits on a laptop screen */
        .rp-table thead th.table_header_text { white-space: normal !important; line-height: 1.25; vertical-align: middle; }
        .rp-table td small { font-size: 11px; }
        body .rp-table .table_header_text { font-size: 11px !important; padding: 10px 6px !important; }
        body .rp-table .table_body_text_2 { padding: 9px 6px !important; }

        /* modal Css (Order View popup) - unchanged */
        .modal_gray_card { margin-top: 5px; padding: 5px; background-color: #858585; }
        .font_12_white { color: white; font-size: 12px; }
        .modal_width { min-width: 70%; }
        .modal_details_1 { color: #555555; font-size: 12px; padding: 10px 0px; }
        .modal_details_2 { font-size: 12px; padding: 10px 0px; }
        .modal_table_header_text { border: unset; background-color: #D6D8DA !important; color: #0A0A0A !important; font-size: 13px; font-weight: 400; }
        address { margin-bottom: 0; }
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
    {{-- ===== Summary cards ===== --}}
    <div class="or-stats">
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Total Sales Tax</span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="card-total-tax-month">$0.00</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="card-total-tax-year">$0.00</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Taxed Payments</span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="card-taxed-count-month">0</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="card-taxed-count-year">0</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Average Sales Tax</span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="card-avg-tax-month">$0.00</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="card-avg-tax-year">$0.00</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Total Payments</span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="card-total-count-month">0</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="card-total-count-year">0</span></div>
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

        <label class="op-chip" for="inventory_type_id">
            Inventory Type |
            <select name="inventory_type_id" id="inventory_type_id">
                <option value="">All</option>
                @foreach($inventoryTypes as $inventoryType)
                    <option value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="op-chip" for="sales_channel_id">
            Sales Channel |
            <select name="sales_channel_id" id="sales_channel_id">
                <option value="">All</option>
                @foreach($salesChannels as $salesChannel)
                    <option value="{{ $salesChannel->id }}">{{ $salesChannel->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="op-chip" for="tax_filter">
            Tax Filter |
            <select name="tax_filter" id="tax_filter">
                <option value="">All</option>
                <option value="with_tax">With Tax Only (> $0.00)</option>
                <option value="zero_tax">Zero Tax ($0.00)</option>
            </select>
        </label>

        <button type="button" id="st_clear_filters" class="rp-clear" title="Clear Filters">
            <i class="fa fa-times"></i> Clear Filters
        </button>
    </div>

    {{-- ===== Records list ===== --}}
    <div class="op-card rp-list or-gap">
        <div class="row g-2 align-items-center rp-toolbar">
            <div class="col-6 col-md-3">
                <span class="rp-count"><span id="st_records_count">0 Records</span><span class="rp-sep">|</span><span id="st_selected_count">0</span> Selected</span>
            </div>
            <div class="col-12 col-md-6 order-3 order-md-2">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" name="search" id="search" placeholder="Order Search">
                </div>
            </div>
            <div class="col-6 col-md-3 order-2 order-md-3 text-end">
                <button type="button" class="cm-btn-outline export-btn" onclick="exportSalesTax()"><i class="fa fa-download"></i> <span class="export-text">Export</span></button>
            </div>
        </div>

        <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center rp-table" id="recent_pending_table" style="min-width: 100%;">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text" style="width: 40px; text-align: center;">
                            <input type="checkbox" id="selectAll" />
                        </th>
                        <th scope="col" class="table_header_text">Payout Date</th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text">Sales Channel</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Tax Amount ($)</th>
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
                $('#range-from').text(startDate.format('MM/DD/YYYY'));
                $('#range-to').text(endDate.format('MM/DD/YYYY'));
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

            // Clear Filters: search, dropdowns and date range back to the default (last 30 days)
            $('#st_clear_filters').on('click', function () {
                $('#search').val('');
                $('#inventory_type_id, #sales_channel_id, #tax_filter').val('').trigger('change.select2');
                const s = moment().subtract(29, 'days');
                const e = moment();
                const picker = $('#selected-range').data('daterangepicker');
                if (picker) { picker.setStartDate(s); picker.setEndDate(e); }
                updateDisplay(s, e);
            });

            // Initial display and load
            $('#range-from').text(start.format('MM/DD/YYYY'));
            $('#range-to').text(end.format('MM/DD/YYYY'));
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
                    $('#st_records_count').text((response.total || 0) + ' Records');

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
                html += '<td scope="col" class="table_body_text_2" style="text-align: right; font-weight: 500;">' + String(item.tax_amount).replace(/\$/g, '') + '</td>';
                html += '</tr>';
            });

            tbody.html(html);
            $('#selectAll').prop('checked', false);
            updateSelectedCount();
        }

        // "0 Selected" in the toolbar
        function updateSelectedCount() {
            $('#st_selected_count').text($('.rowCheckbox:checked').length);
        }

        // Update pagination controls (matching order_reports)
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
            updateSelectedCount();
        });

        // If any single row checkbox changes -> update header checkbox state
        $(document).on('change', '.rowCheckbox', function () {
            const all = $('.rowCheckbox').length;
            const checked = $('.rowCheckbox:checked').length;
            $('#selectAll').prop('checked', all > 0 && all === checked);
            updateSelectedCount();
        });

        // Export sales tax report to Excel for current filters
        function exportSalesTax() {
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
                exportBtn.prop('disabled', false);
                exportText.text(originalText);
            }, 1000);
        }
    </script>

@endsection
