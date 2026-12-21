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
    .blue_button {
        background-color: #52A8F5;
        padding: 5px 10px;
        box-shadow: 0px 3px 16px 0px #52A8F529;
        border-radius: 5px;
        color: #FFFFFF;
        border: unset;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }
    .blue_button:hover {
        background-color: #3b93e3;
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
    .form-section {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 5px;
        margin-bottom: 20px;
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

    /* ---------- Main card ---------- */
#customInventoryOrderForm .main_filter_card {
    padding: 0 !important;
    background: #fff;
    border: .1px solid #e6eaf0;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(20, 25, 29, 0.05);
    overflow: hidden;
}

/* ---------- Top action bar (Save Draft / Add to Stock) ---------- */
#customInventoryOrderForm .main_filter_card > .row:first-child {
    margin: 0 !important;
    padding: 12px 20px !important;
    gap: 0 !important;
    background: #fafbfc;
    border-bottom: 1px solid #e6eaf0 !important;
    justify-content: flex-end;
}

#customInventoryOrderForm .main_filter_card > .row:first-child .row {
    display: flex;
    flex-wrap: nowrap;
    gap: 8px;
    margin: 0;
}

#customInventoryOrderForm .main_filter_card > .row:first-child .col-auto {
    padding: 0;
}

/* ---------- Buttons: same size / shape ---------- */
#customInventoryOrderForm .gray_button,
#customInventoryOrderForm .green_button,
#customInventoryOrderForm .blue_button {
    height: 34px;
    padding: 0 16px;
    font-size: 12px;
    font-weight: 500;
    border-radius: unset;
    white-space: nowrap;
    transition: background-color .2s ease, box-shadow .2s ease, transform .1s ease;
}

#customInventoryOrderForm .gray_button:hover { background: #e4e7eb; }
#customInventoryOrderForm .green_button:hover { background: #3cc5a6; }
#customInventoryOrderForm .gray_button:active,
#customInventoryOrderForm .green_button:active,
#customInventoryOrderForm .blue_button:active { transform: scale(.97); }

/* ---------- Sections ---------- */
#customInventoryOrderForm .form-section {
    margin: 16px 20px 0 !important;
    padding: 18px 20px;
    background: #fff;
    border: 1px solid #e6eaf0;
    border-radius: 10px;
}

#customInventoryOrderForm .form-section:last-child {
    margin-bottom: 20px !important;
}

/* ---------- Labels + inputs ---------- */
#customInventoryOrderForm .form-label {
    margin-bottom: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #5C656D;
}

#customInventoryOrderForm .form-control,
#customInventoryOrderForm .form-control-sm,
#customInventoryOrderForm .form-select {
    min-height: 34px;
    padding: 6px 12px;
    font-size: 12px;
    color: #14191D;
    background-color: #fff;
    border: 1px solid #dfe3e8;
    border-radius: 8px;
    box-shadow: none;
    transition: border-color .2s ease, box-shadow .2s ease;
}

#customInventoryOrderForm textarea.form-control {
    min-height: 74px;
    resize: vertical;
}

#customInventoryOrderForm .form-control:focus,
#customInventoryOrderForm .form-select:focus {
    border-color: #47D6B6;
    box-shadow: 0 0 0 3px rgba(71, 214, 182, 0.15);
    outline: none;
}

#customInventoryOrderForm .form-control::placeholder {
    color: #aab1b9;
}

/* ---------- "Order Items" header row ---------- */
#customInventoryOrderForm .form-section > .row[style*="margin-bottom"] {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 0 0 12px !important;
    padding-bottom: 12px;
    border-bottom: 1px solid #eef0f3;
}

#customInventoryOrderForm .form-section > .row[style*="margin-bottom"] > .col-auto {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0;
    margin: 0;
}

#customInventoryOrderForm .form-section h6 {
    font-size: 14px;
    font-weight: 600;
    color: #14191D !important;
}

#customInventoryOrderForm #duplicateRowBtn {
    margin-right: 0 !important;   /* inline margin override */
}

/* ---------- Items table ---------- */
#customInventoryOrderForm .recent_order {
    padding: 0 !important;
    border: 1px solid #e6eaf0;
    border-radius: 8px;
    overflow-x: auto;
}

#customInventoryOrderForm #order_items_table {
    min-width: 900px !important;   /* squish wenna ba, scroll wenawa */
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

#customInventoryOrderForm #order_items_table thead th {
    padding: 10px 12px;
    font-size: 11px;
    font-weight: 500;
    white-space: nowrap;
    border: 0;
}

#customInventoryOrderForm #order_items_table tbody td {
    padding: 8px 10px;
    vertical-align: middle;
    font-size: 12px;
    color: #14191D;
    border: 0;
    border-bottom: 1px solid #eef0f3;
    background: #fff;
}

#customInventoryOrderForm #order_items_table tbody tr:last-child td {
    border-bottom: 0;
}

#customInventoryOrderForm #order_items_table tbody tr:hover td {
    background: #fafbfc;
}

#customInventoryOrderForm #order_items_table input[type="checkbox"] {
    cursor: pointer;
}

/* Inputs inside rows (JS eken enna rows walatath apply wenawa) */
#customInventoryOrderForm #order_items_body .form-control,
#customInventoryOrderForm #order_items_body select,
#customInventoryOrderForm #order_items_body input:not([type="checkbox"]) {
    width: 100%;
    min-height: 32px;
    padding: 4px 10px;
    font-size: 12px;
}

#customInventoryOrderForm #order_items_body input[type="number"] {
    text-align: right;
}

/* ---------- Select2 (form + rows) ---------- */
#customInventoryOrderForm .select2-container {
    width: 100% !important;
}

#customInventoryOrderForm .select2-container--default .select2-selection--single {
    height: 34px;
    border: 1px solid #dfe3e8;
    border-radius: 8px;
}

#customInventoryOrderForm .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 32px;
    padding-left: 12px;
    font-size: 12px;
    color: #14191D;
}

#customInventoryOrderForm .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 32px;
}

#customInventoryOrderForm .select2-container--default.select2-container--focus .select2-selection--single,
#customInventoryOrderForm .select2-container--default.select2-container--open .select2-selection--single {
    border-color: #47D6B6;
    box-shadow: 0 0 0 3px rgba(71, 214, 182, 0.15);
}

#customInventoryOrderForm #order_items_body .select2-container--default .select2-selection--single {
    height: 32px;
}

#customInventoryOrderForm #order_items_body .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 30px;
}

/* ---------- Validation text ---------- */
#customInventoryOrderForm .text-danger {
    margin-top: 4px;
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {
    #customInventoryOrderForm .form-section {
        margin: 12px 10px 0 !important;
        padding: 14px;
    }

    #customInventoryOrderForm .main_filter_card > .row:first-child {
        padding: 10px !important;
    }

    #customInventoryOrderForm .main_filter_card > .row:first-child > .col-auto,
    #customInventoryOrderForm .main_filter_card > .row:first-child .row {
        width: 100%;
    }

    #customInventoryOrderForm .main_filter_card > .row:first-child .row > .col-auto {
        flex: 1 1 0;
    }

    #customInventoryOrderForm .main_filter_card > .row:first-child button {
        width: 100%;
    }

    #customInventoryOrderForm .custom-footer-bar {
        padding: 12px !important;
        gap: 12px !important;
    }

    #customInventoryOrderForm .custom-footer-fields,
    #customInventoryOrderForm .custom-footer-field-inv,
    #customInventoryOrderForm .custom-footer-field-desc,
    #customInventoryOrderForm .custom-footer-actions,
    #customInventoryOrderForm .custom-footer-actions .row {
        width: 100%;
        flex: 1 1 100%;
    }

    #customInventoryOrderForm .custom-footer-actions .row > .col-auto {
        flex: 1 1 0;
    }

    #customInventoryOrderForm .custom-footer-actions button {
        width: 100%;
    }
}
#customInventoryOrderForm .custom-footer-bar {
    margin: 20px 0 0 !important;
    padding: 14px 20px !important;
    background: #fafbfc;
    border-top: 1px solid #e6eaf0;
    border-bottom: 0 !important;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
}
#customInventoryOrderForm .custom-footer-fields {
    flex: 1 1 420px;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 14px;
}
#customInventoryOrderForm .custom-footer-field-inv {
    flex: 0 1 240px;
    min-width: 190px;
}
#customInventoryOrderForm .custom-footer-field-desc {
    flex: 1 1 240px;
    min-width: 200px;
}
#customInventoryOrderForm .custom-footer-field-desc textarea.form-control {
    min-height: 34px;
    height: 34px;
    resize: vertical;
}
#customInventoryOrderForm .custom-footer-actions {
    padding: 0;
}
#customInventoryOrderForm .custom-footer-actions .row {
    display: flex;
    flex-wrap: nowrap;
    gap: 8px;
    margin: 0;
}
#customInventoryOrderForm .custom-footer-actions .col-auto {
    padding: 0;
}
.red_button {
    color: #dc3545 !important;
    background-color: transparent;
    padding: 3px 7px;
    font-size: 12px;
    border: 1px solid #dc3545 !important;
}
#customInventoryOrderForm .recent_order {
    padding-bottom: 14px !important;   /* table ekata pahalin gap eka */
}

</style>

    @section('topic')
        <div>
            <span class="top_topic_text">Create Custom Inventory Order</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('inventory_orders') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    @endsection

    <form id="customInventoryOrderForm" action="{{ route('inventory_orders.custom.store') }}" method="POST">
        @csrf

        <div class="col-lg-12">
            <div class="card main_filter_card" style="padding: 10px;" >
                {{-- <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">

                    <div class="col-auto ml-auto" style="padding: unset;">
                        <div class="row">
                            <div class="col-auto">
                                <button type="submit" name="action" value="draft" class="gray_button">
                                    Create & Save Draft
                                </button>
                            </div>
                            <div class="col-auto">
                                <button type="submit" name="action" value="stock" class="green_button">
                                    Create & Add to Stock
                                </button>
                            </div>
                        </div>

                    </div>
                </div> --}}

                <div class="form-section">
                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-auto">
                            <h6 style="margin: 0; color: #5C656D;">Order Items</h6>
                        </div>
                        <div class="col-auto ml-auto">
                            <button type="button" class="blue_button" id="duplicateRowBtn" style="display: none; margin-right: 5px;">
                                <i class="fas fa-copy"></i> Duplicate
                            </button>
                            <button type="button" class="green_button" id="addRowBtn">
                                <i class="fas fa-plus"></i> Add Row
                            </button>
                        </div>
                    </div>

                    <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                        <table class="table align-items-center" id="order_items_table" style="min-width: 100%;">
                            <thead style="background-color: #717070;">
                                <th scope="col" class="table_header_text" style="width: 40px; text-align: center;">
                                    <input type="checkbox" id="selectAllRows" style="cursor: pointer;">
                                </th>
                                <th scope="col" class="table_header_text">Product ID</th>
                                <th scope="col" class="table_header_text">Sub Product ID</th>
                                <th scope="col" class="table_header_text">Size ID</th>
                                <th scope="col" class="table_header_text">Color ID</th>
                                <th scope="col" class="table_header_text" style="text-align: right;">Quantity</th>
                                <th scope="col" class="table_header_text" style="text-align: right; width: 8%;">Unit Price ($)</th>
                                <th scope="col" class="table_header_text" style="text-align: right; width: 8%;">Total ($)</th>
                                <th scope="col" class="table_header_text" style="text-align: center;">Action</th>
                            </thead>

                            <tbody id="order_items_body">
                                <!-- First row will be added here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row custom-footer-bar">
                    <div class="custom-footer-fields">
                        <div class="custom-footer-field-inv">
                            <label for="inventory_type_id" class="form-label mb-1">Inventory Type <span style="color: red;">*</span></label>
                            @if ($canSelectInventoryType)
                                <select class="form-control form-control-sm" id="inventory_type_id" name="inventory_type_id" required>
                                    <option value="">Select Inventory Type</option>
                                    @foreach($inventoryTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('inventory_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" class="form-control form-control-sm" value="{{ $singleInventoryType->name ?? 'N/A' }}" readonly>
                                <input type="hidden" id="inventory_type_id" name="inventory_type_id" value="{{ $singleInventoryType->id ?? '' }}">
                            @endif
                            @error('inventory_type_id')
                                <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="custom-footer-field-desc">
                            <label for="description" class="form-label mb-1">Description</label>
                            <textarea class="form-control form-control-sm" id="description" name="description" rows="1" placeholder="Enter description (optional)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-auto ml-auto custom-footer-actions">
                        <div class="row">
                            <div class="col-auto">
                                <button type="submit" name="action" value="draft" class="gray_button">
                                    Create & Save Draft
                                </button>
                            </div>
                            <div class="col-auto">
                                <button type="submit" name="action" value="stock" class="green_button">
                                    Create & Add to Stock
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>

    <script>
        let rowCount = 0;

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

        function escapeHtml(text) {
            if (!text) return '';
            return $('<div>').text(text).html();
        }

        function updateDuplicateButtonVisibility() {
            const checkedCount = $('.row-select-checkbox:checked').length;
            if (checkedCount > 0) {
                $('#duplicateRowBtn').fadeIn(150);
            } else {
                $('#duplicateRowBtn').fadeOut(150);
            }
        }

        function getRowData($row) {
            const productSelect = $row.find('.product-id-input');
            const productId = productSelect.val();
            let productText = '';
            if (productId) {
                const sel = productSelect.select2('data');
                productText = (sel && sel[0] && sel[0].text) ? sel[0].text : productSelect.find('option:selected').text();
            }

            const subProductSelect = $row.find('.sub-product-id-input');
            const subProductId = subProductSelect.val();
            let subProductText = '';
            if (subProductId) {
                const sel = subProductSelect.select2('data');
                subProductText = (sel && sel[0] && sel[0].text) ? sel[0].text : subProductSelect.find('option:selected').text();
            }

            const sizeSelect = $row.find('.size-id-input');
            const sizeId = sizeSelect.val();
            let sizeText = '';
            if (sizeId) {
                const sel = sizeSelect.select2('data');
                sizeText = (sel && sel[0] && sel[0].text) ? sel[0].text : sizeSelect.find('option:selected').text();
            }

            const colorSelect = $row.find('.color-id-input');
            const colorId = colorSelect.val();
            let colorText = '';
            let colorHex = '';
            if (colorId) {
                const sel = colorSelect.select2('data');
                colorText = (sel && sel[0] && sel[0].text) ? sel[0].text : colorSelect.find('option:selected').text();
                colorHex = (sel && sel[0] && sel[0].hex) ? sel[0].hex : (colorSelect.find('option:selected').data('hex') || colorSelect.find('option:selected').attr('data-hex') || '');
            }

            const qty = $row.find('.qty-input').val();
            const unitPrice = $row.find('.unit-price-input').val();

            return {
                productId: productId || '',
                productText: productText ? productText.trim() : '',
                subProductId: subProductId || '',
                subProductText: subProductText ? subProductText.trim() : '',
                sizeId: sizeId || '',
                sizeText: sizeText ? sizeText.trim() : '',
                colorId: colorId || '',
                colorText: colorText ? colorText.trim() : '',
                colorHex: colorHex ? colorHex.toString().trim() : '',
                qty: qty !== undefined ? qty : '',
                unitPrice: unitPrice !== undefined ? unitPrice : ''
            };
        }

        $(document).ready(function() {
            // Add first row
            addRow();

            // Add row button click
            $('#addRowBtn').on('click', function() {
                addRow();
            });

            // Duplicate button click handler
            $('#duplicateRowBtn').on('click', function() {
                const $checkedRows = $('#order_items_body .order-item-row').filter(function() {
                    return $(this).find('.row-select-checkbox').is(':checked');
                });

                if ($checkedRows.length === 0) {
                    toastr.warning('Please select at least one row to duplicate!', 'Warning!');
                    return;
                }

                $checkedRows.each(function() {
                    const rowData = getRowData($(this));
                    addRow(rowData);
                });

                // Uncheck checkboxes after duplication
                $('.row-select-checkbox').prop('checked', false);
                $('#selectAllRows').prop('checked', false);
                updateDuplicateButtonVisibility();

                toastr.success(`${$checkedRows.length} row(s) duplicated successfully!`, 'Success!');
            });

            // Select all rows checkbox
            $(document).on('change', '#selectAllRows', function() {
                $('.row-select-checkbox').prop('checked', $(this).is(':checked'));
                updateDuplicateButtonVisibility();
            });

            // Update selectAll when individual checkboxes change
            $(document).on('change', '.row-select-checkbox', function() {
                const totalCheckboxes = $('.row-select-checkbox').length;
                const checkedCheckboxes = $('.row-select-checkbox:checked').length;
                $('#selectAllRows').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
                updateDuplicateButtonVisibility();
            });

            // Remove row handler (delegated event)
            $(document).on('click', '.remove-row-btn', function() {
                if ($('#order_items_body tr').length > 1) {
                    const row = $(this).closest('tr');
                    // Destroy Select2 instances before removing
                    row.find('select').each(function() {
                        if ($(this).hasClass('select2-hidden-accessible')) {
                            $(this).select2('destroy');
                        }
                    });
                    row.remove();
                    calculateTotals();

                    const totalCheckboxes = $('.row-select-checkbox').length;
                    const checkedCheckboxes = $('.row-select-checkbox:checked').length;
                    $('#selectAllRows').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
                    updateDuplicateButtonVisibility();
                } else {
                    toastr.warning('At least one row is required!', 'Warning!');
                }
            });

            // Calculate totals on input change
            $(document).on('input', '.qty-input, .unit-price-input', function() {
                calculateRowTotal($(this).closest('tr'));
                calculateTotals();
            });
        });

        function addRow(data = null) {
            rowCount++;

            let productOptions = '<option value="">Select Product</option>';
            if (data && data.productId) {
                productOptions += `<option value="${data.productId}" selected>${escapeHtml(data.productText)}</option>`;
            }

            let subProductOptions = '<option value="">Select Sub Product</option>';
            let subProductDisabled = 'disabled';
            if (data && data.productId) {
                subProductDisabled = '';
                if (data.subProductId) {
                    subProductOptions += `<option value="${data.subProductId}" selected>${escapeHtml(data.subProductText)}</option>`;
                }
            }

            let sizeOptions = '<option value="">Select Size</option>';
            if (data && data.sizeId) {
                sizeOptions += `<option value="${data.sizeId}" selected>${escapeHtml(data.sizeText)}</option>`;
            }

            let colorOptions = '<option value="">Select Color</option>';
            if (data && data.colorId) {
                const hexAttr = data.colorHex ? ` data-hex="${escapeHtml(data.colorHex)}"` : '';
                colorOptions += `<option value="${data.colorId}"${hexAttr} selected>${escapeHtml(data.colorText)}</option>`;
            }

            const qtyVal = (data && data.qty !== undefined) ? data.qty : '';
            const unitPriceVal = (data && data.unitPrice !== undefined) ? data.unitPrice : '';

            const row = `
                <tr class="order-item-row">
                    <td class="table_body_text_2" style="text-align: center; vertical-align: middle;">
                        <input type="checkbox" class="row-select-checkbox" style="cursor: pointer;">
                    </td>
                    <td class="table_body_text_2">
                        <select class="form-control form-control-sm product-id-input"
                                name="items[${rowCount}][product_id]"
                                data-row-index="${rowCount}"
                                required>
                            ${productOptions}
                        </select>
                    </td>
                    <td class="table_body_text_2">
                        <select class="form-control form-control-sm sub-product-id-input"
                                name="items[${rowCount}][sub_product_id]"
                                data-row-index="${rowCount}"
                                required
                                ${subProductDisabled}>
                            ${subProductOptions}
                        </select>
                    </td>
                    <td class="table_body_text_2">
                        <select class="form-control form-control-sm size-id-input"
                                name="items[${rowCount}][size_id]"
                                data-row-index="${rowCount}"
                                required>
                            ${sizeOptions}
                        </select>
                    </td>
                    <td class="table_body_text_2">
                        <select class="form-control form-control-sm color-id-input"
                                name="items[${rowCount}][color_master_id]"
                                data-row-index="${rowCount}">
                            ${colorOptions}
                        </select>
                    </td>
                    <td class="table_body_text_2" style="text-align: right;">
                        <input type="number" class="form-control form-control-sm qty-input"
                               name="items[${rowCount}][qty]"
                               placeholder="Qty"
                               required
                               min="1"
                               step="1"
                               value="${qtyVal}"
                               style="text-align: right; width: 3rem;">
                    </td>
                    <td class="table_body_text_2" style="text-align: right;">
                        <input type="number" class="form-control form-control-sm unit-price-input"
                               name="items[${rowCount}][unit_price]"
                               placeholder="0.00"
                               required
                               min="0"
                               step="0.01"
                               value="${unitPriceVal}"
                               style="text-align: right; width: 4rem;">
                    </td>
                    <td class="table_body_text_2" style="text-align: right;">
                        <span class="row-total">0.00</span>
                    </td>
                    <td class="table_body_text_2" style="text-align: center;">
                        <button type="button" class="red_button remove-row-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            const $row = $(row);
            $('#order_items_body').append($row);
            $('#selectAllRows').prop('checked', false);
            initializeSelect2ForRow($row);

            if (data) {
                calculateRowTotal($row);
                calculateTotals();
            }
        }

        function initializeSelect2ForRow(row) {
            // Initialize Product Select2
            const productSelect = row.find('.product-id-input');
            productSelect.select2({
                placeholder: 'Search Product...',
                allowClear: true,
                ajax: {
                    url: '{{ route("inventory_orders.api.products") }}',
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
            const subProductSelect = row.find('.sub-product-id-input');
            const currentProductId = productSelect.val();

            if (currentProductId) {
                subProductSelect.prop('disabled', false);
                subProductSelect.select2({
                    placeholder: 'Search Sub Product...',
                    allowClear: true,
                    ajax: {
                        url: '{{ url("inventory_orders/api/sub-products") }}/' + currentProductId,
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
            } else {
                subProductSelect.select2({
                    placeholder: 'Select Product First',
                    allowClear: true,
                    disabled: true
                });
            }

            // Initialize Size Select2
            const sizeSelect = row.find('.size-id-input');
            sizeSelect.select2({
                placeholder: 'Search Size...',
                allowClear: true,
                ajax: {
                    url: '{{ route("inventory_orders.api.sizes") }}',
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

            // Initialize Color Select2
            const colorSelect = row.find('.color-id-input');
            colorSelect.select2({
                placeholder: 'Search Color...',
                allowClear: true,
                templateResult: formatColorOption,
                templateSelection: formatColorOption,
                ajax: {
                    url: '{{ route("inventory_orders.api.colors") }}',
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

            // Handle Product selection - load sub-products
            productSelect.on('select2:select', function (e) {
                const productId = e.params.data.id;
                const row = $(this).closest('.order-item-row');
                const subProductSelect = row.find('.sub-product-id-input');

                // Enable and load sub-products
                subProductSelect.prop('disabled', false).html('<option value="">Loading...</option>');
                subProductSelect.select2('destroy');
                subProductSelect.select2({
                    placeholder: 'Search Sub Product...',
                    allowClear: true,
                    ajax: {
                        url: '{{ url("inventory_orders/api/sub-products") }}/' + productId,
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

            // Handle Product clear - reset sub-products and colors
            productSelect.on('select2:clear', function (e) {
                const row = $(this).closest('.order-item-row');
                const subProductSelect = row.find('.sub-product-id-input');

                subProductSelect.val(null).trigger('change');
                subProductSelect.prop('disabled', true);
                subProductSelect.select2('destroy');
                subProductSelect.select2({
                    placeholder: 'Select Product First',
                    allowClear: true,
                    disabled: true
                });
            });

            // Handle Sub Product selection - load colors/unit price
            subProductSelect.on('select2:select', function (e) {
                const subProductId = e.params.data.id;
                const row = $(this).closest('.order-item-row');
                const unitPriceInput = row.find('.unit-price-input');

                $.ajax({
                    url: '{{ url("inventory_orders/api/unit_price") }}/' + subProductId,
                    dataType: 'json',
                    success: function (data) {
                        unitPriceInput.val(data.unit_price);
                        calculateRowTotal(row);
                        calculateTotals();
                    },
                    error: function (xhr, status, error) {
                        unitPriceInput.val(0.00);
                        calculateRowTotal(row);
                        calculateTotals();
                    }
                });
            });

            // Handle Sub Product clear - reset unit price
            subProductSelect.on('select2:clear', function (e) {
                const row = $(this).closest('.order-item-row');
                const unitPriceInput = row.find('.unit-price-input');
                unitPriceInput.val(0.00);
                calculateRowTotal(row);
                calculateTotals();
            });
        }

        function calculateRowTotal(row) {
            const qty = parseFloat(row.find('.qty-input').val()) || 0;
            const unitPrice = parseFloat(row.find('.unit-price-input').val()) || 0;
            const total = qty * unitPrice;
            row.find('.row-total').text('$' + total.toFixed(2));
        }

        function calculateTotals() {
            let grandTotal = 0;
            $('.order-item-row').each(function() {
                const qty = parseFloat($(this).find('.qty-input').val()) || 0;
                const unitPrice = parseFloat($(this).find('.unit-price-input').val()) || 0;
                grandTotal += (qty * unitPrice);
            });
        }

        let clickedAction = 'draft';
        $('#customInventoryOrderForm button[type="submit"][name="action"]').on('click', function() {
            clickedAction = $(this).val();
        });

        // Form validation
        $('#customInventoryOrderForm').on('submit', function(e) {
            const action = (e.originalEvent && e.originalEvent.submitter && e.originalEvent.submitter.value)
                ? e.originalEvent.submitter.value
                : clickedAction;

            const inventoryTypeId = $('#inventory_type_id').val();
            if (!inventoryTypeId) {
                e.preventDefault();
                toastr.error('Please select an inventory type!', 'Error!');
                return false;
            }

            const rowCount = $('#order_items_body tr').length;
            if (rowCount === 0) {
                e.preventDefault();
                toastr.error('Please add at least one order item!', 'Error!');
                return false;
            }

            // Validate all rows have required fields
            let isValid = true;
            let isColorValid = true;
            $('.order-item-row').each(function() {
                const productId = $(this).find('.product-id-input').val();
                const subProductId = $(this).find('.sub-product-id-input').val();
                const sizeId = $(this).find('.size-id-input').val();
                const colorId = $(this).find('.color-id-input').val();
                const qty = $(this).find('.qty-input').val();
                const unitPrice = $(this).find('.unit-price-input').val();

                if (!productId || !subProductId || !sizeId || !qty || !unitPrice) {
                    isValid = false;
                }

                if (action === 'stock' && !colorId) {
                    isColorValid = false;
                }
            });

            if (!isValid) {
                e.preventDefault();
                toastr.error('Please fill all required fields in all rows!', 'Error!');
                return false;
            } else if (!isColorValid) {
                e.preventDefault();
                toastr.error('Please select a color for all rows before adding to stock!', 'Error!');
                return false;
            } else {
                $(".main-loading").fadeIn();
            }
        });
    </script>

@endsection

