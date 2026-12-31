<!-- Create Order Modal -->
<div class="modal fade create_order_modal" id="createOrderModal" tabindex="-1" aria-labelledby="createOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content px-3 pb-3">
            <div class="modal-header px-1">
                <h5 class="modal-title fw-bold fs-4" id="createOrderModalLabel">Create New Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-1">
                <form id="createOrderForm" method="POST" action="{{ route('orders.store') }}">
                    @csrf

                    {{-- ===== Order Information ===== --}}
                    <div class="bg-light rounded p-3 mb-3 co-section co-sec-info">
                        <div class="co-sec-head">
                            <h6 class="fw-bold fs-5 mb-2">Order Information</h6>
                            <i class="fa-solid fa-chevron-right co-chev"></i>
                        </div>
                        <div class="row g-3 co-sec-body">
                            <div class="col-md-4">
                                <label for="user_id" class="co-label">Customer <span class="text-danger">*</span></label>
                                <select class="form-control form-control-sm" id="user_id" name="user_id" required style="width: 100%;">
                                    <option value="">Select Customer</option>
                                </select>
                                @error('user_id')
                                    <div class="text-danger co-label">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="payment_method_id" class="co-label">Payment Method <span class="text-danger">*</span></label>
                                <select class="form-control form-control-sm" id="payment_method_id" name="payment_method_id" required style="width: 100%;">
                                    <option value="">Select Payment Method</option>
                                </select>
                                @error('payment_method_id')
                                    <div class="text-danger co-label">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="shipping_method_id" class="co-label">Shipping Method <span class="text-danger">*</span></label>
                                <select class="form-control form-control-sm" id="shipping_method_id" name="shipping_method_id" required style="width: 100%;">
                                    <option value="">Select Shipping Method</option>
                                </select>
                                @error('shipping_method_id')
                                    <div class="text-danger co-label">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ===== Order Items ===== --}}
                    <div class="bg-light rounded p-3 mb-3 co-section co-sec-items">
                        <div class="d-flex justify-content-between align-items-center mb-3 co-sec-head">
                            <h6 class="fw-bold fs-5 mb-0">Order Items</h6>
                            <span class="co-head-right">
                                <button type="button" id="addOrderItemRowBtn"
                                    class="btn btn-link link_btn p-0 text-secondary text-uppercase fw-bold text-decoration-none">
                                    <i class="fas fa-plus me-1"></i>Add Item
                                </button>
                                <i class="fa-solid fa-chevron-right co-chev"></i>
                            </span>
                        </div>

                        <div class="bg-white rounded overflow-auto">
                            <table class="table mb-0 co-table" id="order_items_table">
                                <thead>
                                    <tr>
                                        <th scope="col" class="table_header_text" style="width: 24%;">Product</th>
                                        <th scope="col" class="table_header_text" style="width: 17%;">Size</th>
                                        <th scope="col" class="table_header_text" style="width: 17%;">Color</th>
                                        <th scope="col" class="table_header_text text-end">Quantity</th>
                                        <th scope="col" class="table_header_text text-end">Unit Price ($)</th>
                                        <th scope="col" class="table_header_text text-end">Total ($)</th>
                                        <th scope="col" class="table_header_text text-center" style="width: 70px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="order_items_body">
                                    <!-- Order items will be added here -->
                                </tbody>
                                <tfoot>
                                    <tr class="co-sum-first">
                                        <td colspan="5" class="text-end pt-3">Order Item Amount ($):</td>
                                        <td class="pt-3"><input type="number" step="0.01" id="sub_total" name="sub_total" class="form-control-plaintext" value="0.00" readonly></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-end">Sales Tax Fee (<span id="sales_tax_rate">0</span>%) ($):</td>
                                        <td>
                                            <input type="number" step="0.01" id="sales_tax" name="sales_tax" class="form-control-plaintext" value="0.00" readonly>
                                            <input type="hidden" name="sales_tax_rate" value="0.00">
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr id="shipping_fee_tr" style="display: none;">
                                        <td colspan="5" class="text-end">Shipping Fee (<span id="shipping_fee_rate">0</span>%) ($):</td>
                                        <td>
                                            <input type="number" step="0.01" id="shipping_fee" name="shipping_fee" class="form-control-plaintext" value="0.00" readonly>
                                            <input type="hidden" name="shipping_fee_rate" value="0.00">
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-end">Total Invoice Amount ($):</td>
                                        <td><input type="number" step="0.01" id="invoice_total" name="invoice_total" class="form-control-plaintext" value="0.00" readonly></td>
                                        <td></td>
                                    </tr>
                                    <tr id="processing_fee_tr" style="display: none;">
                                        <td colspan="5" class="text-end">Processing Fee 3% ($):</td>
                                        <td><input type="number" step="0.01" id="processing_fee" name="processing_fee" class="form-control-plaintext" value="0.00" readonly></td>
                                        <td></td>
                                    </tr>
                                    <tr class="fw-bold co-sum-grand">
                                        <td colspan="5" class="text-end pb-3">Grand Total ($):</td>
                                        <td class="pb-3" id="grand_total"><input type="number" step="0.01" id="amount_to_pay" name="amount_to_pay" class="form-control-plaintext fw-bold" value="0.00" readonly></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- ===== Buttons ===== --}}
                    <div class="d-flex justify-content-end gap-2 pt-4 co-footer">
                        <button type="button" class="gray_button co-cancel text-uppercase" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="green_button text-uppercase"><i class="fas fa-plus"></i> Save Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .create_order_modal .modal-dialog { max-width: min(1100px, 95vw); }
    .co-label { display: block; font-size: 14px; color: #5C656D; margin-bottom: 4px; }
    .co-cancel { background: #B3B3B3; min-width: 100px; justify-content: center; }
    .co-cancel + .green_button { min-width: 100px; justify-content: center; }

    /* Items table */
    .co-table { min-width: 820px; }
    .co-table tbody tr { border-bottom: 1px solid #ECEDEE; }
    .co-table tfoot td { border: 0; padding: 6px 10px; font-size: 15px; }
    .co-table tfoot input { padding: 0; text-align: right; font-size: 15px; -moz-appearance: textfield; appearance: textfield; }
    .co-table tfoot input::-webkit-outer-spin-button,
    .co-table tfoot input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    #createOrderModal .form-control-sm { height: 36px; font-size: 14px; }
    #order_items_table .remove-order-item-btn { background: none !important; box-shadow: none !important; border: 0; padding: 4px 8px; color: #E5484D; font-size: 17px; cursor: pointer; }

    /* Select2 */
    #createOrderModal .select2-container { width: 100% !important; }
    #createOrderModal .select2-selection--single { height: 36px; border-color: #D6D8DA; }
    #createOrderModal .select2-selection__rendered { line-height: 34px !important; font-size: 14px; }
    #createOrderModal .select2-selection__arrow { height: 34px !important; }
    #createOrderModal .select2-results__option { font-size: 14px; padding: 6px 10px; }

    /* Color options in the Color dropdown */
    .color-swatch-box { display: inline-block; width: 14px; height: 14px; margin-right: 8px; border: 1px solid rgba(0, 0, 0, .25); border-radius: 2px; vertical-align: middle; }
    .color-option-wrapper { display: inline-flex; align-items: center; }

    /* Desktop: mobile-only icons hidden, sections always open */
    #createOrderModal .co-chev { display: none; }
    #createOrderModal .co-head-right { display: inline-flex; align-items: center; gap: 12px; }

    /* =====================================================================
       MOBILE ONLY (up to 767px) — 
       ===================================================================== */
    @media (max-width: 767.98px) {
        .create_order_modal .modal-dialog { max-width: none; margin: 12px; }
        #createOrderModal .modal-content { padding: 0 10px 12px !important; }
        #createOrderModal .modal-header { padding: 12px 2px 10px; }
        #createOrderModal .modal-title { font-size: 16px !important; }
        #createOrderModal .modal-body { padding: 10px 0 0 !important; }

        /* sections = white cards that open / close */
        #createOrderModal .co-section { margin-bottom: 10px !important; padding: 10px 12px !important; border: 1px solid #E1E3E5; border-radius: 8px !important; background: #fff !important; box-shadow: 0 2px 6px rgba(20, 25, 29, .06); }
        #createOrderModal .co-sec-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin: 0 !important; cursor: pointer; }
        #createOrderModal .co-sec-head h6 { margin: 0 !important; font-size: 13px !important; }
        #createOrderModal .co-chev { display: inline-block; font-size: 11px; color: #5C656D; transition: transform .2s; }
        #createOrderModal .co-section.co-open .co-chev { transform: rotate(90deg); }
        #createOrderModal #addOrderItemRowBtn { font-size: 11px !important; color: #47D6B6 !important; text-transform: none !important; }

        #createOrderModal .co-sec-info .co-sec-body { --bs-gutter-y: 8px; margin-top: 8px; }
        #createOrderModal .co-sec-info:not(.co-open) .co-sec-body { display: none; }
        #createOrderModal .co-label { margin-bottom: 3px; font-size: 11px; }
        #createOrderModal .form-control-sm { height: 30px; font-size: 12px; }
        #createOrderModal .select2-selection--single { height: 30px; }
        #createOrderModal .select2-selection__rendered { line-height: 28px !important; font-size: 12px; }
        #createOrderModal .select2-selection__arrow { height: 28px !important; }

        /* items: one card per item */
        #createOrderModal .co-sec-items > .bg-white { overflow: visible !important; background: transparent !important; }
        #createOrderModal .co-table { display: block; min-width: 0; }
        #createOrderModal .co-table thead { display: none; }
        #createOrderModal .co-sec-items:not(.co-open) #order_items_body { display: none; }
        #createOrderModal #order_items_body { display: block; counter-reset: co-item; }
        #createOrderModal #order_items_body:not(:empty) { margin-top: 10px; }
        #createOrderModal #order_items_body > tr {
            counter-increment: co-item;
            display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 8px;
            margin-bottom: 10px; padding: 10px; border: 1px solid #E1E3E5 !important; border-radius: 8px;
        }
        #createOrderModal #order_items_body > tr::before { content: "#" counter(co-item); grid-row: 1; grid-column: 1; align-self: center; font-size: 13px; font-weight: 600; color: #14191D; }
        #createOrderModal #order_items_body > tr > td { display: block; padding: 0 !important; border: 0 !important; font-size: 12px !important; white-space: normal; }
        #createOrderModal #order_items_body > tr > td::before { display: block; margin-bottom: 3px; font-size: 11px; color: #5C656D; }
        #createOrderModal #order_items_body > tr > td:nth-child(1) { grid-column: 1 / -1; }
        #createOrderModal #order_items_body > tr > td:nth-child(1)::before { content: "Product"; }
        #createOrderModal #order_items_body > tr > td:nth-child(2)::before { content: "Size"; }
        #createOrderModal #order_items_body > tr > td:nth-child(3)::before { content: "Color"; }
        #createOrderModal #order_items_body > tr > td:nth-child(4)::before { content: "Quantity"; }
        #createOrderModal #order_items_body > tr > td:nth-child(5)::before { content: "Unit Price ($)"; }
        #createOrderModal #order_items_body > tr > td:nth-child(4) input,
        #createOrderModal #order_items_body > tr > td:nth-child(5) input { width: 100% !important; float: none !important; text-align: left !important; }
        #createOrderModal #order_items_body > tr > td:nth-child(6) { grid-column: 1 / -1; display: flex; justify-content: space-between; text-align: right !important; font-weight: 600; }
        #createOrderModal #order_items_body > tr > td:nth-child(6)::before { content: "Total ($)"; margin: 0; font-size: 12px; font-weight: 400; }
        #createOrderModal #order_items_body > tr > td:nth-child(7) { grid-row: 1; grid-column: 2; justify-self: end; }
        #createOrderModal #order_items_table .remove-order-item-btn { padding: 2px 6px; border-radius: 4px; background: #FDECEC !important; font-size: 12px; }

        /* Order Summary: its own card */
        #createOrderModal .co-table tfoot { display: block; margin-top: 10px; padding: 10px 12px; border: 1px solid #E1E3E5; border-radius: 8px; background: #fff; box-shadow: 0 2px 6px rgba(20, 25, 29, .06); }
        #createOrderModal .co-table tfoot::before { content: "Order Summary"; display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #14191D; }
        #createOrderModal .co-table tfoot tr { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 4px 0; }
        #createOrderModal .co-table tfoot tr[style*="display: none"] { display: none !important; }
        #createOrderModal .co-table tfoot td { padding: 0 !important; font-size: 12px; text-align: left !important; }
        #createOrderModal .co-table tfoot td:empty { display: none; }
        #createOrderModal .co-table tfoot td:nth-child(2) { flex: 0 0 90px; }
        #createOrderModal .co-table tfoot input { font-size: 12px; font-weight: 600; }
        #createOrderModal .co-table tfoot .co-sum-grand { margin-top: 6px; padding-top: 10px; border-top: 1px solid #E1E3E5; }
        #createOrderModal .co-table tfoot .co-sum-grand td, #createOrderModal .co-table tfoot .co-sum-grand input { font-size: 15px; }

        /* buttons: Cancel + Save on the right */
        #createOrderModal .co-footer { padding-top: 6px !important; }
        #createOrderModal .co-footer button { min-width: 0; padding: 6px 14px !important; font-size: 12px !important; text-transform: none !important; }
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
        // Mobile only (UI): open / close the popup sections. On desktop the sections are always open.
        $(document).on('click', '#createOrderModal .co-sec-head', function (e) {
            if ($(e.target).closest('#addOrderItemRowBtn').length) return;
            $(this).closest('.co-section').toggleClass('co-open');
        });
        $('#addOrderItemRowBtn').on('click', function () { $(this).closest('.co-section').addClass('co-open'); });
        // before the form checks the fields, open every section so nothing required stays hidden
        $('#createOrderForm button[type="submit"]').on('click', function () { $('#createOrderModal .co-section').addClass('co-open'); });
        $('#createOrderModal').on('hidden.bs.modal', function () { $('#createOrderModal .co-section').removeClass('co-open'); });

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