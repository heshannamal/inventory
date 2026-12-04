<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel" style="font-size: 17px;">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="addUserForm" method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="max-height: 480px; overflow-y: auto;">
                    <div class="row">
                        <!-- Profile Pic Preview and File Upload -->
                        <div class="col-md-12 text-center mb-3">
                            <div class="d-inline-block position-relative">
                                <img src="{{ asset('assets/img/user/default.png') }}" id="create_avatar_preview" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover; border: 2px solid #EFF1F4;">
                                <div class="position-absolute" style="bottom: 0; right: 0;">
                                    <label for="create_profile_pic_file" class="btn btn-sm btn-light rounded-circle p-1 shadow-sm" style="cursor: pointer; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-camera text-secondary" style="font-size: 11px;"></i>
                                    </label>
                                    <input type="file" id="create_profile_pic_file" name="profile_pic_file" accept="image/*" style="display: none;">
                                </div>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 10px;">Upload profile photo</div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="user_name" class="form-label" style="font-size: 13px;">Full Name</label>
                                <input type="text" class="form-control" id="user_name" name="name" style="font-size: 11px;" required>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="user_email" class="form-label" style="font-size: 13px;">Email Address</label>
                                <input type="email" class="form-control" id="user_email" name="email" style="font-size: 11px;" required>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="user_password" class="form-label" style="font-size: 13px;">Password</label>
                                <input type="password" class="form-control" id="user_password" name="password" style="font-size: 11px;" required>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="role_id" class="form-label" style="font-size: 13px;">User Role</label>
                                <select class="form-control" id="role_id" name="role" style="font-size: 11px;" required>
                                    <option value="">Select Role</option>
                                    @foreach ($roles as $r)
                                        <option value="{{ $r->name }}">{{ $r->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="user_group_id" class="form-label" style="font-size: 13px;">User Group</label>
                                <select class="form-control" id="user_group_id" name="user_group_id" style="font-size: 11px;" required>
                                    <option value="">Select Group</option>
                                    @foreach ($userGroups as $ug)
                                        <option value="{{ $ug->id }}">{{ $ug->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <label for="inventory_id" class="form-label" style="font-size: 13px;">Inventory Type</label>
                                <select class="form-control" id="inventory_id" name="inventory_id" style="font-size: 11px;" required>
                                    <option value="">Select Type</option>
                                    @foreach ($inventoryTypes as $type)
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12 mb-2">
                            <input type="hidden" name="sync_daily_balance_permissions" value="1">
                            <label class="form-label d-block" style="font-size: 13px; font-weight: 500;">POS Daily Balance Permissions</label>
                            <div class="p-2 rounded" style="background: #F8F9FA; border: 1px solid #E9ECEF;">
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="can_open_daily_balance" value="1" id="create_can_open_daily_balance">
                                    <label class="form-check-label" for="create_can_open_daily_balance" style="font-size: 12px; cursor: pointer;">
                                        Can Open Daily Balance (and authorize others)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="can_close_daily_balance" value="1" id="create_can_close_daily_balance">
                                    <label class="form-check-label" for="create_can_close_daily_balance" style="font-size: 12px; cursor: pointer;">
                                        Can Close Daily Balance (and authorize others)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Save User</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Preview image immediately after selection
        $('#create_profile_pic_file').on('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#create_avatar_preview').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        $(document).on('submit', '#addUserForm', function() {
            if ($(this).valid()) {
                $(".main-loading").fadeIn();
            }
        });
    });
</script>
