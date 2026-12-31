<!-- Create USPS Shipment Modal -->
<div class="modal fade" id="addShippingLabelModal" tabindex="-1" aria-labelledby="addShippingLabelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content cs-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="addShippingLabelModalLabel">Create USPS Shipment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('shipping_labels.store') }}" method="POST" id="addShippingLabelForm">
                    @csrf
                    <label for="order_id" class="cs-label">Select Order (Only orders without shipments are listed)</label>
                    <select name="order_id" id="order_id" class="form-control form-control-sm select2-create" style="width: 100%;" required>
                        <option value="">Select an Order</option>
                        @foreach ($orders as $order)
                            <option value="{{ $order->id }}">
                                Order #{{ sprintf('%04d', $order->id) }} - {{ $order->userDetails->name ?? 'Guest' }}
                                (${{ number_format($order->sub_total, 2) }})
                            </option>
                        @endforeach
                    </select>
                    @error('order_id')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                    <p class="cs-help">
                        This creates a draft USPS shipment record without purchasing postage. You can review details and purchase the USPS label from the Shipping Labels page.
                    </p>
                </form>

                <div class="d-flex justify-content-end gap-2 pt-3">
                    <button type="button" class="cs-btn cs-btn-gray" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="addShippingLabelForm" class="cs-btn cs-btn-green">Create Shipment</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .cs-modal { border: 0; border-radius: 4px; padding: 0 18px 18px; }
    .cs-modal .modal-header { padding: 16px 0 12px; }
    .cs-modal .modal-title { font-size: 22px; font-weight: 600; color: #14191D; }
    .cs-modal .modal-body { padding: 18px 0 0; }
    .cs-label { display: block; font-size: 14px; color: #14191D; margin-bottom: 6px; }
    .cs-help { margin: 10px 0 0; font-size: 13px; color: #5C656D; }
    .cs-btn { min-width: 110px; padding: 8px 14px; border: 0; border-radius: 4px; font-size: 14px; font-weight: 600; text-transform: uppercase; color: #fff; }
    .cs-btn-gray { background: #B3B3B3; }
    .cs-btn-gray:hover { background: #a1a1a1; }
    .cs-btn-green { background: #47D6B6; }
    .cs-btn-green:hover { background: #3cc3a5; }

    /* Select2 (order dropdown) */
    #addShippingLabelModal .select2-container { width: 100% !important; }
    #addShippingLabelModal .select2-selection--single { height: 36px; border-color: #D6D8DA; border-radius: 0; }
    #addShippingLabelModal .select2-selection__rendered { line-height: 34px !important; font-size: 14px; }
    #addShippingLabelModal .select2-selection__arrow { height: 34px !important; }
    #addShippingLabelModal .select2-results__option { font-size: 14px; }

    /* ===== MOBILE ONLY (up to 767px)  ===== */
    @media (max-width: 767.98px) {
        #addShippingLabelModal .modal-dialog { max-width: none !important; margin: 16px; }
        #addShippingLabelModal .cs-modal { padding: 0 14px 14px; }
        #addShippingLabelModal .modal-header { padding: 12px 0 10px; }
        #addShippingLabelModal .modal-title { font-size: 15px; }
        #addShippingLabelModal .modal-body { padding: 12px 0 0; }
        #addShippingLabelModal .cs-label { margin-bottom: 4px; font-size: 12px; }
        #addShippingLabelModal .cs-help { margin-top: 10px; font-size: 11px; line-height: 1.45; color: #8A9198; }
        #addShippingLabelModal .select2-selection--single { height: 32px; border-radius: 4px; }
        #addShippingLabelModal .select2-selection__rendered { line-height: 30px !important; font-size: 12px; }
        #addShippingLabelModal .select2-selection__arrow { height: 30px !important; }
        #addShippingLabelModal .cs-btn { min-width: 0; padding: 7px 14px; font-size: 12px; text-transform: none; }
    }
</style>
