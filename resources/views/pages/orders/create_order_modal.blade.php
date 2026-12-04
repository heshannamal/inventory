<!-- Create Order Modal -->
<div class="modal fade" id="createOrderModal" tabindex="-1" aria-labelledby="createOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 90%;">
        <div class="modal-content" style="padding: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="createOrderModalLabel">Create New Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createOrderForm" method="POST" action="{{ route('orders.store') }}">
                    @csrf

                    <div class="form-section"
                        style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin-bottom: 20px;">
                        <h6 style="margin-bottom: 15px; color: #5C656D;">Order Information</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="user_id" class="form-label">Customer <span
                                        style="color: red;">*</span></label>
                                <select class="form-control form-control-sm" id="user_id" name="user_id" required
                                    style="width: 100%;">
                                    <option value="">Select Customer</option>
                                </select>
                                @error('user_id')
                                    <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- <div class="col-md-4 mb-3">
                                <label for="inventory_type_id" class="form-label">Inventory Type <span
                                        style="color: red;">*</span></label>
                                <select class="form-control form-control-sm" id="inventory_type_id"
                                    name="inventory_type_id" required>
                                    <option value="">Select Inventory Type</option>
                                    @foreach($inventoryTypes as $type)
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                    @endforeach
                                </select>
                                @error('inventory_type_id')
                                    <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                @enderror
                            </div> --}}
                            {{-- <div class="col-md-4 mb-3">
                                <label for="sales_channel_id" class="form-label">Sales Channel <span
                                        style="color: red;">*</span></label>
                                <select class="form-control form-control-sm" id="sales_channel_id"
                                    name="sales_channel_id" required>
                                    <option value="">Select Sales Channel</option>
                                    @foreach($salesChannnels as $type)
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                    @endforeach
                                </select>
                                @error('sales_channel_id')
                                    <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                @enderror
                            </div> --}}
                            <div class="col-md-4 mb-3">
                                <label for="payment_method_id" class="form-label">Payment Method <span
                                        style="color: red;">*</span></label>
                                <select class="form-control form-control-sm" id="payment_method_id"
                                    name="payment_method_id" required style="width: 100%;">
                                    <option value="">Select Payment Method</option>
                                </select>
                                @error('payment_method_id')
                                    <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="shipping_method_id" class="form-label">Shipping Method <span
                                        style="color: red;">*</span></label>
                                <select class="form-control form-control-sm" id="shipping_method_id"
                                    name="shipping_method_id" required style="width: 100%;">
                                    <option value="">Select Shipping Method</option>
                                </select>
                                @error('shipping_method_id')
                                    <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-section"
                        style="background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin-bottom: 20px;">
                        <div class="row" style="margin-bottom: 15px;">
                            <div class="col-auto">
                                <h6 style="margin: 0; color: #5C656D;">Order Items</h6>
                            </div>
                            <div class="col-auto ml-auto">
                                <button type="button" class="green_button" id="addOrderItemRowBtn">
                                    <i class="fas fa-plus"></i> Add Item
                                </button>
                            </div>
                        </div>

                        <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                            <table class="table align-items-center" id="order_items_table" style="min-width: 100%;">
                                <thead style="background-color: #717070;">
                                    <th scope="col" class="table_header_text">Product</th>
                                    {{-- <th scope="col" class="table_header_text">Sub Product</th> --}}
                                    <th scope="col" class="table_header_text">Size</th>
                                    <th scope="col" class="table_header_text">Color</th>
                                    <th scope="col" class="table_header_text" style="text-align: right;">Quantity</th>
                                    <th scope="col" class="table_header_text" style="text-align: right;">Unit Price ($)
                                    </th>
                                    <th scope="col" class="table_header_text" style="text-align: right;">Total ($)</th>
                                    <th scope="col" class="table_header_text" style="text-align: center; width: 5%;">Action</th>
                                </thead>
                                <tbody id="order_items_body">
                                    <!-- Order items will be added here -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" style="text-align: right; font-size: 15px;" class="align-content-center p-1">Order item amount ($):</td>
                                        <td colspan="2" style="text-align: right; font-size: 15px;" class="p-1"><input type="number" step="0.00" style="text-align: right; font-size: 15px;" id="sub_total" name="sub_total" class="form-control-plaintext" value="0.00" readonly></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align: right; font-size: 15px;" class="align-content-center p-1">Sales tax fee (<span id="sales_tax_rate">0</span>%) ($):</td>
                                        <td colspan="2" style="text-align: right; font-size: 15px;" class="p-1"><input type="number" step="0.00" style="text-align: right; font-size: 15px;" id="sales_tax" name="sales_tax" class="form-control-plaintext" value="0.00" readonly></td>
                                        <input type="hidden" id="sales_tax_rate" name="sales_tax_rate" value="0.00">
                                    </tr>
                                    <tr id="shipping_fee_tr" style="display: none;">
                                        <td colspan="5" style="text-align: right; font-size: 15px;" class="align-content-center p-1">Shipping fee (<span id="shipping_fee_rate">0</span>%) ($):</td>
                                        <td colspan="2" style="text-align: right; font-size: 15px;" class="p-1"><input type="number" step="0.00" style="text-align: right; font-size: 15px;" id="shipping_fee" name="shipping_fee" class="form-control-plaintext" value="0.00" readonly></td>
                                        <input type="hidden" id="shipping_fee_rate" name="shipping_fee_rate" value="0.00">
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align: right; font-size: 15px;" class="align-content-center p-1">Total invoice amount ($):</td>
                                        <td colspan="2" style="text-align: right; font-size: 15px;" class="p-1"><input type="number" step="0.00" style="text-align: right; font-size: 15px;" id="invoice_total" name="invoice_total" class="form-control-plaintext" value="0.00" readonly></td>
                                    </tr>
                                    <tr id="processing_fee_tr" style="display: none;">
                                        <td colspan="5" style="text-align: right; font-size: 15px;" class="align-content-center p-1">Processing fee 3% ($):</td>
                                        <td colspan="2" style="text-align: right; font-size: 15px;" class="p-1"><input type="number" step="0.00" style="text-align: right; font-size: 15px;" id="processing_fee" name="processing_fee" class="form-control-plaintext" value="0.00" readonly></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" style="text-align: right; font-weight: bold;" class="align-content-center p-1">Grand Total:</td>
                                        <td colspan="2" style="text-align: right; font-weight: bold;" id="grand_total" class="p-1"><input type="number" step="0.00" style="text-align: right; font-weight: bold; font-size: 15px;" id="amount_to_pay" name="amount_to_pay" class="form-control-plaintext" value="0.00" readonly></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="gray_button" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="green_button">
                            <i class="fas fa-save"></i> Create Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control-sm {
        font-size: 12px;
        padding: 4px 8px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 500;
        color: #5C656D;
        margin-bottom: 5px;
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

    .select2-container--default .select2-results__option {
        font-size: 12px;
        padding: 4px 8px;
    }
    .color-swatch-box {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 1px solid rgba(0, 0, 0, 0.25);
        border-radius: 2px;
        margin-right: 8px;
        flex-shrink: 0;
        vertical-align: middle;
    }
    .color-option-wrapper {
        display: inline-flex;
        align-items: center;
        vertical-align: middle;
    }
</style>

<script>
    let orderItemRowCount = 0;
    let currentSalesTaxRate = 0;
    let currentShippingFee = 0;
    let calculateFeesTimer = null;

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

    $(document).ready(function () {
        // Initialize Select2 for customer dropdown
        $('#user_id').select2({
            dropdownParent: $('#createOrderModal'),
            placeholder: 'Search Customer...',
            allowClear: true,
            ajax: {
                url: '{{ route("orders.api.customers") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        // Initialize Select2 for payment method dropdown
        $('#payment_method_id').select2({
            dropdownParent: $('#createOrderModal'),
            placeholder: 'Search Payment Method...',
            allowClear: true,
            ajax: {
                url: '{{ route("orders.api.payment_methods") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        // Initialize Select2 for shipping method dropdown
        $('#shipping_method_id').select2({
            dropdownParent: $('#createOrderModal'),
            placeholder: 'Search Shipping Method...',
            allowClear: true,
            ajax: {
                url: '{{ route("orders.api.shipping_methods") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        $('#inventory_type_id').select2({
            dropdownParent: $('#createOrderModal'),
            placeholder: 'Search Inventory Type...',
            allowClear: true,
        });

        $('#sales_channel_id').select2({
            dropdownParent: $('#createOrderModal'),
            placeholder: 'Search Sales Channel...',
            allowClear: true,
        });

        // Add first order item row
        addOrderItemRow();

        // Add row button click
        $('#addOrderItemRowBtn').on('click', function () {
            addOrderItemRow();
        });

        // Remove row handler
        $(document).on('click', '.remove-order-item-btn', function () {
            if ($('#order_items_body tr').length > 1) {
                const row = $(this).closest('tr');
                row.find('select').each(function () {
                    if ($(this).hasClass('select2-hidden-accessible')) {
                        $(this).select2('destroy');
                    }
                });
                row.remove();
                calculateGrandTotal();
                triggerCalculateOrderFees();
            } else {
                toastr.warning('At least one item is required!', 'Warning!');
            }
        });

        // Calculate totals on input change
        $(document).on('input', '.order-item-qty-input, .order-item-unit-price-input', function () {
            calculateOrderItemRowTotal($(this).closest('tr'));
            calculateGrandTotal();
            triggerCalculateOrderFees();
        });

        // Reset form when modal is closed
        $('#createOrderModal').on('hidden.bs.modal', function () {
            $('#createOrderForm')[0].reset();
            $('#order_items_body').empty();
            orderItemRowCount = 0;
            currentSalesTaxRate = 0;
            currentShippingFee = 0;
            addOrderItemRow();
            $('#user_id, #payment_method_id, #shipping_method_id').val(null).trigger('change');
            $('#shipping_fee_tr, #processing_fee_tr').hide();
            $('span#sales_tax_rate, span#shipping_fee_rate').text('0');
            $('input[name="sales_tax_rate"], input[name="shipping_fee_rate"]').val('0.00');
            $('#sub_total, #sales_tax, #shipping_fee, #invoice_total, #processing_fee, #amount_to_pay').val('0.00');
        });

        // Trigger check when customer is selected
        $('#user_id').on('change', function() {
            var userId = $(this).val();
            if (userId) {
                checkCustomerDetails(userId);
            } else {
                currentSalesTaxRate = 0;
                currentShippingFee = 0;
                calculateGrandTotal();
            }
        });

        // Toggle processing fee (3%) when Payment Method 2 (Card) is selected
        $('#payment_method_id').on('change', function() {
            var paymentMethodId = parseInt($(this).val(), 10);
            if (paymentMethodId === 2) {
                $('#processing_fee_tr').show();
            } else {
                $('#processing_fee_tr').hide();
                $('#processing_fee').val('0.00');
            }
            calculateGrandTotal();
        });

        // Toggle & calculate shipping fee when Shipping Method 2 (Local delivery) is selected
        $('#shipping_method_id').on('change', function() {
            var shippingMethodId = parseInt($(this).val(), 10);
            if (shippingMethodId === 2) {
                $('#shipping_fee_tr').show();
                triggerCalculateOrderFees();
            } else {
                $('#shipping_fee_tr').hide();
                currentShippingFee = 0;
                $('#shipping_fee').val('0.00');
                calculateGrandTotal();
            }
        });
    });

    function checkCustomerDetails(userId, callbackOnSuccess = null) {
        var url = "{{ route('orders.api.check_customer', ':id') }}".replace(':id', userId);
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.completed === false) {
                    Swal.fire({
                        title: 'Customer Details Incomplete',
                        text: 'Customer details (Country, Address, City, Postal Code) need to be updated before placing the order.',
                        icon: 'warning',
                        showCancelButton: true,
                        showDenyButton: true,
                        confirmButtonColor: '#47D6B6',
                        denyButtonColor: '#E46A76',
                        cancelButtonColor: '#B3B3B3',
                        confirmButtonText: 'Update details',
                        denyButtonText: 'Cancel',
                        cancelButtonText: 'Try Again',
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            var editUrl = "{{ route('customers') }}?edit_user_id=" + userId;
                            window.open(editUrl, '_blank');
                            // Keep/re-show the alert to allow clicking Try Again or Cancel
                            checkCustomerDetails(userId, callbackOnSuccess);
                        } else if (result.isDenied) {
                            // Cancel clicked - clear selected user
                            $('#user_id').val(null).trigger('change');
                        } else {
                            // Try Again clicked - recheck
                            checkCustomerDetails(userId, callbackOnSuccess);
                        }
                    });
                } else {
                    if (typeof response.sales_tax_rate !== 'undefined') {
                        currentSalesTaxRate = parseFloat(response.sales_tax_rate) || 0;
                    }
                    calculateGrandTotal();
                    triggerCalculateOrderFees();
                    if (callbackOnSuccess) {
                        callbackOnSuccess();
                    }
                }
            },
            error: function() {
                toastr.error('Failed to check customer details.', 'Error!');
            }
        });
    }

    function addOrderItemRow() {
        orderItemRowCount++;
        const row = `
            <tr class="order-item-row">
                <td class="table_body_text_2">
                    <select class="form-control form-control-sm order-item-sub-product-input"
                            name="items[${orderItemRowCount}][sub_product_id]"
                            data-row-index="${orderItemRowCount}"
                            required>
                        <option value="">Select Product</option>
                    </select>
                </td>
                <td class="table_body_text_2">
                    <select class="form-control form-control-sm order-item-size-input"
                            name="items[${orderItemRowCount}][size_id]"
                            data-row-index="${orderItemRowCount}"
                            required
                            disabled>
                        <option value="">Select Size</option>
                    </select>
                </td>
                <td class="table_body_text_2">
                    <select class="form-control form-control-sm order-item-color-input"
                            name="items[${orderItemRowCount}][color_master_id]"
                            data-row-index="${orderItemRowCount}"
                            required
                            disabled>
                        <option value="">Select Color</option>
                    </select>
                </td>
                <td class="table_body_text_2">
                    <input type="number" class="form-control form-control-sm order-item-qty-input"
                           name="items[${orderItemRowCount}][quantity]"
                           placeholder="Qty"
                           required
                           min="1"
                           step="1"
                           style="text-align: right; width: 80px; float: right;">
                </td>
                <td class="table_body_text_2">
                    <input type="number" class="form-control form-control-sm order-item-unit-price-input"
                           name="items[${orderItemRowCount}][unit_price]"
                           placeholder="0.00"
                           required
                           min="0"
                           step="0.01"
                           style="text-align: right; width: 100px; float: right;">
                </td>
                <td class="table_body_text_2" style="text-align: right;">
                    <span class="order-item-row-total">0.00</span>
                </td>
                <td class="table_body_text_2" style="text-align: center;">
                    <button type="button" class="red_button remove-order-item-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#order_items_body').append(row);
        initializeSelect2ForOrderItemRow(orderItemRowCount);
    }

    function initializeSelect2ForOrderItemRow(rowIndex) {
        const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);

        // Initialize Product Select2
        const productSelect = row.find('.order-item-product-input');
        productSelect.select2({
            dropdownParent: $('#createOrderModal'),
            placeholder: 'Search Product...',
            allowClear: true,
            ajax: {
                url: '{{ route("orders.api.products") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        // Initialize Sub Product Select2
        const subProductSelect = row.find('.order-item-sub-product-input');
        subProductSelect.select2({
            dropdownParent: $('#createOrderModal'),
            placeholder: 'Search Product...',
            allowClear: true,
            ajax: {
                url: '{{ route("orders.api.sub_products") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        // Initialize Size Select2
        const sizeSelect = row.find('.order-item-size-input');
        sizeSelect.select2({
            dropdownParent: $('#createOrderModal'),
            placeholder: 'Search Size...',
            allowClear: true,
            disabled: true,
        });

        // Initialize Color Select2
        const colorSelect = row.find('.order-item-color-input');
        colorSelect.select2({
            dropdownParent: $('#createOrderModal'),
            placeholder: 'Search Color...',
            allowClear: true,
            templateResult: formatColorOption,
            templateSelection: formatColorOption,
            disabled: true
        });

        // Handle Product selection
        // productSelect.on('select2:select', function (e) {
        //     const productId = e.params.data.id;
        //     const rowIndex = $(this).data('row-index');
        //     const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
        //     const subProductSelect = row.find('.order-item-sub-product-input');
        //     const colorSelect = row.find('.order-item-color-input');

        //     subProductSelect.prop('disabled', false).html('<option value="">Loading...</option>');
        //     subProductSelect.select2('destroy');
        //     subProductSelect.select2({
        //         dropdownParent: $('#createOrderModal'),
        //         placeholder: 'Search Sub Product...',
        //         allowClear: true,
        //         ajax: {
        //             url: '{{ url("orders/api/sub-products") }}/' + productId,
        //             dataType: 'json',
        //             delay: 250,
        //             data: function (params) {
        //                 return {
        //                     search: params.term,
        //                     page: params.page || 1
        //                 };
        //             },
        //             processResults: function (data) {
        //                 return {
        //                     results: data.results
        //                 };
        //             },
        //             cache: true
        //         },
        //         minimumInputLength: 0
        //     });

        //     colorSelect.val(null).trigger('change');
        //     colorSelect.prop('disabled', true);
        //     colorSelect.select2('destroy');
        //     colorSelect.select2({
        //         dropdownParent: $('#createOrderModal'),
        //         placeholder: 'Select Sub Product First',
        //         allowClear: true,
        //         disabled: true
        //     });
        // });

        // Handle Product clear
        // productSelect.on('select2:clear', function (e) {
        //     const rowIndex = $(this).data('row-index');
        //     const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
        //     const subProductSelect = row.find('.order-item-sub-product-input');
        //     const colorSelect = row.find('.order-item-color-input');

        //     subProductSelect.val(null).trigger('change');
        //     subProductSelect.prop('disabled', true);
        //     subProductSelect.select2('destroy');
        //     subProductSelect.select2({
        //         dropdownParent: $('#createOrderModal'),
        //         placeholder: 'Select Product First',
        //         allowClear: true,
        //         disabled: true
        //     });

        //     colorSelect.val(null).trigger('change');
        //     colorSelect.prop('disabled', true);
        //     colorSelect.select2('destroy');
        //     colorSelect.select2({
        //         placeholder: 'Select Sub Product First',
        //         allowClear: true,
        //         disabled: true
        //     });
        // });

        // Handle Sub Product selection
        subProductSelect.on('select2:select', function (e) {
            const subProductId = e.params.data.id;
            const rowIndex = $(this).data('row-index');
            const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            const sizeSelect = row.find('.order-item-size-input');
            const quantityInput = row.find('.order-item-qty-input');
            const unitPriceInput = row.find('.order-item-unit-price-input');
            const colorSelect = row.find('.order-item-color-input');

            sizeSelect.prop('disabled', false).html('<option value="">Loading...</option>');
            sizeSelect.select2('destroy');
            sizeSelect.select2({
                dropdownParent: $('#createOrderModal'),
                placeholder: 'Search Size...',
                allowClear: true,
                ajax: {
                    url: '{{ url("orders/api/sizes") }}/' + subProductId,
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data.results
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0
            });

            colorSelect.val(null).trigger('change');
            colorSelect.prop('disabled', true);
            colorSelect.select2('destroy');
            colorSelect.select2({
                dropdownParent: $('#createOrderModal'),
                placeholder: 'Select Size First',
                allowClear: true,
                disabled: true
            });
        });

        // Handle Sub Product clear
        subProductSelect.on('select2:clear', function (e) {
            const rowIndex = $(this).data('row-index');
            const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            const sizeSelect = row.find('.order-item-size-input');
            const colorSelect = row.find('.order-item-color-input');

            sizeSelect.val(null).trigger('change');
            sizeSelect.prop('disabled', true);
            sizeSelect.select2('destroy');
            sizeSelect.select2({
                dropdownParent: $('#createOrderModal'),
                placeholder: 'Select Product First',
                allowClear: true,
                disabled: true
            });

            colorSelect.val(null).trigger('change');
            colorSelect.prop('disabled', true);
            colorSelect.select2('destroy');
            colorSelect.select2({
                dropdownParent: $('#createOrderModal'),
                placeholder: 'Select Product First',
                allowClear: true,
                disabled: true
            });

            row.find('.order-item-qty-input').attr('max', 0).val('');
            row.find('.order-item-unit-price-input').val('');
            calculateOrderItemRowTotal(row);
            calculateGrandTotal();
            triggerCalculateOrderFees();
        });

        sizeSelect.on('select2:select', function (e) {
            const sizeId = e.params.data.id;
            const rowIndex = $(this).data('row-index');
            const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            const colorSelect = row.find('.order-item-color-input');
            const subProductId = row.find('.order-item-sub-product-input').val();

            colorSelect.prop('disabled', false).html('<option value="">Loading...</option>');
            colorSelect.select2('destroy');
            colorSelect.select2({
                dropdownParent: $('#createOrderModal'),
                placeholder: 'Search Color...',
                allowClear: true,
                templateResult: formatColorOption,
                templateSelection: formatColorOption,
                ajax: {
                    url: '{{ url("orders/api/colors") }}/' + subProductId + '/' + sizeId,
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data.results
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0
            });
        });

        sizeSelect.on('select2:clear', function (e) {
            const rowIndex = $(this).data('row-index');
            const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            const colorSelect = row.find('.order-item-color-input');

            colorSelect.val(null).trigger('change');
            colorSelect.prop('disabled', true);
            colorSelect.select2('destroy');
            colorSelect.select2({
                dropdownParent: $('#createOrderModal'),
                placeholder: 'Select Product and Size First',
                allowClear: true,
                disabled: true
            });

            row.find('.order-item-qty-input').attr('max', 0).val('');
            row.find('.order-item-unit-price-input').val('');
            calculateOrderItemRowTotal(row);
            calculateGrandTotal();
            triggerCalculateOrderFees();
        });

        colorSelect.on('select2:select', function (e) {
            const rowIndex = $(this).data('row-index');
            const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            const quantityInput = row.find('.order-item-qty-input');
            getAvailableQty(row).then(function (available_qty) {
                quantityInput.attr('max', available_qty);
                quantityInput.val(1);
                getUnitQty(row);
            });
        });

        colorSelect.on('select2:clear', function (e) {
            const rowIndex = $(this).data('row-index');
            const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            const quantityInput = row.find('.order-item-qty-input');

            quantityInput.attr('max', 0);
            quantityInput.val('');
            row.find('.order-item-unit-price-input').val('');
            calculateOrderItemRowTotal(row);
            calculateGrandTotal();
            triggerCalculateOrderFees();
        });
    }

    function getAvailableQty(row) {
        var subProductId = row.find('.order-item-sub-product-input').val();
        var sizeId = row.find('.order-item-size-input').val();
        var colorId = row.find('.order-item-color-input').val();

        if (!subProductId || !sizeId || !colorId) {
            return $.Deferred().resolve(0).promise();
        }

        return $.ajax({
            url: '{{ url("orders/api/available_qty") }}/' + subProductId + '/' + sizeId + '/' + colorId,
            dataType: 'json'
        }).then(function (data) {
            return data.available_qty || 0;
        }).catch(function (xhr, status, error) {
            return 0;
        });
    }

    function getUnitQty(row) {
        var subProductId = row.find('.order-item-sub-product-input').val();
        var unitPriceInput = row.find('.order-item-unit-price-input');

        $.ajax({
            url: '{{ url("orders/api/unit_price") }}/' + subProductId,
            dataType: 'json',
            success: function (data) {
                unitPriceInput.val(data.unit_price);
                calculateOrderItemRowTotal(row);
                calculateGrandTotal();
                triggerCalculateOrderFees();
            },
            error: function (xhr, status, error) {
                unitPriceInput.val(0.00);
                calculateOrderItemRowTotal(row);
                calculateGrandTotal();
            }
        });
    }

    function calculateOrderItemRowTotal(row) {
        const qty = parseFloat(row.find('.order-item-qty-input').val()) || 0;
        const unitPrice = parseFloat(row.find('.order-item-unit-price-input').val()) || 0;
        const total = qty * unitPrice;
        row.find('.order-item-row-total').text(total.toFixed(2));
    }

    function calculateGrandTotal() {
        let subTotal = 0;
        $('.order-item-row').each(function () {
            const qty = parseFloat($(this).find('.order-item-qty-input').val()) || 0;
            const unitPrice = parseFloat($(this).find('.order-item-unit-price-input').val()) || 0;
            subTotal += (qty * unitPrice);
        });
        subTotal = parseFloat(subTotal.toFixed(2));

        const salesTax = parseFloat((subTotal * currentSalesTaxRate).toFixed(2));
        const salesTaxRatePercent = parseFloat((currentSalesTaxRate * 100).toFixed(2));

        const shippingMethodId = parseInt($('#shipping_method_id').val(), 10);
        let shippingFee = 0;
        if (shippingMethodId === 2) {
            $('#shipping_fee_tr').show();
            if (subTotal > 0) {
                shippingFee = parseFloat(currentShippingFee) || 0;
            }
        } else {
            $('#shipping_fee_tr').hide();
        }
        shippingFee = parseFloat(shippingFee.toFixed(2));
        const shippingFeeRatePercent = (shippingMethodId === 2 && subTotal > 0 && shippingFee > 0)
            ? parseFloat(((shippingFee / subTotal) * 100).toFixed(2))
            : 0;

        const invoiceTotal = parseFloat((subTotal + salesTax + shippingFee).toFixed(2));

        const paymentMethodId = parseInt($('#payment_method_id').val(), 10);
        let processingFee = 0;
        if (paymentMethodId === 2) {
            $('#processing_fee_tr').show();
            processingFee = parseFloat((invoiceTotal * 3 / 100).toFixed(2));
        } else {
            $('#processing_fee_tr').hide();
        }

        const amountToPay = parseFloat((invoiceTotal + processingFee).toFixed(2));

        $('span#sales_tax_rate').text(salesTaxRatePercent);
        $('input[name="sales_tax_rate"]').val(salesTaxRatePercent.toFixed(2));
        $('span#shipping_fee_rate').text(shippingFeeRatePercent);
        $('input[name="shipping_fee_rate"]').val(shippingFeeRatePercent.toFixed(2));

        $('#sub_total').val(subTotal.toFixed(2));
        $('#sales_tax').val(salesTax.toFixed(2));
        $('#shipping_fee').val(shippingFee.toFixed(2));
        $('#invoice_total').val(invoiceTotal.toFixed(2));
        $('#processing_fee').val(processingFee.toFixed(2));
        $('#amount_to_pay').val(amountToPay.toFixed(2));
    }

    function triggerCalculateOrderFees() {
        if (calculateFeesTimer) {
            clearTimeout(calculateFeesTimer);
        }
        calculateFeesTimer = setTimeout(function () {
            fetchOrderFees();
        }, 300);
    }

    function fetchOrderFees() {
        const userId = $('#user_id').val();
        const shippingMethodId = $('#shipping_method_id').val();
        const paymentMethodId = $('#payment_method_id').val();

        const items = [];
        $('.order-item-row').each(function () {
            const subProductId = $(this).find('.order-item-sub-product-input').val();
            const qty = parseFloat($(this).find('.order-item-qty-input').val()) || 0;
            const unitPrice = parseFloat($(this).find('.order-item-unit-price-input').val()) || 0;
            if (subProductId && qty > 0) {
                items.push({
                    sub_product_id: subProductId,
                    quantity: qty,
                    unit_price: unitPrice
                });
            }
        });

        if (!userId && items.length === 0) {
            calculateGrandTotal();
            return;
        }

        $.ajax({
            url: '{{ route("orders.api.calculate_fees") }}',
            type: 'POST',
            dataType: 'json',
            data: {
                _token: '{{ csrf_token() }}',
                user_id: userId,
                shipping_method_id: shippingMethodId,
                payment_method_id: paymentMethodId,
                items: items
            },
            beforeSend: function () {
                $(".main-loading").fadeIn();
            },
            success: function (response) {
                if (response.status === 'success' && response.data) {
                    currentSalesTaxRate = parseFloat(response.data.sales_tax_rate) || 0;
                    currentShippingFee = parseFloat(response.data.shipping_fee) || 0;
                    calculateGrandTotal();
                }
                $(".main-loading").fadeOut();
            }
        });
    }

    // Form validation
    $('#createOrderForm').on('submit', function (e) {
        e.preventDefault(); // Stop default submission to perform async details check
        
        const userId = $('#user_id').val();
        const paymentMethodId = $('#payment_method_id').val();
        const shippingMethodId = $('#shipping_method_id').val();

        if (!userId || !paymentMethodId || !shippingMethodId) {
            toastr.error('Please fill all required fields!', 'Error!');
            return false;
        }

        const rowCount = $('#order_items_body tr').length;
        if (rowCount === 0) {
            toastr.error('Please add at least one order item!', 'Error!');
            return false;
        }

        let isValid = true;
        $('.order-item-row').each(function () {
            const subProductId = $(this).find('.order-item-sub-product-input').val();
            const sizeId = $(this).find('.order-item-size-input').val();
            const colorId = $(this).find('.order-item-color-input').val();
            const qty = $(this).find('.order-item-qty-input').val();
            const unitPrice = $(this).find('.order-item-unit-price-input').val();

            if (!subProductId || !sizeId || !colorId || !qty || !unitPrice) {
                isValid = false;
            }
        });

        if (!isValid) {
            toastr.error('Please fill all required fields in all order items!', 'Error!');
            return false;
        }

        // Check if customer details are complete before actual submission
        checkCustomerDetails(userId, function() {
            $(".main-loading").fadeIn();
            $('#createOrderForm')[0].submit();
        });
    });
</script>