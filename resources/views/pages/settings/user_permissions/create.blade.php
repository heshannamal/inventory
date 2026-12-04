<div class="modal fade" id="addPermissionModal" tabindex="-1" aria-labelledby="addPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="addPermissionModalLabel" style="font-size: 17px;">Add New User Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="addPermissionForm" method="POST" action="{{ route('user_permissions.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="permission_name" class="form-label" style="font-size: 13px;">Permission Name</label>
                                <input type="text" class="form-control" id="permission_name" name="name" style="font-size: 11px;" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Save Permission</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#addPermissionForm', function(){
        if ($(this).valid()) {
            $(".main-loading").fadeIn();
        }
    });
</script>
