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
        color: #5C656D;
    }
    .green_button {
        background-color: #47D6B6;
        padding: 5px 10px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        color: #FFFFFF;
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
        white-space: nowrap;
    }
    .withdrawn_card {
        color: #5C656D;
        background-color: #EBECED;
        padding: 3px 8px;
        border-radius: 15px;
        white-space: nowrap;
    }
    .text_link {
        color: black;
        font-weight: 500;
        text-decoration: unset;
    }
    .text_link:hover {
        text-decoration: underline;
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

    address {
        margin-bottom: 0;
    }
    .main_filter_card > .row {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
    }

    .main_filter_card > .row > .col-md-3 {
        flex: 1 1 0;
        width: auto;
        max-width: none;
        min-width: 0;
    }

    .main_filter_card > .row > #clear_filters_container {
        flex: 0 0 auto;
        width: auto;
        margin-left: 0;
    }

    #clear_filters_btn {
        white-space: nowrap;
    }

    .main_filter_card .filter_card > .filter_text:first-child {
        flex: 0 0 auto;
        width: auto !important;
        max-width: none;
        white-space: nowrap;
    }

    .main_filter_card .filter_card > input,
    .main_filter_card .filter_card > select {
        flex: 1 1 0;
        width: auto !important;
        min-width: 0;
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
        <span class="top_topic_text">Paid Refunds</span>
    </div>
@endsection

@section('back')
    <a href="{{ route('dashboard') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Home
    </a>
@endsection

<div class="col-lg-12">
    <div class="card main_filter_card" style="padding: 10px;">
        <div class="row" style="margin: unset">
            <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text col-sm-5 p-0 text-end">Start Date | </span>
                    <input type="date" id="start_date" name="start_date" class="filter_text col-sm-7 p-0" style="border: none; outline: none; background: transparent;">
                </div>
            </div>
            <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text col-sm-5 p-0 text-end">End Date | </span>
                    <input type="date" id="end_date" name="end_date" class="filter_text col-sm-7 p-0" style="border: none; outline: none; background: transparent;">
                </div>
            </div>
            <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text col-sm-5 p-0 text-end">Channel |</span>
                    <select class="filter_text col-sm-7 p-0" id="channel">
                        <option class="filter_text" value="all">All</option>
                        <option class="filter_text" value="pos">POS</option>
                        <option class="filter_text" value="online">Online</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                <div class="filter_card w-100" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text col-sm-5 p-0 text-end">Refund Method |</span>
                    <select class="filter_text col-sm-7 p-0" id="refund_method">
                        <option class="filter_text" value="all">All</option>
                        @foreach($refundMethods as $methodValue => $methodLabel)
                            <option class="filter_text" value="{{ $methodValue }}">{{ $methodLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-auto ml-auto padding_5px_lr" style="display: none; cursor: pointer;" id="clear_filters_container">
                <div id="clear_filters_btn" class="filter_card" style="display: flex; align-items: center; gap: 6px;">
                    <span class="filter_text">X Clear filters</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-12" style="margin-top: 10px;">
    <div class="card main_filter_card" style="padding: 10px;">
        <div class="row" style="display: flex; align-items: center; margin: unset; padding-bottom: 5px; border-bottom: 1px solid #D6D8DA;">
            <div class="col-md-3 col-sm-12 d-none d-md-block">
                <span class="font_13_gray refunds_count">0 Refunds</span>
            </div>
            <div class="col-md-6 col-sm-9 d-flex align-items-center">
                <div class="search-container" style="position: relative; width: 100%;">
                    <i class="fa fa-search"
                        style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                    </i>
                    <input type="text" id="search_input" class="form-control" placeholder="Search by order ID, return no, method, amount..."
                        style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #5C656D;">
                </div>
            </div>
            <div class="col-md-3 col-sm-3 d-flex align-items-center justify-content-end">
                <button type="button" id="btn_add_to_quickbook" class="btn text-white" style="display: none; background-color: #2CA01C; border-color: #2CA01C; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.12); cursor: pointer; white-space: nowrap;">
                    <i class="fa fa-plus mr-1" style="font-size: 11px;"></i> Add to Quickbook
                </button>
            </div>
            <div class="col-md-3 col-sm-12 d-block d-md-none mt-2">
                <span class="font_13_gray refunds_count">0 Refunds</span>
            </div>
        </div>

        <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center" id="paid_refunds_table" style="min-width: 100%;">
                <thead style="background-color: #717070;">
                    <th scope="col" class="table_header_text" style="width: 40px; text-align: center; vertical-align: middle;">
                        <input type="checkbox" id="select_all_refunds" style="cursor: pointer; width: 16px; height: 16px;">
                    </th>
                    <th scope="col" class="table_header_text">Refund Date</th>
                    <th scope="col" class="table_header_text">Return No</th>
                    <th scope="col" class="table_header_text">Refund Type</th>
                    <th scope="col" class="table_header_text">Order ID</th>
                    <th scope="col" class="table_header_text">Sales Channel</th>
                    <th scope="col" class="table_header_text">Refund Method</th>
                    <th scope="col" class="table_header_text" style="text-align: right;">Sub Total</th>
                    <th scope="col" class="table_header_text" style="text-align: right;">Shipping Fee</th>
                    <th scope="col" class="table_header_text" style="text-align: right;">Tax</th>
                    <th scope="col" class="table_header_text" style="text-align: right;">Refund Total</th>
                    <th scope="col" class="table_header_text" style="text-align: right;">Refunded Amount</th>
                </thead>

                <tbody id="refunds_tbody">
                </tbody>

            </table>
        </div>

        <div id="pagination_container" style="display: flex; justify-content: flex-end; margin-top: 15px;">
        </div>
    </div>
</div>

@include('pages.orders.view')

<script>
    $(document).ready(function() {
        let currentPage = 1;

        function updateQuickbookButtonVisibility() {
            let totalCheckboxes = $('.refund_checkbox').length;
            let checkedCount = $('.refund_checkbox:checked').length;

            if (checkedCount > 0) {
                $('#btn_add_to_quickbook').show();
            } else {
                $('#btn_add_to_quickbook').hide();
            }

            if (totalCheckboxes > 0 && checkedCount === totalCheckboxes) {
                $('#select_all_refunds').prop('checked', true);
            } else {
                $('#select_all_refunds').prop('checked', false);
            }
        }

        function loadRefunds(page = 1) {
            currentPage = page;
            let startDate = $('#start_date').val();
            let endDate = $('#end_date').val();
            let channel = $('#channel').val();
            let refundMethod = $('#refund_method').val();
            let search = $('#search_input').val();

            $.ajax({
                url: "{{ route('refunds.api.get_refunds') }}",
                type: "GET",
                data: {
                    page: page,
                    start_date: startDate,
                    end_date: endDate,
                    channel: channel,
                    refund_method: refundMethod,
                    search: search
                },
                success: function(response) {
                    let countLabel = response.total === 1 ? '1 Refund' : (response.total + ' Refunds');
                    $('.refunds_count').text(countLabel);

                    let tbody = $('#refunds_tbody');
                    tbody.empty();

                    if (response.data.length === 0) {
                        tbody.append('<tr><td colspan="12" class="text-center table_body_text_2 p-3">No refunds found</td></tr>');
                    } else {
                        $.each(response.data, function(index, item) {
                            let actionCol = '';
                            if (item.is_merged_qb) {
                                actionCol = `<span class="badge-qb-merged" title="Added to Quickbook" style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background-color: #28a745; color: #ffffff; font-size: 11px; box-shadow: 0 1px 3px rgba(0,0,0,0.15); cursor: default;">
                                    <i class="fa fa-plus"></i>
                                </span>`;
                            } else {
                                actionCol = `<input type="checkbox" class="refund_checkbox" value="${item.id}" data-order-id="${item.order_id}" data-return-id="${item.order_return_id}" style="cursor: pointer; width: 16px; height: 16px;">`;
                            }

                            let returnNoHtml = item.return_url
                                ? `<a href="${item.return_url}" class="text_link">${item.return_no}</a>`
                                : item.return_no;

                            let tr = `<tr style="border-bottom: 1px solid #DEDEDE;" data-refund-id="${item.id}" data-order-id="${item.order_id}">
                                <td scope="col" class="table_body_text_2 text-center refund-action-cell" style="vertical-align: middle; text-align: center; width: 40px;">
                                    ${actionCol}
                                </td>
                                <td scope="col" class="table_body_text_2">${item.date}</td>
                                <td scope="col" class="table_body_text_2">${returnNoHtml}</td>
                                <td scope="col" class="table_body_text_2">${item.status_html}</td>
                                <td scope="col" class="table_body_text_2">
                                    <a href="javascript:void(0);" class="text_link view-order" data-id="${item.order_id}">
                                        ${item.order_number}
                                    </a>
                                </td>
                                <td scope="col" class="table_body_text_2">${item.sales_channel}</td>
                                <td scope="col" class="table_body_text_2">${item.refund_method}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.sub_total}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.shipping_fee}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.tax}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right;">${item.refund_total}</td>
                                <td scope="col" class="table_body_text_2" style="text-align: right; font-weight: 500;">${item.refunded_amount}</td>
                            </tr>`;
                            tbody.append(tr);
                        });
                    }

                    $('#select_all_refunds').prop('checked', false);
                    updateQuickbookButtonVisibility();

                    renderPagination(response);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        }

        function renderPagination(response) {
            let container = $('#pagination_container');
            container.empty();

            if (response.last_page <= 1) return;

            let html = '<ul class="pagination pagination-sm">';

            if (response.current_page > 1) {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page - 1}">&laquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>`;
            }

            for (let i = 1; i <= response.last_page; i++) {
                if (i === response.current_page) {
                    html += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
                } else {
                    html += `<li class="page-item"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
                }
            }

            if (response.current_page < response.last_page) {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page + 1}">&raquo;</a></li>`;
            } else {
                html += `<li class="page-item disabled"><a class="page-link" href="#">&raquo;</a></li>`;
            }

            html += '</ul>';
            container.append(html);
        }

        // Checkbox events
        $(document).on('change', '.refund_checkbox', function() {
            updateQuickbookButtonVisibility();
        });

        $('#select_all_refunds').on('change', function() {
            let isChecked = $(this).is(':checked');
            $('.refund_checkbox').prop('checked', isChecked);
            updateQuickbookButtonVisibility();
        });

        // Add to Quickbook click handler (ready for Stage 2 QuickBooks refund sync)
        $('#btn_add_to_quickbook').on('click', function() {
            let selectedIds = [];
            $('.refund_checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Refunds Selected',
                    text: 'Please select at least one refund to merge with Quickbook.'
                });
                return;
            }

            Swal.fire({
                title: 'Merge with QuickBook?',
                text: `Are you sure you want to merge ${selectedIds.length} selected refund(s) with QuickBooks?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2CA01C',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, merge!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Coming in Stage 2',
                        text: `${selectedIds.length} refund(s) selected. QuickBooks refund sync will be connected next.`
                    });
                }
            });
        });

        $(document).on('click', '.page-link', function(e) {
            e.preventDefault();
            let page = $(this).data('page');
            if (page) {
                loadRefunds(page);
            }
        });

        $('#start_date, #end_date, #channel, #refund_method').on('change', function() {
            toggleClearFilters();
            loadRefunds(1);
        });

        let searchTimeout;
        $('#search_input').on('keyup', function() {
            toggleClearFilters();
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                loadRefunds(1);
            }, 500);
        });

        $('#clear_filters_btn').on('click', function() {
            $('#start_date').val('');
            $('#end_date').val('');
            $('#channel').val('all');
            $('#refund_method').val('all');
            $('#search_input').val('');
            toggleClearFilters();
            loadRefunds(1);
        });

        function toggleClearFilters() {
            var hasFilter = $('#start_date').val() ||
                            $('#end_date').val() ||
                            ($('#channel').val() && $('#channel').val() !== 'all') ||
                            ($('#refund_method').val() && $('#refund_method').val() !== 'all') ||
                            $('#search_input').val();
            if (hasFilter) {
                $('#clear_filters_container').show();
            } else {
                $('#clear_filters_container').hide();
            }
        }

        loadRefunds(1);
    });
</script>

@endsection
