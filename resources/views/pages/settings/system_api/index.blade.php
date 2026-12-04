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
        font-weight: 700;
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
        font-weight: 700;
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
        border-radius: unset !important;
        padding: 4px 10px !important;
    }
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

<div class="col-lg-12" style="">
    <div class="card main_filter_card" style="padding: 10px;" >
        <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
            <div class="col-auto">
                <span class="font_13_gray">{{ count($systemApis) }} Total System API</span>
            </div>
            <div class="col-auto ml-auto" style="padding: unset;">
                <div class="row" style="margin: unset;">
                    <div class="col-auto">
                        @can('create system api')
                            <button type="button" class="green_button text-white" data-bs-toggle="modal" data-bs-target="#addSystemApiModal">
                                Add System API
                            </button>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center" id="system_api_table" style="min-width: 100%;">
                <thead style="background-color: #717070;">
                    <th scope="col" class="table_header_text">Name</th>
                    <th scope="col" class="table_header_text">Api Key</th>
                    <th scope="col" class="table_header_text">Api Token</th>
                    <th scope="col" class="table_header_text">Description</th>
                    <th scope="col" class="table_header_text">Status</th>
                    @if (Gate::check('edit system api') || Gate::check('delete system api'))
                        <th scope="col" class="table_header_text td-action">Action</th>
                    @endif
                </thead>

                <tbody id="system_api_table_body">
                    @foreach ($systemApis as $systemApi)
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td scope="col" class="table_body_text_2" style="font-weight: 500;">{{ $systemApi->name }}</td>
                            <td scope="col" class="table_body_text_2"><code>{{ $systemApi->api_key }}</code></td>
                            <td scope="col" class="table_body_text_2">
                                <span class="view_token" data-token="{{ $systemApi->api_token }}"><i class="fa fa-file-code-o" style="color:#3a82ad;cursor:pointer"></i><span  class="mx-1" style="color:#3a82ad;cursor:pointer">view</span></span>
                            </td>
                            <td scope="col" class="table_body_text_2" title="{{ $systemApi->description }}">{{ \Illuminate\Support\Str::limit($systemApi->description, 40) ?? '-' }}</td>
                            <td scope="col" class="table_body_text_2">
                                <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $systemApi->id }}" {{ $systemApi->is_active ? 'checked' : '' }} />
                            </td>
                            @if (Gate::check('edit system api') || Gate::check('delete system api'))
                                <td scope="col" class="table_body_text_2 td-action">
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
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('pages.settings.system_api.create')
@include('pages.settings.system_api.edit')
@include('pages.settings.system_api.view_api_token')

<script>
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
