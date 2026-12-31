@extends('layouts.app')

@section('content')

    <style>
        /* ===== Barcode Generator ===== */
        .bc-card { background: #fff; border-radius: 6px; padding: 12px 16px; min-height: calc(100vh - 120px); }

        /* Filter chips + search */
        .op-chip {
            --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
            display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
            background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px; font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
        }
        .op-chip:focus-within { border-color: #47D6B6; }
        .op-chip select { appearance: none; border: 0; outline: 0; max-width: 170px; padding: 0 14px 0 0; font-size: 13px; color: #333F48; cursor: pointer; background: var(--chev) right center / 9px no-repeat; }
        .op-search { position: relative; width: 100%; max-width: 340px; }
        .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 15px; }
        .op-search input { width: 100%; padding: 6px 6px 6px 24px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 14px; color: #14191D; }
        .op-search input:focus { border-bottom-color: #47D6B6; }

        /* Table */
        .bc-table { min-width: 900px; margin: 0; }
        .bc-table > :not(:first-child) { border-top: 0 !important; }
        .table_header_text { background: #6F6F6F !important; color: #fff !important; border: 0 !important; padding: 12px 10px !important; font-size: 13px; font-weight: 600; text-transform: uppercase; white-space: nowrap; vertical-align: middle; }
        .table_body_text_2 { color: #14191D !important; font-size: 14px; padding: 9px 10px !important; border: 0 !important; vertical-align: middle !important; background-color: unset !important; }
        .main-row { cursor: pointer; border-bottom: 1px solid #ECEDEE; }
        .main-row:hover > td { background-color: #FAFBFB !important; }
        .bc-img { width: 40px; height: 40px; object-fit: cover; border-radius: 4px; }
        .bc-name { font-weight: 600; }

        /* Action: eye icon (same "View Variants" link as before) */
        .action-link { display: inline-block; padding: 2px 6px; color: #8A9198; font-size: 16px; text-decoration: none; }
        .action-link:hover { color: #14191D; }
        .action-link .bc-link-text { display: none; }

        /* Pagination (buttons are made by updatePaginationControls) */
        #pagination_container { padding: 14px 0 2px; }
        #pagination_info { font-size: 13px; color: #8A9198; }
        #pagination_container button { min-width: 30px; height: 30px; padding: 0 8px !important; background: none !important; border: 1px solid transparent !important; border-radius: 2px; box-shadow: none !important; color: #8A9198 !important; font-size: 13px; cursor: pointer; }
        #pagination_container button.green_button { background: #F4F5F6 !important; border-color: #D6D8DA !important; color: #14191D !important; cursor: default; }
        #pagination_container button:disabled { opacity: .4; cursor: default; }

        /* Desktop: mobile-only parts hidden */
        .bc-mobile-head, .bc-mobile-clear, .bc-mobile-filter { display: none; }

        /* =====================================================================
           MOBILE ONLY (up to 767px) — Figma "Barcode Generator" mobile design.
           ===================================================================== */
        @media (max-width: 767.98px) {
            .bc-mobile-head { display: block; margin: 0 12px; padding: 16px 0 12px; font-size: 18px; font-weight: 600; color: #14191D; }
            body .bc-card { min-height: 0; margin: 0 12px; padding: 0; background: transparent; }
            .bc-toolbar { margin: 0 !important; padding-bottom: 0 !important; --bs-gutter-x: 0; --bs-gutter-y: 12px; }
            .bc-toolbar > [class*="col"] { padding: 0 !important; }

            /* filter card: 2 boxes, then Clear Filters + Filter */
            body .bc-card .bc-toolbar > .bc-filters {
                display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px !important;
                padding: 10px !important; border-radius: 8px; background: #fff !important; box-shadow: 0 2px 8px rgba(20, 25, 29, .08);
            }
            body .bc-card .bc-filters .op-chip {
                position: relative; display: flex; min-width: 0 !important; height: 30px; margin: 0; padding: 0 !important;
                border: 1px solid #D6D8DA; border-radius: 4px; background: #fff; font-size: 0 !important; overflow: hidden;
            }
            body .bc-card .bc-filters .op-chip select {
                field-sizing: fixed; flex: 1 1 auto !important; width: 100% !important; min-width: 0 !important; max-width: none !important; height: 100%;
                padding: 0 24px 0 8px !important; font-size: 12px !important; color: #14191D;
                background-position: right 8px center !important; background-size: 9px !important;
            }
            body .bc-card .bc-filters .op-chip::before {
                position: absolute; left: 1px; top: 1px; bottom: 1px; right: 26px; z-index: 1; display: flex; align-items: center;
                padding: 0 8px; background: #fff; font-size: 12px; color: #8A9198; pointer-events: none;
            }
            body .bc-card .bc-filters .bc-chip-type::before { content: "Inventory Type"; }
            body .bc-card .bc-filters .bc-chip-stock::before { content: "Stock Filter"; }
            body .bc-card .bc-filters .op-chip.op-has-value::before { display: none; }
            .bc-filters .bc-mobile-clear, .bc-filters .bc-mobile-filter {
                display: inline-flex; align-items: center; justify-content: center; height: 32px; padding: 0 10px; border-radius: 4px; font-size: 12px;
            }
            .bc-filters .bc-mobile-clear { border: 1px solid #D6D8DA; background: #fff; color: #14191D; }
            .bc-filters .bc-mobile-filter { border: 1px solid #14191D; background: #14191D; color: #fff; font-weight: 600; }

            /* search card */
            .bc-toolbar > .bc-search-col { padding: 12px !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08); }
            .bc-search-col .op-search { max-width: none; }
            .bc-search-col .op-search i { left: 12px; font-size: 13px; color: #5C656D; }
            .bc-search-col .op-search input { height: 36px; padding: 0 10px 0 32px; border: 1px solid #E1E3E5; border-radius: 6px; background: #F4F5F6; font-size: 12px; }

            /* products: one card each */
            .bc-card > .overflow-auto { overflow: visible !important; margin-top: 12px; }
            body .bc-table { display: block; min-width: 0; }
            .bc-table > thead { display: none; }
            .bc-table > tbody { display: block; }
            body #barcode_products > tr.main-row {
                display: grid; grid-template-columns: 48px minmax(0, 1fr) auto; column-gap: 10px; row-gap: 2px; align-items: center;
                margin-bottom: 10px; padding: 10px 12px; border: 0 !important; border-radius: 8px; background: #fff; box-shadow: 0 2px 8px rgba(20, 25, 29, .08);
            }
            body #barcode_products > tr.main-row:hover > td { background-color: transparent !important; }
            body #barcode_products > tr.main-row > td { display: block; padding: 0 !important; font-size: 12px !important; }
            #barcode_products > tr.main-row > td:nth-child(1) { grid-column: 1; grid-row: 1 / span 2; align-self: start; }
            #barcode_products > tr.main-row .bc-img { width: 44px; height: 44px; }
            #barcode_products > tr.main-row > td:nth-child(2) { grid-column: 2; grid-row: 1; line-height: 1.35; font-weight: 600 !important; }
            #barcode_products > tr.main-row > td:nth-child(3) { grid-column: 2; grid-row: 2; align-self: start; }
            #barcode_products > tr.main-row > td:nth-child(7) { grid-column: 3; grid-row: 1; align-self: start; }
            #barcode_products .action-link { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; padding: 0; border: 1px solid #47D6B6; border-radius: 4px; color: #2fb698; font-size: 12px; }
            /* label (left) + value (right) rows */
            #barcode_products > tr.main-row > td:nth-child(n+4):nth-child(-n+6) { grid-column: 1 / -1; margin-top: 6px; text-align: right; word-break: break-word; }
            #barcode_products > tr.main-row > td:nth-child(4) { margin-top: 10px !important; }
            #barcode_products > tr.main-row > td:nth-child(n+4):nth-child(-n+6)::before { float: left; margin-right: 12px; color: #8A9198; }
            #barcode_products > tr.main-row > td:nth-child(4)::before { content: "Inventory"; }
            #barcode_products > tr.main-row > td:nth-child(5)::before { content: "Category"; }
            #barcode_products > tr.main-row > td:nth-child(6)::before { content: "Inventory Type"; }
            #barcode_products > tr:not(.main-row) { display: block; }
            #barcode_products > tr:not(.main-row) > td { display: block; }

            /* pagination */
            #pagination_container { flex-direction: column; gap: 8px; }
            #pagination_pages { flex-wrap: wrap; justify-content: center; }
        }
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

    {{-- Mobile only: page title (the top bar hides it on phones) --}}
    <div class="bc-mobile-head">Barcode Generator</div>

    <div class="bc-card">
        {{-- ===== Toolbar ===== --}}
        <div class="row g-2 align-items-center pb-3 bc-toolbar">
            <div class="col-12 col-md-7 d-flex flex-wrap align-items-center gap-2 bc-filters">
                <label class="op-chip bc-chip-type" for="inventory_type">
                    Inventory Type |
                    <select name="inventory_type" id="inventory_type">
                        <option value="">All Inventory</option>
                        @foreach ($inventoryTypes as $inventoryType)
                            <option value="{{ $inventoryType->id }}">{{ $inventoryType->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="op-chip bc-chip-stock" for="stock_filter">
                    Stock Filter |
                    <select name="stock_filter" id="stock_filter">
                        <option value="all">All Products</option>
                        <option value="in_stock" selected>Stock Products</option>
                        <option value="out_of_stock">No Stock Products</option>
                    </select>
                </label>
                {{-- mobile only: clear the filters / run the search again --}}
                <button type="button" class="bc-mobile-clear" id="bc_mobile_clear"><i class="fa-solid fa-xmark me-1"></i>Clear Filters</button>
                <button type="button" class="bc-mobile-filter" id="bc_mobile_filter"><i class="fa-solid fa-filter me-1"></i>Filter</button>
            </div>
            <div class="col-12 col-md-5 d-flex justify-content-md-end bc-search-col">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="search_input" placeholder="Product Search" autocomplete="off">
                </div>
            </div>
        </div>

        {{-- ===== Table (rows are added by loadProducts) ===== --}}
        <div class="overflow-auto">
            <table class="table bc-table">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text" style="width: 110px;">Product Image</th>
                        <th scope="col" class="table_header_text">Product</th>
                        <th scope="col" class="table_header_text">Product Code</th>
                        <th scope="col" class="table_header_text">Inventory</th>
                        <th scope="col" class="table_header_text">Category</th>
                        <th scope="col" class="table_header_text">Inventory Type</th>
                        <th scope="col" class="table_header_text text-center" style="width: 90px;">Action</th>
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
        <div id="pagination_container" class="d-flex justify-content-between align-items-center">
            <span id="pagination_info">Showing 0 to 0 of 0 entries</span>
            <div class="d-flex gap-1 align-items-center">
                <button id="pagination_prev" class="gray_button" disabled><i class="fa fa-chevron-left"></i></button>
                <div id="pagination_pages" class="d-flex gap-1 align-items-center"></div>
                <button id="pagination_next" class="gray_button" disabled><i class="fa fa-chevron-right"></i></button>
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

            // ===== Mobile only (UI) =====
            // The filter name shows inside an empty filter box, like a placeholder
            function bcMarkFilledFilters() {
                $('.bc-filters .op-chip').each(function () {
                    var v = $(this).find('select').val();
                    $(this).toggleClass('op-has-value', !!v && v !== 'all');
                });
            }
            $('#inventory_type, #stock_filter').on('change', bcMarkFilledFilters);
            bcMarkFilledFilters();
            // Filter: load the list again with the chosen filters
            $('#bc_mobile_filter').on('click', function () { loadProducts(1); });
            // Clear Filters: back to the page's starting filters
            $('#bc_mobile_clear').on('click', function () {
                $('#inventory_type').val('');
                $('#stock_filter').val('in_stock');
                $('#search_input').val('');
                bcMarkFilledFilters();
                loadProducts(1);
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
                                <img src="${product.image}" alt="${product.product_name}" class="bc-img" onerror="this.src='${product.default_image}'">
                            </td>
                            <td class="table_body_text_2 bc-name">${product.product_name}</td>
                            <td class="table_body_text_2" style="white-space: nowrap;">${product.sub_product_no || product.product_no || 'N/A'}</td>
                            <td class="table_body_text_2">${product.inventory}</td>
                            <td class="table_body_text_2">${product.category || 'N/A'}</td>
                            <td class="table_body_text_2">${product.vendor}</td>
                            <td class="table_body_text_2 text-center">
                                <a href="{{ url('barcodes') }}/${product.id}/variants" class="action-link" title="View Variants">
                                    <i class="fa-regular fa-eye"></i><span class="bc-link-text"> View Variants</span>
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
