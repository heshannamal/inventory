@extends('layouts.app')

@section('content')

<style>
    .filter_text {
        font-size: 11px;
        color: gray;
    }
    .filter_card {
        padding: 3px 17px;
        border: 1px solid rgb(228, 228, 228);
        border-radius: 23px;
    }
    .main_filter_card {
        padding: 5px;
        border-radius: initial;
        border: unset;
    }
    .font_13_gray {
        color: #5C656D;
        font-size: 13px;
    }
    .gray_button {
        background-color: #EFF1F4;
        border: 1px solid #D6D8DA;
        padding: 4px 10px;
        box-shadow: 0px 3px 8px 0px #9CA7A729;
        border-radius: 5px;
        color: #5C656D;
    }
    .green_button {
        background-color: #47D6B6;
        padding: 5px 10px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        /* border-radius: 5px; */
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
    .table_body_text {
        border: unset !important;
        vertical-align: middle;
    }
    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    /* @media(max-width: 768px) {
        .order_serach_div {
            width: 75%;
        }

        .order_count_div {
            width: 25%;
        }
    } */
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

    /* Label + select hama ekama row ekakata */
.filter_card {
    display: flex;
    align-items: center;
    gap: 6px;
    min-width: 0;
}

.filter_card > .filter_text:first-child {
    flex: 0 0 auto !important;
    width: auto !important;
    max-width: none !important;
    white-space: nowrap;
}

.filter_card > select.filter_text {
    flex: 1 1 auto !important;
    width: auto !important;
    max-width: none !important;
    min-width: 0;
    text-overflow: ellipsis;
}
/* ===== Filters: single full-width row (style wenas nokara) ===== */
.main_filter_card > .row {
    display: flex !important;
    flex-wrap: nowrap;
    width: 100%;
    gap: 10px;
}

/* filter 4 samaan width, full width eka share karagannawa */
.main_filter_card > .row > [class*="col-"] {
    flex: 1 1 0 !important;
    width: auto !important;
    max-width: none !important;
    min-width: 0;
    padding: 0 !important;
}

/* Clear filters eka row eke anthimata, ekata ona width eka witharak */
.main_filter_card > .row > #clear_filters {
    flex: 0 0 auto !important;
    justify-content: flex-end !important;
}

/* Tablet / mobile wala wrap wenna */
@media (max-width: 992px) {
    .main_filter_card > .row {
        flex-wrap: wrap;
    }
    .main_filter_card > .row > [class*="col-"] {
        flex: 1 1 calc(50% - 10px) !important;
    }
    .main_filter_card > .row > #clear_filters {
        flex: 1 1 100% !important;
        justify-content: center !important;
    }
}
@media (max-width: 576px) {
    .main_filter_card > .row > [class*="col-"] {
        flex: 1 1 100% !important;
    }
}

        /* ===== Users  ===== */
        .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
        .or-gap { margin-top: 12px; }
        .rp-list { display: flex; flex-direction: column; min-height: calc(100vh - 330px); }

        /* Summary cards */
        .or-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
        .or-stat { background: #fff; border-radius: 6px; padding: 10px 12px; }
        .or-stat-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
        .or-stat-title { font-size: 12px; font-weight: 400; color: #14191D; text-transform: uppercase; white-space: nowrap; }
        .or-tag { width: 14px; height: 6px; border-radius: 2px; }
        .or-tag-green { background: #3BAA6B; } .or-tag-yellow { background: #F2B300; } .or-tag-red { background: #D91F26; }
        .or-boxes { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .or-box { display: flex; flex-direction: column; gap: 2px; padding: 6px 8px; border-radius: 4px; background: #F4F5F6; min-width: 0; }
        .or-box-year { background: #E6F6F1; }
        .or-box-label { font-size: 11px; color: #5C656D; white-space: nowrap; }
        .or-box-value { font-size: 18px; font-weight: 500; color: #14191D; line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Filter chips: "Label | Value v" */
        .op-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .op-chip {
            --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
            display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
            background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px;
            font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
        }
        .op-chip:focus-within { border-color: #47D6B6; }
        .or-range { display: inline-flex; gap: 8px; cursor: pointer; }
        .or-date { color: #333F48; padding-right: 14px; background: var(--chev) right center / 9px no-repeat; }
        .rp-clear { display: inline-flex; align-items: center; gap: 6px; margin-left: auto; padding: 0; border: 0; background: none; color: #14191D; font-size: 12px; text-transform: uppercase; white-space: nowrap; cursor: pointer; }
        .rp-clear:hover { color: #E5484D; }

        /* Toolbar: selected | search | export */
        .rp-toolbar { padding-bottom: 10px; border-bottom: 1px solid #ECEDEE; }
        .rp-count { font-size: 13px; color: #5C656D; }
        .op-search { position: relative; width: 100%; max-width: 320px; margin: 0 auto; }
        .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 14px; }
        .op-search input { width: 100%; padding: 6px 6px 6px 22px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 13px; color: #14191D; }
        .op-search input:focus { border-bottom-color: #47D6B6; }
        .cm-btn-outline {
            display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; font-size: 12px; text-transform: uppercase;
            color: #8A9198; background: #F4F5F6; border: 1px solid #D6D8DA; border-radius: 4px; cursor: pointer; white-space: nowrap;
        }
        .cm-btn-outline:hover { color: #14191D; border-color: #B3B3B3; }
        .cm-btn-outline:disabled { opacity: .6; cursor: default; }

        /* Table */
        .rp-table { margin: 0; }
        .rp-table thead th { white-space: nowrap; vertical-align: middle; }
        .rp-table td { white-space: nowrap; }
        .rp-table input[type="checkbox"] { accent-color: #47D6B6; }
        .rp-table .order-row:hover { background: #FAFBFB; }
        .or-id { color: #14191D; font-weight: 500; }
        body .rp-table .table_header_text { font-size: 12px !important; padding: 10px 8px !important; }
        body .rp-table .table_body_text_2 { font-size: 13px !important; padding: 9px 8px !important; }
        @media (max-width: 1440px) { body .rp-table .table_body_text_2 { font-size: 12px !important; } }

        /* Footer: "Showing 1 - 15 of 40 results" + pages */
        #pagination-container { margin-top: auto; padding-top: 14px; display: flex; justify-content: space-between; align-items: center; }
        .rp-showing { font-size: 12px; color: #8A9198; }
        #pagination-controls { display: flex; align-items: center; gap: 6px; }
        #pagination-controls .or-page {
            min-width: 28px; height: 28px; padding: 0 8px; display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid transparent; border-radius: 4px; background: none; color: #8A9198; font-size: 12px; cursor: pointer;
        }
        #pagination-controls .or-page:hover:not(:disabled) { background: #F4F5F6; }
        #pagination-controls .or-page.active { border-color: #D6D8DA; background: #F4F5F6; color: #14191D; }
        #pagination-controls .or-page:disabled { color: #D0D3D6; cursor: default; }
        #pagination-controls .or-dots { color: #8A9198; font-size: 12px; padding: 0 2px; }

        .daterangepicker { border-radius: 8px !important; font-size: 13px; }

        @media (max-width: 1199.98px) { .or-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 767.98px)  { .or-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 479.98px)  { .or-stats { grid-template-columns: 1fr; } }

        /* Payment Method logo (Visa / MasterCard / Amex): bigger, in a small white card like Figma */
        .rp-table td img[alt] {
            width: 30px !important; height: 20px; object-fit: contain; vertical-align: middle;
            margin-right: 6px !important; padding: 2px; background: #fff; border: 1px solid #E1E3E5; border-radius: 3px;
        }
        .rp-table .text_link { color: #14191D; font-weight: 500; text-decoration: none; }
        .rp-table .text_link:hover { color: #47D6B6; }
        .rp-sep { color: #D0D3D6; margin: 0 6px; }

        /* Footer */
        .rp-footer { margin-top: auto; padding-top: 14px; display: flex; justify-content: space-between; align-items: center; }
        #pagination_container .pagination { gap: 6px; margin: 0; }
        #pagination_container .page-link {
            min-width: 28px; height: 28px; padding: 0 8px !important; display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid transparent; border-radius: 4px !important; background: none !important; color: #8A9198 !important; font-size: 12px; box-shadow: none;
        }
        #pagination_container .page-item.active .page-link { border-color: #D6D8DA; background: #F4F5F6 !important; color: #14191D !important; }
        #pagination_container .page-item.disabled .page-link { color: #D0D3D6 !important; }
        #pagination_container .page-link:hover { background: #F4F5F6 !important; }
        .op-chip select { appearance: none; border: 0; outline: 0; padding: 0 14px 0 0; background: var(--chev) right center / 9px no-repeat; font-size: 13px; color: #333F48; cursor: pointer; }
        /* 14 columns: headers may use 2 lines so the whole table fits on a laptop screen */
        .rp-table thead th.table_header_text { white-space: normal !important; line-height: 1.25; vertical-align: middle; }
        .rp-table td small { font-size: 11px; }
        body .rp-table .table_header_text { font-size: 11px !important; padding: 10px 6px !important; }
        body .rp-table .table_body_text_2 { padding: 9px 6px !important; }

                /* Users table */
        .rp-table td { white-space: normal; }
        /* Profile image: 40px round (beats the small payment-logo rule above), alt text hidden if the picture is missing */
        .rp-table td img.us-avatar {
            width: 40px !important; height: 40px !important; padding: 0 !important; margin: 0 !important;
            border-radius: 50% !important; object-fit: cover; background: #EFF0F1; border: 1px solid #E1E3E5 !important;
            font-size: 0; color: transparent; vertical-align: middle;
        }
        .us-name { color: #14191D; text-decoration: none; }
        .us-name:hover { color: #47D6B6; }
        .us-list { display: inline-block; max-width: 260px; line-height: 1.35; }
        .us-muted { color: #8A9198; }
        .rp-table .delete { padding: 0 4px; line-height: 1; }
        .rp-table thead th.table_header_text { white-space: nowrap !important; }
</style>

@section('topic')
    <div>
        <span class="top_topic_text">Users</span>
    </div>
@endsection
@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

{{-- ===== Filters ===== --}}
<div class="op-card op-filters">
    <label class="op-chip" for="user_role">
        User Role |
        <select name="" id="user_role">
            <option value="all">All</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}">{{ $role->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="op-chip" for="user_group">
        User Group |
        <select name="" id="user_group">
            <option value="all">All</option>
            @foreach ($userGroups as $userGroup)
                <option value="{{ $userGroup->id }}">{{ $userGroup->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="op-chip" for="inventory_type">
        Inventory Type |
        <select name="inventory_type" id="inventory_type">
            <option value="all">All</option>
            @foreach($inventoryTypes as $inventoryType)
                <option value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="op-chip" for="status">
        Status |
        <select name="status" id="status">
            <option value="all">All</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </label>

    <button type="button" id="clear_filters" class="rp-clear" title="Clear Filters">
        <i class="fa fa-times"></i> Clear Filters
    </button>
</div>

{{-- ===== Users list ===== --}}
<div class="op-card rp-list or-gap">
    <div class="row g-2 align-items-center rp-toolbar">
        <div class="col-6 col-md-3">
            <span class="rp-count users_count">0 Total System Users</span>
        </div>
        <div class="col-12 col-md-6 order-3 order-md-2">
            <div class="op-search">
                <i class="fa fa-search"></i>
                <input type="text" id="search_input" placeholder="User Search">
            </div>
        </div>
        <div class="col-6 col-md-3 order-2 order-md-3 text-end">
            @can('create users')
                <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="fa fa-plus"></i> Add New User
                </button>
            @endcan
        </div>
    </div>

    {{--
        <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
            <div class="col-auto">
                <span class="font_13_gray">{{ count($users) }} Total System Users</span>
            </div>
            <div class="col-auto ml-auto" style="padding: unset;">
                <div class="row" style="margin: unset;">
                    <div class="col-auto">
                        <button type="button" class="green_button pointer_cursor" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            Add New User
                        </button>
                    </div>
                </div>
            </div>
        </div> --}}

    <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
        <table class="table align-items-center rp-table" id="recent_pending_table" style="min-width: 100%;">
            <thead>
                <tr>
                    <th scope="col" class="table_header_text">Profile Image</th>
                    <th scope="col" class="table_header_text">User Name</th>
                    <th scope="col" class="table_header_text">Email</th>
                    <th scope="col" class="table_header_text">Role</th>
                    <th scope="col" class="table_header_text">User Group</th>
                    <th scope="col" class="table_header_text">Inventory Type</th>
                    <th scope="col" class="table_header_text" style="text-align: center;">Status</th>
                    @if (Gate::check('delete users'))
                    <th scope="col" class="table_header_text" style="text-align: center;">Actions</th>
                    @endif
                </tr>
            </thead>

            <tbody id="users_body">
                <tr>
                    <td colspan="8" class="text-center table_body_text_2 p-3">
                        <span class="spinner-border spinner-border-sm" role="status"></span> Loading...
                    </td>
                </tr>
            </tbody>

            {{-- <tbody id="users_body">
                    @foreach ($users as $u)
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td scope="col" class="table_body_text_2">
                                <img src="{{ $u->profile_pic_url }}" alt="Profile Avatar" class="user-avatar">
                            </td>
                            <td scope="col" class="table_body_text_2">
                                <a href="{{ route('users.edit', $u->id) }}" class="text-decoration-none edit-customer">{{ $u->name }}</a>
                            </td>
                            <td scope="col" class="table_body_text_2">{{ $u->email }}</td>
                            <td scope="col" class="table_body_text_2">
                                <span class="badge bg-secondary" style="font-size: 10px; font-weight: 500;">
                                    {{ $u->role ?? 'N/A' }}
                                </span>
                            </td>
                            <td scope="col" class="table_body_text_2">
                                {{ $u->inventoryTypeDetail->name ?? 'None' }}
                            </td>
                            <td scope="col" class="table_body_text_2">
                                <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $u->id }}" {{ $u->is_active == 1 ? 'checked' : '' }} />
                            </td>
                            <td scope="col" class="table_body_text_2">
                                <button type="button" class="btn btn-sm text-danger delete" title="Delete" value="{{ $u->id }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody> --}}
        </table>
    </div>

    <div class="rp-footer">
        <span class="rp-showing" id="users_showing"></span>
        <div id="pagination_container"></div>
    </div>
</div>

@include('pages.settings.users.create')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const canEditUsers = @json(auth()->user()->can('edit users'));
    // Gray person icon shown when a user's profile picture is missing or broken
    const USER_AVATAR_FALLBACK = "data:image/svg+xml," + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><rect width="40" height="40" fill="#EFF0F1"/><circle cx="20" cy="16" r="7" fill="#C3C7CB"/><path d="M6 36c2-8 8-11 14-11s12 3 14 11z" fill="#C3C7CB"/></svg>');
    const canDeleteUsers = @json(auth()->user()->can('delete users'));

    $(document).ready(function() {
        let currentPage = 1;

        function loadUsers(page = 1) {
            currentPage = page;
            let roleId = $('#user_role').val();
            let userGroupId = $('#user_group').val();
            let inventoryTypeId = $('#inventory_type').val();
            let status = $('#status').val();
            let search = $('#search_input').val();

            $.ajax({
                url: "{{ route('users.api.get_users') }}",
                type: "GET",
                data: {
                    page: page,
                    role_id: roleId,
                    user_group_id: userGroupId,
                    inventory_type_id: inventoryTypeId,
                    status: status,
                    search: search
                },
                beforeSend: function() {
                    $('#users_body').html(`
                        <tr>
                            <td colspan="${canDeleteUsers ? 8 : 7}" class="text-center table_body_text_2 p-3">
                                <span class="spinner-border spinner-border-sm" role="status"></span> Loading...
                            </td>
                        </tr>
                    `);
                },
                success: function(response) {
                    $('.users_count').text(response.total + ' Total System Users');
                    let tbody = $('#users_body');
                    tbody.empty();

                    if (response.data.length === 0) {
                        tbody.append(`<tr><td colspan="${canDeleteUsers ? 8 : 7}" class="text-center table_body_text_2 p-3">No system users found</td></tr>`);
                    } else {
                        $.each(response.data, function(index, item) {
                            let nameHtml = item.name;
                            if (canEditUsers) {
                                nameHtml = `<a href="${item.edit_url}" class="us-name edit-customer">${item.name}</a>`;
                            }

                            let rolesArray = Array.isArray(item.roles) && item.roles.length ? item.roles : [item.role || 'N/A'];
                            let rolesHtml = rolesArray.map(function(roleName) {
                                return $('<div>').text(roleName).html();
                            }).join(', ');

                            let groupsArray = Array.isArray(item.user_groups) && item.user_groups.length ? item.user_groups : [];
                            let groupsHtml = groupsArray.length
                                ? groupsArray.map(function(groupName) {
                                    return $('<div>').text(groupName).html();
                                }).join(', ')
                                : '<span class="us-muted">None</span>';

                            let inventoriesArray = Array.isArray(item.inventory_types) && item.inventory_types.length ? item.inventory_types : [];
                            let inventoriesHtml = inventoriesArray.length
                                ? inventoriesArray.map(function(invName) {
                                    return $('<div>').text(invName).html();
                                }).join(', ')
                                : '<span class="us-muted">None</span>';

                            let tr = `<tr style="border-bottom: 1px solid #DEDEDE;">
                                <td scope="col" class="table_body_text_2">
                                    <img src="${item.profile_pic_url}" alt="Profile Avatar" class="us-avatar" onerror="this.onerror=null;this.src=USER_AVATAR_FALLBACK;">
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    ${nameHtml}
                                </td>
                                <td scope="col" class="table_body_text_2">${item.email}</td>
                                <td scope="col" class="table_body_text_2">
                                    <span class="us-list">${rolesHtml}</span>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    <span class="us-list">${groupsHtml}</span>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    <span class="us-list">${inventoriesHtml}</span>
                                </td>
                                <td scope="col" class="table_body_text_2" style="text-align: center;">
                                    <input type="checkbox" class="togelcheck changeStatus" data-id="${item.id}" ${item.is_active == 1 ? 'checked' : ''} ${canEditUsers ? '' : 'disabled'} />
                                </td>
                                ${canDeleteUsers ? `
                                <td scope="col" class="table_body_text_2" style="text-align: center;">
                                    <button type="button" class="btn btn-sm text-danger delete" title="Delete" value="${item.id}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>` : ''}
                            </tr>`;
                            tbody.append(tr);
                        });
                    }

                    // "Showing 1 - 10 of 34 results" (every page is full except the last one)
                    let shown = response.data.length;
                    let from = response.current_page < response.last_page
                        ? (response.current_page - 1) * shown + 1
                        : response.total - shown + 1;
                    $('#users_showing').text(shown ? `Showing ${from} - ${from + shown - 1} of ${response.total} results` : '');

                    renderPagination(response);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        }

        function renderPagination(response) {
            let container = $('#pagination_container');
            container.empty();

            if (!response.total) return;   // show the page box even when there is only 1 page

            let html = '<ul class="pagination pagination-sm">';

            // Prev button
            if (response.current_page > 1) {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page - 1}">&lsaquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&lsaquo;</a></li>`;
            }

            // Pages
            for (let i = 1; i <= response.last_page; i++) {
                if (i === response.current_page) {
                    html += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
                } else {
                    html += `<li class="page-item"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
                }
            }

            // Next button
            if (response.current_page < response.last_page) {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page + 1}">&rsaquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&rsaquo;</a></li>`;
            }

            html += '</ul>';
            container.append(html);
        }

        // Pagination click event
        $(document).on('click', '#pagination_container .page-link', function(e) {
            e.preventDefault();
            let page = $(this).data('page');
            if (page) {
                loadUsers(page);
            }
        });

        // Filters events
        $('#user_role, #user_group, #inventory_type, #status').on('change', function() {
            loadUsers(1);
        });

        // Search event (with simple debounce)
        let searchTimeout;
        $('#search_input').on('keyup input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                loadUsers(1);
            }, 500);
        });

        // Clear filters
        $('#clear_filters').on('click', function() {
            $('#user_role').val('all');
            $('#user_group').val('all');
            $('#inventory_type').val('all');
            $('#status').val('all');
            $('#search_input').val('');
            loadUsers(1);
        });

        // Initial load
        loadUsers(1);

        // Bind delete action to reload users dynamic count & pagination
        $('body').off('click', '.delete').on('click', '.delete', function() {
            var userRow = $(this);
            var userId = userRow.val();
            var deleteUrl = '{{ route("users.destroy", ":id") }}';

            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#47D6B6',
                cancelButtonColor: '#B3B3B3',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: deleteUrl.replace(':id', userId),
                        type: 'DELETE',
                        dataType: 'json',
                        data: {'_token':'{{ csrf_token() }}'},
                        beforeSend: function() {
                            $(".main-loading").fadeIn();
                        },
                        success: function(response) {
                            $(".main-loading").fadeOut();
                            Swal.fire({
                                icon: response.status,
                                title: response.title,
                                text: response.message
                            });
                            if (response.status == 'success') {
                                userRow.closest('tr').fadeOut(700, function() {
                                    $(this).remove();
                                    loadUsers(currentPage);
                                });
                            }
                        },
                        error: function(xhr) {
                            $(".main-loading").fadeOut();
                            let errorMsg = 'Failed to delete User.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            } else if(xhr.responseText) {
                                try {
                                    let data = JSON.parse(xhr.responseText);
                                    if(data.message) errorMsg = data.message;
                                } catch (e) {}
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMsg
                            });
                        }
                    });
                }
            });
        });
    });

    $('body').on('change', '.changeStatus', function() {
        var userId = $(this).data('id');
        var isChecked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: `{{ url('users/change_status') }}/${userId}`,
            type: 'POST',
            dataType: 'json',
            data: {'is_active': isChecked, '_token': '{{ csrf_token() }}'},
            success: function(response) {
                toastr[response.status](response.message, response.title + '!');
            },
            error: function(xhr) {
                let errorMsg = 'Failed to toggle status.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if(xhr.responseText) {
                    try {
                        let data = JSON.parse(xhr.responseText);
                        if(data.message) errorMsg = data.message;
                    } catch (e) {}
                }
                toastr.error(errorMsg, 'Error!');
            }
        });
    });
</script>

{!! JsValidator::formRequest('App\Http\Requests\UserRequest', '#addUserForm') !!}

@endsection
