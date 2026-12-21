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
    .qty-column{
        min-width: 4rem;
        max-width: 6rem;
    }
    .unit-price-column,
    .total-column {
        min-width: 6rem;
        max-width: 10rem;
    }

    /* ---------- Main card ---------- */
#inventoryOrderEditForm .main_filter_card {
    padding: 0 !important;
    background: #fff;
    border: 1px solid #e6eaf0;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(20, 25, 29, 0.05);
    overflow: hidden;
}

/* ---------- Top action bar (Update) ---------- */
#inventoryOrderEditForm .main_filter_card > .row:first-child {
    margin: 0 !important;
    padding: 12px 20px !important;
    gap: 0 !important;
    background: #fafbfc;
    border-bottom: 1px solid #e6eaf0 !important;
    justify-content: flex-end;
}

#inventoryOrderEditForm .main_filter_card > .row:first-child > .col-auto {
    padding: 0;
}

/* ---------- Buttons ---------- */
#inventoryOrderEditForm .gray_button,
#inventoryOrderEditForm .green_button {
    height: 34px;
    padding: 0 16px;
    font-size: 12px;
    font-weight: 500;
    border-radius: 8px;
    white-space: nowrap;
    transition: background-color .2s ease, box-shadow .2s ease, transform .1s ease;
}

#inventoryOrderEditForm .green_button:hover { background: #3cc5a6; }
#inventoryOrderEditForm .green_button:active { transform: scale(.97); }

#inventoryOrderEditForm .red_button {
    width: 30px;
    height: 30px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    border-radius: 6px;
    transition: background-color .2s ease;
}

#inventoryOrderEditForm .red_button:hover { background: #bb2d3b; }

/* ---------- Sections ---------- */
#inventoryOrderEditForm .form-section {
    margin: 16px 20px 0 !important;
    padding: 18px 20px;
    background: #fff;
    border: 1px solid #e6eaf0;
    border-radius: 10px;
}

#inventoryOrderEditForm .form-section:last-child {
    margin-bottom: 20px !important;
}

/* ---------- Labels + inputs ---------- */
#inventoryOrderEditForm .form-label {
    margin-bottom: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #5C656D;
}

#inventoryOrderEditForm .form-control,
#inventoryOrderEditForm .form-control-sm,
#inventoryOrderEditForm .form-select {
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

#inventoryOrderEditForm textarea.form-control {
    min-height: 74px;
    resize: vertical;
}

#inventoryOrderEditForm .form-control:focus,
#inventoryOrderEditForm .form-select:focus {
    border-color: #47D6B6;
    box-shadow: 0 0 0 3px rgba(71, 214, 182, 0.15);
    outline: none;
}

#inventoryOrderEditForm .form-control::placeholder {
    color: #aab1b9;
}

/* readonly (unit price) */
#inventoryOrderEditForm .form-control[readonly] {
    background-color: #f6f7f9;
    color: #5C656D;
}

/* ---------- "Order Items" header row ---------- */
#inventoryOrderEditForm .form-section > .row[style*="margin-bottom"] {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 0 0 12px !important;
    padding-bottom: 12px;
    border-bottom: 1px solid #eef0f3;
}

#inventoryOrderEditForm .form-section > .row[style*="margin-bottom"] > .col-auto {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0;
    margin: 0;
}

#inventoryOrderEditForm .form-section h6 {
    font-size: 14px;
    font-weight: 600;
    color: #14191D !important;
}

/* ---------- Items table ---------- */
#inventoryOrderEditForm .recent_order {
    padding: 0 0 14px !important;      /* table ekata pahalin scrollbar gap */
    border: 1px solid #e6eaf0;
    border-radius: 8px;
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: #c5cbd2 #f1f3f5;
}

#inventoryOrderEditForm .recent_order::-webkit-scrollbar { height: 8px; }
#inventoryOrderEditForm .recent_order::-webkit-scrollbar-track { background: #f1f3f5; border-radius: 8px; }
#inventoryOrderEditForm .recent_order::-webkit-scrollbar-thumb { background: #c5cbd2; border-radius: 8px; }
#inventoryOrderEditForm .recent_order::-webkit-scrollbar-thumb:hover { background: #a9b0b8; }

#inventoryOrderEditForm #order_items_table {
    min-width: 900px !important;       /* squish wenna ba, scroll wenawa */
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

#inventoryOrderEditForm #order_items_table thead th {
    padding: 10px 12px;
    font-size: 11px;
    font-weight: 500;
    white-space: nowrap;
    border: 0;
}

#inventoryOrderEditForm #order_items_table tbody td {
    padding: 8px 10px;
    vertical-align: middle;
    font-size: 12px;
    color: #14191D;
    border: 0;
    border-bottom: 1px solid #eef0f3;
    background: #fff;
}

#inventoryOrderEditForm #order_items_table tbody tr:last-child td {
    border-bottom: 0;
}

#inventoryOrderEditForm #order_items_table tbody tr:hover td {
    background: #fafbfc;
}

/* Inputs inside rows (JS eken enna rows walatath apply wenawa) */
#inventoryOrderEditForm #order_items_body .form-control,
#inventoryOrderEditForm #order_items_body select,
#inventoryOrderEditForm #order_items_body input {
    width: 100%;
    min-height: 32px;
    padding: 4px 10px;
    font-size: 12px;
}

#inventoryOrderEditForm #order_items_body input[type="number"] {
    text-align: right;
}

#inventoryOrderEditForm .row-total {
    font-weight: 600;
}

/* ---------- Select2 (form + rows) ---------- */
#inventoryOrderEditForm .select2-container {
    width: 100% !important;
}

#inventoryOrderEditForm .select2-container--default .select2-selection--single {
    height: 34px;
    border: 1px solid #dfe3e8;
    border-radius: 8px;
}

#inventoryOrderEditForm .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 32px;
    padding-left: 12px;
    font-size: 12px;
    color: #14191D;
}

#inventoryOrderEditForm .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 32px;
}

#inventoryOrderEditForm .select2-container--default.select2-container--focus .select2-selection--single,
#inventoryOrderEditForm .select2-container--default.select2-container--open .select2-selection--single {
    border-color: #47D6B6;
    box-shadow: 0 0 0 3px rgba(71, 214, 182, 0.15);
}

#inventoryOrderEditForm #order_items_body .select2-container--default .select2-selection--single {
    height: 32px;
}

#inventoryOrderEditForm #order_items_body .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 30px;
}

/* ---------- Validation text ---------- */
#inventoryOrderEditForm .text-danger {
    margin-top: 4px;
}

/* ---------- Mobile ---------- */
@media (max-width: 767px) {
    #inventoryOrderEditForm .form-section {
        margin: 12px 10px 0 !important;
        padding: 14px;
    }

    #inventoryOrderEditForm .main_filter_card > .row:first-child {
        padding: 10px !important;
    }

    #inventoryOrderEditForm .main_filter_card > .row:first-child > .col-auto,
    #inventoryOrderEditForm .main_filter_card > .row:first-child button {
        width: 100%;
    }

    #inventoryOrderEditForm .custom-footer-bar {
        padding: 12px !important;
        gap: 12px !important;
    }

    #inventoryOrderEditForm .custom-footer-fields,
    #inventoryOrderEditForm .custom-footer-field-inv,
    #inventoryOrderEditForm .custom-footer-field-desc,
    #inventoryOrderEditForm .custom-footer-actions,
    #inventoryOrderEditForm .custom-footer-actions button {
        width: 100%;
        flex: 1 1 100%;
    }
}
#inventoryOrderEditForm .custom-footer-bar {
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
#inventoryOrderEditForm .custom-footer-fields {
    flex: 1 1 420px;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 14px;
}
#inventoryOrderEditForm .custom-footer-field-inv {
    flex: 0 1 240px;
    min-width: 190px;
}
#inventoryOrderEditForm .custom-footer-field-desc {
    flex: 1 1 240px;
    min-width: 200px;
}
#inventoryOrderEditForm .custom-footer-field-desc textarea.form-control {
    min-height: 34px;
    height: 34px;
    resize: vertical;
}
#inventoryOrderEditForm .custom-footer-actions {
    padding: 0;
}
.red_button {
    color: #dc3545 !important;
    background-color: transparent;
    padding: 3px 7px;
    font-size: 12px;
    border: 1px solid #dc3545 !important;
}
</style>

    @section('topic')
        <div>
            <span class="top_topic_text">Update Inventory Order - #{{ $inventoryOrder->id }}</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('inventory_orders') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    @endsection

    <form id="inventoryOrderEditForm" action="{{ route('inventory_orders.update', $inventoryOrder->id) }}" method="POST">
        @csrf

        <div class="col-lg-12">
            <div class="card main_filter_card" style="padding: 10px;" >
                {{-- <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">

                    <div class="col-auto ml-auto" style="padding: unset;">
                        <button type="submit" class="green_button">
                            Update
                        </button>
                    </div>
                </div> --}}

                <div class="form-section">
                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-auto">
                            <h6 style="margin: 0; color: #5C656D;">Order Items</h6>
                        </div>
                        <div class="col-auto ml-auto">
                            <button type="button" class="green_button" id="addRowBtn">
                                <i class="fas fa-plus"></i> Add Row
                            </button>
                        </div>
                    </div>

                    <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                        <table class="table align-items-center" id="order_items_table" style="min-width: 100%;">
                            <thead style="background-color: #717070;">
                                <th scope="col" class="table_header_text">Product ID</th>
                                <th scope="col" class="table_header_text">Sub Product ID</th>
                                <th scope="col" class="table_header_text">Size ID</th>
                                <th scope="col" class="table_header_text">Color ID</th>
                                <th scope="col" class="table_header_text qty-column" style="text-align: right;">Quantity</th>
                                <th scope="col" class="table_header_text unit-price-column" style="text-align: right;">Unit Price ($)</th>
                                <th scope="col" class="table_header_text total-column" style="text-align: right;">Total ($)</th>
                                <th scope="col" class="table_header_text" style="text-align: center;">Action</th>
                            </thead>

                            <tbody id="order_items_body">
                                @foreach ($inventoryOrder->inventoryOrderItems as $key=>$item)
                                    <tr class="order-item-row">
                                        <input type="hidden" class="item-id-input" name="items[{{$key+1}}][id]" value="{{ $item->id }}">
                                        <td class="table_body_text_2">
                                            <select class="form-control form-control-sm product-id-input"
                                                    name="items[{{$key+1}}][product_id]"
                                                    data-row-index="existing-{{$key+1}}"
                                                    required>
                                                <option value="">Select Product</option>
                                                <option value="{{ $item->product->id ?? '' }}" selected>{{ $item->product->product_name ?? '' }}</option>
                                            </select>
                                        </td>
                                        <td class="table_body_text_2">
                                            <select class="form-control form-control-sm sub-product-id-input"
                                                    name="items[{{$key+1}}][sub_product_id]"
                                                    data-row-index="existing-{{$key+1}}"
                                                    required>
                                                <option value="">Select Sub Product</option>
                                                @foreach ($item->product->subProducts as $subProduct)
                                                    <option {{ $subProduct->id == $item->sub_product_id ? 'selected':'' }} value="{{ $subProduct->id }}">{{ $subProduct->product_name ?? ''}}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="table_body_text_2">
                                            <select class="form-control form-control-sm size-id-input"
                                                    name="items[{{$key+1}}][size_id]"
                                                    data-row-index="existing-{{ $key+1 }}"
                                                    required>
                                                <option value="">Select Size</option>
                                                <option value="{{ $item->size->id ?? '' }}" selected>{{ $item->size->size_name ?? '' }}</option>
                                            </select>
                                        </td>
                                        <td class="table_body_text_2">
                                            <select class="form-control form-control-sm color-id-input"
                                                    name="items[{{$key+1}}][color_master_id]"
                                                    data-row-index="existing-{{ $key+1 }}" >
                                                <option value="">Select Color</option>
                                                <option value="{{ $item->color_master_id ?? '' }}" selected data-hex="{{ $item->color->hex ?? '' }}">{{ $item->color->pantone_code ?? $item->color->hex ?? '' }}</option>
                                            </select>
                                        </td>
                                        <td class="table_body_text_2 qty-column" style="text-align: right;">
                                            <input type="number" class="form-control form-control-sm qty-input"
                                                name="items[{{$key+1}}][qty]"
                                                data-row-index="existing-{{ $key+1 }}"
                                                placeholder="Qty"
                                                required
                                                min="1"
                                                step="1"
                                                style="text-align: right;" value="{{ $item->qty ?? '' }}">
                                        </td>
                                        <td class="table_body_text_2 unit-price-column" style="text-align: right;">
                                            <input type="number" class="form-control form-control-sm unit-price-input"
                                                name="items[{{$key+1}}][unit_price]"
                                                data-row-index="existing-{{ $key+1 }}"
                                                placeholder="0.00"
                                                required
                                                min="0"
                                                step="0.01"
                                                style="text-align: right;" value="{{ $item->unit_price ?? '' }}" readonly>
                                        </td>
                                        <td class="table_body_text_2 total-column" style="text-align: right;">
                                            <span class="row-total">{{ number_format($item->unit_price*$item->qty, 2) }}</span>
                                        </td>
                                        <td class="table_body_text_2" style="text-align: center;">
                                            <button type="button" class="red_button remove-row-btn">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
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
                                        <option {{ old('inventory_type_id', $inventoryOrder->inventory_type_id) == $type->id ? 'selected':'' }} value="{{ $type->id }}">{{ $type->name }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" class="form-control form-control-sm" value="{{ $inventoryOrder->inventoryType->name ?? ($singleInventoryType->name ?? 'N/A') }}" readonly>
                                <input type="hidden" id="inventory_type_id" name="inventory_type_id" value="{{ $inventoryOrder->inventory_type_id ?? ($singleInventoryType->id ?? '') }}">
                            @endif
                            @error('inventory_type_id')
                                <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="custom-footer-field-desc">
                            <label for="description" class="form-label mb-1">Description</label>
                            <textarea class="form-control form-control-sm" id="description" name="description" rows="1" placeholder="Enter description (optional)">{{ old('description', $inventoryOrder->description) }}</textarea>
                            @error('description')
                                <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-auto ml-auto custom-footer-actions">
                        <button type="submit" class="green_button">
                            Update
                        </button>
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

        $(document).ready(function() {
            // Initialize Select2 for all existing rows
            $('.order-item-row').each(function() {
                initializeSelect2ForRow($(this));
            });

            // Add row button click
            $('#addRowBtn').on('click', function() {
                addRow();
            });

            // Remove row handler (delegated event)
            $(document).on('click', '.remove-row-btn', function() {
                if ($('#order_items_body tr').length > 1) {
                    const row = $(this).closest('tr');
                    const itemId = row.find('.item-id-input').val();
                    if (itemId) {
                        $('#inventoryOrderEditForm').append(`<input type="hidden" name="deleted_items[]" value="${itemId}">`);
                    }
                    // Destroy Select2 instances before removing
                    row.find('select').each(function() {
                        if ($(this).hasClass('select2-hidden-accessible')) {
                            $(this).select2('destroy');
                        }
                    });
                    row.remove();
                    calculateTotals();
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

        function addRow() {
            rowCount++;
            const row = `
                <tr class="order-item-row">
                    <td class="table_body_text_2">
                        <select class="form-control form-control-sm product-id-input"
                                name="new_items[${rowCount}][product_id]"
                                data-row-index="${rowCount}"
                                required>
                            <option value="">Select Product</option>
                        </select>
                    </td>
                    <td class="table_body_text_2">
                        <select class="form-control form-control-sm sub-product-id-input"
                                name="new_items[${rowCount}][sub_product_id]"
                                data-row-index="${rowCount}"
                                required
                                disabled>
                            <option value="">Select Sub Product</option>
                        </select>
                    </td>
                    <td class="table_body_text_2">
                        <select class="form-control form-control-sm size-id-input"
                                name="new_items[${rowCount}][size_id]"
                                data-row-index="${rowCount}"
                                required>
                            <option value="">Select Size</option>
                        </select>
                    </td>
                    <td class="table_body_text_2">
                        <select class="form-control form-control-sm color-id-input"
                                name="new_items[${rowCount}][color_master_id]"
                                data-row-index="${rowCount}">
                            <option value="">Select Color</option>
                        </select>
                    </td>
                    <td class="table_body_text_2 qty-column" style="text-align: right;">
                        <input type="number" class="form-control form-control-sm qty-input"
                               name="new_items[${rowCount}][qty]"
                               placeholder="Qty"
                               required
                               min="1"
                               step="1"
                               style="text-align: right;">
                    </td>
                    <td class="table_body_text_2 unit-price-column" style="text-align: right;">
                        <input type="number" class="form-control form-control-sm unit-price-input"
                               name="new_items[${rowCount}][unit_price]"
                               placeholder="0.00"
                               required
                               min="0"
                               step="0.01"
                               style="text-align: right;" readonly>
                    </td>
                    <td class="table_body_text_2 total-column" style="text-align: right;">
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
            initializeSelect2ForRow($row);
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
            const productId = productSelect.val();
            if (productId) {
                subProductSelect.prop('disabled', false);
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
            row.find('.row-total').text(total.toFixed(2));
        }

        function calculateTotals() {
            let grandTotal = 0;
            $('.order-item-row').each(function() {
                const qty = parseFloat($(this).find('.qty-input').val()) || 0;
                const unitPrice = parseFloat($(this).find('.unit-price-input').val()) || 0;
                grandTotal += (qty * unitPrice);
            });
        }

        // Form validation
        $('#inventoryOrderEditForm').on('submit', function(e) {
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
            $('.order-item-row').each(function() {
                const productId = $(this).find('.product-id-input').val();
                const subProductId = $(this).find('.sub-product-id-input').val();
                const sizeId = $(this).find('.size-id-input').val();
                const colorId = $(this).find('.color-id-input').val();
                const qty = $(this).find('.qty-input').val();
                const unitPrice = $(this).find('.unit-price-input').val();

                if (!productId || !subProductId || !sizeId || !colorId || !qty || !unitPrice) {
                    isValid = false;
                }
            });

            if (!isValid) {
                e.preventDefault();
                toastr.error('Please fill all required fields in all rows!', 'Error!');
                return false;
            } else {
                $(".main-loading").fadeIn();
            }
        });
    </script>

@endsection

