@extends('layouts.pos.app')

@section('posContent')

<style>
    .draft_orders_main_div {
        padding: 15px;
        background-color: white;
        margin-top: 20px;
        border-radius: 5px;
    }
    .draft_order_topic {
        font-size: 25px;
        font-weight: 600;
    }
    /* Remove borders */
    .table.no-border,
    .table.no-border th,
    .table.no-border td {
        border: none !important;
    }

    /* Alternate row colors */
    .table.no-border tbody tr:nth-child(odd) {
        background-color: #ffffff;
    }

    .table.no-border tbody tr:nth-child(even) {
        background-color: #f5f5f5;
    }

    /* Optional: hover effect */
    .table.no-border tbody tr:hover {
        background-color: #eaeaea;
    }
    .table_head tr th {
        background-color: black;
        color: white;
        font-weight: 100;
        font-size: 13px;
    }
    .t_body tr td {
        font-weight: 100;
        font-size: 14px;
    }
    .text_center {
        text-align: center;
    }
    .text_right {
        text-align: right;
        padding-right: 15px;
    }
    /* .search_section_hide {
        display: none;
    } */
    .slider-img {
        width: 100% !important;
        border-radius: 5px 5px 0 0;
    }

    .product-link {
        color: rgb(48, 48, 48);
        text-decoration: unset;

    }
    .product-link:hover {
        color: rgb(109, 109, 109);
        text-decoration: unset;
    }
    .card_div {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card_div:hover {
        transform: scale(1.02);
        box-shadow: rgba(0, 0, 0, 0.25) 0px 8px 20px;
        z-index: 10;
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
</style>

<div class="row layout_wrapper" id="layoutWrapper" style="margin: unset;">
    <div class="left_content padding_unset">

        <!-- TOP NAV -->
        <div class="top_nav_bar">
            @include('layouts.pos.navbar.topbar')
        </div>

        <div class="product_section">

            <!-- PRODUCT GRID -->
            <div class="product_grid" id="paste_container">

            </div>

        </div>

    </div>

    <div class="rightbar_wrapper " style="padding-right: unset;  height: 100vh;" id="rightBarWrapper">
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

    // 🔥 stock qty
    let stockQty = product.stock_qty ?? 999;

    // 🔥 price
    let price = product.default_price ?? 0;

    // 🔥 name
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

$(document).on('click', '.add_to_cart_btn', function () {

    let stocks = decodeURIComponent(
        $(this).attr('data-stocks')
    );

    stocks = JSON.parse(stocks);

    console.log(stocks);

    selectedProductData = {

        id: $(this).data('id'),
        name: $(this).data('name'),
        img: $(this).data('img'),
        price: Number($(this).data('price')),
        stocks: stocks
    };

    $('#popupProductName').text(
        selectedProductData.name
    );

    $('#popupQty').val(1);

    // RESET
    $('#popupSizeSelect').html(`
        <option value="">Choose Size</option>
    `);

    $('#popupColorSelect').html(`
        <option value="">Choose Color</option>
    `);

    // UNIQUE SIZES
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

// SIZE NAME MAP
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

// RESET
$('#popupSizeContainer').html('');
$('#popupColorContainer').html('');

// CREATE SIZE SHORT NAME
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

// SORT BY CUSTOM ORDER
uniqueSizes.sort((a, b) => {

    return sizeOrder.indexOf(a.short_name)
        - sizeOrder.indexOf(b.short_name);

});

// DISPLAY
uniqueSizes.forEach(size => {

    $('#popupSizeContainer').append(`

        <div class="size_box"
             data-id="${size.id}"
             data-name="${size.name}">

            ${size.short_name}

        </div>

    `);

});

    $('#productPopup').css('display', 'flex');
});


let selectedColorId = null;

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

        // skip no color products
        if (
            stock.color_master_id == null ||
            stock.color_master_id == ''
        ) {
            return;
        }

        let colorHex =
            stock.color?.hex ?? '';

        if (!uniqueColors.find(c => c.id == stock.color_master_id)) {

            uniqueColors.push({

                id: stock.color_master_id,

                hex: colorHex
            });
        }
    });

    // no colors available
    if (uniqueColors.length === 0) {

        $('#popupColorContainer').hide();

        return;
    }

    $('#popupColorContainer').show();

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

});

$(document).on('click', '.color_box', function () {

    $('.color_box').removeClass('active');

    $(this).addClass('active');

    selectedColorId = $(this).data('id');

});

$(document).on('click', '#confirmAddToCart', function () {

    let sizeId = selectedSizeId;
    let colorId = selectedColorId;

    if (!sizeId) {

        posAlert('warning', 'Select Size', 'Please select a size before adding this item to the cart.');

        return;
    }

    let qty = Number($('#popupQty').val());

    // STOCK FIND
    let stockData = selectedProductData.stocks.find(stock => {

        // size match
        let sameSize =
            String(stock.size_id) === String(sizeId);

        // color match
        let sameColor;

        // no color product
        if (
            stock.color_master_id == null ||
            stock.color_master_id == ''
        ) {

            sameColor = true;

        } else {

            sameColor =
                String(stock.color_master_id) === String(colorId);
        }

        return sameSize && sameColor;
    });

    if (!stockData) {

        posAlert('error', 'Stock Not Found', 'No available stock was found for the selected option.');

        return;
    }

    // CART KEY
    let cartKey = `${selectedProductData.id}_${sizeId}_${colorId || 'no_color'}`;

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

            size_id: sizeId,

            color_id: stockData.color_master_id ?? null,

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

$(document).on('click', '#closePopup', function () {

    $('#productPopup').hide();
});


// INCREASE
$(document).on('click', '#increaseQty', function () {

    let qty = Number($('#popupQty').val());

    $('#popupQty').val(qty + 1);

});

// DECREASE
$(document).on('click', '#decreaseQty', function () {

    let qty = Number($('#popupQty').val());

    if (qty > 1) {

        $('#popupQty').val(qty - 1);

    }

});

</script>

@endsection
