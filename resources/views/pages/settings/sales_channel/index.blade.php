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
        border-radius: 4px !important;
        padding: 4px 10px !important;
    }
    /* ===== Sales Channels  ===== */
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

    .ug-actions > * + * { border-left: 1px solid #E1E3E5 !important; }
    .ug-actions .manage_sub_product { color: #8A9198 !important; padding: 0 6px !important; line-height: 1; background: none !important; border: 0; box-shadow: none !important; }
    .ug-actions .manage_sub_product:hover { color: #14191D !important; }

    /* ===== Popups (corner radius unchanged) ===== */
    #addSalesChannelModal .modal-dialog, #editSalesChannelModal .modal-dialog { max-width: 420px; }
    #addSalesChannelModal .modal-header, #editSalesChannelModal .modal-header { padding: 14px 20px; border-bottom: 1px solid #ECEDEE; }
    #addSalesChannelModal .modal-title, #editSalesChannelModal .modal-title { font-size: 18px !important; color: #14191D; }
    #addSalesChannelModal .btn-close, #editSalesChannelModal .btn-close { font-size: 11px !important; }
    #addSalesChannelModal .modal-body, #editSalesChannelModal .modal-body { padding: 14px 20px 4px; }
    #addSalesChannelModal .form-group, #editSalesChannelModal .form-group { margin-bottom: 12px; }
    #addSalesChannelModal .form-label, #editSalesChannelModal .form-label { margin-bottom: 4px; font-size: 12px !important; color: #333F48; }
    #addSalesChannelModal .form-control, #editSalesChannelModal .form-control { padding: 5px 10px; font-size: 13px !important; color: #14191D; border: 1px solid #D6D8DA; border-radius: 4px; box-shadow: none; }
    #addSalesChannelModal input.form-control, #editSalesChannelModal input.form-control { height: 30px; }
    #addSalesChannelModal textarea.form-control, #editSalesChannelModal textarea.form-control { min-height: 64px; }
    #addSalesChannelModal .form-control:focus, #editSalesChannelModal .form-control:focus { border-color: #47D6B6; }
    #addSalesChannelModal .select2-container .select2-selection--single, #editSalesChannelModal .select2-container .select2-selection--single { height: 30px; border: 1px solid #D6D8DA; border-radius: 4px; }
    #addSalesChannelModal .select2-container .select2-selection--single .select2-selection__rendered, #editSalesChannelModal .select2-container .select2-selection--single .select2-selection__rendered { line-height: 28px; font-size: 13px; padding-left: 10px; }
    #addSalesChannelModal .select2-container .select2-selection--single .select2-selection__arrow, #editSalesChannelModal .select2-container .select2-selection--single .select2-selection__arrow { height: 28px; }
    #addSalesChannelModal .modal-footer, #editSalesChannelModal .modal-footer { padding: 8px 20px 16px; border-top: 0; gap: 8px; justify-content: flex-end !important; }
    #addSalesChannelModal .modal-footer > *, #editSalesChannelModal .modal-footer > * { margin: 0; }
    #addSalesChannelModal .modal-footer .gray_button, #editSalesChannelModal .modal-footer .gray_button, #addSalesChannelModal .modal-footer .green_button, #editSalesChannelModal .modal-footer .green_button { padding: 7px 18px !important; }
    .sp-help { margin-bottom: 10px; font-size: 13px; color: #5C656D; }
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

<div class="op-card rp-list">
    <div class="row g-2 align-items-center rp-toolbar">
        <div class="col-6 col-md-3">
            <span class="rp-count">{{ count($salesChannels) }} Total Sales Channels</span>
        </div>
        <div class="col-12 col-md-6 order-3 order-md-2">
            <div class="op-search">
                <i class="fa fa-search"></i>
                <input type="text" id="sales_channel_search" placeholder="Sales Channel Search">
            </div>
        </div>
        <div class="col-6 col-md-3 order-2 order-md-3 text-end">
            @can('create sales channel')
                <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addSalesChannelModal">
                    <i class="fa fa-plus"></i> Add Sales Channel
                </button>
            @endcan
        </div>
    </div>

    <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
        <table class="table align-items-center rp-table" id="recent_pending_table" style="min-width: 100%;">
            <thead>
                <tr>
                    <th scope="col" class="table_header_text" style="width: 25%;">Sales Channel</th>
                    <th scope="col" class="table_header_text">Description</th>
                    <th scope="col" class="table_header_text" style="width: 110px; text-align: center;">Status</th>
                    @if (Gate::check('edit sales channel') || Gate::check('delete sales channel') || Gate::check('manage sales channel sub product'))
                    <th scope="col" class="table_header_text td-action" style="width: 140px; text-align: center;">Actions</th>
                    @endif
                </tr>
            </thead>

            <tbody id="pending_orders">
                @foreach ($salesChannels as $salesChannel)
                    <tr class="ug-row" style="border-bottom: 1px solid #ECEDEE;">
                        <td scope="col" class="table_body_text_2">{{ $salesChannel->name }}</td>
                        <td scope="col" class="table_body_text_2">{{ $salesChannel->description }}</td>
                        <td scope="col" class="table_body_text_2" style="text-align: center;">
                            <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $salesChannel->id }}" {{ $salesChannel->is_active == 1 ? 'checked' : '' }} />
                        </td>
                        @if (Gate::check('edit sales channel') || Gate::check('delete sales channel') || Gate::check('manage sales channel sub product'))
                        <td scope="col" class="table_body_text_2 td-action" style="text-align: center;">
                            <span class="ug-actions">
                                @can('manage sales channel sub product')
                                <a href="{{ route('sales_channel.sub_products.index', $salesChannel->id) }}" class="btn btn-sm manage_sub_product" title="Manage Sub Products">
                                    <i class="far fa-plus-square"></i>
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
                            </span>
                        </td>
                        @endif
                    </tr>
                @endforeach
                <tr id="channels_no_match" style="display: none;">
                    <td colspan="4" class="table_body_text_2 text-center p-3">No sales channels found</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="rp-footer">
        <span class="rp-showing" id="channels_showing">Showing {{ count($salesChannels) ? 1 : 0 }} - {{ count($salesChannels) }} of {{ count($salesChannels) }} results</span>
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

    // Sales Channel Search: filters the rows on this page
    $('#sales_channel_search').on('input', function () {
        const term = $(this).val().toLowerCase().trim();
        const rows = $('#pending_orders .ug-row');
        let shown = 0;
        rows.each(function () {
            const match = !term || $(this).text().toLowerCase().indexOf(term) !== -1;
            $(this).toggle(match);
            if (match) shown++;
        });
        $('#channels_no_match').toggle(rows.length > 0 && shown === 0);
        $('#channels_showing').text(term
            ? 'Showing ' + shown + ' of ' + rows.length + ' results'
            : 'Showing ' + (rows.length ? 1 : 0) + ' - ' + rows.length + ' of ' + rows.length + ' results');
    });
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

