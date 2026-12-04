@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">Product Display Settings</span>
    </div>
@endsection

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
        background-color: #fff;
    }

    .main_filter_card {
        padding: 5px;
        border-radius: initial;
        border: unset;
        background-color: #fff;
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
        /* border-radius: 5px; */
        color: #5C656D;
        font-size: 12px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .gray_button:hover {
        background-color: #e2e5e8;
        color: #333;
    }

    .green_button {
        background-color: #47D6B6;
        padding: 5px 12px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        /* border-radius: 5px; */
        color: #FFFFFF;
        border: unset;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .green_button:hover {
        background-color: #3bc2a3;
        color: #fff;
    }

    .table_header_text {
        border: unset !important;
        background-color: rgba(50, 50, 50, 1) !important;
        color: white !important;
        font-size: 11px;
        font-weight: 400;
    }

    .sub_table_header_text {
        border: unset !important;
        background-color: #4A5560 !important;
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

    .padding_5px_lr {
        padding: 0px 5px;
        display: flex;
    }

    .active_card {
        color: #03AF28;
        background-color: #D5FFDD;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 500;
    }

    .draft_card {
        color: #52A8F5;
        background-color: #D5EBFF;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 500;
    }

    .main-row {
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .main-row:hover {
        background-color: #f7f9fa;
    }

    .variant-row {
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .variant-row:hover {
        background-color: #eeeeee !important;
    }

    .expand-icon {
        transition: transform 0.3s ease;
        display: inline-block;
        color: #5C656D;
    }

    .expanded .expand-icon {
        transform: rotate(90deg);
        color: #47D6B6;
    }

    .img-thumbnail-custom {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #D6D8DA;
        background: #fff;
    }

    /* View Modal Styling */
    .detail-main-img-container {
        width: 100%;
        max-height: 280px;
        background: #f7f9fa;
        border-radius: 8px;
        padding: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #D6D8DA;
        margin-bottom: 15px;
    }

    .detail-main-img {
        max-height: 250px;
        max-width: 100%;
        object-fit: contain;
        border-radius: 6px;
    }

    .sub-img-thumb {
        width: 100%;
        height: 75px;
        object-fit: cover;
        border-radius: 6px;
        border: 2px solid #D6D8DA;
        cursor: pointer;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .sub-img-thumb:hover {
        transform: translateY(-2px);
        border-color: #47D6B6;
    }

    .modal-detail-title {
        font-weight: 700;
        font-size: 1.3rem;
        color: #14191D;
        margin-top: 10px;
        margin-bottom: 4px;
    }

    .modal-actual-product-name {
        font-weight: 400;
        font-size: 0.9rem;
        color: #5C656D;
        margin-bottom: 15px;
    }

    .price-box-theme {
        background: #EFF1F4;
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #D6D8DA;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .price-label-theme {
        font-size: 11px;
        color: #5C656D;
        text-transform: uppercase;
        font-weight: 600;
    }

    .price-value-display {
        font-size: 1.2rem;
        font-weight: 700;
        color: #03AF28;
    }

    .select2-container {
        width: 100% !important;
    }

    .modal-header-theme {
        /* background-color: #333F48; */
        color: #000000;
        border-top-left-radius: calc(0.3rem - 1px);
        border-top-right-radius: calc(0.3rem - 1px);
    }
    .modal-header-theme .modal-title {
        /* color: #ffffff; */
        font-size: 16px;
        font-weight: 500;
    }
    .modal-header-theme .btn-close, .modal-header-theme .close {
        color: #838383 !important;
        opacity: 0.8;
    }
</style>
@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

<div class="col-lg-12" style="">
    <!-- Filter Bar Card -->
    <div class="card main_filter_card" style="padding: 10px;">
        <div class="row pb-2 align-items-center" style="margin: unset; border-bottom: 1px solid #D6D8DA;">
            @if($canManageInventoryType)
            <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text col-sm-5 p-0 text-end">Inventory Type |</span>
                    <select class="filter_text col-sm-7 p-0 border-0 bg-transparent" name="inventory_type" id="filter_inventory_type">
                        <option class="filter_text" value="all">All Inventory</option>
                        @foreach ($inventoryTypes as $inventoryType)
                            <option class="filter_text" value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @endif

            <div class="col-md-{{ $canManageInventoryType ? '5' : '8' }} col-sm-12 d-flex align-items-center justify-content-center mb-1 mt-1 padding_5px_lr">
                <div class="search-container" style="position: relative; width: 100%;">
                    <i class="fa fa-search" style="font-size: 16px; color: #B3B3B3; position: absolute; left: 12px; top: 50%; transform: translateY(-50%); z-index: 2;"></i>
                    <input type="text" id="search_input" class="form-control" placeholder="Search by sub-product name or display title..." style="font-size: 12px; padding-left: 38px; color: #333F48;">
                </div>
            </div>

            <div class="col-md-4 col-sm-12 justify-content-end mb-1 mt-1 d-flex align-items-center gap-2 padding_5px_lr">
                <button type="button" class="gray_button" onclick="fetchTableData(1)">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button type="button" class="gray_button" onclick="resetFilters()">
                    <i class="fas fa-redo"></i> Reset
                </button>
                @if(auth()->user()->can('create product display settings') || auth()->user()->can('manage product display settings'))
                <button type="button" class="green_button" onclick="openCreateModal()">
                    <i class="fas fa-plus"></i> Add Display Detail
                </button>
                @endif
            </div>
        </div>

        <!-- Table Container -->
        <div class="recent_order" style="padding: 15px 5px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center mb-0" id="product_display_table" style="min-width: 100%;">
                <thead style="background-color: #333F48;">
                    <tr>
                        <th scope="col" class="table_header_text" style="width: 45px; text-align: center;"></th>
                        <th scope="col" class="table_header_text">Sub Product Name</th>
                        <th scope="col" class="table_header_text" style="text-align: center;">Display Details Count</th>
                    </tr>
                </thead>
                <tbody id="table_body">
                    <!-- Dynamic Rows Loaded via AJAX -->
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <div id="pagination_container" style="padding: 15px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #D6D8DA;">
            <div class="pagination-info" style="font-size: 12px; color: #5C656D;">
                <span id="pagination_info">Showing 0 to 0 of 0 entries</span>
            </div>
            <div class="pagination-controls" style="display: flex; gap: 5px; align-items: center;">
                <button id="pagination_prev" class="gray_button" style="padding: 4px 12px; cursor: pointer;" disabled>Previous</button>
                <div id="pagination_pages" style="display: flex; gap: 4px;"></div>
                <button id="pagination_next" class="gray_button" style="padding: 4px 12px; cursor: pointer;" disabled>Next</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- DETAIL VIEW MODAL -->
<!-- ============================================================== -->
<div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="productDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header modal-header-theme">
                <h5 class="modal-title" id="productDetailModalLabel">Product Display Detail View</h5>
                <button type="button" class="close text-white border-0 bg-transparent" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <!-- Main Featured Image -->
                <div class="detail-main-img-container">
                    <img id="view-main-image" src="{{ asset('assets/img/products/default.png') }}" alt="Main Image" class="detail-main-img">
                </div>

                <!-- Sub Images Row -->
                <div class="row g-2 mb-3" id="view-sub-images-row">
                    <div class="col-3">
                        <img id="view-main-sub-imag" src="" class="sub-img-thumb" onclick="swapMainImage(this.src)" style="display:none;">
                    </div>
                    <div class="col-3">
                        <img id="view-sub-image-1" src="" class="sub-img-thumb" onclick="swapMainImage(this.src)" style="display:none;">
                    </div>
                    <div class="col-3">
                        <img id="view-sub-image-2" src="" class="sub-img-thumb" onclick="swapMainImage(this.src)" style="display:none;">
                    </div>
                    <div class="col-3">
                        <img id="view-sub-image-3" src="" class="sub-img-thumb" onclick="swapMainImage(this.src)" style="display:none;">
                    </div>
                </div>

                <!-- Display Product Title (Bold) -->
                <div class="modal-detail-title" id="view-product-name">-</div>

                <!-- Sub Product Name (Diminished & Regular Width) -->
                <div class="modal-actual-product-name">
                    <span class="font_13_gray">Sub Product:</span> <span id="view-actual-product-name" style="font-weight: 400; color: #14191D;">-</span>
                </div>

                <!-- Pricing & Inventory Details -->
                <div class="row g-3">
                    @if($canManageInventoryType)
                    <div class="col-md-6">
                        <div class="price-box-theme">
                            <div>
                                <div class="price-label-theme">Inventory Type</div>
                                <div class="fw-bold mt-1" id="view-inventory-name" style="color: #14191D; font-size: 13px;">-</div>
                            </div>
                            <i class="fas fa-warehouse text-muted"></i>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-{{ $canManageInventoryType ? '6' : '12' }}">
                        <div class="price-box-theme">
                            <div>
                                <div class="price-label-theme">Display Price / Retail Price</div>
                                <div class="d-flex align-items-baseline gap-2 mt-1">
                                    <span class="price-value-display" id="view-display-price">-</span>
                                    <span class="text-muted text-decoration-line-through small" id="view-actual-price-wrapper">(Actual: <span id="view-actual-price">-</span>)</span>
                                </div>
                            </div>
                            <i class="fas fa-tag text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="gray_button" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- CREATE / EDIT MODAL -->
<!-- ============================================================== -->
<div class="modal fade" id="displayDetailFormModal" tabindex="-1" aria-labelledby="displayDetailFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <form id="displayDetailForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="form-detail-id" name="id" value="">

                <div class="modal-header modal-header-theme">
                    <h5 class="modal-title" id="displayDetailFormModalLabel">Add New Product Display Detail</h5>
                    <button type="button" class="close text-white border-0 bg-transparent" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Sub Product Select -->
                        <div class="col-md-6">
                            <label for="form-sub-product-id" class="filter_text font-weight-bold" style="color: #333F48;">Sub Product <span class="text-danger">*</span></label>
                            <select id="form-sub-product-id" name="sub_product_id" class="form-control select2" required style="width: 100%;">
                                <option value="">Select Sub Product</option>
                            </select>
                        </div>

                        <!-- Inventory Type Select -->
                        @if($canManageInventoryType)
                        <div class="col-md-6">
                            <label for="form-inventory-type-id" class="filter_text font-weight-bold" style="color: #333F48;">Inventory Type <span class="text-danger">*</span></label>
                            <select id="form-inventory-type-id" name="inventory_type_id" class="form-control" required style="font-size: 12px;">
                                <option value="">Select Inventory Type</option>
                                @foreach($inventoryTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <input type="hidden" id="form-inventory-type-id" name="inventory_type_id" value="{{ auth()->user()->inventory_id }}">
                        @endif

                        <!-- Display Product Name -->
                        <div class="col-md-6">
                            <label for="form-product-name" class="filter_text font-weight-bold" style="color: #333F48;">Display Product Name</label>
                            <input type="text" id="form-product-name" name="product_name" class="form-control" placeholder="Enter custom display name" style="font-size: 12px;">
                        </div>

                        <!-- Display Product Price -->
                        <div class="col-md-6">
                            <label for="form-product-price" class="filter_text font-weight-bold" style="color: #333F48;">Display Product Price ($)</label>
                            <input type="number" step="0.01" min="0" id="form-product-price" name="product_price" class="form-control" placeholder="0.00" style="font-size: 12px;">
                        </div>

                        <!-- Main Image File -->
                        <div class="col-md-6">
                            <label for="form-main-image" class="filter_text font-weight-bold" style="color: #333F48;">Product Main Image</label>
                            <input type="file" id="form-main-image" name="product_main_image" class="form-control" accept="image/*" style="font-size: 12px;" onchange="previewUploadImage(this, '#preview-main-img')">
                            <div class="mt-2 text-center">
                                <img id="preview-main-img" src="" class="img-thumbnail-custom" style="display:none; width: 75px; height: 75px;">
                            </div>
                        </div>

                        <!-- Sub Image 1 File -->
                        <div class="col-md-6">
                            <label for="form-sub-image-1" class="filter_text font-weight-bold" style="color: #333F48;">Product Sub Image 1</label>
                            <input type="file" id="form-sub-image-1" name="product_sub_image_1" class="form-control" accept="image/*" style="font-size: 12px;" onchange="previewUploadImage(this, '#preview-sub-img-1')">
                            <div class="mt-2 text-center">
                                <img id="preview-sub-img-1" src="" class="img-thumbnail-custom" style="display:none; width: 75px; height: 75px;">
                            </div>
                        </div>

                        <!-- Sub Image 2 File -->
                        <div class="col-md-6">
                            <label for="form-sub-image-2" class="filter_text font-weight-bold" style="color: #333F48;">Product Sub Image 2</label>
                            <input type="file" id="form-sub-image-2" name="product_sub_image_2" class="form-control" accept="image/*" style="font-size: 12px;" onchange="previewUploadImage(this, '#preview-sub-img-2')">
                            <div class="mt-2 text-center">
                                <img id="preview-sub-img-2" src="" class="img-thumbnail-custom" style="display:none; width: 75px; height: 75px;">
                            </div>
                        </div>

                        <!-- Sub Image 3 File -->
                        <div class="col-md-6">
                            <label for="form-sub-image-3" class="filter_text font-weight-bold" style="color: #333F48;">Product Sub Image 3</label>
                            <input type="file" id="form-sub-image-3" name="product_sub_image_3" class="form-control" accept="image/*" style="font-size: 12px;" onchange="previewUploadImage(this, '#preview-sub-img-3')">
                            <div class="mt-2 text-center">
                                <img id="preview-sub-img-3" src="" class="img-thumbnail-custom" style="display:none; width: 75px; height: 75px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="gray_button" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btn-save-detail" class="green_button">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let currentPage = 1;
    let totalPages = 1;
    const canManageInventory = @json($canManageInventoryType);
    const getSubProductsUrl = "{{ route('product_display_settings.api.sub_products') }}";
    const getDataUrl = "{{ route('product_display_settings.api.data') }}";
    const storeUrl = "{{ route('product_display_settings.store') }}";

    $(document).ready(function() {
        // Initialize Select2 for sub-product dropdown
        $('#form-sub-product-id').select2({
            dropdownParent: $('#displayDetailFormModal'),
            placeholder: 'Search and select sub product...',
            allowClear: true,
            ajax: {
                url: getSubProductsUrl,
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            }
        });

        // Load initial table data
        fetchTableData(1);

        // Search trigger on enter key
        $('#search_input').on('keyup', function(e) {
            if (e.key === 'Enter') {
                fetchTableData(1);
            }
        });

        // Handle Form Submission
        $('#displayDetailForm').on('submit', function(e) {
            e.preventDefault();
            saveDisplayDetail();
        });
    });

    // Fetch Paginated Table Data via AJAX
    function fetchTableData(page = 1) {
        currentPage = page;
        const inventoryTypeId = $('#filter_inventory_type').val() || '';
        const search = $('#search_input').val() || '';

        $('#table_body').html(`
            <tr>
                <td colspan="3" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 1.5rem; height: 1.5rem;">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <div class="mt-2 font_13_gray">Loading Product Display Settings...</div>
                </td>
            </tr>
        `);

        $.ajax({
            url: getDataUrl,
            type: 'GET',
            data: {
                page: page,
                inventory_type_id: inventoryTypeId,
                search: search
            },
            success: function(response) {
                renderTableRows(response.data);
                renderPagination(response);
            },
            error: function(xhr) {
                toastr.error('Failed to load table data.');
                $('#table_body').html(`
                    <tr>
                        <td colspan="3" class="text-center py-4 text-danger font_13_gray">
                            <i class="fas fa-exclamation-circle me-1"></i> Error loading data. Please try again.
                        </td>
                    </tr>
                `);
            }
        });
    }

    // Render Table Rows with Expandable Sub-Tables
    function renderTableRows(data) {
        const tbody = $('#table_body');
        tbody.empty();

        if (!data || data.length === 0) {
            tbody.html(`
                <tr>
                    <td colspan="3" class="text-center py-5 font_13_gray">
                        <i class="fas fa-box-open fa-2x mb-2 text-secondary"></i>
                        <div>No Product Display Settings found.</div>
                    </td>
                </tr>
            `);
            return;
        }

        data.forEach(function(item) {
            const subProductId = item.sub_product_id;
            const parentRowId = `parent_row_${subProductId}`;
            const childContainerId = `child_container_${subProductId}`;

            let childRowsHtml = '';
            item.display_details.forEach(function(detail) {
                const priceBadge = detail.product_price !== 'N/A'
                    ? `<span style="color: #03AF28; font-weight: 600;">${detail.product_price}</span>`
                    : `<span class="text-muted">-</span>`;

                const inventoryColHtml = canManageInventory
                    ? `<td scope="col" class="table_body_text_2"><span class="draft_card">${detail.inventory_name}</span></td>`
                    : '';

                childRowsHtml += `
                    <tr class="variant-row" onclick="viewDetailModal(${detail.id}, event)">
                        <td scope="col" class="table_body_text_2 text-center" style="padding-left: 4rem; padding-right: 2rem;">
                            <img src="${detail.product_main_image}" class="img-thumbnail-custom" alt="Thumbnail">
                        </td>
                        ${inventoryColHtml}
                        <td scope="col" class="table_body_text_2" style="font-weight: 500;">
                            ${detail.product_name}
                        </td>
                        <td scope="col" class="table_body_text_2">${priceBadge}</td>
                        <td scope="col" class="table_body_text_2 text-right" onclick="event.stopPropagation();">
                            <button type="button" class="gray_button" title="View Detail" onclick="viewDetailModal(${detail.id}, event)">
                                <i class="fas fa-eye"></i>
                            </button>
                            @if(auth()->user()->can('edit product display settings') || auth()->user()->can('manage product display settings'))
                            <button type="button" class="gray_button" title="Edit" onclick="openEditModal(${detail.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            @endif
                            @if(auth()->user()->can('delete product display settings') || auth()->user()->can('manage product display settings'))
                            <button type="button" class="gray_button" style="color: #FF0004;" title="Delete" onclick="deleteDetail(${detail.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                `;
            });

            const inventoryHeaderCol = canManageInventory ? `<th scope="col" class="sub_table_header_text">Inventory Name</th>` : '';

            const parentRowHtml = `
                <tr id="${parentRowId}" class="main-row" style="border-bottom: 1px solid #DEDEDE;" onclick="toggleRow('${subProductId}')">
                    <td scope="col" class="table_body_text_2 text-center">
                        <span class="expand-icon" id="expand_icon_${subProductId}"><i class="fa-solid fa-angle-right"></i></span>
                    </td>
                    <td scope="col" class="table_body_text_2" style="font-weight: 500;">
                        ${item.sub_product_name}
                        ${item.sub_product_no ? `<small class="text-muted ms-2">(${item.sub_product_no})</small>` : ''}
                    </td>
                    <td scope="col" class="table_body_text_2 text-center">
                        <span class="active_card">${item.details_count} Detail${item.details_count !== 1 ? 's' : ''}</span>
                    </td>
                </tr>
                <tr id="${childContainerId}" class="expandable-row" style="display: none; background-color: #fafafa;">
                    <td colspan="3" style="padding: unset; background-color: rgb(242, 242, 242);">
                        <table class="table table-sm mb-0" style="width: 100%;">
                            <thead style="background-color: #4A5560;">
                                <tr>
                                    <th scope="col" class="sub_table_header_text" style="width: 65px; text-align: center; padding-left: 4rem; padding-right: 2rem;">Image</th>
                                    ${inventoryHeaderCol}
                                    <th scope="col" class="sub_table_header_text">Product Display Title</th>
                                    <th scope="col" class="sub_table_header_text">Display Price</th>
                                    <th scope="col" class="sub_table_header_text text-right"></th>
                                </tr>
                            </thead>
                            <tbody>
                                ${childRowsHtml}
                            </tbody>
                        </table>
                    </td>
                </tr>
            `;

            tbody.append(parentRowHtml);
        });
    }

    // Toggle Expanding Child Row
    function toggleRow(subProductId) {
        const parentRow = $(`#parent_row_${subProductId}`);
        const childContainer = $(`#child_container_${subProductId}`);

        parentRow.toggleClass('expanded');
        childContainer.slideToggle(200);
    }

    // Render Pagination Controls matching Inventory Page
    function renderPagination(data) {
        totalPages = data.last_page || 1;
        $('#pagination_info').text(`Showing ${data.from || 0} to ${data.to || 0} of ${data.total || 0} entries`);

        const pagesContainer = $('#pagination_pages');
        pagesContainer.empty();

        // Prev Button
        if (data.current_page <= 1) {
            $('#pagination_prev').prop('disabled', true).attr('onclick', '');
        } else {
            $('#pagination_prev').prop('disabled', false).attr('onclick', `fetchTableData(${data.current_page - 1})`);
        }

        // Next Button
        if (data.current_page >= data.last_page) {
            $('#pagination_next').prop('disabled', true).attr('onclick', '');
        } else {
            $('#pagination_next').prop('disabled', false).attr('onclick', `fetchTableData(${data.current_page + 1})`);
        }

        if (data.last_page <= 1) return;

        for (let i = 1; i <= data.last_page; i++) {
            if (i === 1 || i === data.last_page || (i >= data.current_page - 2 && i <= data.current_page + 2)) {
                const activeStyle = (i === data.current_page)
                    ? 'background-color: #47D6B6; color: #fff; border-color: #47D6B6;'
                    : '';
                pagesContainer.append(`
                    <button class="gray_button" style="padding: 4px 10px; cursor: pointer; ${activeStyle}" onclick="fetchTableData(${i})">${i}</button>
                `);
            } else if (i === data.current_page - 3 || i === data.current_page + 3) {
                pagesContainer.append(`<span style="padding: 4px; color: #5C656D;">...</span>`);
            }
        }
    }

    // Reset Filters
    function resetFilters() {
        $('#filter_inventory_type').val('all');
        $('#search_input').val('');
        fetchTableData(1);
    }

    // Swap Main Image in Modal
    function swapMainImage(src) {
        if (src) {
            $('#view-main-image').attr('src', src);
        }
    }

    // Open View Detail Modal
    function viewDetailModal(id, event) {
        if (event) {
            event.stopPropagation();
        }

        $.ajax({
            url: `{{ url('product_display_settings') }}/${id}`,
            type: 'GET',
            success: function(response) {
                if (response.status === 'success') {
                    const data = response.data;

                    // Main Image
                    $('#view-main-image').attr('src', data.product_main_image);
                    var isHaveSubImages = false;

                    // Sub Images
                    if (data.product_sub_image_1) {
                        $('#view-sub-image-1').attr('src', data.product_sub_image_1).show();
                        isHaveSubImages = true;
                    } else {
                        $('#view-sub-image-1').hide();
                    }

                    if (data.product_sub_image_2) {
                        $('#view-sub-image-2').attr('src', data.product_sub_image_2).show();
                        isHaveSubImages = true;
                    } else {
                        $('#view-sub-image-2').hide();
                    }

                    if (data.product_sub_image_3) {
                        $('#view-sub-image-3').attr('src', data.product_sub_image_3).show();
                        isHaveSubImages = true;
                    } else {
                        $('#view-sub-image-3').hide();
                    }

                    if(isHaveSubImages){
                        $('#view-main-sub-imag').attr('src', data.product_main_image).show();
                    }else{
                        $('#view-main-sub-imag').hide();
                    }

                    // Display Product Name (Bold)
                    $('#view-product-name').text(data.product_name || 'N/A');

                    // Actual Sub Product Name (Diminished & Regular)
                    $('#view-actual-product-name').text(data.actual_product_name || 'N/A');

                    // Inventory & Prices
                    $('#view-inventory-name').text(data.inventory_name || 'N/A');
                    $('#view-display-price').text(data.display_price);

                    if (data.actual_price !== 'N/A') {
                        $('#view-actual-price').text(data.actual_price);
                        $('#view-actual-price-wrapper').show();
                    } else {
                        $('#view-actual-price-wrapper').hide();
                    }

                    $('#productDetailModal').modal('show');
                } else {
                    toastr.error(response.message || 'Failed to load details.');
                }
            },
            error: function() {
                toastr.error('Error fetching display detail.');
            }
        });
    }

    // Preview File Uploads
    function previewUploadImage(input, previewSelector) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $(previewSelector).attr('src', e.target.result).show();
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            $(previewSelector).hide();
        }
    }

    // Open Create Modal
    function openCreateModal() {
        $('#displayDetailFormModalLabel').text('Add New Product Display Detail');
        $('#form-detail-id').val('');
        $('#displayDetailForm')[0].reset();
        $('#form-sub-product-id').val(null).trigger('change');

        $('img[id^="preview-"]').hide().attr('src', '');
        $('#displayDetailFormModal').modal('show');
    }

    // Open Edit Modal
    function openEditModal(id) {
        $.ajax({
            url: `{{ url('product_display_settings') }}/${id}/edit`,
            type: 'GET',
            success: function(response) {
                if (response.status === 'success') {
                    const data = response.data;
                    $('#displayDetailFormModalLabel').text('Edit Product Display Detail');
                    $('#form-detail-id').val(data.id);

                    // Set Select2 option dynamically
                    const option = new Option(data.sub_product_text, data.sub_product_id, true, true);
                    $('#form-sub-product-id').append(option).trigger('change');

                    if (canManageInventory) {
                        $('#form-inventory-type-id').val(data.inventory_type_id);
                    }

                    $('#form-product-name').val(data.product_name);
                    $('#form-product-price').val(data.product_price);

                    // Previews
                    if (data.product_main_image) {
                        $('#preview-main-img').attr('src', data.product_main_image).show();
                    } else {
                        $('#preview-main-img').hide();
                    }

                    if (data.product_sub_image_1) {
                        $('#preview-sub-img-1').attr('src', data.product_sub_image_1).show();
                    } else {
                        $('#preview-sub-img-1').hide();
                    }

                    if (data.product_sub_image_2) {
                        $('#preview-sub-img-2').attr('src', data.product_sub_image_2).show();
                    } else {
                        $('#preview-sub-img-2').hide();
                    }

                    if (data.product_sub_image_3) {
                        $('#preview-sub-img-3').attr('src', data.product_sub_image_3).show();
                    } else {
                        $('#preview-sub-img-3').hide();
                    }

                    $('#displayDetailFormModal').modal('show');
                } else {
                    toastr.error(response.message || 'Error fetching data.');
                }
            },
            error: function() {
                toastr.error('Failed to load edit details.');
            }
        });
    }

    // Save (Store / Update)
    function saveDisplayDetail() {
        const id = $('#form-detail-id').val();
        const url = id ? `{{ url('product_display_settings/update') }}/${id}` : storeUrl;
        const formData = new FormData($('#displayDetailForm')[0]);

        $('#btn-save-detail').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $('#btn-save-detail').prop('disabled', false).html('Save Changes');
                if (response.status === 'success') {
                    toastr.success(response.message);
                    $('#displayDetailFormModal').modal('hide');
                    fetchTableData(currentPage);
                } else {
                    toastr.error(response.message || 'Failed to save.');
                }
            },
            error: function(xhr) {
                $('#btn-save-detail').prop('disabled', false).html('Save Changes');
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const key in errors) {
                        toastr.error(errors[key][0]);
                    }
                } else {
                    toastr.error(xhr.responseJSON?.message || 'Server error occurred.');
                }
            }
        });
    }

    // Delete Detail
    function deleteDetail(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This display detail record will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmColor: '#d33',
            cancelColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `{{ url('product_display_settings/delete') }}/${id}`,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            toastr.success(response.message);
                            fetchTableData(currentPage);
                        } else {
                            toastr.error(response.message || 'Deletion failed.');
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Failed to delete record.');
                    }
                });
            }
        });
    }
</script>
@endsection
