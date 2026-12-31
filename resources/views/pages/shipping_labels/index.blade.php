@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">Shipping Labels</span>
    </div>
@endsection

@section('content')

    <style>
        /* ===== Shipping Labels page  ===== */
        .sl-card { background: #fff; border-radius: 6px; padding: 12px 16px; min-height: calc(100vh - 120px); }

        /* Toolbar */
        .sl-selected { font-size: 15px; color: #5C656D; }
        .sl-search { position: relative; width: 300px; max-width: 100%; }
        .sl-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
        .sl-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
        .sl-search input:focus { border-bottom-color: #47D6B6; }

        .sl-btn { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 4px; font-size: 14px; font-weight: 600; text-transform: uppercase; white-space: nowrap; text-decoration: none; cursor: pointer; }
        .sl-btn-outline { background: #F4F5F6; border: 1px solid #D6D8DA; color: #5C656D; }
        .sl-btn-outline:hover { border-color: #47D6B6; color: #14191D; }
        .sl-btn-outline-green { background: #fff; border: 1px solid #47D6B6; color: #2fb698; }
        .sl-btn-outline-green.is-empty { opacity: .45; }
        .sl-btn-green { background: #47D6B6; border: 1px solid #47D6B6; color: #fff; }
        .sl-btn-green:hover { background: #3cc3a5; color: #fff; }

        /* Table */
        #shipping_labels_table { min-width: 1250px; margin: 0; }
        .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
        .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 10px !important; border: 0 !important; vertical-align: middle !important; }
        #shipping_labels_body tr { border-bottom: 1px solid #ECEDEE !important; }
        .text_link { color: #14191D; font-weight: 600; text-decoration: none; }
        .text_link:hover { color: #2fb698; }
        .usps-label-checkbox { width: 16px; height: 16px; cursor: pointer; accent-color: #47D6B6; }

        /* Label button (same button, same look as before) */
        .usps-label-btn { display: inline-flex; align-items: center; gap: 5px; padding: 6px 10px; border: 1px solid #17a589; border-radius: 4px; font-size: 13px; font-weight: 600; text-decoration: none !important; white-space: nowrap; }
        .usps-label-btn-primary { background: #17a589; color: #fff !important; }
        .usps-label-btn-primary:hover { background: #12836e; border-color: #12836e; }

        /* Status pills */
        .usps-label-status { display: inline-flex; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; white-space: nowrap; }
        .usps-label-status.draft { background: #EFF0F1; color: #7A8187; }
        .usps-label-status.created { background: #E8F8EE; color: #3BAA6B; }
        .usps-label-status.canceled { background: #FDECEC; color: #E5484D; }
        .usps-label-status.refund_requested { background: #FFF6D6; color: #B58900; }
        .usps-label-status.review_required, .usps-label-status.edit_review,
        .usps-label-status.creating, .usps-label-status.legacy { background: #FFF1E6; color: #C2570C; }

        /* Same width in each column: all Label buttons match, all Shipment Status pills match */
        #shipping_labels_body .usps-label-btn { min-width: 120px; justify-content: center; }
        #shipping_labels_body .badge { min-width: 92px; text-align: center; }
        #shipping_labels_body .usps-label-status { min-width: 86px; justify-content: center; }   /* Status column: all pills same width */

        .usps-tracking-link-btn { display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; border: 1px solid #d9eee8; border-radius: 4px; background: #f6fffc; color: #117a65 !important; font-size: 13px; font-weight: 600; text-decoration: none !important; white-space: nowrap; }
        .usps-tracking-link-btn:hover { background: #e8f8f3; border-color: #17a589; }

        /* Toolbar buttons stay on one line */
        .sl-actions .sl-btn { flex: 0 0 auto; }
        @media (max-width: 1400px) {
            .sl-actions { gap: 6px !important; }
            .sl-actions .sl-btn { padding: 6px 10px; font-size: 13px; }
        }
        /* Service: one short line ending with "…" (full name shows on hover) */
        .sl-service { max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; cursor: default; }

        /* Friendly rows */
        #shipping_labels_table { min-width: 0 !important; }
        .sl-track { max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 12px; }
        .usps-tracking-link-btn { padding: 1px 8px; font-size: 12px; }
        @media (max-width: 1440px) {
            #shipping_labels_table .table_header_text { white-space: normal; line-height: 1.25; }
            .sl-track { max-width: 120px; }
            .sl-service { max-width: 130px; }
            #shipping_labels_body .usps-label-btn { min-width: 112px; padding: 5px 8px; font-size: 12px; }
        }

        /* Desktop: mobile-only parts hidden */
        .sl-mobile-head { display: none; }

        /* =====================================================================
           MOBILE ONLY (up to 767px)
           ===================================================================== */
        @media (max-width: 767.98px) {
            .sl-mobile-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 0 12px; padding: 16px 0 12px; }
            .sl-mobile-title { font-size: 18px; font-weight: 600; color: #14191D; }
            .sl-mobile-head .sl-btn { padding: 6px 12px; font-size: 12px; text-transform: none; }
            .sl-actions .sl-desktop-add { display: none !important; }

            body .sl-card { min-height: 0; margin: 0 12px; padding: 0; background: transparent; }

            /* toolbar: 2 buttons, search, selected count */
            .sl-toolbar { margin: 0 !important; padding-bottom: 0 !important; --bs-gutter-x: 0; --bs-gutter-y: 10px; }
            .sl-toolbar > [class*="col"] { padding: 0 !important; }
            .sl-toolbar > .sl-actions { order: 1 !important; flex: 0 0 100%; max-width: 100%; display: grid !important; grid-template-columns: 1fr 1fr; gap: 8px !important; }
            body .sl-card .sl-toolbar > .sl-actions .sl-btn {
                justify-content: center; height: 30px; min-width: 0 !important; padding: 0 8px !important; gap: 4px !important;
                font-size: 11px !important; line-height: 1 !important; text-transform: none; white-space: nowrap; overflow: hidden;
            }
            body .sl-card .sl-toolbar > .sl-actions .sl-btn i { font-size: 10px; }
            /* very small phones: hide the icons so the text stays on one line */
            @media (max-width: 374.98px) {
                body .sl-card .sl-toolbar > .sl-actions .sl-btn { padding: 0 4px !important; font-size: 10.5px !important; }
                body .sl-card .sl-toolbar > .sl-actions .sl-btn i { display: none; }
            }
            .sl-toolbar > .sl-actions .sl-btn-outline { background: #fff; }
            .sl-toolbar > .sl-search-col { order: 2 !important; }
            .sl-toolbar > .sl-count-col { order: 3 !important; flex: 0 0 100%; max-width: 100%; }
            .sl-selected { font-size: 12px; }
            .sl-search { width: 100%; }
            .sl-search i { left: 12px; font-size: 13px; color: #5C656D; }
            .sl-search input { height: 36px; padding: 0 10px 0 32px; border: 1px solid #E1E3E5; border-radius: 6px; background: #fff; font-size: 12px; }

            /* table becomes one card per shipment */
            .sl-card > .overflow-auto { overflow: visible !important; margin-top: 8px; }
            #shipping_labels_table, #shipping_labels_table tbody { display: block; }
            #shipping_labels_table thead { display: none; }
            #shipping_labels_body > tr {
                display: flex; flex-wrap: wrap; align-items: center; gap: 6px;
                margin-bottom: 10px; padding: 12px; border: 0 !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08);
            }
            body #shipping_labels_body > tr > td { display: block; padding: 0 !important; border: 0 !important; font-size: 12px !important; text-align: right !important; }
            body #shipping_labels_body > tr > td[colspan] { flex: 1 1 100%; padding: 8px !important; text-align: center !important; }

            /* top line: checkbox, order no, shipment status, label button, delete */
            #shipping_labels_body > tr > td:nth-child(1) { order: 1; }
            #shipping_labels_body > tr > td:nth-child(2) { display: contents; }
            #shipping_labels_body > tr > td:nth-child(2) > a { order: 2; flex: 1 1 auto; font-size: 14px; text-align: left; }
            #shipping_labels_body > tr > td:nth-child(9) { order: 3; }
            #shipping_labels_body > tr > td:nth-child(8) { order: 4; }
            #shipping_labels_body > tr > td:nth-child(10) { order: 5; }
            #shipping_labels_body > tr > td:nth-child(9) .badge { min-width: 0 !important; padding: 2px 8px !important; border-radius: 20px !important; font-size: 10px; font-weight: 400; }
            #shipping_labels_body > tr > td:nth-child(9) .btn-warning, #shipping_labels_body > tr > td:nth-child(9) .badge-warning { border: 1px solid #FBE6A2; background: #FFF6D6; color: #E0A800; }
            #shipping_labels_body > tr > td:nth-child(9) .badge-success { border: 1px solid #CDEFD9; background: #E8F8EE; color: #3BAA6B; }
            /* label button: icon only, green outline */
            #shipping_labels_body > tr > td:nth-child(8) .usps-label-btn { min-width: 0 !important; width: 26px; height: 26px; justify-content: center; padding: 0; gap: 0; border-color: #47D6B6; background: #fff; color: #2fb698 !important; font-size: 0; }
            #shipping_labels_body > tr > td:nth-child(8) .usps-label-btn i { font-size: 12px; }
            /* mobile shows a pencil icon (desktop keeps the tag icon) */
            #shipping_labels_body > tr > td:nth-child(8) .usps-label-btn i::before { content: "\f303"; }
            #shipping_labels_body > tr > td:nth-child(10) .delete-btn { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; padding: 0; border: 1px solid #E5484D; background: #fff; color: #E5484D; font-size: 12px; }

            /* label (left) + value (right) rows */
            #shipping_labels_body > tr > td:nth-child(2) > .cell-sub,
            #shipping_labels_body > tr > td:nth-child(3),
            #shipping_labels_body > tr > td:nth-child(7) { flex: 0 0 100%; display: flex !important; justify-content: space-between; align-items: center; gap: 10px; margin: 0; font-size: 12px; color: #14191D; }
            #shipping_labels_body > tr > td:nth-child(4),
            #shipping_labels_body > tr > td:nth-child(5),
            #shipping_labels_body > tr > td:nth-child(6) { flex: 0 0 100%; display: grid !important; grid-template-columns: auto minmax(0, 1fr); align-items: center; column-gap: 10px; row-gap: 6px; }
            #shipping_labels_body > tr > td:nth-child(2) > .cell-sub::before,
            #shipping_labels_body > tr > td:nth-child(3)::before,
            #shipping_labels_body > tr > td:nth-child(4)::before,
            #shipping_labels_body > tr > td:nth-child(4) .cell-sub::before,
            #shipping_labels_body > tr > td:nth-child(5)::before,
            #shipping_labels_body > tr > td:nth-child(6)::before,
            #shipping_labels_body > tr > td:nth-child(6) .cell-sub::before,
            #shipping_labels_body > tr > td:nth-child(7)::before { color: #5C656D; text-align: left; font-size: 12px; }
            #shipping_labels_body > tr > td:nth-child(2) > .cell-sub { order: 6; }
            #shipping_labels_body > tr > td:nth-child(2) > .cell-sub::before { content: "Created Date"; }
            #shipping_labels_body > tr > td:nth-child(3) { order: 7; }
            #shipping_labels_body > tr > td:nth-child(3)::before { content: "Shipping Name"; }
            #shipping_labels_body > tr > td:nth-child(4) { order: 8; }
            #shipping_labels_body > tr > td:nth-child(4)::before { content: "Rate ($)"; }
            #shipping_labels_body > tr > td:nth-child(4) .cell-sub,
            #shipping_labels_body > tr > td:nth-child(6) .cell-sub { grid-column: 1 / -1; display: flex; justify-content: space-between; gap: 10px; margin: 0; font-size: 12px; color: #14191D; }
            #shipping_labels_body > tr > td:nth-child(4) .cell-sub::before { content: "Carrier"; }
            #shipping_labels_body > tr > td:nth-child(5) { order: 9; }
            #shipping_labels_body > tr > td:nth-child(5)::before { content: "Tracking No"; }
            #shipping_labels_body > tr > td:nth-child(5) .sl-track { max-width: none; font-size: 12px; text-align: right; }
            #shipping_labels_body > tr > td:nth-child(5) .usps-tracking-link-btn { grid-column: 1 / -1; justify-self: end; margin: 0 !important; font-size: 11px; }
            #shipping_labels_body > tr > td:nth-child(6) { order: 10; }
            #shipping_labels_body > tr > td:nth-child(6)::before { content: "Service"; }
            #shipping_labels_body > tr > td:nth-child(6) .sl-service { max-width: none; white-space: normal; overflow: visible; text-align: right; }
            #shipping_labels_body > tr > td:nth-child(6) .cell-sub::before { content: "Estimate Days"; }
            #shipping_labels_body > tr > td:nth-child(7) { order: 11; }
            #shipping_labels_body > tr > td:nth-child(7)::before { content: "Status"; }
            #shipping_labels_body > tr > td:nth-child(7) .usps-label-status { min-width: 0 !important; padding: 2px 10px; font-size: 10px; font-weight: 400; text-transform: none; }
        }
    </style>

    {{-- ===== Mobile only: page title + Add Shipment (opens the same popup) ===== --}}
    <div class="sl-mobile-head">
        <span class="sl-mobile-title">Shipping Labels</span>
        @can('create shipping labels')
            <button type="button" class="sl-btn sl-btn-green" data-bs-toggle="modal" data-bs-target="#addShippingLabelModal">
                <i class="fa fa-plus"></i> Add Shipment
            </button>
        @endcan
    </div>

    <div class="sl-card">
        {{-- ===== Toolbar ===== --}}
        <div class="row g-2 align-items-center pb-3 sl-toolbar">
            <div class="col-6 col-lg-2 sl-count-col">
                <span class="sl-selected"><span id="usps_selected_count">0</span> Selected</span>
            </div>

            <div class="col-12 col-lg-3 order-last order-lg-0 sl-search-col">
                <div class="sl-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="usps_label_search" placeholder="Order Search" autocomplete="off">
                </div>
            </div>

            <div class="col-6 col-lg-7 d-flex justify-content-end flex-wrap flex-lg-nowrap gap-2 sl-actions">
                <button type="button" class="sl-btn sl-btn-outline-green is-empty" id="usps_manage_selected_btn"
                    onclick="openSelectedUspsLabelsPage()">
                    <i class="fa fa-pen"></i> Manage Selected Labels
                </button>

                {{-- <button type="button" class="usps-label-btn usps-label-btn-shippo js-export-selected-shippo" id="usps_export_shippo_btn" style="display: none;">
                    <i class="fa fa-download"></i> Export Shippo (<span class="usps-export-shippo-count">0</span>)
                </button> --}}

                <a href="{{ route('usps.labels.import') }}" class="sl-btn sl-btn-outline">
                    <i class="fa fa-upload"></i> Import USPS Labels
                </a>

                @can('create shipping labels')
                    <button type="button" class="sl-btn sl-btn-green sl-desktop-add" data-bs-toggle="modal" data-bs-target="#addShippingLabelModal">
                        <i class="fa fa-plus"></i> Add Shipment
                    </button>
                @endcan
            </div>
        </div>

        {{-- ===== Table ===== --}}
        <div class="overflow-auto">
            <table class="table" id="shipping_labels_table">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text text-center" style="width: 38px;">
                            <input type="checkbox" id="usps_select_all" class="usps-label-checkbox">
                        </th>
                        <th scope="col" class="table_header_text">Order</th>
                        <th scope="col" class="table_header_text">Shipping Name</th>
                        <th scope="col" class="table_header_text text-end">Rate ($)</th>
                        <th scope="col" class="table_header_text">Tracking</th>
                        <th scope="col" class="table_header_text">Service</th>
                        <th scope="col" class="table_header_text">Status</th>
                        <th scope="col" class="table_header_text">Label</th>
                        <th scope="col" class="table_header_text text-center">Shipment Status</th>
                        @if (Gate::check('delete shipping labels'))
                            <th scope="col" class="table_header_text text-center">Action</th>
                        @endif
                    </tr>
                </thead>

                    <tbody id="shipping_labels_body">
                        @forelse ($shippingLabels as $label)
                            @php
                                $profile = $uspsLabelProfiles->get($label->id) ?? $label->uspsProfile ?? null;
                                $isLegacy = !empty($label->tracking_number) && !empty($label->label_url) &&
                                    ($label->label_url === $label->tracking_url || strpos((string) $label->label_url, 'tools.usps.com') !== false);
                                $labelStatus = $profile->status ?? ($isLegacy ? 'legacy' : (!empty($label->label_url) ? 'created' : 'draft'));
                                $labelStatusText = $labelStatus === 'review_required' ? 'Verify ' : ucwords(str_replace('_', ' ', $labelStatus));

                                $trackingUrl = $label->tracking_url;
                                if (empty($trackingUrl) && !empty($label->tracking_number)) {
                                    $trackingUrl = 'https://tools.usps.com/go/TrackConfirmAction?tLabels=' . urlencode($label->tracking_number);
                                }
                                $displayOrderNo = $label->order_no ?: sprintf('%04d', $label->order_id);
                            @endphp
                            <tr style="border-bottom: 1px solid #DEDEDE;">
                                <td class="table_body_text_2 text-center">
                                    <input type="checkbox"
                                           class="usps-label-checkbox usps-label-select"
                                           value="{{ $label->id }}"
                                           data-order-id="{{ $label->order_id }}">
                                </td>
                                <td class="table_body_text_2 cell-nowrap">
                                    <a href="javascript:void(0);" class="text_link view-order" data-id="{{ $label->order_id }}">
                                        #{{ $displayOrderNo }}
                                    </a>
                                    <div class="cell-sub">{{ \Carbon\Carbon::parse($label->created_at)->format('m/d/Y') }}</div>
                                </td>
                                <td class="table_body_text_2">{{ $label->shipping_name ?: 'N/A' }}</td>
                                <td class="table_body_text_2 text-end cell-nowrap">
                                    {{ $label->rate !== null ? number_format((float) $label->rate, 2) : 'N/A' }}
                                    <div class="cell-sub">{{ $label->carrier ?: 'USPS' }}</div>
                                </td>
                                <td class="table_body_text_2 cell-nowrap">
                                    @if (!empty($label->tracking_number))
                                        <div class="sl-track" title="{{ $label->tracking_number }}">{{ $label->tracking_number }}</div>
                                    @else
                                        <div class="text-muted sl-track">N/A</div>
                                    @endif
                                    @if(!empty($trackingUrl))
                                        <a target="_blank" href="{{ $trackingUrl }}" class="usps-tracking-link-btn mt-1">
                                            <i class="fa fa-external-link"></i> View Tracking
                                        </a>
                                    @endif
                                </td>
                                <td class="table_body_text_2">
                                    <div class="sl-service" title="{{ $label->service ?: ($label->selected_rate ?: 'N/A') }}">{{ $label->service ?: ($label->selected_rate ?: 'N/A') }}</div>
                                    <div class="cell-sub">Est. {{ $label->estimated_days ?: 'N/A' }}</div>
                                </td>
                                <td class="table_body_text_2">
                                    <span class="usps-label-status {{ $labelStatus }}">{{ $labelStatusText }}</span>
                                </td>
                                <td class="table_body_text_2">
                                    <a href="{{ route('usps.label.manage', ['id' => $label->id]) }}"
                                       class="usps-label-btn usps-label-btn-primary">
                                        <i class="fa fa-tag"></i>
                                        {{ $labelStatus === 'draft' ? 'Create / Edit' : 'Manage Label' }}
                                    </a>
                                </td>
                                <td class="table_body_text_2 text-center">
                                    @if ($label->is_shipped == 1)
                                        <span class="badge badge-success p-2 rounded-4">Shipped</span>
                                    @else
                                        @can('edit shipping labels')
                                            <button type="button" class="badge btn btn-warning fullfill-label-btn p-2 rounded-4"
                                                data-order-id="{{ $label->id }}" title="Mark Shipment as Shipped">
                                                Shipment Ready
                                            </button>
                                        @else
                                            <span class="badge badge-warning p-2 rounded-4">Shipment Ready</span>
                                        @endcan
                                    @endif
                                </td>
                                @if (Gate::check('delete shipping labels'))
                                    <td class="table_body_text_2 text-center">
                                        <form action="{{ route('shipping_labels.destroy', $label->id) }}" method="POST"
                                            style="display:inline-block;" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger delete-btn" title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center table_body_text_2 p-4">No shipments found. Select orders on the Orders page to create shipments.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
        </div>
    </div>

    @include('pages.orders.view')
    @include('pages.shipping_labels.create_modal')
    @include('pages.shipping_labels.edit_modal')

    <script>
        const uspsBulkManageUrl = @json(route('usps.label.bulk-manage'));
        const uspsShippoExportUrl = @json(route('shipping_labels.export_shippo_csv'));
        const uspsShipmentOrderIds = @json(
            $shippingLabels->mapWithKeys(function ($label) {
                return [(string) $label->id => (int) $label->order_id];
            })
        );

        const uspsSelectedIds = Object.create(null);

        function normalizeUspsShipmentId(value) {
            const raw = String(value == null ? '' : value).trim();
            if (!/^\d+$/.test(raw)) return null;
            const id = parseInt(raw, 10);
            return id > 0 ? String(id) : null;
        }

        function addUspsShipmentSelection(value) {
            const id = normalizeUspsShipmentId(value);
            if (!id) return false;
            uspsSelectedIds[id] = true;
            return true;
        }

        function removeUspsShipmentSelection(value) {
            const id = normalizeUspsShipmentId(value);
            if (id) delete uspsSelectedIds[id];
        }

        function getUspsSelectedIds() {
            return Object.keys(uspsSelectedIds)
                .map(normalizeUspsShipmentId)
                .filter(function (id) { return id !== null; });
        }

        function syncUspsSelections() {
            const selected = getUspsSelectedIds();
            $('#usps_selected_count').text(selected.length);
            $('.usps-export-shippo-count').text(selected.length);

            if (selected.length > 0) {
                $('.js-export-selected-shippo').show();
            } else {
                $('.js-export-selected-shippo').hide();
            }

            $('.usps-label-select').each(function () {
                const id = normalizeUspsShipmentId(this.value);
                this.checked = !!(id && uspsSelectedIds[id]);
            });

            const $boxes = $('.usps-label-select').filter(function () { return $(this).closest('tr').is(':visible'); });
            const checkedCount = $boxes.filter(':checked').length;
            $('#usps_select_all')
                .prop('checked', $boxes.length > 0 && checkedCount === $boxes.length)
                .prop('indeterminate', checkedCount > 0 && checkedCount < $boxes.length);
        }

        function getSelectedShippoOrderIds() {
            const orderIds = [];
            getUspsSelectedIds().forEach(function (shipmentId) {
                const orderId = uspsShipmentOrderIds[String(shipmentId)];
                if (orderId && orderIds.indexOf(orderId) === -1) {
                    orderIds.push(orderId);
                }
            });
            return orderIds;
        }

        function openSelectedUspsLabelsPage() {
            const ids = getUspsSelectedIds();
            if (!ids.length) {
                Swal.fire('USPS Labels', 'Select at least one shipment first.', 'info');
                return;
            }

            const separator = uspsBulkManageUrl.indexOf('?') === -1 ? '?' : '&';
            const targetUrl = uspsBulkManageUrl + separator + 'ids=' + encodeURIComponent(ids.join(','));

            $('#usps_manage_selected_btn')
                .prop('disabled', true)
                .css('pointer-events', 'none');

            window.location.assign(targetUrl);
        }

        $(document).ready(function () {
            $('#addShippingLabelModal').on('shown.bs.modal', function () {
                $('.select2-create').select2({
                    width: '100%',
                    dropdownParent: $('#addShippingLabelModal'),
                    placeholder: 'Search for an order...'
                });
            });

            $(document).on('change', '.usps-label-select', function () {
                if (this.checked) {
                    addUspsShipmentSelection(this.value);
                } else {
                    removeUspsShipmentSelection(this.value);
                }
                syncUspsSelections();
            });

            $('#usps_select_all').on('change', function () {
                const checked = this.checked;
                $('.usps-label-select').filter(function () { return $(this).closest('tr').is(':visible'); }).each(function () {
                    if (checked) {
                        addUspsShipmentSelection(this.value);
                    } else {
                        removeUspsShipmentSelection(this.value);
                    }
                });
                syncUspsSelections();
            });

            syncUspsSelections();

            $(document).on('click', '.js-export-selected-shippo', function (e) {
                e.preventDefault();
                const selectedOrderIds = getSelectedShippoOrderIds();
                if (!selectedOrderIds.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Shipments Selected',
                        text: 'Select at least one shipment to export to Shippo.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                const $buttons = $('.js-export-selected-shippo');
                $.ajax({
                    url: uspsShippoExportUrl,
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order_ids: selectedOrderIds
                    },
                    beforeSend: function () {
                        $buttons.prop('disabled', true);
                        $('.main-loading').fadeIn('slow');
                    },
                    complete: function () {
                        $buttons.prop('disabled', false);
                        $('.main-loading').fadeOut('slow');
                    },
                    success: function (response) {
                        if (!response || typeof response.csv_content === 'undefined') {
                            Swal.fire('Export Failed', 'Shippo CSV content was not returned.', 'error');
                            return;
                        }
                        const blob = new Blob([response.csv_content], { type: 'text/csv;charset=utf-8;' });
                        const url = URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = 'shippo_orders.csv';
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    },
                    error: function (xhr) {
                        const payload = xhr.responseJSON || {};
                        Swal.fire('Shippo Export Failed', payload.error || payload.message || 'An error occurred while exporting.', 'error');
                    }
                });
            });

            $('.delete-btn').on('click', function () {
                var form = $(this).closest('form');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#47D6B6',
                    cancelButtonColor: '#B3B3B3',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            var urlParams = new URLSearchParams(window.location.search);
            var selectOrder = urlParams.get('order_id');
            if (selectOrder) {
                $('#order_id').val(selectOrder).trigger('change');
                $('#addShippingLabelModal').modal('show');
            }
        });
    </script>

    <script>
        // ===== Search (filters the rows already on the page — no extra server call needed) =====
        $(document).ready(function () {
            var $rows = $('#shipping_labels_body > tr').has('.usps-label-select');
            var colCount = $('#shipping_labels_table thead th').length;
            var $noMatch = $('<tr class="sl-no-match" style="display: none;"><td colspan="' + colCount +
                '" class="text-center table_body_text_2 p-4">No shipments match your search.</td></tr>');
            $('#shipping_labels_body').append($noMatch);

            function filterShippingLabels() {
                var term = $.trim($('#usps_label_search').val()).toLowerCase();
                var shown = 0;
                $rows.each(function () {
                    var match = term === '' || $(this).text().replace(/\s+/g, ' ').toLowerCase().indexOf(term) !== -1;
                    $(this).toggle(match);
                    if (match) shown++;
                });
                $noMatch.toggle($rows.length > 0 && shown === 0);
                syncUspsSelections();
            }

            var searchTimer;
            $('#usps_label_search').on('input', function () {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(filterShippingLabels, 200);
            });

            // Fade the "Manage Selected Labels" button when nothing is selected
            function updateManageButton() {
                $('#usps_manage_selected_btn').toggleClass('is-empty', getUspsSelectedIds().length === 0);
            }
            $(document).on('change', '.usps-label-select, #usps_select_all', updateManageButton);
            updateManageButton();
        });
    </script>


@endsection
