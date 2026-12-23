@extends('layouts.app')

@section('content')


<style>
        /* ===== Payment Report ===== */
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
            <span class="top_topic_text">Payment Report</span>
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

    {{-- ===== Summary cards ===== --}}
    <div class="or-stats">
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">All Payments</span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="card_total_payments_month">$0.00</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="card_total_payments_year">$0.00</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Completed Payments</span><span class="or-tag or-tag-green"></span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="card_complete_payments_month">$0.00</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="card_complete_payments_year">$0.00</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Pending Payments</span><span class="or-tag or-tag-yellow"></span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="card_pending_payments_month">$0.00</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="card_pending_payments_year">$0.00</span></div>
            </div>
        </div>
        <div class="or-stat">
            <div class="or-stat-head"><span class="or-stat-title">Cancel Payments</span><span class="or-tag or-tag-red"></span></div>
            <div class="or-boxes">
                <div class="or-box"><span class="or-box-label">This Month</span><span class="or-box-value" id="card_cancel_payments_month">$0.00</span></div>
                <div class="or-box or-box-year"><span class="or-box-label">This Year</span><span class="or-box-value" id="card_cancel_payments_year">$0.00</span></div>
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

        <label class="op-chip" for="payment_method">
            Payment Method |
            <select name="payment_method" id="payment_method">
                <option value="all">All</option>
                @foreach($paymentMethods as $method)
                    <option value="{{ $method }}">{{ $method }}</option>
                @endforeach
            </select>
        </label>

        <label class="op-chip" for="payment_status">
            Payment Status |
            <select name="payment_status" id="payment_status">
                <option value="all">All</option>
                <option value="0">Pending</option>
                <option value="1">Paid</option>
                <option value="2">Failed</option>
            </select>
        </label>

        <label class="op-chip" for="delivery_method">
            Delivery Method |
            <select name="delivery_method" id="delivery_method">
                <option value="all">All</option>
                @foreach($deliveryMethods as $method)
                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                @endforeach
            </select>
        </label>

        <button type="button" id="clear_filters" class="rp-clear" title="Clear Filters">
            <i class="fa fa-times"></i> Clear Filters
        </button>
    </div>

    {{-- ===== Payments list ===== --}}
    <div class="op-card rp-list or-gap">
        <div class="row g-2 align-items-center rp-toolbar">
            <div class="col-6 col-md-3">
                <span class="rp-count"><span id="payments_count">0 Payments</span><span class="rp-sep">|</span><span id="pr_selected_count">0</span> Selected</span>
            </div>
            <div class="col-12 col-md-6 order-3 order-md-2">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" name="search_input" id="search_input" placeholder="Order Search">
                </div>
            </div>
            <div class="col-6 col-md-3 order-2 order-md-3 text-end">
                <button type="button" class="cm-btn-outline export_report"><i class="fa fa-download"></i> Export</button>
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
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Sales Channel</th>
                        <th scope="col" class="table_header_text">Payment Method</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Sub Total ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Shipping Rate (%)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Shipping Fee ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Sales Tax Rate (%)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Sales Tax ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Invoice Total ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Processing Fee ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Paid Amount ($)</th>
                    </tr>
                </thead>

                <tbody id="pending_orders">
                </tbody>
            </table>
        </div>

        <div class="rp-footer">
            <span class="rp-showing" id="pr_showing"></span>
            <div id="pagination_container"></div>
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
            $('#range-from').text(startDate.format('MM/DD/YYYY'));
            $('#range-to').text(endDate.format('MM/DD/YYYY'));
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
            updateSelectedCount();
        });

        // "0 Selected" in the toolbar
        function updateSelectedCount() {
            $('#pr_selected_count').text(document.querySelectorAll(".rowCheckbox:checked").length);
        }

        $(document).on("change", ".rowCheckbox", function () {
            const all = document.querySelectorAll(".rowCheckbox").length;
            const checked = document.querySelectorAll(".rowCheckbox:checked").length;
            document.getElementById("selectAll").checked = (all === checked && all > 0);
            updateSelectedCount();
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
                        tbody.append('<tr><td colspan="14" class="text-center table_body_text_2 p-3">No payments found</td></tr>');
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
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${String(item.sub_total).replace(/\$/g, '')}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${String(item.shipping_fee_rate).replace(/%/g, '')}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${String(item.shipping_fee).replace(/\$/g, '')}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${String(item.sales_tax_rate).replace(/%/g, '')}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${String(item.tax).replace(/\$/g, '')}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${String(item.invoice_total).replace(/\$/g, '')}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${String(item.processing_fee).replace(/\$/g, '')}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${String(item.paid_amount).replace(/\$/g, '')}</td>
                            </tr>`;
                            tbody.append(tr);
                        });
                    }

                    document.getElementById("selectAll").checked = false;
                    updateSelectedCount();

                    // "Showing 1 - 10 of 34 results" (every page is full except the last one)
                    let shown = response.data.length;
                    let from = response.current_page < response.last_page
                        ? (response.current_page - 1) * shown + 1
                        : response.total - shown + 1;
                    $('#pr_showing').text(shown ? `Showing ${from} - ${from + shown - 1} of ${response.total} results` : '');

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

            if (!response.total) return;   // show the page box even when there is only 1 page

            let html = '<ul class="pagination pagination-sm">';

            // Prev button
            if (response.current_page > 1) {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page - 1}">&lsaquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&lsaquo;</a></li>`;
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
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page + 1}">&rsaquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&rsaquo;</a></li>`;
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
