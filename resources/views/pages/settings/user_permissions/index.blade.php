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
.btn.btn-sm.btn-info.edit {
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
    .pagination-sm {
        gap: 5px;
    }
    .page-item.active .page-link {
        z-index: 3;
        color: #999 !important;
        background-color: #eeeeee !important;
        border: .5px solid #ababab;
    }
    .pagination-sm .page-item:first-child .page-link {
        border-top-left-radius: unset;
        border-bottom-left-radius: unset;
    }
    .pagination-sm .page-item:last-child .page-link {
        border-top-right-radius: unset;
        border-bottom-right-radius: unset;
    }
    .page-link {
        padding: 3px 10px !important;
        color: #999 !important;
        background-color: #ffffff !important;
    }
    /* ===== User Permissions  ===== */
    .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
    .rp-list { display: flex; flex-direction: column; min-height: calc(100vh - 150px); }
    .rp-toolbar { padding-bottom: 10px; border-bottom: 1px solid #ECEDEE; }
    .rp-count { font-size: 13px; color: #5C656D; }
    .op-search { position: relative; width: 100%; max-width: 320px; margin: 0 auto; }
    .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 14px; }
    .op-search input { width: 100%; padding: 6px 6px 6px 22px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 13px; color: #14191D; }
    .op-search input:focus { border-bottom-color: #47D6B6; }
    .rp-table { margin: 0; }
    .rp-table thead th { white-space: nowrap; vertical-align: middle; }
    .rp-table tbody tr:hover { background: #FAFBFB; }
    body .rp-table .table_header_text { font-size: 12px !important; padding: 10px 8px !important; }
    body .rp-table .table_body_text_2 { font-size: 13px !important; padding: 9px 8px !important; }
    /* Actions: gray pencil | red bin */
    .ug-actions { display: inline-flex; align-items: center; }
    .ug-actions .btn { padding: 0 6px !important; line-height: 1; background: none !important; border: 0 !important; box-shadow: none !important; }
    .ug-actions .edit { color: #8A9198 !important; }
    .ug-actions .edit:hover { color: #14191D !important; }
    .ug-actions .delete { color: #E5484D !important; }
    .ug-actions .edit + .delete { border-left: 1px solid #E1E3E5 !important; }
    .rp-footer { margin-top: auto; padding-top: 14px; }
    .rp-showing { font-size: 12px; color: #8A9198; }
    #pagination_container .pagination { gap: 6px; margin: 0; }
    #pagination_container .page-link {
        min-width: 28px; height: 28px; padding: 0 8px !important; display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid transparent !important; border-radius: 4px !important; background: none !important; color: #8A9198 !important; font-size: 12px; box-shadow: none;
    }
    #pagination_container .page-item.active .page-link { border-color: #D6D8DA !important; background: #F4F5F6 !important; color: #14191D !important; }
    #pagination_container .page-item.disabled .page-link { color: #D0D3D6 !important; }
    #pagination_container .page-link:hover { background: #F4F5F6 !important; }
    .rp-footer { display: flex; align-items: center; justify-content: space-between; }
</style>

@section('topic')
    <div>
        <span class="top_topic_text">User Permissions</span>
    </div>
@endsection
@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

<div class="op-card rp-list">
    <div class="row g-2 align-items-center rp-toolbar">
        <div class="col-6 col-md-3">
            <span class="rp-count permission_count">0 Total User Permissions</span>
        </div>
        <div class="col-12 col-md-6 order-3 order-md-2">
            <div class="op-search">
                <i class="fa fa-search"></i>
                <input type="text" id="search_input" placeholder="Permission Search">
            </div>
        </div>
        <div class="col-6 col-md-3 order-2 order-md-3 text-end">
            @can('create user permissions')
                <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addPermissionModal">
                    <i class="fa fa-plus"></i> Add User Permission
                </button>
            @endcan
        </div>
    </div>

    <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
        <table class="table align-items-center rp-table" id="recent_pending_table" style="min-width: 100%;">
            <thead>
                <tr>
                    <th scope="col" class="table_header_text" style="width: 25%;">Permission</th>
                    <th scope="col" class="table_header_text">Guard Name</th>
                    <th scope="col" class="table_header_text" style="width: 110px; text-align: center;">Status</th>
                    @if (Gate::check('edit user permissions') || Gate::check('delete user permissions'))
                    <th scope="col" class="table_header_text" style="width: 110px; text-align: center;">Actions</th>
                    @endif
                </tr>
            </thead>

            <tbody id="permissions_body">
                <tr>
                    <td colspan="4" class="text-center table_body_text_2 p-3">
                        <span class="spinner-border spinner-border-sm" role="status"></span> Loading...
                    </td>
                </tr>
            </tbody>

            {{-- <tbody id="permissions_body">
                    @foreach ($permissions as $permission)
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td scope="col" class="table_body_text_2">{{ $permission->name }}</td>
                            <td scope="col" class="table_body_text_2">{{ $permission->guard_name }}</td>
                            <td scope="col" class="table_body_text_2">
                                <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $permission->id }}" {{ $permission->is_active == 1 ? 'checked' : '' }} />
                            </td>
                            @if (Gate::check('edit user permissions') || Gate::check('delete user permissions'))
                            <td scope="col" class="table_body_text_2">
                                @can('edit user permissions')
                                <button type="button" class="btn btn-sm btn-info edit" title="Edit" value="{{ $permission->id }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                @endcan
                                @can('delete user permissions')
                                <button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="{{ $permission->id }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                @endcan
                            </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody> --}}
        </table>
    </div>

    <div class="rp-footer">
        <span class="rp-showing" id="permissions_showing"></span>
        <div id="pagination_container"></div>
    </div>
    {{-- <div class="col-12 text-center">
                {{ $permissions->links('includes.pagination') }}
            </div> --}}
</div>

@include('pages.settings.user_permissions.create')
@include('pages.settings.user_permissions.edit')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const canEditUserPermissions = @json(auth()->user()->can('edit user permissions'));
    const canDeleteUserPermissions = @json(auth()->user()->can('delete user permissions'));

    $(document).ready(function() {
        let currentPage = 1;

        function loadPermissions(page = 1) {
            currentPage = page;
            let search = $('#search_input').val();

            $.ajax({
                url: "{{ route('user_permissions.api.get_permissions') }}",
                type: "GET",
                data: {
                    page: page,
                    search: search
                },
                beforeSend: function() {
                    $('#permissions_body').html(`
                        <tr>
                            <td colspan="${(canEditUserPermissions || canDeleteUserPermissions) ? 4 : 3}" class="text-center table_body_text_2 p-3">
                                <span class="spinner-border spinner-border-sm" role="status"></span> Loading...
                            </td>
                        </tr>
                    `);
                },
                success: function(response) {
                    $('.permission_count').text(response.total + ' Total User Permissions');
                    let tbody = $('#permissions_body');
                    tbody.empty();

                    if (response.data.length === 0) {
                        tbody.append(`<tr><td colspan="${(canEditUserPermissions || canDeleteUserPermissions) ? 4 : 3}" class="text-center table_body_text_2 p-3">No user permissions found</td></tr>`);
                    } else {
                        $.each(response.data, function(index, item) {
                            let tr = `<tr style="border-bottom: 1px solid #DEDEDE;">
                                <td scope="col" class="table_body_text_2">${item.name}</td>
                                <td scope="col" class="table_body_text_2">${item.guard_name}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: center;">
                                    <input type="checkbox" class="togelcheck changeStatus" data-id="${item.id}" ${item.is_active == 1 ? 'checked' : ''} ${canEditUserPermissions ? '' : 'disabled'} />
                                </td>`;

                            if (canEditUserPermissions || canDeleteUserPermissions) {
                                tr += `<td scope="col" class="table_body_text_2" style="text-align: center;"><span class="ug-actions">`;
                                if (canEditUserPermissions) {
                                    tr += `<button type="button" class="btn btn-sm btn-info edit" title="Edit" value="${item.id}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>`;
                                }
                                if (canDeleteUserPermissions) {
                                    tr += `<button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="${item.id}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>`;
                                }
                                tr += `</span></td>`;
                            }

                            tr += `</tr>`;
                            tbody.append(tr);
                        });
                    }

                    // "Showing 1 - 10 of 34 results" (every page is full except the last one)
                    let shown = response.data.length;
                    let from = response.current_page < response.last_page
                        ? (response.current_page - 1) * shown + 1
                        : response.total - shown + 1;
                    $('#permissions_showing').text(shown ? `Showing ${from} - ${from + shown - 1} of ${response.total} results` : '');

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
                loadPermissions(page);
            }
        });

        // Search event (with simple debounce)
        let searchTimeout;
        $('#search_input').on('keyup input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                loadPermissions(1);
            }, 500);
        });

        // Initial load
        loadPermissions(1);

        // Bind toggle status
        $('body').off('change', '.changeStatus').on('change', '.changeStatus', function() {
            var permissionId = $(this).data('id');
            var isChecked = $(this).is(':checked') ? 1 : 0;

            $.ajax({
                url: `{{ url('user_permissions/change_status') }}/${permissionId}`,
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

        // Bind edit action
        $('body').off('click', '.edit').on('click', '.edit', function() {
            var permissionId = $(this).val();
            var editUrl = '{{ route("user_permissions.edit", ":id") }}';

            $.ajax({
                url: editUrl.replace(':id', permissionId),
                type: 'GET',
                dataType: 'json',
                beforeSend: function() {
                    $(".main-loading").fadeIn();
                },
                success: function(response) {
                    $(".main-loading").fadeOut();
                    if(response.status == 'success'){
                        var formUrl = '{{ route("user_permissions.update", ":id") }}';
                        $('#editPermissionForm').attr('action', formUrl.replace(':id', permissionId));
                        $('#edit_permission_name').val(response.data.name);
                        $('#editPermissionModal').modal('show');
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
                    let errorMsg = 'Failed to fetch User Permission.';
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
        });

        // Bind delete action
        $('body').off('click', '.delete').on('click', '.delete', function() {
            var permissionRow = $(this);
            var permissionId = permissionRow.val();
            var deleteUrl = '{{ route("user_permissions.destroy", ":id") }}';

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
                        url: deleteUrl.replace(':id', permissionId),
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
                            if(response.status == 'success'){
                                permissionRow.closest('tr').fadeOut(700, function() {
                                    $(this).remove();
                                    loadPermissions(currentPage);
                                });
                            }
                        },
                        error: function(xhr) {
                            $(".main-loading").fadeOut();
                            let errorMsg = 'Failed to delete User Permission.';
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
</script>

{!! JsValidator::formRequest('App\Http\Requests\PermissionRequest', '#addPermissionForm') !!}
{!! JsValidator::formRequest('App\Http\Requests\PermissionRequest', '#editPermissionForm') !!}

@endsection
