@extends('layouts.app')

@section('content')

    <style>
        /* ===== Inventory Orders  ===== */
        .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
        .op-card + .op-card { margin-top: 12px; }
        .op-list { min-height: calc(100vh - 200px); }

        /* Filter chips (one line; scrolls sideways on small screens) */
        .op-filters { display: flex; align-items: center; gap: 8px; flex-wrap: nowrap; overflow-x: auto; scrollbar-width: thin; }
        .op-filters::-webkit-scrollbar { height: 4px; }
        .op-filters::-webkit-scrollbar-thumb { background: #D6D8DA; border-radius: 4px; }
        .op-chip {
            --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
            flex: 0 0 auto; display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
            background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px; font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
        }
        .op-chip:focus-within { border-color: #47D6B6; }
        .op-chip input, .op-chip select { border: 0; outline: 0; padding: 0; background-color: transparent; font-size: 13px; color: #333F48; cursor: pointer; }
        .op-chip select { appearance: none; max-width: 150px; padding-right: 14px; background: var(--chev) right center / 9px no-repeat; text-overflow: ellipsis; }
        .op-chip input::-webkit-calendar-picker-indicator { width: 9px; height: 9px; margin-left: 4px; background: var(--chev) center / 9px no-repeat; }
        #clear_filters_container { flex: 0 0 auto; margin-left: auto; position: sticky; right: 0; padding-left: 12px; background: #fff; }
        #clear_filters_btn { font-size: 14px; font-weight: 600; text-transform: uppercase; color: #14191D; white-space: nowrap; cursor: pointer; }
        #clear_filters_btn:hover { color: #E5484D; }
        @media (max-width: 1400px) {
            .op-filters { gap: 6px; }
            .op-chip { padding: 4px 9px; font-size: 12px; }
            .op-chip input, .op-chip select { font-size: 12px; }
            .op-chip select { max-width: 110px; }
            #clear_filters_btn { font-size: 12px; }
        }

        /* Toolbar */
        .io-count { font-size: 15px; color: #5C656D; }
        .op-search { position: relative; width: 300px; max-width: 100%; }
        .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
        .op-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
        .op-search input:focus { border-bottom-color: #47D6B6; }
        .green_button { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border: 0; border-radius: 4px; background: #47D6B6; color: #fff; font-size: 14px; font-weight: 600; text-transform: uppercase; white-space: nowrap; box-shadow: 0 3px 10px #196F6F29; }
        .green_button:hover { background: #3cc3a5; color: #fff; }

        /* Main table */
        #inventory_orders_table { min-width: 1100px; margin: 0; }
        #inventory_orders_table > :not(:first-child), .io-items > :not(:first-child) { border-top: 0 !important; }
        .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0 !important; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
        .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 10px !important; border: 0 !important; vertical-align: middle !important; }
        .table_body_text { border: unset !important; vertical-align: middle; }
        .io-col-icon { width: 50px; text-align: center; }
        .main-row { cursor: pointer; border-bottom: 1px solid #ECEDEE; }
        .main-row:hover > td { background: #FAFBFB; }
        .text_link { color: #14191D; font-weight: 600; text-decoration: none; }
        .expand-icon { display: inline-block; color: #14191D; transition: transform .3s; }
        .expanded .expand-icon { transform: rotate(90deg); }
        .io-inv-type + .io-inv-type::before { content: ", "; }

        /* Pills */
        .io-pill, .pending_card, .paid_card { display: inline-block; padding: 2px 12px; border: 1px solid; border-radius: 20px; font-size: 12px; white-space: nowrap; }
        .io-pill { color: #7A8187; background: #EFF0F1; border-color: #E1E3E5; }
        .pending_card { color: #E0A800; background: #FFF6D6; border-color: #FBE6A2; }
        .paid_card { color: #3BAA6B; background: #E8F8EE; border-color: #CDEFD9; }

        /* Action icons (same Edit / Add-to-stock links as before) */
        .td-action { white-space: nowrap; text-align: center; }
        .io-icon { display: inline-block; padding: 2px 9px; color: #8A9198; font-size: 15px; line-height: 1; text-decoration: none; }
        .io-icon + .io-icon { border-left: 1px solid #D6D8DA; }
        .io-icon:hover { color: #14191D; }
        .io-icon.confirm-add-inventory:hover { color: #3BAA6B; }

        /* Opened order: items */
        .expandable-row > td { padding: 0 !important; background: #fff !important; }
        .io-items { width: 100%; margin: 0; }
        .io-items th.io-col-icon, .io-items td.io-col-icon { background: #fff !important; }
        .io-items tbody td:not(.io-col-icon) { background: #F4F4F4 !important; border-bottom: 1px solid #E6E6E6 !important; }

        /* Pagination ({{ $inventoryOrders->links() }}) */
        .io-pagination .pagination { margin: 0; gap: 4px; }
        .io-pagination .page-link { min-width: 30px; height: 30px; padding: 0 8px; display: flex; align-items: center; justify-content: center; border: 1px solid transparent; border-radius: 2px !important; color: #8A9198; font-size: 13px; box-shadow: none; }
        .io-pagination .page-item.active .page-link { background: #F4F5F6; border-color: #D6D8DA; color: #14191D; }
        .io-pagination .page-item.disabled .page-link { opacity: .4; background: none; }
        .io-pagination nav > div:first-child { display: none; }
        .io-pagination p { margin: 0; font-size: 13px; color: #8A9198; }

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
        .io-mobile-head, .io-mobile-filter { display: none; }

        /* =====================================================================
           MOBILE ONLY (up to 767px) — Figma "Inventory Orders" mobile design.
           ===================================================================== */
        @media (max-width: 767.98px) {
            .io-mobile-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 0 12px; padding: 16px 0 12px; }
            .io-mobile-title { font-size: 18px; font-weight: 600; color: #14191D; }
            .io-mobile-head .green_button { padding: 6px 10px; font-size: 12px; text-transform: none; }
            .io-toolbar > .io-add-col { display: none !important; }
            .content-div > .op-card { margin-left: 12px; margin-right: 12px; }

            /* filter card: 2 boxes per row, last box full width, then Clear Filters + Filter */
            body .io-filter-card { padding: 10px; border-radius: 8px; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
            body .io-filter-card .op-filters { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px !important; overflow: visible !important; }
            body .io-filter-card .op-filters .op-chip {
                position: relative; display: flex; min-width: 0 !important; height: 30px; margin: 0; padding: 0 !important;
                border: 1px solid #D6D8DA; border-radius: 4px; background: #fff; font-size: 0 !important; overflow: hidden;
            }
            body .io-filter-card .op-filters .op-chip:last-of-type:nth-of-type(odd) { grid-column: 1 / -1; }
            body .io-filter-card .op-filters .op-chip input,
            body .io-filter-card .op-filters .op-chip select {
                field-sizing: fixed; flex: 1 1 auto !important; width: 100% !important; min-width: 0 !important; max-width: none !important; height: 100%;
                padding: 0 8px !important; font-size: 12px !important; color: #14191D;
            }
            body .io-filter-card .op-filters .op-chip select { padding-right: 24px !important; background-position: right 8px center !important; background-size: 9px !important; }
            body .io-filter-card .op-filters .op-chip::before {
                position: absolute; left: 1px; top: 1px; bottom: 1px; right: 26px; z-index: 1; display: flex; align-items: center;
                padding: 0 8px; background: #fff; font-size: 12px; color: #8A9198; pointer-events: none;
            }
            body .io-filter-card .op-chip[for="start_date"]::before { content: "Start Date"; }
            body .io-filter-card .op-chip[for="end_date"]::before { content: "End Date"; }
            body .io-filter-card .op-chip[for="type"]::before { content: "Type"; }
            body .io-filter-card .op-chip[for="inventory_type_id"]::before { content: "Inventory Type"; }
            body .io-filter-card .op-chip[for="status"]::before { content: "Status"; }
            body .io-filter-card .op-chip.op-has-value::before { display: none; }
            body .io-filter-card #clear_filters_container { display: block !important; position: static !important; margin: 0 !important; padding: 0; background: none; }
            body .io-filter-card #clear_filters_btn, body .io-filter-card .io-mobile-filter {
                display: flex !important; align-items: center; justify-content: center; width: 100% !important; height: 32px !important; margin: 0 !important; padding: 0 10px !important;
                border-radius: 4px !important; font-size: 12px !important; font-weight: 400; text-transform: none;
            }
            body .io-filter-card #clear_filters_btn { border: 1px solid #D6D8DA !important; background: #fff !important; color: #14191D; }
            body .io-filter-card #clear_filters_btn .op-clear-text { display: inline !important; }
            body .io-filter-card #clear_filters_btn i { margin-right: 6px !important; }
            body .io-filter-card .io-mobile-filter { border: 1px solid #14191D; background: #14191D; color: #fff; font-weight: 600; }

            /* list area: search card, count, then order cards */
            body .content-div > .op-card.op-list { min-height: 0; margin-top: 12px; padding: 0; background: transparent; }
            .io-toolbar { margin: 0 !important; padding-bottom: 0 !important; --bs-gutter-x: 0; }
            .io-toolbar > [class*="col"] { padding: 0 !important; }
            .io-toolbar > .io-search-col { order: 1 !important; padding: 12px !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
            .io-toolbar > .io-count-col { order: 2 !important; flex: 0 0 100%; max-width: 100%; margin-top: 12px; }
            .io-count { font-size: 12px; }
            .io-search-col .op-search { width: 100%; }
            .io-search-col .op-search i { left: 12px; font-size: 13px; color: #5C656D; }
            .io-search-col .op-search input { height: 36px; padding: 0 10px 0 32px; border: 1px solid #E1E3E5; border-radius: 6px; background: #F4F5F6; font-size: 12px; }

            .op-list .recent_order { overflow: visible !important; margin-top: 8px; }
            body #inventory_orders_table { display: block; min-width: 0; }
            #inventory_orders_table > thead { display: none; }
            #inventory_orders_table > tbody { display: block; }
            body #inventory_orders_body > tr.main-row {
                display: flex; flex-wrap: wrap; align-items: center; gap: 6px;
                margin-top: 10px; padding: 12px; border: 0 !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08);
            }
            body #inventory_orders_body > tr.main-row.expanded { border-radius: 8px 8px 0 0; }
            body #inventory_orders_body > tr.main-row:hover > td { background: transparent; }
            body #inventory_orders_body > tr.main-row > td { display: block; width: auto; padding: 0 !important; font-size: 12px !important; text-align: left !important; }
            /* top line: order no, status, edit / add-to-stock, arrow */
            #inventory_orders_body > tr.main-row > td:nth-child(2) { order: 1; flex: 1 1 auto; }
            #inventory_orders_body > tr.main-row > td:nth-child(2) .text_link { font-size: 15px; }
            #inventory_orders_body > tr.main-row > td:nth-child(10) { order: 2; }
            #inventory_orders_body > tr.main-row > td:nth-child(11) { order: 3; }
            #inventory_orders_body > tr.main-row > td:nth-child(1) { order: 4; margin-left: 4px; }
            body #inventory_orders_body > tr.main-row > td:nth-child(10) span { min-width: 0 !important; padding: 1px 10px !important; font-size: 10px !important; }
            #inventory_orders_body .io-icon { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; margin-left: 4px; padding: 0; border: 1px solid #47D6B6 !important; border-radius: 4px; color: #2fb698; font-size: 12px; }
            /* label (left) + value (right) rows */
            #inventory_orders_body > tr.main-row > td:nth-child(n+3):nth-child(-n+9) { flex: 0 0 100%; margin-top: 2px; text-align: right !important; word-break: break-word; }
            #inventory_orders_body > tr.main-row > td:nth-child(n+3):nth-child(-n+9)::before { float: left; margin-right: 12px; color: #8A9198; }
            #inventory_orders_body > tr.main-row > td:nth-child(3) { order: 5; margin-top: 8px !important; }
            #inventory_orders_body > tr.main-row > td:nth-child(3)::before { content: "Date"; }
            #inventory_orders_body > tr.main-row > td:nth-child(4) { order: 6; }
            #inventory_orders_body > tr.main-row > td:nth-child(4)::before { content: "Inventory Type"; }
            #inventory_orders_body > tr.main-row > td:nth-child(5) { order: 7; }
            #inventory_orders_body > tr.main-row > td:nth-child(5)::before { content: "Type"; }
            #inventory_orders_body > tr.main-row > td:nth-child(5) .io-pill { padding: 1px 10px; font-size: 11px; }
            #inventory_orders_body > tr.main-row > td:nth-child(6) { order: 8; }
            #inventory_orders_body > tr.main-row > td:nth-child(6)::before { content: "EC Order ID"; }
            #inventory_orders_body > tr.main-row > td:nth-child(9) { order: 9; }
            #inventory_orders_body > tr.main-row > td:nth-child(9)::before { content: "Items"; }
            #inventory_orders_body > tr.main-row > td:nth-child(8) { order: 10; }
            #inventory_orders_body > tr.main-row > td:nth-child(8)::before { content: "Created By"; }
            #inventory_orders_body > tr.main-row > td:nth-child(7) { order: 11; }
            #inventory_orders_body > tr.main-row > td:nth-child(7)::before { content: "Description"; }
            #inventory_orders_body > tr:not(.main-row):not(.expandable-row) { display: block; margin-top: 10px; background: #fff; border-radius: 8px; }
            #inventory_orders_body > tr:not(.main-row):not(.expandable-row) > td { display: block; padding: 16px !important; }

            /* opened order: one small card per item, inside the same card */
            body #inventory_orders_body > tr.expandable-row:not([style*="none"]) { display: block !important; }
            body #inventory_orders_body > tr.expandable-row > td { display: block; padding: 0 12px 12px !important; border-radius: 0 0 8px 8px; background: #fff !important; box-shadow: 0 4px 8px rgba(20, 25, 29, .06); }
            .io-items, .io-items > tbody { display: block; }
            .io-items > thead { display: none; }
            body #inventory_orders_body .io-items > tbody > tr { display: flex; flex-wrap: wrap; gap: 4px 6px; margin-top: 8px; padding: 10px; border: 1px solid #E1E3E5; border-radius: 8px; }
            body #inventory_orders_body .io-items > tbody > tr > td { display: block; padding: 0 !important; border: 0 !important; background: transparent !important; box-shadow: none !important; font-size: 11px !important; text-align: right !important; }
            .io-items > tbody > tr > td:nth-child(1) { display: none !important; }
            body #inventory_orders_body .io-items > tbody > tr > td:nth-child(2) { flex: 0 0 100%; margin-bottom: 4px; text-align: left !important; font-size: 12px !important; font-weight: 600 !important; }
            .io-items > tbody > tr > td:nth-child(3), .io-items > tbody > tr > td:nth-child(4), .io-items > tbody > tr > td:nth-child(5) { flex: 0 0 100%; }
            .io-items > tbody > tr > td:nth-child(3)::before, .io-items > tbody > tr > td:nth-child(4)::before, .io-items > tbody > tr > td:nth-child(5)::before { float: left; margin-right: 12px; color: #8A9198; }
            .io-items > tbody > tr > td:nth-child(3)::before { content: "Inventory Type"; }
            .io-items > tbody > tr > td:nth-child(4)::before { content: "Size"; }
            .io-items > tbody > tr > td:nth-child(5)::before { content: "Color"; }
            body #inventory_orders_body .io-items > tbody > tr > td:nth-child(n+6) { flex: 1 1 0; min-width: 0; margin-top: 4px; padding: 5px 8px !important; border-radius: 4px; background: #F4F5F6 !important; text-align: left !important; font-size: 12px !important; }
            .io-items > tbody > tr > td:nth-child(n+6)::before { display: block; font-size: 10px; color: #8A9198; }
            .io-items > tbody > tr > td:nth-child(6)::before { content: "Quantity"; }
            .io-items > tbody > tr > td:nth-child(7)::before { content: "Unit Price ($)"; }
            .io-items > tbody > tr > td:nth-child(8)::before { content: "Total ($)"; }

            /* pagination */
            .io-pagination { justify-content: center !important; }
            .io-pagination nav { display: flex; flex-direction: column; align-items: center; gap: 6px; }
        }
    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">Inventory Orders</span>
        </div>
    @endsection
    @section('back')
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Home
    </a>
    @endsection

    {{-- ===== Mobile only: page title + Add Inventory Order (opens the same popup) ===== --}}
    <div class="io-mobile-head">
        <span class="io-mobile-title">Inventory Orders</span>
        @can('manage inventory orders')
            <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addInventoryOrderModal">
                <i class="fa fa-plus"></i> Add Inventory Order
            </button>
        @endcan
    </div>

    {{-- ===== Filters ===== --}}
    <div class="op-card io-filter-card">
        <div class="op-filters">
            <label class="op-chip" for="start_date">
                Start Date | <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}">
            </label>
            <label class="op-chip" for="end_date">
                End Date | <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}">
            </label>
            <label class="op-chip" for="type">
                Type |
                <select name="type" id="type">
                    <option value="" {{ request('type') === null || request('type') === '' ? 'selected' : '' }}>All</option>
                    <option value="1" {{ request('type') == '1' ? 'selected' : '' }}>System</option>
                    <option value="2" {{ request('type') == '2' ? 'selected' : '' }}>Custom</option>
                </select>
            </label>
            @if ($canSelectInventoryType)
                <label class="op-chip" for="inventory_type_id">
                    Inventory Type |
                    <select name="inventory_type_id" id="inventory_type_id">
                        <option value="" {{ request('inventory_type_id') === null || request('inventory_type_id') === '' ? 'selected' : '' }}>{{ $canManageAllInventory ? 'All' : 'All My Inventories' }}</option>
                        @foreach ($inventoryTypes as $inventoryType)
                            <option value="{{ $inventoryType->id }}" {{ request('inventory_type_id') == $inventoryType->id ? 'selected' : '' }}>{{ $inventoryType->name }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <label class="op-chip" for="status">
                Status |
                <select name="status" id="status">
                    <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>All</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>In Stock</option>
                </select>
            </label>
            <div id="clear_filters_container" style="display: {{ (request('start_date') || request('end_date') || request('type') !== null && request('type') !== '' || request('inventory_type_id') !== null && request('inventory_type_id') !== '' || request('status') !== null && request('status') !== '' || request('search_input') !== null && request('search_input') !== '') ? 'block' : 'none' }};">
                <span id="clear_filters_btn" title="Clear Filters"><i class="fa-solid fa-xmark me-1"></i><span class="op-clear-text">Clear Filters</span></span>
            </div>
            {{-- mobile only: runs the same search with the chosen filters --}}
            <button type="button" class="io-mobile-filter" id="io_mobile_filter"><i class="fa-solid fa-filter me-1"></i>Filter</button>
        </div>
    </div>

    {{-- ===== Orders list ===== --}}
    <div class="op-card op-list">
        <div class="row g-2 align-items-center pb-3 io-toolbar">
            <div class="col-6 col-md-4 io-count-col">
                <span class="io-count">{{ $inventoryOrders->total() }} Inventory Orders</span>
            </div>
            <div class="col-12 col-md-4 order-last order-md-0 d-flex justify-content-center io-search-col">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="search_input" name="search_input" placeholder="Inventory Order Search"
                        value="{{ request('search_input') }}" autocomplete="off">
                </div>
            </div>
            <div class="col-6 col-md-4 d-flex justify-content-end io-add-col">
                @can('manage inventory orders')
                    <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addInventoryOrderModal">
                        <i class="fa fa-plus"></i> Add Inventory Order
                    </button>
                @endcan
            </div>
        </div>

        <div class="recent_order overflow-auto">
            <table class="table" id="inventory_orders_table">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text io-col-icon"></th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Date</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text">Type</th>
                        <th scope="col" class="table_header_text">EC Order ID</th>
                        <th scope="col" class="table_header_text">Description</th>
                        <th scope="col" class="table_header_text">Created By</th>
                        <th scope="col" class="table_header_text text-end">Items</th>
                        <th scope="col" class="table_header_text">Status</th>
                        @can('edit inventory orders')
                            <th scope="col" class="table_header_text text-center">Action</th>
                        @endcan
                    </tr>
                </thead>

                    <tbody id="inventory_orders_body">
                        @forelse ($inventoryOrders as $order)
                            <tr class="main-row" data-order-id="{{ $order->id }}" data-order-status="{{ $order->status }}"
                                style="border-bottom: 1px solid #DEDEDE;">
                                <td scope="col" class="table_body_text_2 io-col-icon">
                                    <i class="fas fa-chevron-right expand-icon"></i>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    <span class="text_link">#{{ $order->id }}</span>
                                </td>
                                <td scope="col" class="table_body_text_2">{{ $order->created_at->format('d M, Y') }}</td>
                                <td scope="col" class="table_body_text_2">
                                    @php $invTypeNames = $order->unique_inventory_type_names; @endphp
                                    @if(!empty($invTypeNames))
                                        @foreach($invTypeNames as $typeName)
                                            <span class="io-inv-type">{{ $typeName }}</span>
                                        @endforeach
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    @if($order->type == 1)
                                        <span class="io-pill">System</span>
                                    @else
                                        <span class="io-pill">Custom</span>
                                    @endif
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    @if($order->ec_order_id)
                                        #{{ $order->ec_order_id }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td scope="col" class="table_body_text_2">{{ $order->description ?? 'N/A' }}</td>
                                <td scope="col" class="table_body_text_2">{{ $order->createdBy->name ?? 'N/A' }}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">
                                    <span class="items-count-{{ $order->id }}">Loading...</span>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    {!! $inventoryHelper->inventory_order_status($order->status) !!}</td>
                                @can('edit inventory orders')
                                    <td scope="col" class="table_body_text_2 td-action">
                                        @if($order->status == 0)
                                            <a href="{{ route('inventory_orders.edit', $order->id) }}"
                                                class="io-icon edit-inventory-order" title="Edit Inventory Order"><i
                                                    class="fas fa-pen"></i></a>
                                            <a href="{{ route('inventory_orders.add_to_stock', $order->id) }}"
                                                class="io-icon confirm-add-inventory" data-order-id="{{ $order->id }}"
                                                title="Add To Inventory Stock"><i class="fas fa-check"></i></a>
                                        @endif
                                    </td>
                                @endcan
                            </tr>
                            <tr class="expandable-row" data-order-id="{{ $order->id }}" data-order-status="{{ $order->status }}"
                                style="display: none;">
                                <td colspan="11">
                                    <div class="items-container-{{ $order->id }}">
                                        <div style="text-align: center; padding: 20px;">
                                            <i class="fas fa-spinner fa-spin"></i> Loading items...
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="font-italic text-center text-muted" style="font-size: 13px;">No Inventory Orders Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="io-pagination d-flex justify-content-end mt-3">
                    {{ $inventoryOrders->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Add Inventory Order Modal -->
    <div class="modal fade" id="addInventoryOrderModal" tabindex="-1" aria-labelledby="addInventoryOrderModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addInventoryOrderModalLabel">Select Inventory Order Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <button type="button" class="btn btn-primary w-100 p-3"
                                onclick="window.location.href='{{ route('inventory_orders.system.create') }}'">
                                <i class="fas fa-cog me-2"></i>
                                <strong>System</strong>
                                <p class="mb-0 mt-2" style="font-size: 12px; opacity: 0.8;">Create inventory order from
                                    existing EC orders</p>
                            </button>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-secondary w-100 p-3"
                                onclick="window.location.href='{{ route('inventory_orders.custom.create') }}'">
                                <i class="fas fa-edit me-2"></i>
                                <strong>Custom</strong>
                                <p class="mb-0 mt-2" style="font-size: 12px; opacity: 0.8;">Create a custom inventory order
                                    manually</p>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            // Trigger filters
            function filterOrders() {
                var queryParams = new URLSearchParams(window.location.search);
                queryParams.set('start_date', $('#start_date').val() || '');
                queryParams.set('end_date', $('#end_date').val() || '');
                queryParams.set('type', $('#type').val() || '');
                queryParams.set('inventory_type_id', $('#inventory_type_id').val() || '');
                queryParams.set('status', $('#status').val() || '');
                queryParams.set('search_input', $('#search_input').val() || '');
                queryParams.set('page', 1); // Reset to page 1 on new filter/search
                window.location.href = window.location.pathname + '?' + queryParams.toString();
            }

            function toggleClearFilters() {
                var hasFilter = $('#start_date').val() ||
                                $('#end_date').val() ||
                                $('#type').val() ||
                                $('#inventory_type_id').val() ||
                                ($('#status').val() !== null && $('#status').val() !== '') ||
                                $('#search_input').val();
                if (hasFilter) {
                    $('#clear_filters_container').show();
                } else {
                    $('#clear_filters_container').hide();
                }
            }

            $('#start_date, #end_date, #type, #inventory_type_id, #status').on('change', function () {
                toggleClearFilters();
                filterOrders();
            });

            var searchTimer;
            $('#search_input').on('keyup input', function () {
                toggleClearFilters();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function () {
                    filterOrders();
                }, 500);
            });

            $('#search_input').on('keypress', function (e) {
                if (e.which === 13) { // Enter key
                    e.preventDefault();
                    clearTimeout(searchTimer);
                    filterOrders();
                }
            });

            // ===== Mobile only (UI) =====
            // The filter name shows inside an empty filter box, like a placeholder
            function ioMarkFilledFilters() {
                $('.io-filter-card .op-chip').each(function () {
                    var v = $(this).find('input, select').val();
                    $(this).toggleClass('op-has-value', !!v);
                });
            }
            ioMarkFilledFilters();
            $('#start_date, #end_date, #type, #inventory_type_id, #status').on('change input', ioMarkFilledFilters);
            // Filter: run the same search with the chosen filters
            $('#io_mobile_filter').on('click', function () {
                toggleClearFilters();
                filterOrders();
            });

            $('#clear_filters_btn').on('click', function () {
                $('#start_date').val('');
                $('#end_date').val('');
                $('#type').val('');
                $('#inventory_type_id').val('');
                $('#status').val('');
                $('#search_input').val('');
                toggleClearFilters();
                filterOrders();
            });

            // Load items count for each order
            $('.main-row').each(function () {
                var orderId = $(this).attr('data-order-id');
                var $countSpan = $('.items-count-' + orderId);

                $.ajax({
                    url: "{{ url('inventory_orders/get_items') }}/" + orderId,
                    type: 'GET',
                    success: function (response) {
                        if (response.status === 'success') {
                            $countSpan.text(response.data.length + ' items');
                        } else {
                            $countSpan.text('0 items');
                        }
                    },
                    error: function () {
                        $countSpan.text('0 items');
                    }
                });
            });

            // Handle row click to expand/collapse
            $('.main-row').on('click', function (e) {
                // Don't expand if clicking on the expand icon itself
                // if ($(e.target).hasClass('expand-icon') || $(e.target).closest('.expand-icon').length) {
                //     return;
                // }
                if ($(e.target).closest('.confirm-add-inventory, .edit-inventory-order').length) {
                    return; // ignore click
                }

                var orderId = $(this).attr('data-order-id');
                var orderStatus = $(this).attr('data-order-status');
                var $expandableRow = $('.expandable-row[data-order-id="' + orderId + '"]');
                var $icon = $(this).find('.expand-icon');
                var $itemsContainer = $('.items-container-' + orderId);

                if ($expandableRow.is(':visible')) {
                    // Collapse
                    $expandableRow.slideUp();
                    $(this).removeClass('expanded');
                } else {
                    // Expand
                    $(this).addClass('expanded');

                    // Check if items are already loaded
                    if ($itemsContainer.find('table').length === 0) {
                        // Load items via AJAX
                        $.ajax({
                            url: "{{ url('inventory_orders/get_items') }}/" + orderId,
                            type: 'GET',
                            beforeSend: function () {
                                $itemsContainer.html('<div style="text-align: center; padding: 20px;"><i class="fas fa-spinner fa-spin"></i> Loading items...</div>');
                            },
                            success: function (response) {
                                if (response.status === 'success' && response.data.length > 0) {
                                    var itemsHtml = '<table class="table io-items">';
                                    itemsHtml += '<thead>';
                                    itemsHtml += '<tr>';
                                    itemsHtml += '<th scope="col" class="table_header_text io-col-icon"></th>';
                                    itemsHtml += '<th scope="col" class="table_header_text">Product Name</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text">Inventory Type</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text">Size</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text">Color</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text" style="text-align: right;">Qty</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text" style="text-align: right;">Unit Price ($)</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text" style="text-align: right;">Total ($)</th>';
                                    // if (orderStatus == 0) {
                                    //     itemsHtml += '<th scope="col" class="table_header_text" style="text-align: center;"></th>';
                                    // }
                                    itemsHtml += '</tr>';
                                    itemsHtml += '</thead>';
                                    itemsHtml += '<tbody>';

                                    response.data.forEach(function (item) {
                                        var total = parseFloat(item.qty) * parseFloat(item.unit_price);
                                        var productName = 'N/A';
                                        var subProductName = 'N/A';
                                        var inventoryTypeName = 'N/A';
                                        var sizeName = 'N/A';
                                        var colorName = 'N/A';
                                        var itemActionBtn = '';

                                        // if (item.product) {
                                        //     productName = item.product.product_name || 'N/A';
                                        // }
                                        if (item.sub_product) {
                                            subProductName = item.sub_product.product_name || 'N/A';
                                        }
                                        if (item.inventory_type && item.inventory_type.name) {
                                            inventoryTypeName = item.inventory_type.name;
                                        }
                                        if (item.size) {
                                            sizeName = item.size.size_name || 'N/A';
                                        }
                                        if (item.color) {
                                            colorName = item.color.pantone_code || item.color.hex || 'N/A';
                                        }
                                        if (item.qty > 1) {
                                            itemActionBtn = `<button class="btn btn-sm btn-info derive-item" value="${item.id}"><i class="fa fa-share-alt" aria-hidden="true"></i></button>`;
                                        }

                                        var inventoryTypeBadge = inventoryTypeName !== 'N/A'
                                            ? $('<div>').text(inventoryTypeName).html()
                                            : 'N/A';

                                        itemsHtml += '<tr>';
                                        itemsHtml += '<td class="table_body_text_2 io-col-icon"></td>';
                                        itemsHtml += '<td class="table_body_text_2">' + subProductName + '</td>';
                                        itemsHtml += '<td class="table_body_text_2">' + inventoryTypeBadge + '</td>';
                                        itemsHtml += '<td class="table_body_text_2">' + sizeName + '</td>';
                                        itemsHtml += '<td class="table_body_text_2">' + colorName + '</td>';
                                        itemsHtml += '<td class="table_body_text_2" style="text-align: right;">' + item.qty + '</td>';
                                        itemsHtml += '<td class="table_body_text_2" style="text-align: right;">' + parseFloat(item.unit_price).toFixed(2) + '</td>';
                                        itemsHtml += '<td class="table_body_text_2" style="text-align: right;">' + total.toFixed(2) + '</td>';
                                        // if (orderStatus == 0) {
                                        //     itemsHtml += '<td class="table_body_text_2">' + itemActionBtn + '</td>';
                                        // }
                                        itemsHtml += '</tr>';
                                    });

                                    itemsHtml += '</tbody>';
                                    itemsHtml += '</table>';
                                    $itemsContainer.html(itemsHtml);
                                } else {
                                    $itemsContainer.html('<div style="text-align: center; padding: 20px; color: #999;">No items found for this order.</div>');
                                }
                            },
                            error: function () {
                                $itemsContainer.html('<div style="text-align: center; padding: 20px; color: #d32f2f;">Error loading items. Please try again.</div>');
                            }
                        });
                    }

                    $expandableRow.slideDown();
                }
            });

            $(document).on('click', '.confirm-add-inventory', function (e) {
                e.preventDefault();
                var url = $(this).attr('href');
                var orderId = $(this).attr('data-order-id');

                $.ajax({
                    url: "{{ url('inventory_orders/check_items') }}/" + orderId,
                    type: 'GET',
                    beforeSend: function () {
                        Swal.fire({
                            title: 'Checking Items...',
                            html: '<div style="padding: 20px;"><i class="fas fa-spinner fa-spin fa-2x" style="color: #47D6B6;"></i><p style="margin-top: 10px; color: #666;">Validating colors and details...</p></div>',
                            showConfirmButton: false,
                            allowOutsideClick: false
                        });
                    },
                    success: function (response) {
                        if (response.status == 'warning') {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#47D6B6',
                                cancelButtonColor: '#B3B3B3',
                                confirmButtonText: 'Edit Order',
                                cancelButtonText: 'Cancel',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    var editUrl = "{{ route('inventory_orders.edit', ':id') }}".replace(':id', orderId);
                                    window.location.href = editUrl;
                                }
                            });
                        } else if (response.status == 'success') {
                            // Show loading Swal while fetching items
                            Swal.fire({
                                title: 'Loading Order Items...',
                                html: '<div style="padding: 20px;"><i class="fas fa-spinner fa-spin fa-2x" style="color: #47D6B6;"></i><p style="margin-top: 10px; color: #666;">Fetching order details, please wait...</p></div>',
                                showConfirmButton: false,
                                allowOutsideClick: false
                            });

                            $.ajax({
                                url: "{{ url('inventory_orders/get_items') }}/" + orderId,
                                type: 'GET',
                                success: function (itemsResponse) {
                                    if (itemsResponse.status === 'success' && itemsResponse.data.length > 0) {
                                        var itemsHtml = '<div style="max-height: 300px; overflow-y: auto; margin-top: 15px; margin-bottom: 15px; border: 1px solid #e9ecef; border-radius: 8px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.06);">';
                                        itemsHtml += '<table class="table table-striped table-hover table-sm mb-0" style="width: 100%; margin: 0; text-align: left; border-collapse: collapse; font-family: inherit;">';
                                        itemsHtml += '<thead>';
                                        itemsHtml += '<tr style="background-color: #333F48; color: white;">';
                                        // itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px;">Product</th>';
                                        itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px;">Inventory Type</th>';
                                        itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px;">Product Name</th>';
                                        itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px;">Size</th>';
                                        itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px;">Color</th>';
                                        itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px; text-align: right;">Qty</th>';
                                        itemsHtml += '</tr>';
                                        itemsHtml += '</thead>';
                                        itemsHtml += '<tbody>';

                                        var totalQty = 0;
                                        itemsResponse.data.forEach(function (item) {
                                            var productName = 'N/A';
                                            var subProductName = 'N/A';
                                            var inventoryTypeName = 'N/A';
                                            var sizeName = 'N/A';
                                            var colorName = 'N/A';
                                            var colorSwatch = '';

                                            if (item.product) {
                                                productName = item.product.product_name || 'N/A';
                                            }
                                            if (item.sub_product) {
                                                subProductName = item.sub_product.product_name || 'N/A';
                                            }
                                            if (item.inventory_type && item.inventory_type.name) {
                                                inventoryTypeName = item.inventory_type.name;
                                            }
                                            if (item.size) {
                                                sizeName = item.size.size_name || 'N/A';
                                            }
                                            if (item.color) {
                                                var pantone = item.color.pantone_code;
                                                var hex = item.color.hex;
                                                colorName = pantone || hex || 'N/A';

                                                if (hex) {
                                                    var colorVal = hex;
                                                    if (!colorVal.startsWith('#') && /^[0-9A-F]{3,6}$/i.test(colorVal)) {
                                                        colorVal = '#' + colorVal;
                                                    }
                                                    colorSwatch = '<span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background-color: ' + colorVal + '; border: 1px solid #ccc; vertical-align: middle; margin-right: 6px;"></span>';
                                                }
                                            }
                                            var qty = parseInt(item.qty) || 0;
                                            totalQty += qty;

                                            var inventoryTypeBadge = inventoryTypeName !== 'N/A'
                                                ? '<span style="display: inline-block; background-color: #eef6f4; color: #0f766e; border: 1px solid #b5e4d9; font-weight: 500; font-size: 11px; padding: 2px 8px; border-radius: 12px; white-space: nowrap;">' + $('<div>').text(inventoryTypeName).html() + '</span>'
                                                : 'N/A';

                                            itemsHtml += '<tr style="border-bottom: 1px solid #e9ecef;">';
                                            // itemsHtml += '<td style="padding: 8px 10px; font-size: 12px; color: #14191D; font-weight: 500; text-align: left;">' + productName + '</td>';
                                            itemsHtml += '<td style="padding: 8px 10px; font-size: 11px; color: #14191D; text-align: left; white-space: nowrap;">' + inventoryTypeBadge + '</td>';
                                            itemsHtml += '<td style="padding: 8px 10px; font-size: 11px; color: #5C656D; text-align: left;">' + subProductName + '</td>';
                                            itemsHtml += '<td style="padding: 8px 10px; font-size: 12px; color: #14191D;">' + sizeName + '</td>';
                                            itemsHtml += '<td style="padding: 8px 10px; font-size: 12px; color: #14191D; white-space: nowrap;">' + colorSwatch + colorName + '</td>';
                                            itemsHtml += '<td style="padding: 8px 10px; font-size: 12px; color: #14191D; text-align: right; font-weight: 600;">' + qty + '</td>';
                                            itemsHtml += '</tr>';
                                        });

                                        itemsHtml += '</tbody>';
                                        itemsHtml += '</table>';
                                        itemsHtml += '</div>';

                                        // Total summary card
                                        itemsHtml += '<div style="display: flex; justify-content: space-between; align-items: center; background-color: #f8f9fa; padding: 10px 15px; border-radius: 6px; border: 1px solid #dee2e6; margin-bottom: 15px;">';
                                        itemsHtml += '<span style="font-size: 12px; font-weight: 600; color: #5C656D;">Order Summary</span>';
                                        itemsHtml += '<span style="font-size: 12px; font-weight: 600; color: #14191D;">Total Items: ' + itemsResponse.data.length + ' &nbsp;|&nbsp; Total Qty: ' + totalQty + '</span>';
                                        itemsHtml += '</div>';

                                        Swal.fire({
                                            title: 'Confirm Add to Stock ?',
                                            html: '<div style="text-align: left;"><p style="font-size: 13px; color: #5C656D; margin-bottom: 15px; line-height: 1.5;">Please review the items list below. Confirming this will add the quantities directly to your active stock inventory.</p></div>' + itemsHtml,
                                            icon: false,
                                            width: '780px',
                                            showCancelButton: true,
                                            confirmButtonColor: '#47D6B6',
                                            cancelButtonColor: '#B3B3B3',
                                            confirmButtonText: '<i class="fas fa-check me-1"></i> Yes, Add to Stock',
                                            cancelButtonText: 'Cancel'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                // Proceed directly with loading spinner
                                                Swal.fire({
                                                    title: 'Adding Items to Stock...',
                                                    html: '<div style="padding: 20px;"><i class="fas fa-spinner fa-spin fa-2x" style="color: #47D6B6;"></i><p style="margin-top: 10px; color: #666;">Updating inventory, please wait...</p></div>',
                                                    showConfirmButton: false,
                                                    allowOutsideClick: false
                                                });
                                                window.location.href = url;
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            title: 'Error!',
                                            text: 'No items found for this order.',
                                            icon: 'error',
                                            confirmButtonColor: '#47D6B6',
                                            confirmButtonText: 'Ok'
                                        });
                                    }
                                },
                                error: function () {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'Failed to retrieve order items. Please try again.',
                                        icon: 'error',
                                        confirmButtonColor: '#47D6B6',
                                        confirmButtonText: 'Ok'
                                    });
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                showCancelButton: false,
                                confirmButtonColor: '#47D6B6',
                                confirmButtonText: 'Ok',
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to check order items. Please try again.',
                            icon: 'error',
                            confirmButtonColor: '#47D6B6',
                            confirmButtonText: 'Ok',
                        });
                    }
                });
            });
        });
    </script>

@endsection
