<div class="modal fade" id="editGroupModal" tabindex="-1" aria-labelledby="editGroupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="editGroupModalLabel" style="font-size: 17px;">Edit User Group</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="editGroupForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="edit_group_name" class="form-label" style="font-size: 13px;">Group Name</label>
                                <input type="text" class="form-control" id="edit_group_name" name="name" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="edit_group_description" class="form-label" style="font-size: 13px;">Description</label>
                                <textarea class="form-control" id="edit_group_description" name="description" rows="3" style="font-size: 11px;"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Update Group</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#editGroupForm', function(){
        if ($(this).valid()) {
            $(".main-loading").fadeIn();
        }
    });
</script>
