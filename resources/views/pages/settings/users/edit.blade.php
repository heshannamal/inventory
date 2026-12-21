@extends('layouts.app')

@section('content')

<style>
    .main_filter_card {
        padding: 20px;
        border-radius: initial;
        border: unset;
    }
    .font_13_gray {
        color: #5C656D;
        font-size: 13px;
    }
    .green_button {
        background-color: #47D6B6;
        padding: 6px 15px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        border-radius: 5px;
        color: #FFFFFF;
        border: unset;
    }
    .gray_button {
        background-color: #EFF1F4;
        border: 1px solid #D6D8DA;
        padding: 6px 15px;
        box-shadow: 0px 3px 8px 0px #9CA7A729;
        border-radius: 5px;
        color: #5C656D;
    }
    .form-section-title {
        font-size: 14px;
        font-weight: 500;
        color: #333F48;
        border-bottom: 1px solid #EFF1F4;
        padding-bottom: 8px;
        margin-bottom: 15px;
    }
</style>
@include('pages.settings.users.partials.multi_select_styles')

@section('topic')
    <div>
        <span class="top_topic_text">Edit User Profile</span>
    </div>
@endsection
@section('back')
  <a href="{{ route('users.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Back Users
  </a>
@endsection

<div class="col-lg-12 " style="">
    <div class="card main_filter_card">
        <form id="editUserForm" method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Profile Pic Preview and File Upload -->
                <div class="col-md-12 text-center mb-4">
                    <div class="d-inline-block position-relative">
                        <img src="{{ $user->profile_pic_url }}" id="edit_avatar_preview" class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #EFF1F4;">
                        <div class="position-absolute" style="bottom: 0; right: 0;">
                            <label for="edit_profile_pic_file" class="btn btn-sm btn-light rounded-circle p-1 shadow" style="cursor: pointer; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-camera text-secondary" style="font-size: 13px;"></i>
                            </label>
                            <input type="file" id="edit_profile_pic_file" name="profile_pic_file" accept="image/*" style="display: none;">
                        </div>
                    </div>
                    <h5 class="mt-2 mb-0" style="font-size: 16px; font-weight: 500;">{{ $user->name }}</h5>
                    @php
                        $assignedRoleNames = $user->getRoleNames()->values()->toArray();
                    @endphp
                    <div class="d-flex flex-wrap justify-content-center gap-1 mt-1">
                        @forelse ($assignedRoleNames as $roleName)
                            <span class="badge bg-secondary" style="font-size: 10px; font-weight: 500;">{{ $roleName }}</span>
                        @empty
                            <span class="badge bg-secondary" style="font-size: 10px; font-weight: 500;">N/A</span>
                        @endforelse
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-section-title">Personal Details</div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-group">
                        <label for="edit_name" class="form-label" style="font-size: 13px;">Full Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" value="{{ $user->name }}" style="font-size: 11px;" required>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-group">
                        <label for="edit_email" class="form-label" style="font-size: 13px;">Email Address</label>
                        <input type="email" class="form-control" id="edit_email" name="email" value="{{ $user->email }}" style="font-size: 11px;" required>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-section-title mt-3">Access Control & Credentials</div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label for="edit_role" class="form-label" style="font-size: 13px; color: #7a828a;">System Role(s)</label>
                        @php
                            $selectedRoles = old('roles', $assignedRoleNames);
                        @endphp
                        <select class="form-control encore-multi-select" id="edit_role" name="roles[]" multiple="multiple" style="width: 100%;">
                            @foreach ($roles as $r)
                                <option value="{{ $r->name }}" {{ in_array($r->name, $selectedRoles, true) ? 'selected' : '' }}>
                                    {{ $r->name }}
                                </option>
                            @endforeach
                        </select>
                        <div id="edit_role_error" class="text-danger mt-1" style="font-size: 11px; display: none;">Please select at least one user role.</div>
                        @error('roles')
                            <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label for="edit_user_group" class="form-label" style="font-size: 13px; color: #7a828a;">User Group(s)</label>
                        @php
                            $selectedUserGroups = array_map('intval', old('user_group_ids', $user->getUserGroupIds()));
                        @endphp
                        <select class="form-control encore-multi-select" id="edit_user_group" name="user_group_ids[]" multiple="multiple" style="width: 100%;">
                            @foreach ($userGroups as $ug)
                                <option value="{{ $ug->id }}" {{ in_array((int) $ug->id, $selectedUserGroups, true) ? 'selected' : '' }}>
                                    {{ $ug->name }}
                                </option>
                            @endforeach
                        </select>
                        <div id="edit_user_group_error" class="text-danger mt-1" style="font-size: 11px; display: none;">Please select at least one user group.</div>
                        @error('user_group_ids')
                            <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="form-group">
                        <label for="edit_inventory" class="form-label" style="font-size: 13px; color: #7a828a;">Inventory Type(s)</label>
                        @php
                            $selectedInventoryTypes = array_map('intval', old('inventory_type_ids', $user->getInventoryTypeIds()));
                        @endphp
                        <select class="form-control encore-multi-select" id="edit_inventory" name="inventory_type_ids[]" multiple="multiple" style="width: 100%;">
                            @foreach ($inventoryTypes as $type)
                                <option value="{{ $type->id }}" {{ in_array((int) $type->id, $selectedInventoryTypes, true) ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        <div id="edit_inventory_error" class="text-danger mt-1" style="font-size: 11px; display: none;">Please select at least one inventory type.</div>
                        @error('inventory_type_ids')
                            <div class="text-danger mt-1" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-12 mb-4">
                    <div class="form-group">
                        <label for="edit_password" class="form-label" style="font-size: 13px;">
                            Password <span class="text-muted" style="font-size: 10px;">(Leave blank if you do not wish to change)</span>
                        </label>
                        <input type="password" class="form-control" id="edit_password" name="password" placeholder="Enter new password" style="font-size: 11px;">
                    </div>
                </div>

                @php
                    $isSuperAdminUser = $user->hasRole('super_admin');
                    $hasDirectOpen = $user->hasDirectPermission(\App\Services\DailyBalanceService::PERM_OPEN);
                    $hasDirectClose = $user->hasDirectPermission(\App\Services\DailyBalanceService::PERM_CLOSE);
                    $viaRoleOpen = !$isSuperAdminUser && $user->can(\App\Services\DailyBalanceService::PERM_OPEN) && !$hasDirectOpen;
                    $viaRoleClose = !$isSuperAdminUser && $user->can(\App\Services\DailyBalanceService::PERM_CLOSE) && !$hasDirectClose;
                @endphp
                <div class="col-md-12">
                    <div class="form-section-title mt-2">POS Daily Balance Permissions</div>
                    <input type="hidden" name="sync_daily_balance_permissions" value="1">
                </div>
                <div class="col-md-6 mb-3">
                    <div class="p-3 rounded" style="background: #F8F9FA; border: 1px solid #E9ECEF;">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_open_daily_balance" value="1" id="edit_can_open_daily_balance"
                                {{ ($isSuperAdminUser || $hasDirectOpen) ? 'checked' : '' }}
                                {{ $isSuperAdminUser ? 'disabled' : '' }}>
                            <label class="form-check-label" for="edit_can_open_daily_balance" style="font-size: 13px; font-weight: 500; cursor: pointer;">
                                Open Daily Balance
                            </label>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 11px;">
                            Allows this user to open the POS shop daily balance or authorize cashiers with their password.
                            @if ($isSuperAdminUser)
                                <span class="badge bg-info text-dark ms-1">Always granted (Super Admin)</span>
                            @elseif ($viaRoleOpen)
                                <span class="badge bg-secondary ms-1">Currently inherited via role(s)</span>
                            @endif
                        </small>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="p-3 rounded" style="background: #F8F9FA; border: 1px solid #E9ECEF;">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_close_daily_balance" value="1" id="edit_can_close_daily_balance"
                                {{ ($isSuperAdminUser || $hasDirectClose) ? 'checked' : '' }}
                                {{ $isSuperAdminUser ? 'disabled' : '' }}>
                            <label class="form-check-label" for="edit_can_close_daily_balance" style="font-size: 13px; font-weight: 500; cursor: pointer;">
                                Close Daily Balance
                            </label>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 11px;">
                            Allows this user to close the POS shop daily balance or authorize cashiers with their password.
                            @if ($isSuperAdminUser)
                                <span class="badge bg-info text-dark ms-1">Always granted (Super Admin)</span>
                            @elseif ($viaRoleClose)
                                <span class="badge bg-secondary ms-1">Currently inherited via role(s)</span>
                            @endif
                        </small>
                    </div>
                </div>

                <div class="col-md-12 text-end border-top pt-3 mt-2">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary pointer_cursor" style="margin-right: 5px;">Cancel</a>
                    <button type="submit" class="green_button pointer_cursor">Update Profile</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#edit_role').select2({
            placeholder: 'Select Role(s)',
            closeOnSelect: false,
            dropdownCssClass: 'encore-multi-select-dropdown',
            width: '100%'
        });

        $('#edit_user_group').select2({
            placeholder: 'Select User Group(s)',
            closeOnSelect: false,
            dropdownCssClass: 'encore-multi-select-dropdown',
            width: '100%'
        });

        $('#edit_inventory').select2({
            placeholder: 'Select Inventory Type(s)',
            closeOnSelect: false,
            dropdownCssClass: 'encore-multi-select-dropdown',
            width: '100%'
        });

        $('#edit_role').on('change', function() {
            if ($(this).val() && $(this).val().length > 0) {
                $('#edit_role_error').hide();
            }
        });

        $('#edit_user_group').on('change', function() {
            if ($(this).val() && $(this).val().length > 0) {
                $('#edit_user_group_error').hide();
            }
        });

        $('#edit_inventory').on('change', function() {
            if ($(this).val() && $(this).val().length > 0) {
                $('#edit_inventory_error').hide();
            }
        });

        // Preview profile picture immediately
        $('#edit_profile_pic_file').on('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#edit_avatar_preview').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        $(document).on('submit', '#editUserForm', function(e) {
            var isValidMulti = true;
            var selectedRoles = $('#edit_role').val();
            if (!selectedRoles || selectedRoles.length === 0) {
                $('#edit_role_error').show();
                isValidMulti = false;
            } else {
                $('#edit_role_error').hide();
            }

            var selectedGroups = $('#edit_user_group').val();
            if (!selectedGroups || selectedGroups.length === 0) {
                $('#edit_user_group_error').show();
                isValidMulti = false;
            } else {
                $('#edit_user_group_error').hide();
            }

            var selectedInventories = $('#edit_inventory').val();
            if (!selectedInventories || selectedInventories.length === 0) {
                $('#edit_inventory_error').show();
                isValidMulti = false;
            } else {
                $('#edit_inventory_error').hide();
            }

            if (!isValidMulti) {
                e.preventDefault();
                return false;
            }

            if ($(this).valid()) {
                $(".main-loading").fadeIn();
            }
        });
    });
</script>

{!! JsValidator::formRequest('App\Http\Requests\UserRequest', '#editUserForm') !!}

@endsection
