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
        border-radius: 4px !important;
        padding: 4px 10px !important;
    }
    .main_filter_card {
        border:unset !important;
    }
    .manage-permissions  {
        border-radius: 4px !important;
    }
    .manage-permissions  {
        background-color: #47D6B6;
        padding: 5px 12px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        border-radius: 4px !important;
        color: #FFFFFF;
        border: unset;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* ===== Role Permissions  ===== */
    .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
    .rp-list { display: flex; flex-direction: column; min-height: calc(100vh - 150px); }
    .rp-intro { padding-bottom: 10px; border-bottom: 1px solid #ECEDEE; font-size: 13px; color: #5C656D; }
    .rp-table { margin: 0; }
    .rp-table thead th { white-space: nowrap; vertical-align: middle; }
    .rp-table tbody tr:hover { background: #FAFBFB; }
    body .rp-table .table_header_text { font-size: 12px !important; padding: 10px 8px !important; }
    body .rp-table .table_body_text_2 { font-size: 13px !important; padding: 8px !important; vertical-align: top !important; }
    .rp-table .rp-role { display: inline-block; padding-top: 4px; }
    /* permission chips */
    .rp-chips { display: flex; flex-wrap: wrap; gap: 6px; }
    .permission-badge {
        display: inline-block; margin: 0; padding: 3px 10px; font-size: 11px;
        background: #F4F5F6; color: #5C656D; border: 1px solid #ECEDEE; border-radius: 12px; white-space: nowrap;
    }
    .permission-badge::first-letter, .rp-perm-name::first-letter { text-transform: uppercase; }
    .rp-none { display: inline-block; padding-top: 4px; color: #14191D; font-size: 12px; }
    .rp-table .manage-permissions { padding: 5px 12px !important; font-size: 12px !important; text-transform: uppercase; box-shadow: none; }
    .rp-footer { margin-top: auto; padding-top: 14px; }
    .rp-showing { font-size: 12px; color: #8A9198; }

    /* ===== Manage Role Permission popup (corner radius unchanged) ===== */
    #managePermissionsModal .modal-header { padding: 14px 20px; border-bottom: 1px solid #ECEDEE; }
    #managePermissionsModal .modal-title { font-size: 18px; color: #14191D; }
    #managePermissionsModal .btn-close { font-size: 11px; }
    #managePermissionsModal .modal-body { padding: 14px 20px 4px; }
    .rp-perm-search { position: relative; margin-bottom: 12px; }
    .rp-perm-search i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 13px; }
    .rp-perm-search input { width: 100%; height: 32px; padding: 4px 10px 4px 30px; border: 1px solid #D6D8DA; border-radius: 4px; outline: 0; font-size: 13px; color: #14191D; }
    .rp-perm-search input:focus { border-color: #47D6B6; }
    .rp-perm-bar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; font-size: 12px; color: #5C656D; }
    .rp-perm-actions { display: inline-flex; align-items: center; gap: 10px; }
    .rp-perm-actions button { padding: 0; border: 0; background: none; font-size: 11px; color: #8A9198; text-transform: uppercase; cursor: pointer; }
    .rp-perm-actions button:hover { color: #14191D; }
    .rp-perm-actions .rp-divider { width: 1px; height: 12px; background: #D6D8DA; }
    .rp-perm-scroll { max-height: calc(100vh - 330px); min-height: 160px; overflow-y: auto; }
    #permissionsList { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); border-top: 1px solid #E1E3E5; border-left: 1px solid #E1E3E5; }
    #permissionsList .permission-item-wrapper { border-right: 1px solid #E1E3E5; border-bottom: 1px solid #E1E3E5; min-width: 0; }
    #permissionsList .permission-item { display: flex; align-items: center; gap: 8px; margin: 0; padding: 8px 10px; border-radius: 0; }
    #permissionsList .permission-item .form-check-input { float: none; margin: 0; flex: 0 0 auto; accent-color: #47D6B6; }
    #permissionsList .permission-item .form-check-input:checked { background-color: #47D6B6; border-color: #47D6B6; }
    #permissionsList .form-check-label { font-size: 12px; color: #14191D; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    #permissionsList .rp-perm-empty { grid-column: 1 / -1; padding: 16px; text-align: center; font-size: 12px; color: #8A9198; border-right: 1px solid #E1E3E5; border-bottom: 1px solid #E1E3E5; }
    #managePermissionsModal .modal-footer { padding: 12px 20px 16px; border-top: 0; gap: 8px; justify-content: flex-end !important; }
    #managePermissionsModal .modal-footer > * { margin: 0; }
    #managePermissionsModal .modal-footer .gray_button, #managePermissionsModal .modal-footer .green_button { padding: 7px 18px !important; }
    @media (max-width: 991.98px) { #permissionsList { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) { #permissionsList { grid-template-columns: 1fr; } }
</style>

@section('topic')
    <div>
        <span class="top_topic_text">Role Permissions</span>
    </div>
@endsection
@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

<div class="op-card rp-list">
    <div class="rp-intro">Assign and manage Spatie permissions for each user role.</div>

    <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
        <table class="table align-items-center rp-table" id="roles_permissions_table" style="min-width: 100%;">
            <thead>
                <tr>
                    <th scope="col" class="table_header_text" style="width: 16%;">User Role</th>
                    <th scope="col" class="table_header_text">Assigned Permissions</th>
                    @if (Gate::check('manage role permissions'))
                    <th scope="col" class="table_header_text" style="width: 110px; text-align: center;">Actions</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @foreach ($roles as $role)
                    <tr style="border-bottom: 1px solid #ECEDEE;">
                        <td scope="col" class="table_body_text_2">
                            <strong class="rp-role">{{ $role->name }}</strong>
                        </td>
                        <td scope="col" class="table_body_text_2">
                            <div class="rp-chips">
                                @forelse ($role->permissions as $perm)
                                    <span class="permission-badge">{{ $perm->name }}</span>
                                @empty
                                    <span class="rp-none">No permissions assigned</span>
                                @endforelse
                            </div>
                        </td>
                        @if (Gate::check('manage role permissions'))
                        <td scope="col" class="table_body_text_2" style="text-align: center;">
                            <button type="button" class="green_button manage-permissions pointer_cursor"
                                    data-id="{{ $role->id }}"
                                    data-name="{{ $role->name }}">
                                <i class="fas fa-key"></i> <span class="d-none d-md-inline">Manage</span>
                            </button>
                        </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="rp-footer">
        <span class="rp-showing">Showing {{ count($roles) ? 1 : 0 }} - {{ count($roles) }} of {{ count($roles) }} results</span>
    </div>
</div>

<!-- Modal for managing permissions -->
<div class="modal fade" id="managePermissionsModal" tabindex="-1" aria-labelledby="managePermissionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 10px;">
            <div class="modal-header">
                <h5 class="modal-title" id="managePermissionsModalLabel">
                    Manage Role Permission - <span id="modal_role_title"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rolePermissionsForm" method="POST" action="{{ route('role_permissions.store') }}">
                @csrf
                <input type="hidden" name="role_id" id="modal_role_id">
                <div class="modal-body">

                    <div class="rp-perm-search">
                        <i class="fa fa-search"></i>
                        <input type="text" id="permissionSearch" placeholder="Search">
                    </div>

                    <div class="rp-perm-bar">
                        <span>Selected <span id="selected_permissions_count">0</span> permissions</span>
                        <span class="rp-perm-actions">
                            <button type="button" id="select_all_permissions">Select All</button>
                            <span class="rp-divider"></span>
                            <button type="button" id="clear_all_permissions">Clear All</button>
                        </span>
                    </div>

                    <div class="rp-perm-scroll">
                        <div id="permissionsList">
                            @foreach ($permissions as $permission)
                                <div class="permission-item-wrapper" data-name="{{ strtolower($permission->name) }}">
                                    <div class="form-check permission-item">
                                        <input class="form-check-input permission-checkbox" type="checkbox"
                                               name="permissions[]"
                                               value="{{ $permission->name }}"
                                               id="perm_{{ $permission->id }}">
                                        <label class="form-check-label rp-perm-name" for="perm_{{ $permission->id }}" style="cursor: pointer;" title="{{ $permission->name }}">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                            <div class="rp-perm-empty" id="permissions_no_match" style="display: none;">No permissions found</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gray_button" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="green_button">Update Permission</button>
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
            $('#permissions_no_match').hide();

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
                        updateSelectedCount();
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
                var permName = String($(this).data('name'));
                if (permName.includes(searchVal)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            $('#permissions_no_match').toggle($('.permission-item-wrapper:visible').length === 0);
        });

        // "Selected X permissions"
        function updateSelectedCount() {
            $('#selected_permissions_count').text($('.permission-checkbox:checked').length);
        }
        $(document).on('change', '.permission-checkbox', updateSelectedCount);

        // Select All / Clear All (works on the permissions you can see, so it respects the search)
        $('#select_all_permissions').on('click', function () {
            $('.permission-item-wrapper:visible .permission-checkbox').prop('checked', true);
            updateSelectedCount();
        });
        $('#clear_all_permissions').on('click', function () {
            $('.permission-item-wrapper:visible .permission-checkbox').prop('checked', false);
            updateSelectedCount();
        });

        // Submit form loading spinner
        $(document).on('submit', '#rolePermissionsForm', function() {
            $(".main-loading").fadeIn();
        });
    });
</script>

@endsection
