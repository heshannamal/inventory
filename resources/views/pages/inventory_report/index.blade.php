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
        /* border-radius: 5px; */
        color: #5C656D;
    }
    .gray_button2 {
        background-color: #EFF1F4;
        border: 1px solid #D6D8DA;
        padding: 4px 10px;
        box-shadow: 0px 3px 8px 0px #9CA7A729;
        /* border-radius: 5px; */
        color: #5C656D;
    }
    .green_button2 {
        background-color: #e3e3e3;
        padding: 5px 10px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        /* border-radius: 5px; */
        color: #696969;
        border: unset;
    }
    .green_button {
        background-color: #e3e3e3;
        padding: 5px 10px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        /* border-radius: 5px; */
        color: #696969;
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
        padding: 25px 10px;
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

    .select2-container {
        width: 100% !important;
    }

    /* Filter chips use the shared theme (public/css/encore-theme.css) */
/* Header: hama th ekatama thani row ekakata */
#inventory_note_table thead th {
    white-space: nowrap;
}

/* Body: thani row ekakata, diga unoth ... */
#inventory_note_table tbody td.table_body_text_2 {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 160px;
}

/* Loading / empty / error row (colspan 14) ekata ellipsis one na */
#inventory_note_table tbody td[colspan] {
    max-width: none;
    white-space: normal;
    overflow: visible;
}

.pagination-sm {
        gap: 5px;
    }
    .page-item.active .page-link {
        z-index: 3;
        color: #999 !important;
        background-color: #eeeeee !important;
        border: .5px solid #ababab;
    }
    .pagination-sm .page-item:first-child .page-link {
        border-top-left-radius: unset;
        border-bottom-left-radius: unset;
    }
    .pagination-sm .page-item:last-child .page-link {
        border-top-right-radius: unset;
        border-bottom-right-radius: unset;
    }
    .page-link {
        padding: 3px 10px !important;
        color: #999 !important;
        background-color: #ffffff !important;
    }

        /* ===== Inventory Report  ===== */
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

        /* this table has its own cell widths (ellipsis) - keep them, only restyle */
        #inventory_note_table thead th { white-space: nowrap !important; }
        .rp-table .ir-qty-plus { color: #03AF28; } .rp-table .ir-qty-minus { color: #FF0004; }
</style>

    @section('topic')
        <div>
            <span class="top_topic_text">Inventory Report</span>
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

    {{-- <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;" >
            <div class="row" style="margin: unset">

                <div class="col-auto padding_5px_lr">
                    <div class="" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text_topic">Inventory Report</span>
                    </div>
                </div>

                <div class="col-auto padding_5px_lr">
                    <div class="calendar_div" style="display: flex; align-items: center; gap: 6px;">
                        <i class="fa fa-calendar" style="color: #47D6B6;"></i>
                        <span id="selected-range" style="cursor: pointer;"></span>
                    </div>
                </div>
            </div>

            <div class="row mt-3" style="margin: unset">
                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text w-50 col-sm-4 p-0 text-end">Transaction Type |</span>
                        <select class="filter_text col-sm-8 p-0" name="transaction_type_id" id="transaction_type_id" style="min-width: 140px;">
                            <option class="filter_text" value="">All</option>
                            @foreach($transactionTypes as $type)
                                <option class="filter_text" value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text w-50 col-sm-4 p-0 text-end">Inventory Type |</span>
                        <select class="filter_text col-sm-8 p-0" name="inventory_type_id" id="inventory_type_id" style="min-width: 160px;">
                            <option class="filter_text" value="">All</option>
                            @foreach($inventoryTypes as $inventoryType)
                                <option class="filter_text" value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text w-50 col-sm-4 p-0 text-end">Performed By |</span>
                        <select class="filter_text col-sm-8 p-0" name="performed_by_id" id="performed_by_id" style="min-width: 180px;">
                            <option class="filter_text" value="">All</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row mt-2" style="margin: unset">
                <div class="col-md-6 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text w-50 col-sm-4 p-0 text-end">Product |</span>
                        <select class="filter_text col-sm-8 p-0" name="product_id" id="product_id" style="min-width: 180px;">
                            <option class="filter_text" value="">All</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text w-50 col-sm-4 p-0 text-end">Sub Product |</span>
                        <select class="filter_text col-sm-8 p-0" name="sub_product_id" id="sub_product_id" style="min-width: 180px;">
                            <option class="filter_text" value="">All</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
    </div> --}}
    {{-- ===== Filters ===== --}}
    <div class="op-card op-filters">
        {{-- one date-range picker, shown as two chips: From | To --}}
        <div class="or-range" id="selected-range" title="Select date range">
            <span class="op-chip">From | <span class="or-date" id="range-from">mm/dd/yyyy</span></span>
            <span class="op-chip">To | <span class="or-date" id="range-to">mm/dd/yyyy</span></span>
        </div>

        <label class="op-chip" for="transaction_type_id">
            Transaction Type |
            <select name="transaction_type_id" id="transaction_type_id">
                <option value="">All</option>
                @foreach($transactionTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="op-chip" for="inventory_type_id">
            Inventory Type |
            <select name="inventory_type_id" id="inventory_type_id">
                <option value="">All</option>
                @foreach($inventoryTypes as $inventoryType)
                    <option value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="op-chip" for="performed_by_id">
            Performed By |
            <select name="performed_by_id" id="performed_by_id">
                <option value="">All</option>
            </select>
        </label>

        <label class="op-chip" for="product_id">
            Product |
            <select name="product_id" id="product_id">
                <option value="">All</option>
            </select>
        </label>

        <label class="op-chip" for="sub_product_id">
            Sub Product |
            <select name="sub_product_id" id="sub_product_id">
                <option value="">All</option>
            </select>
        </label>

        <button type="button" id="ir_clear_filters" class="rp-clear" title="Clear Filters">
            <i class="fa fa-times"></i> Clear Filters
        </button>
    </div>

    {{-- ===== Transactions list ===== --}}
    <div class="op-card rp-list or-gap">
        <div class="d-flex align-items-center justify-content-between rp-toolbar">
            <span class="rp-count" id="transaction-count">0 Transactions</span>
            <button type="button" class="cm-btn-outline" id="export-btn" onclick="exportTransactions()"><i class="fa fa-download"></i> <span class="export-text">Export</span></button>
        </div>

        <div class="inventory_note" style="padding-top: 14px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center rp-table" id="inventory_note_table" style="min-width: 100%;">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text">Transaction Date</th>
                        <th scope="col" class="table_header_text">Transaction Type</th>
                        <th scope="col" class="table_header_text">Ref Type</th>
                        <th scope="col" class="table_header_text">Ref ID</th>
                        <th scope="col" class="table_header_text">Product Name</th>
                        <th scope="col" class="table_header_text">Sub Product</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text">Color Master</th>
                        <th scope="col" class="table_header_text">Size</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Stock Before</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Stock After</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Quantity Change</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Price ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Performed By</th>
                    </tr>
                </thead>
                <tbody id="inventory_note_table_body">
                    <tr>
                        <td colspan="14" style="text-align: center; padding: 20px;" class="table_body_text_2">
                            <span>Loading transactions...</span>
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

    // date range selection and filters
    $(function() {
        // Initialize Select2 for static filters (no AJAX)
        $('#transaction_type_id, #inventory_type_id').select2({
            allowClear: true,
            placeholder: 'All',
            width: 'resolve'
        });

        // Initialize Select2 with AJAX for Performed By
        $('#performed_by_id').select2({
            allowClear: true,
            placeholder: 'All',
            width: 'resolve',
            ajax: {
                url: '{{ route("inventory_report.api.users") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            },
            minimumInputLength: 1
        });

        // Initialize Select2 with AJAX for Product
        $('#product_id').select2({
            allowClear: true,
            placeholder: 'All',
            width: 'resolve',
            ajax: {
                url: '{{ route("inventory_report.api.products") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            },
            minimumInputLength: 1
        });

        // Initialize Select2 with AJAX for Sub Product
        $('#sub_product_id').select2({
            allowClear: true,
            placeholder: 'All',
            width: 'resolve',
            ajax: {
                url: '{{ route("inventory_report.api.sub_products") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            },
            minimumInputLength: 1
        });

        // Reload transactions when filters change
        $('#transaction_type_id, #inventory_type_id, #product_id, #sub_product_id, #performed_by_id').on('change', function () {
            currentPage = 1;
            loadTransactions();
        });

        // Default start = today, end = 30 days from today
        const start = moment().subtract(30, 'days');
        const end = moment();

        currentStartDate = start.format('YYYY-MM-DD');
        currentEndDate = end.format('YYYY-MM-DD');

        function updateDisplay(start, end) {
            $('#range-from').text(start.format('MM/DD/YYYY'));
            $('#range-to').text(end.format('MM/DD/YYYY'));
            currentStartDate = start.format('YYYY-MM-DD');
            currentEndDate = end.format('YYYY-MM-DD');
            currentPage = 1; // Reset to first page when date changes
            loadTransactions();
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
        });

        // Clear Filters: all 5 dropdowns empty + date range back to the default (last 30 days), then reload once
        $('#ir_clear_filters').on('click', function () {
            $('#transaction_type_id, #inventory_type_id, #performed_by_id, #product_id, #sub_product_id')
                .val(null).trigger('change.select2');   // clears the boxes without reloading 5 times
            const s = moment().subtract(30, 'days');
            const e = moment();
            const picker = $('#selected-range').data('daterangepicker');
            if (picker) { picker.setStartDate(s); picker.setEndDate(e); }
            updateDisplay(s, e);                          // reloads the table once
        });

        // Set initial range display
        updateDisplay(start, end);

        // Load transactions on document ready
        loadTransactions();
    });

    // Load transactions from API
    function loadTransactions() {
        const tbody = $('#inventory_note_table_body');
        tbody.html('<tr><td colspan="14" style="text-align: center; padding: 20px;" class="table_body_text_2"><span>Loading transactions...</span></td></tr>');

        $.ajax({
            url: '{{ route("inventory_report.api.transactions") }}',
            method: 'GET',
            data: {
                start_date: currentStartDate,
                end_date: currentEndDate,
                page: currentPage,
                per_page: perPage,
                transaction_type_id: $('#transaction_type_id').val(),
                inventory_type_id: $('#inventory_type_id').val(),
                product_id: $('#product_id').val(),
                sub_product_id: $('#sub_product_id').val(),
                performed_by_id: $('#performed_by_id').val()
            },
            success: function(response) {
                displayTransactions(response.data);
                updatePagination(response);
                updateTransactionCount(response.total);
            },
            error: function(xhr) {
                tbody.html('<tr><td colspan="14" style="text-align: center; padding: 20px; color: red;" class="table_body_text_2"><span>Error loading transactions. Please try again.</span></td></tr>');
                console.error('Error loading transactions:', xhr);
            }
        });
    }

    // Display transactions in table
    function displayTransactions(transactions) {
        const tbody = $('#inventory_note_table_body');

        if (transactions.length === 0) {
            tbody.html('<tr><td colspan="14" style="text-align: center; padding: 20px;" class="table_body_text_2"><span>No transactions found for the selected date range.</span></td></tr>');
            return;
        }

        let html = '';
        transactions.forEach(function(transaction) {
            const transactionDate = moment(transaction.created_at).format('MM/DD/YYYY');
            // Handle both camelCase and snake_case for relationships
            const transactionTypeObj = transaction.transaction_type || transaction.transactionType;
            const transactionType = transactionTypeObj ? transactionTypeObj.name : '-';
            const refType = transaction.reference_type || '-';
            const refId = transaction.reference_id ? '#' + transaction.reference_id : '-';
            const productObj = transaction.product || {};
            const product = productObj.product_name || '-';
            const subProductObj = transaction.sub_product || transaction.subProduct || {};
            const subProduct = subProductObj.product_name || '-';
            const inventoryTypeObj = transaction.inventory_type || transaction.inventoryType;
            const inventoryType = inventoryTypeObj ? inventoryTypeObj.name : '-';
            const colorMasterObj = transaction.color_master || transaction.colorMaster;
            const colorMaster = colorMasterObj ? colorMasterObj.pantone_code : '-';
            const sizeObj = transaction.size || {};
            const size = sizeObj.name || sizeObj.size_name || '-';
            const stockBefore = transaction.qty_before || 0;
            const stockAfter = transaction.qty_after || 0;
            const qtyChange = transaction.qty_change || 0;
            const price = parseFloat(transaction.unit_price || 0).toFixed(2);
            // Handle both camelCase and snake_case for relationship
            const performedByUser = transaction.performed_by || transaction.performedBy;
            const performedBy = (performedByUser && performedByUser.name) ? performedByUser.name : '-';

            // Format quantity change with color
            let qtyChangeHtml = qtyChange;
            if (qtyChange > 0) {
                qtyChangeHtml = '<span style="color: #03AF28;">+' + qtyChange + '</span>';
            } else if (qtyChange < 0) {
                qtyChangeHtml = '<span style="color: #FF0004;">' + qtyChange + '</span>';
            }

            html += '<tr style="border-bottom: 1px solid #DEDEDE;">';
            html += '<td class="table_body_text_2">' + transactionDate + '</td>';
            html += '<td class="table_body_text_2">' + transactionType + '</td>';
            html += '<td class="table_body_text_2">' + refType + '</td>';
            html += '<td class="table_body_text_2">' + refId + '</td>';
            html += '<td class="table_body_text_2">' + product + '</td>';
            html += '<td class="table_body_text_2">' + subProduct + '</td>';
            html += '<td class="table_body_text_2">' + inventoryType + '</td>';
            html += '<td class="table_body_text_2">' + colorMaster + '</td>';
            html += '<td class="table_body_text_2">' + size + '</td>';
            html += '<td class="table_body_text_2" style="text-align: right;">' + stockBefore + '</td>';
            html += '<td class="table_body_text_2" style="text-align: right;">' + stockAfter + '</td>';
            html += '<td class="table_body_text_2" style="text-align: right;">' + qtyChangeHtml + '</td>';
            html += '<td class="table_body_text_2" style="text-align: right;">' + price + '</td>';
            html += '<td class="table_body_text_2" style="text-align: right;">' + performedBy + '</td>';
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
            info.text('Showing ' + response.from + ' - ' + response.to + ' of ' + response.total + ' results');
        } else {
            info.text('No results found');
        }

        // Build pagination buttons
        let html = '';
        const currentPage = response.current_page;
        const lastPage = response.last_page;

        if (!response.total) {
            container.html('');
            return;
        }

        // Previous button
        if (currentPage > 1) {
            html += '<button class="or-page" onclick="goToPage(' + (currentPage - 1) + ')">&lsaquo;</button>';
        } else {
            html += '<button class="or-page" disabled>&lsaquo;</button>';
        }

        // Page numbers
        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(lastPage, currentPage + 2);

        if (startPage > 1) {
            html += '<button class="or-page" onclick="goToPage(1)">1</button>';
            if (startPage > 2) {
                html += '<span class="or-dots">...</span>';
            }
        }

        for (let i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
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
        if (currentPage < lastPage) {
            html += '<button class="or-page" onclick="goToPage(' + (currentPage + 1) + ')">&rsaquo;</button>';
        } else {
            html += '<button class="or-page" disabled>&rsaquo;</button>';
        }

        container.html(html);
    }

    // Update transaction count
    function updateTransactionCount(total) {
        $('#transaction-count').text(total + ' Transaction' + (total !== 1 ? 's' : ''));
    }

    // Go to specific page
    function goToPage(page) {
        currentPage = page;
        loadTransactions();
        // Scroll to top of table
        $('html, body').animate({
            scrollTop: $('#inventory_note_table').offset().top - 100
        }, 300);
    }

    // Export transactions to Excel
    function exportTransactions() {
        if (!currentStartDate || !currentEndDate) {
            alert('Please select a date range before exporting.');
            return;
        }

        // Disable button during export
        const exportBtn = $('#export-btn');
        const exportText = exportBtn.find('.export-text');
        const originalText = exportText.text();
        exportBtn.prop('disabled', true);
        exportText.text('Exporting...');

        // Build export URL with date range and filters
        const params = new URLSearchParams();
        params.append('start_date', currentStartDate);
        params.append('end_date', currentEndDate);

        const transactionTypeId = $('#transaction_type_id').val();
        const inventoryTypeId = $('#inventory_type_id').val();
        const productId = $('#product_id').val();
        const subProductId = $('#sub_product_id').val();
        const performedById = $('#performed_by_id').val();

        if (transactionTypeId) params.append('transaction_type_id', transactionTypeId);
        if (inventoryTypeId) params.append('inventory_type_id', inventoryTypeId);
        if (productId) params.append('product_id', productId);
        if (subProductId) params.append('sub_product_id', subProductId);
        if (performedById) params.append('performed_by_id', performedById);

        const exportUrl = '{{ route("inventory_report.export") }}' + '?' + params.toString();

        // Create a temporary link and trigger download
        const link = document.createElement('a');
        link.href = exportUrl;
        link.download = '';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        // Re-enable button after a short delay
        setTimeout(function() {
            exportBtn.prop('disabled', false);
            exportText.text(originalText);
        }, 1000);
    }
</script>


@endsection
