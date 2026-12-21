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