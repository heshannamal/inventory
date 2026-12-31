@extends('layouts.app')

@section('content')

<style>
    /* ===== Customers  ===== */
    .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
    .op-card + .op-card { margin-top: 12px; }
    .rp-list { display: flex; flex-direction: column; min-height: calc(100vh - 210px); }

    /* Filter chips: "Label | Value v" */
    .op-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .op-chip {
        --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
        display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
        background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px;
        font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
    }
    .op-chip:focus-within { border-color: #47D6B6; }
    .op-chip select { appearance: none; border: 0; outline: 0; padding: 0 14px 0 0; background: var(--chev) right center / 9px no-repeat; font-size: 13px; color: #333F48; cursor: pointer; }
    #clear_filters_container { display: flex; align-items: center; }
    .rp-clear { display: inline-flex; align-items: center; gap: 6px; padding: 0; border: 0; background: none; color: #14191D; font-size: 12px; text-transform: uppercase; white-space: nowrap; cursor: pointer; }
    .rp-clear:hover { color: #E5484D; }

    /* Toolbar: count | search | Export + Add Customer */
    .rp-toolbar { padding-bottom: 10px; border-bottom: 1px solid #ECEDEE; }
    .rp-count { font-size: 14px; color: #5C656D; }
    .op-search { position: relative; width: 100%; max-width: 320px; margin: 0 auto; }
    .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 14px; }
    .op-search input { width: 100%; padding: 6px 6px 6px 22px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 13px; color: #14191D; }
    .op-search input:focus { border-bottom-color: #47D6B6; }
    .cm-btn-outline {
        display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; font-size: 12px; text-transform: uppercase;
        color: #8A9198; background: #F4F5F6; border: 1px solid #D6D8DA; border-radius: 4px; cursor: pointer; white-space: nowrap;
    }
    .cm-btn-outline:hover { color: #14191D; border-color: #B3B3B3; }

    /* Table */
    .rp-table { margin: 0; }
    .rp-table thead th { white-space: nowrap; vertical-align: middle; }
    .rp-table td { white-space: nowrap; }
    .rp-table tbody tr:hover { background: #FAFBFB; }
    .rp-table .edit-customer { color: #14191D; }
    .rp-table .edit-customer:hover { color: #47D6B6; }
    .rp-table .delete-customer { padding: 0 4px; line-height: 1; }
    body .rp-table .table_header_text { font-size: 12px !important; padding: 10px 8px !important; }
    body .rp-table .table_body_text_2 { font-size: 13px !important; padding: 9px 8px !important; }
    .cust-addr { display: inline-block; max-width: 300px; overflow: hidden; text-overflow: ellipsis; vertical-align: bottom; }
    @media (max-width: 1440px) {
        body .rp-table .table_body_text_2 { font-size: 12px !important; }
        .cust-addr { max-width: 220px; }
    }

    /* Footer: "Showing 1 - 25 of 88 results" + page numbers */
    .rp-footer { margin-top: auto; padding-top: 14px; }
    .rp-showing { font-size: 12px; color: #8A9198; }
    #customers_pagination { gap: 6px; margin: 0; }
    #customers_pagination .page-link {
        min-width: 28px; height: 28px; padding: 0 8px; display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid transparent; border-radius: 4px !important; background: none; color: #8A9198; font-size: 12px; box-shadow: none;
    }
    #customers_pagination .page-item.active .page-link { border-color: #D6D8DA; background: #F4F5F6; color: #14191D; }
    #customers_pagination .page-item.disabled .page-link { color: #D0D3D6; }
    #customers_pagination .page-link:hover { background: #F4F5F6; }

    /* ===== Add / Edit Customer popup ===== */
    .cm-modal .modal-dialog { max-width: 520px; }
    .cm-modal .modal-content { border: 0; border-radius: 8px; }
    .cm-modal .modal-header { padding: 14px 20px; border-bottom: 1px solid #ECEDEE; }
    .cm-modal .modal-title { font-size: 18px; color: #14191D; }
    .cm-modal .btn-close { font-size: 11px; }
    .cm-modal .modal-body { padding: 12px 20px 4px; max-height: calc(100vh - 140px); overflow-y: auto; }
    .cm-modal .cm-section { margin: 12px 0 6px; font-size: 14px; color: #14191D; }
    .cm-modal .cm-section:first-child { margin-top: 0; }
    .cm-modal .form-group { margin-bottom: 0; }
    .cm-modal .form-label { margin-bottom: 3px; font-size: 12px; color: #333F48; }
    .cm-modal .form-control { height: 30px; padding: 4px 10px; font-size: 13px; color: #14191D; border: 1px solid #D6D8DA; border-radius: 4px; box-shadow: none; }
    .cm-modal .form-control:focus { border-color: #47D6B6; }
    .cm-modal select.form-control { appearance: auto; }
    .cm-modal .select2-container .select2-selection--single { height: 30px; border: 1px solid #D6D8DA; border-radius: 4px; }
    .cm-modal .select2-container .select2-selection--single .select2-selection__rendered { line-height: 28px; font-size: 13px; padding-left: 10px; }
    .cm-modal .select2-container .select2-selection--single .select2-selection__arrow { height: 28px; }
    .cm-modal .iti { width: 100%; }
    .cm-modal .modal-footer { padding: 12px 20px 16px; border-top: 0; gap: 8px; justify-content: flex-end !important; }
    .cm-modal .modal-footer > * { margin: 0; }
    .cm-modal .modal-footer .gray_button, .cm-modal .modal-footer .green_button { padding: 7px 18px !important; }

    address { margin-bottom: 0; }
    .select2-container { font-size: 12px; }

    /* Desktop: mobile-only parts hidden */
    .cu-mobile-head, .cu-mobile-filter { display: none; }

    /* =====================================================================
       MOBILE ONLY (up to 767px) — Figma "Customers" mobile design.
       ===================================================================== */
    @media (max-width: 767.98px) {
        .cu-mobile-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin: 0 12px; padding: 16px 0 12px; }
        .cu-mobile-title { font-size: 18px; font-weight: 600; color: #14191D; }
        .cu-mobile-btns { display: flex; gap: 6px; }
        .cu-mobile-btns .cm-btn-outline, .cu-mobile-btns .green_button { padding: 6px 10px !important; font-size: 12px !important; text-transform: none; white-space: nowrap; }
        .cu-toolbar > .cu-btn-col { display: none !important; }
        body .content-div > .op-card { margin-left: 12px; margin-right: 12px; }

        /* filter card: 2 boxes, then Clear Filters + Filter */
        body .cu-filter-card { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px !important; padding: 10px; border-radius: 8px; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
        body .cu-filter-card .op-chip {
            position: relative; display: flex; min-width: 0 !important; height: 30px; margin: 0; padding: 0 !important;
            border: 1px solid #D6D8DA; border-radius: 4px; background: #fff; font-size: 0 !important; overflow: hidden;
        }
        body .cu-filter-card .op-chip:only-of-type { grid-column: 1 / -1; }
        body .cu-filter-card .op-chip select {
            field-sizing: fixed; flex: 1 1 auto !important; width: 100% !important; min-width: 0 !important; max-width: none !important; height: 100%;
            padding: 0 24px 0 8px !important; font-size: 12px !important; color: #14191D;
            background-position: right 8px center !important; background-size: 9px !important;
        }
        body .cu-filter-card .op-chip::before {
            position: absolute; left: 1px; top: 1px; bottom: 1px; right: 26px; z-index: 1; display: flex; align-items: center;
            padding: 0 8px; background: #fff; font-size: 12px; color: #8A9198; pointer-events: none;
        }
        body .cu-filter-card .op-chip[for="inventory_type_id"]::before { content: "Inventory Type"; }
        body .cu-filter-card .op-chip[for="country"]::before { content: "Country"; }
        body .cu-filter-card .op-chip.op-has-value::before { display: none; }
        body .cu-filter-card #clear_filters_container { display: block !important; margin: 0 !important; }
        body .cu-filter-card #clear_filters_btn, body .cu-filter-card .cu-mobile-filter {
            display: flex !important; align-items: center; justify-content: center; gap: 6px; width: 100%; height: 32px; margin: 0; padding: 0 10px !important;
            border-radius: 4px !important; font-size: 12px !important; text-transform: none !important;
        }
        body .cu-filter-card #clear_filters_btn { border: 1px solid #D6D8DA !important; background: #fff !important; color: #14191D !important; }
        body .cu-filter-card .cu-mobile-filter { border: 1px solid #14191D; background: #14191D; color: #fff; font-weight: 600; }

        /* list area: search card, count, then one card per customer */
        body .content-div > .op-card.rp-list { min-height: 0; margin-top: 12px; padding: 0; background: transparent; }
        .cu-toolbar { margin: 0 !important; padding-bottom: 0 !important; border-bottom: 0 !important; --bs-gutter-x: 0; --bs-gutter-y: 10px; }
        .cu-toolbar > [class*="col"] { padding: 0 !important; }
        .cu-toolbar > .cu-search-col { order: 1 !important; padding: 12px !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
        .cu-toolbar > .cu-count-col { order: 2 !important; flex: 0 0 100%; max-width: 100%; }
        .cu-toolbar .rp-count { font-size: 12px; }
        .cu-search-col .op-search { max-width: none; }
        .cu-search-col .op-search i { left: 12px; font-size: 13px; color: #5C656D; }
        .cu-search-col .op-search input { height: 36px; padding: 0 10px 0 32px; border: 1px solid #E1E3E5; border-radius: 6px; background: #F4F5F6; font-size: 12px; }

        .rp-list .recent_order { overflow: visible !important; padding-top: 8px !important; }
        body #recent_pending_table { display: block; min-width: 0 !important; }
        #recent_pending_table > thead { display: none; }
        #recent_pending_table > tbody { display: block; }
        body #pending_orders > tr {
            display: flex; flex-wrap: wrap; align-items: center; gap: 5px 6px;
            margin-bottom: 10px; padding: 12px; border: 0 !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08);
        }
        body #pending_orders > tr > td { display: block; width: auto !important; padding: 0 !important; border: 0 !important; font-size: 12px !important; white-space: normal; text-align: right !important; }
        body #pending_orders > tr > td[colspan] { flex: 1 1 100%; padding: 8px !important; text-align: center !important; }
        /* top line: email + delete */
        #pending_orders > tr > td:nth-child(1) { order: 1; flex: 1 1 0; min-width: 0; text-align: left !important; font-size: 14px !important; font-weight: 600; word-break: break-all; }
        #pending_orders > tr > td:nth-child(1) a { color: #14191D; }
        #pending_orders > tr > td:nth-child(9) { order: 2; }
        #pending_orders .delete-customer { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; padding: 0; border: 1px solid #E5484D; border-radius: 4px; font-size: 12px; }
        /* label (left) + value (right) rows */
        #pending_orders > tr > td:nth-child(2), #pending_orders > tr > td:nth-child(5), #pending_orders > tr > td:nth-child(6),
        #pending_orders > tr > td:nth-child(7), #pending_orders > tr > td:nth-child(8) { flex: 0 0 100%; word-break: break-word; }
        #pending_orders > tr > td:nth-child(2) { order: 3; margin-top: 4px; }
        #pending_orders > tr > td:nth-child(5) { order: 4; }
        #pending_orders > tr > td:nth-child(6) { order: 5; }
        #pending_orders > tr > td:nth-child(7) { order: 6; }
        #pending_orders > tr > td:nth-child(8) { order: 7; }
        #pending_orders > tr > td:nth-child(2)::before, #pending_orders > tr > td:nth-child(5)::before, #pending_orders > tr > td:nth-child(6)::before,
        #pending_orders > tr > td:nth-child(7)::before, #pending_orders > tr > td:nth-child(8)::before { float: left; margin-right: 12px; color: #8A9198; }
        #pending_orders > tr > td:nth-child(2)::before { content: "Inventory Type"; }
        #pending_orders > tr > td:nth-child(5)::before { content: "First Name"; }
        #pending_orders > tr > td:nth-child(6)::before { content: "Last Name"; }
        #pending_orders > tr > td:nth-child(7)::before { content: "Delivery Address"; }
        #pending_orders > tr > td:nth-child(8)::before { content: "Country"; }
        #pending_orders .cust-addr { display: inline; max-width: none; white-space: normal; overflow: visible; }
        /* Order Count + Amount Spend: two gray boxes */
        body #pending_orders > tr > td:nth-child(3), body #pending_orders > tr > td:nth-child(4) { order: 8; flex: 1 1 0; min-width: 0; margin-top: 4px; padding: 5px 8px !important; border-radius: 4px; background: #F4F5F6 !important; text-align: left !important; }
        #pending_orders > tr > td:nth-child(3)::before, #pending_orders > tr > td:nth-child(4)::before { display: block; font-size: 10px; color: #8A9198; }
        #pending_orders > tr > td:nth-child(3)::before { content: "Order Count"; }
        #pending_orders > tr > td:nth-child(4)::before { content: "Amount Spend"; }

        /* footer */
        .rp-footer { flex-direction: column; align-items: center !important; gap: 8px; }
        #customers_pagination { flex-wrap: wrap; justify-content: center; max-width: 100%; }
    }
</style>

    @section('topic')
        <div>
            <span class="top_topic_text">Customers</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('dashboard') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Home
        </a>
    @endsection

    {{-- <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;" >
            <div class="row" style="margin: unset">
                <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Inventory Type |</span>
                        <select class="filter_text col-sm-7 p-0" name="inventory_type_id" id="inventory_type_id">
                            <option class="filter_text" value="" {{ request('inventory_type_id') === null || request('inventory_type_id') === '' ? 'selected' : '' }}>All</option>
                            @foreach ($inventoryTypes as $inventoryType)
                                <option class="filter_text" value="{{ $inventoryType->id }}" {{ request('inventory_type_id') == $inventoryType->id ? 'selected' : '' }}>{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Country |</span>
                        <select class="filter_text col-sm-7 p-0" name="country" id="country">
                            <option class="filter_text" value="" {{ request('country') === null || request('country') === '' ? 'selected' : '' }}>All</option>
                            @foreach ($countries as $country)
                                <option class="filter_text" value="{{ $country->id }}" {{ request('country') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-auto ml-auto padding_5px_lr" id="clear_filters_container" style="display: {{ (request('inventory_type_id') !== null && request('inventory_type_id') !== '' || request('country') !== null && request('country') !== '' || request('search_input') !== null && request('search_input') !== '') ? 'block' : 'none' }};">
                    <div class="filter_card" style="display: flex; align-items: center; gap: 6px;">
                        <span id="clear_filters_btn" class="text-muted filter_text" style="cursor: pointer; font-size: 11px;"><i class="fa fa-times"></i> Clear Filters</span>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    {{-- ===== Mobile only: page title + Export + Add Customer (same actions as the toolbar buttons) ===== --}}
    <div class="cu-mobile-head">
        <span class="cu-mobile-title">Customers</span>
        <span class="cu-mobile-btns">
            <button type="button" class="cm-btn-outline export_btn"><i class="fa fa-download"></i> Export</button>
            @can('create customers')
                <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                    <i class="fa fa-plus"></i> Add Customer
                </button>
            @endcan
        </span>
    </div>

    {{-- ===== Filters ===== --}}
    <div class="op-card op-filters cu-filter-card">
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

        <label class="op-chip" for="country">
            Country |
            <select name="country" id="country">
                <option value="" {{ request('country') === null || request('country') === '' ? 'selected' : '' }}>All</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" {{ request('country') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                @endforeach
            </select>
        </label>

        {{-- shown only when a filter / search is used (same logic as before) --}}
        <div id="clear_filters_container" style="display: {{ (request('inventory_type_id') !== null && request('inventory_type_id') !== '' || request('country') !== null && request('country') !== '' || request('search_input') !== null && request('search_input') !== '') ? 'flex' : 'none' }};">
            <button type="button" id="clear_filters_btn" class="rp-clear" title="Clear Filters" aria-label="Clear Filters">
                <i class="fa fa-times"></i> Clear Filters
            </button>
        </div>
        {{-- mobile only: runs the same search with the chosen filters --}}
        <button type="button" class="cu-mobile-filter" id="cu_mobile_filter"><i class="fa-solid fa-filter me-1"></i>Filter</button>
    </div>

    {{-- ===== Customers list ===== --}}
    <div class="op-card rp-list">
        <div class="row g-2 align-items-center rp-toolbar cu-toolbar">
            <div class="col-6 col-md-3 cu-count-col">
                <span class="rp-count">{{ $usHelper->getAllCustomerCount() }} Customers</span>
            </div>
            <div class="col-12 col-md-5 order-3 order-md-2 cu-search-col">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="search_input" name="search_input" placeholder="Search by Customer Email"
                        value="{{ request('search_input') }}">
                </div>
            </div>
            <div class="col-6 col-md-4 order-2 order-md-3 d-flex justify-content-end gap-2 cu-btn-col">
                <button type="button" class="cm-btn-outline export_btn"><i class="fa fa-download"></i> Export</button>
                @can('create customers')
                    <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                        <i class="fa fa-plus"></i> Add Customer
                    </button>
                @endcan
            </div>
        </div>

        <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center rp-table" id="recent_pending_table" style="min-width: 100%;">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text">Customer Email</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Order Count</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Amount Spend</th>
                        <th scope="col" class="table_header_text">First Name</th>
                        <th scope="col" class="table_header_text">Last Name</th>
                        <th scope="col" class="table_header_text">Delivery Address</th>
                        <th scope="col" class="table_header_text">Country</th>
                        @can('delete customers')
                        <th scope="col" class="table_header_text" style="text-align: center;">Actions</th>
                        @endcan
                    </tr>
                </thead>

                <tbody id="pending_orders">
                    @forelse ($customers as $customer)
                        @php
                            $cd = $customer->customerDetail;
                            $fullAddress = collect([$cd->address ?? null, $cd->street ?? null, $cd->city ?? null, $cd->state ?? null])
                                ->filter(function ($part) { return filled($part); })
                                ->implode(', ');
                        @endphp
                        <tr style="border-bottom: 1px solid #ECEDEE;">
                            <td scope="col" class="table_body_text_2">
                                @can('edit customers')
                                    <a href="javascript:void(0)" class="text-decoration-none edit-customer" data-id="{{ $customer->id }}">{{ $customer->email }}</a>
                                @else
                                    {{ $customer->email }}
                                @endcan
                            </td>
                            <td scope="col" class="table_body_text_2">{{ $customer->inventoryTypeDetail->name ?? '' }}</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">{{ $customer->orderSummation['orders_count'] }}</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">${{ number_format($customer->orderSummation['orders_amount'], 2) }}</td>
                            <td scope="col" class="table_body_text_2">{{ $cd->first_name ?? '' }}</td>
                            <td scope="col" class="table_body_text_2">{{ $cd->last_name ?? '' }}</td>
                            <td scope="col" class="table_body_text_2">
                                <address class="cust-addr" title="{{ $fullAddress }}">{{ $fullAddress }}</address>
                            </td>
                            <td scope="col" class="table_body_text_2">{{ $cd->country ?? '' }}</td>
                            @can('delete customers')
                            <td scope="col" class="table_body_text_2" style="text-align: center;">
                                <button class="btn btn-sm text-danger delete-customer" data-id="{{ $customer->id }}" title="Delete Customer">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->can('delete customers') ? 9 : 8 }}" class="table_body_text_2 text-center p-3">No customers found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ===== Footer: Showing x - y of z results + pages (keeps the current filters in the links) ===== --}}
        @if ($customers->total() > 0)
            @php
                $customers->appends(request()->except('page'));
                $curPage  = $customers->currentPage();
                $lastPage = $customers->lastPage();
                $fromPage = max(1, $curPage - 2);
                $toPage   = min($lastPage, $curPage + 2);
            @endphp
            <div class="rp-footer d-flex align-items-center justify-content-between">
                <span class="rp-showing">Showing {{ $customers->firstItem() }} - {{ $customers->lastItem() }} of {{ $customers->total() }} results</span>
                <ul class="pagination pagination-sm" id="customers_pagination">
                    <li class="page-item {{ $customers->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $customers->previousPageUrl() ?? '#' }}">&lsaquo;</a>
                    </li>
                    @if ($fromPage > 1)
                        <li class="page-item"><a class="page-link" href="{{ $customers->url(1) }}">1</a></li>
                        @if ($fromPage > 2)<li class="page-item disabled"><span class="page-link">&hellip;</span></li>@endif
                    @endif
                    @for ($p = $fromPage; $p <= $toPage; $p++)
                        <li class="page-item {{ $p == $curPage ? 'active' : '' }}"><a class="page-link" href="{{ $customers->url($p) }}">{{ $p }}</a></li>
                    @endfor
                    @if ($toPage < $lastPage)
                        @if ($toPage < $lastPage - 1)<li class="page-item disabled"><span class="page-link">&hellip;</span></li>@endif
                        <li class="page-item"><a class="page-link" href="{{ $customers->url($lastPage) }}">{{ $lastPage }}</a></li>
                    @endif
                    <li class="page-item {{ $customers->hasMorePages() ? '' : 'disabled' }}">
                        <a class="page-link" href="{{ $customers->nextPageUrl() ?? '#' }}">&rsaquo;</a>
                    </li>
                </ul>
            </div>
        @endif
    </div>

    @include('pages.customers.create')
    @include('pages.customers.edit')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>
    $(document).ready(function() {
        // Trigger filters
        function filterCustomers() {
            var queryParams = new URLSearchParams(window.location.search);
            queryParams.set('inventory_type_id', $('#inventory_type_id').val() || '');
            queryParams.set('country', $('#country').val() || '');
            queryParams.set('search_input', $('#search_input').val() || '');
            queryParams.set('page', 1); // Reset to page 1 on new filter/search
            window.location.href = window.location.pathname + '?' + queryParams.toString();
        }

        function toggleClearFilters() {
            var hasFilter = $('#inventory_type_id').val() ||
                            $('#country').val() ||
                            $('#search_input').val();
            if (hasFilter) {
                $('#clear_filters_container').show();
            } else {
                $('#clear_filters_container').hide();
            }
        }

        $('#inventory_type_id, #country').on('change', function () {
            toggleClearFilters();
            filterCustomers();
        });

        var searchTimer;
        $('#search_input').on('keyup input', function () {
            toggleClearFilters();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                filterCustomers();
            }, 500);
        });

        $('#search_input').on('keypress', function (e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                clearTimeout(searchTimer);
                filterCustomers();
            }
        });

        // ===== Mobile only (UI) =====
        // The filter name shows inside an empty filter box, like a placeholder
        function cuMarkFilledFilters() {
            $('.cu-filter-card .op-chip').each(function () {
                $(this).toggleClass('op-has-value', !!$(this).find('select').val());
            });
        }
        cuMarkFilledFilters();
        $('#inventory_type_id, #country').on('change', cuMarkFilledFilters);
        // Filter: run the same search with the chosen filters
        $('#cu_mobile_filter').on('click', function () {
            toggleClearFilters();
            filterCustomers();
        });

        $('#clear_filters_btn').on('click', function () {
            $('#inventory_type_id').val('');
            $('#country').val('');
            $('#search_input').val('');
            toggleClearFilters();
            filterCustomers();
        });

        $('.export_btn').on('click', function () {
            var queryParams = new URLSearchParams();
            queryParams.set('inventory_type_id', $('#inventory_type_id').val() || '');
            queryParams.set('country', $('#country').val() || '');
            queryParams.set('search_input', $('#search_input').val() || '');

            var exportUrl = "{{ route('customers.export') }}";
            window.location.href = exportUrl + '?' + queryParams.toString();
        });

        // Auto-open edit modal if edit_user_id query param is present
        var urlParams = new URLSearchParams(window.location.search);
        var editUserId = urlParams.get('edit_user_id');
        if (editUserId) {
            var editUrl = "{{ route('customers.edit', ':id') }}".replace(':id', editUserId);
            $.ajax({
                url: editUrl,
                type: 'GET',
                success: function(response) {
                    var customer = response.customer;
                    var detail = response.customerDetail;

                    $('#editCustomerForm').attr('action', "{{ route('customers.update', ':id') }}".replace(':id', editUserId));

                    $('#edit_inventory_id').val(customer.inventory_id);
                    $('#edit_first_name').val(detail ? detail.first_name : '');
                    $('#edit_last_name').val(detail ? detail.last_name : '');
                    $('#edit_customer_email').val(customer.email);
                    $('#edit_phone_number').val(detail ? detail.phone_number : '');
                    $('#edit_address').val(detail ? detail.address : '');
                    $('#edit_street').val(detail ? detail.street : '');
                    $('#edit_city').val(detail ? detail.city : '');
                    $('#edit_state').val(detail ? detail.state : '');
                    $('#edit_postal_code').val(detail ? detail.postal_code : '');

                    if (detail && detail.country_id) {
                        $('#edit_country_id').val(detail.country_id).trigger('change');
                    } else {
                        $('#edit_country_id').val('').trigger('change');
                    }

                    $('#editCustomerModal').modal('show');
                }
            });
        }

        $('.edit-customer').on('click', function() {
            var customerId = $(this).data('id');
            var url = "{{ route('customers.edit', ':id') }}";
            url = url.replace(':id', customerId);

            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    var customer = response.customer;
                    var detail = response.customerDetail;

                    $('#editCustomerForm').attr('action', "{{ route('customers.update', ':id') }}".replace(':id', customerId));

                    $('#edit_inventory_id').val(customer.inventory_id);
                    $('#edit_first_name').val(detail ? detail.first_name : '');
                    $('#edit_last_name').val(detail ? detail.last_name : '');
                    $('#edit_customer_email').val(customer.email);
                    $('#edit_phone_number').val(detail ? detail.phone_number : '');
                    $('#edit_address').val(detail ? detail.address : '');
                    $('#edit_street').val(detail ? detail.street : '');
                    $('#edit_city').val(detail ? detail.city : '');
                    $('#edit_state').val(detail ? detail.state : '');
                    $('#edit_postal_code').val(detail ? detail.postal_code : '');

                    if (detail && detail.country_id) {
                        $('#edit_country_id').val(detail.country_id).trigger('change');
                    } else {
                        $('#edit_country_id').val('').trigger('change');
                    }

                    $('#editCustomerModal').modal('show');
                }
            });
        });

        // Fix error placement for Select2 fields
        $("#addCustomerForm").validate().settings.errorPlacement = function(error, element) {
            if (element.hasClass("select2-hidden-accessible")) {
                error.insertAfter(element.next('.select2'));
            } else {
                error.insertAfter(element);
            }
        };

        $("#editCustomerForm").validate().settings.errorPlacement = function(error, element) {
            if (element.hasClass("select2-hidden-accessible")) {
                error.insertAfter(element.next('.select2'));
            } else {
                error.insertAfter(element);
            }
        };

        $('.delete-customer').on('click', function() {
            var customerId = $(this).data('id');
            var row = $(this).closest('tr');
            var url = "{{ route('customers.delete', ':id') }}";
            url = url.replace(':id', customerId);

            Swal.fire({
                title: 'Are you sure?',
                text: 'Once you confirm this, it cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#47D6B6',
                cancelButtonColor: '#B3B3B3',
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        beforeSend: function() {
                            $(".main-loading").fadeIn();
                        },
                        success: function(response) {
                            $(".main-loading").fadeOut();
                            row.remove();
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.icon,
                                showCancelButton: false,
                                confirmButtonColor: '#47D6B6',
                                confirmButtonText: 'Ok',
                                // cancelButtonColor: '#B3B3B3',
                                // cancelButtonText: 'Cancel'
                            });
                        }
                    });
                }
            });
        });
    });
</script>

{!! JsValidator::formRequest('App\Http\Requests\CustomerCreateRequest', '#addCustomerForm') !!}
{!! JsValidator::formRequest('App\Http\Requests\CustomerUpdateRequest', '#editCustomerForm') !!}
@endsection
