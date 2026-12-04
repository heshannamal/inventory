<div class="modal fade" id="editEmailTemplateModal" tabindex="-1" aria-labelledby="editEmailTemplateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="editEmailTemplateModalLabel" style="font-size: 17px;">Edit Email Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="editEmailTemplateForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="edit_name" class="form-label" style="font-size: 13px; font-weight: 500;">Name</label>
                                <input type="text" class="form-control" id="edit_name" name="name" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="edit_key" class="form-label" style="font-size: 13px; font-weight: 500;">Key</label>
                                <input type="text" class="form-control" id="edit_key" name="key" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="edit_function_name" class="form-label" style="font-size: 13px; font-weight: 500;">Function Name</label>
                                <input type="text" class="form-control" id="edit_function_name" name="function_name" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="edit_controller" class="form-label" style="font-size: 13px; font-weight: 500;">Controller</label>
                                <input type="text" class="form-control" id="edit_controller" name="controller" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="edit_subject" class="form-label" style="font-size: 13px; font-weight: 500;">Subject</label>
                                <input type="text" class="form-control" id="edit_subject" name="subject" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="edit_body" class="form-label" style="font-size: 13px; font-weight: 500;">Body</label>
                                <textarea rows="20" class="form-control" id="edit_body" name="body" style="font-size: 11px;"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="edit_description" class="form-label" style="font-size: 13px; font-weight: 500;">Description</label>
                                <input type="text" class="form-control" id="edit_description" name="description" style="font-size: 11px;">
                            </div>
                        </div>
                        {{-- <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="edit_user_id" class="form-label" style="font-size: 13px; font-weight: 500;">Assigned Users</label>
                                <select class="form-control edit-select2-users" id="edit_user_id" name="user_id[]" multiple="multiple" style="width: 100%;">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary text-white">Update Template</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#editEmailTemplateModal').on('shown.bs.modal', function () {
            $('.edit-select2-users').select2({
                dropdownParent: $('#editEmailTemplateModal'),
                placeholder: "Select users",
                allowClear: true
            });
        });
    });

    $(document).on('submit', '#editEmailTemplateForm', function(){
        $(".main-loading").fadeIn();
    });
</script>
