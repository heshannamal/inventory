@extends('layouts.app')

@section('topic')
    <div>
        <span class="top_topic_text">Product Display Settings</span>
    </div>
@endsection

@section('content')
<style>
    /* ===== Product Display Settings (Figma) ===== */
    .pd-card { background: #fff; border-radius: 6px; padding: 12px 16px; min-height: calc(100vh - 120px); }

    /* Filter chip + search */
    .op-chip {
        --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
        display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
        background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px; font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
    }
    .op-chip:focus-within { border-color: #47D6B6; }
    .op-chip select { appearance: none; border: 0; outline: 0; max-width: 180px; padding: 0 14px 0 0; font-size: 13px; color: #333F48; cursor: pointer; background: var(--chev) right center / 9px no-repeat; }
    .op-search { position: relative; width: 340px; max-width: 100%; }
    .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
    .op-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
    .op-search input:focus { border-bottom-color: #47D6B6; }

    /* Buttons */
    .green_button, .gray_button, .pd-btn-outline { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 7px 14px; border-radius: 4px; font-size: 14px; font-weight: 600; text-transform: uppercase; white-space: nowrap; cursor: pointer; }
    .green_button { background: #47D6B6; border: 1px solid #47D6B6; color: #fff; box-shadow: 0 3px 10px #196F6F29; }
    .green_button:hover { background: #3cc3a5; color: #fff; }
    .gray_button { min-width: 100px; background: #B3B3B3; border: 1px solid #B3B3B3; color: #fff; }
    .gray_button:hover { background: #a1a1a1; color: #fff; }
    .pd-btn-outline { background: #fff; border: 1px solid #47D6B6; color: #2fb698; }
    .pd-btn-outline:hover { background: #F2FCF9; }
    .pd-link { background: none; border: 0; padding: 0 6px; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #8A9198; }
    .pd-link:hover { color: #E5484D; }
    .pd-divider { width: 1px; height: 26px; background: #D6D8DA; }

    /* Tables */
    #product_display_table { min-width: 700px; margin: 0; }
    .table_header_text, .sub_table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0 !important; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
    .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 9px 10px !important; border: 0 !important; vertical-align: middle !important; }
    .table_body_text { border: unset !important; vertical-align: middle; }
    #product_display_table > :not(:first-child), .pd-nested > :not(:first-child) { border-top: 0 !important; }
    .pd-col-icon { width: 60px; text-align: center; }
    .pd-col-count { width: 28%; }

    .main-row { cursor: pointer; border-bottom: 1px solid #ECEDEE; }
    .main-row:hover > td { background: #FAFBFB; }
    .pd-name { font-weight: 600; }
    .expand-icon { display: inline-block; color: #14191D; transition: transform .3s ease; }
    .expanded .expand-icon { transform: rotate(90deg); }

    /* Opened product (display details) */
    .expandable-row > td { padding: 0 !important; background: #fff !important; }
    .pd-nested { width: 100%; margin: 0; }
    .pd-nested th.pd-col-icon, .pd-nested td.pd-col-icon { background: #fff !important; }
    .variant-row { cursor: pointer; }
    .variant-row > td:not(.pd-col-icon) { background: #F4F4F4 !important; border-bottom: 1px solid #E6E6E6 !important; }
    .variant-row:hover > td:not(.pd-col-icon) { background: #ECECEC !important; }
    .img-thumbnail-custom { width: 28px; height: 28px; object-fit: cover; border-radius: 4px; border: 1px solid #D6D8DA; background: #fff; }
    .pd-icons { display: inline-flex; align-items: center; }
    .pd-icon { background: none; border: 0; padding: 2px 9px; color: #8A9198; font-size: 15px; line-height: 1; }
    .pd-icon + .pd-icon { border-left: 1px solid #D6D8DA; }
    .pd-icon:hover { color: #14191D; }
    .pd-icon-red, .pd-icon-red:hover { color: #E5484D; }

    /* Pagination (buttons are made by renderPagination) */
    #pagination_container { padding: 14px 0 2px; }
    #pagination_info { font-size: 13px; color: #8A9198; }
    #pagination_container button { min-width: 30px; height: 30px; padding: 0 8px !important; background: none !important; border: 1px solid transparent !important; border-radius: 2px; box-shadow: none !important; color: #8A9198 !important; font-size: 13px; font-weight: 400; text-transform: none; }
    #pagination_container button[style*="#47D6B6"] { background: #F4F5F6 !important; border-color: #D6D8DA !important; color: #14191D !important; }
    #pagination_container button:disabled { opacity: .4; cursor: default; }

    /* View popup */
    .detail-main-img-container { width: 100%; max-height: 280px; margin-bottom: 15px; padding: 12px; display: flex; align-items: center; justify-content: center; background: #F4F5F7; border: 1px solid #E1E3E5; border-radius: 6px; }
    .detail-main-img { max-height: 250px; max-width: 100%; object-fit: contain; border-radius: 4px; }
    .sub-img-thumb { width: 100%; height: 75px; object-fit: cover; border-radius: 4px; border: 2px solid #E1E3E5; cursor: pointer; transition: border-color .2s; }
    .sub-img-thumb:hover { border-color: #47D6B6; }
    .modal-detail-title { margin: 10px 0 4px; font-size: 20px; font-weight: 600; color: #14191D; }
    .modal-actual-product-name { margin-bottom: 15px; font-size: 14px; color: #5C656D; }
    .font_13_gray { color: #5C656D; font-size: 14px; }
    .price-box-theme { display: flex; align-items: center; justify-content: space-between; padding: 10px 15px; background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 6px; }
    .price-label-theme { font-size: 12px; font-weight: 600; text-transform: uppercase; color: #8A9198; }
    .price-value-display { font-size: 20px; font-weight: 600; color: #14191D; }

    /* Popup header / footer (both popups) */
    .modal-header-theme { padding: 16px 20px 12px; border-bottom: 1px solid #E4E6E8; }
    .modal-header-theme .modal-title { font-size: 22px; font-weight: 600; color: #14191D; }
    .modal-header-theme .close { font-size: 26px; line-height: 1; color: #8A9198 !important; }
    #displayDetailFormModal label { display: block; margin-bottom: 4px; font-size: 14px; font-weight: 400 !important; color: #14191D !important; }
    #displayDetailFormModal .form-control { height: 36px; font-size: 14px !important; border-color: #D6D8DA; border-radius: 0; }
    #displayDetailFormModal input[type="file"].form-control { height: auto; }
    .select2-container { width: 100% !important; }
    #displayDetailFormModal .select2-selection--single { height: 36px; border-color: #D6D8DA; border-radius: 0; }
    #displayDetailFormModal .select2-selection__rendered { line-height: 34px !important; font-size: 14px; }
    #displayDetailFormModal .select2-selection__arrow { height: 34px !important; }
</style>
@section('back')
  <a href="{{ route('dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Home
  </a>
@endsection

<div class="pd-card">
    {{-- ===== Toolbar ===== --}}
    <div class="row g-2 align-items-center pb-3">
        <div class="col-12 col-xl-3">
            @if ($canManageInventoryType)
                <label class="op-chip" for="filter_inventory_type">
                    Inventory Type |
                    <select name="inventory_type" id="filter_inventory_type">
                        <option value="all">{{ ($canManageAllInventory ?? false) ? 'All Inventory' : 'All My Inventories' }}</option>
                        @foreach ($inventoryTypes as $inventoryType)
                            <option value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
        </div>

        <div class="col-12 col-xl-4 d-flex justify-content-center">
            <div class="op-search">
                <i class="fa fa-search"></i>
                <input type="text" id="search_input" placeholder="Search by sub-product name or display title" autocomplete="off">
            </div>
        </div>

        <div class="col-12 col-xl-5 d-flex justify-content-end align-items-center flex-wrap gap-2">
            <button type="button" class="pd-btn-outline" onclick="fetchTableData(1)">
                <i class="fas fa-filter"></i> Filter
            </button>
            <button type="button" class="pd-link" onclick="resetFilters()">
                <i class="fa-solid fa-xmark me-1"></i>Clear Filters
            </button>
            @if (auth()->user()->can('create product display settings') || auth()->user()->can('manage product display settings'))
                <span class="pd-divider"></span>
                <button type="button" class="green_button" onclick="openCreateModal()">
                    <i class="fas fa-plus"></i> Add Display Detail
                </button>
            @endif
        </div>
    </div>

    {{-- ===== Table (rows are added by renderTableRows) ===== --}}
    <div class="recent_order overflow-auto">
        <table class="table mb-0" id="product_display_table">
            <thead>
                <tr>
                    <th scope="col" class="table_header_text pd-col-icon"></th>
                    <th scope="col" class="table_header_text">Sub Product Name</th>
                    <th scope="col" class="table_header_text pd-col-count">Display Details Count</th>
                </tr>
            </thead>
            <tbody id="table_body">
                <!-- Dynamic Rows Loaded via AJAX -->
            </tbody>
        </table>
    </div>

    <!-- Pagination Controls -->
    <div id="pagination_container" class="d-flex justify-content-between align-items-center">
        <span id="pagination_info">Showing 0 to 0 of 0 entries</span>
        <div class="d-flex gap-1 align-items-center">
            <button id="pagination_prev" class="gray_button" disabled><i class="fa fa-chevron-left"></i></button>
            <div id="pagination_pages" class="d-flex gap-1"></div>
            <button id="pagination_next" class="gray_button" disabled><i class="fa fa-chevron-right"></i></button>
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
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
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
                        <input type="hidden" id="form-inventory-type-id" name="inventory_type_id" value="{{ $singleInventoryType->id ?? auth()->user()->getPrimaryInventoryTypeId() }}">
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

                <div class="modal-footer border-0 pt-0 px-4 pb-4">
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
                    ? `<span>${detail.product_price}</span>`
                    : `<span class="text-muted">-</span>`;

                const inventoryColHtml = canManageInventory
                    ? `<td scope="col" class="table_body_text_2">${detail.inventory_name}</td>`
                    : '';

                childRowsHtml += `
                    <tr class="variant-row" onclick="viewDetailModal(${detail.id}, event)">
                        <td scope="col" class="table_body_text_2 pd-col-icon"></td>
                        <td scope="col" class="table_body_text_2" style="width: 70px;">
                            <img src="${detail.product_main_image}" class="img-thumbnail-custom" alt="Thumbnail">
                        </td>
                        <td scope="col" class="table_body_text_2">${detail.product_name}</td>
                        ${inventoryColHtml}
                        <td scope="col" class="table_body_text_2 text-end">${priceBadge}</td>
                        <td scope="col" class="table_body_text_2 text-center" onclick="event.stopPropagation();">
                            <span class="pd-icons">
                                <button type="button" class="pd-icon" title="View Detail" onclick="viewDetailModal(${detail.id}, event)">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                                @if(auth()->user()->can('edit product display settings') || auth()->user()->can('manage product display settings'))
                                <button type="button" class="pd-icon" title="Edit" onclick="openEditModal(${detail.id})">
                                    <i class="fas fa-pen"></i>
                                </button>
                                @endif
                                @if(auth()->user()->can('delete product display settings') || auth()->user()->can('manage product display settings'))
                                <button type="button" class="pd-icon pd-icon-red" title="Delete" onclick="deleteDetail(${detail.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </span>
                        </td>
                    </tr>
                `;
            });

            const inventoryHeaderCol = canManageInventory ? `<th scope="col" class="sub_table_header_text">Inventory Name</th>` : '';

            const parentRowHtml = `
                <tr id="${parentRowId}" class="main-row" onclick="toggleRow('${subProductId}')">
                    <td scope="col" class="table_body_text_2 pd-col-icon">
                        <span class="expand-icon" id="expand_icon_${subProductId}"><i class="fa-solid fa-angle-right"></i></span>
                    </td>
                    <td scope="col" class="table_body_text_2">
                        <span class="pd-name">${item.sub_product_name}</span>
                        ${item.sub_product_no ? `<small class="text-muted ms-2">(${item.sub_product_no})</small>` : ''}
                    </td>
                    <td scope="col" class="table_body_text_2 pd-col-count">
                        ${item.details_count} Detail${item.details_count !== 1 ? 's' : ''}
                    </td>
                </tr>
                <tr id="${childContainerId}" class="expandable-row" style="display: none;">
                    <td colspan="3">
                        <table class="table mb-0 pd-nested">
                            <thead>
                                <tr>
                                    <th scope="col" class="sub_table_header_text pd-col-icon"></th>
                                    <th scope="col" class="sub_table_header_text">Image</th>
                                    <th scope="col" class="sub_table_header_text">Product Display Title</th>
                                    ${inventoryHeaderCol}
                                    <th scope="col" class="sub_table_header_text text-end">Display Price ($)</th>
                                    <th scope="col" class="sub_table_header_text text-center" style="width: 140px;">Actions</th>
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
