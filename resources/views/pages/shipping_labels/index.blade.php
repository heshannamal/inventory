@extends('layouts.app')

@section('content')

    <style>
        .main_filter_card {
            padding: 5px;
            border-radius: initial;
            border: unset;
        }

        .gray_button {
            background-color: #EFF1F4;
            border: 1px solid #D6D8DA;
            padding: 5px 11px;
            box-shadow: 0px 3px 8px 0px #9CA7A729;
            border-radius: 5px;
            color: #5C656D !important;
            text-decoration: none !important;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .gray_button:hover {
            background-color: #e4e7ec;
            color: #333F48 !important;
        }

        .green_button {
            background-color: #47D6B6;
            padding: 6px 12px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            border-radius: 5px;
            color: #FFFFFF !important;
            border: unset;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .green_button:hover {
            color: #FFFFFF !important;
            background-color: #3bbfa1;
        }

        .table_header_text {
            border: unset;
            background-color: #333F48 !important;
            color: white !important;
            font-size: 11px;
            font-weight: 400;
            white-space: nowrap;
        }

        .table_body_text_2 {
            color: #14191D !important;
            font-size: 12px;
            font-weight: 400;
            border: unset !important;
            vertical-align: middle !important;
        }

        .text_link {
            color: #14191D;
            font-weight: 600;
            text-decoration: unset;
        }

        .text_link:hover {
            color: #17a589;
            text-decoration: underline;
        }

        .usps-label-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding-bottom: 12px;
            border-bottom: 1px solid #D6D8DA;
        }

        .usps-label-bulk-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .usps-label-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 5px 10px;
            border: 1px solid #dedede;
            border-radius: 6px;
            background: #fff;
            color: #333F48 !important;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none !important;
            white-space: nowrap;
            cursor: pointer;
        }

        .usps-label-btn:hover {
            border-color: #17a589;
            color: #17a589 !important;
        }

        .usps-label-btn-primary {
            background: #17a589;
            border-color: #17a589;
            color: #fff !important;
        }

        .usps-label-btn-primary:hover {
            background: #12836e;
            border-color: #12836e;
            color: #fff !important;
        }

        .usps-label-btn-shippo {
            background: #333F48;
            border-color: #333F48;
            color: #fff !important;
        }

        .usps-label-btn-shippo:hover {
            background: #252f36;
            color: #fff !important;
        }

        .usps-label-checkbox {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .usps-label-status {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 14px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .usps-label-status.draft {
            background: #f3f4f6;
            color: #6b7280;
        }

        .usps-label-status.created {
            background: rgba(23, 165, 137, .14);
            color: #117a65;
        }

        .usps-label-status.canceled {
            background: #fee2e2;
            color: #991b1b;
        }

        .usps-label-status.refund_requested {
            background: #fff7d6;
            color: #92400e;
        }

        .usps-label-status.review_required,
        .usps-label-status.edit_review,
        .usps-label-status.creating,
        .usps-label-status.legacy {
            background: #fff1e6;
            color: #9a3412;
        }

        .usps-tracking-link-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 5px;
            border: 1px solid #d9eee8;
            background: #f6fffc;
            color: #117a65 !important;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none !important;
            white-space: nowrap;
        }

        .usps-tracking-link-btn:hover {
            background: #e8f8f3;
            border-color: #17a589;
        }

        .select2-container--default .select2-selection--single {
            height: 31px;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 29px;
            padding-left: 8px;
            font-size: 12px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 29px;
        }

        .select2-container {
            width: 100% !important;
        }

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

        address {
            margin-bottom: 0;
        }
    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">Shipping Labels</span>
        </div>
    @endsection

    <div class="col-lg-12" style="margin-top: 15px;">
        <div class="card main_filter_card" style="padding: 14px;">
            <div class="usps-label-toolbar">
                <div style="font-size: 12px; color: #5C656D; font-weight: 600;">
                    <span id="usps_selected_count">0</span> selected
                </div>

                <div class="usps-label-bulk-actions">
                    <button type="button"
                            class="usps-label-btn usps-label-btn-primary"
                            id="usps_manage_selected_btn"
                            onclick="openSelectedUspsLabelsPage()">
                        <i class="fa fa-tags"></i> Manage Selected Labels
                    </button>

                    {{-- <button type="button"
                            class="usps-label-btn usps-label-btn-shippo js-export-selected-shippo"
                            id="usps_export_shippo_btn"
                            style="display: none;">
                        <i class="fa fa-download"></i>
                        Export Shippo (<span class="usps-export-shippo-count">0</span>)
                    </button> --}}

                    <a href="{{ route('usps.labels.import') }}" class="gray_button">
                        <i class="fa fa-upload"></i> Import USPS Labels
                    </a>

                    @can('create shipping labels')
                        <button type="button" class="green_button" data-bs-toggle="modal"
                            data-bs-target="#addShippingLabelModal">
                            <i class="fa fa-plus"></i> Add Shipment
                        </button>
                    @endcan
                </div>
            </div>

            <div class="recent_order" style="padding: 16px 6px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="shipping_labels_table" style="min-width: 100%;">
                    <thead style="background-color: #333F48;">
                        <tr>
                            <th scope="col" class="table_header_text text-center" style="width: 38px;">
                                <input type="checkbox" id="usps_select_all" class="usps-label-checkbox">
                            </th>
                            <th scope="col" class="table_header_text">Order ID</th>
                            <th scope="col" class="table_header_text">Shipping Name</th>
                            <th scope="col" class="table_header_text">Created Date</th>
                            <th scope="col" class="table_header_text">Carrier</th>
                            <th scope="col" class="table_header_text">Rate ($)</th>
                            <th scope="col" class="table_header_text">Tracking No</th>
                            <th scope="col" class="table_header_text">Tracking Link</th>
                            <th scope="col" class="table_header_text">Service</th>
                            <th scope="col" class="table_header_text">Estimate Days</th>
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
                                $labelStatusText = ucwords(str_replace('_', ' ', $labelStatus));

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
                                <td class="table_body_text_2">
                                    <a href="javascript:void(0);" class="text_link view-order" data-id="{{ $label->order_id }}">
                                        #{{ $displayOrderNo }}
                                    </a>
                                </td>
                                <td class="table_body_text_2">{{ $label->shipping_name ?: 'N/A' }}</td>
                                <td class="table_body_text_2">
                                    {{ \Carbon\Carbon::parse($label->created_at)->format('m/d/Y') }}
                                </td>
                                <td class="table_body_text_2">{{ $label->carrier ?: 'USPS' }}</td>
                                <td class="table_body_text_2">
                                    {{ $label->rate !== null ? number_format((float) $label->rate, 2) : 'N/A' }}
                                </td>
                                <td class="table_body_text_2" style="font-size: 11px;">
                                    {{ $label->tracking_number ?: 'N/A' }}
                                </td>
                                <td class="table_body_text_2">
                                    @if(!empty($trackingUrl))
                                        <a target="_blank" href="{{ $trackingUrl }}" class="usps-tracking-link-btn">
                                            <i class="fa fa-external-link"></i> View Tracking
                                        </a>
                                    @else
                                        <span class="text-muted" style="font-size: 11px;">N/A</span>
                                    @endif
                                </td>
                                <td class="table_body_text_2">{{ $label->service ?: ($label->selected_rate ?: 'N/A') }}</td>
                                <td class="table_body_text_2">{{ $label->estimated_days ?: 'N/A' }}</td>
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
                                <td colspan="14" class="text-center table_body_text_2 p-4">No shipments found. Select orders on the Orders page to create shipments.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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

            const $boxes = $('.usps-label-select');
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
                $('.usps-label-select').each(function () {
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

@endsection
