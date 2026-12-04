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
            border-radius: 5px;
            color: #5C656D;
        }

        .green_button {
            background-color: #47D6B6;
            padding: 5px 10px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            border-radius: 5px;
            color: #FFFFFF;
            border: unset;
        }

        .red_button {
            background-color: #dc3545;
            padding: 4px 10px;
            box-shadow: 0px 3px 8px 0px #dc354529;
            border-radius: 5px;
            color: #FFFFFF;
            border: unset;
            cursor: pointer;
        }

        .shipping_label_button {
            background-color: #333F48;
            padding: 5px 10px;
            box-shadow: 0px 3px 16px 0px #333F4829;
            border-radius: 5px;
            color: #FFFFFF;
            border: unset;
            cursor: pointer;
            white-space: nowrap;
        }

        .shipping_label_button:hover {
            background-color: #252f36;
        }

        .table_header_text {
            border: unset;
            background-color: #333F48 !important;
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

        address {
            margin-bottom: 0;
        }

        @media(max-width: 768px) {
            .order_serach_div {
                width: 75%;
            }

            .order_count_div {
                width: 25%;
            }
        }

        /* End modal Css */
    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">Orders</span>
        </div>
    @endsection

    <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row" style="margin: unset">
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Start Date | </span>
                        <input type="date" id="start_date" name="start_date" class="filter_text col-sm-7 p-0"
                            style="border: none; outline: none; background: transparent;">
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">End Date | </span>
                        <input type="date" id="end_date" name="end_date" class="filter_text col-sm-7 p-0"
                            style="border: none; outline: none; background: transparent;">
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Sales Channel |</span>
                        <select class="filter_text col-sm-7 p-0" name="" id="sales_channel" style="border: none; outline: none; background: transparent;">
                            <option class="filter_text" value="all">All</option>
                            @foreach ($salesChannels as $salesChannel)
                                <option class="filter_text" value="{{ $salesChannel->id }}">{{ $salesChannel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Payment Status |</span>
                        <select class="filter_text col-sm-7 p-0" name="" id="payment_status" style="border: none; outline: none; background: transparent;">
                            <option class="filter_text" value="all">All</option>
                            <option class="filter_text" value="0">Not Paid</option>
                            <option class="filter_text" value="1">Paid</option>
                            <option class="filter_text" value="2">Partially Paid</option>
                            <option class="filter_text" value="3">Refunded</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Order Status |</span>
                        <select class="filter_text col-sm-7 p-0" name="" id="status" style="border: none; outline: none; background: transparent;">
                            <option class="filter_text" value="all">All</option>
                            <option class="filter_text" value="0">Unfulfilled</option>
                            <option class="filter_text" value="1">Fulfilled</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Delivery Method |</span>
                        <select class="filter_text col-sm-7 p-0" name="" id="delivery_method" style="border: none; outline: none; background: transparent;">
                            <option class="filter_text" value="all">All</option>
                            @foreach($shippingMethods as $method)
                                <option class="filter_text" value="{{ $method->id }}">{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-12 col-sm-12 justify-content-end mb-1 mt-1 d-flex align-items-center padding_5px_lr" style="cursor: pointer;" id="clear_filters">
                    <div class="filter_card" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text pointer_cursor">X Clear filters</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 15px;">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row"
                style="display: flex; align-items: center; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-md-12 col-sm-12 d-block d-md-none mb-3">
                    @can('manage orders')
                    <div class="d-flex align-items-center justify-content-end gap-2 flex-wrap">
                        <button type="button" class="shipping_label_button create_shipment_btn"
                            style="display: none;">
                            <i class="fa fa-plus me-1"></i>Create Shipment <span class="checked_order_count">(0)</span>
                        </button>
                        <button type="button" class="gray_button export_shippo_csv_btn"
                            style="display: none; white-space: nowrap;">
                            <i class="fa fa-download me-1"></i>Export Shippo <span class="checked_order_count">(0)</span>
                        </button>
                        <button type="button" class="green_button" data-bs-toggle="modal"
                            data-bs-target="#createOrderModal" style="white-space: nowrap;">
                            Create Order
                        </button>
                    </div>
                    @endcan
                </div>
                <div class="col-md-2 col-sm-4 order_count_div">
                    <span class="font_13_gray orders_count">0 Orders</span>
                </div>
                <div class="col-md-5 col-sm-8 d-flex align-items-center order_serach_div ">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" id="search_input" class="form-control" placeholder="Search orders..."
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>
                <div class="col-md-5 col-sm-8 d-none d-md-block">
                    @can('manage orders')
                    <div class="d-flex align-items-center justify-content-end gap-2 flex-wrap">
                        <button type="button" id="btn_create_shipment"
                            class="shipping_label_button create_shipment_btn" style="display: none;">
                            <i class="fa fa-plus me-1"></i>Create Shipment <span class="checked_order_count">(0)</span>
                        </button>
                        {{-- <button type="button" id="btn_export_shippo_csv"
                            class="gray_button export_shippo_csv_btn" style="display: none; white-space: nowrap;">
                            <i class="fa fa-download me-1"></i>Export Shippo <span class="checked_order_count">(0)</span>
                        </button> --}}
                        <button type="button" class="green_button" data-bs-toggle="modal"
                            data-bs-target="#createOrderModal" style="white-space: nowrap;">
                            Create Order
                        </button>
                    </div>
                    @endcan
                </div>
            </div>

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text" style="width: 40px; text-align: center; vertical-align: middle;">
                            <input type="checkbox" id="select_all_orders" style="cursor: pointer; width: 16px; height: 16px;">
                        </th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Date</th>
                        <th scope="col" class="table_header_text">Sales Channel</th>
                        <th scope="col" class="table_header_text">Customer</th>
                        <th scope="col" class="table_header_text" style="text-align: right;"> Total Amount ($)</th>
                        <th scope="col" class="table_header_text">Items</th>
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text"> Fulfillment Status</th>
                        <th scope="col" class="table_header_text"> Delivery Method</th>
                        <th scope="col" class="table_header_text"> Shipment</th>
                    </thead>

                    <tbody id="orders_table_body">
                        <tr>
                            <td colspan="11" class="text-center table_body_text_2 p-3">
                                <span class="spinner-border spinner-border-sm" role="status"></span> Loading...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="pagination_container" style="display: flex; justify-content: flex-end; margin-top: 15px;">
            </div>
        </div>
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
                    '<tr><td colspan="11" class="text-center table_body_text_2 p-3">' +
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
                                '<tr><td colspan="11" class="text-center table_body_text_2 p-3">No orders found</td></tr>'
                            );
                        } else {
                            $.each(response.data, function (index, item) {
                                var disabledAttr = item.has_shipment ? ' disabled title="Shipment already created"' : '';
                                var cursorStyle = item.has_shipment ? 'not-allowed' : 'pointer';
                                var tr =
                                    '<tr style="border-bottom: 1px solid #DEDEDE;">' +
                                        '<td scope="col" class="table_body_text_2 text-center" style="vertical-align: middle; text-align: center; width: 40px;">' +
                                            '<input type="checkbox" class="order_checkbox" value="' + item.id + '" style="cursor: ' + cursorStyle + '; width: 16px; height: 16px;"' + disabledAttr + '>' +
                                        '</td>' +
                                        '<td scope="col" class="table_body_text_2">' +
                                            '<a href="javascript:void(0);" class="text_link view-order" data-id="' + item.id + '">' +
                                                item.order_number +
                                            '</a>' +
                                        '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.date + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.sales_channel + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.customer + '</td>' +
                                        '<td scope="col" class="table_body_text_2" style="text-align: right;">' + item.sub_total + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.items_count + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.payment_status_html + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.fulfillment_status_html + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.delivery_method + '</td>' +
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
                            '<tr><td colspan="11" class="text-center table_body_text_2 p-3 text-danger">Error loading orders. Please try again.</td></tr>'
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
                        text: 'Please select at least one order without an existing shipment.',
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