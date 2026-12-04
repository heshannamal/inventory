<!-- Create USPS Shipment Modal -->
<div class="modal fade" id="addShippingLabelModal" tabindex="-1" aria-labelledby="addShippingLabelModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #333F48; color: white;">
                <h5 class="modal-title" id="addShippingLabelModalLabel">Create USPS Shipment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('shipping_labels.store') }}" method="POST" id="addShippingLabelForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="order_id" class="form-label"
                                    style="font-size: 14px; font-weight: 500; color: #333F48;">Select Order (Only orders without
                                    shipments are listed)</label>
                                <select name="order_id" id="order_id" class="form-control form-control-sm select2-create" style="width: 100%;" required>
                                    <option value="">Select an Order</option>
                                    @foreach($orders as $order)
                                        <option value="{{ $order->id }}">
                                            Order #{{ sprintf('%04d', $order->id) }} - {{ $order->userDetails->name ?? 'Guest' }}
                                            (${{ number_format($order->sub_total, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('order_id')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                                <small class="text-muted d-block mt-2">
                                    This creates a draft USPS shipment record without purchasing postage. You can review details and purchase the USPS label from the Shipping Labels page.
                                </small>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer d-flex text-end">
                <button type="submit" form="addShippingLabelForm" class="btn btn-primary">
                    <i class="fa fa-plus mr-1"></i>Create Shipment
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>