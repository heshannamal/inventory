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
        padding: 5px 10px;
        box-shadow: 0px 3px 16px 0px #dc354529;
        border-radius: 5px;
        color: #FFFFFF;
        border: unset;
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
    .padding_5px_lr {
        padding: 0px 5px;
    }
    .text_link {
        color: #52A8F5;
        font-weight: 500;
        text-decoration: unset;
        cursor: pointer;
    }
    .text_link:hover {
        text-decoration: underline;
    }
    .main-row {
        cursor: pointer;
    }
    .main-row:hover {
        background-color: #f5f5f5;
    }
    .expand-icon {
        transition: transform 0.3s;
        display: inline-block;
    }
    .expanded .expand-icon {
        transform: rotate(90deg);
    }
    .expandable-row {
        background-color: #fafafa;
    }
    .order_info_card {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
</style>

    @section('topic')
        <div>
            <span class="top_topic_text">EC Order Details - #{{ $ecOrder->id }}</span>
        </div>
    @endsection
    @section('back')
    <a href="{{ route('inventory_orders.system.create') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Back
    </a>
    @endsection

    <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;" >
            <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
                {{-- <div class="col-auto">
                    <a href="{{ route('inventory_orders.system.create') }}" class="gray_button" style="text-decoration: none;">Back</a>
                </div> --}}
                <div class="col-auto ml-auto" style="padding: unset;">
                    <div class="row" style="margin: unset;">
                        <div class="col-auto">
                            <form id="rejectForm" action="{{ route('inventory_orders.system.reject') }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="ec_order_id" value="{{ $ecOrder->id }}">
                                <button type="button" id="rejectBtn" class="red_button">
                                    Reject
                                </button>
                            </form>
                        </div>
                        <div class="col-auto">
                            <form id="acceptForm" action="{{ route('inventory_orders.system.accept') }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="ec_order_id" value="{{ $ecOrder->id }}">
                                <input type="hidden" name="inventory_type_id" value="{{ $inventoryAddedOrder->inventory_type_id ?? auth()->user()->getPrimaryInventoryTypeId() }}">
                                {{-- <input type="hidden" name="items" id="items_data"> --}}
                                <button type="button" id="acceptBtn" class="green_button">
                                    Accept and Add
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="order_info_card">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Order ID:</strong> #{{ $ecOrder->id }}
                    </div>
                    <div class="col-md-6">
                        <strong>Number of Products:</strong> {{ $orderItems->count() }}
                    </div>
                </div>
            </div>

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="ec_order_items_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text"></th>
                        <th scope="col" class="table_header_text">Product</th>
                        <th scope="col" class="table_header_text">Sub Product</th>
                        {{-- <th scope="col" class="table_header_text">Size</th> --}}
                        {{-- <th scope="col" class="table_header_text">Color</th> --}}
                        <th scope="col" class="table_header_text" style="text-align: right;">Quantity</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Unit Price ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Total Price ($)</th>
                    </thead>

                    <tbody id="ec_order_items_body">
                        @foreach ($orderItems as $item)
                            <tr class="main-row" data-item-id="{{ $item->id }}" style="border-bottom: 1px solid #DEDEDE;"
                                data-product-id="{{ $item->product_id }}"
                                data-sub-product-id="{{ $item->sub_product_id }}"
                                data-size-id="{{ $item->size_id }}"
                                data-color-id="{{ $item->color_master_id }}">
                                <td scope="col" class="table_body_text_2">
                                    <i class="fas fa-chevron-right expand-icon"></i>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    @php
                                        $productName = 'N/A';
                                        if ($item->product) {
                                            $productName = $item->product->name ?? $item->product->title ?? $item->product->product_name ?? 'N/A';
                                        }
                                    @endphp
                                    {{ $productName }}
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    @php
                                        $subProductName = 'N/A';
                                        if ($item->subProduct) {
                                            $subProductName = $item->subProduct->product_name ?? 'N/A';
                                        }
                                    @endphp
                                    {{ $subProductName }}
                                </td>
                                {{-- <td scope="col" class="table_body_text_2">
                                    @php
                                        $sizeName = 'N/A';
                                        if ($item->size) {
                                            $sizeName = $item->size->name ?? $item->size->size_name ?? $item->size->title ?? 'N/A';
                                        }
                                    @endphp
                                    {{ $sizeName }}
                                </td> --}}
                                {{-- <td scope="col" class="table_body_text_2">
                                    @php
                                        $colorName = 'N/A';
                                        if ($item->color) {
                                            $colorName = $item->color->name ?? $item->color->color_name ?? $item->color->title ?? 'N/A';
                                        }
                                    @endphp
                                    {{ $colorName }}
                                </td> --}}
                                <td scope="col" class="table_body_text_2" style="text-align: right;">{{ $item->quantity ?? $item->qty ?? 0 }}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${{ number_format($item->unit_price ?? 0, 2) }}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${{ number_format(($item->total_price ?? ($item->quantity ?? $item->qty ?? 0) * ($item->unit_price ?? 0)), 2) }}</td>
                            </tr>
                            <tr class="expandable-row" data-item-id="{{ $item->id }}" style="display: none; background-color: #fafafa;">
                                <td colspan="10" style="padding: 20px; background-color: #fafafa;">
                                    <div class="items-container-{{ $item->id }}">
                                        <div style="text-align: center; padding: 20px;">
                                            <i class="fas fa-spinner fa-spin"></i> Loading items...
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function(){
            $('.main-row').on('click', function(e) {
                // Don't expand if clicking on the expand icon itself
                if ($(e.target).hasClass('expand-icon') || $(e.target).closest('.expand-icon').length) {
                    return;
                }

                var itemId = $(this).attr('data-item-id');
                var $expandableRow = $('.expandable-row[data-item-id="' + itemId + '"]');
                var $icon = $(this).find('.expand-icon');
                var $itemsContainer = $('.items-container-' + itemId);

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
                            url: "{{ url('inventory_orders/system/get_item_details') }}/" + itemId,
                            type: 'GET',
                            beforeSend: function() {
                                $itemsContainer.html('<div style="text-align: center; padding: 20px;"><i class="fas fa-spinner fa-spin"></i> Loading items...</div>');
                            },
                            success: function(response) {
                                console.log(response);

                                if (response.status === 'success' && response.data.length > 0) {
                                    var itemsHtml = '<table class="table table-sm" style="width: 100%; margin: 0;">';
                                    itemsHtml += '<thead style="background-color: #f7f7f7;">';
                                    itemsHtml += '<tr>';
                                    itemsHtml += '<th scope="col" class="table_header_text" style="text-align: center;">Size</th>';
                                    itemsHtml += '<th scope="col" class="table_header_text" style="text-align: left;">Qty</th>';
                                    itemsHtml += '</tr>';
                                    itemsHtml += '</thead>';
                                    itemsHtml += '<tbody>';

                                    response.data.forEach(function(item) {
                                        var sizeName = 'N/A';
                                        var quantity = '0';

                                        if (item.size) {
                                            sizeName = item.size.size_name || 'N/A';
                                        }
                                        if (item.qty > 0 || item.blanks > 0) {
                                            quantity = item.qty || item.blanks || '0';
                                        }
                                        itemsHtml += '<tr>';
                                        itemsHtml += '<td class="table_body_text_2" style="text-align: center;">' + sizeName + '</td>';
                                        itemsHtml += '<td class="table_body_text_2" style="text-align: left;">' + quantity + '</td>';
                                        itemsHtml += '</tr>';
                                    });

                                    itemsHtml += '</tbody>';
                                    itemsHtml += '</table>';
                                    $itemsContainer.html(itemsHtml);
                                } else {
                                    $itemsContainer.html('<div style="text-align: center; padding: 20px; color: #999;">No items found for this order.</div>');
                                }
                            },
                            error: function() {
                                $itemsContainer.html('<div style="text-align: center; padding: 20px; color: #d32f2f;">Error loading items. Please try again.</div>');
                            }
                        });
                    }

                    $expandableRow.slideDown();
                }
            });

            $('#rejectBtn').on('click', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Reject this order?',
                    text: 'Please provide a reason for rejecting this order.',
                    icon: 'warning',
                    input: 'textarea',
                    inputPlaceholder: 'Enter rejection reason...',
                    inputAttributes: {
                        'aria-label': 'Rejection reason'
                    },
                    showCancelButton: true,
                    confirmButtonColor: '#47D6B6',
                    confirmButtonText: 'Yes, reject',
                    cancelButtonColor: '#B3B3B3',
                    cancelButtonText: 'Cancel',
                    preConfirm: (reason) => {
                        if (!reason || reason.trim() === '') {
                            Swal.showValidationMessage('Rejection reason is required');
                        }
                        return reason;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Ensure hidden input exists or create it
                        let $form = $('#rejectForm');
                        let $input = $form.find('input[name="reason"]');
                        if ($input.length === 0) {
                            $input = $('<input>', {
                                type: 'hidden',
                                name: 'reason'
                            });
                            $form.append($input);
                        }
                        $input.val(result.value);
                        $form.submit();
                    }
                });
            });

            $('#acceptBtn').on('click', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Accept and add items?',
                    text: 'Order will be added to inventory.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#47D6B6',
                    confirmButtonText: 'Yes, proceed',
                    cancelButtonColor: '#B3B3B3',
                    cancelButtonText: 'Cancel',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#acceptForm').off('submit').submit();
                    }
                });
            });
        });
    </script>

@endsection

