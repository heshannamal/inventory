<style>
    @media (max-width: 768px) {
        .view-modal-label {
            width: 40% !important;
        }
        .view-modal-value {
            width: 60% !important;
        }
        .view-modal-btn {
            width: 100% !important;
        }
    }
</style>
<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal_width" style="">
        <div class="modal-content" style="padding: 10px;">

            <div class="modal-header">
                <h5 class="modal-title" id="orderDetailsModalLabel">Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" id="orderDetailsModalBody">

            </div>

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