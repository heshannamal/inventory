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
    .font_14_gray {
        color: #5C656D;
        font-size: 14px;
    }
    .font_14_green {
        color: #03AF28;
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
    .green_circle {
        border-radius: 50%;
        background-color: #00DD82;
        width: 7px;
        height: 7px;
    }
    .card_padding {
        padding: 0px 5px;
        padding-bottom: 10px;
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
    /* Make parent row equal height */
    .row.equal-height {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
    }

    /* Left side cards */
    .details_card {
        height: 100%;
    }

    /* Background image section */
    .background_img {
        width: 100%;
        height: 100%;
        background-position: center;
        background-repeat: no-repeat;
        background-size: contain; /* shows full image without cropping */
        background-color: white;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        padding: 10px;
    }

    /* Optional: add smooth resizing behavior */
    @media (max-width: 992px) {
        .row.equal-height {
            flex-direction: column;
        }
        .background_img {
            min-height: 250px;
        }
    }
    .live_card {
        width: 120px;
        background-color: rgb(240, 240, 240);
        border-radius: 5px;
        box-shadow: 0px 4px 4px 0px #0000001A;
    }
    .estate_card {
        width: 200px;
        background-color: rgb(240, 240, 240);
        box-shadow: 0px 4px 4px 0px #0000001A;
        position: absolute;
        bottom: 20px;
    }

</style>

    @section('topic')
        <div>
            <span class="top_topic_text">Checkout Inside Report</span>
        </div>
    @endsection

    <div class="col-lg-12" style="padding: 0px 10px;">
       <div class="row equal-height" style="margin: unset;">
            <div class="col-lg-5">

                <div class="row" style="margin: unset;">
                    <div class="ml-auto col-auto" style="padding-bottom: 13px;">
                        <select name="top_main_cards" id="top_main_cards" class="top_main_cards">
                            <option value="this_month" selected>This Month</option>
                            <option value="this_year" selected>This Year</option>
                        </select>
                    </div>
                </div>

                <div class="row" style="margin: unset;">
                    <div class="col-lg-6 col-md-12 col-sm-12 card_padding">
                        <div class="details_card">
                            <div class="row " style="margin: unset;">
                                <div class="col-auto">
                                    <span class="main_card_topic">Organic traffic</span>
                                </div>
                                <div class="col-auto ml-auto">
                                    <span><i class="fa-solid fas fa-download"></i></span>
                                </div>
                                <div>
                                    <span style="font-size: 25px;">33.1k</span>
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
                    <div class="col-lg-6 col-md-12 col-sm-12 card_padding">
                        <div class="details_card">
                            <div class="row " style="margin: unset;">
                                <div class="col-auto" style="padding: unset;">
                                    <div class="pending_color_box"></div>
                                </div>
                                <div class="col-auto">
                                    <span class="main_card_topic">Top pages</span>
                                </div>
                                <div class="col-auto ml-auto">
                                    <span><i class="fa-solid fas fa-download"></i></span>
                                </div>
                                <div>
                                    <span style="font-size: 25px;">25K</span>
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
                    <div class="col-lg-6 col-md-12 col-sm-12 card_padding">
                        <div class="details_card">
                            <div class="row " style="margin: unset;">
                                <div class="col-auto" style="padding: unset;">
                                    <div class="order_color_box"></div>
                                </div>
                                <div class="col-auto">
                                    <span class="main_card_topic">Top Products</span>
                                </div>
                                <div class="col-auto ml-auto">
                                    <span><i class="fa-solid fas fa-download"></i></span>
                                </div>
                                <div>
                                    <span style="font-size: 25px;">16K</span>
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
                    <div class="col-lg-6 col-md-12 col-sm-12 card_padding">
                        <div class="details_card">
                            <div class="row " style="margin: unset;">
                                <div class="col-auto" style="padding: unset;">
                                    <div class="out_stock_color_box"></div>
                                </div>
                                <div class="col-auto">
                                    <span class="main_card_topic">Low traffic products</span>
                                </div>
                                <div class="col-auto ml-auto">
                                    <span><i class="fa-solid fas fa-download"></i></span>
                                </div>
                                <div>
                                    <span style="font-size: 25px;">0.2K</span>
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

                </div>

            </div>
            <div class="col-lg-7">

                <div class="row" style="margin: unset;">
                    <div class="ml-auto col-auto" style="padding-bottom: 13px; padding-right: unset;">
                        <select name="top_main_cards" id="top_main_cards" class="top_main_cards">
                            <option value="this_month" selected>This Month</option>
                            <option value="this_year" selected>This Year</option>
                        </select>
                    </div>
                </div>

                <div class="row" style="margin: unset; height: 82%;">
                    <div style="padding: unset;">
                        <div class="background_img"
                            style="background-image: url('{{ asset('assets/inside_report/world_map.png') }}');">

                            <div class="live_card">
                                <div class="row" style="margin: unset; align-items: center;">
                                    <div class="col-auto" style="">
                                        <div class="green_circle"></div>
                                    </div>
                                    <div class="col-auto" style="padding: unset;">
                                        <span class="font_13_gray">5 live visitors</span>
                                    </div>


                                </div>
                            </div>

                            <div class="estate_card">
                                <div class="row" style="margin: unset;">
                                    <div class="col-auto" style="">
                                        <img src="{{ asset('assets') }}/inside_report/us.png"
                                        alt="image"
                                        style="object-fit: cover; width: 23px;">
                                    </div>
                                    <div class="col-auto" style="padding: unset;">
                                        <span class="font_13_gray">United States</span>
                                    </div>
                                    <div class="col-auto ml-auto" style="padding: unset;">
                                        <span class="font_14_green">90% </span>
                                    </div>
                                </div>
                                <div class="row" style="margin: unset;">
                                    <div class="col-auto" style="">
                                        <img src="{{ asset('assets') }}/inside_report/france.png"
                                        alt="image"
                                        style="object-fit: cover; width: 23px;">
                                    </div>
                                    <div class="col-auto" style="padding: unset;">
                                        <span class="font_13_gray">France</span>
                                    </div>
                                    <div class="col-auto ml-auto" style="padding: unset;">
                                        <span class="font_14_green">5% </span>
                                    </div>
                                </div>
                                <div class="row" style="margin: unset;">
                                    <div class="col-auto" style="">
                                        <img src="{{ asset('assets') }}/inside_report/india.png"
                                        alt="image"
                                        style="object-fit: cover; width: 23px;">
                                    </div>
                                    <div class="col-auto" style="padding: unset;">
                                        <span class="font_13_gray">India</span>
                                    </div>
                                    <div class="col-auto ml-auto" style="padding: unset;">
                                        <span class="font_14_green">3% </span>
                                    </div>
                                </div>
                                <div class="row" style="margin: unset;">
                                    <div class="col-auto" style="">
                                        <img src="{{ asset('assets') }}/inside_report/sweden.png"
                                        alt="image"
                                        style="object-fit: cover; width: 23px;">
                                    </div>
                                    <div class="col-auto" style="padding: unset;">
                                        <span class="font_13_gray">Sweden</span>
                                    </div>
                                    <div class="col-auto ml-auto" style="padding: unset;">
                                        <span class="font_14_green">2% </span>
                                    </div>
                                </div>
                                <div class="row" style="margin: unset;">
                                    <div class="col-auto" style="">
                                        <img src="{{ asset('assets') }}/inside_report/brazil.png"
                                        alt="image"
                                        style="object-fit: cover; width: 23px;">
                                    </div>
                                    <div class="col-auto" style="padding: unset;">
                                        <span class="font_13_gray">Brazil</span>
                                    </div>
                                    <div class="col-auto ml-auto" style="padding: unset;">
                                        <span class="font_14_green">3% </span>
                                    </div>
                                </div>
                            </div>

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
                        <span class="filter_text">Status |</span>
                        <select class="filter_text" name="" id="status">
                            <option class="filter_text" value="all">All</option>
                        </select>
                    </div>
                </div>
                <div class="col-auto padding_5px_lr">
                    <div class="filter_card"  style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text">Inventory |</span>
                        <select class="filter_text" name="" id="payment_status">
                            <option class="filter_text" value="all">All</option>
                        </select>
                    </div>
                </div>
                <div class="col-auto padding_5px_lr">
                    <div class="filter_card"  style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text">Category  |</span>
                        <select class="filter_text" name="" id="delivery_method">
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
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text" style="width: 40px; text-align:center;">
                            <input type="checkbox" id="selectAll" />
                        </th>
                        <th scope="col" class="table_header_text">Custom ID</th>
                        <th scope="col" class="table_header_text">Name</th>
                        <th scope="col" class="table_header_text">Register Date</th>
                        <th scope="col" class="table_header_text">Last Login</th>
                        <th scope="col" class="table_header_text">Email Address</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Mobile Number</th>
                        <th scope="col" class="table_header_text">Country</th>
                        <th scope="col" class="table_header_text" >Shipping Address</th>
                    </thead>

                    <tbody id="pending_orders">
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td style="text-align:center;">
                                <input type="checkbox" class="rowCheckbox" />
                            </td>
                            <td scope="col" class="table_body_text_2">
                                <a href="#" class="text_link" data-bs-toggle="modal" data-bs-target="#orderDetailsModal">
                                    #1624
                                </a>
                            </td>
                            <td scope="col" class="table_body_text_2">Sarah Johnson</td>
                            <td scope="col" class="table_body_text_2">19 Sep, 2025</td>
                            <td scope="col" class="table_body_text_2">21 Sep, 2025</td>
                            <td scope="col" class="table_body_text_2">debra.holt@example.com</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">+91876543211</td>
                            <td scope="col" class="table_body_text_2">UK</td>
                            <td scope="col" class="table_body_text_2">17 Elm St, London, UK</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #DEDEDE;">
                            <td style="text-align:center;">
                                <input type="checkbox" class="rowCheckbox" />
                            </td>
                            <td scope="col" class="table_body_text_2">
                                <a href="#" class="text_link" data-bs-toggle="modal" data-bs-target="#orderDetailsModal">
                                    #1626
                                </a>
                            </td>
                            <td scope="col" class="table_body_text_2">Sarah Johnson</td>
                            <td scope="col" class="table_body_text_2">19 Sep, 2025</td>
                            <td scope="col" class="table_body_text_2">21 Sep, 2025</td>
                            <td scope="col" class="table_body_text_2">debra.holt@example.com</td>
                            <td scope="col" class="table_body_text_2" style="text-align: right;">+91876543211</td>
                            <td scope="col" class="table_body_text_2">UK</td>
                            <td scope="col" class="table_body_text_2">17 Elm St, London, UK</td>
                        </tr>

                    </tbody>

                </table>
            </div>
        </div>
    </div>


    <!-- jQuery -->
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
