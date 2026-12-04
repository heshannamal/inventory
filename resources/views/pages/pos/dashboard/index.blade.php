@extends('layouts.pos.app')

@section('posContent')

<style>
    /* .card_div {
        background-color: #e7e7e7;
        padding: 15px;
        border-radius: 8px;
        min-height: 15vh;

        display: flex;
        flex-direction: column;
        justify-content: space-between;

        transition: 0.3s;
        cursor: pointer;
    } */
    .discount_icon {
        padding: 3px 5px;
        border: 1px solid gray;
        border-radius: 50%;
        font-size: 12px;
    }
    .padding_8 {
        padding: 8px;
    }
    .card_link {
        text-decoration: none;
        color: inherit;
        display: block; /* makes full card clickable */
    }
    .card_link:hover .card_div {
        background-color: #dcdcdc;
        transform: translateY(-3px);
        color: gray;
        text-decoration: none;

    }

    .add_customer_btn {
        color: white;
        text-align: center;
        padding: 22px !important;
        border: 1px solid gray;
        border-radius: 8px;

        text-decoration: underline;
        text-decoration-color: white;
        text-underline-offset: 6px;
    }
    .add_customer_btn:hover {
        text-decoration-color: gray;
        color: gray;
    }




.card_div{
    background: #fff;
    border: 1px solid #ececec;
    border-radius: 8px;
    padding: 10px 10px;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 12px;

    transition: all .25s ease;
    cursor: pointer;

    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
}

.card_div:hover{
    transform: translateY(-4px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border-color: #dcdcdc;
}

.card_div i{
    font-size: 16px;
    color: #111;
}

.card_div span{
    font-size: 10px;
    font-weight: 600;
    color: #111;
    text-align: center;
}

/* 🔥 5 cards in one row */
.quick_action_wrapper{
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
    margin-top: 30px;
}

/* Tablet */
@media(max-width:1200px){
    .quick_action_wrapper{
        grid-template-columns: repeat(3, 1fr);
    }
}

/* Mobile */
@media(max-width:768px){
    .quick_action_wrapper{
        grid-template-columns: repeat(2, 1fr);
    }

    .card_div{
        height: 100px;
        padding: 15px 10px;
    }

    .card_div i{
        font-size: 16px;
    }

    .card_div span{
        font-size: 12px;
    }
}

.quick_action_wrapper{
    display:grid;
    grid-template-columns: repeat(5, 1fr);
    gap:15px;
    margin-top:30px;
}

.card_link{
    text-decoration:none;
}

.card_div{
    background:#fff;
    border-radius:18px;
    padding:18px 14px;
    height:115px;

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    gap:12px;

    border:1px solid #ececec;

    transition:0.25s ease;

    box-shadow:0 5px 18px rgba(0,0,0,0.04);
}

.card_div:hover{
    transform:translateY(-4px);
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.card_div i{
    font-size:24px;
    color:#111;
}

.card_div span{
    font-size:13px;
    font-weight:600;
    color:#111;
    text-align:center;
}

/* ================= PRODUCTS ================= */

.product_section{
    margin-top:35px;
    padding-bottom:30px;
}

.product_topic{
    font-size:22px;
    font-weight:700;
    margin:0;
}

.product_count{
    font-size:13px;
    color:#777;
    font-weight:500;
}

.product_grid{
    display:grid;
    grid-template-columns:repeat(4, 1fr);
    gap:18px;
}

/* PRODUCT CARD */

.product_card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;

    border:1px solid #efefef;

    transition:0.25s ease;

    cursor:pointer;

    box-shadow:0 5px 18px rgba(0,0,0,0.04);
}

.product_card:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,0.10);
}

.product_image_wrapper{
    height:220px;
    overflow:hidden;
    background:#f8f8f8;
}

.product_image{
    width:100%;
    height:100%;
    object-fit:cover;

    transition:0.4s ease;
}

.product_card:hover .product_image{
    transform:scale(1.05);
}

.product_content{
    padding:14px;
}

.product_name{
    font-size:14px;
    font-weight:600;
    line-height:1.5;

    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
    overflow:hidden;

    min-height:42px;
}

.product_bottom{
    display:flex;
    justify-content:space-between;
    align-items:center;

    margin-top:12px;
}

.product_price{
    font-size:15px;
    font-weight:700;
}

.product_btn{
    width:34px;
    height:34px;

    border-radius:10px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:#111;
    color:#fff;

    font-size:13px;

    transition:0.25s ease;
}

.product_btn:hover{
    background:#000;
}

/* TABLET */
@media(max-width:1200px){

    .quick_action_wrapper{
        grid-template-columns:repeat(3, 1fr);
    }

    .product_grid{
        grid-template-columns:repeat(3, 1fr);
    }
}

/* MOBILE */
@media(max-width:768px){

    .quick_action_wrapper{
        grid-template-columns:repeat(2, 1fr);
    }

    .product_grid{
        grid-template-columns:repeat(2, 1fr);
    }

    .product_image_wrapper{
        height:170px;
    }

    .card_div{
        height:100px;
    }
}
.default_product_wrapper{
    display: flex;
    align-items: center;
    justify-content: center;
}

.default_product_image{
    object-fit: contain !important;
    padding: 8px;
    background-color: white;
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

.pos-shop-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 18px;
    border-radius: 12px;
    margin-top: 12px;
    font-size: 13px;
    flex-wrap: wrap;
}

.pos-shop-banner-pending {
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
}

.pos-shop-banner-closed {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #334155;
}

.pos-banner-btn {
    border: none;
    border-radius: 8px;
    padding: 7px 14px;
    font-size: 12px;
    font-weight: 700;
    color: #fff;
    cursor: pointer;
    text-decoration: none;
    white-space: nowrap;
}

.pos-banner-btn-open {
    background: #198754;
}

.pos-banner-btn-open:hover {
    background: #146c43;
    color: #fff;
}

.pos-banner-btn-dark {
    background: #334155;
}

.pos-banner-btn-dark:hover {
    background: #1e293b;
    color: #fff;
}

</style>

<div class="row layout_wrapper" id="layoutWrapper" style="margin: unset;">
    <div class="padding_unset left_content" id="leftContent">

        <!-- TOP NAV -->
        <div class="top_nav_bar">
            @include('layouts.pos.navbar.topbar')
        </div>

        <!-- SHOP STATUS BANNER -->
        @php
            $__dashShopState = \App\Services\DailyBalanceService::getTodayState();
            $__dashToday = \App\Services\DailyBalanceService::getTodayDate();
        @endphp
        <div id="dashboardShopStatusBanner"
             class="pos-shop-banner {{ $__dashShopState === 'closed' ? 'pos-shop-banner-closed' : 'pos-shop-banner-pending' }}"
             style="{{ $__dashShopState === 'open' ? 'display:none;' : '' }}">
            @if ($__dashShopState === 'closed')
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-lock"></i>
                    <span><strong>Day Closed ({{ $__dashToday }}):</strong> Today's daily balance has been closed. Sales are disabled for the rest of the day.</span>
                </div>
                <a href="{{ route('dailyBalance') }}" class="pos-banner-btn pos-banner-btn-dark">View Summary</a>
            @elseif ($__dashShopState === 'not_opened')
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><strong>Shop Closed:</strong> Open today's daily balance before completing customer sales.</span>
                </div>
                <button type="button" class="pos-banner-btn pos-banner-btn-open" onclick="openShopModal()">
                    <i class="fa-solid fa-door-open me-1"></i> Open Shop
                </button>
            @endif
        </div>

        <!-- QUICK ACTIONS -->
        <div class="quick_action_wrapper">

            <a href="#" class="card_link">
                <div class="card_div">
                    <i class="fa-solid fa-percent"></i>
                    <span>Apply discount</span>
                </div>
            </a>

            <a href="#" class="card_link">
                <div class="card_div">
                    <i class="fas fa-store"></i>
                    <span>Add new order</span>
                </div>
            </a>

            <a href="#" class="card_link">
                <div class="card_div">
                    <i class="fas fa-envelope"></i>
                    <span>Email to customer</span>
                </div>
            </a>

            <a href="#" class="card_link">
                <div class="card_div">
                    <i class="fa-regular fa-floppy-disk"></i>
                    <span>Add custom sale</span>
                </div>
            </a>

            <a href="{{ route('savedDraft') }}" class="card_link">
                <div class="card_div">
                    <i class="fa-solid fa-file-pen"></i>
                    <span>Save as draft order</span>
                </div>
            </a>

        </div>

        <!-- PRODUCT SECTION -->
        <div class="product_section">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="product_topic">Products</h5>

                <span class="product_count">
                    <span id="productCount">0</span> Items
                </span>
            </div>

            <!-- PRODUCT GRID -->
            <div class="product_grid" id="paste_container">

            </div>

        </div>

    </div>

    <div class="rightbar_wrapper" style="padding-right: unset;  height: 100vh;" id="rightBarWrapper" >
        @include('layouts.pos.navbar.rightbar')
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

<script>

const matchingData = @json($matchingData);

const products = (matchingData && matchingData.length)
    ? matchingData
    : [];

$('#paste_container').html('');

$('#productCount').text(products.length);

products.forEach((item) => {

    let product = item.data;

    let productId = item.type === 'product'
        ? (product.product_id ?? product.id)
        : (product.sub_product_id ?? product.id);

    let imageURL = product.mockup_img_1
        ? `https://encr.co/assets/${product.mockup_img_1}`
        : 'assets/img/products/product_default_image.jpg';

    let stockQty = product.stock_qty ?? 999;

    let price = product.default_price ?? 0;

    let productName =
        product.show_in_catalog_name || product.product_name;

    const productCard = `

        <div class="product_card add_to_cart_btn"

            data-id="${productId}"
            data-name="${productName}"
            data-img="${imageURL}"
            data-price="${price}"
            data-stock="${stockQty}"

            data-stocks='${encodeURIComponent(
                JSON.stringify(product.master_stock || [])
            )}'

            style="cursor:pointer;">

            <!-- IMAGE -->
            <div class="product_image_wrapper">

                <img src="${imageURL}"
                    class="product_image"
                    onerror="
                        this.src='{{ asset('assets/img/products/default_product.png') }}';

                        this.classList.add('default_product_image');

                        this.closest('.product_image_wrapper')
                            .classList.add('default_product_wrapper');
                    ">

            </div>

            <!-- CONTENT -->
            <div class="product_content">

                <div class="product_name">
                    ${productName}
                </div>

                <div class="product_bottom">

                    <div class="product_price">
                        $${price}
                    </div>

                    <div class="product_btn">
                        <i class="fa-solid fa-cart-plus"></i>
                    </div>

                </div>

            </div>

        </div>
    `;

    $('#paste_container').append(productCard);

});

let selectedProductData = null;
let selectedSizeId = null;
let selectedColorId = null;


// =========================
// OPEN POPUP
// =========================

$(document).on('click', '.add_to_cart_btn', function () {

    let stocks = decodeURIComponent(
        $(this).attr('data-stocks')
    );

    stocks = JSON.parse(stocks);

    selectedProductData = {

        id: $(this).data('id'),
        name: $(this).data('name'),
        img: $(this).data('img'),
        price: Number($(this).data('price')),
        stocks: stocks
    };

    selectedSizeId = null;
    selectedColorId = null;

    $('#popupProductName').text(
        selectedProductData.name
    );

    $('#popupQty').val(1);

    $('#popupSizeContainer').html('');
    $('#popupColorContainer').html('');
    $('#colorLabel').hide();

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

    // SIZE ORDER
    const sizeOrder = [
        'YXS', 'YS', 'YM', 'YL', 'YXL',
        'AXS', 'AS', 'AM', 'AL', 'AXL', 'AXXL',
        'A2XL', 'A3XL', 'A4XL'
    ];

    // SIZE MAP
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

    uniqueSizes.sort((a, b) => {

        return sizeOrder.indexOf(a.short_name)
            - sizeOrder.indexOf(b.short_name);

    });

    uniqueSizes.forEach(size => {

        $('#popupSizeContainer').append(`

            <div class="size_box"
                 data-id="${size.id}">

                ${size.short_name}

            </div>

        `);

    });

    $('#productPopup').css('display', 'flex');

});


// =========================
// SELECT SIZE
// =========================

$(document).on('click', '.size_box', function () {

    $('.size_box').removeClass('active');

    $(this).addClass('active');

    selectedSizeId = $(this).data('id');

    selectedColorId = null;

    $('#popupColorContainer').html('');

    let filtered = selectedProductData.stocks.filter(stock =>
        String(stock.size_id) === String(selectedSizeId)
    );

    let uniqueColors = [];

    filtered.forEach(stock => {

        // 🔥 color exists
        if (stock.color_master_id && stock.color?.hex) {

            if (!uniqueColors.find(c => c.id == stock.color_master_id)) {

                uniqueColors.push({

                    id: stock.color_master_id,
                    hex: stock.color.hex
                });
            }
        }
    });

    // 🔥 hide if no colors
    if (uniqueColors.length === 0) {

        $('#colorLabel').hide();

        return;
    }

    $('#colorLabel').show();

    uniqueColors.forEach(color => {

        $('#popupColorContainer').append(`

            <div class="color_box"
                 data-id="${color.id}">

                <span style="
                    width:20px;
                    height:20px;
                    border-radius:50%;
                    background:#${color.hex};
                    display:inline-block;
                    border:1px solid #ccc;
                "></span>

            </div>

        `);

    });

});


// =========================
// SELECT COLOR
// =========================

$(document).on('click', '.color_box', function () {

    $('.color_box').removeClass('active');

    $(this).addClass('active');

    selectedColorId = $(this).data('id');

});


// =========================
// ADD TO CART
// =========================

$(document).on('click', '#confirmAddToCart', function () {

    let qty = Number($('#popupQty').val());

    if (!selectedSizeId) {

        posAlert('warning', 'Select Size', 'Please select a size before adding this item to the cart.');

        return;
    }

    let filteredStocks = selectedProductData.stocks.filter(stock =>
        String(stock.size_id) === String(selectedSizeId)
    );

    let hasColors = filteredStocks.some(stock =>
        stock.color_master_id
    );

    // 🔥 color required only if colors available
    if (hasColors && !selectedColorId) {

        posAlert('warning', 'Select Color', 'Please select a color before adding this item to the cart.');

        return;
    }

    let stockData = filteredStocks.find(stock => {

        // without colors
        if (!hasColors) {

            return true;
        }

        return String(stock.color_master_id)
            === String(selectedColorId);

    });

    if (!stockData) {

        posAlert('error', 'Stock Not Found', 'No available stock was found for the selected option.');

        return;
    }

    let cartKey = hasColors
        ? `${selectedProductData.id}_${selectedSizeId}_${selectedColorId}`
        : `${selectedProductData.id}_${selectedSizeId}`;

    let existing = tempCart.find(item =>
        item.cart_key == cartKey
    );

    if (existing) {

        let newQty = existing.qty + qty;

        if (newQty > stockData.stock_qty) {

            posAlert('warning', 'Stock Limit Exceeded', 'Requested quantity exceeds the available stock.');

            return;
        }

        existing.qty = newQty;

    } else {

        tempCart.push({

            cart_key: cartKey,

            id: selectedProductData.id,

            name: selectedProductData.name,

            img: selectedProductData.img,

            price: selectedProductData.price,

            qty: qty,

            stock: stockData.stock_qty,

            size_id: selectedSizeId,

            color_id: selectedColorId ?? null,

            size_name:
                stockData.size?.size_name ?? '',

            color_name:
                stockData.color?.hex ?? ''
        });
    }

    localStorage.setItem(
        'pos_cart',
        JSON.stringify(tempCart)
    );

    renderCart();

    $('#productPopup').hide();

});


// =========================
// CLOSE POPUP
// =========================

$(document).on('click', '#closePopup', function () {

    $('#productPopup').hide();

});


// =========================
// QTY +
// =========================

$(document).on('click', '#increaseQty', function () {

    let qty = Number($('#popupQty').val());

    $('#popupQty').val(qty + 1);

});


// =========================
// QTY -
// =========================

$(document).on('click', '#decreaseQty', function () {

    let qty = Number($('#popupQty').val());

    if (qty > 1) {

        $('#popupQty').val(qty - 1);

    }

});

</script>

@endsection
