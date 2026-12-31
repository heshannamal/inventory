{{-- Adjust Stock (Multiple Items) popup — same popup and logic as the Stock Adjustment page (no backend change).
     Opened by the "Adjust Stock" button in the Inventory toolbar. Uses the Stock Adjustment APIs. --}}
@can('manage stock adjustment')
    <style>
        /* Adjust Stock (Multiple Items) popup helpers — copied from the Stock Adjustment page, kept inside the popup */
        #createAdjustmentModal .blue_button { padding: 5px 10px; border: 0; border-radius: 4px; background: #52A8F5; color: #fff; cursor: pointer; }
        #createAdjustmentModal .blue_button:hover { background: #3b93e3; }
        #createAdjustmentModal .instruction-box { display: none; margin-top: 6px; padding: 10px 14px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; font-size: 12px; color: #166534; }
        #createAdjustmentModal .instruction-box ul { margin: 4px 0 0 0; padding-left: 18px; }
        #createAdjustmentModal .instruction-toggle { margin-left: 8px; font-size: 11px; color: #47D6B6; text-decoration: underline; cursor: pointer; }
        #createAdjustmentModal .select2-container { width: 100% !important; }
        .madj-swatch-box { display: inline-block; width: 14px; height: 14px; margin-right: 8px; border: 1px solid rgba(0, 0, 0, .25); border-radius: 2px; flex-shrink: 0; vertical-align: middle; }
        .madj-color-wrapper { display: inline-flex; align-items: center; vertical-align: middle; }

/* ---------- Dialog ---------- */
#createAdjustmentModal .modal-dialog {
    max-width: 95% !important;
}

#createAdjustmentModal .modal-content {
    border: 0;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(20, 25, 29, 0.18);
}

/* ---------- Header ---------- */
#createAdjustmentModal .modal-header {
    padding: 14px 22px;
    border-bottom: 1px solid #e6eaf0;
    background: #fff;
}

#createAdjustmentModal .modal-title {
    font-size: 16px;
    font-weight: 600;
    color: #14191D;
}

#createAdjustmentModal .btn-close {
    font-size: 11px;
    opacity: .6;
}

#createAdjustmentModal .btn-close:hover { opacity: 1; }

/* ---------- Body ---------- */
#createAdjustmentModal .modal-body {
    padding: 18px 22px !important;
}

/* "How to enter quantities?" link + Add Row / Duplicate row eka */
#createAdjustmentModal .modal-body > .d-flex {
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px !important;
}

#createAdjustmentModal .modal-body > .d-flex > div {
    display: flex;
    align-items: center;
    gap: 8px;
}

#createAdjustmentModal #toggle-instruction {
    font-size: 12px !important;
    color: #47D6B6 !important;
    text-decoration: none !important;
}

#createAdjustmentModal #toggle-instruction:hover {
    text-decoration: underline !important;
}

#createAdjustmentModal #btn-duplicate-adj-row {
    margin-right: 0 !important;   /* inline margin override */
}

#createAdjustmentModal .modal-body .btn-sm {
    font-size: 12px;
    padding: 5px 12px;
    border-radius: 6px;
}

/* ---------- Instruction box (display eka JS walin, mama touch karanne naha) ---------- */
#createAdjustmentModal .instruction-box {
    margin-bottom: 14px !important;
    padding: 12px 16px !important;
    background: #f6fbf8 !important;
    border: 1px solid #cfeedd !important;
    border-left: 3px solid #47D6B6 !important;
    border-radius: 8px !important;
    font-size: 12px !important;
    color: #2c4a3b !important;
}

#createAdjustmentModal .instruction-box ul {
    margin: 6px 0 0 !important;
    padding-left: 18px !important;
}

#createAdjustmentModal .instruction-box li { margin-bottom: 2px; }

#createAdjustmentModal .instruction-box code {
    padding: 1px 5px;
    border-radius: 4px;
    background: #e9f5ee;
    color: #14191D;
}

/* ---------- Table wrapper ---------- */
#createAdjustmentModal .table-responsive {
    max-height: 480px !important;
    border: 1px solid #e6eaf0;
    border-radius: 8px;
}

#createAdjustmentModal #adj-items-table {
    min-width: 950px !important;
    margin: 0 !important;
    border-collapse: separate;
    border-spacing: 0;
}

/* ---------- Table header (sticky) ---------- */
#createAdjustmentModal #adj-items-table thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    padding: 10px 12px;
    background-color: rgba(50, 50, 50, 1) !important;
    color: #fff !important;
    font-size: 11px !important;
    font-weight: 500 !important;
    white-space: nowrap;
    border: 0 !important;
}

#createAdjustmentModal #adj-items-table thead th .text-danger {
    color: #ff6b81 !important;
}

/* ---------- Table body (JS eken enna rows walatath apply wenawa) ---------- */
#createAdjustmentModal #adj-items-table tbody td {
    padding: 8px 10px;
    vertical-align: middle;
    border: 0 !important;
    border-bottom: 1px solid #eef0f3 !important;
    font-size: 12px;
    color: #14191D;
    background: #fff;
}

#createAdjustmentModal #adj-items-table tbody tr:last-child td {
    border-bottom: 0 !important;
}

#createAdjustmentModal #adj-items-table tbody tr:hover td {
    background: #fafbfc;
}

/* Inputs / selects inside rows */
#createAdjustmentModal #adj-items-table .form-control,
#createAdjustmentModal #adj-items-table .form-select,
#createAdjustmentModal #adj-items-table input:not([type="checkbox"]),
#createAdjustmentModal #adj-items-table select {
    height: 32px;
    padding: 4px 10px;
    font-size: 12px;
    border: 1px solid #dfe3e8;
    border-radius: 6px;
    box-shadow: none;
}

#createAdjustmentModal #adj-items-table .form-control:focus,
#createAdjustmentModal #adj-items-table .form-select:focus {
    border-color: #47D6B6;
    box-shadow: 0 0 0 3px rgba(71, 214, 182, 0.15);
}

#createAdjustmentModal #adj-items-table input[type="checkbox"] {
    cursor: pointer;
}

/* Select2 inside rows */
#createAdjustmentModal .select2-container { width: 100% !important; }

#createAdjustmentModal .select2-container--default .select2-selection--single {
    height: 32px;
    border: 1px solid #dfe3e8;
    border-radius: 6px;
}

#createAdjustmentModal .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 30px;
    padding-left: 10px;
    font-size: 12px;
}

#createAdjustmentModal .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 30px;
}

/* Current stock badge */
#createAdjustmentModal .current-stock-badge {
    margin-top: 0;
    font-size: 11px;
}

/* ---------- Footer ---------- */
#createAdjustmentModal .modal-footer {
    display: flex;
    align-items: center;
    justify-content: space-between !important;
    padding: 12px 22px;
    border-top: 1px solid #e6eaf0 !important;
    background: #fafbfc;
}

#createAdjustmentModal .modal-footer > div {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-direction: row-reverse;   /* Cancel (wam), Confirm (dakunu) */
}

#createAdjustmentModal .modal-footer .btn {
    margin: 0;
    font-size: 13px;
    border-radius: 6px;
}

/* ---------- Mobile ---------- */
@media (max-width: 575px) {
    #createAdjustmentModal .modal-dialog {
        max-width: 100% !important;
        margin: 0;
    }

    #createAdjustmentModal .modal-footer {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
    }

    #createAdjustmentModal .modal-footer > div {
        justify-content: flex-end;
    }
}
    </style>

    <div class="modal fade" id="createAdjustmentModal" tabindex="-1" aria-labelledby="createAdjustmentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 95%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createAdjustmentModalLabel">
                        Adjust Stock (Multiple Items)
                    </h5>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding:20px;">
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <span class="instruction-toggle" id="toggle-instruction" style="cursor: pointer; color: #47D6B6; text-decoration: underline; font-size: 13px;">
                            <i class="fa fa-circle-info"></i> How to enter quantities?
                        </span>
                        <div>
                            <button type="button" class="btn btn-sm blue_button" id="btn-duplicate-adj-row" style="display: none; margin-right: 5px;">
                                <i class="fa fa-copy"></i> Duplicate
                            </button>
                            <button type="button" class="btn btn-sm green_button" id="btn-add-adj-row">
                                <i class="fa fa-plus"></i> Add Row
                            </button>
                        </div>
                    </div>

                    <div class="instruction-box mb-3" id="qty-instruction-box" style="display:none; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:10px 14px; font-size:12px; color:#166534;">
                        <strong><i class="fa fa-lightbulb"></i> Quantity Instructions:</strong>
                        <ul class="mb-0 mt-1" style="padding-left:18px;">
                            <li><strong>Positive number</strong> (e.g. <code>+10</code>) → <span style="color:#03AF28; font-weight:600;">Increases</span> stock</li>
                            <li><strong>Negative number</strong> (e.g. <code>-5</code>) → <span style="color:#FF0004; font-weight:600;">Removes</span> stock</li>
                            <li>You cannot enter <code>0</code></li>
                        </ul>
                    </div>

                    <form id="adj-form">
                        @csrf
                        <div class="table-responsive" style="max-height: 480px; overflow-y: auto;">
                            <table class="table table-bordered align-middle" id="adj-items-table" style="min-width: 950px; margin-bottom: 0;">
                                <thead>
                                    <tr style="background-color: #333F48; color: #ffffff;">
                                        <th style="width: 40px; font-size: 12px; font-weight: 500; text-align: center;">
                                            <input type="checkbox" id="selectAllAdjRows" style="cursor: pointer;">
                                        </th>
                                        <th style="width: 16%; font-size: 12px; font-weight: 500;">Inventory Type <span class="text-danger">*</span></th>
                                        <th style="width: 24%; font-size: 12px; font-weight: 500;">Product <span class="text-danger">*</span></th>
                                        <th style="width: 13%; font-size: 12px; font-weight: 500;">Size <span class="text-danger">*</span></th>
                                        <th style="width: 13%; font-size: 12px; font-weight: 500;">Color <span class="text-danger">*</span></th>
                                        <th style="width: 8%; font-size: 12px; font-weight: 500; text-align: center;">Stock</th>
                                        <th style="width: 9%; font-size: 12px; font-weight: 500;">Qty <span class="text-danger">*</span></th>
                                        <th style="width: 17%; font-size: 12px; font-weight: 500;">Reason <span class="text-danger">*</span></th>
                                        <th style="width: 5%; font-size: 12px; font-weight: 500; text-align: center;"><i class="fa fa-trash"></i></th>
                                    </tr>
                                </thead>
                                <tbody id="adj-items-body">
                                    <!-- Dynamic rows inserted here -->
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
                <div class="modal-footer justify-content-between" style="border-top:1px solid #e2e8f0;">
                    <button type="button" class="btn btn-sm gray_button" id="btn-add-adj-row-footer">
                        <i class="fa fa-plus"></i> Add Row
                    </button>
                    <div>
                        <button type="button" class="btn btn-primary" id="btn-submit-adjustment">
                            <span id="btn-submit-text"><i class="fa fa-check"></i> Confirm Adjustment</span>
                            <span id="btn-submit-loading" style="display:none;"><i class="fa fa-spinner fa-spin"></i> Saving...</span>
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Options Pre-generation for JS --}}
    <script>
        var madjInventoryTypeOptions = '<option value="">Select Inventory Type</option>';
        @foreach ($inventoryTypes as $type)
            madjInventoryTypeOptions += '<option value="{{ $type->id }}">{{ addslashes($type->name) }}</option>';
        @endforeach

        var madjSizeOptions = '<option value="">Select Size</option>';
        @foreach ($sizes as $size)
            madjSizeOptions += '<option value="{{ $size->id }}">{{ addslashes($size->size_name) }}</option>';
        @endforeach
    </script>

    <script>
        function madjFormatColor(state) {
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
            var $box = $('<span class="madj-swatch-box"></span>').css('background-color', colorHex);
            var $text = $('<span></span>').text(state.text);
            return $('<span class="madj-color-wrapper"></span>').append($box).append($text);
        }

        $(function() {
            var rowIndex = 0;


            function escapeHtml(text) {
                if (text === null || text === undefined) return '';
                return $('<div>').text(text).html();
            }

            function updateAdjDuplicateButtonVisibility() {
                var checkedCount = $('.adj-row-select-checkbox:checked').length;
                if (checkedCount > 0) {
                    $('#btn-duplicate-adj-row').fadeIn(150);
                } else {
                    $('#btn-duplicate-adj-row').fadeOut(150);
                }
            }

            function getAdjRowData($row) {
                var invTypeId = $row.find('.adj-inventory-type').val();

                var subProductSelect = $row.find('.adj-sub-product');
                var subProductId = subProductSelect.val();
                var subProductText = '';
                if (subProductId) {
                    var prodData = subProductSelect.select2('data');
                    subProductText = (prodData && prodData[0] && prodData[0].text) ? prodData[0].text : subProductSelect.find('option:selected').text();
                }

                var sizeSelect = $row.find('.adj-size');
                var sizeId = sizeSelect.val();
                var sizeText = '';
                if (sizeId) {
                    var sizeData = sizeSelect.select2('data');
                    sizeText = (sizeData && sizeData[0] && sizeData[0].text) ? sizeData[0].text : sizeSelect.find('option:selected').text();
                }

                var colorSelect = $row.find('.adj-color');
                var colorId = colorSelect.val();
                var colorText = '';
                var colorHex = '';
                if (colorId) {
                    var colorData = colorSelect.select2('data');
                    colorText = (colorData && colorData[0] && colorData[0].text) ? colorData[0].text : colorSelect.find('option:selected').text();
                    colorHex = (colorData && colorData[0] && colorData[0].hex) ? colorData[0].hex : (colorSelect.find('option:selected').data('hex') || colorSelect.find('option:selected').attr('data-hex') || '');
                }

                var qty = $row.find('.adj-quantity').val();
                var reason = $row.find('.adj-reason').val();

                return {
                    inventoryTypeId: invTypeId || '',
                    subProductId: subProductId || '',
                    subProductText: subProductText ? subProductText.trim() : '',
                    sizeId: sizeId || '',
                    sizeText: sizeText ? sizeText.trim() : '',
                    colorId: colorId || '',
                    colorText: colorText ? colorText.trim() : '',
                    colorHex: colorHex ? colorHex.toString().trim() : '',
                    quantity: qty !== undefined ? qty : '',
                    reason: reason !== undefined ? reason : ''
                };
            }

            /* ─── Add Row to Adjustment Table ─── */
            function addAdjustmentRow(data) {
                var index = rowIndex++;
                var rowId = 'adj-row-' + index;

                var qtyVal = (data && data.quantity !== undefined) ? escapeHtml(data.quantity) : '';
                var reasonVal = (data && data.reason !== undefined) ? escapeHtml(data.reason) : '';

                var html = '<tr id="' + rowId + '" class="adj-row-item">' +
                    '<td class="text-center" style="vertical-align: middle;">' +
                        '<input type="checkbox" class="adj-row-select-checkbox" style="cursor: pointer;">' +
                    '</td>' +
                    '<td>' +
                        '<select class="form-select form-select-sm adj-inventory-type" style="font-size:12px;">' +
                            madjInventoryTypeOptions +
                        '</select>' +
                        '<div class="invalid-feedback err-inventory-type" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td>' +
                        '<select class="form-select form-select-sm adj-sub-product" style="font-size:12px;">' +
                            '<option value="">Select Product</option>' +
                        '</select>' +
                        '<div class="invalid-feedback err-sub-product" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td>' +
                        '<select class="form-select form-select-sm adj-size" style="font-size:12px;">' +
                            madjSizeOptions +
                        '</select>' +
                        '<div class="invalid-feedback err-size" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td>' +
                        '<select class="form-select form-select-sm adj-color" style="font-size:12px;">' +
                            '<option value="">Select Color</option>' +
                        '</select>' +
                        '<div class="invalid-feedback err-color" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td class="text-center">' +
                        '<span class="badge bg-light text-dark border adj-current-stock-val" style="font-size:12px; font-weight:500;">—</span>' +
                    '</td>' +
                    '<td>' +
                        '<input type="number" class="form-control form-control-sm adj-quantity" value="' + qtyVal + '" placeholder="e.g. 10 or -5" style="font-size:12px;">' +
                        '<div class="invalid-feedback err-quantity" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td>' +
                        '<input type="text" class="form-control form-control-sm adj-reason" value="' + reasonVal + '" placeholder="Reason..." style="font-size:12px;">' +
                        '<div class="invalid-feedback err-reason" style="font-size:11px;"></div>' +
                    '</td>' +
                    '<td class="text-center">' +
                        '<button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" style="padding:2px 8px;" title="Remove row"><i class="fa fa-times"></i></button>' +
                    '</td>' +
                '</tr>';

                $('#adj-items-body').append(html);
                var $row = $('#' + rowId);

                if (data) {
                    if (data.inventoryTypeId) {
                        $row.find('.adj-inventory-type').val(data.inventoryTypeId);
                    }
                    if (data.subProductId) {
                        var prodOpt = new Option(data.subProductText, data.subProductId, true, true);
                        $row.find('.adj-sub-product').append(prodOpt);
                    }
                    if (data.sizeId) {
                        $row.find('.adj-size').val(data.sizeId);
                    }
                    if (data.colorId) {
                        var colorOpt = new Option(data.colorText, data.colorId, true, true);
                        if (data.colorHex) {
                            $(colorOpt).attr('data-hex', data.colorHex).data('hex', data.colorHex);
                        }
                        $row.find('.adj-color').append(colorOpt);
                    }
                }

                // Initialize Select2 for Product
                $row.find('.adj-sub-product').select2({
                    dropdownParent: $('#createAdjustmentModal'),
                    allowClear: true,
                    placeholder: 'Select Product',
                    width: '100%',
                    ajax: {
                        url: '{{ route('stock_adjustment.api.search_sub_products') }}',
                        dataType: 'json',
                        delay: 250,
                        data: function(p) {
                            return {
                                search: p.term,
                                inventory_type_id: $row.find('.adj-inventory-type').val()
                            };
                        },
                        processResults: function(d) {
                            return { results: d.results };
                        },
                        cache: true
                    },
                    minimumInputLength: 0
                });

                // Initialize Select2 for Color
                $row.find('.adj-color').select2({
                    dropdownParent: $('#createAdjustmentModal'),
                    allowClear: true,
                    placeholder: 'Select Color',
                    width: '100%',
                    templateResult: madjFormatColor,
                    templateSelection: madjFormatColor,
                    ajax: {
                        url: '{{ route('stock_adjustment.api.search_colors') }}',
                        dataType: 'json',
                        delay: 250,
                        data: function(p) {
                            return {
                                search: p.term,
                                inventory_type_id: $row.find('.adj-inventory-type').val(),
                                sub_product_id: $row.find('.adj-sub-product').val(),
                                size_id: $row.find('.adj-size').val()
                            };
                        },
                        processResults: function(d) {
                            return { results: d.results };
                        },
                        cache: true
                    },
                    minimumInputLength: 0
                });

                // Initialize Select2 for Size
                $row.find('.adj-size').select2({
                    dropdownParent: $('#createAdjustmentModal'),
                    allowClear: true,
                    placeholder: 'Select Size',
                    width: '100%'
                });

                // Bind change events to update current stock
                $row.find('.adj-inventory-type, .adj-sub-product, .adj-size, .adj-color').on('change', function() {
                    fetchRowCurrentStock($row);
                });

                if (data) {
                    fetchRowCurrentStock($row);
                }

                $('#selectAllAdjRows').prop('checked', false);
                return $row;
            }

            /* ─── Fetch Current Stock for a Row ─── */
            function fetchRowCurrentStock($row) {
                var invTypeId = $row.find('.adj-inventory-type').val();
                var subId     = $row.find('.adj-sub-product').val();
                var sizeId    = $row.find('.adj-size').val();
                var colorId   = $row.find('.adj-color').val() || null;

                if (!invTypeId || !subId || !sizeId) {
                    $row.find('.adj-current-stock-val').text('—');
                    return;
                }

                $.get('{{ route('stock_adjustment.api.current_stock') }}', {
                    inventory_type_id: invTypeId,
                    sub_product_id: subId,
                    size_id: sizeId,
                    color_master_id: colorId
                }, function(data) {
                    if (data.stock_qty !== null && data.stock_qty !== undefined) {
                        $row.find('.adj-current-stock-val').text(data.stock_qty);
                    } else {
                        $row.find('.adj-current-stock-val').text('0');
                    }
                }).fail(function() {
                    $row.find('.adj-current-stock-val').text('—');
                });
            }

            /* ─── Add Row Events ─── */
            $('#btn-add-adj-row, #btn-add-adj-row-footer').on('click', function() {
                addAdjustmentRow();
            });

            /* ─── Duplicate Rows Event ─── */
            $('#btn-duplicate-adj-row').on('click', function() {
                var $checkedRows = $('#adj-items-body tr.adj-row-item').filter(function() {
                    return $(this).find('.adj-row-select-checkbox').is(':checked');
                });

                if ($checkedRows.length === 0) {
                    toastr.warning('Please select at least one row to duplicate!', 'Warning!');
                    return;
                }

                $checkedRows.each(function() {
                    var rowData = getAdjRowData($(this));
                    addAdjustmentRow(rowData);
                });

                // Uncheck checkboxes after duplication
                $('.adj-row-select-checkbox').prop('checked', false);
                $('#selectAllAdjRows').prop('checked', false);
                updateAdjDuplicateButtonVisibility();

                toastr.success($checkedRows.length + ' row(s) duplicated successfully!', 'Success');
            });

            /* ─── Select All Rows Checkbox ─── */
            $(document).on('change', '#selectAllAdjRows', function() {
                $('.adj-row-select-checkbox').prop('checked', $(this).is(':checked'));
                updateAdjDuplicateButtonVisibility();
            });

            /* ─── Individual Row Checkbox ─── */
            $(document).on('change', '.adj-row-select-checkbox', function() {
                var totalCheckboxes = $('.adj-row-select-checkbox').length;
                var checkedCheckboxes = $('.adj-row-select-checkbox:checked').length;
                $('#selectAllAdjRows').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
                updateAdjDuplicateButtonVisibility();
            });

            /* ─── Remove Row Event ─── */
            $(document).on('click', '.btn-remove-row', function() {
                $(this).closest('tr').remove();
                if ($('#adj-items-body tr.adj-row-item').length === 0) {
                    addAdjustmentRow();
                }
                var totalCheckboxes = $('.adj-row-select-checkbox').length;
                var checkedCheckboxes = $('.adj-row-select-checkbox:checked').length;
                $('#selectAllAdjRows').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
                updateAdjDuplicateButtonVisibility();
            });

            /* ─── Instruction Toggle ─── */
            $('#toggle-instruction').on('click', function() {
                $('#qty-instruction-box').slideToggle(200);
            });

            /* ─── Open Modal ─── */
            $('#inv_multi_adjust_btn').on('click', function() {
                resetModal();
                $('#createAdjustmentModal').modal('show');
            });

            /* ─── Submit ─── */
            $('#btn-submit-adjustment').on('click', function() {
                submitAdjustment();
            });

            /* ─── Submit Adjustment ─── */
            function submitAdjustment() {
                clearErrors();
                var valid = true;
                var items = [];

                var $rows = $('#adj-items-body tr.adj-row-item');
                if ($rows.length === 0) {
                    toastr.error('Please add at least one row for stock adjustment.', 'Validation Error');
                    return;
                }

                $rows.each(function(i) {
                    var $tr = $(this);
                    var invTypeId = $tr.find('.adj-inventory-type').val();
                    var subId     = $tr.find('.adj-sub-product').val();
                    var sizeId    = $tr.find('.adj-size').val();
                    var colorId   = $tr.find('.adj-color').val() || '';
                    var qty       = $tr.find('.adj-quantity').val();
                    var reason    = $tr.find('.adj-reason').val() ? $tr.find('.adj-reason').val().trim() : '';

                    var rowValid = true;
                    if (!invTypeId) {
                        showRowError($tr, '.err-inventory-type', 'Required', '.adj-inventory-type');
                        rowValid = false;
                    }
                    if (!subId) {
                        showRowError($tr, '.err-sub-product', 'Required', '.adj-sub-product');
                        rowValid = false;
                    }
                    if (!sizeId) {
                        showRowError($tr, '.err-size', 'Required', '.adj-size');
                        rowValid = false;
                    }
                    if (!colorId) {
                        showRowError($tr, '.err-color', 'Required', '.adj-color');
                        rowValid = false;
                    }
                    if (!qty || parseInt(qty) === 0 || isNaN(parseInt(qty))) {
                        showRowError($tr, '.err-quantity', 'Required & not 0', '.adj-quantity');
                        rowValid = false;
                    }
                    if (!reason) {
                        showRowError($tr, '.err-reason', 'Required', '.adj-reason');
                        rowValid = false;
                    }

                    if (!rowValid) {
                        valid = false;
                    } else {
                        items.push({
                            inventory_type_id: invTypeId,
                            sub_product_id: subId,
                            size_id: sizeId,
                            color_master_id: colorId,
                            quantity: qty,
                            reason: reason
                        });
                    }
                });

                if (!valid) {
                    toastr.error('Please fill in all required fields correctly before submitting.', 'Validation Error');
                    return;
                }

                $('#btn-submit-text').hide();
                $('#btn-submit-loading').show();
                $('#btn-submit-adjustment').prop('disabled', true);

                $.ajax({
                    url: '{{ route('stock_adjustment.api.store') }}',
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        items: items
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            toastr.success(res.message || 'Stock adjusted successfully!', 'Success');
                            $('#createAdjustmentModal').modal('hide');
                            if (typeof loadProducts === 'function') loadProducts(typeof currentPage !== 'undefined' ? currentPage : 1);   // show the new stock in the Inventory list
                        } else {
                            toastr.error(res.message || 'Error occurred.', 'Error');
                        }
                    },
                    error: function(xhr) {
                        var res = xhr.responseJSON;
                        if (res && res.message) {
                            toastr.error(res.message, 'Error');
                        } else {
                            toastr.error('An error occurred during save.', 'Error');
                        }

                        if (res && res.errors) {
                            $.each(res.errors, function(key, msgs) {
                                var parts = key.split('.');
                                if (parts.length === 3 && parts[0] === 'items') {
                                    var rIndex = parseInt(parts[1]);
                                    var field = parts[2];
                                    var $targetRow = $('#adj-items-body tr.adj-row-item').eq(rIndex);
                                    if ($targetRow.length) {
                                        if (field === 'inventory_type_id') showRowError($targetRow, '.err-inventory-type', msgs[0], '.adj-inventory-type');
                                        if (field === 'sub_product_id') showRowError($targetRow, '.err-sub-product', msgs[0], '.adj-sub-product');
                                        if (field === 'size_id') showRowError($targetRow, '.err-size', msgs[0], '.adj-size');
                                        if (field === 'color_master_id') showRowError($targetRow, '.err-color', msgs[0], '.adj-color');
                                        if (field === 'quantity') showRowError($targetRow, '.err-quantity', msgs[0], '.adj-quantity');
                                        if (field === 'reason') showRowError($targetRow, '.err-reason', msgs[0], '.adj-reason');
                                    }
                                }
                            });
                        }
                    },
                    complete: function() {
                        $('#btn-submit-text').show();
                        $('#btn-submit-loading').hide();
                        $('#btn-submit-adjustment').prop('disabled', false);
                    }
                });
            }

            /* ─── Helpers ─── */
            function resetModal() {
                $('#adj-items-body').empty();
                rowIndex = 0;
                clearErrors();
                addAdjustmentRow();
                $('#qty-instruction-box').hide();
                $('#selectAllAdjRows').prop('checked', false);
                updateAdjDuplicateButtonVisibility();
            }

            function showRowError($row, errSelector, msg, inputSelector) {
                $row.find(errSelector).text(msg).show();
                $row.find(inputSelector).addClass('is-invalid');
            }

            function clearErrors() {
                $('#createAdjustmentModal .invalid-feedback').hide();
                $('#createAdjustmentModal').find('input, select, textarea').removeClass('is-invalid');   // only inside this popup
            }

        });
    </script>
@endcan
