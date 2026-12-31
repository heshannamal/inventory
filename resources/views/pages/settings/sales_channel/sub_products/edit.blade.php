<div class="modal fade" id="editSubProductModal" tabindex="-1" aria-labelledby="editSubProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="editSubProductModalLabel" style="font-size: 17px;">Edit Sub Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="editSubProductForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label" style="font-size: 13px;">Sub Product</label>
                                <input type="hidden" id="edit_sub_product_id" name="sub_product_id">
                                <div class="form-control" style="font-size: 11px; background-color: #f5f5f5;" id="edit_sub_product_display" readonly>
                                    <!-- Sub product name will be displayed here -->
                                </div>
                                <small class="form-text text-muted">Sub product cannot be changed</small>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label" style="font-size: 13px;">Inventory Type</label>
                                <input type="hidden" id="edit_inventory_type_id" name="inventory_type_id">
                                <div class="form-control" style="font-size: 11px; background-color: #f5f5f5;" id="edit_inventory_type_display" readonly>
                                    <!-- Inventory type name will be displayed here -->
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label" style="font-size: 13px;">Status</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1" checked>
                                    <label class="form-check-label" for="edit_is_active">Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gray_button" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="green_button">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#editSubProductForm', function(){
        // Ensure is_active is sent as 0 or 1
        var isActive = $('#edit_is_active').is(':checked') ? 1 : 0;
        $('#edit_is_active').val(isActive);
        $(".main-loading").fadeIn();
    });
</script>

