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
#inventoryOrderEditForm .main_filter_card {
    padding: 0 !important;
    background: #fff;
    border: 1px solid #e6eaf0;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(20, 25, 29, 0.05);
    overflow: hidden;
}

/* ---------- Sections ---------- */
#inventoryOrderEditForm .form-section {
    margin: 7px 7px 0 !important;
    padding: 10px 20px;
    background: #fff;
    border: .1px solid #e6eaf0;
    border-radius: 10px;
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

/* ---------- "Order Items" header row ---------- */
#inventoryOrderEditForm .form-section > .row[style*="margin-bottom"] {
    display: flex;
    align-items: center;
    margin: 0 0 12px !important;
    padding-bottom: 12px;
    border-bottom: 1px solid #eef0f3;
}

#inventoryOrderEditForm .form-section > .row[style*="margin-bottom"] > .col-auto {
    padding: 0;
}

#inventoryOrderEditForm .form-section h6 {
    font-size: 14px;
    font-weight: 600;
    color: #14191D !important;
}

/* ---------- Items table ---------- */
#inventoryOrderEditForm .recent_order {
    padding: 0 0 14px !important;      /* scrollbar ekata gap */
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
    min-width: 950px !important;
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
    padding: 8px 12px;
    vertical-align: middle;
    font-size: 12px;
    color: #14191D;
    border: 0;
    border-bottom: 1px solid #eef0f3;
    background: #fff;
    white-space: nowrap;
}

#inventoryOrderEditForm #order_items_table tbody tr:last-child td {
    border-bottom: 0;
}

#inventoryOrderEditForm #order_items_table tbody tr:hover td {
    background: #fafbfc;
}

#inventoryOrderEditForm #order_items_body select,
#inventoryOrderEditForm #order_items_body .form-control {
    min-width: 130px;
    min-height: 32px;
    padding: 4px 10px;
    font-size: 12px;
}

#inventoryOrderEditForm #order_items_body .qty-input {
    min-width: 78px !important;
    width: 82px;
    text-align: right;
    padding: 4px 8px;
}

#inventoryOrderEditForm .save-row-btn {
    height: 30px !important;
    padding: 0 12px !important;
    font-size: 11px !important;
    border-radius: 6px !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}

#inventoryOrderEditForm #order_items_table tbody tr.split-row-highlight td {
    background-color: #eefbf7 !important;
    transition: background-color 0.6s ease;
}

#inventoryOrderEditForm .row-total {
    font-weight: 600;
}

/* ---------- Select2 ---------- */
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

/* ---------- Footer bar (Description + Update) ---------- */
#inventoryOrderEditForm .main_filter_card > .row:last-child {
    margin: 20px 0 0 !important;
    padding: 14px 20px !important;
    gap: 16px !important;
    background: #fafbfc;
    border-top: 1px solid #e6eaf0;
    border-bottom: 0 !important;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
}

#inventoryOrderEditForm .footer-description-wrap {
    flex: 1 1 320px;
    /* max-width: 560px; */
}

#inventoryOrderEditForm .footer-description-wrap textarea {
    resize: vertical;
    min-height: 44px;
}

#inventoryOrderEditForm .main_filter_card > .row:last-child > .col-auto {
    padding: 0;
}

/* ---------- Button ---------- */
#inventoryOrderEditForm .green_button {
    height: 34px;
    padding: 0 22px;
    font-size: 12px;
    font-weight: 500;
    border-radius: 8px;
    white-space: nowrap;
    transition: background-color .2s ease, transform .1s ease;
}

#inventoryOrderEditForm .green_button:hover  { background: #3cc5a6; }
#inventoryOrderEditForm .green_button:active { transform: scale(.97); }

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

    #inventoryOrderEditForm .main_filter_card > .row:last-child {
        padding: 10px !important;
        gap: 12px !important;
    }

    #inventoryOrderEditForm .footer-description-wrap {
        flex: 1 1 100%;
        max-width: 100%;
    }

    #inventoryOrderEditForm .main_filter_card > .row:last-child > .col-auto,
    #inventoryOrderEditForm .main_filter_card > .row:last-child button {
        width: 100%;
    }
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
                    <div class="col-auto">
                        <a href="{{ route('inventory_orders') }}" class="gray_button" style="text-decoration: none;">Back</a>
                    </div>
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
                        {{-- <div class="col-auto ml-auto">
                            <button type="button" class="green_button" id="addRowBtn">
                                <i class="fas fa-plus"></i> Add Row
                            </button>
                        </div> --}}
                    </div>

                    <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                        <table class="table align-items-center" id="order_items_table" style="min-width: 100%;">
                            <thead style="background-color: #717070;">
                                <th scope="col" class="table_header_text">Inventory Type <span style="color: #ff8a8a;">*</span></th>
                                <th scope="col" class="table_header_text">Product</th>
                                <th scope="col" class="table_header_text">Product No.</th>
                                <th scope="col" class="table_header_text">Weight</th>
                                <th scope="col" class="table_header_text">Size</th>
                                <th scope="col" class="table_header_text">Color <span style="color: #ff8a8a;">*</span></th>
                                <th scope="col" class="table_header_text" style="text-align: right; width: 95px;">Quantity</th>
                                <th scope="col" class="table_header_text" style="text-align: right; width: 8%;">Unit Price ($)</th>
                                <th scope="col" class="table_header_text" style="text-align: right; width: 8%;">Total ($)</th>
                                <th scope="col" class="table_header_text" style="text-align: center; width: 90px;">Action</th>
                            </thead>

                            <tbody id="order_items_body">
                                @foreach ($inventoryOrder->inventoryOrderItems as $key=>$item)
                                    @php
                                        $rowIdx = $key + 1;
                                        $defaultRowColorId = old('items.' . $rowIdx . '.color_master_id', $item->color_master_id);
                                        $defaultRowInvId = old('items.' . $rowIdx . '.inventory_type_id', $item->inventory_type_id ?? $inventoryOrder->inventory_type_id ?? ($singleInventoryType->id ?? ''));
                                        $maxRowQty = (int) ($item->qty ?? 1);
                                        $rowQty = (int) old('items.' . $rowIdx . '.qty', $maxRowQty);
                                        $unitPrice = (float) ($item->unit_price ?? 0);
                                    @endphp
                                    <tr class="order-item-row" data-row-index="{{ $rowIdx }}">
                                        <td class="table_body_text_2">
                                            <input type="hidden" class="item-id-input" name="items[{{ $rowIdx }}][id]" value="{{ $item->id }}">
                                            <input type="hidden" class="item-source-id-input" name="items[{{ $rowIdx }}][source_item_id]" value="{{ $item->id }}">
                                            @if ($canSelectInventoryType)
                                                <select class="form-control form-control-sm inventory-type-input"
                                                        name="items[{{ $rowIdx }}][inventory_type_id]"
                                                        data-row-index="{{ $rowIdx }}" required>
                                                    <option value="">Select Inventory Type</option>
                                                    @foreach($inventoryTypes as $type)
                                                        <option {{ (int) $defaultRowInvId === (int) $type->id ? 'selected':'' }} value="{{ $type->id }}">{{ $type->name }}</option>
                                                    @endforeach
                                                </select>
                                            @else
                                                @php
                                                    $matchedInvType = $inventoryTypes->firstWhere('id', (int) $defaultRowInvId) ?? $singleInventoryType;
                                                @endphp
                                                <input type="text" class="form-control form-control-sm inventory-type-readonly" value="{{ $matchedInvType->name ?? optional($item->inventoryType)->name ?? optional($inventoryOrder->inventoryType)->name ?? 'N/A' }}" readonly>
                                                <input type="hidden" class="inventory-type-input" name="items[{{ $rowIdx }}][inventory_type_id]" value="{{ $matchedInvType->id ?? $defaultRowInvId }}">
                                            @endif
                                            @error('items.' . $rowIdx . '.inventory_type_id')
                                                <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        <td class="table_body_text_2">
                                            {{ $item->subProduct->product_name ?? '' }}
                                        </td>
                                        <td class="table_body_text_2">
                                            {{ $item->subProduct->sub_product_no ?? '' }}
                                        </td>
                                        <td class="table_body_text_2">
                                            {{ $item->product && $item->product->weight ? number_format($item->product->weight, 0) : 'N/A'}}
                                        </td>
                                        <td class="table_body_text_2">
                                            {{ $item->size->size_name ?? '' }}
                                        </td>
                                        <td class="table_body_text_2">
                                            <select class="form-control form-control-sm color-id-input"
                                                    name="items[{{ $rowIdx }}][color_master_id]"
                                                    data-row-index="{{ $rowIdx }}" >
                                                <option value="">Select Color</option>
                                                @foreach ($colors as $color)
                                                    <option {{ $defaultRowColorId == $color->id ? 'selected':'' }} value="{{ $color->id }}" data-hex="{{ $color->hex }}">{{ $color->pantone_code ?? $color->hex}}</option>
                                                @endforeach
                                            </select>
                                            @error('items.' . $rowIdx . '.color_master_id')
                                                <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        <td class="table_body_text_2" style="text-align: right;">
                                            <input type="number"
                                                   class="form-control form-control-sm qty-input ml-auto"
                                                   name="items[{{ $rowIdx }}][qty]"
                                                   value="{{ $rowQty }}"
                                                   min="1"
                                                   max="{{ $maxRowQty }}"
                                                   step="1"
                                                   data-max-qty="{{ $maxRowQty }}"
                                                   data-unit-price="{{ $unitPrice }}"
                                                   required>
                                            @error('items.' . $rowIdx . '.qty')
                                                <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        <td class="table_body_text_2" style="text-align: right;">
                                            {{ number_format($unitPrice, 2) }}
                                        </td>
                                        <td class="table_body_text_2" style="text-align: right;">
                                            <span class="row-total">{{ number_format($unitPrice * $rowQty, 2) }}</span>
                                        </td>
                                        <td class="table_body_text_2" style="text-align: center;">
                                            <button type="button" class="green_button save-row-btn" style="display: none;">
                                                <i class="fas fa-save"></i> Save
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="footer-description-wrap">
                        <label for="description" class="form-label mb-1">Description</label>
                        <textarea class="form-control form-control-sm" id="description" name="description" rows="2" placeholder="Enter description (optional)">{{ old('description', $inventoryOrder->description) }}</textarea>
                        @error('description')
                            <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-auto ml-auto" style="padding: unset;">
                        <button type="submit" class="green_button">
                            Update
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        let rowCount = {{ $inventoryOrder->inventoryOrderItems->count() }};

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

        function initColorSelect2($select) {
            $select.select2({
                placeholder: 'Select Color',
                allowClear: true,
                templateResult: formatColorOption,
                templateSelection: formatColorOption
            });
        }

        function updateEditRowTotal($row) {
            const $qtyInput = $row.find('.qty-input');
            const qty = parseInt($qtyInput.val(), 10) || 0;
            const unitPrice = parseFloat($qtyInput.attr('data-unit-price')) || 0;
            $row.find('.row-total').text((qty * unitPrice).toFixed(2));
        }

        function syncEditRowSaveButton($row) {
            const $qtyInput = $row.find('.qty-input');
            const maxQty = parseInt($qtyInput.attr('data-max-qty'), 10) || 1;
            const rawVal = $qtyInput.val();
            const qty = parseInt(rawVal, 10);
            const $saveBtn = $row.find('.save-row-btn');

            if (rawVal !== '' && !isNaN(qty) && qty >= 1 && qty < maxQty) {
                $saveBtn.show();
            } else {
                $saveBtn.hide();
            }
        }

        $(document).ready(function() {
            initColorSelect2($('.color-id-input'));

            // Prevent invalid numeric characters in quantity input
            $(document).on('keydown', '.qty-input', function(e) {
                if (['-', '+', 'e', 'E', '.', ','].includes(e.key)) {
                    e.preventDefault();
                }
            });

            // Enforce quantity bounds [1, maxQty] and toggle Save button on adjustment
            $(document).on('input', '.qty-input', function() {
                const $input = $(this);
                const $row = $input.closest('tr.order-item-row');
                const maxQty = parseInt($input.attr('data-max-qty'), 10) || 1;
                const rawVal = $input.val();

                if (rawVal !== '') {
                    let val = parseInt(rawVal, 10);
                    if (isNaN(val)) {
                        val = 1;
                        $input.val(val);
                    } else if (val > maxQty) {
                        val = maxQty;
                        $input.val(maxQty);
                        toastr.warning('Quantity cannot exceed the maximum value of ' + maxQty + '.', 'Warning');
                    } else if (val < 1) {
                        val = 1;
                        $input.val(1);
                    }
                }

                updateEditRowTotal($row);
                syncEditRowSaveButton($row);
            });

            $(document).on('change blur', '.qty-input', function() {
                const $input = $(this);
                const $row = $input.closest('tr.order-item-row');
                const maxQty = parseInt($input.attr('data-max-qty'), 10) || 1;
                let val = parseInt($input.val(), 10);

                if (isNaN(val) || val < 1) {
                    val = 1;
                    $input.val(1);
                } else if (val > maxQty) {
                    val = maxQty;
                    $input.val(maxQty);
                }

                updateEditRowTotal($row);
                syncEditRowSaveButton($row);
            });

            // Save adjusted row and duplicate remaining quantity into a new row below
            $(document).on('click', '.save-row-btn', function() {
                const $row = $(this).closest('tr.order-item-row');
                const $qtyInput = $row.find('.qty-input');
                const maxQty = parseInt($qtyInput.attr('data-max-qty'), 10) || 1;
                const currentQty = parseInt($qtyInput.val(), 10);
                const selectedInvTypeId = $row.find('.inventory-type-input').val();
                const selectedColorId = $row.find('.color-id-input').val();

                if (!selectedInvTypeId) {
                    toastr.error('Please select an inventory type before saving this row!', 'Error!');
                    return;
                }
                if (!selectedColorId) {
                    toastr.error('Please select a color before saving this row!', 'Error!');
                    return;
                }
                if (isNaN(currentQty) || currentQty < 1 || currentQty >= maxQty) {
                    toastr.error('Please enter a valid quantity between 1 and ' + (maxQty - 1) + '.', 'Error!');
                    return;
                }

                const remainingQty = maxQty - currentQty;

                // Commit adjusted row
                $qtyInput.attr('max', currentQty).attr('data-max-qty', currentQty).val(currentQty);
                updateEditRowTotal($row);
                $row.find('.save-row-btn').hide();

                // Create duplicate row with remaining quantity and blank color
                rowCount++;
                const newIndex = rowCount;
                const $newRow = $row.clone(false, false);

                $newRow.attr('data-row-index', newIndex);
                $newRow.find('.text-danger').remove();

                // Re-index all input/select names to items[newIndex][...]
                $newRow.find('[name]').each(function() {
                    const updatedName = $(this).attr('name').replace(/items\[\d+\]/, 'items[' + newIndex + ']');
                    $(this).attr('name', updatedName);
                });
                $newRow.find('[data-row-index]').attr('data-row-index', newIndex);

                // Clear id on the cloned row so backend inserts it as a new split InventoryOrderItem (keeping source_item_id)
                $newRow.find('.item-id-input').val('');

                // Preserve selected Inventory Type
                $newRow.find('.inventory-type-input').val(selectedInvTypeId);

                // Clean cloned Select2 artifacts from Color select and reset selection
                const $newColorCell = $newRow.find('.color-id-input').closest('td');
                $newColorCell.find('.select2-container').remove();
                const $newColorSelect = $newColorCell.find('.color-id-input');
                $newColorSelect
                    .removeClass('select2-hidden-accessible')
                    .removeAttr('data-select2-id aria-hidden tabindex');
                $newColorSelect.find('option').removeAttr('data-select2-id').prop('selected', false);
                $newColorSelect.val('');

                // Set remaining quantity and its new max bound
                const $newQtyInput = $newRow.find('.qty-input');
                $newQtyInput
                    .attr('min', 1)
                    .attr('max', remainingQty)
                    .attr('data-max-qty', remainingQty)
                    .val(remainingQty);
                $newRow.find('.save-row-btn').hide();
                updateEditRowTotal($newRow);

                // Insert below the saved row and initialize Select2 on its color selector
                $row.after($newRow);
                initColorSelect2($newColorSelect);

                $newRow.addClass('split-row-highlight');
                setTimeout(function() {
                    $newRow.removeClass('split-row-highlight');
                }, 1200);

                toastr.success('Row saved (Qty: ' + currentQty + '). New row created with remaining Qty: ' + remainingQty + '.', 'Saved');
            });
        });

        // function addRow() {
        //     rowCount++;
        //     const row = `
        //         <tr class="order-item-row">
        //             <td class="table_body_text_2">
        //                 <select class="form-control form-control-sm product-id-input"
        //                         name="items[${rowCount}][product_id]"
        //                         data-row-index="${rowCount}"
        //                         required>
        //                     <option value="">Select Product</option>
        //                 </select>
        //             </td>
        //             <td class="table_body_text_2">
        //                 <select class="form-control form-control-sm sub-product-id-input"
        //                         name="items[${rowCount}][sub_product_id]"
        //                         data-row-index="${rowCount}"
        //                         required
        //                         disabled>
        //                     <option value="">Select Sub Product</option>
        //                 </select>
        //             </td>
        //             <td class="table_body_text_2">
        //                 <select class="form-control form-control-sm size-id-input"
        //                         name="items[${rowCount}][size_id]"
        //                         data-row-index="${rowCount}"
        //                         required>
        //                     <option value="">Select Size</option>
        //                 </select>
        //             </td>
        //             <td class="table_body_text_2">
        //                 <select class="form-control form-control-sm color-id-input"
        //                         name="items[${rowCount}][color_master_id]"
        //                         data-row-index="${rowCount}"
        //                         disabled>
        //                     <option value="">Select Color</option>
        //                 </select>
        //             </td>
        //             <td class="table_body_text_2" style="text-align: right;">
        //                 <input type="number" class="form-control form-control-sm qty-input"
        //                        name="items[${rowCount}][qty]"
        //                        placeholder="Qty"
        //                        required
        //                        min="1"
        //                        step="1"
        //                        style="text-align: right; width: 3rem;">
        //             </td>
        //             <td class="table_body_text_2" style="text-align: right;">
        //                 <input type="number" class="form-control form-control-sm unit-price-input"
        //                        name="items[${rowCount}][unit_price]"
        //                        placeholder="0.00"
        //                        required
        //                        min="0"
        //                        step="0.01"
        //                        style="text-align: right; width: 4rem;">
        //             </td>
        //             <td class="table_body_text_2" style="text-align: right;">
        //                 <span class="row-total">0.00</span>
        //             </td>
        //             <td class="table_body_text_2" style="text-align: center;">
        //                 <button type="button" class="red_button remove-row-btn">
        //                     <i class="fas fa-trash"></i>
        //                 </button>
        //             </td>
        //         </tr>
        //     `;
        //     $('#order_items_body').append(row);
        //     initializeSelect2ForRow(rowCount);
        // }

        function initializeSelect2ForRow(rowIndex) {
            const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);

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

            // Initialize Sub Product Select2 (disabled until product is selected)
            const subProductSelect = row.find('.sub-product-id-input');
            subProductSelect.select2({
                placeholder: 'Select Product First',
                allowClear: true,
                disabled: true
            });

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

            // Initialize Color Select2 (disabled until sub-product is selected)
            const colorSelect = row.find('.color-id-input');
            // colorSelect.select2({
            //     placeholder: 'Select Sub Product First',
            //     allowClear: true,
            //     disabled: true
            // });

            // Handle Product selection - load sub-products
            // productSelect.on('select2:select', function (e) {
            //     const productId = e.params.data.id;
            //     const rowIndex = $(this).data('row-index');
            //     const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            //     const subProductSelect = row.find('.sub-product-id-input');
            //     const colorSelect = row.find('.color-id-input');

            //     // Enable and load sub-products
            //     subProductSelect.prop('disabled', false).html('<option value="">Loading...</option>');
            //     subProductSelect.select2('destroy');
            //     subProductSelect.select2({
            //         placeholder: 'Search Sub Product...',
            //         allowClear: true,
            //         ajax: {
            //             url: '{{ url("inventory_orders/api/sub-products") }}/' + productId,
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

            //     // Reset and disable color select
            //     colorSelect.val(null).trigger('change');
            //     colorSelect.prop('disabled', true);
            //     colorSelect.select2('destroy');
            //     colorSelect.select2({
            //         placeholder: 'Select Sub Product First',
            //         allowClear: true,
            //         disabled: true
            //     });
            // });

            // Handle Product clear - reset sub-products and colors
            // productSelect.on('select2:clear', function (e) {
            //     const rowIndex = $(this).data('row-index');
            //     const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            //     const subProductSelect = row.find('.sub-product-id-input');
            //     const colorSelect = row.find('.color-id-input');

            //     subProductSelect.val(null).trigger('change');
            //     subProductSelect.prop('disabled', true);
            //     subProductSelect.select2('destroy');
            //     subProductSelect.select2({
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

            // Handle Sub Product selection - load colors
            // subProductSelect.on('select2:select', function (e) {
            //     const subProductId = e.params.data.id;
            //     const rowIndex = $(this).data('row-index');
            //     const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            //     const colorSelect = row.find('.color-id-input');
            //     const unitPriceInput = row.find('.unit-price-input');

            //     // Enable and load colors
            //     colorSelect.prop('disabled', false).html('<option value="">Loading...</option>');
            //     colorSelect.select2('destroy');
            //     colorSelect.select2({
            //         placeholder: 'Search Color...',
            //         allowClear: true,
            //         ajax: {
            //             url: '{{ url("inventory_orders/api/colors") }}/' + subProductId,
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

            //     $.ajax({
            //         url: '{{ url("inventory_orders/api/unit_price") }}/' + subProductId,
            //         dataType: 'json',
            //         success: function (data) {
            //             unitPriceInput.val(data.unit_price);
            //         },
            //         error: function (xhr, status, error) {
            //             unitPriceInput.val(0.00);
            //         }
            //     });
            // });

            // Handle Sub Product clear - reset colors
            // subProductSelect.on('select2:clear', function (e) {
            //     const rowIndex = $(this).data('row-index');
            //     const row = $(`.order-item-row:has(select[data-row-index="${rowIndex}"])`);
            //     const colorSelect = row.find('.color-id-input');

            //     colorSelect.val(null).trigger('change');
            //     colorSelect.prop('disabled', true);
            //     colorSelect.select2('destroy');
            //     colorSelect.select2({
            //         placeholder: 'Select Sub Product First',
            //         allowClear: true,
            //         disabled: true
            //     });
            // });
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

        // Form validation
        $('#inventoryOrderEditForm').on('submit', function(e) {
            const totalRows = $('#order_items_body tr.order-item-row').length;
            if (totalRows === 0) {
                e.preventDefault();
                toastr.error('Please add at least one order item!', 'Error!');
                return false;
            }

            // Validate all rows have required fields and no unsaved quantity splits
            let missingInventoryType = false;
            let missingColor = false;
            let invalidQty = false;
            let hasUnsavedSplit = false;

            $('.order-item-row').each(function() {
                const $row = $(this);
                const rowInventoryTypeId = $row.find('.inventory-type-input').val();
                const colorId = $row.find('.color-id-input').val();
                const $qtyInput = $row.find('.qty-input');
                const qty = parseInt($qtyInput.val(), 10);
                const maxQty = parseInt($qtyInput.attr('data-max-qty'), 10) || 1;

                if (!rowInventoryTypeId) {
                    missingInventoryType = true;
                }
                if (!colorId) {
                    missingColor = true;
                }
                if (isNaN(qty) || qty < 1 || qty > maxQty) {
                    invalidQty = true;
                } else if (qty < maxQty || $row.find('.save-row-btn').is(':visible')) {
                    hasUnsavedSplit = true;
                }
            });

            if (hasUnsavedSplit) {
                e.preventDefault();
                toastr.error('Please click Save on all quantity-adjusted rows before updating!', 'Error!');
                return false;
            }
            if (missingInventoryType) {
                e.preventDefault();
                toastr.error('Please select an inventory type for all items!', 'Error!');
                return false;
            }
            if (missingColor) {
                e.preventDefault();
                toastr.error('Please select a color for all items!', 'Error!');
                return false;
            }
            if (invalidQty) {
                e.preventDefault();
                toastr.error('Please enter a valid quantity for all items!', 'Error!');
                return false;
            }

            $(".main-loading").fadeIn();
        });
    </script>

@endsection

