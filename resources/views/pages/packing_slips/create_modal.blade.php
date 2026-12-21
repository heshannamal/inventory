<!-- Create Packing Slip Modal -->
<div class="modal fade ps-modal" id="addPackingSlipModal" tabindex="-1" aria-labelledby="addPackingSlipModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPackingSlipModalLabel">Create Packing Slip</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('packing_slips.store') }}" method="POST" id="addPackingSlipForm">
                    @csrf
                    <label for="order_id" class="d-block mb-2" style="font-size: 14px; color: #14191D;">
                        Select Order (Only orders without slips are listed)
                    </label>
                    <select name="order_id" id="order_id" class="form-control form-control-sm select2-create" style="width: 100%;" required>
                        <option value="">Select an Order</option>
                        @foreach ($orders as $order)
                            <option value="{{ $order->id }}">
                                Order #{{ $order->id }} - {{ $order->userDetails->name ?? 'Guest' }}
                                (${{ number_format($order->sub_total, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('order_id')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror

                    {{-- <div class="form-group mb-4">
                        <label for="slip_text" class="form-label">Slip Text</label>
                        <textarea name="slip_text" id="slip_text" class="form-control" rows="5"
                            placeholder="Enter packing slip details or notes..." required>{{ old('slip_text') }}</textarea>
                        @error('slip_text')
                        <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div> --}}
                </form>

                <div class="d-flex justify-content-end gap-2 pt-4">
                    <button type="button" class="ps-btn ps-btn-gray" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="ps-btn ps-btn-green download_pdf">Generate Packing Slip</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {

        $('.select2').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: 'Search for an order...'
        });

        $('.download_pdf').on('click', function (e) {
            e.preventDefault();

            var orderIds = $('#order_id').val();
            // let orderIds = [];
            // $('.order-checkbox-for-slips:checked').each(function () {
            //     orderIds.push($(this).val());
            // });

            if (orderIds == '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Orders Selected',
                    text: 'Please select at least one order to download the packing slips.',
                });
                return;
            }

            // let customSort = $('#custom_sort_for_slip').val();

            // Swal.fire({
            //     title: 'Download Options',
            //     text: 'How would you like to download the packing slips?',
            //     icon: 'question',
            //     showCancelButton: true,
            //     showDenyButton: true,
            //     confirmButtonText: 'All in One PDF',
            //     cancelButtonText: 'One By One PDFs'
            // }).then((result) => {

            //     if (result.value || result.dismiss) {

            //         let downloadMode = result.value == true ? 'merged' : 'separate';

            Swal.fire({
                title: 'Generating...',
                html: 'Please wait while your packing slips are being prepared.',
                didOpen: () => {
                    Swal.showLoading();
                },
                allowOutsideClick: false,
            });

            $('.main-loading').fadeIn('slow');
            // $('#step_2').addClass('completed');
            // $('#step_3').addClass('completed');

            $.ajax({
                url: "{{ route('packing_slip.download_packing_slip') }}",
                method: 'GET',
                data: {
                    order_ids: orderIds,
                },
                xhrFields: {
                    responseType: 'blob'
                },
                success: function (data, status, xhr) {
                    Swal.close();

                    let disposition = xhr.getResponseHeader('Content-Disposition');
                    let filename = 'packing_slips.pdf';

                    if (disposition && disposition.indexOf('filename=') !== -1) {
                        filename = disposition.split('filename=')[1].replace(/"/g, '');
                    }

                    let blob = new Blob([data], { type: xhr.getResponseHeader('Content-Type') });
                    let link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = filename;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    $('.main-loading').fadeOut('slow');
                    $('#addPackingSlipModal').modal('hide');
                    location.reload();
                },
                error: function (xhr) {

                    $('.main-loading').fadeOut('slow');
                    Swal.fire({
                        icon: 'error',
                        title: 'Download Failed',
                        text: xhr.responseText || 'Something went wrong while generating the packing slips.',
                    });
                }
            });

            //     }
            // });

        });
    });
</script>
