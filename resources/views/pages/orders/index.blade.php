@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">Orders</span>
    </div>
@endsection

@section('content')

    <style>
        /* Cards */
        .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
        .op-card + .op-card { margin-top: 12px; }
        .op-list { min-height: calc(100vh - 230px); }
        .link_btn { font-size: 14px; }

        /* Filter chips */
        .op-chip {
            --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
            display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
            background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px;
            font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
        }
        .op-chip:focus-within { border-color: #47D6B6; }
        .op-chip input, .op-chip select { border: 0; outline: 0; padding: 0; background-color: transparent; font-size: 13px; color: #333F48; cursor: pointer; }
        .op-chip select { appearance: none; max-width: 150px; padding-right: 14px; background: var(--chev) right center / 9px no-repeat; }
        .op-chip input::-webkit-calendar-picker-indicator { width: 9px; height: 9px; margin-left: 4px; background: var(--chev) center / 9px no-repeat; }

        /* Search */
        .op-search { position: relative; width: 280px; max-width: 100%; }
        .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
        .op-search input { width: 100%; padding: 6px 6px 6px 22px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
        .op-search input:focus { border-bottom-color: #47D6B6; }

        .shipping_label_button { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; background: #333F48; color: #fff; border: 0; font-size: 14px; white-space: nowrap; }

        /* Tables (also used by the Create Order popup) */
        .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
        .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 10px !important; border: 0 !important; vertical-align: middle !important; white-space: nowrap; }
        .op-table { min-width: 0; margin: 0; }
        @media (max-width: 1400px) { .op-table .table_header_text { white-space: normal; line-height: 1.25; } }   /* long headers may use 2 lines on small laptops */
        .op-table input[type="checkbox"] { accent-color: #47D6B6; }
        /* bigger than the global 12px button text */
        .op-btn, #createOrderModal .green_button, #createOrderModal .gray_button { font-size: 14px !important; padding: 7px 14px !important; }
        .text_link { color: #14191D; font-weight: 600; text-decoration: none; }

        /* Status pills */
        .paid_card, .pending_card, .unfulfilled_card, .withdrawn_card { display: inline-block; padding: 2px 10px; border: 1px solid; border-radius: 20px; font-size: 12px; }
        .paid_card { color: #3BAA6B; background: #E8F8EE; border-color: #CDEFD9; }
        .pending_card, .unfulfilled_card { color: #E0A800; background: #FFF6D6; border-color: #FBE6A2; }
        .withdrawn_card { color: #7A8187; background: #EFF0F1; border-color: #E1E3E5; }

        /* Pagination */
        #pagination_container .page-link { color: #5C656D; font-size: 13px; }
        #pagination_container .active .page-link { background: #47D6B6; border-color: #47D6B6; color: #fff; }

        /* ===== Filters: label on top, field below (fits every screen size) ===== */
        .op-filters { display: grid !important; grid-template-columns: repeat(6, minmax(0, 1fr)) auto; gap: 10px 12px !important; align-items: end; }
        .op-field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
        .op-field > label { margin: 0; font-size: 12px; font-weight: 600; color: #5C656D; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .op-field input, .op-field select {
            width: 100%; height: 34px; padding: 0 10px; border: 1px solid #D6D8DA; border-radius: 6px;
            background-color: #fff; font-size: 13px; color: #14191D; outline: 0; cursor: pointer;
        }
        .op-field select {
            appearance: none; padding-right: 28px; text-overflow: ellipsis;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E") right 10px center / 10px no-repeat;
        }
        .op-field input:focus, .op-field select:focus { border-color: #47D6B6; }
        .op-filters #clear_filters {
            display: inline-flex; align-items: center; justify-content: center; height: 34px; margin: 0 !important; padding: 0 12px !important;
            border: 1px solid #D6D8DA !important; border-radius: 6px !important; background: #fff !important; font-size: 12px !important; white-space: nowrap;
        }
        .op-filters #clear_filters:hover { border-color: #E5484D !important; color: #E5484D !important; }
        /* small laptops / tablets: 3 per row, Clear Filters on its own line at the right */
        @media (max-width: 1199.98px) {
            .op-filters { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .op-filters #clear_filters { grid-column: 1 / -1; justify-self: end; }
        }
        /* phones: 2 per row, then 1 per row */
        @media (max-width: 767.98px) { .op-filters { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 479.98px) { .op-filters { grid-template-columns: 1fr; } .op-filters #clear_filters { justify-self: stretch; } }
    </style>

    {{-- ===== Filters: label on top, field below ===== --}}
    <div class="op-card op-filters">
        <div class="op-field">
            <label for="start_date">Start Date</label>
            <input type="date" id="start_date" name="start_date">
        </div>
        <div class="op-field">
            <label for="end_date">End Date</label>
            <input type="date" id="end_date" name="end_date">
        </div>
        <div class="op-field">
            <label for="sales_channel">Sales Channel</label>
            <select id="sales_channel">
                <option value="all">All</option>
                @foreach ($salesChannels as $salesChannel)
                    <option value="{{ $salesChannel->id }}">{{ $salesChannel->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="op-field">
            <label for="payment_status">Payment Status</label>
            <select id="payment_status">
                <option value="all">All</option>
                <option value="0">Not Paid</option>
                <option value="1">Paid</option>
                <option value="2">Partially Paid</option>
                <option value="3">Refunded</option>
            </select>
        </div>
        <div class="op-field">
            <label for="status">Order Status</label>
            <select id="status">
                <option value="all">All</option>
                <option value="0">Unfulfilled</option>
                <option value="1">Fulfilled</option>
            </select>
        </div>
        <div class="op-field">
            <label for="delivery_method">Delivery Method</label>
            <select id="delivery_method">
                <option value="all">All</option>
                @foreach ($shippingMethods as $method)
                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="button" id="clear_filters" title="Clear Filters"
            class="btn btn-link link_btn text-dark text-uppercase fw-bold text-decoration-none">
            <i class="fa-solid fa-xmark me-1"></i><span class="op-clear-text">Clear Filters</span>
        </button>
    </div>

    {{-- ===== Orders list ===== --}}
    <div class="op-card op-list">
        <div class="row g-2 align-items-center pb-3">
            <div class="col-6 col-md-4">
                <span class="orders_count text-secondary" style="font-size: 15px;">0 Orders</span>
            </div>

            <div class="col-12 col-md-4 order-last order-md-0 d-flex justify-content-center">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="search_input" placeholder="Order Search" autocomplete="off">
                </div>
            </div>

            <div class="col-6 col-md-4 d-flex justify-content-end flex-wrap gap-2">
                @can('manage orders')
                    <button type="button" id="btn_create_shipment" class="shipping_label_button op-btn create_shipment_btn text-uppercase"
                        style="display: none;">
                        <i class="fa fa-plus"></i> Create Shipment <span class="checked_order_count">(0)</span>
                    </button>
                    {{-- <button type="button" id="btn_export_shippo_csv" class="gray_button export_shippo_csv_btn" style="display: none;">
                        <i class="fa fa-download"></i> Export Shippo <span class="checked_order_count">(0)</span>
                    </button> --}}
                    <button type="button" class="green_button op-btn text-uppercase" data-bs-toggle="modal"
                        data-bs-target="#createOrderModal">
                        <i class="fa fa-plus"></i> Create Order
                    </button>
                @endcan
            </div>
        </div>

        <div class="recent_order overflow-auto">
            <table class="table op-table" id="recent_pending_table">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text text-center" style="width: 40px;">
                            <input type="checkbox" id="select_all_orders" style="cursor: pointer;">
                        </th>
                        <th scope="col" class="table_header_text">Order</th>
                        <th scope="col" class="table_header_text">Customer</th>
                        <th scope="col" class="table_header_text text-end">Total Amount ($)</th>
                        <th scope="col" class="table_header_text">Items</th>
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text">Fulfillment Status</th>
                        <th scope="col" class="table_header_text">Delivery Method</th>
                        <th scope="col" class="table_header_text">Shipment</th>
                    </tr>
                </thead>
                <tbody id="orders_table_body">
                    <tr>
                        <td colspan="9" class="text-center table_body_text_2 p-3">
                            <span class="spinner-border spinner-border-sm" role="status"></span> Loading...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="pagination_container" class="d-flex justify-content-end mt-3"></div>
    </div>

    @include('pages.orders.view')
    @include('pages.orders.create_order_modal')

    <script>
        $(document).ready(function () {
            let currentPage = 1;

            function getSelectedOrderIds() {
                return [...new Set(
                    $('.order_checkbox:checked:not(:disabled)')
                        .map(function () { return parseInt($(this).val(), 10); })
                        .get()
                        .filter(function (id) { return !isNaN(id) && id > 0; })
                )];
            }

            function updateShippingLabelButtonVisibility() {
                var totalCheckboxes = $('.order_checkbox:not(:disabled)').length;
                var checkedCount = $('.order_checkbox:checked:not(:disabled)').length;

                $('.checked_order_count').text('(' + checkedCount + ')');

                if (checkedCount > 0) {
                    $('.create_shipment_btn').show();
                    $('.export_shippo_csv_btn').show();
                } else {
                    $('.create_shipment_btn').hide();
                    $('.export_shippo_csv_btn').hide();
                }

                if (totalCheckboxes > 0 && checkedCount === totalCheckboxes) {
                    $('#select_all_orders').prop('checked', true).prop('indeterminate', false);
                } else if (checkedCount > 0) {
                    $('#select_all_orders').prop('checked', false).prop('indeterminate', true);
                } else {
                    $('#select_all_orders').prop('checked', false).prop('indeterminate', false);
                }
            }

            function loadOrders(page) {
                page = page || 1;
                currentPage = page;

                var startDate      = $('#start_date').val();
                var endDate        = $('#end_date').val();
                var paymentStatus  = $('#payment_status').val();
                var salesChannel   = $('#sales_channel').val();
                var status         = $('#status').val();
                var deliveryMethod = $('#delivery_method').val();
                var search         = $('#search_input').val();

                $('#select_all_orders').prop('checked', false).prop('indeterminate', false);
                $('.create_shipment_btn, .export_shippo_csv_btn').hide();

                $('#orders_table_body').html(
                    '<tr><td colspan="9" class="text-center table_body_text_2 p-3">' +
                    '<span class="spinner-border spinner-border-sm" role="status"></span> Loading...</td></tr>'
                );

                $.ajax({
                    url: "{{ route('orders.api.get_orders') }}",
                    type: 'GET',
                    data: {
                        page:           page,
                        start_date:     startDate,
                        end_date:       endDate,
                        payment_status: paymentStatus,
                        sales_channel:  salesChannel,
                        status:         status,
                        delivery_method: deliveryMethod,
                        search:         search
                    },
                    success: function (response) {
                        $('.orders_count').text(response.total + ' Orders');

                        var tbody = $('#orders_table_body');
                        tbody.empty();

                        if (response.data.length === 0) {
                            tbody.append(
                                '<tr><td colspan="9" class="text-center table_body_text_2 p-3">No orders found</td></tr>'
                            );
                        } else {
                            $.each(response.data, function (index, item) {
                                var shipmentUnavailable = item.can_create_shipment === false || item.has_shipment || item.is_shopify_pos;
                                var disabledAttr = shipmentUnavailable
                                    ? (item.is_shopify_pos ? ' disabled title="Shopify POS: no shipment required"' : ' disabled title="Shipment already created"')
                                    : '';
                                var cursorStyle = shipmentUnavailable ? 'not-allowed' : 'pointer';
                                var tr =
                                    '<tr style="border-bottom: 1px solid #DEDEDE;">' +
                                        '<td scope="col" class="table_body_text_2 text-center" style="vertical-align: middle; text-align: center; width: 40px;">' +
                                            '<input type="checkbox" class="order_checkbox" value="' + item.id + '" style="cursor: ' + cursorStyle + '; width: 16px; height: 16px;"' + disabledAttr + '>' +
                                        '</td>' +
                                        '<td scope="col" class="table_body_text_2 cell-nowrap">' +
                                            '<a href="javascript:void(0);" class="text_link view-order" data-id="' + item.id + '">' +
                                                item.order_number +
                                            '</a>' +
                                            '<div class="cell-sub">' + item.date + '</div>' +
                                        '</td>' +
                                        '<td scope="col" class="table_body_text_2">' +
                                            '<div>' + item.customer + '</div>' +
                                            '<div class="cell-sub">' + item.sales_channel + '</div>' +
                                        '</td>' +
                                        '<td scope="col" class="table_body_text_2 cell-nowrap" style="text-align: right;">' + item.sub_total + '</td>' +
                                        '<td scope="col" class="table_body_text_2 cell-nowrap">' + item.items_count + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.payment_status_html + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.fulfillment_status_html + '</td>' +
                                        '<td scope="col" class="table_body_text_2 cell-nowrap">' + item.delivery_method + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.shipment_status_html + '</td>' +
                                    '</tr>';
                                tbody.append(tr);
                            });
                        }

                        $('#select_all_orders').prop('checked', false).prop('indeterminate', false);
                        updateShippingLabelButtonVisibility();

                        renderPagination(response);
                    },
                    error: function (xhr) {
                        $('#orders_table_body').html(
                            '<tr><td colspan="9" class="text-center table_body_text_2 p-3 text-danger">Error loading orders. Please try again.</td></tr>'
                        );
                        $('#select_all_orders').prop('checked', false).prop('indeterminate', false);
                        updateShippingLabelButtonVisibility();
                        console.log(xhr.responseText);
                    }
                });
            }

            function renderPagination(response) {
                var container = $('#pagination_container');
                container.empty();

                if (response.last_page <= 1) return;

                var html = '<ul class="pagination pagination-sm">';

                // Prev
                if (response.current_page > 1) {
                    html += '<li class="page-item"><a class="page-link" href="#" data-page="' + (response.current_page - 1) + '">&laquo;</a></li>';
                } else {
                    html += '<li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>';
                }

                // Page numbers (show up to 7 around current page)
                var startPage = Math.max(1, response.current_page - 3);
                var endPage   = Math.min(response.last_page, response.current_page + 3);

                if (startPage > 1) {
                    html += '<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>';
                    if (startPage > 2) {
                        html += '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
                    }
                }

                for (var i = startPage; i <= endPage; i++) {
                    if (i === response.current_page) {
                        html += '<li class="page-item active"><a class="page-link" href="#">' + i + '</a></li>';
                    } else {
                        html += '<li class="page-item"><a class="page-link" href="#" data-page="' + i + '">' + i + '</a></li>';
                    }
                }

                if (endPage < response.last_page) {
                    if (endPage < response.last_page - 1) {
                        html += '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
                    }
                    html += '<li class="page-item"><a class="page-link" href="#" data-page="' + response.last_page + '">' + response.last_page + '</a></li>';
                }

                // Next
                if (response.current_page < response.last_page) {
                    html += '<li class="page-item"><a class="page-link" href="#" data-page="' + (response.current_page + 1) + '">&raquo;</a></li>';
                } else {
                    html += '<li class="page-item disabled"><a class="page-link" href="#">&raquo;</a></li>';
                }

                html += '</ul>';
                container.html(html);
            }

            // Order checkbox events
            $(document).on('change', '.order_checkbox:not(:disabled)', function () {
                updateShippingLabelButtonVisibility();
            });

            $('#select_all_orders').on('change', function () {
                var isChecked = $(this).is(':checked');
                $('.order_checkbox:not(:disabled)').prop('checked', isChecked);
                updateShippingLabelButtonVisibility();
            });

            // Bulk Create USPS Shipments
            $(document).on('click', '.create_shipment_btn', function (e) {
                e.preventDefault();

                var selectedOrders = getSelectedOrderIds();
                if (selectedOrders.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Orders Selected',
                        text: 'Please select at least one order that requires a shipment.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                Swal.fire({
                    icon: 'question',
                    title: 'Create USPS Shipments?',
                    text: 'Create shipment records for ' + selectedOrders.length + ' selected order(s)? Labels can then be reviewed and purchased on the Shipping Labels page.',
                    showCancelButton: true,
                    confirmButtonColor: '#47D6B6',
                    cancelButtonColor: '#B3B3B3',
                    confirmButtonText: 'Yes, create',
                    cancelButtonText: 'Cancel'
                }).then(function (result) {
                    if (!result.isConfirmed && !result.value) {
                        return;
                    }

                    $.ajax({
                        url: '{{ route("usps.create_shipments_bulk") }}',
                        method: 'POST',
                        dataType: 'json',
                        data: {
                            _token: '{{ csrf_token() }}',
                            order_ids: selectedOrders
                        },
                        beforeSend: function () {
                            $('.create_shipment_btn').prop('disabled', true);
                            $('.main-loading').fadeIn('slow');
                        },
                        complete: function () {
                            $('.create_shipment_btn').prop('disabled', false);
                            $('.main-loading').fadeOut('slow');
                        },
                        success: function (response) {
                            var hasErrors = Array.isArray(response.errors) && response.errors.length > 0;
                            var details = hasErrors
                                ? '<br><div class="text-start mt-2 p-2 rounded" style="background:#fff7e6;max-height:200px;overflow:auto;font-size:12px;">' +
                                    response.errors.map(function (err) { return $('<div>').text(err).html(); }).join('<br>') +
                                  '</div>'
                                : '';

                            Swal.fire({
                                icon: hasErrors ? 'warning' : 'success',
                                title: hasErrors ? 'Shipments Partially Created' : 'Shipments Created',
                                html: (response.message || 'Shipment creation completed.') + details,
                                showCancelButton: response.created_count > 0,
                                confirmButtonColor: '#47D6B6',
                                confirmButtonText: response.created_count > 0 ? 'Go to Shipping Labels' : 'OK',
                                cancelButtonText: 'Stay Here'
                            }).then(function (res) {
                                if (response.created_count > 0 && (res.isConfirmed || res.value)) {
                                    window.location.href = '{{ route("shipping_labels.index") }}';
                                } else {
                                    loadOrders(currentPage);
                                }
                            });
                        },
                        error: function (xhr) {
                            var payload = xhr.responseJSON || {};
                            var message = payload.message || 'An error occurred while creating shipments.';
                            var errors = Array.isArray(payload.errors) ? payload.errors : [];
                            var details = errors.length
                                ? '<br><div class="text-start mt-2 p-2 rounded" style="background:#fff1f1;max-height:200px;overflow:auto;font-size:12px;">' +
                                    errors.map(function (err) { return $('<div>').text(err).html(); }).join('<br>') +
                                  '</div>'
                                : '';

                            Swal.fire({
                                icon: 'error',
                                title: 'Shipment Creation Failed',
                                html: message + details,
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                });
            });

            // Bulk Export Shippo CSV from Orders Page
            $(document).on('click', '.export_shippo_csv_btn', function (e) {
                e.preventDefault();

                var selectedOrders = getSelectedOrderIds();
                if (selectedOrders.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Orders Selected',
                        text: 'Please select at least one order to export.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                $.ajax({
                    url: '{{ route("shipping_labels.export_shippo_csv") }}',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order_ids: selectedOrders
                    },
                    beforeSend: function () {
                        $('.export_shippo_csv_btn').prop('disabled', true);
                        $('.main-loading').fadeIn('slow');
                    },
                    complete: function () {
                        $('.export_shippo_csv_btn').prop('disabled', false);
                        $('.main-loading').fadeOut('slow');
                    },
                    success: function (response) {
                        if (!response || typeof response.csv_content === 'undefined') {
                            Swal.fire('Export Failed', 'Shippo CSV content was not returned.', 'error');
                            return;
                        }
                        var blob = new Blob([response.csv_content], { type: 'text/csv;charset=utf-8;' });
                        var url = URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;
                        a.download = 'shippo_orders.csv';
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    },
                    error: function (xhr) {
                        var payload = xhr.responseJSON || {};
                        Swal.fire('Export Failed', payload.error || payload.message || 'An error occurred while exporting CSV.', 'error');
                    }
                });
            });

            // Pagination click
            $(document).on('click', '.page-link', function (e) {
                e.preventDefault();
                var page = $(this).data('page');
                if (page) {
                    loadOrders(page);
                }
            });

            // Filter change events
            $('#start_date, #end_date, #payment_status, #sales_channel, #status, #delivery_method').on('change', function () {
                loadOrders(1);
            });

            // Search with debounce
            var searchTimeout;
            $('#search_input').on('keyup', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function () {
                    loadOrders(1);
                }, 500);
            });

            // Clear filters
            $('#clear_filters').on('click', function () {
                $('#start_date').val('');
                $('#end_date').val('');
                $('#payment_status').val('all');
                $('#sales_channel').val('all');
                $('#status').val('all');
                $('#delivery_method').val('all');
                $('#search_input').val('');
                loadOrders(1);
            });

            // Initial load
            loadOrders(1);
        });
    </script>

@endsection