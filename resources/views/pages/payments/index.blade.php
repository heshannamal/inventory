@extends('layouts.app')

@section('content')


<style>
    /* ===== Received Payments  ===== */
    .op-card { background: #fff; border-radius: 6px; padding: 12px 16px; }
    .op-card + .op-card { margin-top: 12px; }
    .rp-list { display: flex; flex-direction: column; min-height: calc(100vh - 210px); }

    /* Filter chips: "Label | Value v" */
    .op-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .op-chip {
        --chev: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%238A9198' stroke-width='1.4'/%3E%3C/svg%3E");
        display: inline-flex; align-items: center; gap: 4px; margin: 0; padding: 4px 12px;
        background: #F4F5F6; border: 1px solid #E1E3E5; border-radius: 20px;
        font-size: 13px; color: #8A9198; white-space: nowrap; cursor: pointer;
    }
    .op-chip:focus-within { border-color: #47D6B6; }
    .op-chip input, .op-chip select { border: 0; outline: 0; padding: 0; background-color: transparent; font-size: 13px; color: #333F48; cursor: pointer; }
    .op-chip select { appearance: none; padding-right: 14px; background: var(--chev) right center / 9px no-repeat; }
    .op-chip input[type="date"] { width: 104px; }
    .op-chip input::-webkit-calendar-picker-indicator { width: 9px; height: 9px; margin-left: 4px; background: var(--chev) center / 9px no-repeat; }
    .rp-clear { display: inline-flex; align-items: center; gap: 6px; padding: 0; border: 0; background: none; color: #14191D; font-size: 12px; text-transform: uppercase; white-space: nowrap; cursor: pointer; }
    .rp-clear:hover { color: #E5484D; }

    /* Toolbar: count | search | Quickbook button */
    .rp-toolbar { padding-bottom: 10px; border-bottom: 1px solid #ECEDEE; }
    .rp-count { font-size: 14px; color: #5C656D; }
    .op-search { position: relative; width: 100%; max-width: 320px; margin: 0 auto; }
    .op-search i { position: absolute; left: 2px; top: 50%; transform: translateY(-50%); color: #B3B3B3; font-size: 14px; }
    .op-search input { width: 100%; padding: 6px 6px 6px 22px; border: 0; border-bottom: 1px solid #D6D8DA; outline: 0; background: none; font-size: 13px; color: #14191D; }
    .op-search input:focus { border-bottom-color: #47D6B6; }

    /* Table */
    .rp-table { margin: 0; }
    .rp-table thead th { white-space: nowrap; vertical-align: middle; }
    .rp-table td { white-space: nowrap; }
    .rp-table input[type="checkbox"] { accent-color: #47D6B6; }
    .rp-table .text_link { color: #14191D; text-decoration: none; }
    .rp-table .text_link:hover { color: #47D6B6; }
    .rp-table tbody tr:hover { background: #FAFBFB; }
    /* Payment Status: backend sends "Paid" as withdrawn_card -> show it green like Figma (this table only) */
    body .rp-table .withdrawn_card { color: #3BAA6B !important; background: #E8F8EE !important; border-color: #CDEFD9 !important; }
    /* Payment Method logo (Visa / MasterCard / Amex): bigger, in a small white card like Figma */
    .rp-table td img[alt] {
        width: 30px !important; height: 20px; object-fit: contain; vertical-align: middle;
        margin-right: 6px !important; padding: 2px; background: #fff;
        border: 1px solid #E1E3E5; border-radius: 3px;
    }
    /* Order ID: same weight as before the redesign */
    .rp-table .text_link { font-weight: 500; }
    /* compact so all 12 columns fit on a normal laptop screen (same font, smaller size) */
    body .rp-table .table_header_text { font-size: 11px !important; padding: 10px 6px !important; }
    body .rp-table .table_body_text_2 { font-size: 13px !important; padding: 9px 6px !important; }
    body .rp-table .paid_card, body .rp-table .pending_card, body .rp-table .withdrawn_card, body .rp-table .unfulfilled_card { min-width: 70px; }
    #clear_filters_container { display: flex; align-items: center; }
    @media (max-width: 1440px) { body .rp-table .table_body_text_2 { font-size: 12px !important; } }

    /* Footer: "Showing 1 - 3 of 3 results" + page numbers */
    .rp-footer { margin-top: auto; padding-top: 14px; }
    .rp-showing { font-size: 12px; color: #8A9198; }
    #pagination_container .pagination { gap: 6px; margin: 0; }
    #pagination_container .page-link {
        min-width: 28px; height: 28px; padding: 0 8px !important; display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid transparent; border-radius: 4px !important; background: none !important; color: #8A9198 !important; font-size: 12px;
    }
    #pagination_container .page-item.active .page-link { border-color: #D6D8DA; background: #F4F5F6 !important; color: #14191D !important; }
    #pagination_container .page-item.disabled .page-link { color: #D0D3D6 !important; }
    #pagination_container .page-link:hover { background: #F4F5F6 !important; }

    @media (max-width: 1440px) {
        .op-chip { padding: 4px 9px; font-size: 12px; }
        .op-chip input, .op-chip select { font-size: 12px; }
        .op-chip input[type="date"] { width: 96px; }
    }

    /* modal Css (Order View popup) - unchanged */
    .modal_gray_card { margin-top: 5px; padding: 5px; background-color: #858585; }
    .font_12_white { color: white; font-size: 12px; }
    .modal_width { min-width: 70%; }
    .modal_details_1 { color: #555555; font-size: 12px; padding: 10px 0px; }
    .modal_details_2 { font-size: 12px; padding: 10px 0px; }
    .modal_table_header_text { border: unset; background-color: #D6D8DA !important; color: #0A0A0A !important; font-size: 13px; font-weight: 400; }
    address { margin-bottom: 0; }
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

    {{-- ===== Payments list ===== --}}
    <div class="op-card rp-list">
        <div class="row g-2 align-items-center rp-toolbar">
            <div class="col-6 col-md-3">
                <span class="rp-count payments_count">0 Payments</span>
            </div>
            <div class="col-12 col-md-6 order-3 order-md-2">
                <div class="op-search">
                    <i class="fa fa-search"></i>
                    <input type="text" id="search_input" placeholder="Search by Order ID">
                </div>
            </div>
            <div class="col-6 col-md-3 order-2 order-md-3 text-end">
                <button type="button" id="btn_add_to_quickbook" class="btn text-white" style="display: none; background-color: #2CA01C; border-color: #2CA01C; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.12); cursor: pointer; white-space: nowrap;">
                    <i class="fa fa-plus mr-1" style="font-size: 11px;"></i> Add to Quickbook
                </button>
            </div>
        </div>

        <div class="recent_order" style="padding-top: 14px; overflow-x: auto; width: 100%;">
            <table class="table align-items-center rp-table" id="recent_pending_table" style="min-width: 100%;">
                <thead>
                    <tr>
                        <th scope="col" class="table_header_text" style="width: 40px; text-align: center;">
                            <input type="checkbox" id="select_all_payments" style="cursor: pointer; width: 16px; height: 16px;">
                        </th>
                        <th scope="col" class="table_header_text">Payout Date</th>
                        <th scope="col" class="table_header_text">Payment Status</th>
                        <th scope="col" class="table_header_text">Order ID</th>
                        <th scope="col" class="table_header_text">Sales Channel</th>
                        <th scope="col" class="table_header_text">Payment Method</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Sub Total ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Shipping Fee ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Tax ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Invoice Total ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Processing Fee ($)</th>
                        <th scope="col" class="table_header_text" style="text-align: right;">Paid Amount ($)</th>
                    </tr>
                </thead>

                <tbody id="pending_orders">
                </tbody>
            </table>
        </div>

        <div class="rp-footer d-flex align-items-center justify-content-between">
            <span class="rp-showing" id="payments_showing"></span>
            <div id="pagination_container"></div>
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

                        // "Showing 1 - 10 of 34 results" (every page is full except the last one)
                        let shown = response.data.length;
                        let from = response.current_page < response.last_page
                            ? (response.current_page - 1) * shown + 1
                            : response.total - shown + 1;
                        $('#payments_showing').text(shown ? `Showing ${from} - ${from + shown - 1} of ${response.total} results` : '');
                        let tbody = $('#pending_orders');
                        tbody.empty();

                        if(response.data.length === 0) {
                            tbody.append('<tr><td colspan="11" class="text-center table_body_text_2 p-3">No payments found</td></tr>');
                        } else {
                            $.each(response.data, function(index, item) {
                                let actionCol = '';
                                if (item.is_merged_qb) {
                                    let badgeTitle = item.is_refund ? 'Refund Receipt added to Quickbook' : 'Sales Receipt added to Quickbook';
                                    actionCol = `<span class="badge-qb-merged" title="${badgeTitle}" style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background-color: #28a745; color: #ffffff; font-size: 11px; box-shadow: 0 1px 3px rgba(0,0,0,0.15); cursor: default;">
                                        <i class="fa fa-check"></i>
                                    </span>`;
                                } else {
                                    actionCol = `<input type="checkbox" class="payment_checkbox" value="${item.id}" data-order-id="${item.order_id}" data-is-refund="${item.is_refund ? 1 : 0}" style="cursor: pointer; width: 16px; height: 16px;">`;
                                }

                                // let returnSubLabel = '';
                                // if (item.is_refund && item.return_no) {
                                //     returnSubLabel = item.return_url
                                //         ? `<div><a href="${item.return_url}" style="font-size: 10px; color: #DC2626; text-decoration: none;">${item.return_no}</a></div>`
                                //         : `<div style="font-size: 10px; color: #DC2626;">${item.return_no}</div>`;
                                // }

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
                                    </td>
                                    <td scope="col" class="table_body_text_2">${item.sales_channel}</td>
                                    <td scope="col" class="table_body_text_2">${item.payment_method}</td>
                                    <td scope="col" class="table_body_text_2" style="text-align: right;">${item.sub_total}</td>
                                    <td scope="col" class="table_body_text_2" style="text-align: right;">${item.shipping_fee}</td>
                                    <td scope="col" class="table_body_text_2" style="text-align: right;">${item.tax}</td>
                                    <td scope="col" class="table_body_text_2" style="text-align: right;">${item.invoice_total}</td>
                                    <td scope="col" class="table_body_text_2" style="text-align: right;">${item.processing_fee}</td>
                                    <td scope="col" class="table_body_text_2" style="text-align: right;">${item.paid_amount}</td>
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

                if (!response.total) return;   // show the page box even when there is only 1 page

                let html = '<ul class="pagination pagination-sm">';

                // Prev button
                if (response.current_page > 1) {
                    html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page - 1}">&lsaquo;</a></li>`;
                } else {
                    html += `<li class="page-item disabled"><a class="page-link" href="#">&lsaquo;</a></li>`;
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
                    html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page + 1}">&rsaquo;</a></li>`;
                } else {
                    html += `<li class="page-item disabled"><a class="page-link" href="#">&rsaquo;</a></li>`;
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
