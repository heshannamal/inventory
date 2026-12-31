<div class="modal fade" id="salesChannelModal" tabindex="-1" aria-labelledby="salesChannelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="salesChannelModalLabel">Edit Sales Channels</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="modal_sub_product_id" value="">
                <input type="hidden" id="modal_inventory_type_id" value="">
                <div class="mb-3">
                    <label class="form-label">Select Sales Channels</label>
                    <div id="sales_channels_checkboxes" style="max-height: 300px; overflow-y: auto;">
                        <!-- Checkboxes will be populated here -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="save_sales_channels">Save Changes</button>
            </div>
        </div>
    </div>
</div>
