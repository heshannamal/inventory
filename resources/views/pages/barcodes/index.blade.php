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
            /* border-radius: 5px; */
            color: #5C656D;
        }

        .green_button {
            background-color: #bfbfbf;
            padding: 5px 10px;
            box-shadow: 0px 3px 16px 0px #196F6F29;
            /* border-radius: 5px; */
            color: #494949;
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
            background-color: unset !important;
        }

        .main-row {
            cursor: pointer;
            transition: background-color 0.15s ease-in-out;
        }

        .main-row:hover {
            background-color: #f8f9fa !important;
        }

        .action-link {
            color: #47D6B6;
            text-decoration: none;
            font-weight: 500;
        }

        .action-link:hover {
            color: #36b094;
            text-decoration: underline;
        }

        /* Pagination CSS */
        .page-link {
            padding: 3px 10px !important;
            color: #999 !important;
            background-color: #ffffff !important;
        }
        .page-item.active .page-link {
            z-index: 3;
            color: #999 !important;
            background-color: #eeeeee !important;
            border: .5px solid #ababab;
        }
        .pagination-sm .page-item:first-child .page-link {
            border-top-left-radius: unset;
            border-bottom-left-radius: unset;
        }
        .pagination-sm .page-item:last-child .page-link {
            border-top-right-radius: unset;
            border-bottom-right-radius: unset;
        }
        .pagination-sm {
            gap: 7px;
        }
         /* End Pagination CSS */

    </style>

    @section('topic')
        <div>
            <span class="top_topic_text">Barcode Generator</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('dashboard') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Home
        </a>
    @endsection

    <div class="col-lg-12" style="">
        <div class="card main_filter_card" style="padding: 10px;">
            <div class="row align-items-center py-2 px-1 border-bottom" style="border-color: #D6D8DA !important; margin: 0; gap: 10px 0;">

                <div class="col-12 col-md-8 col-lg-7 d-flex flex-wrap align-items-center gap-2">
                    <div class="filter_card d-flex align-items-center gap-2 py-1 px-3">
                        <span class="filter_text">Inventory Type |</span>
                        <select class="filter_text border-0 bg-transparent" name="inventory_type" id="inventory_type" style="outline: none;">
                            <option class="filter_text" value="">All Inventory</option>
                            @foreach ($inventoryTypes as $inventoryType)
                                <option class="filter_text" value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter_card d-flex align-items-center gap-2 py-1 px-3">
                        <span class="filter_text">Stock Filter |</span>
                        <select class="filter_text border-0 bg-transparent" name="stock_filter" id="stock_filter" style="outline: none;">
                            <option class="filter_text" value="all">All Products</option>
                            <option class="filter_text" value="in_stock" selected>Stock Products</option>
                            <option class="filter_text" value="out_of_stock">No Stock Products</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-5">
                    <div class="search-container position-relative w-100">
                        <i class="fa fa-search position-absolute" style="font-size: 16px; color: #B3B3B3; left: 15px; top: 50%; transform: translateY(-50%); z-index: 2;"></i>
                        <input type="text" id="search_input" class="form-control" placeholder="Search products..." style="font-size: 12px; padding-left: 40px; position: relative; z-index: 1; color: #333; height: 36px; border-radius: 20px;">
                    </div>
                </div>
            </div>

            <div style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" style="min-width: 100%;">
                    <thead>
                        <tr>
                            <th scope="col" class="table_header_text" style="width: 60px;">Image</th>
                            <th scope="col" class="table_header_text">Product</th>
                            <th scope="col" class="table_header_text">Product Code</th>
                            <th scope="col" class="table_header_text">Inventory</th>
                            <th scope="col" class="table_header_text">Category</th>
                            <th scope="col" class="table_header_text">Inventory Type</th>
                            <th scope="col" class="table_header_text" style="width: 120px; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="barcode_products">
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 30px; color: #777;">Loading products...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Controls -->
            <div id="pagination_container" style="padding: 15px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #D6D8DA;">
                <div class="pagination-info" style="font-size: 12px; color: #5C656D;">
                    <span id="pagination_info">Showing 0 to 0 of 0 entries</span>
                </div>
                <div class="pagination-controls" style="display: flex; gap: 5px; align-items: center;">
                    <button id="pagination_prev" class="gray_button" style="padding: 4px 11px; cursor: pointer;" disabled>&laquo;</button>
                    <div id="pagination_pages" style="display: flex; gap: 5px;"></div>
                    <button id="pagination_next" class="gray_button" style="padding: 4px 11px; cursor: pointer;" disabled>&raquo;</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Load products via AJAX on startup
            loadProducts(1);

            // Filter changes
            $('#inventory_type, #stock_filter').on('change', function () {
                loadProducts(1);
            });

            // Debounced Search input
            var searchTimeout;
            $('#search_input').on('keyup', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function () {
                    loadProducts(1);
                }, 500);
            });

            // Pagination Prev/Next wiring
            $('#pagination_prev').on('click', function () {
                if (paginationData && paginationData.current_page > 1) {
                    loadProducts(paginationData.current_page - 1);
                }
            });

            $('#pagination_next').on('click', function () {
                if (paginationData && paginationData.has_more_pages) {
                    loadProducts(paginationData.current_page + 1);
                }
            });
        });

        let currentPage = 1;
        let paginationData = null;

        function loadProducts(page = 1) {
            currentPage = page;
            const tbody = $('#barcode_products');
            const search = $('#search_input').val();
            const inventory_type = $('#inventory_type').val();
            const stock_filter = $('#stock_filter').val();
            const perPage = 10;

            tbody.html('<tr><td colspan="7" class="text-center" style="padding: 30px; color: #777;"><i class="fas fa-spinner fa-spin"></i> Loading products...</td></tr>');

            const url = `{{ route('barcodes.api.products') }}?search=${encodeURIComponent(search)}&inventory_type=${inventory_type}&stock_filter=${stock_filter}&page=${page}&per_page=${perPage}`;

            fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success' && data.data) {
                    paginationData = data.pagination;
                    updatePaginationControls();
                    tbody.empty();

                    if (data.data.length === 0) {
                        tbody.html('<tr><td colspan="7" class="text-center" style="padding: 30px; color: #777;">No products found.</td></tr>');
                        return;
                    }

                    data.data.forEach(product => {
                        const tr = $('<tr></tr>').addClass('main-row');
                        tr.attr('data-id', product.id);

                        // Clicking row navigates to variant page
                        tr.on('click', function(e) {
                            if (e.target.tagName !== 'A' && e.target.closest('a') === null) {
                                window.location.href = `{{ url('barcodes') }}/${product.id}/variants`;
                            }
                        });

                        const rowContent = `
                            <td class="table_body_text_2">
                                <img src="${product.image}" alt="${product.product_name}" style="object-fit: cover; border-radius: 8px; width: 40px; height: 40px;" onerror="this.src='${product.default_image}'">
                            </td>
                            <td class="table_body_text_2" style="font-weight: 500; max-width: 250px; white-space: normal; word-wrap: break-word;">
                                ${product.product_name}
                            </td>
                            <td class="table_body_text_2">${product.sub_product_no || product.product_no || 'N/A'}</td>
                            <td class="table_body_text_2">${product.inventory}</td>
                            <td class="table_body_text_2">${product.category || 'N/A'}</td>
                            <td class="table_body_text_2">${product.vendor}</td>
                            <td class="table_body_text_2" style="text-align: center;">
                                <a href="{{ url('barcodes') }}/${product.id}/variants" class="action-link">
                                    <i class="fas fa-barcode" style="margin-right: 5px;"></i> View Variants
                                </a>
                            </td>
                        `;
                        tr.html(rowContent);
                        tbody.append(tr);
                    });
                } else {
                    tbody.html('<tr><td colspan="7" class="text-center" style="padding: 30px; color: red;">Error loading products: ' + (data.message || 'Unknown error') + '</td></tr>');
                }
            })
            .catch(error => {
                console.error('AJAX error loading products:', error);
                tbody.html('<tr><td colspan="7" class="text-center" style="padding: 30px; color: red;">Connection error. Please try again.</td></tr>');
            });
        }

        function updatePaginationControls() {
            if (!paginationData) {
                $('#pagination_container').hide();
                return;
            }

            $('#pagination_container').show();

            const infoText = `Showing ${paginationData.from || 0} to ${paginationData.to || 0} of ${paginationData.total || 0} entries`;
            $('#pagination_info').text(infoText);

            $('#pagination_prev').prop('disabled', paginationData.current_page === 1);
            $('#pagination_next').prop('disabled', !paginationData.has_more_pages);

            const pagesContainer = $('#pagination_pages');
            pagesContainer.empty();

            const currentPage = paginationData.current_page;
            const lastPage = paginationData.last_page;
            const maxPagesToShow = 5;

            let startPage = Math.max(1, currentPage - Math.floor(maxPagesToShow / 2));
            let endPage = Math.min(lastPage, startPage + maxPagesToShow - 1);

            if (endPage - startPage < maxPagesToShow - 1) {
                startPage = Math.max(1, endPage - maxPagesToShow + 1);
            }

            if (startPage > 1) {
                const firstBtn = $('<button></button>').addClass('gray_button').css('cursor', 'pointer').text('1');
                firstBtn.on('click', () => loadProducts(1));
                pagesContainer.append(firstBtn);

                if (startPage > 2) {
                    pagesContainer.append($('<span></span>').text('...').css('padding', '0 5px'));
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                const pageBtn = $('<button></button>');
                if (i === currentPage) {
                    pageBtn.addClass('green_button').text(i);
                } else {
                    pageBtn.addClass('gray_button').css('cursor', 'pointer').text(i);
                    pageBtn.on('click', () => loadProducts(i));
                }
                pagesContainer.append(pageBtn);
            }

            if (endPage < lastPage) {
                if (endPage < lastPage - 1) {
                    pagesContainer.append($('<span></span>').text('...').css('padding', '0 5px'));
                }

                const lastBtn = $('<button></button>').addClass('gray_button').css('cursor', 'pointer').text(lastPage);
                lastBtn.on('click', () => loadProducts(lastPage));
                pagesContainer.append(lastBtn);
            }
        }
    </script>

@endsection
