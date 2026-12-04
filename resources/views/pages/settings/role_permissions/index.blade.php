@extends('layouts.app')

@section('content')

<style>
    .font_13_gray {
        color: #5C656D;
        font-size: 13px;
    }
    .green_button {
        background-color: #47D6B6;
        padding: 5px 10px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        border-radius: 5px;
        color: #FFFFFF;
        border: unset;
    }
    .table_header_text {
        border: unset;
        background-color: rgba(50, 50, 50, 1) !important;
        color: white !important;
        font-size: 11px;
        font-weight: 400;
    }
    .table_body_text_2 {
        color: #14191D !important;
        font-size: 12px;
        font-weight: 300;
        border: unset !important;
        vertical-align: middle !important;
    }
    .permission-badge {
        display: inline-block;
        padding: 2px 8px;
        font-size: 10px;
        font-weight: 500;
        background-color: #EFF1F4;
        color: #5C656D;
        border-radius: 12px;
        margin: 2px;
    }
    .permission-item {
        transition: background-color 0.2s;
        border-radius: 5px;
        padding: 6px;
    }
    .permission-item:hover {
        background-color: #F8F9FA;
    }
    .search-box {
        font-size: 12px;
        border-radius: 20px;
        padding-left: 15px;
    }
    .modal-footer {
        justify-content: end !important;
    }
    .input-group > .input-group-append {
    display: flex;
}

.input-group > .input-group-append > .btn-info-copy {
    height: 100%;
    min-width: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 12px;
}
.btn.btn-sm.btn-info.text-white.edit {
    color: #0dcaf0 !important;
    background-color: transparent;
    padding: 2px 6px;
    font-size: 12px;
}
.btn.btn-sm.btn-danger.delete {
    color: #dc3545 !important;
    background-color: transparent;
    padding: 2px 6px;
    font-size: 12px;
}
    .add_btn {
        border-radius: unset !important;
        padding: 4px 10px !important;
    }
    .main_filter_card {
        border:unset !important;
    }
    .manage-permissions  {
        border-radius: unset !important;
    }
    .manage-permissions  {
        background-color: #47D6B6;
        padding: 5px 12px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        border-radius: unset !important;
        color: #FFFFFF;
        border: unset;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
</style>

@section('topic')
    <div>
        <span class="top_topic_text">Role Permissions Mapping</span>
    </div>
@endsection
@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

<div class="col-lg-12" style="">
    <div class="card main_filter_card" style="padding: 10px;">
        <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
            <div class="col-auto">
                <span class="font_13_gray">Assign and manage Spatie permissions for each user role.</span>
            </div>
        </div>

        <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center" id="roles_permissions_table" style="min-width: 100%;">
                <thead style="background-color: #717070;">
                    <th scope="col" class="table_header_text" style="width: 20%;">Role</th>
                    <th scope="col" class="table_header_text" style="width: 65%;">Assigned Permissions</th>
                    @if (Gate::check('manage role permissions'))
                    <th scope="col" class="table_header_text" style="width: 15%;">Action</th>
                    @endif
                </thead>

                <tbody>
                    @foreach ($roles as $role)
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td scope="col" class="table_body_text_2">
                                <strong>{{ $role->name }}</strong>
                            </td>
                            <td scope="col" class="table_body_text_2">
                                @forelse ($role->permissions as $perm)
                                    <span class="permission-badge">{{ $perm->name }}</span>
                                @empty
                                    <span class="text-muted" style="font-size: 11px; font-style: italic;">No permissions assigned</span>
                                @endforelse
                            </td>
                            @if (Gate::check('manage role permissions'))
                            <td scope="col" class="table_body_text_2">
                                <button type="button" class="btn btn-sm btn-primary manage-permissions pointer_cursor d-flex"
                                        data-id="{{ $role->id }}"
                                        data-name="{{ $role->name }}">
                                    <span style="margin-right: 5px;"><i class="fas fa-key"></i></span> <span class="d-none d-md-block">Manage</span>
                                </button>
                            </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal for managing permissions -->
<div class="modal fade" id="managePermissionsModal" tabindex="-1" aria-labelledby="managePermissionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="managePermissionsModalLabel" style="font-size: 17px;">
                    Manage Permissions: <span id="modal_role_title" style="font-weight: bold; color: #47D6B6;"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 13px;"></button>
            </div>
            <form id="rolePermissionsForm" method="POST" action="{{ route('role_permissions.store') }}">
                @csrf
                <input type="hidden" name="role_id" id="modal_role_id">
                <div class="modal-body" style="max-height: 450px; overflow-y: auto;">

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <input type="text" class="form-control search-box" id="permissionSearch" placeholder="Search permissions...">
                        </div>
                    </div>

                    <div class="row" id="permissionsList">
                        @foreach ($permissions as $permission)
                            <div class="col-md-4 mb-2 pl-5 permission-item-wrapper" data-name="{{ strtolower($permission->name) }}">
                                <div class="form-check permission-item">
                                    <input class="form-check-input permission-checkbox" type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->name }}"
                                           id="perm_{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}" style="font-size: 12px; cursor: pointer;">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Open modal and fetch role permissions
        $('body').on('click', '.manage-permissions', function() {
            var roleId = $(this).data('id');
            var roleName = $(this).data('name');
            var fetchUrl = '{{ url("role_permissions") }}/' + roleId;

            // Set role fields
            $('#modal_role_id').val(roleId);
            $('#modal_role_title').text(roleName);
            $('#permissionSearch').val('');
            $('.permission-item-wrapper').show();

            // Uncheck all first
            $('.permission-checkbox').prop('checked', false);

            $.ajax({
                url: fetchUrl,
                type: 'GET',
                dataType: 'json',
                beforeSend: function() {
                    $(".main-loading").fadeIn();
                },
                success: function(response) {
                    $(".main-loading").fadeOut();
                    if (response.status == 'success') {
                        // Check assigned permissions
                        var assigned = response.data;
                        $('.permission-checkbox').each(function() {
                            if (assigned.includes($(this).val())) {
                                $(this).prop('checked', true);
                            }
                        });
                        $('#managePermissionsModal').modal('show');
                    } else {
                        Swal.fire({
                            icon: response.status,
                            title: response.title,
                            text: response.message
                        });
                    }
                },
                error: function(xhr) {
                    $(".main-loading").fadeOut();
                    let errorMsg = 'Failed to fetch permissions.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg
                    });
                }
            });
        });

        // Live filter permissions
        $('#permissionSearch').on('keyup', function() {
            var searchVal = $(this).val().toLowerCase();
            $('.permission-item-wrapper').each(function() {
                var permName = $(this).data('name');
                if (permName.includes(searchVal)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Submit form loading spinner
        $(document).on('submit', '#rolePermissionsForm', function() {
            $(".main-loading").fadeIn();
        });
    });
</script>

@endsection
