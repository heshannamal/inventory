@extends('layouts.app')

@section('content')
    <!-- Include JsBarcode library -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <style>
        .topic_container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back_btn {
            background-color: #EFF1F4;
            border: 1px solid #D6D8DA;
            padding: 5px 12px;
            border-radius: 5px;
            color: #5C656D;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .back_btn:hover {
            background-color: #e2e4e6;
            color: #333;
            text-decoration: none;
        }

        .product_card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .product_img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .product_title {
            font-size: 18px;
            font-weight: 600;
            color: #14191D;
            margin-bottom: 5px;
        }

        .product_meta {
            font-size: 13px;
            color: #777;
            margin-bottom: 4px;
        }

        .price_tag {
            font-size: 16px;
            font-weight: 700;
            color: #14191D;
        }

        .panel_card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .panel_header {
            background: #333F48;
            color: white;
            padding: 12px 20px;
            font-weight: 500;
            font-size: 14px;
        }

        .size-row {
            cursor: pointer;
            transition: background-color 0.2s ease;
            user-select: none;
        }

        .size-row:hover {
            background-color: #fcfcfc;
        }

        .size-row.expanded {
            background-color: #f7f9fa;
        }

        .size-row .expand-icon {
            transition: transform 0.2s ease;
        }

        .size-row.expanded .expand-icon {
            transform: rotate(90deg);
        }

        .color-collapse-row {
            /* display: none; */
            background-color: #fafafa;
        }

        .color_badge_box {
            width: 14px;
            height: 14px;
            border-radius: 3px;
            display: inline-block;
            vertical-align: middle;
            margin-right: 8px;
            border: 1px solid rgba(0, 0, 0, 0.15);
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

        .quantity_input {
            width: 70px;
            text-align: center;
            font-size: 12px;
            height: 30px;
            padding: 2px;
        }

        /* Label preview mockup */
        .preview_container {
            position: sticky;
            top: 80px;
        }

        .label_mockup_card {
            background: #f1f2f6;
            border-radius: 12px;
            padding: 30px 20px;
            border: 2px dashed #b3b9c4;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }

        /* Scaled 51mm * 25mm mockup */
        .label_mockup {
            width: 288px;
            /* Scaled width */
            height: 141px;
            /* Scaled height */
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

        .green_button {
            background-color: #47D6B6;
            padding: 8px 16px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            border-radius: 5px;
            color: #FFFFFF;
            border: unset;
            font-weight: 500;
            transition: background-color 0.2s ease;
        }

        .green_button:hover {
            background-color: #36b094;
        }

        .green_button:disabled {
            background-color: #bcefe4;
            cursor: not-allowed;
            box-shadow: none;
        }

        .gray_button {
            background-color: #EFF1F4;
            border: 1px solid #D6D8DA;
            padding: 5px 12px;
            border-radius: 5px;
            color: #5C656D;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .gray_button:hover {
            background-color: #e2e4e6;
        }

        .indent-spacer {
            width: 80px;
        }

        .variant-actions {
            display: inline-flex;
            align-items: center;
            gap: 15px;
        }

        @media (max-width: 991.98px) {
            .preview_container {
                position: static;
                margin-top: 20px;
            }
        }

        @media (max-width: 575.98px) {
            .indent-spacer {
                width: 25px;
            }

            .variant-actions {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
                gap: 5px;
            }
        }

        /* Print styles */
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
                /* 2 lines max */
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
                /* 2 lines max */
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

        /* ---------- Outer (full) card ---------- */
.content-div > .row:has(> .col-lg-8 .product_card) {
    margin: 0px 0 0 !important;
    padding: 6px 10px 10px;
    background: #fff;
    border: 1px solid #e6eaf0;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(20, 25, 29, 0.05);
}

/* inline margin-top: 15px override */
.content-div > .row:has(> .col-lg-8 .product_card) > .col-lg-8,
.content-div > .row:has(> .col-lg-8 .product_card) > .col-lg-4 {
    margin-top: 8px !important;
}

/* ---------- Sub cards ---------- */
.content-div > .row:has(> .col-lg-8 .product_card) .product_card,
.content-div > .row:has(> .col-lg-8 .product_card) .panel_card {
    background: #fff;
    border: .1px solid #e6eaf0;
    border-radius: 7px;
    box-shadow: none;
    margin-bottom: 16px;
}

.content-div > .row:has(> .col-lg-8 .product_card) .panel_card:last-child,
.content-div > .row:has(> .col-lg-8 .product_card) .product_card:last-child {
    margin-bottom: 8px;
}

/* ---------- Panel headers ---------- */
.content-div > .row:has(> .col-lg-8 .product_card) .panel_header {
    padding: 10px 18px;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: .02em;
}

/* ---------- Product summary ---------- */
.content-div > .row:has(> .col-lg-8 .product_card) .product_card {
    padding: 16px 18px;
}

/* ---------- Variants table ---------- */
.content-div > .row:has(> .col-lg-8 .product_card) .panel_card .table {
    margin-bottom: 0;
}

.content-div > .row:has(> .col-lg-8 .product_card) .size-row:hover {
    background-color: #fafbfc;
}

/* ---------- Preview mockup ---------- */
.content-div > .row:has(> .col-lg-8 .product_card) .label_mockup_card {
    background: #f6f7f9;
    border: 1px dashed #c9ced6;
    border-radius: 10px;
    margin-bottom: 12px;
}

/* sub card eke inner card (Bootstrap .card) border double wenna epa */
.content-div > .row:has(> .col-lg-8 .product_card) .card.panel_card {
    border: 1px solid #e6eaf0;
}

/* ---------- Sticky preview: outer card eka athule thiyenna ---------- */
.content-div > .row:has(> .col-lg-8 .product_card) .preview_container {
    top: 70px;
}

/* ---------- Mobile ---------- */
@media (max-width: 991.98px) {
    .content-div > .row:has(> .col-lg-8 .product_card) {
        padding: 4px 6px 8px;
    }

    .content-div > .row:has(> .col-lg-8 .product_card) .preview_container {
        margin-top: 0;
    }
}

/* ============ Outer card ============ */
.content-div > .row:has(> .col-lg-8 .product_card) {
    margin: 10px 0 0 !important;
    padding: 8px 12px 6px;
    background: #fff;
    border: 1px solid #e6eaf0;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(20, 25, 29, 0.05);
}

.content-div > .row:has(> .col-lg-8 .product_card) > .col-lg-8,
.content-div > .row:has(> .col-lg-8 .product_card) > .col-lg-4 {
    margin-top: 8px !important;
}

/* ============ Sub cards ============ */
.content-div > .row:has(> .col-lg-8 .product_card) .product_card,
.content-div > .row:has(> .col-lg-8 .product_card) .panel_card {
    margin-bottom: 14px;
    background: #fff;
    border: 1px solid #e6eaf0;
    border-radius: 10px;
    box-shadow: none;
    overflow: hidden;
}

/* ============ Panel header (13px) ============ */
.content-div > .row:has(> .col-lg-8 .product_card) .panel_header {
    padding: 10px 18px;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: .02em;
    line-height: 1.3;
}

/* ============ Product summary ============ */
.content-div > .row:has(> .col-lg-8 .product_card) .product_card {
    padding: 16px 18px;
}

.content-div > .row:has(> .col-lg-8 .product_card) .product_img {
    width: 76px;
    height: 76px;
    border-radius: 10px;
}

.content-div > .row:has(> .col-lg-8 .product_card) .product_title {
    margin-bottom: 4px;
    font-size: 16px;
    font-weight: 600;
    line-height: 1.3;
}

.content-div > .row:has(> .col-lg-8 .product_card) .product_meta {
    margin-bottom: 6px;
    font-size: 12px;
    color: #6b7480;
}

.content-div > .row:has(> .col-lg-8 .product_card) .price_tag {
    font-size: 15px;
    font-weight: 600;
}

/* ============ "Print without variant" block ============ */
.content-div > .row:has(> .col-lg-8 .product_card) .panel_card > .p-3 {
    padding: 14px 18px !important;
}

.content-div > .row:has(> .col-lg-8 .product_card) .panel_card > .p-3 > div:first-child > span {
    font-size: 13px !important;
    font-weight: 500 !important;
    color: white;
}

.content-div > .row:has(> .col-lg-8 .product_card) .panel_card > .p-3 > div:first-child > div {
    font-size: 11px !important;
    line-height: 1.4;
    color: #8a94a0 !important;
}

/* ============ Variants table ============ */
.content-div > .row:has(> .col-lg-8 .product_card) .panel_card .table {
    margin-bottom: 0;
}

.content-div > .row:has(> .col-lg-8 .product_card) .panel_card thead {
    background-color: #f6f7f9 !important;
}

.content-div > .row:has(> .col-lg-8 .product_card) .panel_card thead th {
    padding: 9px 12px;
    font-size: 11px !important;
    font-weight: 600 !important;
    letter-spacing: .05em;
    text-transform: uppercase;
    color: #6b7480 !important;
    vertical-align: middle;
}

/* size rows */
.content-div > .row:has(> .col-lg-8 .product_card) .size-row td {
    padding: 10px 12px;
    font-size: 12px;
    vertical-align: middle;
}

.content-div > .row:has(> .col-lg-8 .product_card) .size-row td:nth-child(3) {
    font-size: 13px;
    font-weight: 500;
}

.content-div > .row:has(> .col-lg-8 .product_card) .size-row td:nth-child(4) {
    color: #6b7480;
}

.content-div > .row:has(> .col-lg-8 .product_card) .size-row:hover {
    background-color: #fafbfc;
}

/* colour rows (nested table) */
.content-div > .row:has(> .col-lg-8 .product_card) .variant-item-row td {
    padding: 8px 12px;
    vertical-align: middle;
}

.content-div > .row:has(> .col-lg-8 .product_card) .variant-item-row td span {
    font-size: 12px !important;
}

.content-div > .row:has(> .col-lg-8 .product_card) .variant-item-row td:nth-child(4) span {
    color: #6b7480 !important;
}

.content-div > .row:has(> .col-lg-8 .product_card) .variant-actions {
    gap: 12px;
}

.content-div > .row:has(> .col-lg-8 .product_card) .variant-actions span {
    font-size: 11px !important;
    color: #8a94a0 !important;
}

/* ============ Label qty inputs ============ */
.content-div > .row:has(> .col-lg-8 .product_card) .quantity_input {
    width: 64px;
    height: 30px;
    padding: 2px 6px;
    font-size: 12px;
    border: 1px solid #dfe3e8;
    border-radius: 6px;
    box-shadow: none;
}

.content-div > .row:has(> .col-lg-8 .product_card) .quantity_input:focus {
    border-color: #47D6B6;
    box-shadow: 0 0 0 3px rgba(71, 214, 182, 0.15);
    outline: none;
}

/* "Labels:" caption next to the main qty input */
.content-div > .row:has(> .col-lg-8 .product_card) .panel_card .p-3 span[style*="12px"] {
    font-size: 11px !important;
    color: #8a94a0 !important;
}

/* ============ Buttons: same size / shape ============ */
.content-div > .row:has(> .col-lg-8 .product_card) .green_button,
.content-div > .row:has(> .col-lg-8 .product_card) .gray_button {
    height: 30px;
    padding: 0 14px !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 12px !important;
    font-weight: 500;
    border-radius: 6px;
    white-space: nowrap;
}

.content-div > .row:has(> .col-lg-8 .product_card) #bulk_print_btn {
    width: 100%;
    height: 36px;
    font-size: 13px !important;
}

/* ============ Preview card ============ */
.content-div > .row:has(> .col-lg-8 .product_card) .preview_container {
    top: 70px;
}

.content-div > .row:has(> .col-lg-8 .product_card) .label_mockup_card {
    margin-bottom: 10px;
    padding: 24px 16px;
    background: #f6f7f9;
    border: 1px dashed #c9ced6;
    border-radius: 10px;
}

.content-div > .row:has(> .col-lg-8 .product_card) .label_mockup {
    box-shadow: 0 6px 18px rgba(20, 25, 29, 0.10);
}

.content-div > .row:has(> .col-lg-8 .product_card) .preview_container .p-3 > div[style*="11px"] {
    font-size: 11px !important;
    color: #8a94a0 !important;
}

/* ============ Print job settings ============ */
.content-div > .row:has(> .col-lg-8 .product_card) .preview_container .p-3 {
    padding: 14px 18px !important;
}

.content-div > .row:has(> .col-lg-8 .product_card) #total_print_count {
    min-width: 34px;
    padding: 4px 10px !important;
    font-size: 13px !important;
    font-weight: 600;
    border-radius: 12px;
}

.content-div > .row:has(> .col-lg-8 .product_card) .preview_container span[style*="14px; font-weight: 600"] {
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #14191D;
}

/* Rollo settings box */
.content-div > .row:has(> .col-lg-8 .product_card) .preview_container div[style*="background-color: #F8F9FA"] {
    padding: 12px 14px !important;
    font-size: 11px !important;
    line-height: 1.5;
    color: #6b7480 !important;
    background-color: #f6f7f9 !important;
    border: 1px solid #eceef1 !important;
    border-radius: 8px !important;
}

.content-div > .row:has(> .col-lg-8 .product_card) .preview_container div[style*="background-color: #F8F9FA"] strong {
    font-size: 12px;
    color: #14191D !important;
}

.content-div > .row:has(> .col-lg-8 .product_card) .preview_container div[style*="background-color: #F8F9FA"] li {
    margin-bottom: 2px;
}

/* ============ Mobile ============ */
@media (max-width: 991.98px) {
    .content-div > .row:has(> .col-lg-8 .product_card) {
        padding: 4px 8px 6px;
    }

    .content-div > .row:has(> .col-lg-8 .product_card) .preview_container {
        margin-top: 0;
    }
}
    </style>

    @section('topic')
        <div class="topic_container">
            <span class="top_topic_text">Barcode: {{ $subProduct->product_name }}</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('barcodes.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    @endsection

    <div class="row">
        {{-- <div class="col-lg-12">
            <div class="product_card" style="padding: 10px 16px;margin: unset;">
                <div class="row" style="display: flex; align-items: center; margin: unset;">
                    <div class="col-auto" style="padding: unset;">
                        <a href="{{ route('barcodes.index') }}" class="back_btn" style="text-decoration: none;"><i
                                class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
            </div>
        </div> --}}
        <!-- Left Side: Variant configurations -->
        <div class="col-lg-8" style="">

            <!-- Product detail summary -->
            <div class="product_card">
                <div class="d-flex align-items-center">
                    <img src="{{ $subProduct->mockup_img_1 ? ec_asset($subProduct->mockup_img_1) : asset('assets/img/products/product_no_image.png') }}"
                        class="product_img" alt=""
                        onerror="this.src='{{ asset('assets/img/products/product_no_image.png') }}'">
                    <div class="ml-4 flex-grow-1">
                        <div class="product_title">{{ $subProduct->product_name }}</div>
                        <div class="product_meta">Product Code: <strong>{{ $subProduct->sub_product_no ?: 'N/A' }}</strong>
                        </div>
                        <div class="price_tag">${{ number_format($price, 2) }}</div>
                    </div>
                </div>
            </div>

            <!-- Print Main Product (Without Variant) -->
            <div class="panel_card">
                <div class="panel_header">
                    Print Product Barcode (Without Variant)
                </div>
                <div class="p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span style="font-weight: 500; font-size: 13px;">Product Only Label</span>
                        <div style="font-size: 11px; color: #777; margin-top: 2px;">Prints product details only. Scanned
                            code: {{ $barcodeHelper->getBarcodeTextBySubProductNo($subProduct->sub_product_no, null, null) }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 12px; color: #5C656D;">Labels:</span>
                            <input type="number" id="qty_main_product" class="form-control quantity_input" min="1"
                                value="1">
                        </div>
                        <button type="button" class="green_button print-single-btn" data-type="main"
                            style="padding: 5px 15px;">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </div>
            </div>

            <!-- Variants Table organized by Size -> Colors -->
            <div class="panel_card">
                <div class="panel_header">
                    Product Variants (Sizes & Colors)
                </div>
                <table class="table mb-0 align-items-center">
                    <thead style="background-color: #F8F9FA;">
                        <tr>
                            <th scope="col" style="width: 50px; text-align: center; border: unset;"></th>
                            <th scope="col" style="width: 50px; text-align: center; border: unset;">
                                <input type="checkbox" id="check_all_variants"
                                    style="width: 16px; height: 16px; cursor: pointer;">
                            </th>
                            <th scope="col" style="border: unset; font-size: 12px; font-weight: 600; color: #555;">Size</th>
                            <th scope="col" style="border: unset; font-size: 12px; font-weight: 600; color: #555;">Total
                                Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($sizesData) > 0)
                            @foreach($sizesData as $idx => $size)
                                <!-- Size Header Row -->
                                <tr class="size-row" data-size-idx="{{ $idx }}" style="border-bottom: 1px solid #eee;">
                                    <td class="table_body_text_2 text-center" style="border: unset;">
                                        <i class="fas fa-chevron-right expand-icon" style="color: #777; font-size: 11px;"></i>
                                    </td>
                                    <td class="table_body_text_2 text-center" style="border: unset;">
                                        <input type="checkbox" class="size-group-checkbox" data-size-idx="{{ $idx }}"
                                            style="width: 15px; height: 15px; cursor: pointer;">
                                    </td>
                                    <td class="table_body_text_2" style="font-weight: 500;">
                                        {{ $size['size_name'] }}
                                    </td>
                                    <td class="table_body_text_2">
                                        {{ $size['total_stock'] }} in stock
                                    </td>
                                </tr>

                                <!-- Expandable Color Rows for Size -->
                                <tr class="color-collapse-row" id="colors-for-size-{{ $idx }}" style="display: none;">
                                    <td colspan="4" style="padding: 0; background-color: #FAFBFD;">
                                        <table class="table mb-0" style="width: 100%; border: none;">
                                            <tbody>
                                                @foreach($size['colors'] as $colorIdx => $color)
                                                    @php
                                                        // Code formula
                                                        $baseCode = $subProduct->sub_product_no ?: 'null';
                                                        $sizeIdParam = $size['size_id'] ?: 'null';
                                                        $colorIdParam = $color['color_id'] ?: 'null';
                                                        // $barcodeValue = $baseCode . '-P' . $subProduct->id . '-S' . $sizeIdParam . '-C' . $colorIdParam;
                                                        $barcodeValue = $barcodeHelper->getBarcodeTextBySubProductNo($baseCode, $sizeIdParam, $colorIdParam);
                                                    @endphp
                                                    <tr class="variant-item-row" data-size="{{ $size['size_name'] }}"
                                                        data-color="{{ $color['color_name'] }}" data-code="{{ $barcodeValue }}"
                                                        style="border-bottom: 1px solid #f1f1f1;">
                                                        <td class="indent-spacer" style="border: none;"></td>
                                                        <td class="text-center"
                                                            style="width: 50px; border: none; vertical-align: middle;">
                                                            <input type="checkbox" class="variant-checkbox child-checkbox"
                                                                data-size-idx="{{ $idx }}" data-code="{{ $barcodeValue }}"
                                                                style="width: 14px; height: 14px; cursor: pointer;">
                                                        </td>
                                                        <td style="border: none; vertical-align: middle;">
                                                            <span class="color_badge_box"
                                                                style="background-color: {{ '#' . $color['color_hex'] }};"></span>
                                                            <span style="font-size: 12px;">{{ $color['color_name'] }}</span>
                                                        </td>
                                                        <td style="border: none; vertical-align: middle;">
                                                            <span style="font-size: 12px; color: #555;">Stock: {{ $color['stock_qty']
                                                                            }}</span>
                                                        </td>
                                                        <td
                                                            style="border: none; text-align: right; vertical-align: middle; padding-right: 20px;">
                                                            <div class="variant-actions">
                                                                <div style="display: flex; align-items: center; gap: 5px;">
                                                                    <span style="font-size: 11px; color: #777;">Labels:</span>
                                                                    <input type="number"
                                                                        class="form-control quantity_input label-qty-input"
                                                                        data-code="{{ $barcodeValue }}" min="0" value="0">
                                                                </div>
                                                                <button type="button" class="gray_button print-single-btn"
                                                                    data-type="variant" data-size="{{ $size['size_name'] }}"
                                                                    data-color="{{ $color['color_name'] }}"
                                                                    data-code="{{ $barcodeValue }}"
                                                                    style="padding: 3px 10px; font-size: 11px;">
                                                                    Print
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="text-center" style="padding: 20px; color: #777;">No stock variants found
                                    for this product.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Side: Live Mockup Preview & Print Summary -->
        <div class="col-lg-4" style="margin-top: 15px;">
            <div class="preview_container">
                <!-- Dynamic CSS Label Preview -->
                <div class="card panel_card">
                    <div class="panel_header">
                        Live Barcode Preview
                    </div>
                    <div class="p-3">
                        <div class="label_mockup_card">
                            <div class="label_mockup">
                                <div class="mockup_title" id="prev_title">{{ $subProduct->product_name }}</div>
                                <div class="mockup_details">
                                    <span id="prev_size">Youth M</span>
                                    <span id="prev_divider">/</span>
                                    <span class="color_box_text" id="prev_color_box"
                                        style="display: inline-block;">Blue</span>
                                </div>
                                <div class="mockup_price" id="prev_price"><span id="prev_price">${{ number_format($price, 2) }}</span></div>
                                <div class="mockup_svg_container">
                                    <svg id="preview_barcode_svg"></svg>
                                </div>
                            </div>
                        </div>
                        <div style="font-size: 11px; color: #666; text-align: center;">
                            * The above shows an approximate mockup of the 51mm * 25mm layout.
                        </div>
                    </div>
                </div>

                <!-- Print Job Configuration Card -->
                <div class="card panel_card">
                    <div class="panel_header">
                        Print Job Settings
                    </div>
                    <div class="p-3">
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <span style="font-size: 14px; font-weight: 600;">Total Labels:</span>
                            <span class="badge badge-primary" id="total_print_count"
                                style="font-size: 14px; background-color: #333F48; padding: 5px 10px;">0</span>
                        </div>

                        <button type="button" class="green_button btn-block mb-3" id="bulk_print_btn" disabled>
                            <i class="fas fa-print mr-1"></i> Print Selected Labels
                        </button>

                        <div
                            style="background-color: #F8F9FA; border-radius: 6px; padding: 12px; font-size: 11px; color: #555; border: 1px solid #eee;">
                            <strong style="color: #333;"><i class="fa fa-info-circle"></i> Rollo X1040 Settings</strong>
                            <ul class="pl-3 mt-2 mb-0" style="list-style-type: square;">
                                <li><strong>Printer:</strong> Set to Rollo (or Zebra).</li>
                                <li><strong>Label format:</strong> 1-column Roll (Single Label).</li>
                                <li><strong>Paper size:</strong> Set to 2" x 1" or 51mm x 25mm in print options.</li>
                                <li><strong>Scale:</strong> Set to 100% or "Fit to Paper".</li>
                                <li><strong>Margins:</strong> Set to "None".</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- HIDE IN DISPLAY, VISIBLE ONLY IN PRINT -->
    <div id="print-area" style="display: none;"></div>

    <script>
        $(document).ready(function () {
            // Initial barcode load
            updatePreview(`{!! $subProduct->product_name !!}`, "${{ number_format($price, 2) }}", null, null, "{{  $barcodeHelper->getBarcodeTextBySubProductNo($subProduct->sub_product_no, null, null) }}");

            // JQuery Accordion Toggle
            $('.size-row').on('click', function (e) {
                // Ignore clicks on check-boxes
                if ($(e.target).is('input[type="checkbox"]')) return;

                const sizeIdx = $(this).data('size-idx');
                const collapseRow = $('#colors-for-size-' + sizeIdx);

                $(this).toggleClass('expanded');
                collapseRow.slideToggle(200);
            });

            // Update live preview when hovering over a variant item
            $('.variant-item-row').on('mouseenter', function () {
                const size = $(this).data('size');
                const color = $(this).data('color');
                const code = $(this).data('code');
                updatePreview(`{!! $subProduct->product_name !!}`, "${{ number_format($price, 2) }}", size, color, code);
            });

            // Also update preview when clicking quantity inputs
            $('.label-qty-input').on('focus', function () {
                const row = $(this).closest('.variant-item-row');
                const size = row.data('size');
                const color = row.data('color');
                const code = row.data('code');
                updatePreview(`{!! $subProduct->product_name !!}`, "${{ number_format($price, 2) }}", size, color, code);
            });

            // Handle Quantity & Checkbox changes to recalculate totals
            $('.label-qty-input, .variant-checkbox, #qty_main_product').on('input change', function () {
                recalculateTotals();
            });

            // Check/Uncheck size group toggles
            $('.size-group-checkbox').on('change', function () {
                const sizeIdx = $(this).data('size-idx');
                const isChecked = $(this).is(':checked');
                const childCbs = $('#colors-for-size-' + sizeIdx + ' .variant-checkbox');

                childCbs.prop('checked', isChecked);

                // If checked, ensure label quantity is at least 1 if it was 0
                childCbs.each(function () {
                    const code = $(this).data('code');
                    const qtyInput = $(`.label-qty-input[data-code="${code}"]`);
                    if (isChecked && parseInt(qtyInput.val() || 0) === 0) {
                        qtyInput.val(1);
                    }
                });

                recalculateTotals();
            });

            // Check All Variants wiring
            $('#check_all_variants').on('change', function () {
                const isChecked = $(this).is(':checked');
                $('.variant-checkbox, .size-group-checkbox').prop('checked', isChecked);

                if (isChecked) {
                    $('.label-qty-input').each(function () {
                        if (parseInt($(this).val() || 0) === 0) {
                            $(this).val(1);
                        }
                    });
                }
                recalculateTotals();
            });

            // Child checkbox state affects parent size-group check-box
            $('.variant-checkbox').on('change', function () {
                const sizeIdx = $(this).data('size-idx');
                const siblingCbs = $('#colors-for-size-' + sizeIdx + ' .variant-checkbox');
                const checkedSiblings = siblingCbs.filter(':checked');
                const parentGroupCb = $(`.size-group-checkbox[data-size-idx="${sizeIdx}"]`);

                parentGroupCb.prop('checked', checkedSiblings.length === siblingCbs.length);
                parentGroupCb.prop('indeterminate', checkedSiblings.length > 0 && checkedSiblings.length < siblingCbs.length);

                // If checked, ensure quantity is at least 1
                if ($(this).is(':checked')) {
                    const code = $(this).data('code');
                    const qtyInput = $(`.label-qty-input[data-code="${code}"]`);
                    if (parseInt(qtyInput.val() || 0) === 0) {
                        qtyInput.val(1);
                    }
                }

                recalculateTotals();
            });

            // Single Print actions
            $('.print-single-btn').on('click', function () {
                const printType = $(this).data('type');
                let labels = [];

                if (printType === 'main') {
                    const qty = parseInt($('#qty_main_product').val() || 0);
                    if (qty <= 0) return;
                    labels.push({
                        title: "{{ $subProduct->product_name }}",
                        price: "${{ number_format($price, 2) }}",
                        size: null,
                        color: null,
                        code: "{{ $barcodeHelper->getBarcodeTextBySubProductNo($subProduct->sub_product_no, null, null) }}",
                        qty: qty
                    });
                } else {
                    const size = $(this).data('size');
                    const color = $(this).data('color');
                    const code = $(this).data('code');
                    const qtyInput = $(`.label-qty-input[data-code="${code}"]`);
                    let qty = parseInt(qtyInput.val() || 0);

                    if (qty <= 0) {
                        // Default to 1 if user just clicks individual Print
                        qty = 1;
                        qtyInput.val(1);
                    }
                    labels.push({
                        title: "{{ $subProduct->product_name }}",
                        price: "${{ number_format($price, 2) }}",
                        size: size,
                        color: color,
                        code: code,
                        qty: qty
                    });
                }

                executePrintJob(labels);
            });

            // Bulk Print Selected action
            $('#bulk_print_btn').on('click', function () {
                let labels = [];

                $('.variant-checkbox:checked').each(function () {
                    const code = $(this).data('code');
                    const qty = parseInt($(`.label-qty-input[data-code="${code}"]`).val() || 0);
                    if (qty <= 0) return;

                    const row = $(this).closest('.variant-item-row');
                    const size = row.data('size');
                    const color = row.data('color');

                    labels.push({
                        title: "{{ $subProduct->product_name }}",
                        price: "${{ number_format($price, 2) }}",
                        size: size,
                        color: color,
                        code: code,
                        qty: qty
                    });
                });

                if (labels.length === 0) return;
                executePrintJob(labels);
            });
        });

        // Updates the mockup display on the right
        function updatePreview(title, price, size, color, code) {
            $('#prev_title').text(title);
            $('#prev_price').text(price);

            if (size && size !== 'null') {
                $('#prev_size').text(size).show();
                $('#prev_divider').show();
            } else {
                $('#prev_size').hide();
                $('#prev_divider').hide();
            }

            if (color && color !== 'null' && color !== 'Common') {
                $('#prev_color_box').text(color).show();
            } else {
                $('#prev_color_box').hide();
            }

            // Render barcode inside SVG
            try {
                JsBarcode("#preview_barcode_svg", code, {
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

        // Calculates sum of quantities and toggles print buttons
        function recalculateTotals() {
            let total = 0;
            let checkedCount = 0;

            $('.variant-checkbox:checked').each(function () {
                checkedCount++;
                const code = $(this).data('code');
                const qty = parseInt($(`.label-qty-input[data-code="${code}"]`).val() || 0);
                total += qty;
            });

            $('#total_print_count').text(total);

            // Toggle bulk print button
            if (total > 0 && checkedCount > 0) {
                $('#bulk_print_btn').prop('disabled', false);
            } else {
                $('#bulk_print_btn').prop('disabled', true);
            }
        }

        // Dynamically build and launch printing dialog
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

                // Get only inline style blocks from the current page to prevent external stylesheet loading delay
                let stylesHtml = '';
                $('style').each(function() {
                    stylesHtml += this.outerHTML;
                });

                // Add override to enforce exactly 51mm x 25mm size and margin 0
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
                setTimeout(function() {
                    popup.print();
                    popup.close();
                }, 250);
            }, 100);
        }

        // Build single HTML label node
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
