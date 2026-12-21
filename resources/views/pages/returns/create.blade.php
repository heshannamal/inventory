@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-rotate-left me-2 text-danger"></i>Create Online Return / RMA — Order #{{ sprintf('%04d', $order->id) }}
            </h4>
            <small class="text-muted">Select returned items to initiate an RMA. Original order sale values remain immutable.</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.returns.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa fa-list me-1"></i> All Returns
            </a>
            <a href="{{ route('orders') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa fa-arrow-left me-1"></i> Back to Orders
            </a>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.returns.store', $order->id) }}" id="createRmaForm">
        @csrf
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Select Items to Return</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" style="font-size:13px;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3" style="width:40px;"></th>
                                        <th>Product</th>
                                        <th class="text-center">Ordered</th>
                                        <th class="text-center">Returned / Pending</th>
                                        <th class="text-center" style="width:110px;">Return Qty</th>
                                        <th style="width:190px;">Reason</th>
                                        <th class="text-end pe-3">Unit Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderItems as $idx => $item)
                                        @php
                                            $alreadyReturned = (int) ($item->returned_quantity ?? 0);
                                            $pendingQty = (int) ($pendingByItem[$item->id] ?? 0);
                                            $available = max(0, (int) $item->quantity - $alreadyReturned - $pendingQty);
                                        @endphp
                                        <tr class="{{ $available === 0 ? 'table-light text-muted' : '' }}">
                                            <td class="ps-3">
                                                <input type="checkbox"
                                                       class="form-check-input rma-item-check"
                                                       data-idx="{{ $idx }}"
                                                       {{ $available === 0 ? 'disabled' : '' }}>
                                                <input type="hidden" name="returned_items[{{ $idx }}][order_item_id]" value="{{ $item->id }}">
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $item->subProduct->product_name ?? 'Product #' . $item->sub_product_id }}</div>
                                                <small class="text-muted">
                                                    @if($item->sizeDetail) Size: {{ $item->sizeDetail->size_name }} @endif
                                                    @if($item->colorDetail) &bull; Color: {{ $item->colorDetail->color_name }} @endif
                                                </small>
                                            </td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-center">
                                                {{ $alreadyReturned }}
                                                @if($pendingQty > 0)
                                                    <span class="badge bg-warning text-dark ms-1">+{{ $pendingQty }} open</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <input type="number"
                                                       name="returned_items[{{ $idx }}][quantity]"
                                                       class="form-control form-control-sm text-center rma-qty-input"
                                                       data-idx="{{ $idx }}"
                                                       data-price="{{ (float) $item->unit_price }}"
                                                       data-available="{{ $available }}"
                                                       min="0"
                                                       max="{{ $available }}"
                                                       value="0"
                                                       {{ $available === 0 ? 'readonly disabled' : '' }}>
                                            </td>
                                            <td>
                                                <select name="returned_items[{{ $idx }}][reason]" class="form-select form-select-sm" {{ $available === 0 ? 'disabled' : '' }}>
                                                    @foreach($reasons as $rKey => $rLabel)
                                                        <option value="{{ $rKey }}">{{ $rLabel }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td class="text-end pe-3 fw-semibold">${{ number_format((float) $item->unit_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <label class="form-label fw-semibold small">Admin Notes (optional)</label>
                        <textarea name="admin_notes" rows="3" class="form-control form-control-sm" placeholder="Reason details, customer phone/email request context..."></textarea>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="auto_approve" value="1" id="autoApproveCheck" checked>
                                    <label class="form-check-label small" for="autoApproveCheck">
                                        <strong>Auto-approve RMA immediately</strong> (ready for USPS Return Label creation)
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="notify_customer" value="1" id="notifyCustomerCheck" checked>
                                    <label class="form-check-label small" for="notifyCustomerCheck">
                                        Send email notification to customer
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Original Order Summary (Immutable)</h6>
                    </div>
                    <div class="card-body small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Customer:</span>
                            <span class="fw-semibold">
                                {{ $order->orderBillingDetail ? trim($order->orderBillingDetail->first_name . ' ' . $order->orderBillingDetail->last_name) : ($order->userDetails->name ?? 'Customer') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Email:</span>
                            <span>{{ $order->orderBillingDetail->email ?? $order->userDetails->email ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Original Subtotal:</span>
                            <span>${{ number_format((float) $order->sub_total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Original Sales Tax ({{ number_format($taxRate, 2) }}%):</span>
                            <span>${{ number_format((float) $order->sales_tax, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Original Invoice Total:</span>
                            <span class="fw-bold">${{ number_format((float) $order->invoice_total, 2) }}</span>
                        </div>
                        @if($order->orderPaymentDetail && $order->orderPaymentDetail->transaction_id)
                            <hr class="my-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Authorize.Net Trans ID:</span>
                                <code>{{ $order->orderPaymentDetail->transaction_id }}</code>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="text-muted">Card:</span>
                                <span>**** {{ $order->orderPaymentDetail->card_last_four_digit ?? '----' }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-dark text-white py-3">
                        <h6 class="mb-0 fw-bold">Estimated Return &amp; Tax Refund</h6>
                    </div>
                    <div class="card-body small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Selected Items Subtotal:</span>
                            <span class="fw-semibold" id="estSubTotal">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Proportional Sales Tax ({{ number_format($taxRate, 2) }}%):</span>
                            <span class="fw-semibold text-warning-emphasis" id="estTax">$0.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-6 fw-bold text-danger mb-3">
                            <span>Estimated Total Refund:</span>
                            <span id="estTotal">$0.00</span>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-semibold" id="btnSubmitRma" disabled>
                            <i class="fa fa-check-circle me-1"></i> Create Return / RMA
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const activeTax = {{ round((float) $order->net_sales_tax, 2) }};
    const activeTaxable = {{ round(max(0, (float) $order->net_sub_total - (float) $order->net_discount_amount), 2) }};
    const taxRate = {{ (float) $taxRate }};

    function recalc() {
        let sub = 0;
        let totalQty = 0;
        let totalAvail = 0;

        document.querySelectorAll('.rma-qty-input').forEach(input => {
            const avail = parseInt(input.dataset.available || '0', 10);
            const qty = Math.max(0, Math.min(avail, parseInt(input.value || '0', 10)));
            totalAvail += avail;
            totalQty += qty;
            sub += qty * parseFloat(input.dataset.price || '0');

            const check = document.querySelector(`.rma-item-check[data-idx="${input.dataset.idx}"]`);
            if (check) check.checked = qty > 0;
        });

        let tax = 0;
        if (totalQty > 0 && activeTax > 0) {
            if (totalQty >= totalAvail && totalAvail > 0) {
                tax = activeTax;
            } else if (activeTaxable > 0) {
                tax = Math.min(activeTax, +(activeTax * Math.min(1, sub / activeTaxable)).toFixed(2));
            } else if (taxRate > 0) {
                tax = +((sub * taxRate) / 100).toFixed(2);
            }
        }

        const total = +(sub + tax).toFixed(2);
        document.getElementById('estSubTotal').textContent = '$' + sub.toFixed(2);
        document.getElementById('estTax').textContent = '+$' + tax.toFixed(2);
        document.getElementById('estTotal').textContent = '$' + total.toFixed(2);
        document.getElementById('btnSubmitRma').disabled = totalQty <= 0;
    }

    document.querySelectorAll('.rma-item-check').forEach(check => {
        check.addEventListener('change', function () {
            const input = document.querySelector(`.rma-qty-input[data-idx="${this.dataset.idx}"]`);
            if (!input) return;
            input.value = this.checked ? (input.dataset.available || '1') : '0';
            recalc();
        });
    });

    document.querySelectorAll('.rma-qty-input').forEach(input => {
        input.addEventListener('input', recalc);
    });

    recalc();
});
</script>
@endsection
