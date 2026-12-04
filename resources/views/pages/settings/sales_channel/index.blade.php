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
    .table_body_text {
        border: unset !important;
        vertical-align: middle;
    }
    .td-action {
        min-width: 8rem;
        text-align: center;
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
    .manage_sub_product {
        color: #198754 !important;
        background-color: transparent;
        padding: 2px 6px;
        font-size: 12px;
    }
    .manage_sub_product:hover {
        color: #88e0b7 !important;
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
        <span class="top_topic_text">Sales Channels</span>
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
                {{-- <span class="font_13_gray">931 Total Customers</span> --}}
            </div>
            <div class="col-auto ml-auto" style="padding: unset;">
                <div class="row" style="margin: unset;">
                    @can('create sales channel')
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary add_btn" data-bs-toggle="modal" data-bs-target="#addSalesChannelModal">
                            Add Sales Channel
                        </button>
                    </div>
                    @endcan
                </div>
            </div>

        </div>

        <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                <thead style="background-color: #717070;">
                    <th scope="col" class="table_header_text">Name</th>
                    <th scope="col" class="table_header_text">Description</th>
                    <th scope="col" class="table_header_text">Status</th>
                    @if (Gate::check('edit sales channel') || Gate::check('delete sales channel') || Gate::check('manage sales channel sub product'))
                    <th scope="col" class="table_header_text td-action">Action</th>
                    @endif
                </thead>

                <tbody id="pending_orders">
                    @foreach ($salesChannels as $salesChannel)
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td scope="col" class="table_body_text_2">{{ $salesChannel->name }}</td>
                            <td scope="col" class="table_body_text_2">{{ $salesChannel->description }}</td>
                            <td scope="col" class="table_body_text_2">
                                <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $salesChannel->id }}"{{ $salesChannel->is_active == 1 ? 'checked' : '' }} />
                            </td>
                            @if (Gate::check('edit sales channel') || Gate::check('delete sales channel') || Gate::check('manage sales channel sub product'))
                            <td scope="col" class="table_body_text_2 td-action">
                                @can('manage sales channel sub product')
                                <a href="{{ route('sales_channel.sub_products.index', $salesChannel->id) }}" class="btn btn-sm btn-success manage_sub_product" title="Manage Sub Products">
                                    <i class="fas fa-box"></i>
                                </a>
                                @endcan
                                @can('edit sales channel')
                                <button type="button" class="btn btn-sm btn-info edit" title="Edit" value="{{ $salesChannel->id }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                @endcan
                                @can('delete sales channel')
                                <button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="{{ $salesChannel->id }}">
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

@include('pages.settings.sales_channel.create')
@include('pages.settings.sales_channel.edit')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>
    $('body').on('change', '.changeStatus', function(){
        var channelId = $(this).data('id');
        var isChecked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: `{{ url('sales_channel/change_status') }}/${channelId}`,
            type: 'POST',
            dataType: 'json',
            data: {'is_active': isChecked, '_token': '{{ csrf_token() }}'},
            success: function(response) {
                toastr[response.status](response.message, response.title + '!');
            },
            error: function(xhr) {
                let errorMsg = 'Failed to update Sales Channel status.';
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
        var channelId = $(this).val();
        var editUrl = '{{ route("sales_channel.edit", ":id") }}';

        $.ajax({
            url: editUrl.replace(':id', channelId),
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $(".main-loading").fadeIn();
            },
            success: function(response) {
                $(".main-loading").fadeOut();
                if(response.status == 'success'){
                    var formUrl = '{{ route("sales_channel.update", ":id") }}';
                    $('#editSalesChannelForm').attr('action', formUrl.replace(':id', channelId));
                    $('#edit_sales_channel_name').val(response.data.name);
                    $('#edit_sales_channel_description').val(response.data.description);
                    $('#editSalesChannelModal').modal('show');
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
                let errorMsg = 'Failed to load Sales Channel.';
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
    })

    $('body').on('click', '.delete', function(){
        var channelRow = $(this);
        var channelId = channelRow.val();
        var deleteUrl = '{{ route("sales_channel.destroy", ":id") }}';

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
                    url: deleteUrl.replace(':id', channelId),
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
                            channelRow.closest('tr').fadeOut(700, function() { $(this).remove(); });
                        }
                    },
                    error: function(xhr) {
                        $(".main-loading").fadeOut();
                        let errorMsg = 'Failed to delete Sales Channel.';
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

    })
</script>

{!! JsValidator::formRequest('App\Http\Requests\SalesChannelRequest', '#addSalesChannelForm') !!}

@endsection

