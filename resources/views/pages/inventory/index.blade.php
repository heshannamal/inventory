@extends('layouts.app')

@section('content')
    <!-- Include JsBarcode library -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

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
            border-radius: initial;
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

        .green_button {
            background-color: #eeeeee !important;
            padding: 5px 10px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            /* border-radius: 5px; */
            color: #999 !important;
            border: .5px solid #ababab;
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
            background-color: #eeeeee !important;
            padding: 5px 10px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            /* border-radius: 5px; */
            color: #999 !important;
            border: .5px solid #ababab;
        }

        /* .table_header_text {
            border: unset;
            background-color: #D9D9D9 !important;
            font-size: 11px;
            font-weight: 600;
            color: #57616A !important;
        } */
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
            background-color: unset !important;
        }

        .table_body_text {
            border: unset !important;
            vertical-align: middle;
        }

        .filter_tab {
            font-size: 13px;
            font-weight: 500;
            color: #7A7A7A;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 6px;
            transition: all 0.2s ease-in-out;
        }

        .filter_tab:hover {
            background-color: #f1f1f1;
            color: #333;
        }

        .active_tab {
            background-color: #D6D8DA;
            color: #5C656D;
        }

        .padding_unset {
            padding: unset;
        }

        .draft_card {
            color: #52A8F5;
            background-color: #D5EBFF;
            padding: 3px 8px;
            border-radius: 15px;
        }

        .active_card {
            color: #03AF28;
            background-color: #D5FFDD;
            padding: 3px 8px;
            border-radius: 15px;
        }

        .main-row {
            cursor: pointer;
        }

        .variant-row {
            cursor: pointer;
        }

        .color_card {
            width: 14px;
            height: 14px;
            border-radius: 3px;
            display: inline-block;
            vertical-align: middle;
            margin-right: 8px;
            border: 1px solid rgba(0, 0, 0, 0.15);
            background-color: #ccc;
        }

        .sales_channel_pill {
            display: inline-block;
            padding: 4px 12px;
            margin: 2px 4px 2px 0;
            background-color: #E3F2FD;
            color: #1976D2;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid #BBDEFB;
        }

        .sales_channel_pill:hover {
            background-color: #BBDEFB;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .sales_channel_pill.empty {
            background-color: #F5F5F5;
            color: #9E9E9E;
            border-color: #E0E0E0;
        }

        .sales_channel_pill.empty:hover {
            background-color: #EEEEEE;
        }
        .expand-icon {
            transition: transform 0.3s;
            display: inline-block;
        }
        .expanded .expand-icon {
            transform: rotate(90deg);
        }

        /* Barcode Modal & Print Styles */
        .label_mockup_card {
            background: #f1f2f6;
            border-radius: 12px;
            padding: 30px 20px;
            border: 2px dashed #b3b9c4;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 12px;
        }

        .label_mockup {
            width: 288px;
            height: 141px;
            background: white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
            padding: 10px 15px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .mockup_title {
            font-size: 11px;
            font-weight: 700;
            text-align: center;
            color: #000;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mockup_price {
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            color: #000;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mockup_details {
            font-size: 10px;
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 2px 0;
            width: 100%;
        }

        .color_box_text {
            border: 1px solid #6c6c6c;
            padding: 0px 6px;
            padding-top: 2px;
            font-size: 8px;
            border-radius: 3px;
            background-color: #fff;
            color: #6c6c6c;
            text-transform: uppercase;
            align-items: center;
        }

        .mockup_svg_container {
            width: 100%;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .mockup_svg_container svg {
            width: 100%;
            height: 100%;
        }

        .quantity_input {
            width: 80px;
            text-align: center;
            font-size: 13px;
            height: 32px;
            padding: 2px 6px;
        }

        @media print {
            @page {
                size: 51mm 25mm !important;
                margin: 0 !important;
            }

            body * {
                visibility: hidden;
            }

            #print-area,
            #print-area * {
                visibility: visible;
            }

            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 51mm;
                display: block !important;
                margin: 0;
                padding: 0;
                background-color: #fff;
            }

            .print-page {
                width: 51mm;
                height: 25mm;
                display: flex;
                justify-content: center;
                align-items: center;
                page-break-after: always;
                break-after: page;
                box-sizing: border-box;
                margin: 0;
                padding: 0;
                overflow: hidden;
            }

            .print-label {
                width: 51mm;
                height: 25mm;
                box-sizing: border-box;
                padding: 1.5mm 2.5mm 1mm 2.5mm;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                align-items: center;
                background-color: #fff;
                overflow: hidden;
                margin: 0;
            }

            .print-label.empty {
                background: transparent !important;
                visibility: hidden !important;
            }

            .label-title {
                font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
                font-size: 7pt;
                font-weight: bold;
                color: #000;
                text-align: center;
                line-height: 1.1;
                width: 100%;
                max-height: 2.2em;
                overflow: hidden;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
            }

            .label-price {
                font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
                font-size: 10pt;
                font-weight: bold;
                color: #000;
                text-align: center;
                line-height: 1.1;
                width: 100%;
                max-height: 2.2em;
                overflow: hidden;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
            }

            .label-details {
                font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
                font-size: 6pt;
                color: #000;
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 1.5mm;
                margin: 0.2mm 0;
            }

            .label-color-box {
                border: 0.1px solid #3b3b3b;
                padding: 0.2mm 1mm;
                font-size: 4pt;
                border-radius: 0.3mm;
                display: inline-block;
                text-transform: uppercase;
                background-color: #fff;
                color: #3b3b3b;
            }

            .label-barcode-container {
                width: 100%;
                height: 11mm;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .label-barcode-svg {
                width: 100%;
                height: 100%;
            }
        }
        #transferItemsModalFooterCloseBtn {
            color: gray;
            background-color: rgb(245, 245, 245) !important;
            border: .1px solid rgb(201, 201, 201);
            padding: 5px 13px;
            border-radius: 5px;
        }

        /* Pagination CSS */
        .page-link {
            padding: 3px 10px !important;
            color: #999 !important;
            background-color: #ffffff !important;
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
        .pagination-sm {
            gap: 7px;
        }
         /* End Pagination CSS */

         /* @media (min-width: 992px) { */
            .row.pb-2:has(#inventory_type) {
                display: grid;
                grid-template-columns: auto auto minmax(220px, 1fr) auto;   /* filter, filter, search, button */
                align-items: center;
                gap: 10px;
                margin: 0 !important;
            }

            /* Bootstrap col widths override */
            .row.pb-2:has(#inventory_type) > [class*="col-"] {
                width: auto;
                max-width: none;
                flex: none;
                min-width: 0;
                margin: 0 !important;
                padding: 0 !important;
            }

            /* Button: dakunu pita */
            .row.pb-2:has(#inventory_type) > div:last-child {
                justify-content: flex-end;
            }

            .row.pb-2:has(#inventory_type) > div:last-child > .col-auto {
                padding: 0;
            }

            #transfer_items_btn {
                white-space: nowrap;
            }
        /* } */

        /* Label thani row ekakata, value eka ithuru space eka gannawa */
        .row.pb-2:has(#inventory_type) .filter_card {
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
        }

        .row.pb-2:has(#inventory_type) .filter_card > .filter_text:first-child {
            flex: 0 0 auto;
            width: auto !important;
            max-width: none;
            white-space: nowrap;
        }

        .row.pb-2:has(#inventory_type) .filter_card > select {
            flex: 1 1 auto;
            width: auto !important;
            min-width: 110px;
            max-width: 170px;
            border: 0;
            outline: none;
            background: transparent;
            text-overflow: ellipsis;
        }
    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">Inventory</span>
        </div>
    @endsection
    @section('back')
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Home
    </a>
    @endsection
    {{-- <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row" style="margin: unset">
                <div class="col-auto">
                    <div class="filter_card" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text">Inventory Type |</span>
                        <select class="filter_text" name="inventory_type" id="inventory_type">
                            <option class="filter_text" value="">All Inventory</option>
                            @foreach ($inventoryTypes as $inventoryType)
                            <option class="filter_text" value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="col-auto">
                    <div class="filter_card" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text">Stock Filter |</span>
                        <select class="filter_text" name="stock_filter" id="stock_filter">
                            <option class="filter_text" value="all">All Products</option>
                            <option class="filter_text" value="in_stock" selected>Stock Products</option>
                            <option class="filter_text" value="out_of_stock">No Stock Products</option>
                        </select>
                    </div>

                </div>

                <div class="col-auto ml-auto">
                    <div class="" style="display: flex; align-items: center; gap: 6px;">
                        <input type="text" class="form-control" placeholder="search" style="font-size: 12px;">
                    </div>

                </div>
            </div>
        </div>
    </div> --}}

    <div class="col-lg-12" style="">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row pb-2" style="margin: unset; border-bottom: 1px solid #D6D8DA;">

                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Inventory Type |</span>
                        <select class="filter_text col-sm-7 p-0" name="inventory_type" id="inventory_type">
                            <option class="filter_text" value="">All Inventory</option>
                            @foreach ($inventoryTypes as $inventoryType)
                                <option class="filter_text" value="{{ $inventoryType->id }}">{{ $inventoryType->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Stock Filter |</span>
                        <select class="filter_text col-sm-7 p-0" name="stock_filter" id="stock_filter">
                            <option class="filter_text" value="all">All Products</option>
                            <option class="filter_text" value="in_stock" selected>Stock Products</option>
                            <option class="filter_text" value="out_of_stock">No Stock Products</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 d-flex align-items-center justify-content-center mb-1 mt-1 padding_5px_lr">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" id="search_input" class="form-control" placeholder="Search items..."
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>

                <div class="col-md-4 col-sm-12 justify-content-end mb-1 mt-1 d-flex align-items-center padding_5px_lr" style="padding: unset;">
                    <div class="col-auto">
                        <button class="green_button" id="transfer_items_btn" type="button">Transfer Item</button>
                    </div>
                </div>
            </div>


            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                    <thead style="background-color: #D9D9D9;">
                        <th scope="col" class="table_header_text"></th>
                        <th scope="col" class="table_header_text" style="text-align: center;">
                            <input type="checkbox" id="select_all" style="width: 16px; height: 16px; cursor: pointer;">
                        </th>
                        <th scope="col" class="table_header_text"></th>
                        <th scope="col" class="table_header_text">Product</th>
                        {{-- <th scope="col" class="table_header_text">Status</th> --}}
                        <th scope="col" class="table_header_text">Inventory</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Sales channels</th>
                        {{-- <th scope="col" class="table_header_text" style="text-align: right;">Markets</th> --}}
                        <th scope="col" class="table_header_text">Category</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text"></th>
                    </thead>

                    <tbody id="pending_orders">
                        {{-- <tr style="border-bottom: 1px solid #DEDEDE;" class="main-row" data-is-hardcoded="true">
                            <td scope="col" style="text-align: center; vertical-align: middle !important;">
                                <input type="checkbox" class="row_checkbox"
                                    style="width: 16px; height: 16px; cursor: pointer;">
                            </td>
                            <td scope="col" class="table_body_text_2">
                                <img src="{{ asset('assets') }}/product_img/test_product.png" alt="image"
                                    style="object-fit: cover; border-radius: 8px;">
                            </td>
                            <td scope="col" class="table_body_text_2"
                                style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                Men's Pro Long Sleeve Performance Shirt in DezTek Lite
                            </td>

                            <td scope="col" class="table_body_text_2"><span class="draft_card">Draft</span></td>
                            <td scope="col" class="table_body_text_2">0 in stock</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">3</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">5</td>
                            <td scope="col" class="table_body_text_2">Activewear Tops</td>
                            <td scope="col" class="table_body_text_2">Encore</td>
                            <td scope="col" class="table_body_text_2"><i class="fa-regular fas fa-eye"></i></td>
                        </tr> --}}

                        {{-- <tr class="expandable-row" style="display: none; background-color: #fafafa;"
                            data-is-hardcoded="true">
                            <td colspan="10" style="padding: unset; background-color: rgb(242, 242, 242);">
                                <table class="table table-sm" style="width: 100%;">
                                    <thead style="background-color: #f7f7f7;">
                                        <tr>
                                            <th scope="col" class="table_header_text" style="text-align: center;"></th>
                                            <th scope="col" class="table_header_text"></th>
                                            <th scope="col" class="table_header_text">Variants</th>
                                            <th scope="col" class="table_header_text">Size</th>
                                            <th scope="col" class="table_header_text">stock</th>
                                            <th scope="col" class="table_header_text">Prices</th>
                                            <th scope="col" class="table_header_text">Discount</th>
                                            <th scope="col" class="table_header_text"></th>
                                            <th scope="col" class="table_header_text"></th>
                                            <th scope="col" class="table_header_text"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="variant-row">
                                            <td scope="col" class="table_body_text_2"
                                                style="text-align: center; vertical-align: middle !important; border: unset;">

                                            </td>
                                            <td scope="col" class="table_body_text_2"></td>
                                            <td scope="col" class="table_body_text_2"
                                                style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                                <span class="color_card"></span>Blue
                                            </td>

                                            <td scope="col" class="table_body_text_2"></td>
                                            <td scope="col" class="table_body_text_2">
                                                <span>73 in stock for 5 variants</span> <br>
                                                <span style="color: color: #afafaf;">Last Update -</span> <span
                                                    style="color: #52A8F5"> 25 AUG 25</span>
                                            </td>
                                            <td scope="col" class="table_body_text_2">68.00$</td>
                                            <td scope="col" class="table_body_text_2">0</td>
                                            <td scope="col" class="table_body_text_2"></td>
                                            <td scope="col" class="table_body_text_2"></td>
                                            <td scope="col" class="table_body_text_2"><i class="fa-regular fas fa-eye"></i>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr> --}}

                        {{-- <tr style="border-bottom: 1px solid #DEDEDE;" class="main-row" data-is-hardcoded="true">
                            <td scope="col" style="text-align: center; vertical-align: middle !important;">
                                <input type="checkbox" class="row_checkbox"
                                    style="width: 16px; height: 16px; cursor: pointer;">
                            </td>
                            <td scope="col" class="table_body_text_2">
                                <img src="{{ asset('assets') }}/product_img/test_product.png" alt="image"
                                    style="object-fit: cover; border-radius: 8px;">
                            </td>
                            <td scope="col" class="table_body_text_2"
                                style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                Men's Pro Long Sleeve Performance Shirt in DezTek Lite
                            </td>

                            <td scope="col" class="table_body_text_2"><span class="active_card">Active</span></td>
                            <td scope="col" class="table_body_text_2">
                                <span>73 in stock for 5 variants</span> <br>
                                <span style="color: color: #afafaf;">Last Update -</span> <span style="color: #52A8F5"> 25
                                    AUG 25</span>
                            </td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">3</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">5</td>
                            <td scope="col" class="table_body_text_2">Activewear Tops</td>
                            <td scope="col" class="table_body_text_2">Encore</td>
                            <td scope="col" class="table_body_text_2"><i class="fa-regular fas fa-eye"></i></td>
                        </tr> --}}

                        {{-- <tr class="expandable-row" style="display: none; background-color: #fafafa;"
                            data-is-hardcoded="true">
                            <td colspan="10" style="padding: unset; background-color: rgb(242, 242, 242);">
                                <table class="table table-sm" style="width: 100%;">
                                    <thead style="background-color: #f7f7f7;">
                                        <tr>
                                            <th scope="col" class="table_header_text" style="text-align: center;"></th>
                                            <th scope="col" class="table_header_text"></th>
                                            <th scope="col" class="table_header_text">Variants</th>
                                            <th scope="col" class="table_header_text">Size</th>
                                            <th scope="col" class="table_header_text">stock</th>
                                            <th scope="col" class="table_header_text">Prices</th>
                                            <th scope="col" class="table_header_text">Discount</th>
                                            <th scope="col" class="table_header_text"></th>
                                            <th scope="col" class="table_header_text"></th>
                                            <th scope="col" class="table_header_text"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="variant-row">
                                            <td scope="col" class="table_body_text_2"
                                                style="text-align: center; vertical-align: middle !important; border: unset;">

                                            </td>
                                            <td scope="col" class="table_body_text_2"></td>
                                            <td scope="col" class="table_body_text_2"
                                                style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                                <span class="color_card"></span>Blue
                                            </td>

                                            <td scope="col" class="table_body_text_2"></td>
                                            <td scope="col" class="table_body_text_2">
                                                <span>73 in stock for 5 variants</span> <br>
                                                <span style="color: color: #afafaf;">Last Update -</span> <span
                                                    style="color: #52A8F5"> 25 AUG 25</span>
                                            </td>
                                            <td scope="col" class="table_body_text_2">68.00$</td>
                                            <td scope="col" class="table_body_text_2">0</td>
                                            <td scope="col" class="table_body_text_2"></td>
                                            <td scope="col" class="table_body_text_2"></td>
                                            <td scope="col" class="table_body_text_2"><i class="fa-regular fas fa-eye"></i>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr> --}}


                    </tbody>

                </table>
            </div>

            <!-- Pagination Controls -->
            <div id="pagination_container"
                style="padding: 15px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #D6D8DA;">
                <div class="pagination-info" style="font-size: 12px; color: #5C656D;">
                    <span id="pagination_info">Showing 0 to 0 of 0 entries</span>
                </div>
                <div class="pagination-controls" style="display: flex; gap: 5px; align-items: center;">
                    <button id="pagination_prev" class="gray_button2 page-link" style="padding: 5px 12px; cursor: pointer;"
                        disabled>&laquo;</button>
                    <div id="pagination_pages" class="" style="display: flex; gap: 5px;"></div>
                    <button id="pagination_next" class="gray_button2 page-link" style="padding: 5px 12px; cursor: pointer;"
                        disabled>&raquo;</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Channel Modal -->
    @include('pages.inventory.partials.sales_channel_modal')

    <!-- Transfer Items Modal -->
    @include('pages.inventory.partials.inventory_item_transfer_modal')

    <!-- Barcode Preview & Print Modal -->
    <div class="modal fade" id="barcodeModal" tabindex="-1" aria-labelledby="barcodeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="barcodeModalLabel">Barcode Preview</h5>
                    <button type="button" class="btn-close" id="barcodeModalCloseBtn" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="label_mockup_card">
                        <div class="label_mockup">
                            <div class="mockup_title" id="modal_prev_title"></div>
                            <div class="mockup_details">
                                <span id="modal_prev_size"></span>
                                <span id="modal_prev_divider">/</span>
                                <span class="color_box_text" id="modal_prev_color_box" style="display: inline-block;"></span>
                            </div>
                            <div class="mockup_price" id="modal_prev_price"></div>
                            <div class="mockup_svg_container">
                                <svg id="modal_preview_barcode_svg"></svg>
                            </div>
                        </div>
                    </div>
                    <div style="font-size: 11px; color: #666; text-align: center; margin-bottom: 15px;">
                        * The above shows an approximate mockup of the 51mm * 25mm layout.
                    </div>
                    <div class="d-flex align-items-center justify-content-between px-2 py-2" style="background-color: #F8F9FA; border-radius: 6px; border: 1px solid #eee;">
                        <div>
                            <span style="font-size: 12px; color: #5C656D; font-weight: 500;">Scanned Code:</span>
                            <span id="modal_scanned_code" style="font-size: 12px; font-weight: 600; color: #14191D; margin-left: 4px;"></span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 12px; color: #5C656D;">Labels:</span>
                            <input type="number" id="modal_barcode_qty" class="form-control quantity_input" min="1" value="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gray_button" id="barcodeModalCancelBtn" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="green_button" id="modal_print_barcode_btn" style="padding: 6px 18px;">
                        <i class="fas fa-print" style="margin-right: 5px;"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- HIDE IN DISPLAY, VISIBLE ONLY IN PRINT -->
    <div id="print-area" style="display: none;"></div>

    <script>
        // $(document).ready(function(){
        //     $('#inventory_type').val(2);
        // });

        document.querySelectorAll('.filter_tab').forEach(tab => {
            tab.addEventListener('click', function () {
                document.querySelectorAll('.filter_tab').forEach(t => t.classList.remove('active_tab'));
                this.classList.add('active_tab');

                // Reload products with new filter
                loadProducts(1);
            });
        });

        // Reload products when inventory type changes
        $('#inventory_type').on('change', function () {
            loadProducts(1);
        });

        // Reload products when stock filter changes
        $('#stock_filter').on('change', function () {
            loadProducts(1);
        });

        // Reload products when search input changes (with debounce)
        var searchTimeout;
        $('#search_input').on('keyup', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function () {
                loadProducts(1);
            }, 500); // Wait 500ms after user stops typing
        });

        const inventorySelection = {
            setParentState(subProductId) {
                const parentCb = document.querySelector(`.parent_checkbox[data-sub-product-id="${subProductId}"]`);
                if (!parentCb) return;

                const children = document.querySelectorAll(`.child_checkbox[data-sub-product-id="${subProductId}"]`);
                // If children aren't loaded yet, don't force state based on "no children"
                if (!children || children.length === 0) {
                    parentCb.indeterminate = false;
                    return;
                }

                const checkedCount = Array.from(children).filter(c => c.checked).length;
                parentCb.indeterminate = checkedCount > 0 && checkedCount < children.length;
                parentCb.checked = checkedCount === children.length;
            },

            setChildrenState(subProductId, checked) {
                const children = document.querySelectorAll(`.child_checkbox[data-sub-product-id="${subProductId}"]`);
                children.forEach(cb => {
                    cb.checked = checked;
                });
            },

            updateSelectAllState() {
                const selectAll = document.getElementById('select_all');
                if (!selectAll) return;

                const all = document.querySelectorAll('.row_checkbox');
                if (!all || all.length === 0) {
                    selectAll.checked = false;
                    selectAll.indeterminate = false;
                    return;
                }

                const checkedCount = Array.from(all).filter(c => c.checked).length;
                selectAll.checked = checkedCount === all.length;
                selectAll.indeterminate = checkedCount > 0 && checkedCount < all.length;
            }
        };

        document.getElementById('select_all').addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('.row_checkbox');
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
                if (cb.classList.contains('parent_checkbox')) {
                    cb.indeterminate = false;
                }
            });
            this.indeterminate = false;
        });

        // Checkbox parenting logic (works with dynamically inserted rows)
        document.getElementById('pending_orders').addEventListener('change', function (e) {
            const cb = e.target;
            if (!(cb instanceof HTMLInputElement) || cb.type !== 'checkbox') return;
            if (!cb.classList.contains('row_checkbox')) return;

            // Parent checkbox toggles its children
            if (cb.classList.contains('parent_checkbox')) {
                const subProductId = cb.getAttribute('data-sub-product-id');
                if (subProductId) {
                    inventorySelection.setChildrenState(subProductId, cb.checked);
                    cb.indeterminate = false;
                }
            }

            // Child checkbox updates its parent
            if (cb.classList.contains('child_checkbox')) {
                const subProductId = cb.getAttribute('data-sub-product-id');
                if (subProductId) {
                    inventorySelection.setParentState(subProductId);
                }
            }

            inventorySelection.updateSelectAllState();
        });

        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        }

        function getSelectedTransferSelections() {
            // Returns array of {sub_product_id, color_master_id, size_id}
            const selected = Array.from(document.querySelectorAll('#pending_orders .row_checkbox:checked'));
            const selections = [];

            selected.forEach(cb => {
                const subProductId = cb.getAttribute('data-sub-product-id');
                if (!subProductId) return;
                const colorMasterId = cb.getAttribute('data-color-master-id');
                const sizeId = cb.getAttribute('data-size-id');

                selections.push({
                    sub_product_id: parseInt(subProductId, 10),
                    color_master_id: (colorMasterId === null || colorMasterId === '' || colorMasterId === 'null') ? null : parseInt(colorMasterId, 10),
                    size_id: (sizeId === null || sizeId === '' || sizeId === 'null') ? null : parseInt(sizeId, 10),
                });
            });

            // de-dup exact triples
            const seen = new Set();
            return selections.filter(s => {
                const key = `${s.sub_product_id}|${s.color_master_id ?? 'null'}|${s.size_id ?? 'null'}`;
                if (seen.has(key)) return false;
                seen.add(key);
                return true;
            });
        }

        function setTransferMessage(type, message) {
            const err = document.getElementById('transfer_error');
            const ok = document.getElementById('transfer_success');
            err.style.display = 'none';
            ok.style.display = 'none';
            err.textContent = '';
            ok.textContent = '';
            if (!message) return;
            if (type === 'error') {
                err.textContent = message;
                err.style.display = 'block';
            } else {
                ok.textContent = message;
                ok.style.display = 'block';
            }
        }

        function renderTransferItems(items) {
            const tbody = document.getElementById('transfer_items_tbody');
            tbody.innerHTML = '';

            if (!items || items.length === 0) {
                tbody.innerHTML = `<tr><td colspan="9" class="text-center" style="padding: 20px;">No stock rows found for your selection.</td></tr>`;
                return;
            }

            items.forEach((row, idx) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                                        <td class="table_body_text_2">${row.product_name ?? 'N/A'}</td>
                                        <td class="table_body_text_2">${row.sub_product_no ?? row.sub_product_id ?? 'N/A'}</td>
                                        <td class="table_body_text_2">${row.category ?? ''}</td>
                                        <td class="table_body_text_2">${row.color_name ?? 'Common'}</td>
                                        <td class="table_body_text_2">${row.size_name ?? ''}</td>
                                        <td class="table_body_text_2 text-end">${parseFloat(row.unit_price ?? 0).toFixed(2)}</td>
                                        <td class="table_body_text_2 text-end">${row.stock_qty ?? 0}</td>
                                        <td class="table_body_text_2 text-end">
                                            <input
                                                type="number"
                                                min="0"
                                                step="1"
                                                class="form-control form-control-sm transfer_qty_input"
                                                style="max-width: 140px; margin-left:auto;"
                                                value="${row.stock_qty ?? 0}"
                                                data-sub-product-id="${row.sub_product_id}"
                                                data-color-master-id="${row.color_master_id === null ? 'null' : row.color_master_id}"
                                                data-size-id="${row.size_id}"
                                                data-max="${row.stock_qty ?? 0}"
                                            />
                                        </td>
                                    `;
                tbody.appendChild(tr);
            });
        }

        async function loadTransferDetails() {
            setTransferMessage(null, null);
            const fromInventoryTypeId = $('#inventory_type').val();
            if (fromInventoryTypeId == '') {
                setTransferMessage('error', 'Please select an inventory type to transfer from.');
                Swal.fire({
                    title: 'Error!',
                    text: 'Please select an inventory type to transfer from.',
                    icon: 'error',
                    showCancelButton: false,
                    confirmButtonColor: '#47D6B6',
                    confirmButtonText: 'Ok',
                });
                renderTransferItems([]);
                return false;
            }

            const selections = getSelectedTransferSelections();
            if (selections.length === 0) {
                setTransferMessage('error', 'Please select at least one item using the checkboxes.');
                Swal.fire({
                    title: 'Error!',
                    text: 'Please select at least one item using the checkboxes.',
                    icon: 'error',
                    showCancelButton: false,
                    confirmButtonColor: '#47D6B6',
                    confirmButtonText: 'Ok',
                });
                renderTransferItems([]);
                return false;
            }

            document.getElementById('transfer_from_inventory_type_id').value = fromInventoryTypeId;
            document.getElementById('transfer_from_inventory_type_name').value = $('#inventory_type option:selected').text();

            $('#transfer_to_inventory_type_id option').show();
            $('#transfer_to_inventory_type_id option[value="' + fromInventoryTypeId + '"]').hide();

            const resp = await fetch(`{{ route('inventory.api.transfer.details') }}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    from_inventory_type_id: fromInventoryTypeId,
                    selections: selections,
                })
            });

            const data = await resp.json().catch(() => ({}));
            if (!resp.ok || data.status !== 'success') {
                setTransferMessage('error', data.message || 'Failed to load transfer details.');
                renderTransferItems([]);
                return false;
            }

            renderTransferItems(data.data || []);
            return true;
        }

        async function submitTransfer() {
            setTransferMessage(null, null);
            const fromInventoryTypeId = parseInt(document.getElementById('transfer_from_inventory_type_id').value || '0', 10);
            const toInventoryTypeId = parseInt(document.getElementById('transfer_to_inventory_type_id').value || '0', 10);

            if (!fromInventoryTypeId) {
                setTransferMessage('error', 'Missing source inventory type.');
                return;
            }
            if (!toInventoryTypeId) {
                setTransferMessage('error', 'Please select the target inventory type.');
                return;
            }
            if (toInventoryTypeId === fromInventoryTypeId) {
                setTransferMessage('error', 'Target inventory type must be different from the source.');
                return;
            }

            const inputs = Array.from(document.querySelectorAll('#transfer_items_tbody .transfer_qty_input'));
            const items = inputs.map(inp => {
                const qty = parseInt(inp.value || '0', 10);
                const max = parseInt(inp.getAttribute('data-max') || '0', 10);
                return {
                    sub_product_id: parseInt(inp.getAttribute('data-sub-product-id'), 10),
                    color_master_id: (inp.getAttribute('data-color-master-id') === 'null') ? null : parseInt(inp.getAttribute('data-color-master-id'), 10),
                    size_id: parseInt(inp.getAttribute('data-size-id'), 10),
                    transfer_qty: qty,
                    max_qty: max
                };
            }).filter(i => i.transfer_qty > 0);

            // basic client-side validation
            for (const it of items) {
                if (it.transfer_qty > it.max_qty) {
                    setTransferMessage('error', 'One or more transfer quantities exceed available stock.');
                    return;
                }
            }

            if (items.length === 0) {
                setTransferMessage('error', 'Please enter a Transfer Qty greater than 0 for at least one row.');
                return;
            }

            const resp = await fetch(`{{ route('inventory.api.transfer.execute') }}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    from_inventory_type_id: fromInventoryTypeId,
                    to_inventory_type_id: toInventoryTypeId,
                    items: items.map(({ max_qty, ...rest }) => rest),
                })
            });

            const data = await resp.json().catch(() => ({}));
            if (!resp.ok || data.status !== 'success') {
                setTransferMessage('error', data.message || 'Transfer failed.');
                return;
            }

            Swal.fire({
                title: 'Success!',
                text: data.message || 'Transfer completed.',
                icon: 'success',
                showCancelButton: false,
                confirmButtonColor: '#47D6B6',
                confirmButtonText: 'Ok',
            });

            // Refresh current products view so stock reflects changes
            loadProducts(currentPage || 1);
            // Refresh modal list to show updated stock
            await resetTransferForm();
        }

        const transferItemsModal = new bootstrap.Modal(document.getElementById('transferItemsModal'));

        async function resetTransferForm() {
            transferItemsModal.hide();
            setTransferMessage(null, null);
            document.getElementById('transfer_from_inventory_type_id').value = '';
            document.getElementById('transfer_from_inventory_type_name').value = '';
            document.getElementById('transfer_to_inventory_type_id').value = '';
            renderTransferItems([]);
        }


        // Transfer button wiring
        document.getElementById('transfer_items_btn')?.addEventListener('click', async function () {
            // await loadTransferDetails();
            const loadTransferDetailsSuccess = await loadTransferDetails();

            if (loadTransferDetailsSuccess) {
                transferItemsModal.show();
            }
        });
        document.getElementById('transfer_refresh_btn')?.addEventListener('click', loadTransferDetails);
        document.getElementById('transfer_submit_btn')?.addEventListener('click', submitTransfer);

        // Use event delegation for main-row clicks (works with dynamically added rows)
        document.getElementById('pending_orders').addEventListener("click", function (e) {
            const row = e.target.closest(".main-row");
            if (!row) return;

            // Ignore click if it's on checkbox, input, or barcode buttons
            if (e.target.tagName === "INPUT" || e.target.type === "checkbox" || e.target.closest('.product-barcode') || e.target.closest('.varient-barcode')) return;

            const subProductId = row.getAttribute('data-product-id');
            if (!subProductId) return;

            const nextRow = row.nextElementSibling;

            // Check if expandable row already exists
            if (nextRow && nextRow.classList.contains("expandable-row")) {
                // Toggle visibility
                nextRow.style.display = nextRow.style.display === "none" ? "table-row" : "none";
                if(nextRow.style.display === "table-row"){
                    row.classList.add('expanded');
                }else{
                    row.classList.remove('expanded');
                }
            } else {
                // Check if row is already loading
                if (row.classList.contains('loading-stocks')) {
                    return; // Prevent multiple simultaneous requests
                }

                // Fetch data and create expandable row
                row.classList.add('loading-stocks');
                loadSubProductStocks(row, subProductId);
                row.classList.add('expanded');
            }
        });

        function loadSubProductStocks(mainRow, subProductId) {
            const inventory_type = $('#inventory_type').val();

            if (!subProductId) {
                console.error('Missing subProductId');
                return;
            }

            // Show loading state (optional)
            // You can add a loading indicator here if needed

            const baseUrl = '{{ url("/") }}';
            fetch(`${baseUrl}/inventory/api/sub-product/${subProductId}/stocks?inventory_type=${inventory_type}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                credentials: 'same-origin'
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success' && data.data) {

                        // Create expandable row
                        const expandableRow = document.createElement('tr');
                        expandableRow.classList.add('expandable-row');
                        expandableRow.style.display = 'table-row';
                        expandableRow.style.backgroundColor = '#fafafa';
                        expandableRow.setAttribute('data-product-id', subProductId);

                        // Build variant rows HTML
                        let variantRowsHtml = '';
                        const parentCb = document.querySelector(`.parent_checkbox[data-sub-product-id="${subProductId}"]`);
                        const defaultChildChecked = !!(parentCb && parentCb.checked && !parentCb.indeterminate);

                        if (data.data.length > 0) {
                            data.data.forEach(variant => {
                                const hexColor = variant.color_hex
                                    ? (String(variant.color_hex).startsWith('#') ? variant.color_hex : `#${variant.color_hex}`)
                                    : '#ccc';
                                const colorDisplay = variant.color_id === null
                                    ? '<span class="color_card" style="background-color: #ccc;"></span><span>Common</span>'
                                    : `<span class="color_card" style="background-color: ${hexColor};"></span><span>${variant.color_name}</span>`;

                                variantRowsHtml += `
                                                    <tr class="variant-row"
                                                        data-sub-product-id="${subProductId}"
                                                        data-color-master-id="${variant.color_id === null ? 'null' : variant.color_id}"
                                                        data-inventory-type="${inventory_type}">
                                                        <td scope="col" class="table_body_text_2" style="text-align: right; vertical-align: middle !important; border: unset;">
                                                            <i class="fas fa-chevron-right expand-icon"></i>
                                                        </td>
                                                        <td scope="col" class="table_body_text_2" style="text-align: center; vertical-align: middle !important; border: unset;">
                                                            <input type="checkbox"
                                                                class="row_checkbox child_checkbox"
                                                                data-sub-product-id="${subProductId}"
                                                                data-color-master-id="${variant.color_id === null ? 'null' : variant.color_id}"
                                                                data-size-id=""
                                                                ${defaultChildChecked ? 'checked' : ''}
                                                                style="width: 16px; height: 16px; cursor: pointer;">
                                                        </td>
                                                        <td scope="col" class="table_body_text_2" style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                                            ${colorDisplay}
                                                        </td>
                                                        <td scope="col" class="table_body_text_2"></td>
                                                        <td scope="col" class="table_body_text_2">
                                                            <span>${variant.total_stock} in stock for ${variant.size_count} variants</span> <br>
                                                            <span style="color: #afafaf;">Last Update -</span> <span style="color: #52A8F5"> ${variant.last_update}</span>
                                                        </td>
                                                        <td scope="col" class="table_body_text_2">${variant.sizes.length > 0 ? parseFloat(variant.sizes[0].unit_price).toFixed(2) + '$' : '0.00$'}</td>
                                                    </tr>
                                                `;
                            });
                        } else {
                            variantRowsHtml += `
                                                <tr class="variant-row"
                                                    data-sub-product-id="${subProductId}"
                                                    data-color-master-id="null"
                                                    data-inventory-type="${inventory_type}">
                                                    <td scope="col" class="table_body_text_2" colspan="6" style="text-align: center; vertical-align: middle !important; border: unset; color: #ff00006b !important;">No variants available</td>
                                                </tr>
                                            `;
                        }

                        expandableRow.innerHTML = `
                                            <td colspan="9" style="padding: unset; background-color: rgb(242, 242, 242);">
                                                <table class="table table-sm" style="width: 100%;">
                                                <thead style="background-color: #f7f7f7;">
                                                    <tr>
                                                        <th scope="col" class="table_header_text" style="text-align: center;"></th>
                                                        <th scope="col" class="table_header_text" style="text-align: center;"></th>
                                                        <th scope="col" class="table_header_text">Variants</th>
                                                        <th scope="col" class="table_header_text">Size</th>
                                                        <th scope="col" class="table_header_text">Stock</th>
                                                        <th scope="col" class="table_header_text">Prices</th>
                                                        <th scope="col" class="table_header_text" style"width: 10%;""></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    ${variantRowsHtml}
                                                </tbody>
                                                </table>
                                            </td>
                                        `;

                        // Insert expandable row after main row
                        mainRow.insertAdjacentElement('afterend', expandableRow);
                        mainRow.classList.remove('loading-stocks');

                        // Keep parent checkbox in sync after children are inserted
                        if (typeof inventorySelection !== 'undefined' && inventorySelection.setParentState) {
                            inventorySelection.setParentState(subProductId);
                            inventorySelection.updateSelectAllState && inventorySelection.updateSelectAllState();
                        }
                    } else {
                        console.error('Error loading sub-product stocks:', data.message || 'Unknown error');
                        mainRow.classList.remove('loading-stocks');
                    }
                })
                .catch(error => {
                    console.error('AJAX Error loading stocks:', error);
                    mainRow.classList.remove('loading-stocks');
                });
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Check for search parameter in URL to prefill filter
            const urlParams = new URLSearchParams(window.location.search);
            const searchParam = urlParams.get('search');
            if (searchParam) {
                $('#search_input').val(searchParam);
            }

            document.addEventListener('click', function (e) {
                const vRow = e.target.closest('.variant-row');
                if (!vRow) return;

                // Ignore click if it's on checkbox or input
                if (e.target.tagName === "INPUT" || e.target.type === "checkbox") return;

                const subProductId = vRow.getAttribute('data-sub-product-id');
                const colorMasterId = vRow.getAttribute('data-color-master-id');
                const inventoryType = vRow.getAttribute('data-inventory-type');

                if (!subProductId) {
                    console.error('Missing required data attributes');
                    return;
                }

                // If already expanded, remove extra rows
                if (vRow.classList.contains('expanded')) {
                    document.querySelectorAll('.sub-row[data-parent="' + vRow.dataset.id + '"]').forEach(r => r.remove());
                    vRow.classList.remove('expanded');
                    return;
                }

                // Remove other expanded rows in the same tbody (nested table)
                const tbody = vRow.closest('tbody');
                if (tbody) {
                    tbody.querySelectorAll('.variant-row.expanded').forEach(r => {
                        if (r !== vRow) { // Don't close the current row
                            const parentId = r.dataset.id;
                            if (parentId) {
                                // Find and remove sub-rows that belong to this variant row
                                let currentRow = r.nextElementSibling;
                                while (currentRow && currentRow.classList.contains('sub-row') && currentRow.getAttribute('data-parent') === parentId) {
                                    const nextSibling = currentRow.nextElementSibling;
                                    currentRow.remove();
                                    currentRow = nextSibling;
                                }
                            }
                            r.classList.remove('expanded');
                        }
                    });
                }

                // Mark this row as expanded and generate unique ID
                vRow.classList.add('expanded');
                vRow.dataset.id = Math.random().toString(36).substr(2, 9);

                // Check if already loading
                if (vRow.classList.contains('loading-sizes')) {
                    return;
                }

                // Load size variants
                loadSizeVariants(vRow, subProductId, colorMasterId, inventoryType);
            });

            // Load products via AJAX
            loadProducts(1);
        });

        function loadSizeVariants(variantRow, subProductId, colorMasterId, inventoryType) {
            variantRow.classList.add('loading-sizes');

            const baseUrl = '{{ url("/") }}';
            const colorParam = colorMasterId === 'null' || colorMasterId === null ? 'null' : colorMasterId;

            fetch(`${baseUrl}/inventory/api/sub-product/${subProductId}/size-variants?inventory_type=${inventoryType}&color_master_id=${colorParam}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                credentials: 'same-origin'
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success' && data.data) {
                        // Create sub-rows for each size variant
                        const parentCb = document.querySelector(`.parent_checkbox[data-sub-product-id="${subProductId}"]`);
                        const variantCb = variantRow.querySelector(`.child_checkbox[data-sub-product-id="${subProductId}"]`);
                        const defaultChildChecked = !!(
                            (variantCb && variantCb.checked) ||
                            (parentCb && parentCb.checked && !parentCb.indeterminate)
                        );

                        data.data.forEach(sizeVariant => {
                            const newRow = document.createElement('tr');
                            newRow.classList.add('sub-row');
                            newRow.setAttribute('data-parent', variantRow.dataset.id);
                            newRow.style.background = 'rgb(247, 247, 247)';
                            newRow.innerHTML = `
                                                <td scope="col" class="table_body_text_2" style="text-align: center; vertical-align: middle !important; border: unset;"></td>
                                                <td scope="col" class="table_body_text_2" style="text-align: center; vertical-align: middle !important; border: unset;">
                                                    <input type="checkbox"
                                                        class="row_checkbox child_checkbox"
                                                        data-sub-product-id="${subProductId}"
                                                        data-color-master-id="${colorParam}"
                                                        data-size-id="${sizeVariant.size_id}"
                                                        ${defaultChildChecked ? 'checked' : ''}
                                                        style="width: 16px; height: 16px; cursor: pointer;">
                                                </td>
                                                <td scope="col" class="table_body_text_2" style="padding-left: 40px;"></td>
                                                <td scope="col" class="table_body_text_2">${sizeVariant.size_name}</td>
                                                <td scope="col" class="table_body_text_2">
                                                    <span>${sizeVariant.stock_qty} in stock</span> <br>
                                                    <span style="color: #afafaf;">Last Update -</span> <span style="color: #52A8F5"> ${sizeVariant.last_update}</span>
                                                </td>
                                                <td scope="col" class="table_body_text_2">${parseFloat(sizeVariant.unit_price).toFixed(2)}$</td>
                                                <td scope="col" class="table_body_text_2 text-end pr-4">
                                                    <button type="button" class="btn btn-sm btn-secondary varient-barcode"
                                                        data-title="${(sizeVariant.product_name || '').replace(/"/g, '&quot;')}"
                                                        data-price="$${parseFloat(sizeVariant.retail_price ?? sizeVariant.unit_price ?? 0).toFixed(2)}"
                                                        data-size="${(sizeVariant.size_name && sizeVariant.size_name !== 'N/A') ? sizeVariant.size_name.replace(/"/g, '&quot;') : ''}"
                                                        data-color="${(sizeVariant.color_name || '').replace(/"/g, '&quot;')}"
                                                        data-code="${sizeVariant.barcode || ''}">
                                                        <i class="fas fa-barcode" style="margin-right: 5px;" aria-hidden="true"></i> Barcode
                                                    </button>
                                                </td>
                                            `;
                            variantRow.insertAdjacentElement('afterend', newRow);
                        });
                        variantRow.classList.remove('loading-sizes');

                        // Keep parent checkbox in sync after size rows are inserted
                        if (typeof inventorySelection !== 'undefined' && inventorySelection.setParentState) {
                            inventorySelection.setParentState(subProductId);
                            inventorySelection.updateSelectAllState && inventorySelection.updateSelectAllState();
                        }
                    } else {
                        console.error('Error loading size variants:', data.message || 'Unknown error');
                        variantRow.classList.remove('loading-sizes');
                    }
                })
                .catch(error => {
                    console.error('AJAX Error loading size variants:', error);
                    variantRow.classList.remove('loading-sizes');
                });
        }

        let currentPage = 1;
        let paginationData = null;

        function loadProducts(page = 1) {
            currentPage = page;
            const tbody = document.getElementById('pending_orders');
            // const filter = document.querySelector('.filter_tab.active_tab')?.dataset.filter || 'all';
            const search = $('#search_input').val();
            const inventory_type = $('#inventory_type').val();
            const stock_filter = $('#stock_filter').val() || 'in_stock';
            const perPage = 10; // You can make this configurable

            // Remove all dynamically added rows (keep hardcoded rows)
            const allRows = Array.from(tbody.querySelectorAll('tr'));
            allRows.forEach(row => {
                if (!row.hasAttribute('data-is-hardcoded')) {
                    row.remove();
                }
            });

            // Show loading state (optional)
            // You can add a loading indicator here if needed

            fetch(`{{ route('inventory.api.products') }}?search=${encodeURIComponent(search)}&inventory_type=${inventory_type}&stock_filter=${stock_filter}&page=${page}&per_page=${perPage}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                credentials: 'same-origin'
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success' && data.data) {
                        // Store pagination data
                        paginationData = data.pagination || null;

                        // Update pagination controls
                        updatePaginationControls();

                        // Append new products
                        data.data.forEach(product => {
                            const mainRow = document.createElement('tr');
                            mainRow.style.borderBottom = '1px solid #DEDEDE';
                            mainRow.classList.add('main-row');
                            mainRow.setAttribute('data-product-id', product.id);

                            const inventoryText = product.inventory.includes('variants')
                                ? `<span>${product.inventory}</span> <br><span style="color: #afafaf;">Last Update -</span> <span style="color: #52A8F5"> ${product.last_update}</span>`
                                : product.inventory_simple;

                            // Build sales channels pills
                            let salesChannelsHtml = '';
                            if (product.sales_channels && Array.isArray(product.sales_channels) && product.sales_channels.length > 0) {
                                product.sales_channels.forEach(channel => {
                                    salesChannelsHtml += `<span class="sales_channel_pill" data-sub-product-id="${product.id}" data-channel-id="${channel.id}">${channel.name}</span>`;
                                });
                            } else {
                                salesChannelsHtml = `<span class="sales_channel_pill empty" data-sub-product-id="${product.id}">+ Add Channel</span>`;
                            }

                            mainRow.innerHTML = `
                                                <td scope="col" class="table_body_text_2" style="text-align: center; vertical-align: middle !important;">
                                                    <i class="fas fa-chevron-right expand-icon"></i>
                                                </td>
                                                <td scope="col" style="text-align: center; vertical-align: middle !important;">
                                                    <input type="checkbox"
                                                        class="row_checkbox parent_checkbox"
                                                        data-sub-product-id="${product.id}"
                                                        data-color-master-id=""
                                                        data-size-id=""
                                                        style="width: 16px; height: 16px; cursor: pointer;">
                                                </td>
                                                <td scope="col" class="table_body_text_2">
                                                    <img class="inventory-product-image" alt="Product image"
                                                    style="object-fit: cover; border-radius: 8px;width: 40px; height: 40px;">
                                                </td>
                                                <td scope="col" class="table_body_text_2" style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                                    ${product.product_name} (${product.product_no})
                                                </td>
                                                <td scope="col" class="table_body_text_2">${inventoryText}</td>
                                                <td scope="col" class="table_body_text_2" style="text-align: right; padding: 8px;">
                                                    <div class="sales-channels-container" data-sub-product-id="${product.id}">
                                                        ${salesChannelsHtml}
                                                    </div>
                                                </td>
                                                <td scope="col" class="table_body_text_2">${product.category}</td>
                                                <td scope="col" class="table_body_text_2">${product.vendor}</td>
                                                <td scope="col" class="table_body_text_2 text-center">
                                                    <button type="button" class="btn btn-sm btn-secondary product-barcode"
                                                        data-title="${(product.product_name || '').replace(/"/g, '&quot;')}"
                                                        data-price="$${parseFloat(product.price ?? 0).toFixed(2)}"
                                                        data-code="${product.barcode || ''}">
                                                        <i class="fas fa-barcode" style="margin-right: 5px;" aria-hidden="true"></i> Barcode
                                                    </button>
                                                </td>
                                            `;

                            const image = mainRow.querySelector('.inventory-product-image');
                            const candidates = [...new Set([
                                product.image,
                                ...(Array.isArray(product.image_candidates) ? product.image_candidates : []),
                                product.default_image
                            ].filter(Boolean))];
                            let imageIndex = 0;
                            if (image && candidates.length) {
                                image.addEventListener('error', () => {
                                    imageIndex++;
                                    if (imageIndex < candidates.length) image.src = candidates[imageIndex];
                                });
                                image.src = candidates[0];
                            }


                            // Create expandable row for variants
                            // const expandableRow = document.createElement('tr');
                            // expandableRow.classList.add('expandable-row');
                            // expandableRow.style.display = 'none';
                            // expandableRow.style.backgroundColor = '#fafafa';
                            // expandableRow.innerHTML = `
                            //     <td colspan="10" style="padding: unset; background-color: rgb(242, 242, 242);">
                            //         <table class="table table-sm" style="width: 100%;">
                            //         <thead style="background-color: #f7f7f7;">
                            //             <tr>
                            //                 <th scope="col" class="table_header_text" style="text-align: center;"></th>
                            //                 <th scope="col" class="table_header_text"></th>
                            //                 <th scope="col" class="table_header_text">Variants</th>
                            //                 <th scope="col" class="table_header_text">Size</th>
                            //                 <th scope="col" class="table_header_text">stock</th>
                            //                 <th scope="col" class="table_header_text">Prices</th>
                            //                 <th scope="col" class="table_header_text">Discount</th>
                            //                 <th scope="col" class="table_header_text"></th>
                            //                 <th scope="col" class="table_header_text"></th>
                            //                 <th scope="col" class="table_header_text"></th>
                            //             </tr>
                            //         </thead>
                            //         <tbody>
                            //             <tr class="variant-row">
                            //                 <td scope="col" class="table_body_text_2" style="text-align: center; vertical-align: middle !important; border: unset;"></td>
                            //                 <td scope="col" class="table_body_text_2"></td>
                            //                 <td scope="col" class="table_body_text_2" style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                            //                     <span class="color_card"></span>Blue
                            //                 </td>
                            //                 <td scope="col" class="table_body_text_2"></td>
                            //                 <td scope="col" class="table_body_text_2">
                            //                     <span>73 in stock for 5 variants</span> <br>
                            //                     <span style="color: #afafaf;">Last Update -</span> <span style="color: #52A8F5"> ${product.last_update}</span>
                            //                 </td>
                            //                 <td scope="col" class="table_body_text_2">68.00$</td>
                            //                 <td scope="col" class="table_body_text_2">0</td>
                            //                 <td scope="col" class="table_body_text_2"></td>
                            //                 <td scope="col" class="table_body_text_2"></td>
                            //                 <td scope="col" class="table_body_text_2"><i class="fa-regular fas fa-eye"></i></td>
                            //             </tr>
                            //         </tbody>
                            //         </table>
                            //     </td>
                            // `;

                            // // Append main row and expandable row to tbody
                            tbody.appendChild(mainRow);
                            // tbody.appendChild(expandableRow);
                        });

                        // Reset global checkbox state on page load/change
                        if (typeof inventorySelection !== 'undefined' && inventorySelection.updateSelectAllState) {
                            inventorySelection.updateSelectAllState();
                        }
                    } else {
                        console.error('Error loading products:', data.message || 'Unknown error');
                    }
                })
                .catch(error => {
                    console.error('AJAX Error:', error);
                });
        }

        function updatePaginationControls() {
            if (!paginationData) {
                document.getElementById('pagination_container').style.display = 'none';
                return;
            }

            document.getElementById('pagination_container').style.display = 'flex';

            // Update pagination info
            const infoText = `Showing ${paginationData.from || 0} to ${paginationData.to || 0} of ${paginationData.total || 0} entries`;
            document.getElementById('pagination_info').textContent = infoText;

            // Update Previous/Next buttons
            const prevBtn = document.getElementById('pagination_prev');
            const nextBtn = document.getElementById('pagination_next');

            prevBtn.disabled = paginationData.current_page === 1;
            nextBtn.disabled = !paginationData.has_more_pages;

            // Update page numbers
            const pagesContainer = document.getElementById('pagination_pages');
            pagesContainer.innerHTML = '';

            const currentPage = paginationData.current_page;
            const lastPage = paginationData.last_page;
            const maxPagesToShow = 5; // Show max 5 page numbers

            let startPage = Math.max(1, currentPage - Math.floor(maxPagesToShow / 2));
            let endPage = Math.min(lastPage, startPage + maxPagesToShow - 1);

            if (endPage - startPage < maxPagesToShow - 1) {
                startPage = Math.max(1, endPage - maxPagesToShow + 1);
            }

            // Add first page if not in range
            if (startPage > 1) {
                const firstBtn = document.createElement('button');
                firstBtn.className = 'gray_button';
                firstBtn.style.padding = '5px 12px';
                firstBtn.style.cursor = 'pointer';
                firstBtn.textContent = '1';
                firstBtn.onclick = () => loadProducts(1);
                pagesContainer.appendChild(firstBtn);

                if (startPage > 2) {
                    const ellipsis = document.createElement('span');
                    ellipsis.textContent = '...';
                    ellipsis.style.padding = '0 5px';
                    pagesContainer.appendChild(ellipsis);
                }
            }

            // Add page numbers
            for (let i = startPage; i <= endPage; i++) {
                const pageBtn = document.createElement('button');
                if (i === currentPage) {
                    pageBtn.className = 'green_button';
                    pageBtn.style.padding = '1px 10px';
                    pageBtn.style.cursor = 'default';
                } else {
                    pageBtn.className = 'gray_button';
                    pageBtn.style.padding = '5px 12px';
                    pageBtn.style.cursor = 'pointer';
                }
                pageBtn.textContent = i;
                pageBtn.onclick = () => loadProducts(i);
                pagesContainer.appendChild(pageBtn);
            }

            // Add last page if not in range
            if (endPage < lastPage) {
                if (endPage < lastPage - 1) {
                    const ellipsis = document.createElement('span');
                    ellipsis.textContent = '...';
                    ellipsis.style.padding = '0 5px';
                    pagesContainer.appendChild(ellipsis);
                }

                const lastBtn = document.createElement('button');
                lastBtn.className = 'gray_button';
                lastBtn.style.padding = '5px 12px';
                lastBtn.style.cursor = 'pointer';
                lastBtn.textContent = lastPage;
                lastBtn.onclick = () => loadProducts(lastPage);
                pagesContainer.appendChild(lastBtn);
            }
        }

        // Pagination button event listeners
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('pagination_prev').addEventListener('click', function () {
                if (paginationData && paginationData.current_page > 1) {
                    loadProducts(paginationData.current_page - 1);
                }
            });

            document.getElementById('pagination_next').addEventListener('click', function () {
                if (paginationData && paginationData.has_more_pages) {
                    loadProducts(paginationData.current_page + 1);
                }
            });
        });

        // Sales Channel Pills Click Handler
        document.addEventListener('click', function (e) {
            const pill = e.target.closest('.sales_channel_pill');
            if (!pill) return;

            e.stopPropagation(); // Prevent row expansion when clicking on pill

            const subProductId = pill.getAttribute('data-sub-product-id');
            if (!subProductId) return;

            $(".main-loading").fadeIn();
            openSalesChannelModal(subProductId);
        });

        const salesChannelModal = new bootstrap.Modal(document.getElementById('salesChannelModal'));

        function openSalesChannelModal(subProductId) {
            document.getElementById('modal_sub_product_id').value = subProductId;

            // Load current sales channels and all available channels
            const baseUrl = '{{ url("/") }}';

            Promise.all([
                fetch(`${baseUrl}/inventory/api/sub-product/${subProductId}/sales-channels`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin'
                }).then(res => res.json()),
                fetch(`${baseUrl}/inventory/api/sales-channels`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin'
                }).then(res => res.json())
            ])
                .then(([currentChannelsData, allChannelsData]) => {
                    if (currentChannelsData.status === 'success' && allChannelsData.status === 'success') {
                        const currentChannelIds = currentChannelsData.data.map(c => c.id);
                        const checkboxesContainer = document.getElementById('sales_channels_checkboxes');
                        checkboxesContainer.innerHTML = '';

                        allChannelsData.data.forEach(channel => {
                            const isChecked = currentChannelIds.includes(channel.id);
                            const checkboxDiv = document.createElement('div');
                            checkboxDiv.className = 'form-check mb-2';
                            checkboxDiv.innerHTML = `
                                                <input class="form-check-input" type="checkbox" value="${channel.id}" id="channel_${channel.id}" ${isChecked ? 'checked' : ''}>
                                                <label class="form-check-label" for="channel_${channel.id}">
                                                    ${channel.name}
                                                </label>
                                            `;
                            checkboxesContainer.appendChild(checkboxDiv);
                        });

                        salesChannelModal.show();
                        $(".main-loading").fadeOut();
                    } else {
                        alert('Error loading sales channels');
                    }
                })
                .catch(error => {
                    console.error('Error loading sales channels:', error);
                    alert('Error loading sales channels');
                });
        }

        // Save Sales Channels
        document.getElementById('save_sales_channels').addEventListener('click', function () {
            const subProductId = document.getElementById('modal_sub_product_id').value;
            const checkboxes = document.querySelectorAll('#sales_channels_checkboxes input[type="checkbox"]:checked');
            const selectedChannelIds = Array.from(checkboxes).map(cb => parseInt(cb.value));

            const baseUrl = '{{ url("/") }}';
            fetch(`${baseUrl}/inventory/api/sub-product/${subProductId}/sales-channels`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    sales_channel_ids: selectedChannelIds
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Update the sales channels display in the row
                        updateSalesChannelsDisplay(subProductId, data.data);

                        // Close modal
                        salesChannelModal.hide();
                    } else {
                        alert('Error updating sales channels: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error updating sales channels:', error);
                    let errMsg = 'Error updating sales channels';
                    if (error && error.message) {
                        errMsg += ': ' + error.message;
                    } else if (typeof error === 'string') {
                        errMsg += ': ' + error;
                    }
                    alert(errMsg);
                });
        });

        function updateSalesChannelsDisplay(subProductId, salesChannels) {
            const container = document.querySelector(`.sales-channels-container[data-sub-product-id="${subProductId}"]`);
            if (!container) return;

            let salesChannelsHtml = '';
            if (salesChannels && salesChannels.length > 0) {
                salesChannels.forEach(channel => {
                    salesChannelsHtml += `<span class="sales_channel_pill" data-sub-product-id="${subProductId}" data-channel-id="${channel.id}">${channel.name}</span>`;
                });
            } else {
                salesChannelsHtml = `<span class="sales_channel_pill empty" data-sub-product-id="${subProductId}">+ Add Channel</span>`;
            }

            container.innerHTML = salesChannelsHtml;
        }

        // Barcode Modal & Printing Logic
        const barcodeModal = new bootstrap.Modal(document.getElementById('barcodeModal'));
        let currentBarcodeData = null;

        document.getElementById('barcodeModalCloseBtn')?.addEventListener('click', function () {
            barcodeModal.hide();
        });
        document.getElementById('barcodeModalCancelBtn')?.addEventListener('click', function () {
            barcodeModal.hide();
        });

        // Delegate clicks on .product-barcode and .varient-barcode
        document.addEventListener('click', function (e) {
            const productBarcodeBtn = e.target.closest('.product-barcode');
            const variantBarcodeBtn = e.target.closest('.varient-barcode');

            if (!productBarcodeBtn && !variantBarcodeBtn) return;

            e.stopPropagation();

            if (productBarcodeBtn) {
                const title = productBarcodeBtn.getAttribute('data-title') || '';
                const price = productBarcodeBtn.getAttribute('data-price') || '$0.00';
                const code = productBarcodeBtn.getAttribute('data-code') || '';

                currentBarcodeData = {
                    title: title,
                    price: price,
                    size: null,
                    color: null,
                    code: code
                };

                document.getElementById('barcodeModalLabel').textContent = 'Product Barcode (Product Only Label)';
            } else if (variantBarcodeBtn) {
                const title = variantBarcodeBtn.getAttribute('data-title') || '';
                const price = variantBarcodeBtn.getAttribute('data-price') || '$0.00';
                const size = variantBarcodeBtn.getAttribute('data-size') || null;
                const color = variantBarcodeBtn.getAttribute('data-color') || null;
                const code = variantBarcodeBtn.getAttribute('data-code') || '';

                currentBarcodeData = {
                    title: title,
                    price: price,
                    size: size,
                    color: color,
                    code: code
                };

                document.getElementById('barcodeModalLabel').textContent = 'Variant Barcode';
            }

            document.getElementById('modal_barcode_qty').value = 1;
            updateBarcodeModalPreview(
                currentBarcodeData.title,
                currentBarcodeData.price,
                currentBarcodeData.size,
                currentBarcodeData.color,
                currentBarcodeData.code
            );
            barcodeModal.show();
        });

        function updateBarcodeModalPreview(title, price, size, color, code) {
            $('#modal_prev_title').text(title);
            $('#modal_prev_price').text(price);
            $('#modal_scanned_code').text(code);

            if (size && size !== 'null') {
                $('#modal_prev_size').text(size).show();
                if (color && color !== 'null' && color !== 'Common') {
                    $('#modal_prev_divider').show();
                } else {
                    $('#modal_prev_divider').hide();
                }
            } else {
                $('#modal_prev_size').hide();
                $('#modal_prev_divider').hide();
            }

            if (color && color !== 'null' && color !== 'Common') {
                $('#modal_prev_color_box').text(color).show();
            } else {
                $('#modal_prev_color_box').hide();
            }

            try {
                JsBarcode("#modal_preview_barcode_svg", code, {
                    format: "CODE128",
                    width: 4.5,
                    height: 160,
                    fontSize: 52,
                    displayValue: true,
                    margin: 0
                });
            } catch (err) {
                console.error("JsBarcode generation failed:", err);
            }
        }

        // Print button inside modal
        document.getElementById('modal_print_barcode_btn')?.addEventListener('click', function () {
            if (!currentBarcodeData || !currentBarcodeData.code) return;

            let qty = parseInt(document.getElementById('modal_barcode_qty').value || '1', 10);
            if (isNaN(qty) || qty <= 0) {
                qty = 1;
                document.getElementById('modal_barcode_qty').value = 1;
            }

            const labels = [{
                title: currentBarcodeData.title,
                price: currentBarcodeData.price,
                size: currentBarcodeData.size,
                color: currentBarcodeData.color,
                code: currentBarcodeData.code,
                qty: qty
            }];

            executePrintJob(labels);
        });

        // Dynamically build and launch printing dialog (matches route('barcodes.variants'))
        function executePrintJob(labels) {
            const printArea = $('#print-area');
            printArea.empty();

            // Expand all labels based on quantity
            let flattenedLabels = [];
            labels.forEach(lbl => {
                for (let i = 0; i < lbl.qty; i++) {
                    flattenedLabels.push(lbl);
                }
            });

            if (flattenedLabels.length === 0) return;

            // Output single labels for single-column label roll (51mm x 25mm)
            flattenedLabels.forEach(lbl => {
                const page = $('<div></div>').addClass('print-page');
                const labelElement = buildLabelHtml(lbl);
                page.append(labelElement);
                printArea.append(page);
            });

            // Generate SVG Barcodes dynamically inside the print container
            printArea.find('.label-barcode-svg').each(function () {
                const code = $(this).data('code');
                try {
                    JsBarcode(this, code, {
                        format: "CODE128",
                        width: 1.37,
                        height: 33,
                        fontSize: 12,
                        displayValue: true,
                        margin: 0
                    });
                } catch (e) {
                    console.error("Printing barcode error:", e);
                }
            });

            // Trigger popup window print to match reference code dimensions/methods
            setTimeout(function () {
                const divContents = printArea.html();
                const popup = window.open("", "_blank", "width=1000,height=auto");

                let stylesHtml = '';
                $('style').each(function () {
                    stylesHtml += this.outerHTML;
                });

                stylesHtml += `
                    <style>
                        @page {
                            size: 51mm 25mm !important;
                            margin: 0 !important;
                        }
                    </style>
                `;

                popup.document.write("<html><head><title>Print Barcodes</title>");
                popup.document.write(stylesHtml);
                popup.document.write("</head><body>");
                popup.document.write('<div id="print-area" style="display: block !important;">' + divContents + '</div>');
                popup.document.write("</body></html>");
                popup.document.close();

                popup.focus();
                setTimeout(function () {
                    popup.print();
                    popup.close();
                }, 250);
            }, 100);
        }

        function buildLabelHtml(lbl) {
            const sizeStr = lbl.size ? `${lbl.size}  / ` : '';
            const colorHtml = (lbl.color && lbl.color !== 'Common')
                ? `<span class="label-color-box">${lbl.color}</span>`
                : '';

            const labelDiv = $('<div></div>').addClass('print-label');
            labelDiv.html(`
                <div class="label-title">${lbl.title}</div>
                <div class="label-details">
                    <span>${sizeStr}</span>
                    ${colorHtml}
                </div>
                <div class="label-price">${lbl.price}</div>
                <div class="label-barcode-container">
                    <svg class="label-barcode-svg" data-code="${lbl.code}"></svg>
                </div>
            `);
            return labelDiv;
        }

    </script>


@endsection
