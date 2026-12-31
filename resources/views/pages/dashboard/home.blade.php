@extends('layouts.app')

@section('content')

    <style>
        /* ===== Dashboard (shared theme) ===== */
        .col-content > .row { margin-left: -8px !important; margin-right: -8px !important; }
        .detail_card_padding { padding: 8px; }
        .dash-card { height: 100%; padding: 14px 16px; background: #fff; border: 0 !important; border-radius: 6px; box-shadow: none !important; }
        .dash-welcome { font-size: 22px; font-weight: 600; color: #14191D; }
        .dash-sub { font-size: 14px; color: #8A9198; }

        /* Stat cards */
        .main_card_topic { font-size: 13px; font-weight: 600; text-transform: uppercase; color: #14191D; }
        .dash-value { display: block; margin-top: 6px; font-size: 26px; font-weight: 600; color: #14191D; line-height: 1.2; }
        .dash-card a { color: #8A9198 !important; }
        .dash-card a:hover { color: #14191D !important; }
        .pending_color_box, .order_color_box, .out_stock_color_box { width: 8px; height: 8px; border-radius: 2px; }
        .pending_color_box { background-color: #47D6B6; }
        .order_color_box { background-color: #ABFF7D; }
        .out_stock_color_box { background-color: #FF2D6F; }
        .card_center { display: flex; align-items: center; flex-wrap: wrap; }

        /* Card titles */
        .dash-title, .most_selling_product_topic { margin: 0; font-size: 16px; font-weight: 600; text-transform: uppercase; color: #14191D; }
        .popular_product_top { padding-bottom: 10px; border-bottom: 1px solid #ECEDEE; }

        /* Search box */
        #search_input { height: 38px !important; border: 1px solid #E1E3E5; border-radius: 4px; font-size: 14px !important; color: #14191D !important; box-shadow: none; }
        #search_input:focus { border-color: #47D6B6; }

        /* Period dropdowns as chips */
        .top_main_cards {
            --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
            appearance: none; padding: 4px 26px 4px 12px !important; border: 1px solid #E1E3E5 !important; border-radius: 20px !important;
            background: #F4F5F6 var(--chev) right 10px center / 9px no-repeat; font-size: 13px; color: #333F48; cursor: pointer; outline: 0;
        }
        .top_main_cards:focus { border-color: #47D6B6 !important; }

        /* Table */
        #recent_pending_table { min-width: 800px; margin: 0; }
        #recent_pending_table > :not(:first-child) { border-top: 0 !important; }
        .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0 !important; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
        .table_body_text, .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 10px !important; border: 0 !important; vertical-align: middle !important; }
        #pending_orders tr { border-bottom: 1px solid #ECEDEE; }
        .order_id_link { color: #14191D !important; font-weight: 600; text-decoration: none !important; }
        .order_id_link:hover { color: #2fb698 !important; }

        /* Search results dropdown */
        .search-result-item { display: flex; align-items: center; padding: 12px 16px; text-decoration: none !important; color: #1e293b !important; border-bottom: 1px solid #f1f5f9; transition: background-color .2s ease; }
        .search-result-item:last-child { border-bottom: none; }
        .search-result-item:hover { background-color: #f8fafc; }
        .search-result-img { width: 40px; height: 40px; margin-right: 12px; flex-shrink: 0; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0; }
        .search-result-info { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .search-result-name { font-size: 13px; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .search-result-meta { margin-top: 2px; font-size: 11px; color: #64748b; }
        .search-result-stock { flex-shrink: 0; text-align: right; padding-left: 10px; }
        .search-result-stock-pill { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
        .search-result-stock-pill.in-stock { background-color: #ecfdf5; color: #10b981; }
        .search-result-stock-pill.out-of-stock { background-color: #fef2f2; color: #ef4444; }
        .highlight-text { padding: 0 1px; border-radius: 2px; background-color: #fffbeb; color: #d97706; font-weight: 600; }

        @media (max-width: 1440px) {
            .dash-value { font-size: 24px; }
            .dash-welcome { font-size: 20px; }
        }
        .btn-go-to-pos {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        .btn-go-to-pos:hover{
            background: #fde68a;
            color: #92400e;
            border: 1px solid #fef3c7;
        }

        /* ===== Desktop: the mobile-only pieces stay hidden (desktop look unchanged) ===== */
        .dash-mobile-title, .dash-view-text { display: none; }

        /* =====================================================================
           MOBILE ONLY (phones, up to 767px)
           ===================================================================== */
        @media (max-width: 767.98px) {
            .dash-mobile-title { display: block; margin: 0; padding: 16px 12px 10px; font-size: 18px; font-weight: 600; color: #14191D; }
            /* the mobile layout removes all page padding, so give the dashboard its own side space */
            body .main_content .content-div > .dash-page.col-content { padding-left: 12px !important; padding-right: 12px !important; }
            .dash-page.col-content > .row { margin-left: 0 !important; margin-right: 0 !important; }
            .dash-page .detail_card_padding { padding: 0; margin-bottom: 10px; }
            .dash-page .dash-card { padding: 12px; border-radius: 8px; }

            /* --- Welcome + search: one white card --- */
            .dash-page .dash-top-row { row-gap: 0; }
            .dash-page .dash-welcome-col,
            .dash-page .dash-search-col { background: #fff; padding: 12px 12px 0; }
            .dash-page .dash-welcome-col { border-radius: 8px 8px 0 0; box-shadow: 0 2px 8px rgba(20, 25, 29, .06); }
            .dash-page .dash-search-col { padding: 10px 12px 12px; border-radius: 0 0 8px 8px; box-shadow: 0 4px 8px rgba(20, 25, 29, .06); }
            .dash-page .dash-welcome { font-size: 16px; }
            .dash-page .dash-sub { font-size: 11px; }
            .dash-page #search_input { height: 34px !important; padding-left: 34px !important; border: 1px solid #F4F5F6 !important; border-radius: 6px !important; background: #F4F5F6 !important; font-size: 12px !important; }
            .dash-page .search-container .fa-search { left: 12px !important; font-size: 13px !important; color: #5C656D !important; }

            /* --- "This Month" (left)  +  "Go to POS" (right) --- */
            .dash-page .dash-actions-col { justify-content: space-between !important; padding: 12px 0 10px; }
            .dash-page .dash-actions-col > .col-auto { padding: 0; }
            .dash-page .dash-period-wrap { order: -1; }
            .dash-page .top_main_cards { padding: 4px 24px 4px 8px !important; border: 1px solid #D6D8DA !important; border-radius: 4px !important; background-color: #fff; background-position: right 8px center; font-size: 12px; }
            .dash-page .btn-go-to-pos { padding: 5px 10px; border-radius: 4px; border: 1px solid #47D6B6; background: #47D6B6; color: #fff; font-size: 12px; }
            .dash-page .btn-go-to-pos:hover { background: #3cc3a5; border-color: #3cc3a5; color: #fff; }

            /* --- 4 stat cards: 2 per row, arrow on the right --- */
            .dash-page .dash-stat { flex: 0 0 50%; max-width: 50%; margin-bottom: 8px; }
            .dash-page .dash-stat:nth-child(odd) { padding-right: 4px; }
            .dash-page .dash-stat:nth-child(even) { padding-left: 4px; }
            .dash-page .dash-stat .dash-card { padding: 8px 10px; border-radius: 6px; }
            .dash-page .dash-stat .dash-card > .row { display: grid; grid-template-columns: minmax(0, 1fr) auto; grid-template-areas: "label link" "value link"; align-items: center; }
            .dash-page .dash-stat .ds-dot { display: none; }
            .dash-page .dash-stat .ds-label { grid-area: label; padding: 0; min-width: 0; }
            .dash-page .dash-stat .ds-link { grid-area: link; padding: 0 0 0 6px; margin: 0 !important; }
            .dash-page .dash-stat .ds-value { grid-area: value; padding: 0; }
            .dash-page .dash-stat .main_card_topic { display: block; font-size: 11px; font-weight: 400; text-transform: none; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .dash-page .dash-stat .dash-value { margin-top: 0; font-size: 16px; }
            .dash-page .dash-stat .ds-link a { color: #14191D !important; font-size: 20px; line-height: 1; }

            /* --- card titles + "View All" link --- */
            .dash-page .dash-title, .dash-page .most_selling_product_topic { font-size: 15px; text-transform: none; }
            .dash-page .dash-view-icon { display: none; }
            .dash-page .dash-view-text { display: inline; font-size: 12px; color: #47D6B6; }
            .dash-page .dash-view-all { color: #47D6B6 !important; text-decoration: none; }
            .dash-page .card_center > .col-auto { padding-left: 0; padding-right: 0; }

            /* --- Summary chart --- */
            .dash-page .dash-summary-head { flex-wrap: nowrap !important; }
            .dash-page .dash-summary-head > div { display: flex; gap: 6px; }
            .dash-page #curve_chart { height: 230px !important; }

            /* --- Most Selling Products --- */
            .dash-page .popular_product_top { padding-bottom: 4px; border-bottom: 0; }
            .dash-page .ms-row { padding: 10px 0 !important; border-bottom: 1px solid #ECEDEE !important; }
            .dash-page .ms-row:last-child { border-bottom: 0 !important; }
            .dash-page .ms-img { width: 36px !important; height: 36px; border-radius: 4px !important; border: 1px solid #ECEDEE; }
            .dash-page .ms-name { display: block; font-size: 12px !important; font-weight: 600; color: #14191D !important; line-height: 1.35 !important; }
            .dash-page .ms-meta { font-size: 11px !important; margin-top: 3px !important; }

            /* --- Unfulfilled Orders: table becomes cards --- */
            .dash-page .recent_order { overflow: visible !important; margin-top: 10px !important; }
            .dash-page #recent_pending_table, .dash-page #recent_pending_table tbody { display: block; min-width: 0 !important; width: 100%; }
            .dash-page #recent_pending_table thead { display: none; }
            .dash-page #pending_orders tr.uo-row {
                display: flex; flex-wrap: wrap; align-items: center; gap: 6px 6px;
                margin-bottom: 10px; padding: 10px 12px; border: 1px solid #E1E3E5 !important; border-radius: 8px; background: #fff;
            }
            .dash-page #pending_orders tr.uo-row:last-child { margin-bottom: 0; }
            .dash-page #pending_orders tr.uo-row > td { display: block; padding: 0 !important; border: 0 !important; text-align: left !important; font-size: 12px; }
            .dash-page #pending_orders .uo-id { order: 1; flex: 1 1 auto; }
            .dash-page #pending_orders .uo-id .order_id_link { font-size: 14px; font-weight: 600; color: #14191D !important; }
            .dash-page #pending_orders .uo-pay { order: 2; }
            .dash-page #pending_orders .uo-ful { order: 3; }
            .dash-page #pending_orders .uo-pay span, .dash-page #pending_orders .uo-ful span { display: inline-block; min-width: 0 !important; padding: 1px 8px !important; font-size: 10px !important; }
            .dash-page #pending_orders .uo-date { order: 4; }
            .dash-page #pending_orders .uo-email { order: 5; }
            .dash-page #pending_orders .uo-date,
            .dash-page #pending_orders .uo-email { flex: 0 0 100%; display: flex !important; justify-content: space-between; gap: 10px; color: #14191D !important; }
            .dash-page #pending_orders .uo-email { word-break: break-all; text-align: right !important; }
            .dash-page #pending_orders .uo-date::before,
            .dash-page #pending_orders .uo-email::before { content: attr(data-label); flex: 0 0 auto; color: #8A9198; text-align: left; }
            .dash-page #pending_orders .uo-amount { order: 6; }
            .dash-page #pending_orders .uo-items { order: 7; }
            .dash-page #pending_orders .uo-amount,
            .dash-page #pending_orders .uo-items { flex: 1 1 0; min-width: 0; padding: 5px 8px !important; border-radius: 4px; background: #F4F5F6; color: #14191D !important; font-weight: 600; }
            .dash-page #pending_orders .uo-amount::before,
            .dash-page #pending_orders .uo-items::before { content: attr(data-label); display: block; margin-bottom: 2px; color: #8A9198; font-size: 11px; font-weight: 400; }
            .dash-page #pending_orders .uo-items-word { display: none; }
            .dash-page #pending_orders tr:not(.uo-row) { display: block; }
            .dash-page #pending_orders tr:not(.uo-row) > td { display: block; padding: 12px !important; }
        }
    </style>
    @section('topic')
        <div>
            <span class="top_topic_text">Dashboard</span>
        </div>
    @endsection

    <div class="dash-mobile-title">Dashboard</div>

    <div class="col-lg-12 col-content dash-page">
        <div class="row dash-top-row" style="margin: unset">
            <div class="col-md-3 col-sm-12 dash-welcome-col">
                <div>
                    <span class="dash-welcome">Welcome Back, {{ Auth::user()->name }}!</span>
                </div>
                <div>
                    <span class="dash-sub">Here's what happening with your store today</span>
                </div>
            </div>

            <div class="col-md-6 col-sm-12 d-flex align-items-center dash-search-col">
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

            <div class="col-md-3 col-sm-12 d-flex align-items-center justify-content-end dash-actions-col">
                <div class="col-auto dash-pos-wrap">
                    <a href="{{ route('posDashboard') }}" class="btn btn-go-to-pos" target="_blank">Go to POS</a>
                </div>
                <div class="col-auto dash-period-wrap">
                    <select name="top_main_cards" id="top_main_cards" class="top_main_cards">
                        <option value="this_month" selected>This Month</option>
                        <option value="this_year">This Year</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12 col-content dash-page">
        <div class="row" style="margin: unset">
            <div class="col-lg-3 col-md-6 col-sm-12 detail_card_padding dash-stat">
                <div class="card dash-card">
                    <div class="row " style="margin: unset;">
                        <div class="col-auto ds-label">
                            <span class="main_card_topic">POS Orders</span>
                        </div>
                        <div class="col-auto ml-auto ds-link">
                            <a href="{{ route('pos') }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                        <div class="ds-value">
                            <span id="pos_orders_val" class="dash-value">$0.00</span>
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

            <div class="col-lg-3 col-md-6 col-sm-12 detail_card_padding dash-stat">
                <div class="card dash-card">
                    <div class="row card_center" style="margin: unset;">
                        <div class="col-auto ds-dot" style="padding: unset;">
                            <div class="pending_color_box"></div>
                        </div>
                        <div class="col-auto ds-label">
                            <span class="main_card_topic">Ecommers Orders</span>
                        </div>
                        <div class="col-auto ml-auto ds-link">
                            <a href="{{ route('orders', ['sales_channel' => '1']) }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                        <div class="ds-value">
                            <span id="ecom_orders_val" class="dash-value">$0.00</span>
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


            <div class="col-lg-3 col-md-6 col-sm-12 detail_card_padding dash-stat">
                <div class="card dash-card">
                    <div class="row card_center" style="margin: unset;">
                        <div class="col-auto ds-dot" style="padding: unset;">
                            <div class="order_color_box"></div>
                        </div>
                        <div class="col-auto ds-label">
                            <span class="main_card_topic">Orders</span>
                        </div>
                        <div class="col-auto ml-auto ds-link">
                            <a href="{{ route('orders') }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                        <div class="ds-value">
                            <span id="total_orders_val" class="dash-value">0</span>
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

            <div class="col-lg-3 col-md-6 col-sm-12 detail_card_padding dash-stat">
                <div class="card dash-card">
                    <div class="row card_center" style="margin: unset;">
                        <div class="col-auto ds-dot" style="padding: unset;">
                            <div class="out_stock_color_box"></div>
                        </div>
                        <div class="col-auto ds-label">
                            <span class="main_card_topic">Out of stock product</span>
                        </div>
                        <div class="col-auto ml-auto ds-link">
                            <a href="{{ route('inventory', ['stock_filter' => 'out_of_stock']) }}" style="color: inherit;">
                                <span><i class="fa fas fa-circle-chevron-right"></i></span>
                            </a>
                        </div>
                        <div class="ds-value">
                            <span id="out_of_stock_val" class="dash-value">0</span>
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

    <div class="col-lg-12 col-content dash-page">
        <div class="row" style="margin: unset">
            <div class="col-lg-9 col-md-12 col-sm-12 mb-3 detail_card_padding" style="margin-bottom: unset !important;">
                <div class="card dash-card dash-summary-card">
                    <div class="dash-summary-head"
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                        <h2 class="dash-title">Summary</h2>
                        <div>
                            <select id="summary_chart_period" class="top_main_cards">
                                <option value="this_month">THIS MONTH</option>
                                <option value="this_year">THIS YEAR</option>
                            </select>

                            <select id="summary_chart_interval" class="top_main_cards">
                                <option value="weekly">WEEKLY</option>
                                <option value="daily">DAILY</option>
                            </select>
                        </div>
                    </div>
                    <div id="curve_chart" style="width: 100%; height: 400px;"></div>
                </div>
            </div>

            <div class="col-lg-3 col-md-12 col-sm-12 detail_card_padding">
                <div class="card dash-card">
                    <div class="row card_center popular_product_top" style="margin: unset;">
                        <div class="col-auto">
                            <span class="most_selling_product_topic">Most Selling Products</span>
                        </div>
                        <div class="col-auto ml-auto">
                            <a href="{{ route('inventory_report') }}" style="color: inherit;" class="dash-view-all">
                                <span class="dash-view-icon"><i class="fa fas fa-circle-chevron-right"></i></span>
                                <span class="dash-view-text">View All</span>
                            </a>
                        </div>
                    </div>

                    @forelse($mostSellingProducts as $item)
                        @php
                            $detail = $item->subProductDetail;
                            $img = $detail?->mockup_img_1;
                            $imageUrl = $img ? ec_asset($img) : asset('assets/product_img/test_product.png');
                        @endphp
                        <div class="card_center ms-row"
                            style="display: flex; align-items: center; margin: unset; padding: 10px; border-bottom: 1px solid rgb(230, 230, 230);">
                            <div style="flex: 0 0 auto;">
                                <img src="{{ $imageUrl }}" alt="image"
                                    onerror="this.onerror=null; this.src='{{ asset('assets/product_img/test_product.png') }}';"
                                    class="ms-img" style="object-fit: cover; border-radius: 8px; width: 40px;">
                            </div>
                            <div style="flex: 1; padding-left: 10px;">
                                <span class="ms-name" style="font-size: 12px; color: #898989; line-height: 1; word-break: break-word;">
                                    {{ $detail?->product_name ?? ('Sub Product #' . $item->sub_product_id) }}
                                </span>
                                <div class="ms-meta" style="font-size: 11px; color: #14191D; margin-top: 4px;">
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
                <div class="card dash-card">
                    <div class="row card_center"
                        style="margin: unset; display:flex; justify-content:space-between; align-items:center;">
                        <div class="col-auto">
                            <h2 class="dash-title">Unfulfilled Orders</h2>
                        </div>
                        <div class="col-auto ml-auto">
                            <a href="{{ route('orders', ['status' => '0']) }}" style="color: inherit;" class="dash-view-all">
                                <span class="dash-view-icon"><i class="fa fas fa-circle-chevron-right"></i></span>
                                <span class="dash-view-text">View All</span>
                            </a>
                        </div>
                    </div>

                    <div class="recent_order overflow-auto mt-3">
                        <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                            <thead>
                                <tr>
                                <th scope="col" class="table_header_text">Order ID</th>
                                <th scope="col" class="table_header_text">Date</th>
                                <th scope="col" class="table_header_text">Customer</th>
                                <th scope="col" class="table_header_text" style="text-align: right;"> Total Amount</th>
                                <th scope="col" class="table_header_text" style="text-align: right;">Items</th>
                                <th scope="col" class="table_header_text">Payment Status</th>
                                <th scope="col" class="table_header_text" style="text-align: center;">Fulfillment Status</th>
                                </tr>
                            </thead>

                            <tbody id="pending_orders">
                                @forelse($unfulfilledOrders as $order)
                                    <tr class="uo-row">
                                        <td scope="col" class="table_body_text uo-id">
                                            <a href="javascript:void(0);" class="order_id_link view-order"
                                                data-id="{{ $order->id }}">
                                                #{{ $odHelper->order_number($order->id) }}
                                            </a>
                                        </td>
                                        <td scope="col" class="table_body_text_2 uo-date" data-label="Date">
                                            {{ $odHelper->order_date($order->created_at, 'd M, Y') }}
                                        </td>
                                        <td scope="col" class="table_body_text_2 uo-email" data-label="Customer Email">
                                            {{ $order->userDetails->email ?? '' }}
                                        </td>
                                        <td scope="col" class="table_body_text_2 uo-amount" data-label="Total Amount" style="text-align: right;">
                                            ${{ number_format($order->sub_total, 2) }}
                                        </td>
                                        <td scope="col" class="table_body_text_2 uo-items" data-label="Item Quantity" style="text-align: right;">
                                            {{ $order->items_count }}<span class="uo-items-word"> items</span>
                                        </td>
                                        <td scope="col" class="table_body_text_2 uo-pay">
                                            {!! $odHelper->payment_status($order->payment_status ?? 0) !!}
                                        </td>
                                        <td scope="col" class="table_body_text_2 uo-ful" style="text-align: center;">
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

            // Mobile only (under 768px): smaller chart margins and text so the chart fits the phone screen.
            // Desktop keeps the original options above.
            var desktopOptions = options;
            function chartOptions() {
                if (window.innerWidth >= 768) return desktopOptions;
                return Object.assign({}, desktopOptions, {
                    legend: { position: 'top', alignment: 'end', textStyle: { color: '#444', fontSize: 11 } },
                    chartArea: { left: 50, top: 36, right: 10, bottom: 30 },
                    hAxis: { textStyle: { color: '#666', fontSize: 10 }, gridlines: { color: 'transparent' } },
                    vAxis: { minValue: 0, format: '$#,###', gridlines: { color: '#e8ebf0' }, textStyle: { color: '#666', fontSize: 10 } },
                    lineWidth: 2,
                    pointSize: 4
                });
            }
            chart.draw(data, chartOptions());

            // 🔁 Make chart responsive
            window.addEventListener('resize', () => chart.draw(data, chartOptions()));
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
