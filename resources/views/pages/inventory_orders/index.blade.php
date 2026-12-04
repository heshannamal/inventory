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
            /* border-radius: 5px; */
            color: #5C656D;
        }

        .green_button {
            background-color: #47D6B6;
            padding: 5px 10px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            /* border-radius: 5px; */
            color: #FFFFFF;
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

        .padding_5px_lr {
            padding: 0px 5px;
        }

        .text_link {
            color: black;
            font-weight: 500;
            text-decoration: unset;
        }

        .main-row {
            cursor: pointer;
        }

        .main-row:hover {
            background-color: #f5f5f5;
        }

        .expandable-row {
            background-color: #fafafa;
        }

        .expand-icon {
            transition: transform 0.3s;
            display: inline-block;
        }

        .expanded .expand-icon {
            transform: rotate(90deg);
        }

        .pending_card {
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
        .td-action {
            min-width: 6rem;
            text-align: center;
        }
        .main_filter_card > .row {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
        }

        /* Filters 5ka samana width ekakin mulu row eka gannawa */
        .main_filter_card > .row > .col-md-2 {
            flex: 1 1 0;
            width: auto;
            max-width: none;
            min-width: 0;
            display: flex;
        }

        /* Clear filters: content width ekata witharak, row ekatama */
        .main_filter_card > .row > #clear_filters_container {
            flex: 0 0 auto;
            width: auto;
            margin-left: 0;
        }

        #clear_filters_btn {
            white-space: nowrap;
        }
        .main_filter_card .filter_card {
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
        }

        .main_filter_card .filter_card > .filter_text:first-child {
            flex: 0 0 auto;
            width: auto !important;
            max-width: none;
            white-space: nowrap;
        }

        .main_filter_card .filter_card > input,
        .main_filter_card .filter_card > select {
            flex: 1 1 0;
            width: auto !important;
            min-width: 0;
            text-overflow: ellipsis;
        }

        .main_filter_card .filter_card > input[type="date"] {
            min-width: 105px;
        }
        .btn.btn-sm.btn-info.edit-inventory-order {
            color: #0dcaf0 !important;
            background-color: transparent;
            padding: 2px 6px;
            font-size: 12px;
        }
        .confirm-add-inventory {
            color: #198754 !important;
            background-color: transparent;
            padding: 2px 6px;
            font-size: 12px;
        }
        .confirm-add-inventory:hover {
            color: #198754 !important;
            background-color: #d5fcea !important;
            padding: 2px 6px;
            font-size: 12px;
        }


    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">Inventory Orders</span>
        </div>
    @endsection
    @section('back')
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Home
    </a>
    @endsection

    <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row" style="margin: unset">
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Start Date | </span>
                        <input type="date" id="start_date" name="start_date" class="filter_text col-sm-7 p-0"
                            value="{{ request('start_date') }}"
                            style="border: none; outline: none; background: transparent;">
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">End Date | </span>
                        <input type="date" id="end_date" name="end_date" class="filter_text col-sm-7 p-0"
                            value="{{ request('end_date') }}"
                            style="border: none; outline: none; background: transparent;">
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Type |</span>
                        <select class="filter_text col-sm-7 p-0" name="type" id="type" style="border: none; outline: none; background: transparent;">
                            <option class="filter_text" value="" {{ request('type') === null || request('type') === '' ? 'selected' : '' }}>All</option>
                            <option class="filter_text" value="1" {{ request('type') == '1' ? 'selected' : '' }}>System</option>
                            <option class="filter_text" value="2" {{ request('type') == '2' ? 'selected' : '' }}>Custom</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Inventory Type |</span>
                        <select class="filter_text col-sm-7 p-0" name="inventory_type_id" id="inventory_type_id" style="border: none; outline: none; background: transparent;">
                            <option class="filter_text" value="" {{ request('inventory_type_id') === null || request('inventory_type_id') === '' ? 'selected' : '' }}>All</option>
                            @foreach ($inventoryTypes as $inventoryType)
                                <option class="filter_text" value="{{ $inventoryType->id }}" {{ request('inventory_type_id') == $inventoryType->id ? 'selected' : '' }}>{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Status |</span>
                        <select class="filter_text col-sm-7 p-0" name="status" id="status" style="border: none; outline: none; background: transparent;">
                            <option class="filter_text" value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>All</option>
                            <option class="filter_text" value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                            <option class="filter_text" value="1" {{ request('status') == '1' ? 'selected' : '' }}>In Stock</option>
                        </select>
                    </div>
                </div>
                <div class="col-auto ml-auto  mb-1 mt-1 padding_5px_lr" id="clear_filters_container" style="display: {{ (request('start_date') || request('end_date') || request('type') !== null && request('type') !== '' || request('inventory_type_id') !== null && request('inventory_type_id') !== '' || request('status') !== null && request('status') !== '' || request('search_input') !== null && request('search_input') !== '') ? 'block' : 'none' }};">
                    <div class="filter_card" style="display: flex; align-items: center; gap: 6px;">
                        <span id="clear_filters_btn" class="text-muted filter_text" style="cursor: pointer; font-size: 11px;"><i class="fa fa-times"></i> Clear Filters</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 5px;">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row"
                style="display: flex; align-items: center; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-md-12 col-sm-12 d-block d-md-none mb-3" style="padding: unset;">
                    @can('manage inventory orders')
                    <button type="button" class="green_button w-100" data-bs-toggle="modal"
                        data-bs-target="#addInventoryOrderModal">
                        Add Inventory Order
                    </button>
                    @endcan
                </div>
                <div class="col-md-4 col-sm-4 order_count_div">
                    <span class="font_13_gray">{{ $inventoryOrders->total() }} Inventory Orders</span>
                </div>
                <div class="col-md-4 col-sm-8 d-flex align-items-center order_serach_div">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" id="search_input" name="search_input" class="form-control" placeholder="Search Inventory Order..."
                            value="{{ request('search_input') }}"
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 d-none d-md-block text-end" style="padding: unset;">
                    @can('manage inventory orders')
                    <button type="button" class="green_button" data-bs-toggle="modal"
                        data-bs-target="#addInventoryOrderModal">
                        Add Inventory Order
                    </button>
                    @endcan
                </div>
            </div>

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="inventory_orders_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text"></th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Date</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text">Type</th>
                        <th scope="col" class="table_header_text">EC Order ID</th>
                        <th scope="col" class="table_header_text">Description</th>
                        <th scope="col" class="table_header_text">Created By</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Items</th>
                        <th scope="col" class="table_header_text text-center">Status</th>
                        @can('edit inventory orders')
                            <th scope="col" class="table_header_text" style="text-align: right;"></th>
                        @endcan
                    </thead>

                    <tbody id="inventory_orders_body">
                        @forelse ($inventoryOrders as $order)
                            <tr class="main-row" data-order-id="{{ $order->id }}" data-order-status="{{ $order->status }}"
                                style="border-bottom: 1px solid #DEDEDE;">
                                <td scope="col" class="table_body_text_2">
                                    <i class="fas fa-chevron-right expand-icon"></i>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    <span class="text_link">#{{ $order->id }}</span>
                                </td>
                                <td scope="col" class="table_body_text_2">{{ $order->created_at->format('d M, Y') }}</td>
                                <td scope="col" class="table_body_text_2">{{ $order->inventoryType->name ?? 'N/A' }}</td>
                                <td scope="col" class="table_body_text_2">
                                    @if($order->type == 1)
                                        <span class="pending_card">System</span>
                                    @else
                                        <span class="paid_card">Custom</span>
                                    @endif
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    @if($order->ec_order_id)
                                        #{{ $order->ec_order_id }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td scope="col" class="table_body_text_2">{{ $order->description ?? 'N/A' }}</td>
                                <td scope="col" class="table_body_text_2">{{ $order->createdBy->name ?? 'N/A' }}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">
                                    <span class="items-count-{{ $order->id }}">Loading...</span>
                                </td>
                                <td scope="col" class="table_body_text_2 text-center">
                                    {!! $inventoryHelper->inventory_order_status($order->status) !!}</td>
                                @can('edit inventory orders')
                                    <td scope="col" class="table_body_text_2 td-action">
                                        @if($order->status == 0)
                                            <a href="{{ route('inventory_orders.edit', $order->id) }}"
                                                class="btn btn-sm btn-info edit-inventory-order" title="Edit Inventory Order"><i
                                                    class="fas fa-pencil-alt"></i></a>
                                            <a href="{{ route('inventory_orders.add_to_stock', $order->id) }}"
                                                class="btn btn-sm btn-success confirm-add-inventory" data-order-id="{{ $order->id }}"
                                                title="Add To Inventory Stock"><i class="fas fa-check"></i></a>
                                        @endif
                                    </td>
                                @endcan
                            </tr>
                            <tr class="expandable-row" data-order-id="{{ $order->id }}" data-order-status="{{ $order->status }}"
                                style="display: none; background-color: #fafafa;">
                                <td colspan="11" style="padding: 10px; background-color: #fafafa;">
                                    <div class="items-container-{{ $order->id }}">
                                        <div style="text-align: center; padding: 20px;">
                                            <i class="fas fa-spinner fa-spin"></i> Loading items...
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="font-italic text-center text-muted" style="font-size: 13px;">No Inventory Orders Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-center mt-3">
                    {{ $inventoryOrders->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Add Inventory Order Modal -->
    <div class="modal fade" id="addInventoryOrderModal" tabindex="-1" aria-labelledby="addInventoryOrderModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addInventoryOrderModalLabel">Select Inventory Order Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <button type="button" class="btn btn-primary w-100 p-3"
                                onclick="window.location.href='{{ route('inventory_orders.system.create') }}'">
                                <i class="fas fa-cog me-2"></i>
                                <strong>System</strong>
                                <p class="mb-0 mt-2" style="font-size: 12px; opacity: 0.8;">Create inventory order from
                                    existing EC orders</p>
                            </button>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-secondary w-100 p-3"
                                onclick="window.location.href='{{ route('inventory_orders.custom.create') }}'">
                                <i class="fas fa-edit me-2"></i>
                                <strong>Custom</strong>
                                <p class="mb-0 mt-2" style="font-size: 12px; opacity: 0.8;">Create a custom inventory order
                                    manually</p>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            // Trigger filters
            function filterOrders() {
                var queryParams = new URLSearchParams(window.location.search);
                queryParams.set('start_date', $('#start_date').val() || '');
                queryParams.set('end_date', $('#end_date').val() || '');
                queryParams.set('type', $('#type').val() || '');
                queryParams.set('inventory_type_id', $('#inventory_type_id').val() || '');
                queryParams.set('status', $('#status').val() || '');
                queryParams.set('search_input', $('#search_input').val() || '');
                queryParams.set('page', 1); // Reset to page 1 on new filter/search
                window.location.href = window.location.pathname + '?' + queryParams.toString();
            }

            function toggleClearFilters() {
                var hasFilter = $('#start_date').val() ||
                                $('#end_date').val() ||
                                $('#type').val() ||
                                $('#inventory_type_id').val() ||
                                ($('#status').val() !== null && $('#status').val() !== '') ||
                                $('#search_input').val();
                if (hasFilter) {
                    $('#clear_filters_container').show();
                } else {
                    $('#clear_filters_container').hide();
                }
            }

            $('#start_date, #end_date, #type, #inventory_type_id, #status').on('change', function () {
                toggleClearFilters();
                filterOrders();
            });

            var searchTimer;
            $('#search_input').on('keyup input', function () {
                toggleClearFilters();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function () {
                    filterOrders();
                }, 500);
            });

            $('#search_input').on('keypress', function (e) {
                if (e.which === 13) { // Enter key
                    e.preventDefault();
                    clearTimeout(searchTimer);
                    filterOrders();
                }
            });

            $('#clear_filters_btn').on('click', function () {
                $('#start_date').val('');
                $('#end_date').val('');
                $('#type').val('');
                $('#inventory_type_id').val('');
                $('#status').val('');
                $('#search_input').val('');
                toggleClearFilters();
                filterOrders();
            });

            // Load items count for each order
            $('.main-row').each(function () {
                var orderId = $(this).attr('data-order-id');
                var $countSpan = $('.items-count-' + orderId);

                $.ajax({
                    url: "{{ url('inventory_orders/get_items') }}/" + orderId,
                    type: 'GET',
                    success: function (response) {
                        if (response.status === 'success') {
                            $countSpan.text(response.data.length + ' items');
                        } else {
                            $countSpan.text('0 items');
                        }
                    },
                    error: function () {
                        $countSpan.text('0 items');
                    }
                });
            });

            // Handle row click to expand/collapse
            $('.main-row').on('click', function (e) {
                // Don't expand if clicking on the expand icon itself
                // if ($(e.target).hasClass('expand-icon') || $(e.target).closest('.expand-icon').length) {
                //     return;
                // }
                if ($(e.target).closest('.confirm-add-inventory, .edit-inventory-order').length) {
                    return; // ignore click
                }

                var orderId = $(this).attr('data-order-id');
                var orderStatus = $(this).attr('data-order-status');
                var $expandableRow = $('.expandable-row[data-order-id="' + orderId + '"]');
                var $icon = $(this).find('.expand-icon');
                var $itemsContainer = $('.items-container-' + orderId);

                if ($expandableRow.is(':visible')) {
                    // Collapse
                    $expandableRow.slideUp();
                    $(this).removeClass('expanded');
                } else {
                    // Expand
                    $(this).addClass('expanded');

                    // Check if items are already loaded
                    if ($itemsContainer.find('table').length === 0) {
                        // Load items via AJAX
                        $.ajax({
                            url: "{{ url('inventory_orders/get_items') }}/" + orderId,
                            type: 'GET',
                            beforeSend: function () {
                                $itemsContainer.html('<div style="text-align: center; padding: 20px;"><i class="fas fa-spinner fa-spin"></i> Loading items...</div>');
                            },
                            success: function (response) {
                                if (response.status === 'success' && response.data.length > 0) {
                                    var itemsHtml = '<table class="table table-sm" style="width: 100%; margin: 0;">';
                                    itemsHtml += '<thead style="background-color: #f7f7f7;">';
                                    itemsHtml += '<tr>';
                                    itemsHtml += '<th scope="col" class="table_header_text">Product</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text">Sub Product</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text">Size</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text">Color</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text" style="text-align: right;">Qty</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text" style="text-align: right;">Unit Price ($)</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text" style="text-align: right;">Total ($)</th>';
                                    // if (orderStatus == 0) {
                                    //     itemsHtml += '<th scope="col" class="table_header_text" style="text-align: center;"></th>';
                                    // }
                                    itemsHtml += '</tr>';
                                    itemsHtml += '</thead>';
                                    itemsHtml += '<tbody>';

                                    response.data.forEach(function (item) {
                                        var total = parseFloat(item.qty) * parseFloat(item.unit_price);
                                        var productName = 'N/A';
                                        var subProductName = 'N/A';
                                        var sizeName = 'N/A';
                                        var colorName = 'N/A';
                                        var itemActionBtn = '';

                                        if (item.product) {
                                            productName = item.product.product_name || 'N/A';
                                        }
                                        if (item.sub_product) {
                                            subProductName = item.sub_product.product_name || 'N/A';
                                        }
                                        if (item.size) {
                                            sizeName = item.size.size_name || 'N/A';
                                        }
                                        if (item.color) {
                                            colorName = item.color.pantone_code || item.color.hex || 'N/A';
                                        }
                                        if (item.qty > 1) {
                                            itemActionBtn = `<button class="btn btn-sm btn-info derive-item" value="${item.id}"><i class="fa fa-share-alt" aria-hidden="true"></i></button>`;
                                        }

                                        itemsHtml += '<tr>';
                                        itemsHtml += '<td class="table_body_text_2">' + productName + '</td>';
                                        itemsHtml += '<td class="table_body_text_2">' + subProductName + '</td>';
                                        itemsHtml += '<td class="table_body_text_2">' + sizeName + '</td>';
                                        itemsHtml += '<td class="table_body_text_2">' + colorName + '</td>';
                                        itemsHtml += '<td class="table_body_text_2" style="text-align: right;">' + item.qty + '</td>';
                                        itemsHtml += '<td class="table_body_text_2" style="text-align: right;">$' + parseFloat(item.unit_price).toFixed(2) + '</td>';
                                        itemsHtml += '<td class="table_body_text_2" style="text-align: right;">$' + total.toFixed(2) + '</td>';
                                        // if (orderStatus == 0) {
                                        //     itemsHtml += '<td class="table_body_text_2">' + itemActionBtn + '</td>';
                                        // }
                                        itemsHtml += '</tr>';
                                    });

                                    itemsHtml += '</tbody>';
                                    itemsHtml += '</table>';
                                    $itemsContainer.html(itemsHtml);
                                } else {
                                    $itemsContainer.html('<div style="text-align: center; padding: 20px; color: #999;">No items found for this order.</div>');
                                }
                            },
                            error: function () {
                                $itemsContainer.html('<div style="text-align: center; padding: 20px; color: #d32f2f;">Error loading items. Please try again.</div>');
                            }
                        });
                    }

                    $expandableRow.slideDown();
                }
            });

            $(document).on('click', '.confirm-add-inventory', function (e) {
                e.preventDefault();
                var url = $(this).attr('href');
                var orderId = $(this).attr('data-order-id');

                $.ajax({
                    url: "{{ url('inventory_orders/check_items') }}/" + orderId,
                    type: 'GET',
                    beforeSend: function () {
                        Swal.fire({
                            title: 'Checking Items...',
                            html: '<div style="padding: 20px;"><i class="fas fa-spinner fa-spin fa-2x" style="color: #47D6B6;"></i><p style="margin-top: 10px; color: #666;">Validating colors and details...</p></div>',
                            showConfirmButton: false,
                            allowOutsideClick: false
                        });
                    },
                    success: function (response) {
                        if (response.status == 'warning') {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#47D6B6',
                                cancelButtonColor: '#B3B3B3',
                                confirmButtonText: 'Edit Order',
                                cancelButtonText: 'Cancel',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    var editUrl = "{{ route('inventory_orders.edit', ':id') }}".replace(':id', orderId);
                                    window.location.href = editUrl;
                                }
                            });
                        } else if (response.status == 'success') {
                            // Show loading Swal while fetching items
                            Swal.fire({
                                title: 'Loading Order Items...',
                                html: '<div style="padding: 20px;"><i class="fas fa-spinner fa-spin fa-2x" style="color: #47D6B6;"></i><p style="margin-top: 10px; color: #666;">Fetching order details, please wait...</p></div>',
                                showConfirmButton: false,
                                allowOutsideClick: false
                            });

                            $.ajax({
                                url: "{{ url('inventory_orders/get_items') }}/" + orderId,
                                type: 'GET',
                                success: function (itemsResponse) {
                                    if (itemsResponse.status === 'success' && itemsResponse.data.length > 0) {
                                        var itemsHtml = '<div style="max-height: 300px; overflow-y: auto; margin-top: 15px; margin-bottom: 15px; border: 1px solid #e9ecef; border-radius: 8px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.06);">';
                                        itemsHtml += '<table class="table table-striped table-hover table-sm mb-0" style="width: 100%; margin: 0; text-align: left; border-collapse: collapse; font-family: inherit;">';
                                        itemsHtml += '<thead>';
                                        itemsHtml += '<tr style="background-color: #333F48; color: white;">';
                                        // itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px;">Product</th>';
                                        itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px;">Product Name</th>';
                                        itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px;">Size</th>';
                                        itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px;">Color</th>';
                                        itemsHtml += '<th scope="col" style="padding: 10px; font-size: 11px; font-weight: 600; border-bottom: 2px solid #dee2e6; text-transform: uppercase; letter-spacing: 0.5px; text-align: right;">Qty</th>';
                                        itemsHtml += '</tr>';
                                        itemsHtml += '</thead>';
                                        itemsHtml += '<tbody>';

                                        var totalQty = 0;
                                        itemsResponse.data.forEach(function (item) {
                                            var productName = 'N/A';
                                            var subProductName = 'N/A';
                                            var sizeName = 'N/A';
                                            var colorName = 'N/A';
                                            var colorSwatch = '';

                                            if (item.product) {
                                                productName = item.product.product_name || 'N/A';
                                            }
                                            if (item.sub_product) {
                                                subProductName = item.sub_product.product_name || 'N/A';
                                            }
                                            if (item.size) {
                                                sizeName = item.size.size_name || 'N/A';
                                            }
                                            if (item.color) {
                                                var pantone = item.color.pantone_code;
                                                var hex = item.color.hex;
                                                colorName = pantone || hex || 'N/A';

                                                if (hex) {
                                                    var colorVal = hex;
                                                    if (!colorVal.startsWith('#') && /^[0-9A-F]{3,6}$/i.test(colorVal)) {
                                                        colorVal = '#' + colorVal;
                                                    }
                                                    colorSwatch = '<span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background-color: ' + colorVal + '; border: 1px solid #ccc; vertical-align: middle; margin-right: 6px;"></span>';
                                                }
                                            }
                                            var qty = parseInt(item.qty) || 0;
                                            totalQty += qty;

                                            itemsHtml += '<tr style="border-bottom: 1px solid #e9ecef;">';
                                            // itemsHtml += '<td style="padding: 8px 10px; font-size: 12px; color: #14191D; font-weight: 500; text-align: left;">' + productName + '</td>';
                                            itemsHtml += '<td style="padding: 8px 10px; font-size: 11px; color: #5C656D; text-align: left;">' + subProductName + '</td>';
                                            itemsHtml += '<td style="padding: 8px 10px; font-size: 12px; color: #14191D;">' + sizeName + '</td>';
                                            itemsHtml += '<td style="padding: 8px 10px; font-size: 12px; color: #14191D; white-space: nowrap;">' + colorSwatch + colorName + '</td>';
                                            itemsHtml += '<td style="padding: 8px 10px; font-size: 12px; color: #14191D; text-align: right; font-weight: bold;">' + qty + '</td>';
                                            itemsHtml += '</tr>';
                                        });

                                        itemsHtml += '</tbody>';
                                        itemsHtml += '</table>';
                                        itemsHtml += '</div>';

                                        // Total summary card
                                        itemsHtml += '<div style="display: flex; justify-content: space-between; align-items: center; background-color: #f8f9fa; padding: 10px 15px; border-radius: 6px; border: 1px solid #dee2e6; margin-bottom: 15px;">';
                                        itemsHtml += '<span style="font-size: 12px; font-weight: 600; color: #5C656D;">Order Summary</span>';
                                        itemsHtml += '<span style="font-size: 12px; font-weight: 700; color: #14191D;">Total Items: ' + itemsResponse.data.length + ' &nbsp;|&nbsp; Total Qty: ' + totalQty + '</span>';
                                        itemsHtml += '</div>';

                                        Swal.fire({
                                            title: 'Confirm Add to Stock ?',
                                            html: '<div style="text-align: left;"><p style="font-size: 13px; color: #5C656D; margin-bottom: 15px; line-height: 1.5;">Please review the items list below. Confirming this will add the quantities directly to your active stock inventory.</p></div>' + itemsHtml,
                                            icon: false,
                                            width: '780px',
                                            showCancelButton: true,
                                            confirmButtonColor: '#47D6B6',
                                            cancelButtonColor: '#B3B3B3',
                                            confirmButtonText: '<i class="fas fa-check me-1"></i> Yes, Add to Stock',
                                            cancelButtonText: 'Cancel'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                // Proceed directly with loading spinner
                                                Swal.fire({
                                                    title: 'Adding Items to Stock...',
                                                    html: '<div style="padding: 20px;"><i class="fas fa-spinner fa-spin fa-2x" style="color: #47D6B6;"></i><p style="margin-top: 10px; color: #666;">Updating inventory, please wait...</p></div>',
                                                    showConfirmButton: false,
                                                    allowOutsideClick: false
                                                });
                                                window.location.href = url;
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            title: 'Error!',
                                            text: 'No items found for this order.',
                                            icon: 'error',
                                            confirmButtonColor: '#47D6B6',
                                            confirmButtonText: 'Ok'
                                        });
                                    }
                                },
                                error: function () {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'Failed to retrieve order items. Please try again.',
                                        icon: 'error',
                                        confirmButtonColor: '#47D6B6',
                                        confirmButtonText: 'Ok'
                                    });
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message,
                                icon: 'error',
                                showCancelButton: false,
                                confirmButtonColor: '#47D6B6',
                                confirmButtonText: 'Ok',
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to check order items. Please try again.',
                            icon: 'error',
                            confirmButtonColor: '#47D6B6',
                            confirmButtonText: 'Ok',
                        });
                    }
                });
            });
        });
    </script>

@endsection
