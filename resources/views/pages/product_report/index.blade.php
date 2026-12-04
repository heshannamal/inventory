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
        /* border-radius: initial; */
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
        background-color: #333F48 !important;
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
    .pending_card {
        color: #F4991A;
        background-color: #FFECD1;
        padding: 3px 8px;
        border-radius: 15px;
    }
    .withdrawn_card {
        color: #5C656D;
        background-color: #EBECED;
        padding: 3px 8px;
        border-radius: 15px;
    }
    .unfulfilled_card {
        color: #F4991A;
        background-color: #FFECD1;
        padding: 3px 8px;
        border-radius: 15px;
    }
    .paid_card {
        color: #84994F;
        background-color: #EEFEC6;
        padding: 3px 8px;
        border-radius: 15px;
    }
    .padding_5px_lr {
        padding: 0px 5px;
        display: flex;
    }
    .text_link {
        color: black;
        font-weight: 500;
        text-decoration: unset;
    }

    /* modal Css */
    .modal_gray_card {
        margin-top: 5px;
        padding: 5px;
        background-color: #858585;
    }
    .font_12_white {
        color: white;
        font-size: 12px;
    }
    .modal_width {
        min-width: 70%;
    }
    .modal_details_1 {
        color: #555555;
        font-size: 12px;
        padding: 10px 0px;
    }
    .modal_details_2 {
        /* color: #555555; */
        font-size: 12px;
        padding: 10px 0px;
    }
    .modal_table_header_text {
        border: unset;
        background-color: #D6D8DA !important;
        color: #0A0A0A !important;
        font-size: 13px;
        font-weight: 400;
    }
    /* End modal Css */

    .top_main_cards {
        background-color: transparent;
        border-color: unset;
        border: unset;
        box-shadow: unset;
        font-size: revert;
    }
    .padding_tleftu_top25 {
        /* padding-left: unset; */
        padding: 25px 10px;
    }
    .details_card {
        background: #FFFFFF;
        border: 1px solid #D9D9D9;
        border-radius: 8px;
        padding: 5px;
        height: 100%;
    }
    .main_card_topic {
        font-weight: 200;
        font-size: 14px;
    }
    .card_per {
        color: #03AF28;
        font-size: 12px;
    }
    .card_per_red {
        color: #FF0004;
        font-size: 12px;
    }
    .pending_color_box {
        border-radius: 2px;
        background-color: #47D6B6;
        width: 7px;
        height: 7px;
    }
    .order_color_box {
        border-radius: 2px;
        background-color: #ABFF7D;
        width: 7px;
        height: 7px;
    }
    .out_stock_color_box {
        border-radius: 2px;
        background-color: #FF2D6F;
        width: 7px;
        height: 7px;
    }
    .gray_box {
        border-radius: 2px;
        background-color: #9291A5;
        width: 7px;
        height: 7px;
    }
    .card_padding {
        padding: 0px 5px;
    }
    .filter_text_topic {
        font-weight: 600;
    }
    .calendar_div {
        padding: 6px 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 11px;
    }

    .calendar_div:hover {
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .daterangepicker {
    border-radius: 8px !important;
    font-size: 13px;
    }

</style>

    @section('topic')
        <div>
            <span class="top_topic_text">Product Reports</span>
        </div>
    @endsection

    <div class="col-lg-12" style="padding: 0px 10px;">
        <div class="row" style="margin: unset">


            <div class="ml-auto col-auto">
                <select name="top_main_cards" id="top_main_cards" class="top_main_cards">
                    <option value="this_month" selected>This Month</option>
                    <option value="this_year" selected>This Year</option>
                </select>
            </div>
        </div>
    </div>

<div class="col-lg-12 padding_tleftu_top25">
  <div class="row" style="margin: unset;">
    <div class="col-6 col-sm-4 col-md-3 col-lg card_padding">
        <div class="details_card">
            <div class="row " style="margin: unset;">
                <div class="col-auto">
                    <span class="main_card_topic">All Products</span>
                </div>
                <div class="col-auto ml-auto">
                    <span><i class="fa-solid fas fa-download"></i></span>
                </div>
                <div>
                    <span style="font-size: 25px;">105</span>
                </div>
                <div class="col-auto" style="padding-top: 4px;">
                    <span><i class="fa fas fa-sort-up"></i></span>
                </div>
                <div class="col-auto" style="padding: unset;">
                    <span class="card_per">25.2% last week</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-4 col-md-3 col-lg card_padding">
        <div class="details_card">
            <div class="row " style="margin: unset;">
                <div class="col-auto" style="padding: unset;">
                    <div class="pending_color_box"></div>
                </div>
                <div class="col-auto">
                    <span class="main_card_topic">In Stock Products</span>
                </div>
                <div class="col-auto ml-auto">
                    <span><i class="fa-solid fas fa-download"></i></span>
                </div>
                <div>
                    <span style="font-size: 25px;">25</span>
                </div>
                <div class="col-auto" style="padding-top: 4px;">
                    <span><i class="fa fas fa-sort-up"></i></span>
                </div>
                <div class="col-auto" style="padding: unset;">
                    <span class="card_per">25.2% last week</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-4 col-md-3 col-lg card_padding">
        <div class="details_card">
            <div class="row " style="margin: unset;">
                <div class="col-auto" style="padding: unset;">
                    <div class="order_color_box"></div>
                </div>
                <div class="col-auto">
                    <span class="main_card_topic">Out of stock product</span>
                </div>
                <div class="col-auto ml-auto">
                    <span><i class="fa-solid fas fa-download"></i></span>
                </div>
                <div>
                    <span style="font-size: 25px;">32</span>
                </div>
                <div class="col-auto" style="padding-top: 4px;">
                    <span><i class="fa fas fa-sort-up"></i></span>
                </div>
                <div class="col-auto" style="padding: unset;">
                    <span class="card_per">30.2% last week</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-4 col-md-3 col-lg card_padding">
        <div class="details_card">
            <div class="row " style="margin: unset;">
                <div class="col-auto" style="padding: unset;">
                    <div class="out_stock_color_box"></div>
                </div>
                <div class="col-auto">
                    <span class="main_card_topic">Active products</span>
                </div>
                <div class="col-auto ml-auto">
                    <span><i class="fa-solid fas fa-download"></i></span>
                </div>
                <div>
                    <span style="font-size: 25px;">23</span>
                </div>
                <div class="col-auto" style="padding-top: 4px;">
                    <span><i class="fa fas fa-sort-up"></i></span>
                </div>
                <div class="col-auto" style="padding: unset;">
                    <span class="card_per_red">3.2% last week</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-4 col-md-3 col-lg card_padding">
        <div class="details_card">
            <div class="row " style="margin: unset;">
                <div class="col-auto" style="padding: unset;">
                    <div class="gray_box"></div>
                </div>
                <div class="col-auto">
                    <span class="main_card_topic">Inactive products</span>
                </div>
                <div class="col-auto ml-auto">
                    <span><i class="fa-solid fas fa-download"></i></span>
                </div>
                <div>
                    <span style="font-size: 25px;">23</span>
                </div>
                <div class="col-auto" style="padding-top: 4px;">
                    <span><i class="fa fas fa-sort-up"></i></span>
                </div>
                <div class="col-auto" style="padding: unset;">
                    <span class="card_per">8.2% last week</span>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>

    <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;" >
            <div class="row" style="margin: unset">

                <div class="col-auto padding_5px_lr">
                    <div class="" style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text_topic">Product Report</span>
                    </div>
                </div>

                <div class="col-auto padding_5px_lr">
                    <div class="calendar_div" style="display: flex; align-items: center; gap: 6px;">
                        <i class="fa fa-calendar" style="color: #47D6B6;"></i>
                        <span id="selected-range" style="cursor: pointer;"></span>
                    </div>
                </div>


                <div class="col-auto padding_5px_lr">
                    <div class="filter_card"  style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text">Order |</span>
                        <select class="filter_text" name="" id="status">
                            <option class="filter_text" value="all">All</option>
                        </select>
                    </div>
                </div>
                <div class="col-auto padding_5px_lr">
                    <div class="filter_card"  style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text">inventory |</span>
                        <select class="filter_text" name="" id="inventory">
                            <option class="filter_text" value="all">All</option>
                        </select>
                    </div>
                </div>
                <div class="col-auto padding_5px_lr">
                    <div class="filter_card"  style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text">Category  |</span>
                        <select class="filter_text" name="" id="category">
                            <option class="filter_text" value="all">All</option>
                        </select>
                    </div>
                </div>
                <div class="col-auto padding_5px_lr">
                    <div class=""  style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text">X  Clear filters</span>

                    </div>
                </div>

                <div class="col-auto ml-auto padding_5px_lr">
                    <div class=""  style="display: flex; align-items: center; gap: 6px;">
                        <button type="button" class="green_button" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                            Create Report
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 15px;">
        <div class="card main_filter_card" style="padding: 10px;" >
            <div class="row" style="display: flex; align-items: center; gap: 6px; margin: unset; padding-bottom: 10px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-auto">
                    <div class=""  style="display: flex; align-items: center; gap: 6px;">
                        <input type="text" class="form-control" placeholder="search" style="font-size: 12px;">
                    </div>
                </div>
                <div class="col-auto ml-auto" style="padding: unset;">
                    <div class="row" style="margin: unset;">
                        <div class="col-auto">
                            <button class="gray_button">Export</button>
                        </div>

                    </div>
                </div>

            </div>

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                    <thead style="background-color: #D9D9D9;">
                        <th scope="col" class="table_header_text" style="text-align: center;">
                            <input type="checkbox" id="selectAll" style="width: 16px; height: 16px; cursor: pointer;">
                        </th>
                        <th scope="col" class="table_header_text"></th>
                        <th scope="col" class="table_header_text">Product</th>
                        <th scope="col" class="table_header_text">Status</th>
                        <th scope="col" class="table_header_text">inventory</th>
                        <th scope="col" class="table_header_text"  style="text-align: right;">Sales channels</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Markets</th>
                        <th scope="col" class="table_header_text">Category</th>
                        <th scope="col" class="table_header_text">Vendor</th>
                        <th scope="col" class="table_header_text"></th>
                    </thead>

                    <tbody id="pending_orders">
                        <tr style="border-bottom: 1px solid #DEDEDE;" class="main-row">
                            <td scope="col" style="text-align: center; vertical-align: middle !important;">
                                <input type="checkbox" class="row_checkbox rowCheckbox" style="width: 16px; height: 16px; cursor: pointer;">
                            </td>
                            <td scope="col" class="table_body_text_2">
                                <img src="{{ asset('assets') }}/product_img/test_product.png"
                                alt="image"
                                style="object-fit: cover; border-radius: 8px;">
                            </td>
                            <td scope="col" class="table_body_text_2" style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                Men's Pro Long Sleeve Performance Shirt in DezTek Lite
                            </td>

                            <td scope="col" class="table_body_text_2"><span class="draft_card">Draft</span></td>
                            <td scope="col" class="table_body_text_2" >0 in stock</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">3</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">5</td>
                            <td scope="col" class="table_body_text_2">Activewear Tops</td>
                            <td scope="col" class="table_body_text_2">Encore</td>
                            <td scope="col" class="table_body_text_2"><i class="fa-regular fas fa-eye"></i></td>
                        </tr>

                        <tr class="expandable-row" style="display: none; background-color: #fafafa;">
                            <td colspan="10" style="padding: unset; background-color: rgb(242, 242, 242);">
                                <table class="table table-sm" style="width: 100%;">
                                <thead style="background-color: #f7f7f7;">
                                    <tr>
                                        <th scope="col" class="table_header_text" style="text-align: center;"></th>
                                        <th scope="col" class="table_header_text"></th>
                                        <th scope="col" class="table_header_text">Variants</th>
                                        <th scope="col" class="table_header_text">Size</th>
                                        <th scope="col" class="table_header_text">stock</th>
                                        <th scope="col" class="table_header_text">Prices</th>
                                        <th scope="col" class="table_header_text">Discount</th>
                                        <th scope="col" class="table_header_text"></th>
                                        <th scope="col" class="table_header_text"></th>
                                        <th scope="col" class="table_header_text"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="variant-row">
                                        <td scope="col" class="table_body_text_2" style="text-align: center; vertical-align: middle !important; border: unset;">

                                        </td>
                                        <td scope="col" class="table_body_text_2"></td>
                                        <td scope="col" class="table_body_text_2" style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                            <span class="color_card"></span>Blue
                                        </td>

                                        <td scope="col" class="table_body_text_2"></td>
                                        <td scope="col" class="table_body_text_2" >
                                            <span>73 in stock for 5 variants</span> <br>
                                            <span style="color: color: #afafaf;">Last Update -</span> <span style="color: #52A8F5"> 25 AUG 25</span>
                                        </td>
                                        <td scope="col" class="table_body_text_2" >68.00$</td>
                                        <td scope="col" class="table_body_text_2" >0</td>
                                        <td scope="col" class="table_body_text_2"></td>
                                        <td scope="col" class="table_body_text_2"></td>
                                        <td scope="col" class="table_body_text_2"><i class="fa-regular fas fa-eye"></i></td>
                                    </tr>
                                </tbody>
                                </table>
                            </td>
                        </tr>

                        <tr style="border-bottom: 1px solid #DEDEDE;" class="main-row">
                            <td scope="col" style="text-align: center; vertical-align: middle !important;">
                                <input type="checkbox" class="row_checkbox rowCheckbox" style="width: 16px; height: 16px; cursor: pointer;">
                            </td>
                            <td scope="col" class="table_body_text_2">
                                <img src="{{ asset('assets') }}/product_img/test_product.png"
                                alt="image"
                                style="object-fit: cover; border-radius: 8px;">
                            </td>
                            <td scope="col" class="table_body_text_2" style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                Men's Pro Long Sleeve Performance Shirt in DezTek Lite
                            </td>

                            <td scope="col" class="table_body_text_2"><span class="active_card">Active</span></td>
                            <td scope="col" class="table_body_text_2" >
                                <span>73 in stock for 5 variants</span> <br>
                                <span style="color: color: #afafaf;">Last Update -</span> <span style="color: #52A8F5"> 25 AUG 25</span>
                            </td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">3</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">5</td>
                            <td scope="col" class="table_body_text_2">Activewear Tops</td>
                            <td scope="col" class="table_body_text_2">Encore</td>
                            <td scope="col" class="table_body_text_2"><i class="fa-regular fas fa-eye"></i></td>
                        </tr>

                        <tr class="expandable-row" style="display: none; background-color: #fafafa;">
                            <td colspan="10" style="padding: unset; background-color: rgb(242, 242, 242);">
                                <table class="table table-sm" style="width: 100%;">
                                <thead style="background-color: #f7f7f7;">
                                    <tr>
                                        <th scope="col" class="table_header_text" style="text-align: center;"></th>
                                        <th scope="col" class="table_header_text"></th>
                                        <th scope="col" class="table_header_text">Variants</th>
                                        <th scope="col" class="table_header_text">Size</th>
                                        <th scope="col" class="table_header_text">stock</th>
                                        <th scope="col" class="table_header_text">Prices</th>
                                        <th scope="col" class="table_header_text">Discount</th>
                                        <th scope="col" class="table_header_text"></th>
                                        <th scope="col" class="table_header_text"></th>
                                        <th scope="col" class="table_header_text"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="variant-row">
                                        <td scope="col" class="table_body_text_2" style="text-align: center; vertical-align: middle !important; border: unset;">

                                        </td>
                                        <td scope="col" class="table_body_text_2"></td>
                                        <td scope="col" class="table_body_text_2" style="max-width: 180px; white-space: normal; word-wrap: break-word;">
                                            <span class="color_card"></span>Blue
                                        </td>

                                        <td scope="col" class="table_body_text_2"></td>
                                        <td scope="col" class="table_body_text_2" >
                                            <span>73 in stock for 5 variants</span> <br>
                                            <span style="color: color: #afafaf;">Last Update -</span> <span style="color: #52A8F5"> 25 AUG 25</span>
                                        </td>
                                        <td scope="col" class="table_body_text_2" >68.00$</td>
                                        <td scope="col" class="table_body_text_2" >0</td>
                                        <td scope="col" class="table_body_text_2"></td>
                                        <td scope="col" class="table_body_text_2"></td>
                                        <td scope="col" class="table_body_text_2"><i class="fa-regular fas fa-eye"></i></td>
                                    </tr>
                                </tbody>
                                </table>
                            </td>
                        </tr>


                    </tbody>

                </table>
            </div>

        </div>
    </div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Moment.js -->
<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

<!-- Daterangepicker -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>

        // date range selection
        $(function() {
        // Default start = today, end = 30 days from today
        const start = moment();
        const end = moment().add(30, 'days');

        function updateDisplay(start, end) {
            $('#selected-range').html(start.format('DD MMM YY') + ' – ' + end.format('DD MMM YY'));
        }

        $('#selected-range').daterangepicker({
            startDate: start,
            endDate: end,
            opens: 'right',
            showDropdowns: true,
            alwaysShowCalendars: true,
            linkedCalendars: false,
            autoUpdateInput: false,
            locale: {
            format: 'DD MMM YY',
            cancelLabel: 'Clear'
            }
        }, function(start, end) {
            updateDisplay(start, end);
        });

        // Set initial range display
        updateDisplay(start, end);
        });

        //End date range selection

        document.querySelectorAll(".main-row").forEach((row) => {
            row.addEventListener("click", function (e) {
                // Ignore click if it's on checkbox
                if (e.target.tagName === "INPUT" || e.target.type === "checkbox") return;

                const nextRow = row.nextElementSibling;
                if (nextRow && nextRow.classList.contains("expandable-row")) {
                // Toggle visibility
                nextRow.style.display = nextRow.style.display === "none" ? "table-row" : "none";
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('click', function(e) {
                const row = e.target.closest('.variant-row');
                if (!row) return;

                // If already expanded, remove extra rows
                if (row.classList.contains('expanded')) {
                    document.querySelectorAll('.sub-row[data-parent="'+row.dataset.id+'"]').forEach(r => r.remove());
                    row.classList.remove('expanded');
                    return;
                }

                // Remove other expanded rows
                document.querySelectorAll('.sub-row').forEach(r => r.remove());
                document.querySelectorAll('.variant-row.expanded').forEach(r => r.classList.remove('expanded'));

                // Mark this row as expanded
                row.classList.add('expanded');
                row.dataset.id = Math.random().toString(36).substr(2, 5);

                // Example sub-rows to append
                const subRows = [
                    { variant: 'Blue - M', size: 'M', stock: '20', price: '$65.00', discount: '0%' },
                    { variant: 'Blue - L', size: 'L', stock: '25', price: '$70.00', discount: '5%' }
                ];

                subRows.forEach(data => {
                    const newRow = document.createElement('tr');
                    newRow.classList.add('sub-row');
                    newRow.setAttribute('data-parent', row.dataset.id);
                    newRow.style.background = 'rgb(247, 247, 247)';
                    newRow.innerHTML = `
                        <td scope="col" class="table_body_text_2"></td>
                        <td scope="col" class="table_body_text_2"></td>
                        <td scope="col" class="table_body_text_2" style="padding-left: 40px;"></td>
                        <td scope="col" class="table_body_text_2">${data.size}</td>
                        <td scope="col" class="table_body_text_2">${data.stock}</td>
                        <td scope="col" class="table_body_text_2"></td>
                        <td scope="col" class="table_body_text_2"></td>
                        <td scope="col" class="table_body_text_2"></td>
                        <td scope="col" class="table_body_text_2"></td>
                        <td scope="col" class="table_body_text_2"> <i class="fa-regular fas fa-eye"></i> </td>
                    `;
                    row.insertAdjacentElement('afterend', newRow);
                });
            });
        });

        // When header checkbox clicked → toggle all
        document.getElementById("selectAll").addEventListener("change", function () {
            const isChecked = this.checked;
            document.querySelectorAll(".rowCheckbox").forEach(cb => cb.checked = isChecked);
        });

        // If any single row checkbox changes → update header checkbox state
        document.querySelectorAll(".rowCheckbox").forEach(cb => {
            cb.addEventListener("change", function () {
            const all = document.querySelectorAll(".rowCheckbox").length;
            const checked = document.querySelectorAll(".rowCheckbox:checked").length;
            document.getElementById("selectAll").checked = (all === checked);
            });
        });
    </script>

@endsection
