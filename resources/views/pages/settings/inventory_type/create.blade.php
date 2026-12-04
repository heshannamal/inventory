<div class="modal fade" id="addInventoryTypeModal" tabindex="-1" aria-labelledby="addInventoryTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="addInventoryTypeModalLabel" style="font-size: 17px;">Add New Inventory Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="addInventoryTypeForm" method="POST" action="{{ route('inventory_type.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="inventory_type_name" class="form-label" style="font-size: 13px;">Name</label>
                                <input type="text" class="form-control" id="inventory_type_name" name="name" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="inventory_type_description" class="form-label" style="font-size: 13px;">Description</label>
                                <textarea type="text" class="form-control" id="inventory_type_description" name="description" style="font-size: 11px;"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Save Type</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#addInventoryTypeForm', function(){
        $(".main-loading").fadeIn();
    });
</script>
