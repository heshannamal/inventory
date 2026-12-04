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
</style>

@section('topic')
    <div>
        <span class="top_topic_text">Inventory Types</span>
    </div>
@endsection

@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

{{-- <div class="col-lg-12">
    <div class="card main_filter_card" style="padding: 10px;" >
        <div class="row" style="margin: unset">
            <div class="col-auto">
                <div class="filter_card"  style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text">Number of Orders |</span>
                    <select class="filter_text" name="" id="no_of_orders">
                        <option class="filter_text" value="all">All</option>
                    </select>
                </div>

            </div>
            <div class="col-auto">
                <div class="filter_card"  style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text">Total Amount |</span>
                    <select class="filter_text" name="" id="total_amount">
                        <option class="filter_text" value="all">All</option>
                    </select>
                </div>

            </div>

            <div class="col-auto ml-auto">
                <div class=""  style="display: flex; align-items: center; gap: 6px;">
                    <input type="text" class="form-control" placeholder="search" style="font-size: 12px;">
                </div>

            </div>
        </div>
    </div>
</div> --}}

<div class="col-lg-12" style="">
    <div class="card main_filter_card" style="padding: 10px;" >
        <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
            <div class="col-auto">
                {{-- <span class="font_13_gray">931 Total Customers</span> --}}
            </div>
            <div class="col-auto ml-auto" style="padding: unset;">
                <div class="row" style="margin: unset;">
                    {{-- <div class="col-auto">
                        <button class="gray_button">Export</button>
                    </div>
                    <div class="col-auto">
                        <button class="gray_button">Import</button>
                    </div> --}}
                    @can('create inventory type')
                    <div class="col-auto">
                        <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addInventoryTypeModal">
                            Add Inventory type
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
                    @if (Gate::check('edit inventory type') || Gate::check('delete inventory type'))
                    <th scope="col" class="table_header_text td-action">Action</th>
                    @endif
                </thead>

                <tbody id="pending_orders">
                    @foreach ($inventoryTypes as $inventoryType)
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td scope="col" class="table_body_text_2">{{ $inventoryType->name }}</td>
                            <td scope="col" class="table_body_text_2">{{ $inventoryType->description }}</td>
                            <td scope="col" class="table_body_text_2">
                                <input type="checkbox" class="togelcheck changeStatus" data-id="{{ $inventoryType->id }}"{{ $inventoryType->is_active == 1 ? 'checked' : '' }} />
                            </td>
                            @if (Gate::check('edit inventory type') || Gate::check('delete inventory type'))
                            <td scope="col" class="table_body_text_2 td-action">
                                @can('edit inventory type')
                                <button type="button" class="btn btn-sm btn-info edit" title="Edit" value="{{ $inventoryType->id }}">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                @endcan
                                @can('delete inventory type')
                                <button type="button" class="btn btn-sm btn-danger delete" title="Delete" value="{{ $inventoryType->id }}">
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

@include('pages.settings.inventory_type.create')
@include('pages.settings.inventory_type.edit')

<!-- Include Bootstrap JS (if not already loaded) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"></script>

<script>
    $('body').on('change', '.changeStatus', function(){
        var typeId = $(this).data('id');
        var isChecked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: `{{ url('inventory_type/change_status') }}/${typeId}`,
            type: 'POST',
            dataType: 'json',
            data: {'is_active': isChecked, '_token': '{{ csrf_token() }}'},
            success: function(response) {
                toastr[response.status](response.message, response.title + '!');
            },
            error: function(xhr) {
                let errorMsg = 'Failed to delete Inventory Type.';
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
        var typeId = $(this).val();
        var editUrl = '{{ route("inventory_type.edit", ":id") }}';

        $.ajax({
            url: editUrl.replace(':id', typeId),
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $(".main-loading").fadeIn();
            },
            success: function(response) {
                $(".main-loading").fadeOut();
                if(response.status == 'success'){
                    var formUrl = '{{ route("inventory_type.update", ":id") }}';
                    $('#editInventoryTypeForm').attr('action', formUrl.replace(':id', typeId));
                    $('#edit_inventory_type_name').val(response.data.name);
                    $('#edit_inventory_type_description').val(response.data.description);
                    $('#editInventoryTypeModal').modal('show');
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
                let errorMsg = 'Failed to delete Inventory Type.';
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
        var typeRow = $(this);
        var typeId = typeRow.val();
        var deleteUrl = '{{ route("inventory_type.destroy", ":id") }}';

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
                    url: deleteUrl.replace(':id', typeId),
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
                            typeRow.closest('tr').fadeOut(700, function() { $(this).remove(); });
                        }
                    },
                    error: function(xhr) {
                        $(".main-loading").fadeOut();
                        let errorMsg = 'Failed to delete Inventory Type.';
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

{!! JsValidator::formRequest('App\Http\Requests\InventoryTypeRequest', '#addInventoryTypeForm') !!}

@endsection
