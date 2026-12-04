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
        border-radius: unset !important;
        padding: 4px 10px !important;
    }
</style>

@section('topic')
    <div>
        <span class="top_topic_text">Sub Products - {{ $salesChannel->name }}</span>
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

<div class="col-lg-12" style="">
    <div class="card main_filter_card" style="padding: 10px;" >
        <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
            {{-- <div class="col-auto">
                <span class="font_13_gray">{{ count($subProducts) }} Sub Product(s)</span>
            </div> --}}
            {{-- <div class="col-auto" style="padding: unset;">
                    <div class="row" style="margin: unset;">
                        <div class="col-auto">
                            <a href="{{ route('sales_channel.index') }}" class="gray_button" style="text-decoration: none;">Back to Sales Channels</a>
                        </div>
                    </div>
                </div> --}}
            <div class="col-auto ml-auto" style="padding: unset;">
                @can('create sales channel sub product')
                <div class="row" style="margin: unset;">
                    <div class="col-auto">
                        <button type="button" class="green_button add_btn" data-bs-toggle="modal" data-bs-target="#addSubProductModal">
                            Add Sub Product
                        </button>
                    </div>
                </div>
                @endcan
            </div>

        </div>

        <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                <thead style="background-color: #717070;">
                    <th scope="col" class="table_header_text">Sub Product No</th>
                    <th scope="col" class="table_header_text">Product Name</th>
                    @if (Gate::check('edit sales channel sub product') || Gate::check('delete sales channel sub product'))
                    <th scope="col" class="table_header_text">Action</th>
                    @endif
                </thead>

                <tbody id="pending_orders">
                    @foreach ($subProducts as $subProductItem)
                        @php
                            $subProduct = \App\Models\SubProduct::find($subProductItem->sub_product_id);
                        @endphp
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td scope="col" class="table_body_text_2">{{ $subProduct ? $subProduct->sub_product_no : 'N/A' }}</td>
                            <td scope="col" class="table_body_text_2">{{ $subProduct ? ($subProduct->product_name ?? 'N/A') : 'N/A' }}</td>
                            {{-- <td scope="col" class="table_body_text_2">
                                <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $subProductItem->id }}"{{ $subProductItem->is_active == 1 ? 'checked' : '' }} />
                            </td> --}}
                            @if (Gate::check('edit sales channel sub product') || Gate::check('delete sales channel sub product'))
                            <td scope="col" class="table_body_text_2">
                                {{-- <button type="button" class="btn btn-sm btn-info edit" title="Edit" value="{{ $subProductItem->id }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </button> --}}
                                @can('delete sales channel sub product')
                                <button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="{{ $subProductItem->id }}">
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

@include('pages.settings.sales_channel.sub_products.create')
@include('pages.settings.sales_channel.sub_products.edit')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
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
                    page: params.page || 1
                };
            },
            processResults: function (data) {
                return {
                    results: data.results
                };
            },
            cache: true
        },
        minimumInputLength: 0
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

