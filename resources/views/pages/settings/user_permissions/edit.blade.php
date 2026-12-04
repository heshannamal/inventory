<div class="modal fade" id="editPermissionModal" tabindex="-1" aria-labelledby="editPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="editPermissionModalLabel" style="font-size: 17px;">Edit User Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="editPermissionForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="edit_permission_name" class="form-label" style="font-size: 13px;">Permission Name</label>
                                <input type="text" class="form-control" id="edit_permission_name" name="name" style="font-size: 11px;" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Update Permission</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#editPermissionForm', function(){
        if ($(this).valid()) {
            $(".main-loading").fadeIn();
        }
    });
</script>
