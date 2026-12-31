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
    /* ===== Sub Products  ===== */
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

    .sp-sep { color: #D0D3D6; margin: 0 10px; }
    .sp-channel { color: #5C656D; font-size: 0.8em; }

    /* ===== Popups (corner radius unchanged) ===== */
    #addSubProductModal .modal-dialog, #editSubProductModal .modal-dialog { max-width: 420px; }
    #addSubProductModal .modal-header, #editSubProductModal .modal-header { padding: 14px 20px; border-bottom: 1px solid #ECEDEE; }
    #addSubProductModal .modal-title, #editSubProductModal .modal-title { font-size: 18px !important; color: #14191D; }
    #addSubProductModal .btn-close, #editSubProductModal .btn-close { font-size: 11px !important; }
    #addSubProductModal .modal-body, #editSubProductModal .modal-body { padding: 14px 20px 4px; }
    #addSubProductModal .form-group, #editSubProductModal .form-group { margin-bottom: 12px; }
    #addSubProductModal .form-label, #editSubProductModal .form-label { margin-bottom: 4px; font-size: 12px !important; color: #333F48; }
    #addSubProductModal .form-control, #editSubProductModal .form-control { padding: 5px 10px; font-size: 13px !important; color: #14191D; border: 1px solid #D6D8DA; border-radius: 4px; box-shadow: none; }
    #addSubProductModal input.form-control, #editSubProductModal input.form-control { height: 30px; }
    #addSubProductModal textarea.form-control, #editSubProductModal textarea.form-control { min-height: 64px; }
    #addSubProductModal .form-control:focus, #editSubProductModal .form-control:focus { border-color: #47D6B6; }
    #addSubProductModal .select2-container .select2-selection--single, #editSubProductModal .select2-container .select2-selection--single { height: 30px; border: 1px solid #D6D8DA; border-radius: 4px; }
    #addSubProductModal .select2-container .select2-selection--single .select2-selection__rendered, #editSubProductModal .select2-container .select2-selection--single .select2-selection__rendered { line-height: 28px; font-size: 13px; padding-left: 10px; }
    #addSubProductModal .select2-container .select2-selection--single .select2-selection__arrow, #editSubProductModal .select2-container .select2-selection--single .select2-selection__arrow { height: 28px; }
    #addSubProductModal .modal-footer, #editSubProductModal .modal-footer { padding: 8px 20px 16px; border-top: 0; gap: 8px; justify-content: flex-end !important; }
    #addSubProductModal .modal-footer > *, #editSubProductModal .modal-footer > * { margin: 0; }
    #addSubProductModal .modal-footer .gray_button, #editSubProductModal .modal-footer .gray_button, #addSubProductModal .modal-footer .green_button, #editSubProductModal .modal-footer .green_button { padding: 7px 18px !important; }
    .sp-help { margin-bottom: 10px; font-size: 13px; color: #5C656D; }
    #addSubProductModal .modal-body { min-height: 200px; }
</style>

@section('topic')
    <div>
        <span class="top_topic_text">Sub Products<span class="sp-sep">|</span><span class="sp-channel">{{ $salesChannel->name }}</span></span>
        {{-- <a href="{{ route('sales_channel.index') }}" class="btn btn-sm btn-secondary" style="margin-left: 10px;">
            <i class="fas fa-arrow-left"></i> Back to Sales Channels
        </a> --}}
    </div>
@endsection

@section('back')
  <a href="{{ route('sales_channel.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Back to Sales Channels
  </a>
@endsection

<div class="op-card rp-list">
    <div class="row g-2 align-items-center rp-toolbar">
        <div class="col-6 col-md-3">
            <span class="rp-count">{{ count($subProducts) }} Total Sub Products</span>
        </div>
        <div class="col-12 col-md-6 order-3 order-md-2">
            <div class="op-search">
                <i class="fa fa-search"></i>
                <input type="text" id="sub_product_search" placeholder="Product Search">
            </div>
        </div>
        <div class="col-6 col-md-3 order-2 order-md-3 text-end">
            @can('create sales channel sub product')
                <button type="button" class="green_button add_btn" data-bs-toggle="modal" data-bs-target="#addSubProductModal">
                    <i class="fa fa-plus"></i> Add Sub Product
                </button>
            @endcan
        </div>
    </div>

    <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
        <table class="table align-items-center rp-table" id="recent_pending_table" style="min-width: 100%;">
            <thead>
                <tr>
                    <th scope="col" class="table_header_text" style="width: 22%;">Sub Product No</th>
                    <th scope="col" class="table_header_text">Product Name</th>
                    <th scope="col" class="table_header_text" style="width: 22%;">Inventory Type</th>
                    @if (Gate::check('edit sales channel sub product') || Gate::check('delete sales channel sub product'))
                    <th scope="col" class="table_header_text" style="width: 110px; text-align: center;">Actions</th>
                    @endif
                </tr>
            </thead>

            <tbody id="pending_orders">
                @foreach ($subProducts as $subProductItem)
                    @php
                        $subProduct = \App\Models\SubProduct::find($subProductItem->sub_product_id);
                    @endphp
                    <tr class="ug-row" style="border-bottom: 1px solid #ECEDEE;">
                        <td scope="col" class="table_body_text_2">{{ $subProduct ? $subProduct->sub_product_no : 'N/A' }}</td>
                        <td scope="col" class="table_body_text_2">{{ $subProduct ? ($subProduct->product_name ?? 'N/A') : 'N/A' }}</td>
                        <td scope="col" class="table_body_text_2">{{ $subProductItem->inventoryType ? $subProductItem->inventoryType->name : 'N/A' }}</td>
                        {{-- <td scope="col" class="table_body_text_2">
                            <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $subProductItem->id }}"{{ $subProductItem->is_active == 1 ? 'checked' : '' }} />
                        </td> --}}
                        @if (Gate::check('edit sales channel sub product') || Gate::check('delete sales channel sub product'))
                        <td scope="col" class="table_body_text_2" style="text-align: center;">
                            <span class="ug-actions">
                                {{-- <button type="button" class="btn btn-sm btn-info edit" title="Edit" value="{{ $subProductItem->id }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </button> --}}
                                @can('delete sales channel sub product')
                                <button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="{{ $subProductItem->id }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                @endcan
                            </span>
                        </td>
                        @endif
                    </tr>
                @endforeach
                <tr id="sub_products_no_match" style="display: none;">
                    <td colspan="4" class="table_body_text_2 text-center p-3">No sub products found</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="rp-footer">
        <span class="rp-showing" id="sub_products_showing">Showing {{ count($subProducts) ? 1 : 0 }} - {{ count($subProducts) }} of {{ count($subProducts) }} results</span>
    </div>
</div>

@include('pages.settings.sales_channel.sub_products.create')
@include('pages.settings.sales_channel.sub_products.edit')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

    // Product Search: filters the rows on this page
    $('#sub_product_search').on('input', function () {
        const term = $(this).val().toLowerCase().trim();
        const rows = $('#pending_orders .ug-row');
        let shown = 0;
        rows.each(function () {
            const match = !term || $(this).text().toLowerCase().indexOf(term) !== -1;
            $(this).toggle(match);
            if (match) shown++;
        });
        $('#sub_products_no_match').toggle(rows.length > 0 && shown === 0);
        $('#sub_products_showing').text(term
            ? 'Showing ' + shown + ' of ' + rows.length + ' results'
            : 'Showing ' + (rows.length ? 1 : 0) + ' - ' + rows.length + ' of ' + rows.length + ' results');
    });
    // Initialize Select2 for sub product
    $('#sub_product_id').select2({
        dropdownParent: $('#addSubProductModal'),
        placeholder: 'Search Sub Product...',
        allowClear: true,
        ajax: {
            url: '{{ route("sales_channel.sub_products.get_sub_products", $salesChannel->id) }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term,
                    inventory_type_id: $('#inventory_type_id').val(),
                    page: params.page || 1
                };
            },
            processResults: function (data) {
                return {
                    results: data.results
                };
            },
            cache: false
        },
        minimumInputLength: 0
    });

    $('#inventory_type_id').on('change', function () {
        $('#sub_product_id').val(null).trigger('change');
    });

    $('body').on('change', '.changeStatus', function(){
        var itemId = $(this).data('id');
        var isChecked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: `{{ url('sales_channel/sub_products/change_status') }}/${itemId}`,
            type: 'POST',
            dataType: 'json',
            data: {'is_active': isChecked, '_token': '{{ csrf_token() }}'},
            success: function(response) {
                toastr[response.status](response.message, response.title + '!');
            },
            error: function(xhr) {
                let errorMsg = 'Failed to update Sub Product status.';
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
        var itemId = $(this).val();
        var editUrl = '{{ route("sales_channel.sub_products.edit", ":id") }}';

        $.ajax({
            url: editUrl.replace(':id', itemId),
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $(".main-loading").fadeIn();
            },
            success: function(response) {
                $(".main-loading").fadeOut();
                if(response.status == 'success'){
                    var formUrl = '{{ route("sales_channel.sub_products.update", ":id") }}';
                    $('#editSubProductForm').attr('action', formUrl.replace(':id', itemId));

                    // Set sub product in edit modal (read-only display)
                    $('#edit_sub_product_display').text(response.data.sub_product_name + ' (' + response.data.sub_product_no + ')');
                    $('#edit_sub_product_id').val(response.data.sub_product_id);
                    $('#edit_inventory_type_display').text(response.data.inventory_type_name || 'N/A');
                    $('#edit_inventory_type_id').val(response.data.inventory_type_id || '');

                    // Set status
                    $('#edit_is_active').prop('checked', response.data.is_active == 1);
                    if (response.data.is_active == 1) {
                        $('#edit_is_active').val(1);
                    } else {
                        $('#edit_is_active').val(0);
                    }

                    $('#editSubProductModal').modal('show');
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
                let errorMsg = 'Failed to load Sub Product.';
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
        var itemRow = $(this);
        var itemId = itemRow.val();
        var deleteUrl = '{{ route("sales_channel.sub_products.destroy", ":id") }}';

        Swal.fire({
            title: 'Are you sure!',
            text: "Do you want to remove this product from this sales channel?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#47D6B6',
            cancelButtonColor: '#B3B3B3',
            confirmButtonText: 'Yes, remove it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteUrl.replace(':id', itemId),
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
                            location.reload();
                        }
                    },
                    error: function(xhr) {
                        $(".main-loading").fadeOut();
                        let errorMsg = 'Failed to delete Sub Product.';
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

{!! JsValidator::formRequest('App\Http\Requests\SalesChannelSubProductRequest', '#addSubProductForm') !!}

@endsection

