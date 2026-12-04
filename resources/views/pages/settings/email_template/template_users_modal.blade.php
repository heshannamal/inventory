<div class="modal fade" id="EditTemplateusersModal" tabindex="-1" aria-labelledby="editTemplateusersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="editTemplateusersModalLabel" style="font-size: 17px;">Edit Notification Users</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form action="" method="POST" id="editTemplateusersForm">
                @csrf
                <div class="modal-body" id="notificationUsersContainer"></div>
                <div class="modal-footer justify-content-center">
                    @can('edit email templates')
                        <button type="submit" class="btn btn-primary text-white">Update </button>
                    @endcan
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).on('submit', '#editTemplateusersForm', function(){
        $(".main-loading").fadeIn();
    });
</script>