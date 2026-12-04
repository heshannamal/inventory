<div class="modal fade" id="addEmailTemplateModal" tabindex="-1" aria-labelledby="addEmailTemplateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="addEmailTemplateModalLabel" style="font-size: 17px;">Add New Email Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="addEmailTemplateForm" method="POST" action="{{ route('email_templates.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="key" class="form-label" style="font-size: 13px; font-weight: 500;">Key</label>
                                <input type="text" class="form-control" id="key" name="key" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="name" class="form-label" style="font-size: 13px; font-weight: 500;">Name</label>
                                <input type="text" class="form-control" id="name" name="name" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="function_name" class="form-label" style="font-size: 13px; font-weight: 500;">Function Name</label>
                                <input type="text" class="form-control" id="function_name" name="function_name" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="controller" class="form-label" style="font-size: 13px; font-weight: 500;">Controller</label>
                                <input type="text" class="form-control" id="controller" name="controller" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="subject" class="form-label" style="font-size: 13px; font-weight: 500;">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" style="font-size: 11px;" required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="body" class="form-label" style="font-size: 13px; font-weight: 500;">Body</label>
                                <textarea rows="20" class="form-control" id="body" name="body" style="font-size: 11px;"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="description" class="form-label" style="font-size: 13px; font-weight: 500;">Description</label>
                                <input type="text" class="form-control" id="description" name="description" style="font-size: 11px;">
                            </div>
                        </div>
                        {{-- <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="user_id" class="form-label" style="font-size: 13px; font-weight: 500;">Assigned Users</label>
                                <select class="form-control select2-users" id="user_id" name="user_id[]" multiple="multiple" style="width: 100%;">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary text-white">Save Template</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#addEmailTemplateModal').on('shown.bs.modal', function () {
            $('.select2-users').select2({
                dropdownParent: $('#addEmailTemplateModal'),
                placeholder: "Select users",
                allowClear: true
            });
        });
    });

    $(document).on('submit', '#addEmailTemplateForm', function(){
        $(".main-loading").fadeIn();
    });
</script>
