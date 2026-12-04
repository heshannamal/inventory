<style>
    .image_width_logo {
        width:auto !important;
        height: 35px;
    }
    .bar_search_icon {
        padding: 6px 11px;
        border: 1px solid gray;
        border-radius: 50%;
    }
    .top_nav_bar {
        position: sticky;
        top: 0;
        z-index: 1000;

        background: #F9F9F9;
        padding: 10px 0;
    }
    /* Overlay background */
.search_overlay {
    position: fixed;
    top: 0;
    left: -14%;
    width: 100%;
    height: 100%;

    /* background: rgba(0,0,0,0.5); */
    backdrop-filter: blur(5px);

    display: none;
    justify-content: center;
    align-items: flex-start;

    z-index: 2000;
}

/* Search box */
.search_box {
    background: #fff;
    width: 500px;
    margin-top: 100px;
    border-radius: 10px;
    padding: 15px;
    box-shadow: 0px 2px 4px 1px #00000040;
}

/* Input */
.search_box input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    outline: none;
}

/* Results */
.search_results {
    margin-top: 10px;
    max-height: 300px;
    overflow-y: auto;
}

/* Result item */
.search_item {
    padding: 8px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
}

.search_item:hover {
    background: #f5f5f5;
}

.disabled_item {
    opacity: 0.5;
    pointer-events: none;
}
.cart_item button {
    width: 20px;
    height: 23px;
    padding: 0;
}

.cart_item span {
    min-width: 20px;
    text-align: center;
}
.logo_icon {
    padding-bottom: 6px;
}


.product_popup_overlay{
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 99999;

    display: none;
    align-items: center;
    justify-content: center;
}

.product_popup_box{

    width:450px;
    max-width:95%;

    background:#fff;

    border-radius:16px;

    padding:25px;

    position:relative;

    display:flex;
    flex-direction:column;
}

/* CENTER CONTENT AREA */
.popup_middle_content{

    flex:1;

    display:flex;
    flex-direction:column;

    justify-content:center;
}

.size_box_wrapper{
    display:flex;
    flex-wrap:wrap;
    gap:5px;
}

.size_box{
    padding: 4px 12px;
    border:1px solid #d5d5d5;
    border-radius: 4px;

    display:flex;
    align-items:center;
    justify-content:center;

    cursor:pointer;

    font-weight:600;
    font-size:13px;

    transition:all 0.2s ease;

    background:#fff;
}

.size_box:hover{
    border: 1px solid rgb(193, 193, 193);
    color:#BA0009;
}

.size_box.active{
    background: rgb(193, 193, 193);
    color:#fff;
    border: 1px solid rgb(193, 193, 193);
}

.color_box_wrapper{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.color_box{
    /* min-width:70px;
    height:45px; */
    /* padding:0 10px; */

    border:1px solid #ddd;
    border-radius:10px;

    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;

    cursor:pointer;

    font-size:12px;
    font-weight:600;

    background:#fff;

    transition:0.2s ease;
}

.color_box:hover{
    border-color:#000000;
}

.color_box.active{
    border:0.5px solid #000000;
}

.qty_wrapper{
    display:flex;
    align-items:center;
    gap:10px;
}

.qty_btn{
    width: 30px;

    border:none;
    border-radius:4px;

    background:#f1f1f1;

    font-size:15px;
    font-weight:600;

    cursor:pointer;

    transition:0.2s ease;
}

.qty_btn:hover{
    background:#9f9f9f;
    color:#fff;
}

.qty_input{
    height:30px;

    text-align:center;

    border:1px solid #ddd;
    border-radius:4px;
    font-size: 14px;
    outline:none;
}
.qty_wrapper,
.size_box_wrapper,
.color_box_wrapper{

    justify-content:center;
}

.product_popup_box label{

    width:100%;
    text-align:center;

    font-weight:600;
}

/* POS SHOP STATUS & QUICK OPEN/CLOSE */
.pos-topbar-shop-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: nowrap;
}

.pos-shop-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.pos-shop-pill-open {
    background: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
}

.pos-shop-pill-pending {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
}

.pos-shop-pill-closed {
    background: #e2e8f0;
    color: #334155;
    border: 1px solid #cbd5e1;
}

.pos-shop-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #16a34a;
    display: inline-block;
    box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.2);
}

.pos-shop-action-btn {
    border: none;
    border-radius: 8px;
    padding: 7px 14px;
    font-size: 12px;
    font-weight: 700;
    color: #fff;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.pos-shop-btn-open {
    background: #198754;
}

.pos-shop-btn-open:hover {
    background: #146c43;
    transform: translateY(-1px);
}

.pos-shop-btn-close {
    background: #b34646;
}

.pos-shop-btn-close:hover {
    background: #923535;
    transform: translateY(-1px);
}

</style>


<div class="row align-items-center d-flex justify-content-between" style="margin: unset; gap: 10px;">

    <!-- Left (Logo) -->
    <div class="col-lg-auto padding_unset logo_icon">
        <img src="{{ asset('assets') }}/pos/logo/logo_dark.png"
             alt="image"
             class="image_width_logo">
    </div>

    <!-- Center (Search) -->
    <div class="col-lg search_section_hide">

        <div class="d-flex align-items-center gap-3">

            <!-- 🔍 Search Input Always Visible -->
            <div style="position: relative; width: 100%;">

                <i class="fa-solid fa-magnifying-glass"
                style="
                        position:absolute;
                        left:12px;
                        top:50%;
                        transform:translateY(-50%);
                        color:#999;
                        font-size:13px;
                ">
                </i>

                <input type="text"
                    id="searchInput"
                    placeholder="Search products..."
                    style="
                            width: 100%;
                            height:40px;
                            border-radius:8px;
                            border:1px solid #ddd;
                            padding-left:38px;
                            padding-right:15px;
                            outline:none;
                            font-size:14px;
                    ">
            </div>

        </div>

        <!-- Results Dropdown -->
        <div class="search_results"
            id="searchResults"
            style="
                position:absolute;
                right:0;
                max-height:400px;
                overflow-y:auto;
                background:white;
                border-radius:10px;
                box-shadow:0 5px 20px rgba(0,0,0,0.1);
                z-index:999;
                display:none;
                width: 100%;
            ">
        </div>

    </div>

    <!-- Right (Shop Open / Close Quick Control) -->
    <div class="col-auto ms-auto padding_unset">
        @php
            $__topbarState = \App\Services\DailyBalanceService::getTodayState();
        @endphp
        <div class="pos-topbar-shop-bar" id="topbarDailyBalanceBar">
            @if ($__topbarState === 'open')
                <span class="pos-shop-pill pos-shop-pill-open">
                    <span class="pos-shop-dot"></span> Shop Open
                </span>
                <button type="button" class="pos-shop-action-btn pos-shop-btn-close" onclick="openCloseShopModal()">
                    <i class="fa-solid fa-store-slash"></i> <span>Close Shop</span>
                </button>
            @elseif ($__topbarState === 'closed')
                <a href="{{ route('dailyBalance') }}" class="pos-shop-pill pos-shop-pill-closed" style="text-decoration:none;">
                    <i class="fa-solid fa-lock"></i> Day Closed
                </a>
            @else
                <span class="pos-shop-pill pos-shop-pill-pending">
                    <i class="fa-solid fa-circle-exclamation"></i> Shop Closed
                </span>
                <button type="button" class="pos-shop-action-btn pos-shop-btn-open" onclick="openShopModal()">
                    <i class="fa-solid fa-door-open"></i> <span>Open Shop</span>
                </button>
            @endif
        </div>
    </div>
</div>


<div class="product_popup_overlay" id="productPopup">

    <div class="product_popup_box">

        <div class="d-flex justify-content-between mb-3">
            <h5>Select Options</h5>

            <span id="closePopup"
                  style="cursor:pointer;">
                <i class="fa-solid fa-xmark"></i>
            </span>
        </div>

        <div class="popup_middle_content">

            <!-- PRODUCT -->
            <div class="mb-3 text-center">

                <strong id="popupProductName"></strong>

            </div>

            <!-- QTY -->
            <div class="mb-4">

                <label class="mb-2">Quantity</label>

                <div class="qty_wrapper">

                    <button type="button"
                            class="qty_btn"
                            id="decreaseQty">

                        -

                    </button>

                    <input type="number"
                           id="popupQty"
                           class="qty_input"
                           value="1"
                           min="1">

                    <button type="button"
                            class="qty_btn"
                            id="increaseQty">

                        +

                    </button>

                </div>

            </div>

            <!-- SIZE -->
            <div class="mb-4">

                <label class="mb-2">Select Size</label>

                <div class="size_box_wrapper"
                     id="popupSizeContainer">

                </div>

            </div>

            <!-- COLOR -->
            <div class="mb-3">

                <label class="mb-2 color_label"
                       id="colorLabel"
                       style="display:none;">

                    Select Color

                </label>

                <div class="color_box_wrapper"
                     id="popupColorContainer">

                </div>

            </div>

        </div>

        <button class="checkout_btn w-100"
                id="confirmAddToCart">

            ADD TO CART

        </button>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {

    const input   = $('#searchInput');
    const results = $('#searchResults');
    const overlay = $('#searchOverlay');

    // Search (AJAX)
    let typingTimer;

    input.on('keyup', function () {

        clearTimeout(typingTimer);

        let query = $(this).val();

        if (query.length < 2) {
            results.hide();
            results.html('');
            return;
        }

        results.show();

        // debounce
        typingTimer = setTimeout(function () {

            $.ajax({
                url: "{{ route('searchPosProducts') }}",
                method: 'GET',
                data: {
                    q: query
                },

                success: function (data) {
                    console.log(data);
                    let html = '';

                    if (data.length === 0) {

                        html = `
                            <div class="search_item p-2">
                                No results found
                            </div>
                        `;

                    } else {

                        $.each(data, function (index, item) {

                            let img = item.mockup_img_1
                                ? `https://encr.co/assets/${item.mockup_img_1}`
                                : 'assets/img/products/default-loading.gif';

                            // 🔥 Stock badge
                            let stockBadge = item.is_available
                                ? `<span style="color:green; font-size:12px;">
                                        In Stock (${item.stock_qty})
                                </span>`
                                : `<span style="color:red; font-size:12px;">
                                        Out of Stock
                                </span>`;

                            // 🔥 Disable class
                            let disabledClass = item.is_available
                                ? ''
                                : 'disabled_item';

                            html += `
                                <div class="search_item ${disabledClass}"
                                    data-id="${item.id}"
                                    data-name="${item.product_name}"
                                    data-img="${img}"
                                    data-stock="${item.stock_qty}"
                                    data-price="${item.default_price}"

                                    style="
                                        display:flex;
                                        align-items:center;
                                        gap:10px;
                                        padding:10px;
                                        cursor:pointer;
                                        border-bottom:1px solid #f1f1f1;
                                        ${!item.is_available ? 'opacity:0.6; pointer-events:none;' : ''}
                                    ">

                                    <!-- Image -->
                                    <div style="position:relative;">

                                        <img src="${img}"
                                            style="
                                                width:45px;
                                                height:45px;
                                                object-fit:cover;
                                                border-radius:6px;
                                            "
                                            onerror="this.src='{{ asset('assets/img/products/default_product.png') }}'">

                                        ${!item.is_available ? `
                                            <div style="
                                                position:absolute;
                                                top:0;
                                                left:0;
                                                width:45px;
                                                height:45px;
                                                background:rgba(0,0,0,0.6);
                                                color:#fff;
                                                font-size:10px;
                                                display:flex;
                                                align-items:center;
                                                justify-content:center;
                                                border-radius:6px;
                                            ">
                                                OUT
                                            </div>
                                        ` : ''}

                                    </div>

                                    <!-- Details -->
                                    <div>

                                        <div style="font-size:14px;">
                                            ${item.product_name}
                                        </div>

                                        <small>
                                            ${stockBadge}
                                        </small>

                                    </div>

                                </div>
                            `;
                        });
                    }

                    results.html(html).show();
                },

                error: function () {

                    results.html(`
                        <div class="search_item p-2">
                            Error loading results
                        </div>
                    `).show();
                }
            });

        }, 300);

    });


});

// =========================
// SEARCH ITEM CLICK
// =========================

$(document).on('click', '.search_item', function () {

    let productId = $(this).data('id');

    // SEARCH RESULTS ARRAY EKE PRODUCT EKA HOYANNA
    let selectedItem = products.find(p => {

        let product = p.data;

        let id = p.type === 'product'
            ? (product.product_id ?? product.id)
            : (product.sub_product_id ?? product.id);

        return String(id) === String(productId);

    });

    if (!selectedItem) {
        posAlert('error', 'Product Not Found', 'The selected product could not be found.');
        return;
    }

    let product = selectedItem.data;

    let stocks = product.master_stock || [];

    selectedProductData = {

        id: productId,

        name:
            product.show_in_catalog_name ||
            product.product_name,

        img: product.mockup_img_1
            ? `https://encr.co/assets/${product.mockup_img_1}`
            : 'assets/img/products/product_default_image.jpg',

        price: Number(product.default_price ?? 0),

        stocks: stocks
    };

    // RESET
    selectedSizeId = null;
    selectedColorId = null;

    $('#popupProductName').text(
        selectedProductData.name
    );

    $('#popupQty').val(1);

    $('#popupSizeContainer').html('');
    $('#popupColorContainer').html('');

    $('#colorLabel').hide();

    // =========================
    // UNIQUE SIZES
    // =========================

    let uniqueSizes = [];

    stocks.forEach(stock => {

        if (!uniqueSizes.find(s => s.id == stock.size_id)) {

            uniqueSizes.push({

                id: stock.size_id,

                name:
                    stock.size?.size_name ||
                    stock.size_name ||
                    'Size'
            });
        }
    });

    // =========================
    // SIZE ORDER
    // =========================

    const sizeOrder = [
        'YXS', 'YS', 'YM', 'YL', 'YXL',
        'AXS', 'AS', 'AM', 'AL', 'AXL',
        'AXXL', 'A2XL', 'A3XL', 'A4XL'
    ];

    // =========================
    // SIZE MAP
    // =========================

    const sizeMap = {

        'Youth': 'Y',
        'Adult': 'A',

        'XSmall': 'XS',
        'Small': 'S',
        'Medium': 'M',
        'Large': 'L',

        'XLarge': 'XL',
        'XXLarge': 'XXL',

        '2XLarge': '2XL',
        '3XLarge': '3XL',
        '4XLarge': '4XL'
    };

    // =========================
    // SHORT NAME CREATE
    // =========================

    uniqueSizes = uniqueSizes.map(size => {

        let words = size.name.split(' ');

        let shortName = words.map(word => {

            return sizeMap[word] || word.charAt(0);

        }).join('');

        return {
            ...size,
            short_name: shortName
        };

    });

    // =========================
    // SORT
    // =========================

    uniqueSizes.sort((a, b) => {

        return sizeOrder.indexOf(a.short_name)
            - sizeOrder.indexOf(b.short_name);

    });

    // =========================
    // DISPLAY SIZE BOXES
    // =========================

    uniqueSizes.forEach(size => {

        $('#popupSizeContainer').append(`

            <div class="size_box"
                 data-id="${size.id}"
                 data-name="${size.name}">

                ${size.short_name}

            </div>

        `);

    });

    // =========================
    // NO SIZE PRODUCTS
    // =========================

    if (uniqueSizes.length === 0) {

        selectedSizeId = 'no_size';

        $('#popupSizeContainer').html(`

            <div class="size_box active"
                 style="
                    pointer-events:none;
                    background:#BA0009;
                    color:#fff;
                 ">

                FREE

            </div>

        `);

        // COLORS LOAD
        loadColorsForSize(null);
    }

    // SHOW POPUP
    $('#productPopup').css('display', 'flex');

    // HIDE SEARCH RESULTS
    $('#searchResults').hide();

});


// =========================
// LOAD COLORS FUNCTION
// =========================

function loadColorsForSize(sizeId = null) {

    $('#popupColorContainer').html('');

    let filtered = selectedProductData.stocks.filter(stock => {

        // NO SIZE PRODUCTS
        if (sizeId === null) {
            return true;
        }

        return String(stock.size_id) === String(sizeId);

    });

    let uniqueColors = [];

    filtered.forEach(stock => {

        let colorHex = stock.color?.hex ?? null;

        // NO COLOR
        if (!stock.color_master_id || !colorHex) {
            return;
        }

        if (!uniqueColors.find(c => c.id == stock.color_master_id)) {

            uniqueColors.push({

                id: stock.color_master_id,
                hex: colorHex

            });

        }

    });

    // SHOW LABEL
    if (uniqueColors.length > 0) {

        $('#colorLabel').show();

    } else {

        $('#colorLabel').hide();

        selectedColorId = 'no_color';
    }

    // DISPLAY COLORS
    uniqueColors.forEach(color => {

        $('#popupColorContainer').append(`

            <div class="color_box"
                 data-id="${color.id}"
                 data-hex="${color.hex}">

                <span style="
                    width:18px;
                    height:18px;
                    border-radius:50%;
                    background:#${color.hex};
                    display:inline-block;
                    border:1px solid #ccc;
                "></span>

            </div>

        `);

    });

}

</script>
