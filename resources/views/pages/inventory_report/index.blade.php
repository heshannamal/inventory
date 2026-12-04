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

    /* ---------- Panel ---------- */
.inv-filters {
    background: #fff;
    /* border: 1px solid #e9edf2 !important; */
    border-radius: 10px;
    padding: 10px 8px !important;
    /* box-shadow: 0 2px 8px rgba(20, 25, 29, 0.05); */
}

.inv-filters .row { row-gap: 4px; }

/* ---------- Field: label + select eka row ekakata ---------- */
.inv-filters .filter_card {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    height: 34px;
    padding: 0 14px;
    border: 1px solid #e1e5ea;
    border-radius: 18px;
    background: #fff;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.inv-filters .filter_card:hover,
.inv-filters .filter_card:focus-within {
    /* border-color: #47D6B6;
    box-shadow: 0 0 0 3px rgba(71, 214, 182, 0.15); */
}

/* ---------- Label ---------- */
.inv-filters .filter_card > span.filter_text {
    flex: 0 0 auto;
    font-size: 11px;
    font-weight: 500;
    color: #8a94a0;
    white-space: nowrap;
    text-align: left !important;
    padding: 0 !important;
    width: auto !important;
    max-width: none !important;
}

/* ---------- Select ---------- */
.inv-filters .filter_card > select {
    flex: 1 1 0;
    min-width: 0 !important;
    width: auto !important;
    height: 100%;
    border: 0;
    outline: none;
    background-color: transparent;
    font-size: 12px;
    font-weight: 500;
    color: #14191D;
    padding: 0 !important;
    cursor: pointer;
    text-overflow: ellipsis;
}

/* ---------- Date picker ---------- */
.inv-filters .calendar_div {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 !important;
    font-size: 12px;
}

.inv-filters #selected-range {
    font-size: 12px;
    font-weight: 500;
    color: #14191D;
}

/* ---------- Select2 (use karanawanam) ---------- */
.inv-filters .filter_card .select2-container {
    flex: 1 1 0;
    min-width: 0;
    width: auto !important;
}

.inv-filters .select2-container--default .select2-selection--single {
    border: 0;
    background: transparent;
    height: 32px;
}

.inv-filters .select2-container--default .select2-selection--single .select2-selection__rendered {
    padding: 0;
    line-height: 32px;
    font-size: 12px;
    font-weight: 500;
    color: #14191D;
}

.inv-filters .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 32px;
    top: 0;
    right: 0;
}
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

/* ---------- Panel (compact) ---------- */
.inv-filters {
    background: #fff;
    border-radius: 12px;
    padding: 8px 6px !important;
}

.inv-filters .row {
    margin: 0 !important;
    row-gap: 0;
}

.inv-filters .row.mt-2 {
    margin-top: 4px !important;
}

/* Bootstrap mt-1/mb-1 ayith kala, height adu wenna */
.inv-filters .row > [class*="col-"] {
    margin: 0 !important;
    padding: 3px 4px;
}

/* ---------- Pill: [ label segment | value ] ---------- */
.inv-filters .filter_card {
    display: flex !important;
    align-items: stretch !important;
    gap: 0 !important;
    height: 28px;
    padding: 0 !important;
    border: 1px solid #e3e7ec;
    border-radius: 14px;
    background: #fff;
    overflow: hidden;
    transition: border-color .2s ease, box-shadow .2s ease, transform .15s ease;
}

.inv-filters .filter_card:hover {
    border-color: #b9c2cc;
    transform: translateY(-1px);
}

.inv-filters .filter_card:focus-within {
    /* border-color: #47D6B6; */
    /* box-shadow: 0 0 0 3px rgba(71, 214, 182, 0.16); */
}

/* ---------- Label segment ---------- */
.inv-filters .filter_card > span.filter_text {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    height: 100%;
    padding: 0 10px 0 12px !important;
    background: #f3f5f7;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: .05em;
    text-transform: uppercase;
    color: #7b8693;
    white-space: nowrap;
    text-align: left !important;
    width: auto !important;
    max-width: none !important;
    transition: background-color .2s ease, color .2s ease;
}

.inv-filters .filter_card:focus-within > span.filter_text {
    background: #e4f8f3;
    /* color: #0b8f73; */
}

/* ---------- Value (select) ---------- */
.inv-filters .filter_card > select {
    flex: 1 1 0;
    min-width: 0 !important;
    width: auto !important;
    height: 100%;
    padding: 0 24px 0 10px !important;
    border: 0;
    outline: none;
    background-color: transparent;
    font-size: 12px;
    font-weight: 500;
    color: #14191D;
    cursor: pointer;
    text-overflow: ellipsis;
    -webkit-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238a94a0' stroke-width='1.6' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 9px center;
}

/* ---------- "All" nowana value ekak select karapu filter: teal dot ---------- */
.inv-filters .filter_card:has(select option:checked:not([value=""])) > span.filter_text {
    color: #14191D;
}

.inv-filters .filter_card:has(select option:checked:not([value=""]))::after {
    content: "";
    position: absolute;
    top: 50%;
    right: 24px;
    width: 6px;
    height: 6px;
    margin-top: -3px;
    border-radius: 50%;
    background: #47D6B6;
    pointer-events: none;
}

.inv-filters .filter_card { position: relative; }

/* ---------- Date range pill ---------- */
.inv-filters .calendar_div {
    display: flex !important;
    align-items: stretch !important;
    gap: 0 !important;
    flex: 1 1 auto;
    height: 100%;
    padding: 0 !important;
    font-size: 12px;
}

.inv-filters .calendar_div:hover {
    box-shadow: none;
}

/* calendar icon: label segment ekak wage */
.inv-filters .calendar_div > i {
    display: grid;
    place-items: center;
    width: 32px;
    background: #e4f8f3;
    font-size: 12px;
    margin: 0;
}

.inv-filters #selected-range {
    display: flex;
    align-items: center;
    flex: 1 1 auto;
    padding: 0 12px;
    font-size: 12px;
    font-weight: 500;
    color: #14191D;
    white-space: nowrap;
}

/* ---------- Select2 (use karanawanam) ---------- */
.inv-filters .filter_card .select2-container {
    flex: 1 1 0;
    min-width: 0;
    width: auto !important;
}

.inv-filters .select2-container--default .select2-selection--single {
    border: 0;
    background: transparent;
    height: 26px;
}

.inv-filters .select2-container--default .select2-selection--single .select2-selection__rendered {
    padding: 0 20px 0 10px;
    line-height: 26px;
    font-size: 12px;
    font-weight: 500;
    color: #14191D;
}

.inv-filters .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 26px;
    top: 0;
    right: 4px;
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {
    .inv-filters .row > [class*="col-"] {
        padding: 2px 4px;
    }
}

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
    <div class="col-lg-12">
        <div class="card main_filter_card inv-filters" style="padding: 10px;">

            {{-- Row 1 --}}
            <div class="row" style="margin: unset">
                <div class="col-md-4 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <div class="calendar_div" style="display: flex; align-items: center; gap: 6px; padding: 0;">
                            <i class="fa fa-calendar" style="color: #47D6B6;"></i>
                            <span id="selected-range" style="cursor: pointer;"></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text p-0 text-end" style="white-space: nowrap;">Transaction Type |</span>
                        <select class="filter_text p-0" name="transaction_type_id" id="transaction_type_id" style="flex: 1 1 0; min-width: 0;">
                            <option class="filter_text" value="">All</option>
                            @foreach($transactionTypes as $type)
                                <option class="filter_text" value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text p-0 text-end" style="white-space: nowrap;">Inventory Type |</span>
                        <select class="filter_text p-0" name="inventory_type_id" id="inventory_type_id" style="flex: 1 1 0; min-width: 0;">
                            <option class="filter_text" value="">All</option>
                            @foreach($inventoryTypes as $inventoryType)
                                <option class="filter_text" value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Row 2 --}}
            <div class="row mt-2" style="margin: unset">
                <div class="col-md-4 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text p-0 text-end" style="white-space: nowrap;">Performed By |</span>
                        <select class="filter_text p-0" name="performed_by_id" id="performed_by_id" style="flex: 1 1 0; min-width: 0;">
                            <option class="filter_text" value="">All</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text p-0 text-end" style="white-space: nowrap;">Product |</span>
                        <select class="filter_text p-0" name="product_id" id="product_id" style="flex: 1 1 0; min-width: 0;">
                            <option class="filter_text" value="">All</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text p-0 text-end" style="white-space: nowrap;">Sub Product |</span>
                        <select class="filter_text p-0" name="sub_product_id" id="sub_product_id" style="flex: 1 1 0; min-width: 0;">
                            <option class="filter_text" value="">All</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 10px;">
        <div class="card main_filter_card" style="padding: 10px;" >
            <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-auto">
                     <span class="font_13_gray" id="transaction-count">0 Transactions</span>
                </div>
                <div class="col-auto ml-auto" style="padding: unset;">
                    <div class="row" style="margin: unset;">
                        <div class="col-auto">
                            <button class="gray_button" id="export-btn" onclick="exportTransactions()">Export</button>
                        </div>

                    </div>
                </div>

            </div>

            <div class="inventory_note" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="inventory_note_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        {{-- <th scope="col" class="table_header_text" style="width: 40px; text-align:center;">
                            <input type="checkbox" id="selectAll" />
                        </th> --}}
                        <th scope="col" class="table_header_text">Transaction Date</th>
                        <th scope="col" class="table_header_text">Transaction Type</th>
                        <th scope="col" class="table_header_text">Ref Type</th>
                        <th scope="col" class="table_header_text">Ref ID</th>
                        <th scope="col" class="table_header_text">Product</th>
                        <th scope="col" class="table_header_text">Sub Product</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text">Color Master</th>
                        <th scope="col" class="table_header_text">Size</th>
                        <th scope="col" class="table_header_text">Stock Before</th>
                        <th scope="col" class="table_header_text">Stock After</th>
                        <th scope="col" class="table_header_text">Quantity Change</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Price</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Performed By</th>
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
            <div id="pagination-container" style="padding: 15px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #D6D8DA;">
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
            $('#selected-range').html(start.format('DD MMM YY') + ' – ' + end.format('DD MMM YY'));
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
            html += '<td class="table_body_text_2">' + stockBefore + '</td>';
            html += '<td class="table_body_text_2">' + stockAfter + '</td>';
            html += '<td class="table_body_text_2">' + qtyChangeHtml + '</td>';
            html += '<td class="table_body_text_2" style="text-align: right;">$' + price + '</td>';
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
            info.text('Showing ' + response.from + ' to ' + response.to + ' of ' + response.total + ' entries');
        } else {
            info.text('No entries found');
        }

        // Build pagination buttons
        let html = '';
        const currentPage = response.current_page;
        const lastPage = response.last_page;

        if (lastPage <= 1) {
            container.html('');
            return;
        }

        // Previous button
        if (currentPage > 1) {
            html += '<button class="gray_button" onclick="goToPage(' + (currentPage - 1) + ')">&laquo;</button>';
        } else {
            html += '<button class="gray_button" disabled>&laquo;</button>';
        }

        // Page numbers
        let startPage = Math.max(1, currentPage - 2);
        let endPage = Math.min(lastPage, currentPage + 2);

        if (startPage > 1) {
            html += '<button class="gray_button" onclick="goToPage(1)">1</button>';
            if (startPage > 2) {
                html += '<span class="font_13_gray" style="padding: 0 5px;">...</span>';
            }
        }

        for (let i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                html += '<button class="green_button" style="">' + i + '</button>';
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
        if (currentPage < lastPage) {
            html += '<button class="gray_button" onclick="goToPage(' + (currentPage + 1) + ')">&raquo;</button>';
        } else {
            html += '<button class="gray_button" disabled>&raquo;</button>';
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
        const originalText = exportBtn.text();
        exportBtn.prop('disabled', true).text('Exporting...');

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
            exportBtn.prop('disabled', false).text(originalText);
        }, 1000);
    }
</script>


@endsection
