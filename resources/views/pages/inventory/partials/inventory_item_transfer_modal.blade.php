<div class="modal fade" id="transferItemsModal" tabindex="-1" aria-labelledby="transferItemsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transferItemsModalLabel">Transfer Items</h5>
                <button type="button" id="transferItemsModalCloseBtn" class="btn-close"
                    {{-- data-bs-dismiss="modal" aria-label="Close" --}}
                    data-dismiss="modal" aria-label="Close"
                    ></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="text-danger mb-2 font-weight-bold text-center" id="transfer_error" style="display:none;"></div>
                    <div class="text-success mb-2 font-weight-bold text-center" id="transfer_success" style="display:none;"></div>
                </div>
                <div class="row g-3 align-items-end mb-3">
                    <div class="col-md-4">
                        <label class="form-label">From Inventory Type</label>
                        <input type="text" class="form-control" id="transfer_from_inventory_type_name" disabled>
                        <input type="hidden" id="transfer_from_inventory_type_id">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">To Inventory Type</label>
                        <select class="form-select" id="transfer_to_inventory_type_id">
                            <option value="">Select inventory type</option>
                            @foreach (($transferTargetInventoryTypes ?? $inventoryTypes) as $inventoryType)
                                <option value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex float-end gap-2">
                            <button class="gray_button" id="transfer_refresh_btn" type="button">Refresh List</button>
                            <button class="green_button" id="transfer_submit_btn" type="button">Transfer</button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 55vh;">
                    <table class="table table-sm align-middle" style="width: 100%; margin: 0;">
                        {{-- <thead style="position: sticky; top: 0; background: #fff; z-index: 2;"> --}}
                        <thead style="background-color: #f7f7f7;">
                            <tr>
                                <th class="table_header_text">Product</th>
                                <th class="table_header_text">Sub Product</th>
                                <th class="table_header_text">Category</th>
                                <th class="table_header_text">Variant (Color)</th>
                                <th class="table_header_text">Size</th>
                                <th class="table_header_text text-end">Price</th>
                                <th class="table_header_text text-end">Stock</th>
                                <th class="table_header_text text-end">Transfer Qty</th>
                            </tr>
                        </thead>
                        <tbody id="transfer_items_tbody">
                            <tr>
                                <td colspan="8" class="text-center" style="padding: 20px;">Select items using the checkboxes, then click “Transfer Item”.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="transferItemsModalFooterCloseBtn" class="btn btn-secondary border_radius_unset"
                    data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- <script>
    $(document).ready(function() {
        $('#transferItemsModalCloseBtn').on('click', function(){
            console.log('close clicked');
            var $modal = $('#transferItemsModal');

            // Hide modal by removing Bootstrap classes and backdrop
            $modal.removeClass('show');
            // $modal.css('display', 'none');
            $modal.fadeOut();
            $modal.attr('aria-hidden', 'true');
            $('body').removeClass('modal-open');
            $('body').css('padding-right', '');
            // $('.modal-backdrop').remove();
            $('.modal-backdrop').fadeOut();
        });
    });
</script> --}}
