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
        border-radius: unset !important;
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

<div class="col-lg-12" style="">
    <div class="card main_filter_card" style="padding: 10px;" >
        <div class="row" style="display: flex; align-items: center; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
            @can('create user permissions')
                <div class="col-md-3 col-sm-8 d-block d-md-none mb-3">
                    <div class="d-flex align-items-center justify-content-end">
                        <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addPermissionModal">
                            Add User Permission
                        </button>
                    </div>
                </div>
            @endcan
            <div class="col-md-3 col-sm-12 d-none d-md-block">
                <span class="font_13_gray permission_count">0 Total Permissions</span>
            </div>
            <div class="col-md-6 col-sm-12 d-flex align-items-center">
                <div class="search-container" style="position: relative; width: 100%;">
                    <i class="fa fa-search"
                        style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                    </i>
                    <input type="text" id="search_input" class="form-control" placeholder="Search permissions..."
                        style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                </div>
            </div>
            <div class="col-md-3 col-sm-12 d-block d-md-none mt-2">
                <span class="font_13_gray permission_count">0 Total Permissions</span>
            </div>
            @can('create user permissions')
                <div class="col-md-3 col-sm-8 d-none d-md-block">
                    <div class="d-flex align-items-center justify-content-end">
                        <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addPermissionModal">
                            Add User Permission
                        </button>
                    </div>
                </div>
            @endcan
        </div>

        <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                <thead style="background-color: #717070;">
                    <th scope="col" class="table_header_text">Name</th>
                    <th scope="col" class="table_header_text">Guard Name</th>
                    <th scope="col" class="table_header_text">Status</th>
                    @if (Gate::check('edit user permissions') || Gate::check('delete user permissions'))
                    <th scope="col" class="table_header_text">Action</th>
                    @endif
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
        <div id="pagination_container" style="display: flex; justify-content: flex-end; margin-top: 15px; padding-right: 13px;"></div>
        {{-- <div class="col-12 text-center">
                {{ $permissions->links('includes.pagination') }}
            </div> --}}
    </div>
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
                    $('.permission_count').text(response.total + ' Total Permissions');
                    let tbody = $('#permissions_body');
                    tbody.empty();

                    if (response.data.length === 0) {
                        tbody.append(`<tr><td colspan="${(canEditUserPermissions || canDeleteUserPermissions) ? 4 : 3}" class="text-center table_body_text_2 p-3">No user permissions found</td></tr>`);
                    } else {
                        $.each(response.data, function(index, item) {
                            let tr = `<tr style="border-bottom: 1px solid #DEDEDE;">
                                <td scope="col" class="table_body_text_2">${item.name}</td>
                                <td scope="col" class="table_body_text_2">${item.guard_name}</td>
                                <td scope="col" class="table_body_text_2">
                                    <input type="checkbox" class="togelcheck changeStatus" data-id="${item.id}" ${item.is_active == 1 ? 'checked' : ''} ${canEditUserPermissions ? '' : 'disabled'} />
                                </td>`;

                            if (canEditUserPermissions || canDeleteUserPermissions) {
                                tr += `<td scope="col" class="table_body_text_2">`;
                                if (canEditUserPermissions) {
                                    tr += `<button type="button" class="btn btn-sm btn-info edit" title="Edit" value="${item.id}" style="margin-right: 5px;">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>`;
                                }
                                if (canDeleteUserPermissions) {
                                    tr += `<button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="${item.id}">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>`;
                                }
                                tr += `</td>`;
                            }

                            tr += `</tr>`;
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
