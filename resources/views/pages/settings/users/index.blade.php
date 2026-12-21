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

</style>

@section('topic')
    <div>
        <span class="top_topic_text">Manage Users</span>
    </div>
@endsection
@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

<div class="col-lg-12">
    <div class="card main_filter_card" style="padding: 10px;">
        <div class="row" style="margin: unset">
            <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text col-sm-5 p-0 text-end">User Role | </span>
                    <select class="filter_text col-sm-7 p-0" name="" id="user_role" style="border: none; outline: none; background: transparent;">
                        <option class="filter_text" value="all">All</option>
                        @foreach ($roles as $role)
                            <option class="filter_text" value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text col-sm-5 p-0 text-end">User Group | </span>
                    <select class="filter_text col-sm-7 p-0" name="" id="user_group" style="border: none; outline: none; background: transparent;">
                        <option class="filter_text" value="all">All</option>
                        @foreach ($userGroups as $userGroup)
                            <option class="filter_text" value="{{ $userGroup->id }}">{{ $userGroup->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text col-sm-5 p-0 text-end">Inventory Type | </span>
                    <select class="filter_text col-sm-7 p-0" name="inventory_type" id="inventory_type" style="border: none; outline: none; background: transparent;">
                        <option class="filter_text" value="all">All</option>
                        @foreach($inventoryTypes as $inventoryType)
                            <option class="filter_text" value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text col-sm-5 p-0 text-end">Status | </span>
                    <select class="filter_text col-sm-7 p-0" name="status" id="status" style="border: none; outline: none; background: transparent;">
                        <option class="filter_text" value="all">All</option>
                        <option class="filter_text" value="1">Active</option>
                        <option class="filter_text" value="0">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-12 justify-content-end mb-1 mt-1 d-flex align-items-center padding_5px_lr" style="cursor: pointer;" id="clear_filters">
                <div class="filter_card" style="display: flex; align-items: center; gap: 6px; height: 25px;">
                    <span class="filter_text pointer_cursor">X Clear filters</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-12" style="margin-top: 10px;">
    <div class="card main_filter_card" style="padding: 10px;" >
        <div class="row" style="display: flex; align-items: center; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
            @can('create users')
                <div class="col-md-12 col-sm-12 d-block d-md-none mb-3">
                    <div class="d-flex align-items-center justify-content-end">
                        <button type="button" class="green_button w-100" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            Add New User
                        </button>
                    </div>
                </div>
            @endcan
            <div class="col-md-3 col-sm-12 d-none d-md-block">
                <span class="font_13_gray users_count">0 Total System Users</span>
            </div>
            <div class="col-md-6 col-sm-12 d-flex align-items-center">
                <div class="search-container" style="position: relative; width: 100%;">
                    <i class="fa fa-search"
                        style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                    </i>
                    <input type="text" id="search_input" class="form-control" placeholder="Search users..."
                        style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                </div>
            </div>
            <div class="col-md-3 col-sm-12 d-block d-md-none mt-2">
                <span class="font_13_gray users_count">0 Total System Users</span>
            </div>
            @can('create users')
                <div class="col-md-3 col-sm-8 d-none d-md-block">
                    <div class="d-flex align-items-center justify-content-end">
                        <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            Add New User
                        </button>
                    </div>
                </div>
            @endcan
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

        <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                <thead style="background-color: #717070;">
                    <th scope="col" class="table_header_text">Avatar</th>
                    <th scope="col" class="table_header_text">Name</th>
                    <th scope="col" class="table_header_text">Email</th>
                    <th scope="col" class="table_header_text">Role</th>
                    <th scope="col" class="table_header_text">User Group</th>
                    <th scope="col" class="table_header_text">Inventory Type</th>
                    <th scope="col" class="table_header_text">Status</th>
                    @if (Gate::check('delete users'))
                    <th scope="col" class="table_header_text">Action</th>
                    @endif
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
        <div id="pagination_container" style="display: flex; justify-content: flex-end; margin-top: 15px; padding-right: 13px;">
        </div>
    </div>
</div>

@include('pages.settings.users.create')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const canEditUsers = @json(auth()->user()->can('edit users'));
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
                                nameHtml = `<a href="${item.edit_url}" class="text-decoration-none edit-customer">${item.name}</a>`;
                            }

                            let rolesArray = Array.isArray(item.roles) && item.roles.length ? item.roles : [item.role || 'N/A'];
                            let rolesHtml = rolesArray.map(function(roleName) {
                                return `<span class="badge bg-secondary" style="font-size: 10px; font-weight: 500;">${$('<div>').text(roleName).html()}</span>`;
                            }).join(' ');

                            let groupsArray = Array.isArray(item.user_groups) && item.user_groups.length ? item.user_groups : [];
                            let groupsHtml = groupsArray.length
                                ? groupsArray.map(function(groupName) {
                                    return `<span class="badge bg-info text-dark" style="font-size: 10px; font-weight: 500;">${$('<div>').text(groupName).html()}</span>`;
                                }).join(' ')
                                : '<span class="text-muted" style="font-size: 11px;">None</span>';

                            let inventoriesArray = Array.isArray(item.inventory_types) && item.inventory_types.length ? item.inventory_types : [];
                            let inventoriesHtml = inventoriesArray.length
                                ? inventoriesArray.map(function(invName) {
                                    return `<span class="badge bg-light text-dark border" style="font-size: 10px; font-weight: 500;">${$('<div>').text(invName).html()}</span>`;
                                }).join(' ')
                                : '<span class="text-muted" style="font-size: 11px;">None</span>';

                            let tr = `<tr style="border-bottom: 1px solid #DEDEDE;">
                                <td scope="col" class="table_body_text_2">
                                    <img src="${item.profile_pic_url}" alt="Profile Avatar" class="user-avatar">
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    ${nameHtml}
                                </td>
                                <td scope="col" class="table_body_text_2">${item.email}</td>
                                <td scope="col" class="table_body_text_2">
                                    <div class="d-flex flex-wrap gap-1">${rolesHtml}</div>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    <div class="d-flex flex-wrap gap-1">${groupsHtml}</div>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    <div class="d-flex flex-wrap gap-1">${inventoriesHtml}</div>
                                </td>
                                <td scope="col" class="table_body_text_2">
                                    <input type="checkbox" class="togelcheck changeStatus" data-id="${item.id}" ${item.is_active == 1 ? 'checked' : ''} ${canEditUsers ? '' : 'disabled'} />
                                </td>
                                ${canDeleteUsers ? `
                                <td scope="col" class="table_body_text_2">
                                    <button type="button" class="btn btn-sm text-danger delete" title="Delete" value="${item.id}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>` : ''}
                            </tr>`;
                            tbody.append(tr);
                        });
                    }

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

            if (response.last_page <= 1) return;

            let html = '<ul class="pagination pagination-sm">';

            // Prev button
            if (response.current_page > 1) {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page - 1}">&laquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>`;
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
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page + 1}">&raquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&raquo;</a></li>`;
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
