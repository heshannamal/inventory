@extends('layouts.app')

@section('content')
    <!-- Include JsBarcode library -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <style>
        /* ===== Inventory page  ===== */
        .inv-card { background: #fff; border-radius: 6px; padding: 12px 16px; }

        /* Filter chips */
        .op-chip {
            --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
            display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
            background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px;
            font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
        }
        .op-chip:focus-within { border-color: #47D6B6; }
        .op-chip select { appearance: none; border: 0; outline: 0; max-width: 170px; padding: 0 14px 0 0; font-size: 13px; color: #333F48; cursor: pointer; background: var(--chev) right center / 9px no-repeat; }

        /* Search */
        .op-search { position: relative; width: 320px; max-width: 100%; }
        .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
        .op-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
        .op-search input:focus { border-bottom-color: #47D6B6; }

        /* Buttons used on this page and in its popups */
        .green_button, .gray_button { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 7px 14px; border-radius: 4px; font-size: 14px; font-weight: 600; text-transform: uppercase; white-space: nowrap; cursor: pointer; }
        .green_button { background: #47D6B6; border: 1px solid #47D6B6; color: #fff; box-shadow: 0 3px 10px #196F6F29; }
        .green_button:hover { background: #3cc3a5; }
        .gray_button { background: #B3B3B3; border: 1px solid #B3B3B3; color: #fff; }
        .gray_button:hover { background: #a1a1a1; }
        #transferItemsModalFooterCloseBtn { color: gray; background-color: rgb(245, 245, 245) !important; border: .1px solid rgb(201, 201, 201); padding: 5px 13px; border-radius: 5px; }

        /* Tables */
        #recent_pending_table { min-width: 1000px; margin: 0; }
        .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0 !important; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
        .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 9px 10px !important; border: 0 !important; vertical-align: middle !important; background-color: unset !important; }
        .table_body_text { border: unset !important; vertical-align: middle; }
        #pending_orders > tr.main-row { border-bottom: 1px solid #ECEDEE; }
        .inv-check { width: 44px; text-align: center; }
        .row_checkbox, #select_all { width: 16px; height: 16px; cursor: pointer; accent-color: #47D6B6; }

        .main-row, .variant-row { cursor: pointer; }
        .inv-product { display: flex; align-items: center; gap: 10px; font-weight: 600; }
        .inv-product img { width: 28px; height: 28px; object-fit: cover; border-radius: 4px; }
        .inv-sub { display: block; font-size: 12px; color: #8A9198; }
        .expand-icon { display: inline-block; width: 12px; color: #14191D; transition: transform .3s; }
        .expanded .expand-icon { transform: rotate(90deg); }
        .color_card { display: inline-block; width: 22px; height: 14px; margin-right: 8px; border-radius: 2px; border: 1px solid rgba(0, 0, 0, .15); background-color: #ccc; vertical-align: middle; }

        /* Barcode button: icon only (same button and data as before) */
        .product-barcode, .varient-barcode { background: none !important; border: 0 !important; box-shadow: none !important; padding: 2px 6px !important; color: #8A9198 !important; font-size: 16px; }
        .product-barcode:hover, .varient-barcode:hover { color: #14191D !important; }
        .product-barcode .inv-btn-text, .varient-barcode .inv-btn-text { display: none; }

        /* Expanded colour / size rows */
        .expandable-row > td { padding: 0 !important; background: #fff !important; }
        .inv-nested { width: 100%; margin: 0; }
        /* Bootstrap 5.1 draws a thick 2px line between a table's header and body — remove it */
        #recent_pending_table > :not(:first-child),
        .inv-nested > :not(:first-child) { border-top: 0 !important; }
        .inv-nested > thead > tr > th { border-bottom: 0 !important; }
        .inv-nested th.inv-check, .inv-nested td.inv-check { background: #fff !important; }
        .inv-nested .variant-row > td:not(.inv-check) { background: #E6E6E6 !important; border-bottom: 1px solid #D9D9D9 !important; }
        .inv-nested .sub-row > td:not(.inv-check) { background: #F4F4F4 !important; border-bottom: 1px solid #E6E6E6 !important; }
        .inv-nested .sub-row > td.inv-check, .inv-nested .variant-row > td.inv-check { border-bottom: 1px solid #ECEDEE !important; }

        /* Sales channel pills (click to edit channels) */
        .sales_channel_pill { display: inline-block; margin: 2px 6px 2px 0; color: #14191D; font-size: 14px; text-decoration: underline; cursor: pointer; }
        .sales_channel_pill:hover { color: #2fb698; }
        .sales_channel_pill.empty { color: #8A9198; text-decoration: none; padding: 2px 10px; border: 1px dashed #D6D8DA; border-radius: 20px; font-size: 12px; }
        .sales_channel_pill.empty:hover { border-color: #47D6B6; color: #2fb698; }

        /* Pagination (buttons are made by updatePaginationControls) */
        #pagination_container { padding: 14px 0 2px; }
        #pagination_info { font-size: 13px; color: #8A9198; }
        #pagination_container button { min-width: 30px; height: 30px; padding: 0 8px !important; background: none !important; border: 1px solid transparent !important; border-radius: 2px; box-shadow: none !important; color: #8A9198 !important; font-size: 13px; font-weight: 400; text-transform: none; }
        #pagination_container button.green_button { background: #F4F5F6 !important; border-color: #D6D8DA !important; color: #14191D !important; }
        #pagination_container button:disabled { opacity: .4; cursor: default; }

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
            font-weight: 600;
            text-align: center;
            color: #000;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mockup_price {
            font-size: 14px;
            font-weight: 600;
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

    <div class="inv-card">
        {{-- ===== Toolbar ===== --}}
        <div class="row g-2 align-items-center pb-3">
            <div class="col-12 col-lg-5 d-flex gap-2 op-filters">
                @if ($canSelectInventoryType)
                    <label class="op-chip" for="inventory_type">
                        Inventory Type |
                        <select name="inventory_type" id="inventory_type">
                            <option value="">{{ $canManageAllInventory ? 'All Inventory' : 'All My Inventories' }}</option>
                            @foreach ($inventoryTypes as $inventoryType)
                                <option value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </label>
                @else
                    <input type="hidden" name="inventory_type" id="inventory_type"
                        value="{{ $singleInventoryType->id ?? '' }}"
                        data-name="{{ $singleInventoryType->name ?? '' }}">
                @endif
                <label class="op-chip" for="stock_filter">
                    Stock Filter |
                    <select name="stock_filter" id="stock_filter">
                        <option value="all">All Products</option>
                        <option value="in_stock" selected>Stock Products</option>
                        <option value="out_of_stock">No Stock Products</option>
                    </select>
                </label>
            </div>

            <div class="col-12 col-lg-3 d-flex justify-content-center">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="search_input" placeholder="Item Search" autocomplete="off">
                </div>
            </div>

            <div class="col-12 col-lg-4 d-flex justify-content-end">
                <button class="green_button" id="transfer_items_btn" type="button">
                    <i class="fa fa-rotate"></i> Transfer Item
                </button>
            </div>
        </div>

        {{-- ===== Table (rows are added by loadProducts) ===== --}}
        <div class="recent_order overflow-auto">
            <table class="table" id="recent_pending_table">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text inv-check">
                            <input type="checkbox" id="select_all">
                        </th>
                        <th scope="col" class="table_header_text">Product</th>
                        <th scope="col" class="table_header_text">Product ID</th>
                        <th scope="col" class="table_header_text">Inventory</th>
                        <th scope="col" class="table_header_text">Sales Channel</th>
                        <th scope="col" class="table_header_text">Category</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text text-center" style="width: 80px;">Action</th>
                    </tr>
                </thead>
                <tbody id="pending_orders"></tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div id="pagination_container" class="d-flex justify-content-between align-items-center">
            <span id="pagination_info">Showing 0 to 0 of 0 entries</span>
            <div class="d-flex gap-1 align-items-center">
                <button id="pagination_prev" class="gray_button2 page-link" disabled><i class="fa fa-chevron-left"></i></button>
                <div id="pagination_pages" class="d-flex gap-1"></div>
                <button id="pagination_next" class="gray_button2 page-link" disabled><i class="fa fa-chevron-right"></i></button>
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
            children(rowKey) {
                return Array.from(document.querySelectorAll(`.child_checkbox[data-row-key="${rowKey}"]`));
            },
            setParentState(rowKey) {
                const parentCb = document.querySelector(`.parent_checkbox[data-row-key="${rowKey}"]`);
                if (!parentCb) return;
                const children = this.children(rowKey).filter(cb => cb.dataset.selectionLevel === 'color');
                if (!children.length) return;
                parentCb.checked = children.every(cb => cb.checked && !cb.indeterminate);
                parentCb.indeterminate = !parentCb.checked && children.some(cb => cb.checked || cb.indeterminate);
            },
            setChildrenState(rowKey, checked) {
                this.children(rowKey).forEach(cb => { cb.checked = checked; cb.indeterminate = false; });
            },
            updateColorState(cb) {
                const siblings = this.children(cb.dataset.rowKey).filter(child => child.dataset.colorMasterId === cb.dataset.colorMasterId);
                const color = siblings.find(child => child.dataset.selectionLevel === 'color');
                const sizes = siblings.filter(child => child.dataset.selectionLevel === 'size');
                if (!color) return;
                if (cb.dataset.selectionLevel === 'color') {
                    color.indeterminate = false;
                    sizes.forEach(size => { size.checked = cb.checked; });
                } else if (sizes.length) {
                    color.checked = sizes.every(size => size.checked);
                    color.indeterminate = !color.checked && sizes.some(size => size.checked);
                }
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
                cb.indeterminate = false;
            });
            this.indeterminate = false;
        });

        // Checkbox parenting logic (works with dynamically inserted rows)
        document.getElementById('pending_orders').addEventListener('change', function (e) {
            const cb = e.target;
            if (!(cb instanceof HTMLInputElement) || cb.type !== 'checkbox') return;
            if (!cb.classList.contains('row_checkbox')) return;

            const rowKey = cb.dataset.rowKey;
            if (!rowKey) return;
            if (cb.classList.contains('parent_checkbox')) {
                inventorySelection.setChildrenState(rowKey, cb.checked);
                cb.indeterminate = false;
            } else if (cb.classList.contains('child_checkbox')) {
                inventorySelection.updateColorState(cb);
                inventorySelection.setParentState(rowKey);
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
                const inventoryTypeId = parseInt(cb.dataset.inventoryType, 10);
                if (!inventoryTypeId) return;

                selections.push({
                    sub_product_id: parseInt(subProductId, 10),
                    inventory_type_id: inventoryTypeId,
                    selection_level: cb.dataset.selectionLevel,
                    color_master_id: (colorMasterId === null || colorMasterId === '' || colorMasterId === 'null') ? null : parseInt(colorMasterId, 10),
                    size_id: (sizeId === null || sizeId === '' || sizeId === 'null') ? null : parseInt(sizeId, 10),
                });
            });

            // de-dup exact triples
            const seen = new Set();
            return selections.filter(s => {
                const key = `${s.inventory_type_id}|${s.sub_product_id}|${s.selection_level}|${s.color_master_id ?? 'null'}|${s.size_id ?? 'null'}`;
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

            const sourceIds = [...new Set(selections.map(selection => selection.inventory_type_id))];
            if (sourceIds.length !== 1) {
                const message = 'Please select items from one source inventory per transfer.';
                setTransferMessage('error', message);
                Swal.fire({title: 'Error!', text: message, icon: 'error', confirmButtonColor: '#47D6B6'});
                renderTransferItems([]);
                return false;
            }
            const fromInventoryTypeId = sourceIds[0];
            const sourceRow = document.querySelector(`.main-row[data-inventory-type="${fromInventoryTypeId}"]`);
            const fromInventoryTypeName = sourceRow?.dataset.inventoryName || '';
            document.getElementById('transfer_from_inventory_type_id').value = fromInventoryTypeId;
            document.getElementById('transfer_from_inventory_type_name').value = fromInventoryTypeName;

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
            const inventory_type = mainRow.dataset.inventoryType;
            const rowKey = mainRow.dataset.rowKey;

            if (!subProductId || !inventory_type || !rowKey) {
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
                        expandableRow.setAttribute('data-product-id', subProductId);
                        expandableRow.dataset.rowKey = rowKey;

                        // Build variant rows HTML
                        let variantRowsHtml = '';
                        const parentCb = document.querySelector(`.parent_checkbox[data-row-key="${rowKey}"]`);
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
                                                        data-row-key="${rowKey}"
                                                        data-color-master-id="${variant.color_id === null ? 'null' : variant.color_id}"
                                                        data-inventory-type="${inventory_type}">
                                                        <td scope="col" class="table_body_text_2 inv-check">
                                                            <input type="checkbox"
                                                                class="row_checkbox child_checkbox"
                                                                data-sub-product-id="${subProductId}"
                                                                data-row-key="${rowKey}"
                                                                data-inventory-type="${inventory_type}"
                                                                data-selection-level="color"
                                                                data-color-master-id="${variant.color_id === null ? 'null' : variant.color_id}"
                                                                data-size-id=""
                                                                ${defaultChildChecked ? 'checked' : ''}>
                                                        </td>
                                                        <td scope="col" class="table_body_text_2">
                                                            <i class="fas fa-chevron-right expand-icon me-2"></i>${colorDisplay}
                                                        </td>
                                                        <td scope="col" class="table_body_text_2"></td>
                                                        <td scope="col" class="table_body_text_2">
                                                            <span>${variant.total_stock} in stock for ${variant.size_count} variants</span>
                                                            <span class="inv-sub">Last Update - ${variant.last_update}</span>
                                                        </td>
                                                        <td scope="col" class="table_body_text_2 text-end">${variant.sizes.length > 0 ? parseFloat(variant.sizes[0].unit_price).toFixed(2) : '0.00'}</td>
                                                        <td scope="col" class="table_body_text_2"></td>
                                                    </tr>
                                                `;
                            });
                        } else {
                            variantRowsHtml += `
                                                <tr class="variant-row"
                                                    data-sub-product-id="${subProductId}"
                                                    data-row-key="${rowKey}"
                                                    data-color-master-id="null"
                                                    data-inventory-type="${inventory_type}">
                                                    <td scope="col" class="table_body_text_2" colspan="6" style="text-align: center; vertical-align: middle !important; border: unset; color: #ff00006b !important;">No variants available</td>
                                                </tr>
                                            `;
                        }

                        expandableRow.innerHTML = `
                                            <td colspan="8">
                                                <table class="table inv-nested">
                                                <thead>
                                                    <tr>
                                                        <th scope="col" class="table_header_text inv-check"></th>
                                                        <th scope="col" class="table_header_text">Variants</th>
                                                        <th scope="col" class="table_header_text">Size</th>
                                                        <th scope="col" class="table_header_text">Stock</th>
                                                        <th scope="col" class="table_header_text text-end">Prices ($)</th>
                                                        <th scope="col" class="table_header_text text-center" style="width: 80px;">Action</th>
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
                            inventorySelection.setParentState(rowKey);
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

                if (vRow.classList.contains('loading-sizes')) return;
                if (vRow.classList.contains('expanded')) {
                    document.querySelectorAll('.sub-row[data-parent="' + vRow.dataset.id + '"]').forEach(r => { r.style.display = 'none'; });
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
                                    currentRow.style.display = 'none';
                                    currentRow = nextSibling;
                                }
                            }
                            r.classList.remove('expanded');
                        }
                    });
                }

                // Mark this row as expanded and generate unique ID
                vRow.classList.add('expanded');
                if (vRow.dataset.id && vRow.dataset.sizesLoaded === 'true') {
                    document.querySelectorAll('.sub-row[data-parent="' + vRow.dataset.id + '"]').forEach(r => { r.style.display = 'table-row'; });
                    return;
                }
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
            const rowKey = variantRow.dataset.rowKey;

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
                        const parentCb = document.querySelector(`.parent_checkbox[data-row-key="${rowKey}"]`);
                        const variantCb = variantRow.querySelector(`.child_checkbox[data-sub-product-id="${subProductId}"]`);
                        const defaultChildChecked = !!(
                            (variantCb && variantCb.checked) ||
                            (parentCb && parentCb.checked && !parentCb.indeterminate)
                        );

                        data.data.forEach(sizeVariant => {
                            const newRow = document.createElement('tr');
                            newRow.classList.add('sub-row');
                            newRow.setAttribute('data-parent', variantRow.dataset.id);
                            if (!variantRow.classList.contains('expanded')) newRow.style.display = 'none';
                            newRow.innerHTML = `
                                                <td scope="col" class="table_body_text_2 inv-check">
                                                    <input type="checkbox"
                                                        class="row_checkbox child_checkbox"
                                                        data-sub-product-id="${subProductId}"
                                                        data-row-key="${rowKey}"
                                                        data-inventory-type="${inventoryType}"
                                                        data-selection-level="size"
                                                        data-color-master-id="${colorParam}"
                                                        data-size-id="${sizeVariant.size_id}"
                                                        ${defaultChildChecked ? 'checked' : ''}>
                                                </td>
                                                <td scope="col" class="table_body_text_2"></td>
                                                <td scope="col" class="table_body_text_2">${sizeVariant.size_name}</td>
                                                <td scope="col" class="table_body_text_2">
                                                    <span>${sizeVariant.stock_qty} in stock</span>
                                                    <span class="inv-sub">Last Update - ${sizeVariant.last_update}</span>
                                                </td>
                                                <td scope="col" class="table_body_text_2 text-end">${parseFloat(sizeVariant.unit_price).toFixed(2)}</td>
                                                <td scope="col" class="table_body_text_2 text-center">
                                                    <button type="button" class="btn btn-sm btn-secondary varient-barcode" title="Barcode"
                                                        data-title="${(sizeVariant.product_name || '').replace(/"/g, '&quot;')}"
                                                        data-price="$${parseFloat(sizeVariant.retail_price ?? sizeVariant.unit_price ?? 0).toFixed(2)}"
                                                        data-size="${(sizeVariant.size_name && sizeVariant.size_name !== 'N/A') ? sizeVariant.size_name.replace(/"/g, '&quot;') : ''}"
                                                        data-color="${(sizeVariant.color_name || '').replace(/"/g, '&quot;')}"
                                                        data-code="${sizeVariant.barcode || ''}">
                                                        <i class="fas fa-barcode" aria-hidden="true"></i> <span class="inv-btn-text">Barcode</span>
                                                    </button>
                                                </td>
                                            `;
                            variantRow.insertAdjacentElement('afterend', newRow);
                        });
                        variantRow.classList.remove('loading-sizes');
                        variantRow.dataset.sizesLoaded = 'true';

                        // Keep parent checkbox in sync after size rows are inserted
                        if (typeof inventorySelection !== 'undefined' && inventorySelection.setParentState) {
                            inventorySelection.setParentState(rowKey);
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
        let productLoadVersion = 0;

        function loadProducts(page = 1) {
            const loadVersion = ++productLoadVersion;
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
                    if (loadVersion !== productLoadVersion) return;
                    if (data.status === 'success' && data.data) {
                        // Store pagination data
                        paginationData = data.pagination || null;

                        // Update pagination controls
                        updatePaginationControls();

                        // Append new products
                        data.data.forEach(product => {
                            const mainRow = document.createElement('tr');
                            mainRow.classList.add('main-row');
                            mainRow.setAttribute('data-product-id', product.id);
                            mainRow.dataset.rowKey = product.row_key;
                            mainRow.dataset.inventoryType = product.inventory_type_id;
                            mainRow.dataset.inventoryName = product.vendor;

                            const inventoryText = product.inventory.includes('variants')
                                ? `<span>${product.inventory}</span><span class="inv-sub">Last Update - ${product.last_update}</span>`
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
                                                <td scope="col" class="table_body_text_2 inv-check">
                                                    <input type="checkbox"
                                                        class="row_checkbox parent_checkbox"
                                                        data-sub-product-id="${product.id}"
                                                        data-row-key="${product.row_key}"
                                                        data-inventory-type="${product.inventory_type_id}"
                                                        data-selection-level="product"
                                                        data-color-master-id=""
                                                        data-size-id="">
                                                </td>
                                                <td scope="col" class="table_body_text_2">
                                                    <div class="inv-product">
                                                        <i class="fas fa-chevron-right expand-icon"></i>
                                                        <img src="${product.image}" alt="image" onerror="this.src='${product.default_image}'">
                                                        <span>${product.product_name}</span>
                                                    </div>
                                                </td>
                                                <td scope="col" class="table_body_text_2" style="white-space: nowrap;">${product.product_no}</td>
                                                <td scope="col" class="table_body_text_2">${inventoryText}</td>
                                                <td scope="col" class="table_body_text_2">
                                                    <div class="sales-channels-container" data-sub-product-id="${product.id}">
                                                        ${salesChannelsHtml}
                                                    </div>
                                                </td>
                                                <td scope="col" class="table_body_text_2">${product.category}</td>
                                                <td scope="col" class="table_body_text_2">${product.vendor}</td>
                                                <td scope="col" class="table_body_text_2 text-center">
                                                    <button type="button" class="btn btn-sm btn-secondary product-barcode" title="Barcode"
                                                        data-title="${(product.product_name || '').replace(/"/g, '&quot;')}"
                                                        data-price="$${parseFloat(product.price ?? 0).toFixed(2)}"
                                                        data-code="${product.barcode || ''}">
                                                        <i class="fas fa-barcode" aria-hidden="true"></i> <span class="inv-btn-text">Barcode</span>
                                                    </button>
                                                </td>
                                            `;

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
            const containers = document.querySelectorAll(`.sales-channels-container[data-sub-product-id="${subProductId}"]`);
            if (!containers.length) return;

            let salesChannelsHtml = '';
            if (salesChannels && salesChannels.length > 0) {
                salesChannels.forEach(channel => {
                    salesChannelsHtml += `<span class="sales_channel_pill" data-sub-product-id="${subProductId}" data-channel-id="${channel.id}">${channel.name}</span>`;
                });
            } else {
                salesChannelsHtml = `<span class="sales_channel_pill empty" data-sub-product-id="${subProductId}">+ Add Channel</span>`;
            }

            containers.forEach(container => { container.innerHTML = salesChannelsHtml; });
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
