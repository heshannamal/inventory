<style>
    /* ===== View Order popup  — used on Orders, POS Orders, Dashboard, Payments ===== */
    #orderDetailsModal .modal-dialog { max-width: min(900px, 95vw); }
    #orderDetailsModal .modal-content { border: 0; border-radius: 6px; padding: 0 18px 18px; }
    #orderDetailsModal .modal-header { padding: 16px 0 12px; }
    #orderDetailsModal .modal-title { font-size: 22px; font-weight: 600; color: #14191D; }
    #orderDetailsModal .modal-body { padding: 14px 0 0; font-size: 14px; color: #14191D; }

    .od-title { font-size: 15px; font-weight: 600; margin-bottom: 10px; }
    .od-info { display: grid; grid-template-columns: 115px 1fr; row-gap: 10px; column-gap: 8px; align-content: start; }
    .od-label { color: #14191D; }
    .od-value { color: #5C656D; }
    .od-value address { margin-bottom: 0; }

    /* Shipping status pill (the JS also puts a "badge-success" pill here) */
    .od-status .badge, .od-pill { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 400; border: 1px solid; line-height: 1.5; }
    .od-pill-ready { color: #E0A800; background: #FFF6D6; border-color: #FBE6A2; cursor: pointer; }
    .od-status .badge-success, .od-pill-done { color: #3BAA6B !important; background: #E8F8EE !important; border-color: #CDEFD9 !important; }
    .od-pill-muted { color: #7A8187; background: #EFF0F1; border-color: #E1E3E5; }
    .od-link { display: inline-block; margin-top: 6px; margin-right: 10px; font-size: 12px; font-weight: 600; text-transform: uppercase; color: #8A9198; text-decoration: none; }
    .od-link:hover { color: #47D6B6; }

    /* Items table */
    .od-table { min-width: 640px; margin: 0; font-size: 14px; }
    .od-table thead th { background: #6F6F6F !important; color: #fff !important; border: 0; padding: 12px 10px; font-size: 12px; font-weight: 600; text-transform: uppercase; white-space: nowrap; }
    .od-table td { border: 0; padding: 10px; vertical-align: middle; color: #14191D; }
    .od-table tbody tr.od-row td { border-bottom: 1px solid #ECEDEE; }
    .od-table img { width: 28px; height: 28px; object-fit: cover; border-radius: 4px; margin-right: 10px; }
    .od-table .od-sum td { padding: 8px 10px; }
    .od-table .od-bold td { font-weight: 600; }

    /* Footer buttons */
    .od-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-width: 110px; padding: 8px 16px; border: 0; border-radius: 4px; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #fff; text-decoration: none; }
    .od-btn-gray { background: #B3B3B3; }
    .od-btn-gray:hover { background: #a1a1a1; color: #fff; }
    .od-btn-red { background: #D90000; }
    .od-btn-red:hover { background: #b80000; color: #fff; }

    @media (max-width: 768px) {
        .od-info { grid-template-columns: 110px 1fr; }
    }

    /* Desktop: chevrons hidden, sections always open */
    #orderDetailsModal .od-chev { display: none; }

    /* =====================================================================
       MOBILE ONLY (up to 767px) 
       ===================================================================== */
    @media (max-width: 767.98px) {
        #orderDetailsModal .modal-dialog { max-width: none; margin: 12px; }
        #orderDetailsModal .modal-content { padding: 0 10px 12px; }
        #orderDetailsModal .modal-header { padding: 12px 2px 10px; }
        #orderDetailsModal .modal-title { font-size: 16px; }
        #orderDetailsModal .modal-body { padding: 10px 0 0; font-size: 12px; }

        /* section headers that open / close */
        #orderDetailsModal .od-sec-head { display: flex; align-items: center; justify-content: space-between; margin: 0; font-size: 13px; cursor: pointer; }
        #orderDetailsModal .od-chev { display: inline-block; font-size: 11px; color: #5C656D; transition: transform .2s; }
        #orderDetailsModal .od-section.od-open .od-chev { transform: rotate(90deg); }

        /* Order Information card */
        #orderDetailsModal .od-sec-info { margin-bottom: 10px; padding: 10px 12px; border: 1px solid #E1E3E5; border-radius: 8px; background: #fff; box-shadow: 0 2px 6px rgba(20, 25, 29, .06); }
        #orderDetailsModal .od-sec-info .od-sec-body { --bs-gutter-y: 6px; margin-top: 8px; margin-bottom: 0 !important; padding-top: 8px; border-top: 1px solid #ECEDEE; }
        #orderDetailsModal .od-sec-info:not(.od-open) .od-sec-body { display: none; }
        #orderDetailsModal .od-info { grid-template-columns: auto minmax(0, 1fr); row-gap: 6px; column-gap: 12px; }
        #orderDetailsModal .od-label { color: #8A9198; }
        #orderDetailsModal .od-value { color: #14191D; text-align: right; }
        #orderDetailsModal .od-ship-wrap { display: contents; }
        #orderDetailsModal .od-ship-wrap .od-status { justify-self: end; }
        #orderDetailsModal .od-pill { padding: 1px 10px; font-size: 11px; }
        #orderDetailsModal .od-ship-links { grid-column: 1 / -1; display: flex; flex-direction: column; gap: 6px; margin-top: 4px; }
        #orderDetailsModal .od-ship-links .od-link { display: block; margin: 0; padding: 8px 12px; border: 1px solid #47D6B6; border-radius: 4px; background: #47D6B6; color: #fff; text-align: center; text-transform: none; }
        #orderDetailsModal .od-ship-links .od-link + .od-link { background: #fff; color: #2fb698; }
        #orderDetailsModal .od-ship-links .od-link i { display: none; }

        /* Order Items card: header + one small card per item */
        #orderDetailsModal .od-sec-items { margin-bottom: 4px; }
        #orderDetailsModal .od-sec-items .od-sec-head { padding: 10px 12px; border: 1px solid #E1E3E5; border-bottom: 0; border-radius: 8px 8px 0 0; background: #fff; }
        #orderDetailsModal .od-sec-items:not(.od-open) .od-sec-head { border-bottom: 1px solid #E1E3E5; border-radius: 8px; }
        #orderDetailsModal .od-items-wrap { overflow: visible !important; }
        #orderDetailsModal .od-items-table { display: block; min-width: 0; font-size: 12px; }
        #orderDetailsModal .od-items-table thead { display: none; }
        #orderDetailsModal .od-items-table tbody { display: block; }
        #orderDetailsModal .od-sec-items:not(.od-open) .od-items-table tr.od-item { display: none; }

        #orderDetailsModal .od-items-table tr.od-item { display: flex; flex-direction: column; padding: 0 12px 8px; border-left: 1px solid #E1E3E5; border-right: 1px solid #E1E3E5; background: #fff; }
        #orderDetailsModal .od-items-table tr.od-item-last { padding-bottom: 12px; border-bottom: 1px solid #E1E3E5; border-radius: 0 0 8px 8px; }
        #orderDetailsModal .od-items-table tr.od-item > td {
            display: flex; justify-content: space-between; gap: 10px; padding: 3px 10px !important;
            border: 1px solid #E1E3E5 !important; border-top: 0 !important; border-bottom: 0 !important; text-align: right !important; font-size: 11px;
        }
        #orderDetailsModal .od-items-table tr.od-item > td::before { flex: 0 0 auto; color: #8A9198; text-align: left; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(1) { order: 1; padding-top: 10px !important; padding-bottom: 6px !important; border-top: 1px solid #E1E3E5 !important; border-radius: 6px 6px 0 0; text-align: left !important; font-size: 12px; font-weight: 600; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(1) img { width: 32px; height: 32px; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(3) { order: 2; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(3)::before { content: "Color"; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(2) { order: 3; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(2)::before { content: "Size"; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(4) { order: 4; display: block; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(4)::before { content: "Quantity"; float: left; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(5) { order: 5; padding-bottom: 10px !important; border-bottom: 1px solid #E1E3E5 !important; border-radius: 0 0 6px 6px; }
        #orderDetailsModal .od-items-table tr.od-item > td:nth-child(5)::before { content: "Total ($)"; }

        /* Order Summary card (all the total rows) */
        #orderDetailsModal .od-items-table tbody > tr:not(.od-item) { display: flex; align-items: center; gap: 10px; padding: 4px 12px; border-left: 1px solid #E1E3E5; border-right: 1px solid #E1E3E5; background: #fff; }
        #orderDetailsModal .od-items-table tbody > tr:not(.od-item) > td { padding: 0 !important; border: 0 !important; font-size: 12px; }
        #orderDetailsModal .od-items-table tbody > tr:not(.od-item) > td:empty { display: none; }
        #orderDetailsModal .od-items-table tbody > tr:not(.od-item) > td:first-of-type:not(:empty),
        #orderDetailsModal .od-items-table tbody > tr:not(.od-item) > td:empty + td { flex: 1 1 auto; text-align: left !important; }
        #orderDetailsModal .od-items-table tbody > tr:not(.od-item) > td:last-child { flex: 0 0 auto; font-weight: 600; text-align: right !important; }
        #orderDetailsModal .od-items-table tr.od-sum-first { flex-wrap: wrap; margin-top: 10px; padding-top: 10px !important; border-top: 1px solid #E1E3E5; border-radius: 8px 8px 0 0; }
        #orderDetailsModal .od-items-table tr.od-sum-first::before { content: "Order Summary"; flex: 0 0 100%; margin-bottom: 4px; font-size: 13px; font-weight: 600; color: #14191D; }
        #orderDetailsModal .od-items-table tbody > tr:not(.od-item):last-child { padding-bottom: 12px; border-bottom: 1px solid #E1E3E5; border-radius: 0 0 8px 8px; }
        #orderDetailsModal .od-items-table tr.od-bold { margin-top: 4px; padding-top: 8px; border-top: 1px solid #E1E3E5; }
        #orderDetailsModal .od-items-table tr.od-bold > td:last-child { font-size: 15px; }

        /* Return history table: scrolls sideways inside the popup */
        #orderDetailsModal .od-table:not(.od-items-table) { font-size: 12px; }

        /* buttons */
        #orderDetailsModal .od-footer { padding-top: 12px !important; }
        #orderDetailsModal .od-btn { min-width: 0; padding: 6px 14px; font-size: 12px; text-transform: none; }
    }
</style>

<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            {{-- The header (title + close) and the body come from partials/order_details_modal_body --}}
            <div id="orderDetailsModalBody"></div>
        </div>
    </div>
</div>

  <script>
        // Mobile only (UI): open / close the popup sections. On desktop they are always open.
        $('body').on('click', '#orderDetailsModal .od-sec-head', function () {
            $(this).closest('.od-section').toggleClass('od-open');
        });

        $('body').on('click', '.view-order', function () {
            var orderId = $(this).data('id');

            $.ajax({
                url: "{{ url('orders/get_order_by_id') }}/" + orderId,
                type: 'GET',
                beforeSend: function () {
                    $(".main-loading").fadeIn();
                },
                success: function (response) {
                    $('#orderDetailsModalBody').html(response);
                    $('#orderDetailsModal').modal('show');
                    $(".main-loading").fadeOut();
                },
                error: function (xhr) {
                    $(".main-loading").fadeOut();
                    let errorMsg = 'Failed to load order details.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        try {
                            let data = JSON.parse(xhr.responseText);
                            if (data.message) errorMsg = data.message;
                        } catch (e) { }
                    }
                    toastr.error(errorMsg, 'Error!');
                }
            });
        });

        $('body').on('click', '.fullfill-label-btn', function () {
                var shipmentbtn = $(this);
                var label_id = shipmentbtn.data('order-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to fullfill this order shipment?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#47D6B6',
                    cancelButtonColor: '#B3B3B3',
                    confirmButtonText: 'Yes, fullfill it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route("shipping_labels.api.fullfill", ":id") }}'.replace(':id', label_id),
                            method: 'get',
                            dataType: 'json',
                            beforeSend: function () {
                                $('.main-loading').fadeIn('slow');
                            },
                            success: function (response) {
                                $('.main-loading').fadeOut('slow');
                                Swal.fire('Success', response.message, 'success');
                                shipmentbtnTd = shipmentbtn.parent();
                                shipmentbtnTd.html('<span class="badge badge-success p-2 rounded-4">Shipped</span>');
                            },
                            error: function () {
                                $('.main-loading').fadeOut('slow');
                                Swal.fire('Error', 'Failed to fullfill order shipment.', 'error');
                            }
                        });
                    }
                });
            });
    </script>