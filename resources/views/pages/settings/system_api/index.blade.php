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

    .td-action {
        min-width: 6rem;
        text-align: center;
    }
    .btn-green-generate {
        outline: unset !important;
        padding: 7px;
        color: white;
        background-color: #47d670;
        border: 2px solid #47d670;
        font-weight: 600;
        font-size: .7rem;
        cursor: pointer;
        border-radius: 6px;
    }
    .btn-info-copy {
        outline: unset !important;
        padding: 6px 20px;
        color: white;
        background-color: #47caea;
        border: 2px solid #47caea;
        font-weight: 600;
        cursor: pointer;
        border-radius: 6px;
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
    /* ===== System API  ===== */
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
    .rp-table td { white-space: nowrap; }
    .rp-table tbody tr:hover { background: #FAFBFB; }
    body .rp-table .table_header_text { font-size: 12px !important; padding: 10px 8px !important; }
    body .rp-table .table_body_text_2 { font-size: 13px !important; padding: 9px 8px !important; }
    .ns-key { display: inline-block; padding: 2px 10px; font-size: 11px; color: #5C656D; background: #F4F5F6; border: 1px solid #ECEDEE; border-radius: 12px; white-space: nowrap; }
    .ns-users { display: inline-flex; align-items: center; gap: 5px; color: #8A9198; cursor: pointer; font-size: 12px; }
    .ns-users:hover { color: #14191D; }
    .ns-actions { display: inline-flex; align-items: center; }
    .ns-actions .btn { padding: 0 6px !important; margin: 0 !important; line-height: 1; background: none !important; border: 0 !important; box-shadow: none !important; }
    .ns-actions > * + * { border-left: 1px solid #E1E3E5 !important; }
    body .ns-actions .btn.btn-sm.dummy-x, body .ns-actions .btn.btn-sm.text-white.edit { color: #8A9198 !important; background: none !important; }
    body .ns-actions .btn.btn-sm.dummy-x:hover, body .ns-actions .btn.btn-sm.text-white.edit:hover { color: #14191D !important; background: none !important; }
    body .ns-actions .btn.btn-sm.btn-danger.delete { color: #E5484D !important; }
    .rp-footer { margin-top: auto; padding-top: 14px; }
    .rp-showing { font-size: 12px; color: #8A9198; }
    .ns-token { color: #8A9198; cursor: pointer; }
    .ns-token:hover { color: #14191D; }

    /* ===== Add / Edit System API popups (corner radius unchanged) ===== */
    #addSystemApiModal .modal-dialog, #editSystemApiModal .modal-dialog { max-width: 420px; }
    #addSystemApiModal .modal-header, #editSystemApiModal .modal-header { padding: 14px 20px; border-bottom: 1px solid #ECEDEE; }
    #addSystemApiModal .modal-title, #editSystemApiModal .modal-title { font-size: 18px !important; color: #14191D; }
    #addSystemApiModal .btn-close, #editSystemApiModal .btn-close { font-size: 11px !important; }
    #addSystemApiModal .modal-body, #editSystemApiModal .modal-body { padding: 14px 20px 4px; }
    #addSystemApiModal .modal-body .col-md-12.mb-3, #editSystemApiModal .modal-body .col-md-12.mb-3 { margin-bottom: 12px !important; }
    #addSystemApiModal .form-label, #editSystemApiModal .form-label { margin-bottom: 4px; font-size: 12px !important; color: #333F48; }
    #addSystemApiModal .form-control, #editSystemApiModal .form-control { padding: 5px 10px; font-size: 13px !important; color: #14191D; border: 1px solid #D6D8DA; border-radius: 4px !important; box-shadow: none; }
    #addSystemApiModal input.form-control, #editSystemApiModal input.form-control, #addSystemApiModal select.form-control, #editSystemApiModal select.form-control { height: 30px; }
    #addSystemApiModal textarea.form-control, #editSystemApiModal textarea.form-control { min-height: 64px; }
    #addSystemApiModal .form-control:focus, #editSystemApiModal .form-control:focus { border-color: #47D6B6; }
    #addSystemApiModal .input-group, #editSystemApiModal .input-group { gap: 6px; flex-wrap: nowrap; }
    #addSystemApiModal .btn-green-generate, #editSystemApiModal .btn-green-generate {
        height: 30px; padding: 0 10px !important; font-size: 11px !important; text-transform: uppercase; white-space: nowrap;
        color: #8A9198 !important; background: #F4F5F6 !important; border: 1px solid #D6D8DA !important; border-radius: 4px !important;
    }
    #addSystemApiModal .btn-green-generate:hover, #editSystemApiModal .btn-green-generate:hover { color: #14191D !important; border-color: #B3B3B3 !important; }
    #addSystemApiModal .modal-footer, #editSystemApiModal .modal-footer { padding: 8px 20px 16px; border-top: 0; gap: 8px; justify-content: flex-end !important; }
    #addSystemApiModal .modal-footer > *, #editSystemApiModal .modal-footer > * { margin: 0; }
    #addSystemApiModal .modal-footer .gray_button, #editSystemApiModal .modal-footer .gray_button, #addSystemApiModal .modal-footer .green_button, #editSystemApiModal .modal-footer .green_button { padding: 7px 18px !important; }
</style>

@section('topic')
    <div>
        <span class="top_topic_text">System API</span>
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
            <span class="rp-count">{{ count($systemApis) }} Total System API</span>
        </div>
        <div class="col-12 col-md-6 order-3 order-md-2">
            <div class="op-search">
                <i class="fa fa-search"></i>
                <input type="search" id="system_api_search" placeholder="Search by name, key or description" autocomplete="off">
            </div>
        </div>
        <div class="col-6 col-md-3 order-2 order-md-3 text-end">
            @can('create system api')
                <button type="button" class="green_button text-white" data-bs-toggle="modal" data-bs-target="#addSystemApiModal">
                    <i class="fa fa-plus"></i> Add System API
                </button>
            @endcan
        </div>
    </div>

    <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
        <table class="table align-items-center rp-table" id="system_api_table" style="min-width: 100%;">
            <thead>
                <tr>
                    <th scope="col" class="table_header_text">Name</th>
                    <th scope="col" class="table_header_text">API Key</th>
                    <th scope="col" class="table_header_text text-center">View API Token</th>
                    <th scope="col" class="table_header_text">Description</th>
                    <th scope="col" class="table_header_text text-center" style="width: 110px;">Status</th>
                    @if (Gate::check('edit system api') || Gate::check('delete system api'))
                        <th scope="col" class="table_header_text td-action text-center" style="width: 110px;">Actions</th>
                    @endif
                </tr>
            </thead>

            <tbody id="system_api_table_body">
                @foreach ($systemApis as $systemApi)
                    <tr class="et-row" style="border-bottom: 1px solid #ECEDEE;">
                        <td scope="col" class="table_body_text_2" style="font-weight: 500;">{{ $systemApi->name }}</td>
                        <td scope="col" class="table_body_text_2"><span class="ns-key">{{ $systemApi->api_key }}</span></td>
                        <td scope="col" class="table_body_text_2 text-center">
                            <span class="view_token ns-token" data-token="{{ $systemApi->api_token }}" title="View API Token"><i class="fa-solid fa-key"></i></span>
                        </td>
                        <td scope="col" class="table_body_text_2" title="{{ $systemApi->description }}">{{ \Illuminate\Support\Str::limit($systemApi->description, 60) ?? '-' }}</td>
                        <td scope="col" class="table_body_text_2 text-center">
                            <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $systemApi->id }}" {{ $systemApi->is_active ? 'checked' : '' }} />
                        </td>
                        @if (Gate::check('edit system api') || Gate::check('delete system api'))
                            <td scope="col" class="table_body_text_2 td-action text-center">
                                <span class="ns-actions">
                                    @can('edit system api')
                                        <button type="button" class="btn btn-sm btn-info text-white edit" title="Edit" value="{{ $systemApi->id }}">
                                            <i class="fas fa-pencil-alt"></i>
                                        </button>
                                    @endcan
                                    @can('delete system api')
                                        <button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="{{ $systemApi->id }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    @endcan
                                </span>
                            </td>
                        @endif
                    </tr>
                @endforeach
                <tr id="system_api_no_match" style="display: none;">
                    <td colspan="6" class="table_body_text_2 text-center p-3">No system API found</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="rp-footer">
        <span class="rp-showing" id="system_api_showing">Showing {{ count($systemApis) ? 1 : 0 }} - {{ count($systemApis) }} of {{ count($systemApis) }} results</span>
    </div>
</div>

@include('pages.settings.system_api.create')
@include('pages.settings.system_api.edit')
@include('pages.settings.system_api.view_api_token')

<script>
    // Search: filters the rows on this page
    $('#system_api_search').on('input', function () {
        const term = $(this).val().toLowerCase().trim();
        const rows = $('#system_api_table_body .et-row');
        let shown = 0;
        rows.each(function () {
            const match = !term || $(this).text().toLowerCase().indexOf(term) !== -1;
            $(this).toggle(match);
            if (match) shown++;
        });
        $('#system_api_no_match').toggle(rows.length > 0 && shown === 0);
        $('#system_api_showing').text(term
            ? 'Showing ' + shown + ' of ' + rows.length + ' results'
            : 'Showing ' + (rows.length ? 1 : 0) + ' - ' + rows.length + ' of ' + rows.length + ' results');
    });

    $('body').on('change', '.changeStatus', function(){
        console.log('change');

        var systemApiId = $(this).data('id');
        var isChecked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: `{{ url('system_api/change_status') }}/${systemApiId}`,
            type: 'POST',
            dataType: 'json',
            data: {'is_active': isChecked, '_token': '{{ csrf_token() }}'},
            success: function(response) {
                console.log(response);

                toastr[response.status](response.message, response.title + '!');
            },
            error: function(xhr) {
                let errorMsg = 'Failed to update status.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg, 'Error!');
            }
        });
    });

    $('body').on('click', '.edit', function(){
        var templateId = $(this).val();
        var editUrl = '{{ route("system_api.edit", ":id") }}';

        $.ajax({
            url: editUrl.replace(':id', templateId),
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $(".main-loading").fadeIn();
            },
            success: function(response) {
                console.log(response);

                $(".main-loading").fadeOut();
                if(response.status == 'success'){
                    var formUrl = '{{ route("system_api.update", ":id") }}';
                    $('#editSystemApiForm').attr('action', formUrl.replace(':id', templateId));
                    $('#edit_name').val(response.data.name);
                    $('#edit_api_key').val(response.data.api_key);
                    $('#edit_api_token').val(response.data.api_token);
                    $('#edit_description').val(response.data.description);
                    $('#editSystemApiModal').modal('show');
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
                let errorMsg = 'Failed to fetch details.';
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

    $('body').on('click', '.delete', function(){
        var row = $(this);
        var templateId = row.val();
        var deleteUrl = '{{ route("system_api.delete", ":id") }}';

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
                    url: deleteUrl.replace(':id', templateId),
                    type: 'GET',
                    dataType: 'json',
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
                            row.closest('tr').fadeOut(700, function() { $(this).remove(); });
                        }
                    },
                    error: function(xhr) {
                        $(".main-loading").fadeOut();
                        let errorMsg = 'Failed to delete template.';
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
            }
        });
    });


    $('body').on('click', '.view_token', function () {
        var apiToken = $(this).data('token');
        $('#view_api_token').val(apiToken);
        $('#viewAPITokenModal').modal('show');
    });

    $('.generate-api-token').click(function(){
        var targetInput = $(this).data('for');
        $('#'+targetInput).val(generateApiToken());
    });

    $('#copy_api_token').click(function(){
        var targetApiToken = $('#view_api_token').val();
        navigator.clipboard.writeText(targetApiToken).then(function() {
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'API token has been copied to clipboard.',
                timer: 1500,
                showConfirmButton: false
            });
        }, function(err) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'API token has not been copied to clipboard.',
                timer: 1500,
                showConfirmButton: false
            });
        });
    });

    function generateApiToken(length = 40) {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let token = '';
        for (let i = 0; i < length; i++) {
            token += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return token;
    }
</script>

{!! JsValidator::formRequest('App\Http\Requests\SystemApiRequest', '#addSystemApiForm') !!}
{!! JsValidator::formRequest('App\Http\Requests\SystemApiRequest', '#editSystemApiForm') !!}

@endsection
