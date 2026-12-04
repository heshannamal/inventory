<style>
    .right_bar_main_div {
        height: 100vh;
        background-color: white;

        position: fixed;
        top: 20px; /* top spacing */

        overflow-y: auto;
        scroll-behavior: smooth;
        padding: 20px;

        display: flex;
        flex-direction: column;
        /* overflow: hidden; */
        width: 36%;
        right: 0px;
        top: 0px;
    }
    .cart_topic {
        font-size: 30px;
        font-weight: 600;
    }
    .hr_line {
        color: rgb(184, 184, 184);
        height: .5px !important;
    }
    .cart_body {
        flex: 1;
        overflow-y: auto;
    }

    /* Footer stays bottom */
    .cart_footer {
        border-top: 1px solid #dedede;
        padding-top: 10px;
    }
    .checkout_btn {
        background-color: rgb(63, 204, 171);
        border: unset;
        border-radius: 6px;
        padding: 10px;
        color: rgb(255, 255, 255);
        font-weight: 600;
    }
    .checkout_btn {
        transition: all 0.3s ease;
    }

    .checkout_btn:hover {
        background-color: rgb(35, 183, 148);
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(186, 0, 9, 0.25);
    }
    .dropdown_menu_custom {
        display: none;
        position: absolute;
        top: 35px;
        right: 0;
        background: #fff;
        border-radius: 6px;
        min-width: 150px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 999;
    }

    .dropdown_item {
        padding: 10px;
        cursor: pointer;
        font-size: 13px;
    }

    .dropdown_item:hover {
        background: #f5f5f5;
    }
    .more_icon {
        color: black;
        padding: 8px 13px;
        border-radius: 50%;
        background-color: white;
    }

/* COLLAPSED STATE */
.right_bar_main_div.collapsed {
    width: 70px; /* icon only width */
}

/* Hide content when collapsed */
.right_bar_main_div.collapsed .cart_body,
.right_bar_main_div.collapsed .cart_footer,
.right_bar_main_div.collapsed .hr_line,
.right_bar_main_div.collapsed .cart_topic {
    display: none;
}

/* Keep header visible */
.right_bar_main_div.collapsed .top_header {
    display: flex;
    justify-content: center;
}

/* Toggle button style */
.toggle_sidebar_btn {
    width: 38px;
    height: 38px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}
.rightbar_wrapper {
    transition: all 0.3s ease;
    width: 36%;
}

.rightbar_wrapper.collapsed {
    width: 0;
    overflow: hidden;
    padding: 0 !important;
}

#leftContent {
    transition: all 0.3s ease;
}

#leftContent.full {
    width: 100%;
}
.layout_wrapper.collapsed .left_content {
    padding: 0;
    width: 100%;
     max-width: 100% !important;
}
.left_content.left_full_expand {
    padding: 0 !important;
    transition: all 0.3s ease;
}


.layout_wrapper{
    display: flex;
    transition: all 0.3s ease;
}

/* LEFT SIDE */
.left_content{
    flex: 1;
    transition: all 0.3s ease;
}

/* RIGHT BAR */
.rightbar_wrapper{
    /* width: 360px;  */
    transition: all 0.3s ease;
    overflow: hidden;
}

/* COLLAPSED STATE */
.layout_wrapper.collapsed .rightbar_wrapper{
    width: 0;
    padding: 0;
    /* opacity: 0; */
}

/* LEFT EXPAND WHEN COLLAPSED */
.layout_wrapper.collapsed .left_content{
    flex: 1;
}
.row>* {
    max-width: 92%;
}
.fa-chevron-left {
    padding-right: 26px;
}
.payment_screen {
    padding: 5px;
}

.payment_total_box {
    background: #f8f8f8;
    border-radius: 12px;
    padding: 20px;
}

.payment_option {
    border: 1px solid #e2e2e2;
    border-radius: 8px;
    padding: 9px 15px;
    margin-bottom: 15px;
    cursor: pointer;
    transition: 0.3s ease;

    display: flex;
    align-items: center;
    gap: 12px;

    font-weight: 600;
}

.payment_option i {
    font-size: 18px;
}

.payment_option:hover {
    background: #a3a3a3;
    color: white;
    transform: scale(1.02);
}
.border_bottom {
    padding-bottom: 15px;
    border-bottom: 0.5px solid rgb(200, 200, 200);
}
.option_div {
    padding: 20px;
    border: 0.5px solid rgb(187, 187, 187);
    border-radius: 8px;
}
.barcode_col{
    flex:1;
    padding:0 10px;
}

.barcode_input_wrapper{
    position:relative;
    display:flex;
    align-items:center;
}

.barcode_input_wrapper i{
    position:absolute;
    left:12px;
    color:#888;
    font-size:14px;
}

.barcode_input{
    width:100%;
    height:38px;
    border:1px solid #dcdcdc;
    border-radius:8px;
    padding:0 12px 0 35px;
    outline:none;
    font-size:14px;
}

.barcode_input:focus{
    border-color:#898989;
}
.discount_type_wrapper{
    display:flex;
    gap:10px;
}

.discount_type_box{
    padding:8px 16px;
    border:1px solid #d0d0d0;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
    transition:0.2s;
    user-select:none;
}

.discount_type_box.active{
    background:#bababa;
    color:#fff;
    border-color:#bababa;
}

.discount_radio_box{

    display:flex;
    align-items:center;
    gap:4px;

    padding:4px 8px;

    /* border:1px solid #dcdcdc; */
    border-radius:6px;

    cursor:pointer;

    font-size:12px;

    background:#fff;
}

.discount_radio_box input{

    margin:0;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.suggestions-box{
    position:absolute;
    top:100%;
    left:0;
    right:0;
    background:#fff;
    border:1px solid #ddd;
    max-height:250px;
    overflow-y:auto;
    z-index:9999;
    display:none;
}

.suggestion-item{
    padding:10px;
    cursor:pointer;
    border-bottom:1px solid #eee;
}

.suggestion-item:hover{
    background:#f5f5f5;
}

</style>

<div class="right_bar_main_div"  id="rightBarContent">

    <div id="orderLoader" style="
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background:rgba(255,255,255,0.7);
        display:none;
        justify-content:center;
        align-items:center;
        z-index:999;
    ">
        <div style="
            width:40px;
            height:40px;
            border:4px solid #ddd;
            border-top:4px solid #111;
            border-radius:50%;
            animation:spin 1s linear infinite;
        "></div>
    </div>

</div>

<!-- HIDDEN RECEIPT CONTAINER (IMPORTANT) -->
<div id="receiptToCapture"
     style="
        position:fixed;
        left:0;
        top:0;
        width:420px;
        background:#fff;
        z-index:-9999;
        opacity:0;
     ">
</div>

<!-- EMAIL MODAL -->
<div id="emailModal"
     style="
        display:none;
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,0.5);
        justify-content:center;
        align-items:center;
        z-index:99999;
">

    <div style="
        background:#fff;
        width:400px;
        padding:20px;
        border-radius:10px;
    ">

        <h3>E-Bill</h3>

        <input
            type="email"
            id="bill_email"
            placeholder="Enter customer email"
            style="
                width:100%;
                padding:12px;
                border:1px solid #ccc;
                margin-top:15px;
                margin-bottom:15px;
            "
        >

        <div style="display:flex; gap:10px;">

            <button
                onclick="sendEBillNow()"
                style="
                    flex:1;
                    padding:12px;
                    border:none;
                    background:#000;
                    color:#fff;
                    cursor:pointer;
                "
            >
                SEND
            </button>

            <button
                onclick="closeEmailModal()"
                style="
                    flex:1;
                    padding:12px;
                    border:none;
                    background:#ccc;
                    cursor:pointer;
                "
            >
                CANCEL
            </button>

        </div>

    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
    window.dailyIsOpen = @json(\App\Services\DailyBalanceService::isSystemOpen());
</script>

<script>

    // =========================
    // GLOBAL VALUES
    // =========================

    window.discountType   = 'amount';
    window.discountValue  = 0;
    window.discountAmount = 0;
    window.salesTaxCharge = 0;
    window.salesTaxRate   = 0;
    window.shippingCharge = 0;
    window.processingFee  = 0;
    window.isCardPayment  = false;
    window.finalTotal     = 0;

    // =========================
    // CART STORAGE
    // =========================

    let tempCart = JSON.parse(localStorage.getItem('pos_cart')) || [];

    let draftData = @json($draft ?? null);

    // 🔥 IMPORTANT
    let currentDraftId = localStorage.getItem('current_draft_id') || null;

    // =========================
    // SAVE LOCAL STORAGE
    // =========================

    function saveCartToLocalStorage() {

        localStorage.setItem('pos_cart', JSON.stringify(tempCart));
    }

    // =========================
    // PAGE LOAD
    // =========================

    document.addEventListener("DOMContentLoaded", function () {

        let rightBar = document.getElementById("rightBarContent");

        // Dynamic HTML
        let content = `

            <!-- Header -->
            <div>

                <div class="row align-items-center">

                    <!-- CART TITLE -->
                    <div class="col-lg-auto cart_topic_1">

                        <span class="cart_topic">
                            CART
                        </span>

                    </div>

                    <!-- BARCODE INPUT -->
                    <div class="col barcode_col">
                        <div class="barcode_input_wrapper">
                            <i class="fa-solid fa-barcode"></i>

                            <input type="text"
                                id="barcodeInput"
                                class="barcode_input"
                                placeholder="Scan barcode..."
                                autocomplete="off">
                        </div>

                        
                    </div>

                    <!-- RIGHT ICONS -->
                    <div class="ms-auto col-lg-auto cart_topic_2">

                        <div class="top_header d-flex align-items-center justify-content-between">

                            <!-- TOGGLE BUTTON -->
                            <span class="toggle_sidebar_btn"
                                id="toggleRightBar"
                                style="cursor:pointer;">

                                <i class="fa-solid fa-bars"></i>

                            </span>

                            <!-- MORE -->
                            <span class="more_icon dropdown_toggle"
                                style="cursor:pointer; position:relative;">

                                <i class="fa-solid fa-ellipsis"></i>

                                <div class="dropdown_menu_custom">

                                    <div class="dropdown_item save_draft">
                                        Save as Draft
                                    </div>
                                    <div class="dropdown_item" id="rightbarShopDropdownItem">
                                        Open / Close Shop
                                    </div>
                                    <div class="dropdown_item logout"
                                        onclick="window.location.href='{{ route('pos.logout') }}'">
                                        Log Out
                                    </div>

                                </div>

                            </span>

                            <!-- CLEAR -->
                            <span class="more_icon clear_cart_btn"
                                style="cursor:pointer;">

                                <i class="fa-regular fa-trash-can"></i>

                            </span>

                        </div>

                    </div>

                </div>

                <hr class="hr_line">

            </div>

            <!-- CART BODY -->
            <div class="cart_body"></div>

            <!-- FOOTER -->
            <div class="cart_footer">

                <div class="mb-2">
                    <strong>Total: Rs. 0.00</strong>
                </div>

                <button class="checkout_btn w-100 proceed_checkout_btn">
                    CHECKOUT
                </button>

            </div>
        `;

        rightBar.innerHTML = content;

        if (typeof window.refreshDailyBalanceUI === 'function' && window.dailyBalanceState) {
            window.refreshDailyBalanceUI(window.dailyBalanceState);
        }

        // =========================
        // LOAD DRAFT DATA
        // =========================

        if (draftData) {

            currentDraftId = draftData.id;

            // 🔥 SAVE DRAFT ID
            localStorage.setItem('current_draft_id', draftData.id);

            tempCart = draftData.items.map(item => ({

                id: item.sub_product_id,

                name: item.product_details?.product_name ?? 'N/A',

                img: item.product_details?.mockup_img_1
                    ? `https://encr.co/assets/${item.product_details.mockup_img_1}`
                    : 'assets/img/products/default-loading.gif',

                price: Number(item.unit_price),

                qty: Number(item.quantity),

                // stock: 999

            }));

            saveCartToLocalStorage();
        }

        // =========================
        // LOAD CART
        // =========================

        renderCart();

    });

    // =========================
    // RENDER CART
    // =========================

    function renderCart() {

        let cartBody = document.querySelector('.cart_body');

        if (!cartBody) return;

        let html = '';

        let grandTotal = 0;

        tempCart.forEach(item => {
            // console.log(item);
            let total = (item.qty * item.price).toFixed(2);

            grandTotal += item.qty * item.price;

            let disablePlus =
                Number(item.qty) >= Number(item.stock)
                    ? 'disabled'
                    : '';

            let disableStyle =
                item.qty >= item.stock
                    ? 'opacity:0.5; pointer-events:none;'
                    : '';

            html += `

                <div class="cart_item d-flex align-items-center mb-3 p-2"
                     style="border:0.5px solid rgb(186,186,186); border-radius:8px;">

                    <!-- IMAGE -->
                    <img src="${item.img}"
                         style="
                            width:45px;
                            height:45px;
                            border-radius:6px;
                            margin-right:10px;
                            object-fit:cover;
                         "
                         onerror="this.src='{{ asset('assets/img/products/default_product.png') }}'">

                    <!-- CONTENT -->
                    <div style="flex:1;">

                        <div style="font-size:14px;">
                            ${item.name}
                        </div>

                        <!-- QTY -->
                        <div class="d-flex align-items-center mt-1">

                            <button class="btn btn-sm btn-light decrease"
                                data-key="${item.cart_key}">
                                -
                            </button>

                            <span style="margin:0 10px;">
                                ${item.qty}
                            </span>


                            <button class="btn btn-sm btn-light increase"
                                    data-key="${item.cart_key}"
                                    ${disablePlus}
                                    style="${disableStyle}">
                                +
                            </button>

                        </div>

                        <small style="color:#737373;">
                            $ ${item.price}
                        </small>

                        <div style="
                            font-size:12px;
                            color:#777;
                            display:flex;
                            align-items:center;
                            gap:5px;
                        ">

                            <span>${item.size_name}</span>

                            ${item.color_name ? `

                                <span>/</span>

                                <span style="
                                    width:16px;
                                    height:14px;
                                    background:#${item.color_name};
                                    display:inline-block;
                                    border:1px solid #d0d0d0;
                                    border-radius:3px;
                                "></span>

                            ` : ''}

                        </div>

                    </div>

                    <!-- DELETE BUTTON -->
                    <div class="remove_cart_item"
                        data-key="${item.cart_key}"
                        style="
                            margin-right:10px;
                            cursor:pointer;
                            color:#BA0009;
                            font-size:16px;
                        ">

                        <i class="fa-regular fa-trash-can"></i>

                    </div>

                    <!-- TOTAL -->
                    <div style="font-weight:600;">
                        $ ${total}
                    </div>

                </div>
            `;
        });

        cartBody.innerHTML = html;

        // UPDATE TOTAL
        // TOTAL ITEMS COUNT
        let totalItems = tempCart.reduce((sum, item) => {
            return sum + Number(item.qty);
        }, 0);

       // =========================
        // CALCULATIONS
        // =========================

        let discountValue =
            Number(window.discountValue || 0);

        let discountType =
            window.discountType || 'amount';

        let salesTaxRate =
            Number(window.salesTaxRate || 0);

        let shippingCharge =
            Number(window.shippingCharge || 0);

        let discountAmount = 0;

        // PERCENT
        if (discountType == 'percent') {

            discountAmount =
                (grandTotal * discountValue) / 100;

        } else {

            // VALUE
            discountAmount = discountValue;
        }

        // LIMIT
        if (discountAmount > grandTotal) {

            discountAmount = grandTotal;
        }

        // SUB TOTAL (sum of item totals minus discount amount)
        let subTotal = Math.max(0, grandTotal - discountAmount);

        // SALES TAX
        let salesTaxCharge = subTotal > 0
            ? Number(((subTotal * salesTaxRate) / 100).toFixed(2))
            : 0;

        // SHIPPING FEE RATE
        let shippingFeeRate = (subTotal > 0 && shippingCharge > 0)
            ? Number(((shippingCharge / subTotal) * 100).toFixed(2))
            : 0;

        // FINAL
        let finalTotal =
            subTotal + shippingCharge + salesTaxCharge;

        // SAVE GLOBALS
        window.discountAmount = discountAmount;
        window.salesTaxCharge = salesTaxCharge;
        window.shippingFeeRate = shippingFeeRate;
        window.finalTotal = finalTotal;

        // UPDATE FOOTER
        document.querySelector('.cart_footer').innerHTML = `

            <!-- ITEM COUNT -->
            <div class="d-flex justify-content-between align-items-center mb-2">

                <div>
                    <small style="color:#777;">
                        Items (${totalItems})
                    </small>
                </div>

                <div>
                    <strong>
                        $ ${grandTotal.toFixed(2)}
                    </strong>
                </div>

            </div>



            <!-- SUMMARY -->
            <div class="payment_summary_box mb-3">

                <!-- DISCOUNT -->
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>

                        <div style="
                            font-size:14px;
                            font-weight:600;
                        ">
                            Discount
                        </div>

                        <!-- TYPE -->
                        <div class="d-flex align-items-center gap-2 mt-1">

                            <label class="discount_radio_box">

                                <input type="radio"
                                    name="discount_type"
                                    value="amount"
                                    ${discountType == 'amount' ? 'checked' : ''}>

                                <span>Value</span>

                            </label>

                            <label class="discount_radio_box">

                                <input type="radio"
                                    name="discount_type"
                                    value="percent"
                                    ${discountType == 'percent' ? 'checked' : ''}>

                                <span>%</span>

                            </label>

                        </div>

                    </div>

                    <!-- INPUT -->
                    <div style="
                        display:flex;
                        align-items:center;
                        gap:10px;
                    ">

                        <input type="number"
                            class="form-control discount_input"
                            placeholder="0"
                            value="${discountValue}"
                            style="
                                width:100px;
                                font-size: .75rem;
                                text-align:right;
                            ">

                        <strong class="summary_discount_amount" style="
                            color:#BA0009;
                            min-width:90px;
                            text-align:right;
                        ">

                            - $ ${discountAmount.toFixed(2)}

                        </strong>

                    </div>

                </div>

                <!-- SALES TAX -->
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div style="
                        font-size:14px;
                        font-weight:600;
                    ">
                        Sales Tax <span id="sale_tax_percent">( ${salesTaxRate}% )</span>
                    </div>

                    <div style="
                        display:flex;
                        align-items:center;
                        gap:10px;
                    ">

                        <input type="number"
                            class="form-control sales_tax_input"
                            placeholder="0"
                            value="${salesTaxCharge.toFixed(2)}"
                            readonly
                            style="
                                width:100px;
                                font-size: .75rem;
                                text-align:right;
                            ">

                        <strong class="summary_sales_tax_amount" style="
                            min-width:90px;
                            text-align:right;
                        ">

                            + $ ${salesTaxCharge.toFixed(2)}

                        </strong>

                    </div>

                </div>

                <!-- SHIPPING -->
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div style="
                        font-size:14px;
                        font-weight:600;
                    ">
                        Shipping & Other <span id="shipping_fee_percent">( ${shippingFeeRate}% )</span>
                    </div>

                    <div style="
                        display:flex;
                        align-items:center;
                        gap:10px;
                    ">

                        <input type="number"
                            class="form-control shipping_charge_input"
                            placeholder="0"
                            value="${shippingCharge}"
                            style="
                                width:100px;
                                font-size: .75rem;
                                text-align:right;
                            ">

                        <strong class="summary_shipping_amount" style="
                            min-width:90px;
                            text-align:right;
                        ">

                            + $ ${shippingCharge.toFixed(2)}

                        </strong>

                    </div>

                </div>

                <hr>

                <!-- FINAL -->
                <div class="d-flex justify-content-between align-items-center">

                    <span style="
                        font-weight:700;
                        font-size:16px;
                    ">

                        Final Total

                    </span>

                    <strong class="summary_final_total" style="
                        font-size:20px;
                        color:#000;
                    ">

                        $ ${finalTotal.toFixed(2)}

                    </strong>

                </div>

            </div>

            <!-- CHECKOUT -->
            <button class="checkout_btn w-100 proceed_checkout_btn">

                CHECKOUT

            </button>
        `;

        // SAVE CURRENT TOTAL
        window.currentCartTotal = grandTotal.toFixed(2);
        window.currentCartItems = totalItems;

        // SAVE LOCAL STORAGE
        saveCartToLocalStorage();

        // FETCH SALES TAX RATE & CALCULATE SALES TAX WHEN CART UPDATES
        if (tempCart.length > 0) {
            fetchPosSalesTaxRate();
        }
    }

    function fetchPosSalesTaxRate() {
        $.ajax({
            url: "{{ route('pos.salesTaxRate') }}",
            type: "GET",
            dataType: "json",
            success: function (res) {
                if (res && res.success) {
                    let rate = Number(res.tax_rate || 0);
                    window.salesTaxRate = Number((rate * 100).toFixed(2));
                    recalcTotals();
                }
            }
        });
    }

    // =========================
    // DISCOUNT TYPE CHANGE
    // =========================

    $(document).on('change', 'input[name="discount_type"]', function () {

        window.discountType = $(this).val();

        renderCart();
    });

    // =========================
    // ADD PRODUCT TO CART
    // =========================

    $(document).on('click', '.search_item', function () {

        let id = $(this).data('id');

        let name = $(this).data('name');

        let img = $(this).data('img');

        let price = $(this).data('price');

        let stock = $(this).data('stock');

        let existing = tempCart.find(item => item.id == id);

        if (existing) {

            if (Number(existing.qty) >= Number(existing.stock)) {
                return;
            }

            existing.qty++;

        } else {

            tempCart.push({

                id: id,

                name: name,

                img: img,

                price: Number(price),

                qty: 1,

                stock: Number(stock)

            });
        }

        renderCart();
    });

    // =========================
    // INCREASE QTY
    // =========================

    $(document).on('click', '.increase', function () {

        let cartKey = $(this).data('key');

        let item = tempCart.find(i =>
            i.cart_key == cartKey
        );

        if (!item) return;

        if (Number(item.qty) >= Number(item.stock)) {
            return;
        }

        item.qty++;

        renderCart();
    });

    // =========================
    // DECREASE QTY
    // =========================

    $(document).on('click', '.decrease', function () {

        let cartKey = $(this).data('key');

        let item = tempCart.find(i =>
            i.cart_key == cartKey
        );

        if (!item) return;

        item.qty--;

        if (item.qty <= 0) {

            tempCart = tempCart.filter(i =>
                i.cart_key != cartKey
            );
        }

        renderCart();
    });

    // =========================
    // CLEAR CART
    // =========================

    $(document).on('click', '.clear_cart_btn', function () {

        tempCart = [];

        renderCart();

        localStorage.removeItem('pos_cart');

        // 🔥 REMOVE DRAFT ID
        localStorage.removeItem('current_draft_id');
    });

// =========================
// REMOVE SINGLE CART ITEM
// =========================

$(document).on('click', '.remove_cart_item', function () {

    let cartKey = $(this).data('key');

    tempCart = tempCart.filter(item =>
        item.cart_key != cartKey
    );

    localStorage.setItem(
        'pos_cart',
        JSON.stringify(tempCart)
    );

    renderCart();

});

    // =========================
    // DROPDOWN TOGGLE
    // =========================

    $(document).on('click', '.dropdown_toggle', function (e) {

        e.stopPropagation();

        $(this).find('.dropdown_menu_custom').toggle();
    });

    // CLOSE DROPDOWN
    $(document).on('click', function () {

        $('.dropdown_menu_custom').hide();
    });

    // =========================
    // SAVE DRAFT
    // =========================

    $(document).on('click', '.save_draft', function () {

        if (tempCart.length === 0) {

            posAlert('warning', 'Cart is Empty', 'Please add at least one item to the cart before saving a draft.');

            return;
        }

        $.ajax({

            url: "{{ route('saveDraft') }}",

            method: "POST",

            data: {

                cart: tempCart,

                draft_id: currentDraftId,

                _token: $('meta[name="csrf-token"]').attr('content')
            },

            success: function (res) {

                posAlert('success', 'Draft Saved', res.message || 'Draft saved successfully.');

                // 🔥 SAVE DRAFT ID
                if (res.draft_id) {

                    currentDraftId = res.draft_id;

                    localStorage.setItem(
                        'current_draft_id',
                        res.draft_id
                    );
                }

                // CLEAR CART
                tempCart = [];

                renderCart();

                localStorage.removeItem('pos_cart');

                // 🔥 REMOVE DRAFT ID AFTER SAVE
                localStorage.removeItem('current_draft_id');
            },

            error: function (xhr) {

                console.log(xhr.responseText);

                posAlert('error', 'Save Failed', xhr.responseJSON?.message || 'Error saving draft.');
            }
        });
    });

$(document).on('click', '.toggle_sidebar_btn', function () {

    $('.right_bar_main_div').toggleClass('collapsed');

    let icon = $(this).find('i');

    if ($('.right_bar_main_div').hasClass('collapsed')) {
        icon.removeClass('fa-bars').addClass('fa-chevron-left');
    } else {
        icon.removeClass('fa-chevron-left').addClass('fa-bars');
    }

        let wrapper = document.getElementById("layoutWrapper");
    let leftContent = document.getElementById("leftContent");

    wrapper.classList.toggle("collapsed");

    // 🔥 add extra class to left side when collapsed
    if (wrapper.classList.contains("collapsed")) {
        leftContent.classList.add("left_full_expand");
    } else {
        leftContent.classList.remove("left_full_expand");
    }

});

// =========================
// SHOW PAYMENT SCREEN
// =========================

function showPaymentScreen() {

    window.isCardPayment = false;
    window.processingFee = 0;

    let cartBody = document.querySelector('.cart_body');

    let total = Number(window.finalTotal || 0);
    let items = window.currentCartItems || 0;

    cartBody.innerHTML = `

        <div class="payment_screen">

            <!-- BACK BUTTON -->
            <div class="d-flex align-items-center mb-4 back_to_cart"
                 style="cursor:pointer;">

                <i class="fa-solid fa-arrow-left me-2"></i>

            </div>

            <!-- TITLE -->
            <div class="mb-4 border_bottom">

                <div class="payment_total_text">

                    <div style="
                        font-size:25px;
                        font-weight:700;
                        color: #747474;
                    ">
                        $ ${total}
                    </div>

                </div>

                <h6 style="">
                    Select Payment Option
                </h6>

                <small style="color:#777;">
                    ${items} Items
                </small>

            </div>



            <!-- PAYMENT OPTIONS -->

            <div class="option_div">
                <div class="payment_option cash_payment_btn">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    <span>Cash Payment</span>
                </div>

                <div class="payment_option card_payment_btn">
                    <i class="fa-regular fa-credit-card"></i>
                    <span>Card Payment</span>
                </div>

                <div class="payment_option" style="margin-bottom: unset;">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Slip Payment</span>
                </div>
            </div>


        </div>
    `;

    // HIDE FOOTER
    document.querySelector('.cart_footer').style.display = 'none';
    document.querySelector('.cart_topic_1').style.display = 'none';
    document.querySelector('.cart_topic_2').style.display = 'none';
}


// =========================
// DISCOUNT TYPE
// =========================

$(document).on('click', '.discount_type_box', function () {

    $('.discount_type_box').removeClass('active');

    $(this).addClass('active');

    window.discountType =
        $(this).data('type');

    renderCart();
});

// =========================
// DISCOUNT INPUT
// =========================

$(document).on('input', '.discount_input', function () {
    window.discountValue = Number(this.value || 0);
    recalcTotals(); // only calculate
});

$(document).on('input', '.shipping_charge_input', function () {
    window.shippingCharge = Number(this.value || 0);
    recalcTotals(); // only calculate
});

$(document).on('input', '.sales_tax_input', function () {
    window.salesTaxCharge = Number(this.value || 0);
    recalcTotals(); // only calculate
});

function recalcTotals() {

    let grandTotal = tempCart.reduce((sum, item) => {
        return sum + (item.qty * item.price);
    }, 0);

    let discountValue = Number(window.discountValue || 0);
    let shippingCharge = Number(window.shippingCharge || 0);
    let salesTaxRate = Number(window.salesTaxRate || 0);
    let discountType = window.discountType || 'amount';

    let discountAmount = 0;

    if (discountType === 'percent') {
        discountAmount = (grandTotal * discountValue) / 100;
    } else {
        discountAmount = discountValue;
    }

    if (discountAmount > grandTotal) {
        discountAmount = grandTotal;
    }

    let subTotal = Math.max(0, grandTotal - discountAmount);
    let salesTaxCharge = subTotal > 0
        ? Number(((subTotal * salesTaxRate) / 100).toFixed(2))
        : 0;
    let shippingFeeRate = (subTotal > 0 && shippingCharge > 0)
        ? Number(((shippingCharge / subTotal) * 100).toFixed(2))
        : 0;
    let finalTotal = subTotal + shippingCharge + salesTaxCharge;

    window.discountAmount = discountAmount;
    window.salesTaxCharge = salesTaxCharge;
    window.shippingFeeRate = shippingFeeRate;
    window.finalTotal = finalTotal;

    // ONLY UPDATE NUMBERS (NO RENDER)
    $('#sale_tax_percent').text(`( ${salesTaxRate}% )`);
    $('#shipping_fee_percent').text(`( ${shippingFeeRate}% )`);
    $('.sales_tax_input').val(salesTaxCharge.toFixed(2));
    $('.summary_sales_tax_amount').text(`+ $ ${salesTaxCharge.toFixed(2)}`);
    $('.summary_discount_amount').text(`- $ ${discountAmount.toFixed(2)}`);
    $('.summary_shipping_amount').text(`+ $ ${shippingCharge.toFixed(2)}`);
    $('.summary_final_total').text(`$ ${finalTotal.toFixed(2)}`);
}

$(document).on('blur', '.discount_input, .shipping_charge_input, .sales_tax_input', function () {
    renderCart(); // final sync only
});

let calcTimer;

$(document).on('input', '.discount_input, .shipping_charge_input', function () {

    clearTimeout(calcTimer);

    window.discountValue = Number($('.discount_input').val() || 0);
    window.shippingCharge = Number($('.shipping_charge_input').val() || 0);

    calcTimer = setTimeout(() => {
        recalcTotals();
    }, 200);
});


// =========================
// SHOW CARD PAYMENT SCREEN
// =========================

function showCardPaymentScreen() {

    window.isCardPayment = true;

    let cartBody = document.querySelector('.cart_body');

    let baseTotal = Number(window.finalTotal || window.currentCartTotal || 0);
    window.processingFee = Number(((baseTotal * 3) / 100).toFixed(2));
    let totalWithProcessing = Number((baseTotal + window.processingFee).toFixed(2));

    cartBody.innerHTML = `

        <div class="card_payment_screen">

            <div class="d-flex align-items-center mb-4 back_to_payment"
                 style="cursor:pointer;">
                <i class="fa-solid fa-arrow-left me-2"></i>
            </div>

            <div class="mb-4 border_bottom pb-3">
                <div style="font-size:26px;font-weight:700;color:#747474;">
                    $ ${totalWithProcessing.toFixed(2)}
                </div>
                <h6>Card Payment</h6>
            </div>

            <div class="mb-3">
                <label>Card Type</label>
                <select class="form-control card_type">
                    <option value="">Select Card</option>
                    <option value="Visa">Visa</option>
                    <option value="Master">Master</option>
                </select>
            </div>

            <div class="mb-4">
                <label>Last 4 Digits</label>
                <input type="text"
                       maxlength="4"
                       class="form-control card_last_four"
                       placeholder="1234">
            </div>

            ${getPaymentSummaryHTML(baseTotal)}

            <button class="checkout_btn w-100 place_card_order_btn">
                PLACE ORDER
            </button>

        </div>
    `;
}

// OPEN CARD PAYMENT
$(document).on('click', '.card_payment_btn', function () {

    showCardPaymentScreen();
});

// =========================
// CHECKOUT CLICK
// =========================

$(document).on('click', '.proceed_checkout_btn', function () {

    if (!window.dailyIsOpen) {
        if (window.dailyBalanceState && window.dailyBalanceState.state === 'closed') {
            posAlert(
                'info',
                'Day Already Closed',
                "Today's daily balance has already been closed. Sales are disabled until tomorrow."
            );
            return;
        }

        posAlert(
            'warning',
            'Shop is Closed',
            "Please open today's daily balance before proceeding to checkout.",
            {
                showCancelButton: true,
                confirmButtonText: 'Open Shop Now',
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: 'pos-swal-btn pos-swal-btn-success'
                }
            }
        ).then(function (result) {
            if (result.isConfirmed && typeof window.openShopModal === 'function') {
                window.openShopModal();
            }
        });

        return;
    }

    showPaymentScreen();
});


// =========================
// BACK TO CART
// =========================

$(document).on('click', '.back_to_cart', function () {

    window.isCardPayment = false;
    window.processingFee = 0;

    renderCart();

    // SHOW FOOTER AGAIN
    document.querySelector('.cart_footer').style.display = 'block';
    document.querySelector('.cart_topic_1').style.display = 'block';
    document.querySelector('.cart_topic_2').style.display = 'block';
});

// =========================
// SHOW CASH PAYMENT STEP
// =========================

function showCashPaymentScreen() {

    window.isCardPayment = false;
    window.processingFee = 0;

    let cartBody = document.querySelector('.cart_body');

    let total = Number(window.finalTotal || window.currentCartTotal || 0);

    cartBody.innerHTML = `

        <div class="cash_payment_screen">

            <div class="d-flex align-items-center mb-4 back_to_payment"
                 style="cursor:pointer;">
                <i class="fa-solid fa-arrow-left me-2"></i>
            </div>

            <div class="mb-4 border_bottom pb-3">
                <div style="font-size:26px;font-weight:700;color:#747474;">
                    $ ${total}
                </div>
                <h6>Cash Payment</h6>
            </div>

            <div class="mb-4">
                <label style="font-weight:600;">Customer Payment</label>
                <input type="number"
                       class="form-control customer_cash_input"
                       placeholder="Enter customer amount">
            </div>

            ${getPaymentSummaryHTML(total)}

            <div class="d-flex justify-content-between">
                <span>Balance</span>
                <strong class="balance_amount">$ 0.00</strong>
            </div>

            <button class="checkout_btn w-100 place_order_btn"
                    disabled
                    style="opacity:0.5;">
                PLACE ORDER
            </button>

        </div>
    `;
}

// =========================
// OPEN CASH STEP
// =========================

$(document).on('click', '.cash_payment_btn', function () {

    showCashPaymentScreen();
});

// =========================
// CALCULATE BALANCE
// =========================

$(document).on('input', '.customer_cash_input', function () {

    let customerCash = Number($(this).val() || 0);

    let total = Number(window.finalTotal || 0);

    let balance = customerCash - total;

    let due = total - customerCash;

    if (customerCash < total) {
        $('.balance_amount').text('Due $ ' + due.toFixed(2));
    } else {
        $('.balance_amount').text('Balance $ ' + balance.toFixed(2));
    }


    // show balance
    $('.balance_amount').text(
        '$ ' + balance.toFixed(2)
    );

    // enable / disable button
    if (customerCash >= total) {

        $('.place_order_btn').prop('disabled', false).css({
            opacity: '1',
            cursor: 'pointer'
        });

    } else {

        $('.place_order_btn').prop('disabled', true).css({
            opacity: '0.5',
            cursor: 'not-allowed'
        });
    }
});

// =========================
// BACK TO PAYMENT SCREEN
// =========================

$(document).on('click', '.back_to_payment', function () {

    showPaymentScreen();
});

function getPaymentSummaryHTML(total) {

    let itemTotal = Number(window.currentCartTotal || total || 0);
    let discountType = window.discountType || 'amount';
    let discountValue = Number(window.discountValue || 0);
    let shippingCharge = Number(window.shippingCharge || 0);
    let shippingFeeRate = Number(window.shippingFeeRate || 0);
    let salesTaxCharge = Number(window.salesTaxCharge || 0);
    let salesTaxRate = Number(window.salesTaxRate || 0);

    let discountAmount = Number(window.discountAmount || 0);
    let baseFinalTotal = Number(window.finalTotal || total || 0);

    let isCard = Boolean(window.isCardPayment);
    let processingFee = isCard
        ? Number(((baseFinalTotal * 3) / 100).toFixed(2))
        : 0;
    window.processingFee = processingFee;

    let finalTotal = Number((baseFinalTotal + processingFee).toFixed(2));

    return `
        <div class="payment_summary_box mb-4">

            <!-- TOTAL -->
            <div class="d-flex justify-content-between mb-2">
                <span>Total</span>
                <strong>$ ${itemTotal.toFixed(2)}</strong>
            </div>

            <!-- DISCOUNT AMOUNT -->
            <div class="d-flex justify-content-between mb-2">
                <span>Discount Amount  : ${discountValue} ${discountType === 'percent' ? '%' : 'Value'} </span>
                <strong style="color:#BA0009;">
                    - $ ${discountAmount.toFixed(2)}
                </strong>
            </div>

            <!-- SALES TAX -->
            <div class="d-flex justify-content-between mb-2">
                <span>Sales Tax (${salesTaxRate}%)</span>
                <strong>
                    + $ ${salesTaxCharge.toFixed(2)}
                </strong>
            </div>

            <!-- SHIPPING -->
            <div class="d-flex justify-content-between mb-2">
                <span>Shipping & Other (${shippingFeeRate}%)</span>
                <strong>
                    + $ ${shippingCharge.toFixed(2)}
                </strong>
            </div>

            <!-- PROCESSING FEE -->
            <div id="pos_processing_fee_row" class="justify-content-between mb-2" style="display: ${isCard ? 'flex' : 'none'};">
                <span>Processing Fee (3%)</span>
                <strong>
                    + $ ${processingFee.toFixed(2)}
                </strong>
            </div>

            <hr>

            <!-- FINAL TOTAL -->
            <div class="d-flex justify-content-between">
                <span style="font-weight:700;">Final Total</span>
                <strong style="font-size:18px;">
                    $ ${finalTotal.toFixed(2)}
                </strong>
            </div>

        </div>
    `;
}

// =========================
// PLACE Cash ORDER
// =========================

$(document).on('click', '.place_order_btn', function () {

    let customerCash = Number($('.customer_cash_input').val());

    let discount = window.discountAmount || 0;

    let discount_type= window.discountType;

    let discount_value= Number($('#discountValue').val() || 0);

    let discount_amount= window.discountAmount || 0;

    let total = window.finalTotal || window.currentCartTotal;

    let balance = customerCash - total;
    // console.log(currentDraftId);
    // BUTTON LOADING
    $('.place_order_btn')
        .prop('disabled', true)
        .text('PROCESSING...');

    $.ajax({

        url: "{{ route('placePosOrder') }}",

        method: "POST",

        data: {

            cart: tempCart,

            draft_id: currentDraftId,

            payment_method: 'cash',

            customer_cash: customerCash,

            total_amount: total,

            balance: balance,

            discount_type: window.discountType,
            discount_value: window.discountValue,
            discount_amount: window.discountAmount,
            shipping_charge: window.shippingCharge,
            shipping_fee_rate: window.shippingFeeRate || 0,
            sales_tax: window.salesTaxCharge,
            sales_tax_rate: window.salesTaxRate || 0,
            processing_fee: 0,
            invoice_total: window.finalTotal,
            final_total: window.finalTotal,

            _token: $('meta[name="csrf-token"]').attr('content')
        },

        success: function (res) {

            // CLEAR CART
            tempCart = [];


            // CLEAR STORAGE
            localStorage.removeItem('pos_cart');
            localStorage.removeItem('current_draft_id');

            currentDraftId = null;

            // =========================
            // CLEAR DISCOUNT + SHIPPING INPUTS
            // =========================
            window.discountType = 'amount';
            window.discountValue = 0;
            window.discountAmount = 0;
            window.shippingCharge = 0;
            window.shippingFeeRate = 0;
            window.salesTaxCharge = 0;
            window.salesTaxRate = 0;
            window.processingFee = 0;
            window.isCardPayment = false;
            window.finalTotal = 0;

            // clear inputs (important because they are dynamic)
            $('.discount_input').val('');
            $('.shipping_charge_input').val('');

            // reset summary text (if exists in DOM)
            $('.summary_discount_amount').text('- $ 0.00');
            $('.summary_final_total').text('$ 0.00');


            renderCart();

            // SHOW NORMAL SCREEN
            document.querySelector('.cart_footer').style.display = 'block';
            document.querySelector('.cart_topic_1').style.display = 'block';
            document.querySelector('.cart_topic_2').style.display = 'block';

            // =========================
            // PRINT RECEIPT / E-BILL
            // =========================
            posAlert('success', 'Order Placed', res.message || 'Order placed successfully.').then(function () {
                openEmailPopup(res.order);
            });
        },

        error: function (xhr) {

            console.log(xhr.responseText);

            posAlert('error', 'Order Failed', xhr.responseJSON?.message || 'Order placing failed.');

            $('.place_order_btn')
                .prop('disabled', false)
                .text('PLACE ORDER');
        }
    });
});

// =========================
// PLACE CARD ORDER
// =========================

$(document).on('click', '.place_card_order_btn', function () {

    let cardType = $('.card_type').val();

    let lastFour = $('.card_last_four').val();

    if (!cardType || lastFour.length !== 4) {

        posAlert('warning', 'Invalid Card Details', 'Please select a card type and enter the last 4 digits.');

        return;
    }

    let baseTotal = Number(window.finalTotal || window.currentCartTotal || 0);
    let processingFee = Number(window.processingFee || ((baseTotal * 3) / 100).toFixed(2));
    let total = Number((baseTotal + processingFee).toFixed(2));

    let discount = window.discountAmount || 0;

    $.ajax({

        url: "{{ route('placePosOrder') }}",

        method: "POST",

        data: {

            cart: tempCart,

            draft_id: currentDraftId,

            payment_method: 'card',

            card_type: cardType,

            card_last_four: lastFour,

            total_amount: total,

            discount_type: window.discountType,
            discount_value: window.discountValue,
            discount_amount: window.discountAmount,
            shipping_charge: window.shippingCharge,
            shipping_fee_rate: window.shippingFeeRate || 0,
            sales_tax: window.salesTaxCharge,
            sales_tax_rate: window.salesTaxRate || 0,
            processing_fee: processingFee,
            invoice_total: baseTotal,
            final_total: total,

            _token: $('meta[name="csrf-token"]').attr('content')
        },

        success: function (res) {
            console.log(res);

            // CLEAR CART
            tempCart = [];

            localStorage.removeItem('pos_cart');
            localStorage.removeItem('current_draft_id');

            currentDraftId = null;

            // =========================
            // CLEAR DISCOUNT + SHIPPING INPUTS
            // =========================
            window.discountType = 'amount';
            window.discountValue = 0;
            window.discountAmount = 0;
            window.shippingCharge = 0;
            window.shippingFeeRate = 0;
            window.salesTaxCharge = 0;
            window.salesTaxRate = 0;
            window.processingFee = 0;
            window.isCardPayment = false;
            window.finalTotal = 0;

            // clear inputs (important because they are dynamic)
            $('.discount_input').val('');
            $('.shipping_charge_input').val('');

            // reset summary text (if exists in DOM)
            $('.summary_discount_amount').text('- $ 0.00');
            $('.summary_final_total').text('$ 0.00');

            renderCart();

            document.querySelector('.cart_footer').style.display = 'block';
            document.querySelector('.cart_topic_1').style.display = 'block';
            document.querySelector('.cart_topic_2').style.display = 'block';

            // PRINT RECEIPT / E-BILL
            posAlert('success', 'Order Placed', res.message || 'Order placed successfully.').then(function () {
                openEmailPopup(res.order);
            });
        },

        error: function (xhr) {

            console.error(xhr.responseText);

            let response = xhr.responseJSON;
            if (!response && xhr.responseText) {
                try {
                    response = JSON.parse(xhr.responseText);
                } catch (e) {
                    response = {};
                }
            }

            posAlert('error', 'Order Failed', response?.message || 'Order placing failed.');
        }
    });
});

// =========================
// BARCODE SCANNER
// =========================

document.addEventListener("DOMContentLoaded", function () {

    let barcodeInput =
        document.getElementById("barcodeInput");

    let barcodeTimer;

    // CHECK
    if (!barcodeInput) {
        console.log("Barcode input not found");
        return;
    }

    // ENTER KEY SEARCH
    barcodeInput.addEventListener("keypress", function (e) {

        if (e.key === "Enter") {

            e.preventDefault();

            let barcode =
                this.value.trim();

            // console.log("Searching barcode:", barcode);

            searchByBarcode(barcode);
        }
    });

    // AUTO SCAN SEARCH
    let isScannerInput = false;

    barcodeInput.addEventListener("input", function () {

        clearTimeout(barcodeTimer);

        let value = this.value.trim();

        if (!value) return;

        barcodeTimer = setTimeout(() => {

            // SCANNER BARCODE
            if (
                value.startsWith('PRO-') ||
                value.split('-').length >= 3
            ) {

                isScannerInput = true;

                searchByBarcode(value);

                $("#barcodeInput").val('');
            }

        }, 300);

    });

    barcodeInput.addEventListener("blur", function () {

        let value = this.value.trim();

        if (!value) return;

        searchByBarcode(value);

    });

    barcodeInput.addEventListener("keypress", function (e) {

        if (e.key === "Enter") {

            e.preventDefault();

            let barcode = this.value.trim();

            searchByBarcode(barcode);

        }

    });

});


// =========================
// SEARCH BARCODE
// =========================

function searchByBarcode(barcode) {

    if (!barcode) return;

    // console.log("Searching barcode:", barcode);

    $.ajax({

        url: "{{ route('searchBarcode') }}",

        type: "GET",

        data: {
            barcode: barcode
        },

        dataType: "json",

        success: function (response) {

            // console.log(response);

            if (response.success) {

                addProductToCart(
                    response.product
                );

            } else {

                posAlert('error', 'Product Not Found', response.message || 'No product matched this barcode.');
            }

            // CLEAR INPUT
            $("#barcodeInput").val('');
        },

        error: function (xhr) {

            console.error(xhr.responseText);

            posAlert('error', 'Error', xhr.responseJSON?.message || 'Something went wrong while searching the barcode.');
        }
    });
}

barcodeInput.addEventListener("input", function () {

    let keyword = this.value.trim();

    if (keyword.length < 2) {

        $('#productSuggestions').hide();

        return;
    }

    $.ajax({

        url: "{{ route('barcodeSuggestions') }}",

        type: "GET",

        data: {
            keyword: keyword
        },

        success: function(res) {

            let html = '';

            res.products.forEach(product => {

                html += `
                    <div class="suggestion-item"
                        data-barcode="${product.barcode}">

                        <strong>${product.product_name}</strong><br>

                        ${product.barcode}
                    </div>
                `;
            });

            $('#productSuggestions')
                .html(html)
                .show();
        }

    });

});

// $(document).on(
//     'click',
//     '.suggestion-item',
//     function () {

//         let barcode =
//             $(this).data('barcode');

//         $('#barcodeInput').val('');

//         $('#productSuggestions').hide();

//         searchByBarcode(barcode);
//     }
// );

// =========================
// ADD PRODUCT TO CART
// =========================

function addProductToCart(product) {

    let existing = tempCart.find(item =>
        item.cart_key === product.cart_key
    );

    if (existing) {

        if (
            Number(existing.qty) >= Number(existing.stock)
        ) {
            posAlert('warning', 'Maximum Stock Reached', 'Cannot add more than the available stock quantity.');
            return;
        }

        existing.qty++;

    } else {

        tempCart.push(product);
    }

    renderCart();
}

const logoUrl = "{{ asset('assets') }}/pos/logo/logo_dark.png";

function printReceipt(order) {

    // =========================
    // ASK EMAIL
    // =========================

    PosSwal.fire({
        title: 'Send E-Bill',
        text: 'Enter customer email for E-Bill',
        input: 'email',
        inputPlaceholder: 'customer@example.com',
        showCancelButton: true,
        confirmButtonText: 'Send E-Bill',
        cancelButtonText: 'Cancel',
        inputValidator: function (value) {
            if (!value || !value.trim()) {
                return 'Email is required';
            }
        }
    }).then(function (result) {

        if (!result.isConfirmed) {
            return;
        }

        let email = result.value.trim();

        // =========================
        // SEND E-BILL
        // =========================

        fetch("{{ route('sendEBill') }}", {

            method: "POST",

            headers: {

                "Content-Type": "application/json",

                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },

            body: JSON.stringify({

                order_id: order.id,
                email: email
            })

        })

        .then(res => res.json())

        .then(data => {

            posAlert(
                data.success === false ? 'error' : 'success',
                data.success === false ? 'Sending Failed' : 'E-Bill Sent',
                data.message || 'E-Bill sent successfully.'
            );

        })

        .catch(err => {

            console.log(err);

            posAlert('error', 'Sending Failed', 'Email sending failed.');

        });
    });
}

function buildReceiptHtml(order) {

    let items = '';

    order.order_items.forEach(item => {

        let subtotal = item.quantity * item.unit_price;

        items += `
            <div style="margin-bottom:8px; border-bottom:1px dashed #ddd; padding-bottom:5px;">

                <div style="display:flex; justify-content:space-between;">
                    <b>${item.sub_product?.product_name ?? '-'}</b>
                    <span>${subtotal.toFixed(2)}</span>
                </div>

                <div style="font-size:12px; color:#555;">

                    Qty: ${item.quantity} × ${item.unit_price}

                    <br>

                    Size: ${item.size_detail?.size_name ?? '-'}

                    |

                    Color: ${item.color_detail?.color_name ?? '-'}
                </div>

            </div>
        `;
    });

    return `
        <div style="width:320px; font-family:Arial; padding:10px;">

            <!-- HEADER -->
            <h2 style="text-align:center;">ENCORE</h2>
            <p style="text-align:center;">Order #${order.id}</p>

            <hr>

            <!-- ITEMS -->
            ${items}

            <hr>

            <!-- SUMMARY -->
            <div style="font-size:14px;">

                <div style="display:flex; justify-content:space-between;">
                    <span>Sub Total</span>
                    <b>${Number(order.sub_total).toFixed(2)}</b>
                </div>

                <div style="display:flex; justify-content:space-between; color:red;">
                    <span>Discount</span>
                    <b>- ${Number(order.discount_amount).toFixed(2)}</b>
                </div>

                <div style="display:flex; justify-content:space-between;">
                    <span>Other Charges</span>
                    <b>+ ${Number(order.other_fee).toFixed(2)}</b>
                </div>

                <hr>

                <div style="display:flex; justify-content:space-between; font-size:16px;">
                    <b>Total</b>
                    <b>${Number(order.invoice_total).toFixed(2)}</b>
                </div>

            </div>

            <hr>

            <!-- CASH INFO -->
            ${order.payment_method === 'cash' ? `
                <div style="font-size:14px;">

                    <div style="display:flex; justify-content:space-between;">
                        <span>Customer Cash</span>
                        <b>${Number(order.customer_cash).toFixed(2)}</b>
                    </div>

                    <div style="display:flex; justify-content:space-between;">
                        <span>Balance</span>
                        <b>${Number(order.balance).toFixed(2)}</b>
                    </div>

                </div>
            ` : ''}

            <hr>

            <p style="text-align:center;">Thank You!</p>

        </div>
    `;
}

function generateReceiptImage(order, callback) {

    let container = document.getElementById("receiptToCapture");

    container.innerHTML = buildReceiptHtml(order);

    setTimeout(() => {

        html2canvas(container, {
            scale: 2,
            useCORS: true,
            backgroundColor: "#ffffff"
        }).then(canvas => {

            let image = canvas.toDataURL("image/png");

            callback(image);
        });

    }, 300); // IMPORTANT delay
}

// =========================
// OPEN EMAIL MODAL
// =========================

function openEmailPopup(order) {

    window.currentOrderForEmail = order;

    document.getElementById('emailModal').style.display = 'flex';
}

// =========================
// CLOSE MODAL
// =========================

function closeEmailModal() {

    document.getElementById('emailModal').style.display = 'none';

    document.getElementById('bill_email').value = '';
}

// =========================
// SEND EMAIL
// =========================

function sendEBillNow() {

    let email = document.getElementById('bill_email').value;

    let order = window.currentOrderForEmail;

    if (!email) {

        posAlert('warning', 'Email Required', 'Please enter a customer email address.');

        return;
    }
    showEncoreLoader();

    $.ajax({

        url: "{{ route('sendEBill') }}",

        method: "POST",

        data: {

            order_id: order.id,

            email: email,

            _token: $('meta[name="csrf-token"]').attr('content')
        },

        success: function(res) {
            console.log(res);

            closeEmailModal();

            hideEncoreLoader(); // HIDE LOADER

            posAlert(
                res.success === false ? 'error' : 'success',
                res.success === false ? 'Sending Failed' : 'E-Bill Sent',
                res.message || 'E-Bill sent successfully.'
            );

        },

        error: function(xhr) {

            console.log(xhr.responseText);

            hideEncoreLoader(); // HIDE LOADER

            posAlert('error', 'Sending Failed', xhr.responseJSON?.message || 'Email sending failed.');

        }
    });
}

// function printReceipt(order) {
//     console.log(order);

//     // =========================
//     // SIZE SHORT NAME FORMAT
//     // =========================

//     const sizeMap = {

//         'Youth': 'Y',
//         'Adult': 'A',

//         'XSmall': 'XS',
//         'Small': 'S',
//         'Medium': 'M',
//         'Large': 'L',

//         'XLarge': 'XL',
//         'XXLarge': 'XXL',

//         '2XLarge': '2XL',
//         '3XLarge': '3XL',
//         '4XLarge': '4XL'
//     };

//     // =========================
//     // CONVERT SIZE NAME
//     // =========================

//     function formatSizeName(sizeName) {

//         if (!sizeName) {
//             return '-';
//         }

//         let formatted = sizeName;

//         Object.keys(sizeMap).forEach(key => {

//             formatted = formatted.replace(
//                 key,
//                 sizeMap[key]
//             );

//         });

//         // REMOVE ALL SPACES
//         formatted = formatted.replace(/\s+/g, '');

//         return formatted;
//     }

//     let itemsHtml = '';

//     order.order_items.forEach(item => {

//         let subtotal = Number(item.quantity) * Number(item.unit_price);

//         itemsHtml += `
//             <tr>
//                 <td colspan="4" class="product-name">
//                     ${item.sub_product?.product_name ?? 'Product'}
//                 </td>
//             </tr>

//             <tr>

//                 <td>
//                     ${item.quantity} x ${Number(item.unit_price).toFixed(2)}
//                 </td>

//                 <td>
//                     ${formatSizeName(
//                         item.size_detail?.size_name
//                     )}
//                 </td>

//                 <td>
//                     ${item.color_detail?.pantone_code ?? '-'}
//                 </td>

//                 <td style="text-align:right;">
//                     ${subtotal.toFixed(2)}
//                 </td>

//             </tr>
//         `;
//     });

//     let html = `
//     <html>
//     <head>

//         <title>POS Receipt</title>

//         <style>

//             body{
//                 font-family: monospace;
//                 width: 80mm;
//                 margin:0 auto;
//                 padding:10px;
//                 color:#000;
//             }

//             .center{
//                 text-align:center;
//             }

//             .logo{
//                 width:120px;
//                 margin:auto;
//                 display:block;
//             }

//             table{
//                 width:100%;
//                 border-collapse:collapse;
//                 font-size:12px;
//             }

//             td{
//                 padding:3px 0;
//                 vertical-align:top;
//             }

//             .border-top{
//                 border-top:1px dashed #000;
//             }

//             .border-bottom{
//                 border-bottom:1px dashed #000;
//             }

//             .totals td{
//                 padding-top:5px;
//             }

//             .product-name{
//                 font-weight:bold;
//                 padding-top:8px;
//             }

//             .print-btn{
//                 width:100%;
//                 padding:10px;
//                 margin-top:15px;
//                 background:#000;
//                 color:#fff;
//                 border:none;
//                 cursor:pointer;
//             }

//             @media print {

//                 .print-btn{
//                     display:none;
//                 }

//                 body{
//                     width:80mm;
//                 }
//             }

//         </style>
//     </head>

//     <body>

//         <div class="center">

//             <img
//                 src="${logoUrl}"
//                 class="logo"
//             >

//             <h3>ENCORE</h3>

//             <p>
//                 Order #${order.id}
//             </p>

//             <p>
//                 ${new Date().toLocaleString()}
//             </p>

//         </div>

//         <table>

//             <tbody>

//                 ${itemsHtml}

//             </tbody>
//         </table>

//         <table class="totals border-top">

//             <tr>
//                 <td>Subtotal</td>
//                 <td style="text-align:right;">
//                     ${Number(order.sub_total).toFixed(2)}
//                 </td>
//             </tr>

//             ${
//                 Number(order.discount_amount) > 0
//                 ?
//                 `
//                 <tr>

//                     <td>

//                         Discount

//                         ${
//                             order.discount_type == 'percent'
//                             ?
//                             `(${Number(order.discount_value)}%)`
//                             :
//                             `(${Number(order.discount_value).toFixed(2)})`
//                         }

//                     </td>

//                     <td style="text-align:right;">

//                         -${Number(order.discount_amount).toFixed(2)}

//                     </td>

//                 </tr>
//                 `
//                 : ''
//             }

//             ${
//                 Number(order.other_fee) > 0
//                 ?
//                 `
//                 <tr>
//                     <td>Charges</td>
//                     <td style="text-align:right;">
//                         ${Number(order.other_fee).toFixed(2)}
//                     </td>
//                 </tr>
//                 `
//                 : ''
//             }

//             <tr class="border-top">
//                 <td>
//                     <strong>TOTAL</strong>
//                 </td>

//                 <td style="text-align:right;">
//                     <strong>
//                         ${Number(order.invoice_total).toFixed(2)}
//                     </strong>
//                 </td>
//             </tr>

//             ${
//                 order.payment_method == 'cash'
//                 ?
//                 `
//                 <tr>
//                     <td>Cash</td>
//                     <td style="text-align:right;">
//                         ${Number(order.customer_cash).toFixed(2)}
//                     </td>
//                 </tr>

//                 <tr>
//                     <td>Balance</td>
//                     <td style="text-align:right;">
//                         ${Number(order.balance).toFixed(2)}
//                     </td>
//                 </tr>
//                 `
//                 : ''
//             }

//         </table>

//         <div class="center" style="margin-top:15px;">

//             <p>Thank You!</p>

//         </div>

//         <button
//             onclick="window.print()"
//             class="print-btn"
//         >
//             PRINT BILL
//         </button>

//         <div style="margin-top:10px;">

//             <input type="email"
//                 id="bill_email"
//                 placeholder="Enter email address"
//                 style="
//                         width:100%;
//                         padding:10px;
//                         margin-bottom:10px;
//                         border:1px solid #ccc;
//                 ">

//             <button
//                 onclick="sendEBill(${order.id})"
//                 class="print-btn"
//                 style="background:#0d6efd;"
//             >
//                 SEND E-BILL
//             </button>

//         </div>

//     </body>
//     </html>
//     `;

//     let printWindow = window.open('', '', 'width=400,height=600');

//     printWindow.document.write(html);

//     printWindow.document.close();

//     printWindow.focus();


//     setTimeout(() => {

//         printWindow.print();

//     }, 500);
// }



</script>
