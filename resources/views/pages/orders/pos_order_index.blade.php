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

        /* Filter row: all fields + clear button in one flex row, full width */
        .main_filter_card > .row {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 8px;
            margin: 0 !important;
        }

        /* 5 filter fields share the full width equally */
        .main_filter_card > .row > [class*="col-"] {
            flex: 1 1 0;
            width: auto;
            max-width: none;
            min-width: 0;
            padding: 0;
            margin: 0 !important;
        }

        /* Clear filters keeps its own natural width at the end */
        .main_filter_card > .row > #clear_filters {
            flex: 0 0 auto;
            justify-content: flex-end;
        }

        /* Same height for all cards */
        .filter_card {
            padding: 0 17px;
            height: 30px;
            border: 1px solid rgb(228, 228, 228);
            border-radius: 23px;
            display: flex;
            align-items: center;
            gap: 6px;
            background: #fff;
        }

        /* .filter_card .filter_text {
            line-height: 1;
            white-space: nowrap;
        } */

        .filter_card input,
        .filter_card select {
            /* height: 100%; */
            margin: 0;
            padding: 0;
            border: none !important;
            outline: none;
            background: transparent;
            font-size: 11px;
            color: gray;
            min-width: 0;
            flex: 1 1 auto;
            width: auto !important;
        }

        .filter_card > span.filter_text {
            flex: 0 0 auto;
            width: auto !important;
        }

        /* Smaller screens: wrap */
        @media (max-width: 991px) {
            .main_filter_card > .row {
                flex-wrap: wrap;
            }
            .main_filter_card > .row > [class*="col-"] {
                flex: 1 1 calc(50% - 8px);
            }
            .main_filter_card > .row > #clear_filters {
                flex: 0 0 auto;
                margin-left: auto !important;
            }
        }

        @media (max-width: 575px) {
            .main_filter_card > .row > [class*="col-"] {
                flex: 1 1 100%;
            }
        }
        /* Label eka nowrap, ellipsis eken katha wenna epa */
    .main_filter_card .filter_card > span.filter_text {
        flex: 0 0 auto;
        width: auto !important;
        white-space: nowrap;
        overflow: visible;
    }

    /* Value eka ithuru space eka gannawa */
    .main_filter_card .filter_card > select,
    .main_filter_card .filter_card > input {
        flex: 1 1 0;
        min-width: 0;
        text-overflow: ellipsis;
    }

    /* Date inputs walata kuda wenna ba */
    .main_filter_card .filter_card > input[type="date"] {
        min-width: 95px;
    }

    /* Clear filters: row ekatama, content width ekata witharak */
    .main_filter_card > .row > #clear_filters {
        flex: 0 0 auto !important;
        width: auto;
    }

    /* Card padding adu karala thaena ithuru karanawa */
    .main_filter_card .filter_card {
        padding: 0 12px;
        gap: 4px;
    }

    /* Labels walin " | " eka thiyena nisa podi font ekak */
    .main_filter_card .filter_card > span.filter_text {
        font-size: 11px;
    }

    /* ---------- Clear filters: icon only ---------- */
    .main_filter_card > .row > #clear_filters {
        flex: 0 0 auto !important;
        width: auto !important;
        max-width: none;
        padding: 0 !important;
        justify-content: center;
    }

    .main_filter_card > .row > #clear_filters .filter_card {
        width: 30px;
        height: 30px;
        padding: 0 !important;
        justify-content: center;
        border-radius: 50%;
        transition: border-color .2s ease, background-color .2s ease;
    }

    /* text eka hide, icon eka damma */
    .main_filter_card > .row > #clear_filters .filter_text {
        position: relative;
        display: block;
        width: 38px;
        height: 38px;
        font-size: 0 !important;      /* text eka penne naha */
        color: transparent;
        cursor: pointer;
    }

    .main_filter_card > .row > #clear_filters .filter_text::before {
        content: "\f00d";             /* Font Awesome: xmark */
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        font-family: "Font Awesome 6 Free", "Font Awesome 5 Free";
        font-weight: 900;
        font-size: 13px;
        color: #8a94a0;
        transition: color .2s ease;
    }

    .main_filter_card > .row > #clear_filters:hover .filter_card {
        border-color: #dc3545;
        background-color: #fff5f5;
    }

    .main_filter_card > .row > #clear_filters:hover .filter_text::before {
        color: #dc3545;
    }

    .main_filter_card > .row > [class*="col-"]:not(#clear_filters) {
        flex: 1 1 auto;
        min-width: 0;
    }

    /* Date pickers 2: adu width */
    .main_filter_card > .row > [class*="col-"]:nth-child(1),
    .main_filter_card > .row > [class*="col-"]:nth-child(2) {
        flex: 0.6 1 auto;
    }

    /* Payment Status, Order Status: medium */
    .main_filter_card > .row > [class*="col-"]:nth-child(3),
    .main_filter_card > .row > [class*="col-"]:nth-child(4) {
        flex: 1 1 auto;
    }

    /* Delivery Method: diga label, wadi width */
    .main_filter_card > .row > [class*="col-"]:nth-child(5) {
        flex: 1.4 1 auto;
    }

    /* Card eka athule: label eka nowrap, value eka ithuru thaena witharak */
    .main_filter_card .filter_card {
        width: 100%;
        min-width: 0;
        padding: 0 12px;
        gap: 4px;
    }

    .main_filter_card .filter_card > span.filter_text {
        flex: 0 0 auto;
        white-space: nowrap;
    }

    .main_filter_card .filter_card > select,
    .main_filter_card .filter_card > input {
        flex: 1 1 0;
        min-width: 0;
        text-overflow: ellipsis;
    }

    /* Date input: podi width ekak */
    .main_filter_card .filter_card > input[type="date"] {
        min-width: 90px;
    }

    /* Clear icon: wenas wenne naha */
    .main_filter_card > .row > #clear_filters {
        flex: 0 0 auto !important;
    }
    /* Filters 5ta ithuru ida */
    @media (min-width: 992px) {
        .main_filter_card > .row {
            gap: 10px;
        }
    }
    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">POS Orders</span>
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

    <div class="col-lg-12" style="margin-top: 10px;">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row"
                style="display: flex; align-items: center; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-md-3 col-sm-4 order_count_div">
                    <span class="font_13_gray" id="orders_count">0 Orders</span>
                </div>
                <div class="col-md-6 col-sm-8 d-flex align-items-center order_serach_div">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" id="search_input" class="form-control" placeholder="Search orders..."
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>
            </div>

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Date</th>
                        <th scope="col" class="table_header_text">Customer</th>
                        <th scope="col" class="table_header_text" style="text-align: right;"> Total Amount ($)</th>
                        <th scope="col" class="table_header_text">Items</th>
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text"> Fulfillment Status</th>
                        <th scope="col" class="table_header_text"> Delivery Method</th>
                    </thead>

                    <tbody id="orders_table_body">
                        <tr>
                            <td colspan="8" class="text-center table_body_text_2 p-3">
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

    <script>
        $(document).ready(function () {
            let currentPage = 1;

            function loadOrders(page) {
                page = page || 1;
                currentPage = page;

                var startDate      = $('#start_date').val();
                var endDate        = $('#end_date').val();
                var paymentStatus  = $('#payment_status').val();
                var status         = $('#status').val();
                var deliveryMethod = $('#delivery_method').val();
                var search         = $('#search_input').val();

                $('#orders_table_body').html(
                    '<tr><td colspan="8" class="text-center table_body_text_2 p-3">' +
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
                        sales_channel:  3,
                        status:         status,
                        delivery_method: deliveryMethod,
                        search:         search
                    },
                    success: function (response) {
                        $('#orders_count').text(response.total + ' Orders');

                        var tbody = $('#orders_table_body');
                        tbody.empty();

                        if (response.data.length === 0) {
                            tbody.append(
                                '<tr><td colspan="8" class="text-center table_body_text_2 p-3">No orders found</td></tr>'
                            );
                        } else {
                            $.each(response.data, function (index, item) {
                                var tr =
                                    '<tr style="border-bottom: 1px solid #DEDEDE;">' +
                                        '<td scope="col" class="table_body_text_2">' +
                                            '<a href="javascript:void(0);" class="text_link view-order" data-id="' + item.id + '">' +
                                                item.order_number +
                                            '</a>' +
                                        '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.date + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.customer + '</td>' +
                                        '<td scope="col" class="table_body_text_2" style="text-align: right;">' + item.sub_total + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.items_count + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.payment_status_html + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.fulfillment_status_html + '</td>' +
                                        '<td scope="col" class="table_body_text_2">' + item.delivery_method + '</td>' +
                                    '</tr>';
                                tbody.append(tr);
                            });
                        }

                        renderPagination(response);
                    },
                    error: function (xhr) {
                        $('#orders_table_body').html(
                            '<tr><td colspan="8" class="text-center table_body_text_2 p-3 text-danger">Error loading orders. Please try again.</td></tr>'
                        );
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

            // Pagination click
            $(document).on('click', '.page-link', function (e) {
                e.preventDefault();
                var page = $(this).data('page');
                if (page) {
                    loadOrders(page);
                }
            });

            // Filter change events
            $('#start_date, #end_date, #payment_status, #status, #delivery_method').on('change', function () {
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
