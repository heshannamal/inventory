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

    /* ===== User Groups  ===== */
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
</style>

@section('topic')
    <div>
        <span class="top_topic_text">User Groups</span>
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
            <span class="rp-count">{{ count($userGroups) }} Total User Groups</span>
        </div>
        <div class="col-12 col-md-6 order-3 order-md-2">
            <div class="op-search">
                <i class="fa fa-search"></i>
                <input type="text" id="group_search" placeholder="Group Search">
            </div>
        </div>
        <div class="col-6 col-md-3 order-2 order-md-3 text-end">
            @can('create user groups')
                <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addGroupModal">
                    <i class="fa fa-plus"></i> Add User Group
                </button>
            @endcan
        </div>
    </div>

    <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
        <table class="table align-items-center rp-table" id="recent_pending_table" style="min-width: 100%;">
            <thead>
                <tr>
                    <th scope="col" class="table_header_text" style="width: 25%;">User Group</th>
                    <th scope="col" class="table_header_text">Description</th>
                    <th scope="col" class="table_header_text" style="width: 110px; text-align: center;">Status</th>
                    @if (Gate::check('edit user groups') || Gate::check('delete user groups'))
                    <th scope="col" class="table_header_text" style="width: 110px; text-align: center;">Actions</th>
                    @endif
                </tr>
            </thead>

            <tbody id="groups_body">
                @foreach ($userGroups as $group)
                    <tr class="ug-row" style="border-bottom: 1px solid #ECEDEE;">
                        <td scope="col" class="table_body_text_2">{{ $group->name }}</td>
                        <td scope="col" class="table_body_text_2">{{ $group->description }}</td>
                        <td scope="col" class="table_body_text_2" style="text-align: center;">
                            <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $group->id }}" {{ $group->is_active == 1 ? 'checked' : '' }} />
                        </td>
                        @if (Gate::check('edit user groups') || Gate::check('delete user groups'))
                        <td scope="col" class="table_body_text_2" style="text-align: center;">
                            <span class="ug-actions">
                                @can('edit user groups')
                                <button type="button" class="btn btn-sm btn-info edit" title="Edit" value="{{ $group->id }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                @endcan
                                @can('delete user groups')
                                <button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="{{ $group->id }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                @endcan
                            </span>
                        </td>
                        @endif
                    </tr>
                @endforeach
                <tr id="groups_no_match" style="display: none;">
                    <td colspan="4" class="table_body_text_2 text-center p-3">No user groups found</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="rp-footer">
        <span class="rp-showing" id="groups_showing">Showing {{ count($userGroups) ? 1 : 0 }} - {{ count($userGroups) }} of {{ count($userGroups) }} results</span>
    </div>
</div>

@include('pages.settings.user_groups.create')
@include('pages.settings.user_groups.edit')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Group Search: filters the rows on this page (by name or description)
    $('#group_search').on('input', function () {
        const term = $(this).val().toLowerCase().trim();
        const rows = $('#groups_body .ug-row');
        let shown = 0;
        rows.each(function () {
            const match = !term || $(this).text().toLowerCase().indexOf(term) !== -1;
            $(this).toggle(match);
            if (match) shown++;
        });
        $('#groups_no_match').toggle(rows.length > 0 && shown === 0);
        $('#groups_showing').text(term
            ? 'Showing ' + shown + ' of ' + rows.length + ' results'
            : 'Showing ' + (rows.length ? 1 : 0) + ' - ' + rows.length + ' of ' + rows.length + ' results');
    });

    $('body').on('change', '.changeStatus', function(){
        var groupId = $(this).data('id');
        var isChecked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: `{{ url('user_groups/change_status') }}/${groupId}`,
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

    $('body').on('click', '.edit', function(){
        var groupId = $(this).val();
        var editUrl = '{{ route("user_groups.edit", ":id") }}';

        $.ajax({
            url: editUrl.replace(':id', groupId),
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $(".main-loading").fadeIn();
            },
            success: function(response) {
                $(".main-loading").fadeOut();
                if(response.status == 'success'){
                    var formUrl = '{{ route("user_groups.update", ":id") }}';
                    $('#editGroupForm').attr('action', formUrl.replace(':id', groupId));
                    $('#edit_group_name').val(response.data.name);
                    $('#edit_group_description').val(response.data.description);
                    $('#editGroupModal').modal('show');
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
                let errorMsg = 'Failed to fetch User Group.';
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

    $('body').on('click', '.delete', function(){
        var groupRow = $(this);
        var groupId = groupRow.val();
        var deleteUrl = '{{ route("user_groups.destroy", ":id") }}';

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
                    url: deleteUrl.replace(':id', groupId),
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
                            groupRow.closest('tr').fadeOut(700, function() { $(this).remove(); });
                        }
                    },
                    error: function(xhr) {
                        $(".main-loading").fadeOut();
                        let errorMsg = 'Failed to delete User Group.';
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
</script>

{!! JsValidator::formRequest('App\Http\Requests\UserGroupRequest', '#addGroupForm') !!}
{!! JsValidator::formRequest('App\Http\Requests\UserGroupRequest', '#editGroupForm') !!}

@endsection
