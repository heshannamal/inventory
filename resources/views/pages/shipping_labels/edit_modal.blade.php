<!-- Edit Shipping Label Modal -->
<div class="modal fade" id="editShippingLabelModal" tabindex="-1" aria-labelledby="editShippingLabelModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #333F48; color: white;">
                <h5 class="modal-title" id="editShippingLabelModalLabel">Edit Shipping Label</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" method="POST" id="editShippingLabelForm">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-4">
                        <label class="form-label" style="font-size: 14px; font-weight: 500; color: #333F48;">Order
                            Details</label>
                        <div class="p-3 bg-light border rounded" id="edit_order_details">
                            <!-- Populated via AJAX -->
                        </div>
                        <input type="hidden" name="order_id" id="edit_order_id">
                    </div>

                    <div class="form-group mb-4">
                        <label for="edit_label_text" class="form-label"
                            style="font-size: 14px; font-weight: 500; color: #333F48;">Label Text</label>
                        <textarea name="label_text" id="edit_label_text" class="form-control" rows="5"
                            placeholder="Enter shipping label details or notes..." required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer text-end">
                <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal"
                    style="padding: 8px 25px; border: 1px solid #D6D8DA;">Cancel</button>
                <button type="submit" form="editShippingLabelForm" class="green_button"
                    style="background-color: #47D6B6; padding: 8px 25px; box-shadow: 0px 3px 16px 0px #196F6F29; border-radius: 5px; color: #FFFFFF; border: unset; font-weight: 500;">Update
                    Label</button>
            </div>
        </div>
    </div>
</div>