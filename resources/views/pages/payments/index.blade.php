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
        background-color: #47D6B6;
        padding: 5px 10px;
        box-shadow: 0px 3px 16px 0px #196F6F29;
        /* border-radius: 5px; */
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
    }
    .withdrawn_card {
        color: #5C656D;
        background-color: #EBECED;
        padding: 3px 8px;
        border-radius: 15px;
    }
    .refunded_card {
        color: #DC2626;
        background-color: #FEE2E2;
        padding: 3px 8px;
        border-radius: 15px;
        white-space: nowrap;
    }
    .refund-row-amount {
        color: #DC2626 !important;
        font-weight: 500 !important;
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

    address {
        margin-bottom: 0;
    }
    .main_filter_card > .row {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
    }

    /* Filter 4 ekatama samana width */
    .main_filter_card > .row > .col-md-3 {
        flex: 1 1 0;
        width: auto;
        max-width: none;
        min-width: 0;
    }

    /* Clear filters: content width ekata witharak */
    .main_filter_card > .row > #clear_filters_container {
        flex: 0 0 auto;
        width: auto;
        margin-left: 0;
    }

    #clear_filters_btn {
        white-space: nowrap;
    }

    /* Label eka nowrap, value eka ithuru space eka gannawa */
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
            <span class="top_topic_text">Received Payments</span>
        </div>
    @endsection
    @section('back')
        <a href="{{ route('dashboard') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Home
        </a>
    @endsection

    <div class="col-lg-12">
        <div class="card main_filter_card" style="padding: 10px;" >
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
                    <div class="filter_card w-100"  style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Status |</span>
                        <select class="filter_text col-sm-7 p-0" name="" id="status">
                            <option class="filter_text" value="all">All</option>
                            <option class="filter_text" value="0">Pending</option>
                            <option class="filter_text" value="1">Paid</option>
                            <option class="filter_text" value="2">Failed</option>
                            <option class="filter_text" value="3">Refunded</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 col-sm-12 justify-content-center mb-1 mt-1 d-flex align-items-center padding_5px_lr">
                    <div class="filter_card w-100"  style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text col-sm-5 p-0 text-end">Payment Method  |</span>
                        <select class="filter_text col-sm-7 p-0" name="" id="payment_method">
                            <option class="filter_text" value="all">All</option>
                            @foreach($paymentMethods as $method)
                                <option class="filter_text" value="{{ $method }}">{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-auto ml-auto padding_5px_lr" style="display: none; cursor: pointer;" id="clear_filters_container">
                    <div id="clear_filters_btn" class="filter_card"  style="display: flex; align-items: center; gap: 6px;">
                        <span class="filter_text">X  Clear filters</span>

                    </div>
                </div>

                {{-- <div class="col-auto ml-auto">
                    <div class=""  style="display: flex; align-items: center; gap: 6px;">
                        <input type="text" id="search_input" class="form-control" placeholder="search" style="font-size: 12px;">
                    </div>

                </div> --}}
            </div>
        </div>
    </div>

    <div class="col-lg-12" style="margin-top: 10px;">
        <div class="card main_filter_card" style="padding: 10px;" >
            <div class="row" style="display: flex; align-items: center; margin: unset; padding-bottom: 5px; border-bottom: 1px solid #D6D8DA;">
                <div class="col-md-3 col-sm-12 d-none d-md-block">
                    <span class="font_13_gray payments_count">0 Payments</span>
                </div>
                <div class="col-md-6 col-sm-9 d-flex align-items-center">
                    <div class="search-container" style="position: relative; width: 100%;">
                        <i class="fa fa-search"
                            style="font-size: 19px;color: #B3B3B3;position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 2;">
                        </i>
                        <input type="text" id="search_input" class="form-control" placeholder="Search..."
                            style="font-size: 12px; padding-left: 50px; position: relative; z-index: 1; color: #B3B3B3;">
                    </div>
                </div>
                <div class="col-md-3 col-sm-3 d-flex align-items-center justify-content-end">
                    <button type="button" id="btn_add_to_quickbook" class="btn text-white" style="display: none; background-color: #2CA01C; border-color: #2CA01C; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.12); cursor: pointer; white-space: nowrap;">
                        <i class="fa fa-plus mr-1" style="font-size: 11px;"></i> Add to Quickbook
                    </button>
                </div>
                <div class="col-md-3 col-sm-12 d-block d-md-none mt-2">
                    <span class="font_13_gray payments_count">0 Payments</span>
                </div>
            </div>

            <div class="recent_order" style="padding: 20px 13px; overflow-x: auto; width: 100%;">
                <table class="table align-items-center" id="recent_pending_table" style="min-width: 100%;">
                    <thead style="background-color: #717070;">
                        <th scope="col" class="table_header_text" style="width: 40px; text-align: center; vertical-align: middle;">
                            <input type="checkbox" id="select_all_payments" style="cursor: pointer; width: 16px; height: 16px;">
                        </th>
                        <th scope="col" class="table_header_text">Payout Date</th>
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Sales Channel</th>
                        <th scope="col" class="table_header_text">Payment Method</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Sub Total</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Shipping Fee</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Tax</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Invoice Total</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Processing Fee</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Paid Amount</th>
                    </thead>

                    <tbody id="pending_orders">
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
                let totalCheckboxes = $('.payment_checkbox').length;
                let checkedCount = $('.payment_checkbox:checked').length;

                if (checkedCount > 0) {
                    $('#btn_add_to_quickbook').show();
                } else {
                    $('#btn_add_to_quickbook').hide();
                }

                if (totalCheckboxes > 0 && checkedCount === totalCheckboxes) {
                    $('#select_all_payments').prop('checked', true);
                } else {
                    $('#select_all_payments').prop('checked', false);
                }
            }

            function loadPayments(page = 1) {
                currentPage = page;
                let startDate = $('#start_date').val();
                let endDate = $('#end_date').val();
                let status = $('#status').val();
                let paymentMethod = $('#payment_method').val();
                let search = $('#search_input').val();

                $.ajax({
                    url: "{{ route('payments.api.get_payments') }}",
                    type: "GET",
                    data: {
                        page: page,
                        start_date: startDate,
                        end_date: endDate,
                        status: status,
                        payment_method: paymentMethod,
                        search: search
                    },
                    success: function(response) {
                        $('.payments_count').text(response.total + ' Payments');
                        let tbody = $('#pending_orders');
                        tbody.empty();

                        if(response.data.length === 0) {
                            tbody.append('<tr><td colspan="12" class="text-center table_body_text_2 p-3">No payments or refunds found</td></tr>');
                        } else {
                            $.each(response.data, function(index, item) {
                                let actionCol = '';
                                if (item.is_merged_qb) {
                                    let badgeTitle = item.is_refund ? 'Refund Receipt added to Quickbook' : 'Sales Receipt added to Quickbook';
                                    actionCol = `<span class="badge-qb-merged" title="${badgeTitle}" style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background-color: #28a745; color: #ffffff; font-size: 11px; box-shadow: 0 1px 3px rgba(0,0,0,0.15); cursor: default;">
                                        <i class="fa fa-plus"></i>
                                    </span>`;
                                } else {
                                    actionCol = `<input type="checkbox" class="payment_checkbox" value="${item.id}" data-order-id="${item.order_id}" data-is-refund="${item.is_refund ? 1 : 0}" style="cursor: pointer; width: 16px; height: 16px;">`;
                                }

                                let returnSubLabel = '';
                                if (item.is_refund && item.return_no) {
                                    returnSubLabel = item.return_url
                                        ? `<div><a href="${item.return_url}" style="font-size: 10px; color: #DC2626; text-decoration: none;">${item.return_no}</a></div>`
                                        : `<div style="font-size: 10px; color: #DC2626;">${item.return_no}</div>`;
                                }

                                let amountClass = item.is_refund ? ' refund-row-amount' : '';

                                let tr = `<tr style="border-bottom: 1px solid #DEDEDE;${item.is_refund ? ' background-color: #fffafa;' : ''}" data-payment-id="${item.id}" data-order-id="${item.order_id}" data-is-refund="${item.is_refund ? 1 : 0}">
                                    <td scope="col" class="table_body_text_2 text-center payment-action-cell" style="vertical-align: middle; text-align: center; width: 40px;">
                                        ${actionCol}
                                    </td>
                                    <td scope="col" class="table_body_text_2">${item.date}</td>
                                    <td scope="col" class="table_body_text_2">${item.status_html}</td>
                                    <td scope="col" class="table_body_text_2">
                                        <a href="javascript:void(0);" class="text_link view-order" data-id="${item.order_id}">
                                            ${item.order_number}
                                        </a>
                                        ${returnSubLabel}
                                    </td>
                                    <td scope="col" class="table_body_text_2">${item.sales_channel}</td>
                                    <td scope="col" class="table_body_text_2">${item.payment_method}</td>
                                    <td scope="col" class="table_body_text_2${amountClass}" style="text-align: right;">${item.sub_total}</td>
                                    <td scope="col" class="table_body_text_2" style="text-align: right;">${item.shipping_fee}</td>
                                    <td scope="col" class="table_body_text_2${amountClass}" style="text-align: right;">${item.tax}</td>
                                    <td scope="col" class="table_body_text_2${amountClass}" style="text-align: right;">${item.invoice_total}</td>
                                    <td scope="col" class="table_body_text_2" style="text-align: right;">${item.processing_fee}</td>
                                    <td scope="col" class="table_body_text_2${amountClass}" style="text-align: right;">${item.paid_amount}</td>
                                </tr>`;
                                tbody.append(tr);
                            });
                        }

                        $('#select_all_payments').prop('checked', false);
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

                // Prev button
                if (response.current_page > 1) {
                    html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page - 1}">&laquo;</a></li>`;
                } else {
                    html += `<li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>`;
                }

                // Pages
                for(let i=1; i<=response.last_page; i++) {
                    if (i === response.current_page) {
                        html += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
                    } else {
                        html += `<li class="page-item"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
                    }
                }

                // Next button
                if (response.current_page < response.last_page) {
                    html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page + 1}">&raquo;</a></li>`;
                } else {
                    html += `<li class="page-item disabled"><a class="page-link" href="#">&raquo;</a></li>`;
                }

                html += '</ul>';
                container.append(html);
            }

            // Checkbox events
            $(document).on('change', '.payment_checkbox', function() {
                updateQuickbookButtonVisibility();
            });

            $('#select_all_payments').on('change', function() {
                let isChecked = $(this).is(':checked');
                $('.payment_checkbox').prop('checked', isChecked);
                updateQuickbookButtonVisibility();
            });

            // Add to Quickbook Click with SweetAlert confirmation
            $('#btn_add_to_quickbook').on('click', function() {
                let selectedIds = [];
                $('.payment_checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Payments Selected',
                        text: 'Please select at least one payment to merge with Quickbook.'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Merge with QuickBook?',
                    text: `Are you sure you want to merge ${selectedIds.length} selected record(s) with QuickBooks?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#2CA01C',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, merge!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Merging with QuickBooks...',
                            text: 'Please wait while payments are being merged.',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        var exportURL = '{{ route("quickbooks.import_to_quickbooks") }}'
                            + '?transactions=' + encodeURIComponent(JSON.stringify(selectedIds));

                        window.location.href = exportURL;

                        // $.ajax({
                        //     url: "{{ route('quickbooks.import_to_quickbooks') }}",
                        //     type: "POST",
                        //     data: {
                        //         _token: "{{ csrf_token() }}",
                        //         payment_ids: selectedIds
                        //     },
                        //     success: function(response) {
                        //         if (response.success) {
                        //             Swal.fire({
                        //                 icon: 'success',
                        //                 title: 'Success!',
                        //                 text: response.message || 'Payments merged with QuickBooks successfully.',
                        //                 timer: 2000,
                        //                 showConfirmButton: false
                        //             });

                        //             let mergedIds = response.merged_ids || selectedIds;
                        //             $.each(mergedIds, function(index, id) {
                        //                 let cell = $(`tr[data-payment-id="${id}"] .payment-action-cell`);
                        //                 if (cell.length) {
                        //                     cell.html(`
                        //                         <span class="badge-qb-merged" title="Added to Quickbook" style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background-color: #28a745; color: #ffffff; font-size: 11px; box-shadow: 0 1px 3px rgba(0,0,0,0.15); cursor: default;">
                        //                             <i class="fa fa-plus"></i>
                        //                         </span>
                        //                     `);
                        //                 }
                        //             });

                        //             updateQuickbookButtonVisibility();
                        //         } else {
                        //             Swal.fire({
                        //                 icon: 'error',
                        //                 title: 'Error',
                        //                 text: response.message || 'Failed to merge payments.'
                        //             });
                        //         }
                        //     },
                        //     error: function(xhr) {
                        //         let errorMsg = 'An error occurred while merging with QuickBooks.';
                        //         if (xhr.responseJSON && xhr.responseJSON.message) {
                        //             errorMsg = xhr.responseJSON.message;
                        //         }
                        //         Swal.fire({
                        //             icon: 'error',
                        //             title: 'Error',
                        //             text: errorMsg
                        //         });
                        //     }
                        // });
                    }
                });
            });

            // Pagination click event
            $(document).on('click', '.page-link', function(e) {
                e.preventDefault();
                let page = $(this).data('page');
                if (page) {
                    loadPayments(page);
                }
            });

            // Filters events
            $('#start_date, #end_date, #status, #payment_method').on('change', function() {
                toggleClearFilters();
                loadPayments(1);
            });

            // Search event (with simple debounce)
            let searchTimeout;
            $('#search_input').on('keyup', function() {
                toggleClearFilters();
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    loadPayments(1);
                }, 500);
            });

            // Clear filters
            $('#clear_filters_btn').on('click', function() {
                console.log('clear filters');

                $('#start_date').val('');
                $('#end_date').val('');
                $('#status').val('all');
                $('#payment_method').val('all');
                $('#search_input').val('');
                toggleClearFilters();
                loadPayments(1);
            });

            function toggleClearFilters() {
                var hasFilter = $('#start_date').val() ||
                                $('#end_date').val() ||
                                ($('#status').val() && $('#status').val() !== 'all') ||
                                ($('#payment_method').val() && $('#payment_method').val() !== 'all') ||
                                $('#search_input').val();
                if (hasFilter) {
                    $('#clear_filters_container').show();
                } else {
                    $('#clear_filters_container').hide();
                }
            }

            // Initial load
            loadPayments(1);
        });
    </script>

@endsection
