{{-- Adjust Stock (one product + inventory type) — opened from a product row on the Inventory page.
     Saves through the same Stock Adjustment API (stock_adjustment.api.store). --}}
@can('manage stock adjustment')
<div class="modal fade" id="productAdjustModal" tabindex="-1" aria-labelledby="productAdjustModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: min(1100px, 96vw);">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="productAdjustModalLabel">Adjust Stock</h5>
                    <div class="pa-subtitle" id="pa_subtitle"></div>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" data-pa-close aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="pa-hint"><i class="fa fa-info-circle"></i> Only sizes with stock are listed. Leave Qty empty to skip a line.</span>
                    <button type="button" class="green_button" id="pa_add_row"><i class="fa fa-plus"></i> Add Row</button>
                </div>
                <div class="table-responsive">
                    <table class="table pa-table">
                        <thead>
                            <tr>
                                <th>Inventory Type</th><th>Product</th><th>Size</th><th>Color</th>
                                <th class="text-center">Stock</th><th>Qty *</th><th>Reason</th><th></th>
                            </tr>
                        </thead>
                        <tbody id="pa_rows"></tbody>
                    </table>
                </div>
                <div id="pa_error" class="text-danger small mt-2" style="display: none;"></div>
                <div class="d-flex justify-content-end gap-2 pt-3">
                    <button type="button" class="gray_button" data-dismiss="modal" data-bs-dismiss="modal" data-pa-close>Cancel</button>
                    <button type="button" class="green_button" id="pa_confirm_btn"><i class="fa fa-check"></i> Confirm Adjustment</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endcan
