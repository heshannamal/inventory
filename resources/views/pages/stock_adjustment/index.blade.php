@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">Stock Adjustment</span>
    </div>
@endsection

@section('content')
    <style>
        /* ===== Stock Adjustments  ===== */
        .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
        .op-card + .op-card { margin-top: 12px; }
        .op-list { min-height: calc(100vh - 200px); }

        /* Filter chips */
        .op-filters { display: flex; align-items: center; gap: 8px; flex-wrap: nowrap; overflow-x: auto; scrollbar-width: thin; }
        .op-chip {
            --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
            flex: 0 0 auto; display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
            background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px; font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
        }
        .op-chip:focus-within { border-color: #47D6B6; }
        .op-chip input, .op-chip select { border: 0; outline: 0; padding: 0; background-color: transparent; font-size: 13px; color: #333F48; cursor: pointer; }
        .op-chip select { appearance: none; max-width: 160px; padding-right: 14px; background: var(--chev) right center / 9px no-repeat; text-overflow: ellipsis; }
        .op-chip input::-webkit-calendar-picker-indicator { width: 9px; height: 9px; margin-left: 4px; background: var(--chev) center / 9px no-repeat; }
        .sa-clear { flex: 0 0 auto; margin-left: auto; position: sticky; right: 0; padding: 0 0 0 12px; border: 0; background: #fff; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #14191D; white-space: nowrap; }
        .sa-clear:hover { color: #E5484D; }

        /* Search */
        .op-search { position: relative; width: 320px; max-width: 100%; }
        .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
        .op-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
        .op-search input:focus { border-bottom-color: #47D6B6; }

        /* Buttons (also used inside the Adjust Stock popup) */
        .green_button { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 7px 14px; border: 0; border-radius: 4px; background: #47D6B6; color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; box-shadow: 0 3px 10px #196F6F29; }
        .green_button:hover { background: #3cc3a5; color: #fff; }
        .gray_button { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border: 1px solid #D6D8DA; border-radius: 4px; background: #F4F5F6; color: #5C656D; cursor: pointer; }
        .blue_button { padding: 5px 10px; border: 0; border-radius: 4px; background: #52A8F5; color: #fff; cursor: pointer; }
        .blue_button:hover { background: #3b93e3; }
        .sa-main-btn { text-transform: uppercase; white-space: nowrap; }
        @media (max-width: 768px) { .mobile-btn-12 { width: 100% !important; } }

        /* Table */
        #adj-table { min-width: 1000px; margin: 0; }
        #adj-table > :not(:first-child) { border-top: 0 !important; }
        .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0 !important; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
        .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 10px !important; border: 0 !important; vertical-align: middle !important; background-color: unset !important; }
        .table_body_text { border: unset !important; vertical-align: middle; }
        #adj-table-body tr { border-bottom: 1px solid #ECEDEE !important; }
        #adj-table td:nth-child(2) { font-weight: 600; }                       /* Product name */
        #adj-table th:nth-child(6), #adj-table td:nth-child(6) { text-align: right; padding-right: 24px !important; } /* Qty */
        .positive_qty { color: #3BAA6B; font-weight: 600; }
        .negative_qty { color: #E5484D; font-weight: 600; }

        /* Pagination (buttons are made by renderPagination) */
        #adj-pagination-container { padding: 14px 0 2px; }
        #adj-pagination-info { font-size: 13px; color: #8A9198; }
        #adj-pagination-controls { gap: 4px !important; align-items: center; }
        #adj-pagination-controls button { min-width: 30px; height: 30px; padding: 0 8px; background: none; border: 1px solid transparent; border-radius: 2px; box-shadow: none; color: #8A9198; font-size: 13px; font-weight: 400; }
        #adj-pagination-controls button.green_button { background: #F4F5F6; border-color: #D6D8DA; color: #14191D; }
        #adj-pagination-controls button:disabled { opacity: .4; cursor: default; }

        /* Adjust Stock popup helpers */
        .instruction-box { display: none; margin-top: 6px; padding: 10px 14px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; font-size: 12px; color: #166534; }
        .instruction-box ul { margin: 4px 0 0 0; padding-left: 18px; }
        .instruction-toggle { margin-left: 8px; font-size: 11px; color: #47D6B6; text-decoration: underline; cursor: pointer; }
        .current-stock-badge { display: inline-block; margin-top: 4px; padding: 2px 10px; background: #EFF1F4; border: 1px solid #D6D8DA; border-radius: 12px; font-size: 11px; color: #333F48; }
        .select2-container { width: 100% !important; }
        .color-swatch-box { display: inline-block; width: 14px; height: 14px; margin-right: 8px; border: 1px solid rgba(0, 0, 0, .25); border-radius: 2px; flex-shrink: 0; vertical-align: middle; }
        .color-option-wrapper { display: inline-flex; align-items: center; vertical-align: middle; }

/* ---------- Dialog ---------- */
#createAdjustmentModal .modal-dialog {
    max-width: 95% !important;
}

#createAdjustmentModal .modal-content {
    border: 0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(20, 25, 29, 0.18);
}

/* ---------- Header ---------- */
#createAdjustmentModal .modal-header {
    padding: 14px 22px;
    border-bottom: 1px solid #e6eaf0;
    background: #fff;
}

#createAdjustmentModal .modal-title {
    font-size: 16px;
    font-weight: 600;
    color: #14191D;
}

#createAdjustmentModal .btn-close {
    font-size: 11px;
    opacity: .6;
}

#createAdjustmentModal .btn-close:hover { opacity: 1; }

/* ---------- Body ---------- */
#createAdjustmentModal .modal-body {
    padding: 18px 22px !important;
}

/* "How to enter quantities?" link + Add Row / Duplicate row eka */
#createAdjustmentModal .modal-body > .d-flex {
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px !important;
}

#createAdjustmentModal .modal-body > .d-flex > div {
    display: flex;
    align-items: center;
    gap: 8px;
}

#createAdjustmentModal #toggle-instruction {
    font-size: 12px !important;
    color: #47D6B6 !important;
    text-decoration: none !important;
}

#createAdjustmentModal #toggle-instruction:hover {
    text-decoration: underline !important;
}

#createAdjustmentModal #btn-duplicate-adj-row {
    margin-right: 0 !important;   /* inline margin override */
}

#createAdjustmentModal .modal-body .btn-sm {
    font-size: 12px;
    padding: 5px 12px;
    border-radius: 6px;
}

/* ---------- Instruction box (display eka JS walin, mama touch karanne naha) ---------- */
#createAdjustmentModal .instruction-box {
    margin-bottom: 14px !important;
    padding: 12px 16px !important;
    background: #f6fbf8 !important;
    border: 1px solid #cfeedd !important;
    border-left: 3px solid #47D6B6 !important;
    border-radius: 8px !important;
    font-size: 12px !important;
    color: #2c4a3b !important;
}

#createAdjustmentModal .instruction-box ul {
    margin: 6px 0 0 !important;
    padding-left: 18px !important;
}

#createAdjustmentModal .instruction-box li { margin-bottom: 2px; }

#createAdjustmentModal .instruction-box code {
    padding: 1px 5px;
    border-radius: 4px;
    background: #e9f5ee;
    color: #14191D;
}

/* ---------- Table wrapper ---------- */
#createAdjustmentModal .table-responsive {
    max-height: 480px !important;
    border: 1px solid #e6eaf0;
    border-radius: 8px;
}

#createAdjustmentModal #adj-items-table {
    min-width: 950px !important;
    margin: 0 !important;
    border-collapse: separate;
    border-spacing: 0;
}

/* ---------- Table header (sticky) ---------- */
#createAdjustmentModal #adj-items-table thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    padding: 10px 12px;
    background-color: rgba(50, 50, 50, 1) !important;
    color: #fff !important;
    font-size: 11px !important;
    font-weight: 500 !important;
    white-space: nowrap;
    border: 0 !important;
}

#createAdjustmentModal #adj-items-table thead th .text-danger {
    color: #ff6b81 !important;
}

/* ---------- Table body (JS eken enna rows walatath apply wenawa) ---------- */
#createAdjustmentModal #adj-items-table tbody td {
    padding: 8px 10px;
    vertical-align: middle;
    border: 0 !important;
    border-bottom: 1px solid #eef0f3 !important;
    font-size: 12px;
    color: #14191D;
    background: #fff;
}

#createAdjustmentModal #adj-items-table tbody tr:last-child td {
    border-bottom: 0 !important;
}

#createAdjustmentModal #adj-items-table tbody tr:hover td {
    background: #fafbfc;
}

/* Inputs / selects inside rows */
#createAdjustmentModal #adj-items-table .form-control,
#createAdjustmentModal #adj-items-table .form-select,
#createAdjustmentModal #adj-items-table input:not([type="checkbox"]),
#createAdjustmentModal #adj-items-table select {
    height: 32px;
    padding: 4px 10px;
    font-size: 12px;
    border: 1px solid #dfe3e8;
    border-radius: 6px;
    box-shadow: none;
}

#createAdjustmentModal #adj-items-table .form-control:focus,
#createAdjustmentModal #adj-items-table .form-select:focus {
    border-color: #47D6B6;
    box-shadow: 0 0 0 3px rgba(71, 214, 182, 0.15);
}

#createAdjustmentModal #adj-items-table input[type="checkbox"] {
    cursor: pointer;
}

/* Select2 inside rows */
#createAdjustmentModal .select2-container { width: 100% !important; }

#createAdjustmentModal .select2-container--default .select2-selection--single {
    height: 32px;
    border: 1px solid #dfe3e8;
    border-radius: 6px;
}

#createAdjustmentModal .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 30px;
    padding-left: 10px;
    font-size: 12px;
}

#createAdjustmentModal .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 30px;
}

/* Current stock badge */
#createAdjustmentModal .current-stock-badge {
    margin-top: 0;
    font-size: 11px;
}

/* ---------- Footer ---------- */
#createAdjustmentModal .modal-footer {
    display: flex;
    align-items: center;
    justify-content: space-between !important;
    padding: 12px 22px;
    border-top: 1px solid #e6eaf0 !important;
    background: #fafbfc;
}

#createAdjustmentModal .modal-footer > div {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-direction: row-reverse;   /* Cancel (wam), Confirm (dakunu) */
}

#createAdjustmentModal .modal-footer .btn {
    margin: 0;
    font-size: 13px;
    border-radius: 6px;
}

/* ---------- Mobile ---------- */
@media (max-width: 575px) {
    #createAdjustmentModal .modal-dialog {
        max-width: 100% !important;
        margin: 0;
    }

    #createAdjustmentModal .modal-footer {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
    }

    #createAdjustmentModal .modal-footer > div {
        justify-content: flex-end;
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
        .sa-mobile-head, .sa-mobile-filter { display: none; }

        /* =====================================================================
           MOBILE ONLY (up to 767px) — Figma "Stock Adjustment" mobile design.
           ===================================================================== */
        @media (max-width: 767.98px) {
            .sa-mobile-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 0 12px; padding: 16px 0 12px; }
            .sa-mobile-title { font-size: 18px; font-weight: 600; color: #14191D; }
            .sa-mobile-head .green_button { padding: 6px 12px; font-size: 12px; text-transform: none !important; }
            .sa-toolbar > .sa-add-col, .sa-toolbar > .sa-empty-col { display: none !important; }
            .content-div > .op-card { margin-left: 12px; margin-right: 12px; }

            /* filter card: 2 date boxes, inventory type full width, then Clear Filters + Filter */
            body .sa-filter-card { padding: 10px; border-radius: 8px; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
            body .sa-filter-card .op-filters { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px !important; overflow: visible !important; }
            body .sa-filter-card .op-filters .op-chip {
                position: relative; display: flex; min-width: 0 !important; height: 30px; margin: 0; padding: 0 !important;
                border: 1px solid #D6D8DA; border-radius: 4px; background: #fff; font-size: 0 !important; overflow: hidden;
            }
            body .sa-filter-card .op-filters .op-chip[for="filter_inventory_type_id"] { grid-column: 1 / -1; }
            body .sa-filter-card .op-filters .op-chip input,
            body .sa-filter-card .op-filters .op-chip select {
                field-sizing: fixed; flex: 1 1 auto !important; width: 100% !important; min-width: 0 !important; max-width: none !important; height: 100%;
                padding: 0 8px !important; font-size: 12px !important; color: #14191D;
            }
            body .sa-filter-card .op-filters .op-chip select { padding-right: 24px !important; background-position: right 8px center !important; background-size: 9px !important; }
            body .sa-filter-card .op-filters .op-chip::before {
                position: absolute; left: 1px; top: 1px; bottom: 1px; right: 26px; z-index: 1; display: flex; align-items: center;
                padding: 0 8px; background: #fff; font-size: 12px; color: #8A9198; pointer-events: none;
            }
            body .sa-filter-card .op-chip[for="start_date"]::before { content: "Start Date"; }
            body .sa-filter-card .op-chip[for="end_date"]::before { content: "End Date"; }
            body .sa-filter-card .op-chip[for="filter_inventory_type_id"]::before { content: "Inventory Type"; }
            body .sa-filter-card .op-chip.op-has-value::before { display: none; }
            body .sa-filter-card .op-filters .sa-clear, body .sa-filter-card .sa-mobile-filter {
                display: flex !important; align-items: center; justify-content: center; width: 100% !important; height: 32px !important; margin: 0 !important; padding: 0 10px !important;
                position: static !important; border-radius: 4px !important; font-size: 12px !important; font-weight: 400; text-transform: none;
            }
            body .sa-filter-card .op-filters .sa-clear { border: 1px solid #D6D8DA !important; background: #fff !important; color: #14191D; }
            body .sa-filter-card .op-filters .sa-clear .op-clear-text { display: inline !important; }
            body .sa-filter-card .op-filters .sa-clear i { margin-right: 6px !important; }
            body .sa-filter-card .sa-mobile-filter { border: 1px solid #14191D; background: #14191D; color: #fff; font-weight: 600; }

            /* list area: search card, then one card per adjustment */
            body .content-div > .op-card.op-list { min-height: 0; margin-top: 12px; padding: 0; background: transparent; }
            .sa-toolbar { margin: 0 !important; padding-bottom: 0 !important; --bs-gutter-x: 0; }
            .sa-toolbar > [class*="col"] { padding: 0 !important; }
            .sa-toolbar > .sa-search-col { padding: 12px !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
            .sa-search-col .op-search { width: 100%; }
            .sa-search-col .op-search i { left: 12px; font-size: 13px; color: #5C656D; }
            .sa-search-col .op-search input { height: 36px; padding: 0 10px 0 32px; border: 1px solid #E1E3E5; border-radius: 6px; background: #F4F5F6; font-size: 12px; }

            .op-list .recent_order { overflow: visible !important; margin-top: 12px; }
            body #adj-table { display: block; min-width: 0; }
            #adj-table > thead { display: none; }
            #adj-table > tbody { display: block; }
            body #adj-table-body > tr { display: block; margin-bottom: 10px; padding: 10px 12px; border: 0 !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
            body #adj-table-body > tr > td { display: block; max-width: none !important; padding: 3px 0 !important; border: 0 !important; font-size: 12px !important; text-align: right; word-break: break-word; }
            body #adj-table-body > tr > td[colspan] { text-align: center; }
            #adj-table-body > tr > td:not([colspan])::before { float: left; margin-right: 12px; color: #8A9198; text-align: left; }
            #adj-table-body > tr > td:nth-child(1)::before { content: "Date"; }
            #adj-table-body > tr > td:nth-child(2)::before { content: "Product Name"; }
            #adj-table-body > tr > td:nth-child(3)::before { content: "Inventory Type"; }
            #adj-table-body > tr > td:nth-child(4)::before { content: "Size"; }
            #adj-table-body > tr > td:nth-child(5)::before { content: "Color"; }
            #adj-table-body > tr > td:nth-child(6)::before { content: "Qty Adjust"; }
            #adj-table-body > tr > td:nth-child(7)::before { content: "Reason"; }
            #adj-table-body > tr > td:nth-child(8)::before { content: "Adjusted By"; }
            body #adj-table-body > tr > td:nth-child(6) { padding-right: 0 !important; }
            #adj-table-body > tr > td:nth-child(6) span { display: inline; min-width: 0 !important; padding: 0 !important; text-align: right !important; }

            /* pagination */
            #adj-pagination-container { flex-direction: column; gap: 8px; }
            #adj-pagination-controls { flex-wrap: wrap; justify-content: center; }
        }
    </style>

    @section('back')
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Home
    </a>
    @endsection

    {{-- ===== Mobile only: page title + Adjust Stock (same action as the toolbar button) ===== --}}
    <div class="sa-mobile-head">
        <span class="sa-mobile-title">Stock Adjustment</span>
        @can('manage stock adjustment')
            <button class="green_button" id="btn-open-create-modal-mobile" type="button">
                <i class="fa-solid fa-sliders"></i> Adjust Stock
            </button>
        @endcan
    </div>

    {{-- ===== Filters ===== --}}
    <div class="op-card sa-filter-card">
        <div class="op-filters">
            <label class="op-chip" for="start_date">Start Date | <input type="date" id="start_date" name="start_date"></label>
            <label class="op-chip" for="end_date">End Date | <input type="date" id="end_date" name="end_date"></label>
            <label class="op-chip" for="filter_inventory_type_id">
                Inventory Type |
                <select id="filter_inventory_type_id">
                    <option value="">All</option>
                    @foreach ($inventoryTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </label>
            <button type="button" class="sa-clear" id="sa_clear_filters" title="Clear Filters"><i class="fa-solid fa-xmark me-1"></i><span class="op-clear-text">Clear Filters</span></button>
            {{-- mobile only: load the list again with the chosen filters --}}
            <button type="button" class="sa-mobile-filter" id="sa_mobile_filter"><i class="fa-solid fa-filter me-1"></i>Filter</button>
        </div>
    </div>

    {{-- ===== Adjustments list ===== --}}
    <div class="op-card op-list">
        <div class="row g-2 align-items-center pb-3 sa-toolbar">
            <div class="col-12 col-md-4 sa-empty-col"></div>
            <div class="col-12 col-md-4 d-flex justify-content-center sa-search-col">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="search_input" placeholder="Search by Product Name" autocomplete="off">
                </div>
            </div>
            <div class="col-12 col-md-4 d-flex justify-content-md-end sa-add-col">
                @can('manage stock adjustment')
                    <button class="green_button sa-main-btn mobile-btn-12" id="btn-open-create-modal" type="button">
                        <i class="fa-solid fa-sliders"></i> Adjust Stock
                    </button>
                @endcan
            </div>
        </div>

        <div class="recent_order overflow-auto">
            <table class="table" id="adj-table">
                <thead>
                    <tr>
                        <th class="table_header_text">Date</th>
                        <th class="table_header_text">Product Name</th>
                        <th class="table_header_text">Inventory Type</th>
                        <th class="table_header_text">Size</th>
                        <th class="table_header_text">Color</th>
                        <th class="table_header_text">Qty Adjust</th>
                        <th class="table_header_text">Reason</th>
                        <th class="table_header_text">Adjusted By</th>
                    </tr>
                </thead>
                <tbody id="adj-table-body">
                    <tr>
                        <td colspan="10" style="text-align:center; padding:30px;" class="table_body_text_2">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="adj-pagination-container" style="display:flex; justify-content:space-between; align-items:center;">
            <span id="adj-pagination-info">Showing 0 entries</span>
            <div id="adj-pagination-controls" style="display:flex; gap:5px;"></div>
        </div>
    </div>

    {{-- Create Adjustment Modal --}}
    <div class="modal fade" id="createAdjustmentModal" tabindex="-1" aria-labelledby="createAdjustmentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 95%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createAdjustmentModalLabel">
                        Adjust Stock (Multiple Items)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding:20px;">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <span class="instruction-toggle" id="toggle-instruction" style="cursor: pointer; color: #47D6B6; text-decoration: underline; font-size: 13px;">
                            <i class="fa fa-circle-info"></i> How to enter quantities?
                        </span>
                        <div>
                            <button type="button" class="btn btn-sm blue_button" id="btn-duplicate-adj-row" style="display: none; margin-right: 5px;">
                                <i class="fa fa-copy"></i> Duplicate
                            </button>
                            <button type="button" class="btn btn-sm green_button" id="btn-add-adj-row">
                                <i class="fa fa-plus"></i> Add Row
                            </button>
                        </div>
                    </div>

                    <div class="instruction-box mb-3" id="qty-instruction-box" style="display:none; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:10px 14px; font-size:12px; color:#166534;">
                        <strong><i class="fa fa-lightbulb"></i> Quantity Instructions:</strong>
                        <ul class="mb-0 mt-1" style="padding-left:18px;">
                            <li><strong>Positive number</strong> (e.g. <code>+10</code>) → <span style="color:#03AF28; font-weight:600;">Increases</span> stock</li>
                            <li><strong>Negative number</strong> (e.g. <code>-5</code>) → <span style="color:#FF0004; font-weight:600;">Removes</span> stock</li>
                            <li>You cannot enter <code>0</code></li>
                        </ul>
                    </div>

                    <form id="adj-form">
                        @csrf
                        <div class="table-responsive" style="max-height: 480px; overflow-y: auto;">
                            <table class="table table-bordered align-middle" id="adj-items-table" style="min-width: 950px; margin-bottom: 0;">
                                <thead>
                                    <tr style="background-color: #333F48; color: #ffffff;">
                                        <th style="width: 40px; font-size: 12px; font-weight: 500; text-align: center;">
                                            <input type="checkbox" id="selectAllAdjRows" style="cursor: pointer;">
                                        </th>
                                        <th style="width: 16%; font-size: 12px; font-weight: 500;">Inventory Type <span class="text-danger">*</span></th>
                                        <th style="width: 24%; font-size: 12px; font-weight: 500;">Product <span class="text-danger">*</span></th>
                                        <th style="width: 13%; font-size: 12px; font-weight: 500;">Size <span class="text-danger">*</span></th>
                                        <th style="width: 13%; font-size: 12px; font-weight: 500;">Color <span class="text-danger">*</span></th>
                                        <th style="width: 8%; font-size: 12px; font-weight: 500; text-align: center;">Stock</th>
                                        <th style="width: 9%; font-size: 12px; font-weight: 500;">Qty <span class="text-danger">*</span></th>
                                        <th style="width: 17%; font-size: 12px; font-weight: 500;">Reason <span class="text-danger">*</span></th>
                                        <th style="width: 5%; font-size: 12px; font-weight: 500; text-align: center;"><i class="fa fa-trash"></i></th>
                                    </tr>
                                </thead>
                                <tbody id="adj-items-body">
                                    <!-- Dynamic rows inserted here -->
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
                <div class="modal-footer justify-content-between" style="border-top:1px solid #e2e8f0;">
                    <button type="button" class="btn btn-sm gray_button" id="btn-add-adj-row-footer">
                        <i class="fa fa-plus"></i> Add Row
                    </button>
                    <div>
                        <button type="button" class="btn btn-primary" id="btn-submit-adjustment">
                            <span id="btn-submit-text"><i class="fa fa-check"></i> Confirm Adjustment</span>
                            <span id="btn-submit-loading" style="display:none;"><i class="fa fa-spinner fa-spin"></i> Saving...</span>
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Options Pre-generation for JS --}}
    <script>
        var inventoryTypeOptions = '<option value="">Select Inventory Type</option>';
        @foreach ($inventoryTypes as $type)
            inventoryTypeOptions += '<option value="{{ $type->id }}">{{ addslashes($type->name) }}</option>';
        @endforeach

        var sizeOptions = '<option value="">Select Size</option>';
        @foreach ($sizes as $size)
            sizeOptions += '<option value="{{ $size->id }}">{{ addslashes($size->size_name) }}</option>';
        @endforeach
    </script>

    {{-- Scripts --}}
    <script>
        function formatColorOption(state) {
            if (!state.id) {
                return state.text;
            }
            var hex = state.hex || (state.element ? ($(state.element).data('hex') || $(state.element).attr('data-hex')) : null);
            if (!hex) {
                return state.text;
            }
            var colorHex = hex.toString().trim();
            if (!colorHex.startsWith('#') && /^[0-9A-Fa-f]{3,8}$/.test(colorHex)) {
                colorHex = '#' + colorHex;
            }
            var $box = $('<span class="color-swatch-box"></span>').css('background-color', colorHex);
            var $text = $('<span></span>').text(state.text);
            return $('<span class="color-option-wrapper"></span>').append($box).append($text);
        }

        $(function() {

            /* ─── Globals ─── */
            var currentPage = 1;
            var perPage = 15;
            var rowIndex = 0;

            // Set default dates: end_date = today, start_date = 1 month ago
            var today = new Date();
            var yyyy = today.getFullYear();
            var mm = String(today.getMonth() + 1).padStart(2, '0');
            var dd = String(today.getDate()).padStart(2, '0');
            var formattedToday = mm + '/' + dd + '/' + yyyy;
            $('#end_date').val(formattedToday);

            var lastMonth = new Date();
            lastMonth.setMonth(lastMonth.getMonth() - 1);
            var lm_yyyy = lastMonth.getFullYear();
            var lm_mm = String(lastMonth.getMonth() + 1).padStart(2, '0');
            var lm_dd = String(lastMonth.getDate()).padStart(2, '0');
            var formattedLastMonth = lm_mm + '/' + lm_dd + '/' + lm_yyyy;
            $('#start_date').val(formattedLastMonth);

            $('#filter_inventory_type_id, #filter_sub_product_id, #start_date, #end_date').on('change', function() {
                currentPage = 1;
                loadAdjustments();
            });

            var searchTimer;
            $('#search_input').on('keyup input', function() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function() {
                    currentPage = 1;
                    loadAdjustments();
                }, 300);
            });

            function escapeHtml(text) {
                if (text === null || text === undefined) return '';
                return $('<div>').text(text).html();
            }

            function updateAdjDuplicateButtonVisibility() {
                var checkedCount = $('.adj-row-select-checkbox:checked').length;
                if (checkedCount > 0) {
                    $('#btn-duplicate-adj-row').fadeIn(150);
                } else {
                    $('#btn-duplicate-adj-row').fadeOut(150);
                }
            }

            function getAdjRowData($row) {
                var invTypeId = $row.find('.adj-inventory-type').val();

                var subProductSelect = $row.find('.adj-sub-product');
                var subProductId = subProductSelect.val();
                var subProductText = '';
                if (subProductId) {
                    var prodData = subProductSelect.select2('data');
                    subProductText = (prodData && prodData[0] && prodData[0].text) ? prodData[0].text : subProductSelect.find('option:selected').text();
                }

                var sizeSelect = $row.find('.adj-size');
                var sizeId = sizeSelect.val();
                var sizeText = '';
                if (sizeId) {
                    var sizeData = sizeSelect.select2('data');
                    sizeText = (sizeData && sizeData[0] && sizeData[0].text) ? sizeData[0].text : sizeSelect.find('option:selected').text();
                }

                var colorSelect = $row.find('.adj-color');
                var colorId = colorSelect.val();
                var colorText = '';
                var colorHex = '';
                if (colorId) {
                    var colorData = colorSelect.select2('data');
                    colorText = (colorData && colorData[0] && colorData[0].text) ? colorData[0].text : colorSelect.find('option:selected').text();
                    colorHex = (colorData && colorData[0] && colorData[0].hex) ? colorData[0].hex : (colorSelect.find('option:selected').data('hex') || colorSelect.find('option:selected').attr('data-hex') || '');
                }

                var qty = $row.find('.adj-quantity').val();
                var reason = $row.find('.adj-reason').val();

                return {
                    inventoryTypeId: invTypeId || '',
                    subProductId: subProductId || '',
                    subProductText: subProductText ? subProductText.trim() : '',
                    sizeId: sizeId || '',
                    sizeText: sizeText ? sizeText.trim() : '',
                    colorId: colorId || '',
                    colorText: colorText ? colorText.trim() : '',
                    colorHex: colorHex ? colorHex.toString().trim() : '',
                    quantity: qty !== undefined ? qty : '',
                    reason: reason !== undefined ? reason : ''
                };
            }

            /* ─── Add Row to Adjustment Table ─── */
            function addAdjustmentRow(data) {
                var index = rowIndex++;
                var rowId = 'adj-row-' + index;

                var qtyVal = (data && data.quantity !== undefined) ? escapeHtml(data.quantity) : '';
                var reasonVal = (data && data.reason !== undefined) ? escapeHtml(data.reason) : '';

                var html = '<tr id="' + rowId + '" class="adj-row-item">' +
                    '<td class="text-center" style="vertical-align: middle;">' +
                        '<input type="checkbox" class="adj-row-select-checkbox" style="cursor: pointer;">' +
                    '</td>' +
                    '<td>' +
                        '<select class="form-select form-select-sm adj-inventory-type" style="font-size:12px;">' +
                            inventoryTypeOptions +
                        '</select>' +
                        '<div class="invalid-feedback err-inventory-type" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td>' +
                        '<select class="form-select form-select-sm adj-sub-product" style="font-size:12px;">' +
                            '<option value="">Select Product</option>' +
                        '</select>' +
                        '<div class="invalid-feedback err-sub-product" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td>' +
                        '<select class="form-select form-select-sm adj-size" style="font-size:12px;">' +
                            sizeOptions +
                        '</select>' +
                        '<div class="invalid-feedback err-size" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td>' +
                        '<select class="form-select form-select-sm adj-color" style="font-size:12px;">' +
                            '<option value="">Select Color</option>' +
                        '</select>' +
                        '<div class="invalid-feedback err-color" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td class="text-center">' +
                        '<span class="badge bg-light text-dark border adj-current-stock-val" style="font-size:12px; font-weight:500;">—</span>' +
                    '</td>' +
                    '<td>' +
                        '<input type="number" class="form-control form-control-sm adj-quantity" value="' + qtyVal + '" placeholder="e.g. 10 or -5" style="font-size:12px;">' +
                        '<div class="invalid-feedback err-quantity" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td>' +
                        '<input type="text" class="form-control form-control-sm adj-reason" value="' + reasonVal + '" placeholder="Reason..." style="font-size:12px;">' +
                        '<div class="invalid-feedback err-reason" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td class="text-center">' +
                        '<button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" style="padding:2px 8px;" title="Remove row"><i class="fa fa-times"></i></button>' +
                    '</td>' +
                '</tr>';

                $('#adj-items-body').append(html);
                var $row = $('#' + rowId);

                if (data) {
                    if (data.inventoryTypeId) {
                        $row.find('.adj-inventory-type').val(data.inventoryTypeId);
                    }
                    if (data.subProductId) {
                        var prodOpt = new Option(data.subProductText, data.subProductId, true, true);
                        $row.find('.adj-sub-product').append(prodOpt);
                    }
                    if (data.sizeId) {
                        $row.find('.adj-size').val(data.sizeId);
                    }
                    if (data.colorId) {
                        var colorOpt = new Option(data.colorText, data.colorId, true, true);
                        if (data.colorHex) {
                            $(colorOpt).attr('data-hex', data.colorHex).data('hex', data.colorHex);
                        }
                        $row.find('.adj-color').append(colorOpt);
                    }
                }

                // Initialize Select2 for Product
                $row.find('.adj-sub-product').select2({
                    dropdownParent: $('#createAdjustmentModal'),
                    allowClear: true,
                    placeholder: 'Select Product',
                    width: '100%',
                    ajax: {
                        url: '{{ route('stock_adjustment.api.search_sub_products') }}',
                        dataType: 'json',
                        delay: 250,
                        data: function(p) {
                            return {
                                search: p.term,
                                inventory_type_id: $row.find('.adj-inventory-type').val()
                            };
                        },
                        processResults: function(d) {
                            return { results: d.results };
                        },
                        cache: true
                    },
                    minimumInputLength: 0
                });

                // Initialize Select2 for Color
                $row.find('.adj-color').select2({
                    dropdownParent: $('#createAdjustmentModal'),
                    allowClear: true,
                    placeholder: 'Select Color',
                    width: '100%',
                    templateResult: formatColorOption,
                    templateSelection: formatColorOption,
                    ajax: {
                        url: '{{ route('stock_adjustment.api.search_colors') }}',
                        dataType: 'json',
                        delay: 250,
                        data: function(p) {
                            return {
                                search: p.term,
                                inventory_type_id: $row.find('.adj-inventory-type').val(),
                                sub_product_id: $row.find('.adj-sub-product').val(),
                                size_id: $row.find('.adj-size').val()
                            };
                        },
                        processResults: function(d) {
                            return { results: d.results };
                        },
                        cache: true
                    },
                    minimumInputLength: 0
                });

                // Initialize Select2 for Size
                $row.find('.adj-size').select2({
                    dropdownParent: $('#createAdjustmentModal'),
                    allowClear: true,
                    placeholder: 'Select Size',
                    width: '100%'
                });

                // Bind change events to update current stock
                $row.find('.adj-inventory-type, .adj-sub-product, .adj-size, .adj-color').on('change', function() {
                    fetchRowCurrentStock($row);
                });

                if (data) {
                    fetchRowCurrentStock($row);
                }

                $('#selectAllAdjRows').prop('checked', false);
                return $row;
            }

            /* ─── Fetch Current Stock for a Row ─── */
            function fetchRowCurrentStock($row) {
                var invTypeId = $row.find('.adj-inventory-type').val();
                var subId     = $row.find('.adj-sub-product').val();
                var sizeId    = $row.find('.adj-size').val();
                var colorId   = $row.find('.adj-color').val() || null;

                if (!invTypeId || !subId || !sizeId) {
                    $row.find('.adj-current-stock-val').text('—');
                    return;
                }

                $.get('{{ route('stock_adjustment.api.current_stock') }}', {
                    inventory_type_id: invTypeId,
                    sub_product_id: subId,
                    size_id: sizeId,
                    color_master_id: colorId
                }, function(data) {
                    if (data.stock_qty !== null && data.stock_qty !== undefined) {
                        $row.find('.adj-current-stock-val').text(data.stock_qty);
                    } else {
                        $row.find('.adj-current-stock-val').text('0');
                    }
                }).fail(function() {
                    $row.find('.adj-current-stock-val').text('—');
                });
            }

            /* ─── Add Row Events ─── */
            $('#btn-add-adj-row, #btn-add-adj-row-footer').on('click', function() {
                addAdjustmentRow();
            });

            /* ─── Duplicate Rows Event ─── */
            $('#btn-duplicate-adj-row').on('click', function() {
                var $checkedRows = $('#adj-items-body tr.adj-row-item').filter(function() {
                    return $(this).find('.adj-row-select-checkbox').is(':checked');
                });

                if ($checkedRows.length === 0) {
                    toastr.warning('Please select at least one row to duplicate!', 'Warning!');
                    return;
                }

                $checkedRows.each(function() {
                    var rowData = getAdjRowData($(this));
                    addAdjustmentRow(rowData);
                });

                // Uncheck checkboxes after duplication
                $('.adj-row-select-checkbox').prop('checked', false);
                $('#selectAllAdjRows').prop('checked', false);
                updateAdjDuplicateButtonVisibility();

                toastr.success($checkedRows.length + ' row(s) duplicated successfully!', 'Success');
            });

            /* ─── Select All Rows Checkbox ─── */
            $(document).on('change', '#selectAllAdjRows', function() {
                $('.adj-row-select-checkbox').prop('checked', $(this).is(':checked'));
                updateAdjDuplicateButtonVisibility();
            });

            /* ─── Individual Row Checkbox ─── */
            $(document).on('change', '.adj-row-select-checkbox', function() {
                var totalCheckboxes = $('.adj-row-select-checkbox').length;
                var checkedCheckboxes = $('.adj-row-select-checkbox:checked').length;
                $('#selectAllAdjRows').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
                updateAdjDuplicateButtonVisibility();
            });

            /* ─── Remove Row Event ─── */
            $(document).on('click', '.btn-remove-row', function() {
                $(this).closest('tr').remove();
                if ($('#adj-items-body tr.adj-row-item').length === 0) {
                    addAdjustmentRow();
                }
                var totalCheckboxes = $('.adj-row-select-checkbox').length;
                var checkedCheckboxes = $('.adj-row-select-checkbox:checked').length;
                $('#selectAllAdjRows').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
                updateAdjDuplicateButtonVisibility();
            });

            /* ─── Instruction Toggle ─── */
            $('#toggle-instruction').on('click', function() {
                $('#qty-instruction-box').slideToggle(200);
            });

            /* ─── Open Modal ─── */
            $('#btn-open-create-modal').on('click', function() {
                resetModal();
                $('#createAdjustmentModal').modal('show');
            });

            /* ─── Submit ─── */
            $('#btn-submit-adjustment').on('click', function() {
                submitAdjustment();
            });

            /* ─── Submit Adjustment ─── */
            function submitAdjustment() {
                clearErrors();
                var valid = true;
                var items = [];

                var $rows = $('#adj-items-body tr.adj-row-item');
                if ($rows.length === 0) {
                    toastr.error('Please add at least one row for stock adjustment.', 'Validation Error');
                    return;
                }

                $rows.each(function(i) {
                    var $tr = $(this);
                    var invTypeId = $tr.find('.adj-inventory-type').val();
                    var subId     = $tr.find('.adj-sub-product').val();
                    var sizeId    = $tr.find('.adj-size').val();
                    var colorId   = $tr.find('.adj-color').val() || '';
                    var qty       = $tr.find('.adj-quantity').val();
                    var reason    = $tr.find('.adj-reason').val() ? $tr.find('.adj-reason').val().trim() : '';

                    var rowValid = true;
                    if (!invTypeId) {
                        showRowError($tr, '.err-inventory-type', 'Required', '.adj-inventory-type');
                        rowValid = false;
                    }
                    if (!subId) {
                        showRowError($tr, '.err-sub-product', 'Required', '.adj-sub-product');
                        rowValid = false;
                    }
                    if (!sizeId) {
                        showRowError($tr, '.err-size', 'Required', '.adj-size');
                        rowValid = false;
                    }
                    if (!colorId) {
                        showRowError($tr, '.err-color', 'Required', '.adj-color');
                        rowValid = false;
                    }
                    if (!qty || parseInt(qty) === 0 || isNaN(parseInt(qty))) {
                        showRowError($tr, '.err-quantity', 'Required & not 0', '.adj-quantity');
                        rowValid = false;
                    }
                    if (!reason) {
                        showRowError($tr, '.err-reason', 'Required', '.adj-reason');
                        rowValid = false;
                    }

                    if (!rowValid) {
                        valid = false;
                    } else {
                        items.push({
                            inventory_type_id: invTypeId,
                            sub_product_id: subId,
                            size_id: sizeId,
                            color_master_id: colorId,
                            quantity: qty,
                            reason: reason
                        });
                    }
                });

                if (!valid) {
                    toastr.error('Please fill in all required fields correctly before submitting.', 'Validation Error');
                    return;
                }

                $('#btn-submit-text').hide();
                $('#btn-submit-loading').show();
                $('#btn-submit-adjustment').prop('disabled', true);

                $.ajax({
                    url: '{{ route('stock_adjustment.api.store') }}',
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        items: items
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            toastr.success(res.message || 'Stock adjusted successfully!', 'Success');
                            $('#createAdjustmentModal').modal('hide');
                            loadAdjustments();
                        } else {
                            toastr.error(res.message || 'Error occurred.', 'Error');
                        }
                    },
                    error: function(xhr) {
                        var res = xhr.responseJSON;
                        if (res && res.message) {
                            toastr.error(res.message, 'Error');
                        } else {
                            toastr.error('An error occurred during save.', 'Error');
                        }

                        if (res && res.errors) {
                            $.each(res.errors, function(key, msgs) {
                                var parts = key.split('.');
                                if (parts.length === 3 && parts[0] === 'items') {
                                    var rIndex = parseInt(parts[1]);
                                    var field = parts[2];
                                    var $targetRow = $('#adj-items-body tr.adj-row-item').eq(rIndex);
                                    if ($targetRow.length) {
                                        if (field === 'inventory_type_id') showRowError($targetRow, '.err-inventory-type', msgs[0], '.adj-inventory-type');
                                        if (field === 'sub_product_id') showRowError($targetRow, '.err-sub-product', msgs[0], '.adj-sub-product');
                                        if (field === 'size_id') showRowError($targetRow, '.err-size', msgs[0], '.adj-size');
                                        if (field === 'color_master_id') showRowError($targetRow, '.err-color', msgs[0], '.adj-color');
                                        if (field === 'quantity') showRowError($targetRow, '.err-quantity', msgs[0], '.adj-quantity');
                                        if (field === 'reason') showRowError($targetRow, '.err-reason', msgs[0], '.adj-reason');
                                    }
                                }
                            });
                        }
                    },
                    complete: function() {
                        $('#btn-submit-text').show();
                        $('#btn-submit-loading').hide();
                        $('#btn-submit-adjustment').prop('disabled', false);
                    }
                });
            }

            /* ─── Load Adjustments Table ─── */
            function loadAdjustments() {
                $('#adj-table-body').html(
                    '<tr><td colspan="10" style="text-align:center; padding:30px;" class="table_body_text_2">Loading...</td></tr>'
                    );
                $.get('{{ route('stock_adjustment.api.adjustments') }}', {
                    start_date: $('#start_date').val(),
                    end_date: $('#end_date').val(),
                    inventory_type_id: $('#filter_inventory_type_id').val(),
                    sub_product_id: $('#filter_sub_product_id').val(),
                    search_input: $('#search_input').val(),
                    page: currentPage,
                    per_page: perPage
                }, function(res) {
                    renderTable(res.data);
                    renderPagination(res);
                    var total = res.total || 0;
                    $('#adj-count').text(total + ' Adjustment' + (total !== 1 ? 's' : ''));
                }).fail(function() {
                    $('#adj-table-body').html(
                        '<tr><td colspan="10" style="text-align:center; padding:30px; color:red;" class="table_body_text_2">Error loading data.</td></tr>'
                        );
                });
            }

            /* ─── Render Table Rows ─── */
            function renderTable(rows) {
                if (!rows || rows.length === 0) {
                    $('#adj-table-body').html(
                        '<tr><td colspan="10" style="text-align:center; padding:30px;" class="table_body_text_2">No adjustments found.</td></tr>'
                        );
                    return;
                }
                var html = '';
                $.each(rows, function(i, r) {
                    var date = '-';
                    if (r.created_at) {
                        var parts = r.created_at.substring(0, 10).split('-');
                        if (parts.length === 3) {
                            date = parts[1] + '/' + parts[2] + '/' + parts[0];
                        } else {
                            date = r.created_at.substring(0, 10);
                        }
                    }
                    var subProd = (r.sub_product && r.sub_product.product_name) ? r.sub_product
                        .product_name : '-';
                    var invType = (r.inventory_type && r.inventory_type.name) ? r.inventory_type.name : '-';
                    var size = (r.size && r.size.size_name) ? r.size.size_name : '-';
                    var color = (r.color && r.color.pantone_code) ? r.color.pantone_code : '-';
                    var quantity = r.quantity !== undefined ? r.quantity : 0;
                    var reason = r.reason || '-';
                    var performer = (r.performed_by && r.performed_by.name) ? r.performed_by.name : '-';

                    var changeHtml = quantity;
                    if (quantity > 0) changeHtml = '<span class="positive_qty">+' + quantity + '</span>';
                    else if (quantity < 0) changeHtml = '<span class="negative_qty">' + quantity +
                    '</span>';

                    html += '<tr style="border-bottom:1px solid #DEDEDE;">';
                    html += '<td class="table_body_text_2">' + date + '</td>';
                    html += '<td class="table_body_text_2">' + subProd + '</td>';
                    html += '<td class="table_body_text_2">' + invType + '</td>';
                    html += '<td class="table_body_text_2">' + size + '</td>';
                    html += '<td class="table_body_text_2">' + color + '</td>';
                    html += '<td class="table_body_text_2">' + changeHtml + '</td>';
                    html += '<td class="table_body_text_2" style="max-width:200px; white-space:normal;">' +
                        reason + '</td>';
                    html += '<td class="table_body_text_2">' + performer + '</td>';
                    html += '</tr>';
                });
                $('#adj-table-body').html(html);
            }

            /* ─── Render Pagination ─── */
            function renderPagination(res) {
                var info = $('#adj-pagination-info');
                var controls = $('#adj-pagination-controls');
                if (!res.total || res.total === 0) {
                    info.text('No entries found');
                    controls.html('');
                    return;
                }
                info.text('Showing ' + (res.from || 0) + ' to ' + (res.to || 0) + ' of ' + res.total + ' entries');
                var cp = res.current_page,
                    lp = res.last_page,
                    html = '';
                if (lp <= 1) {
                    controls.html('');
                    return;
                }
                html += cp > 1 ? '<button class="gray_button" onclick="goToPage(' + (cp - 1) +
                    ')">Previous</button>' : '<button class="gray_button" disabled>Previous</button>';
                for (var i = Math.max(1, cp - 2); i <= Math.min(lp, cp + 2); i++) {
                    html += i === cp ? '<button class="green_button" style="min-width:35px;">' + i + '</button>' :
                        '<button class="gray_button" onclick="goToPage(' + i + ')">' + i + '</button>';
                }
                html += cp < lp ? '<button class="gray_button" onclick="goToPage(' + (cp + 1) + ')">Next</button>' :
                    '<button class="gray_button" disabled>Next</button>';
                controls.html(html);
            }

            /* ─── Helpers ─── */
            function resetModal() {
                $('#adj-items-body').empty();
                rowIndex = 0;
                clearErrors();
                addAdjustmentRow();
                $('#qty-instruction-box').hide();
                $('#selectAllAdjRows').prop('checked', false);
                updateAdjDuplicateButtonVisibility();
            }

            function showRowError($row, errSelector, msg, inputSelector) {
                $row.find(errSelector).text(msg).show();
                $row.find(inputSelector).addClass('is-invalid');
            }

            function clearErrors() {
                $('.invalid-feedback').hide();
                $('input, select, textarea').removeClass('is-invalid');
            }

            // Make goToPage global for inline onclick
            window.goToPage = function(page) {
                currentPage = page;
                loadAdjustments();
                $('html, body').animate({
                    scrollTop: $('#adj-table').offset().top - 100
                }, 250);
            };

            /* ─── Init ─── */
            loadAdjustments();
        });
    </script>

    <script>
        // "Clear Filters": empty the filters, then reuse the page's own change handler to reload the list
        $(function () {
            $('#sa_clear_filters').on('click', function () {
                $('#start_date, #end_date, #filter_inventory_type_id, #search_input').val('');
                $('#filter_inventory_type_id').trigger('change');
            });

            // ===== Mobile only (UI) =====
            // The filter name shows inside an empty filter box, like a placeholder
            function saMarkFilledFilters() {
                $('.sa-filter-card .op-chip').each(function () {
                    var v = $(this).find('input, select').val();
                    $(this).toggleClass('op-has-value', !!v);
                });
            }
            $('#start_date, #end_date, #filter_inventory_type_id').on('change input', saMarkFilledFilters);
            saMarkFilledFilters();
            // Filter: reuse the page's own change handler to reload the list
            $('#sa_mobile_filter').on('click', function () {
                $('#filter_inventory_type_id').trigger('change');
            });
            // Adjust Stock in the mobile title row does the same as the toolbar button
            $('#btn-open-create-modal-mobile').on('click', function () {
                $('#btn-open-create-modal').trigger('click');
            });
        });
    </script>
@endsection
