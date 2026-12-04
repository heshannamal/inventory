@extends('layouts.pos.app')

@section('posContent')

<link href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>

    .search_section_hide {
        display: none;
    }

    .daily_open_and_close {
        padding: 25px;
        background-color: white;
        margin-top: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

.report_wrapper{
    padding:20px;
}

.report_card{
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.summary_card{
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
    height:100%;
}

.summary_title{
    font-size:13px;
    color:#888;
}

.summary_value{
    font-size:28px;
    font-weight:700;
}

.report_tabs{
    display:flex;
    gap:30px;
    border-bottom:1px solid #e5e5e5;
    margin-bottom:25px;
    position:relative;
}

/* TAB ITEM */
.report_tab{
    padding:12px 5px;
    cursor:pointer;
    font-weight:500;
    color:#777;
    position:relative;
    transition:0.3s;
}

/* HOVER EFFECT */
.report_tab:hover{
    color:rgba(179, 70, 70, 1);
}

/* ACTIVE TAB TEXT */
.report_tab.active{
    color:rgba(179, 70, 70, 1);
    font-weight:600;
}

/* UNDERLINE ANIMATION */
.report_tab::after{
    content:'';
    position:absolute;
    left:0;
    bottom:-1px;
    width:0%;
    height:3px;
    background:rgba(179, 70, 70, 1);
    transition:0.3s;
    border-radius:10px;
}

/* ACTIVE UNDERLINE */
.report_tab.active::after{
    width:100%;
}

/* OPTIONAL: smooth underline movement effect */
.report_tab{
    position:relative;
}

.chart_box{
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

#pagination {
    display: flex;
    gap: 6px;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 15px;
}

.page-btn {
    padding: 6px 12px;
    border: 1px solid #e5e5e5;
    background: #fff;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.2s;
    font-size: 14px;
}

.page-btn:hover {
    background: #bebebe;
    color: #fff;
    border-color: #bebebe;
}

.page-btn.active {
    background: #bebebe;
    color: #fff;
    border-color: #bebebe;
}

.page-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.dots {
    padding: 0 5px;
    color: #888;
}
.table thead th {
    background-color: #212529;
    color: white;
    font-weight: 100;
    font-size: 13px;
}
.table tbody td {
    font-weight: 100;
    font-size: 14px;
}
.form-control {
    font-size: 13px;
}
.excel_btn {
    background-color: rgba(16, 144, 35, 0.68);
    border: unset;
    font-size: 12px;
}
.pdf_btn {
    background-color: rgba(179, 70, 70, 1);
    border: unset;
    font-size: 12px;
}

</style>

<div class="row" style="margin: unset;">
    <div class="col-lg-12 padding_unset">

        <div class="top_nav_bar">
            @include('layouts.pos.navbar.topbar')
        </div>

        <div class="daily_open_and_close">

            <div class="report_wrapper" style="padding-top: unset;">

                {{-- SUMMARY CARDS --}}

                <div class=" text-end" style="padding-bottom: 20px;">

                    <a href="javascript:void(0)"
                        onclick="exportReport('excel')"
                        class="btn btn-success excel_btn">

                        <i class="fa fa-file-excel"></i> Excel

                    </a>

                    <a href="javascript:void(0)"
                        onclick="exportReport('pdf')"
                        class="btn btn-danger pdf_btn">

                        <i class="fa fa-file-pdf"></i> PDF

                    </a>

                </div>

                <div class="row mb-4">

                    <div class="col-lg-3">
                        <div class="summary_card">
                            <div class="summary_title">Total Sales</div>
                            <div class="summary_value" id="totalSales">
                                $0
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="summary_card">
                            <div class="summary_title">Orders</div>
                            <div class="summary_value" id="totalOrders">
                                0
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="summary_card">
                            <div class="summary_title">Cash Sales</div>
                            <div class="summary_value" id="cashSales">
                                $0
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="summary_card">
                            <div class="summary_title">Card Sales</div>
                            <div class="summary_value" id="cardSales">
                                $0
                            </div>
                        </div>
                    </div>

                </div>

                {{-- TABS --}}

                <div class="report_tabs">

                    <div class="report_tab active" data-target="ordersTab">
                        Order Wise
                    </div>

                    <div class="report_tab" data-target="analyticsTab">
                        Analytics
                    </div>

                </div>

                <div class="report_card mb-3">

                    <div class="row">

                        <div class="col-lg-3">
                            <select id="dateFilter" class="form-control">
                                <option value="">All Dates</option>
                                <option value="today">Today</option>
                                <option value="yesterday">Yesterday</option>
                                <option value="this_week">This Week</option>
                                <option value="last_week">Last Week</option>
                                <option value="this_month">This Month</option>
                                <option value="last_month">Last Month</option>
                                <option value="this_year">This Year</option>
                                <option value="last_year">Last Year</option>
                                <option value="custom">Custom Range</option> <!-- NEW -->
                            </select>
                        </div>

                        <div class="col-lg-3" id="dateRangeDiv" style="display:none;">
                            <input type="text" id="dateRange" class="form-control" placeholder="Select Date Range">
                        </div>

                        <div class="col-lg-3 order-filters">
                            <select id="paymentFilter" class="form-control">
                                <option value="">All Payments</option>
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                            </select>
                        </div>

                        <div class="col-lg-3 order-filters">
                            <input type="text"
                                id="orderSearch"
                                class="form-control"
                                placeholder="Order ID">
                        </div>

                    </div>

                </div>

                {{-- ORDER TAB --}}

                <div id="ordersTab">

                    <div class="report_card">

                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Payment</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody id="ordersBody"></tbody>
                        </table>

                        <div id="pagination" class="mt-3"></div>

                    </div>

                </div>

                {{-- ANALYTICS TAB --}}

                <div id="analyticsTab"
                    style="display:none;">

                    <div class="row">

                        <div class="col-lg-6 mb-4">

                            <div class="chart_box">

                                <canvas id="salesChart"></canvas>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="chart_box">

                                <canvas id="productChart"></canvas>

                            </div>

                        </div>

                        <div class="col-lg-6 mb-4">

                            <div class="chart_box">

                                <canvas id="paymentChart"></canvas>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="chart_box">

                                <canvas id="hourlyChart"></canvas>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>

let table;

$(function(){

    loadSummary();

    // initTable();
    loadOrders();
    loadCharts();

});

$('.report_tab').click(function(){

    $('.report_tab').removeClass('active');
    $(this).addClass('active');

    $('#ordersTab,#analyticsTab').hide();

    const target = $(this).data('target');

    $('#' + target).show();

    if(target === 'analyticsTab'){
        $('.order-filters').hide();
    }else{
        $('.order-filters').show();
    }

});


let currentPage = 1;

function loadOrders(page = 1) {

    currentPage = page;

    let range = getDateRange();

    $.get("{{ route('posReports.orders') }}", {
        page: page,
        ...getFilters()
    }, function(res) {

        let rows = '';

        res.data.forEach(o => {
            let hasReturns = Boolean(o.has_returns);
            let statusBadge = '';
            if (o.return_status === 'full') {
                statusBadge = ' <span class="badge bg-danger" style="font-size:10px;">Returned</span>';
            } else if (o.return_status === 'partial') {
                statusBadge = ' <span class="badge bg-warning text-dark" style="font-size:10px;">Partial Return</span>';
            } else if (o.return_status === 'exchanged') {
                statusBadge = ' <span class="badge bg-primary" style="font-size:10px;">Exchanged</span>';
            }

            let netItems = o.net_items_count ?? o.items_count;
            let itemsCell = hasReturns
                ? `${netItems} <small class="text-muted">(Orig: ${o.items_count}, Ret: ${o.returned_items_count || 0})</small>`
                : `${o.items_count}`;

            let netTotal = Number(o.net_invoice_total ?? o.invoice_total ?? 0).toFixed(2);
            let totalCell = hasReturns
                ? `<strong>$${netTotal}</strong><br><small class="text-muted">Sale: $${Number(o.invoice_total || 0).toFixed(2)}${Number(o.refunded_amount || 0) > 0 ? ` &bull; <span class="text-danger">Refunded: -$${Number(o.refunded_amount).toFixed(2)}</span>` : ''}</small>`
                : `$${Number(o.invoice_total || 0).toFixed(2)}`;

            rows += `
                <tr>
                    <td>#${o.id}${statusBadge}</td>
                    <td>${formatDate(o.created_at)}</td>
                    <td>${o.payment_method}</td>
                    <td>${itemsCell}</td>
                    <td>${totalCell}</td>
                </tr>
            `;
        });

        function formatDate(dateString) {

            let date = new Date(dateString);

            let month = String(date.getMonth() + 1).padStart(2, '0');
            let day = String(date.getDate()).padStart(2, '0');
            let year = date.getFullYear();

            return `${month}/${day}/${year}`;
        }

        $('#ordersBody').html(rows);

        renderPagination(res.current_page, res.last_page);
    });
}

function renderPagination(current, last) {

    let html = '';

    // =====================
    // PREV BUTTON
    // =====================
    html += `
        <button class="page-btn ${current === 1 ? 'disabled' : ''}"
            onclick="loadOrders(${current - 1})"
            ${current === 1 ? 'disabled' : ''}>
            ‹ Prev
        </button>
    `;

    // =====================
    // PAGE RANGE LOGIC
    // =====================
    let start = Math.max(1, current - 4);
    let end = Math.min(last, current + 4);

    // keep max 10 buttons
    if (end - start < 9) {
        if (start === 1) {
            end = Math.min(last, start + 9);
        } else if (end === last) {
            start = Math.max(1, end - 9);
        }
    }

    // =====================
    // FIRST PAGE + ELLIPSIS
    // =====================
    if (start > 1) {
        html += `
            <button class="page-btn" onclick="loadOrders(1)">1</button>
        `;

        if (start > 2) {
            html += `<span class="dots">...</span>`;
        }
    }

    // =====================
    // PAGE NUMBERS
    // =====================
    for (let i = start; i <= end; i++) {

        html += `
            <button class="page-btn ${i === current ? 'active' : ''}"
                onclick="loadOrders(${i})">
                ${i}
            </button>
        `;
    }

    // =====================
    // LAST PAGE + ELLIPSIS
    // =====================
    if (end < last) {

        if (end < last - 1) {
            html += `<span class="dots">...</span>`;
        }

        html += `
            <button class="page-btn" onclick="loadOrders(${last})">${last}</button>
        `;
    }

    // =====================
    // NEXT BUTTON
    // =====================
    html += `
        <button class="page-btn ${current === last ? 'disabled' : ''}"
            onclick="loadOrders(${current + 1})"
            ${current === last ? 'disabled' : ''}>
            Next ›
        </button>
    `;

    $('#pagination').html(html);
}


$('#dateFilter,#paymentFilter').change(function(){

    // table.ajax.reload();
    loadOrders();

    loadSummary();

    loadCharts();

});

$('#dateFilter').change(function () {

    if ($(this).val() === 'custom') {
        $('#dateRangeDiv').show();
    } else {
        $('#dateRangeDiv').hide();
    }

    loadOrders();
    loadSummary();
    loadCharts();
});

flatpickr("#dateRange", {
    mode: "range",
    dateFormat: "Y-m-d",
    onClose: function(){

        refreshAll();
    }
});

function refreshAll(){

    loadOrders();
    loadSummary();
    loadCharts();
}

function getFilters() {

    let range = getDateRange();

    return {
        date_filter: $('#dateFilter').val(),
        start_date: range.start,
        end_date: range.end,
        payment: $('#paymentFilter').val(),
        search_order: $('#orderSearch').val()
    };
}

function getDateRange() {
    let range = $('#dateRange').val();

    if (!range || !range.includes(' to ')) {
        return { start: null, end: null };
    }

    let dates = range.split(' to ');

    return {
        start: dates[0].trim(),
        end: dates[1].trim()
    };
}

$('#orderSearch').keyup(function(){

    // table.ajax.reload();
    loadOrders();

});

function loadSummary(){

    $.get("{{ route('posReports.summary') }}", getFilters(), function(res){

        $('#totalSales').text('$' + res.total_sales);
        $('#totalOrders').text(res.orders);
        $('#cashSales').text('$' + res.cash_sales);
        $('#cardSales').text('$' + res.card_sales);
    });
}


function loadCharts(){

    $.get("{{ route('posReports.charts') }}", getFilters(), function(res){

        renderSalesChart(res.salesTrend);
        renderPaymentChart(res.paymentMethods);
        renderProductChart(res.topProducts);
        renderHourlyChart(res.periodSales);
    });
}

function renderSalesChart(data){

    const existing = Chart.getChart("salesChart");
    if(existing){
        existing.destroy();
    }

    new Chart(document.getElementById('salesChart'),{

        type:'line',

        data:data,

        options:{
            responsive:true,

            plugins:{
                title:{
                    display:true,
                    text:'Sales Trend'
                }
            },

            scales:{
                x:{
                    title:{
                        display:true,
                        text:'Date'
                    }
                },
                y:{
                    title:{
                        display:true,
                        text:'Sales Amount ($)'
                    },
                    beginAtZero:true
                }
            }
        }

    });

}

function renderPaymentChart(data){

    const existing = Chart.getChart("paymentChart");
    if(existing){
        existing.destroy();
    }

    new Chart(document.getElementById('paymentChart'),{

        type:'pie',

        data:data,

        options:{
            responsive:true,

            plugins:{
                title:{
                    display:true,
                    text:'Payment Method Distribution'
                }
            }

        }

    });

}


function renderProductChart(data){

    const existing = Chart.getChart("productChart");
    if(existing){
        existing.destroy();
    }

    new Chart(document.getElementById('productChart'),{

        type:'bar',

        data:data,

        options:{
            responsive:true,

            plugins:{
                title:{
                    display:true,
                    text:'Top Selling Products'
                }
            },

            scales:{
                x:{
                    title:{
                        display:true,
                        text:'Products'
                    }
                },
                y:{
                    title:{
                        display:true,
                        text:'Quantity Sold'
                    },
                    beginAtZero:true
                }
            }
        }

    });

}



function renderHourlyChart(data){

    const existing = Chart.getChart("hourlyChart");

    if(existing){
        existing.destroy();
    }

    new Chart(
        document.getElementById('hourlyChart'),
        {
            type:'bar',

            data:{
                labels:data.labels,
                datasets:data.datasets
            },

            options:{
                responsive:true,

                plugins:{
                    title:{
                        display:true,
                        text:data.title
                    }
                },

                scales:{
                    x:{
                        title:{
                            display:true,
                            text:'Period'
                        }
                    },
                    y:{
                        title:{
                            display:true,
                            text:'Sales Amount ($)'
                        },
                        beginAtZero:true
                    }
                }
            }
        }
    );
}


function exportReport(type)
{
    let filters = getFilters();

    let query = $.param({
        type: type,
        date_filter: filters.date_filter,
        start_date: filters.start_date,
        end_date: filters.end_date,
        payment: filters.payment,
        search_order: filters.search_order
    });

    window.location =
        "{{ route('posReports.export') }}?" + query;
}

</script>

@endsection
