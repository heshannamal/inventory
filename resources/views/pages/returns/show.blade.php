@extends('layouts.app')

@section('content')
@php
    $status = $orderReturn->status;
    $isOnline = $orderReturn->channel === 'online';
    $steps = [
        'requested' => 'Requested',
        'approved' => 'Approved',
        'label_created' => 'Return Label / Transit',
        'received' => 'Received & Inspected',
        'completed' => 'Refunded & Completed',
    ];
    $stepOrder = [
        'requested' => 1,
        'approved' => 2,
        'label_created' => 3,
        'in_transit' => 3,
        'received' => 4,
        'completed' => 5,
    ];
    $currentStepIndex = $stepOrder[$status] ?? 0;
    $returnLabel = $orderReturn->returnShippingLabel;
    $uspsProfile = $returnLabel?->uspsProfile;
    $hasSavedPdf = $uspsProfile && !empty($uspsProfile->label_path);
    $orderPayment = $order?->orderPaymentDetail;
    $canGatewayRefund = $orderPayment && !empty($orderPayment->transaction_id);
@endphp

<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-rotate-left me-2 text-danger"></i>{{ $orderReturn->return_no }}
                <span class="badge bg-secondary ms-2" style="font-size:12px;">{{ strtoupper($orderReturn->channel) }}</span>
                <span class="badge {{ $status === 'completed' ? 'bg-success' : (in_array($status, ['rejected','cancelled']) ? 'bg-danger' : 'bg-primary') }} ms-1" style="font-size:12px;">
                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                </span>
            </h4>
            <small class="text-muted">
                Order #{{ sprintf('%04d', $orderReturn->order_id) }} &bull; Created {{ optional($orderReturn->created_at)->format('d M Y, h:i A') }}
            </small>
        </div>
        <div class="d-flex gap-2">
            @if($orderReturn->channel === 'pos')
                <a href="{{ route('posOrder.return.receipt', $orderReturn->id) }}" target="_blank" class="btn btn-sm btn-outline-dark">
                    <i class="fa fa-print me-1"></i> POS Receipt
                </a>
            @endif
            <a href="{{ route('admin.returns.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa fa-arrow-left me-1"></i> Back to Returns
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    {{-- Workflow Progress Bar (Online RMAs) --}}
    @if($isOnline)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body py-3">
                @if(in_array($status, ['rejected', 'cancelled'], true))
                    <div class="alert alert-danger mb-0 py-2">
                        <strong>RMA {{ ucfirst($status) }}</strong>
                        @if($orderReturn->rejection_reason)
                            — {{ $orderReturn->rejection_reason }}
                        @endif
                    </div>
                @else
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        @foreach($steps as $sKey => $sLabel)
                            @php
                                $idx = $stepOrder[$sKey];
                                $done = $currentStepIndex > $idx || ($status === 'completed' && $idx === 5);
                                $active = $currentStepIndex === $idx && $status !== 'completed';
                            @endphp
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge rounded-pill {{ $done ? 'bg-success' : ($active ? 'bg-primary' : 'bg-light text-muted border') }}" style="width:26px; height:26px; display:inline-flex; align-items:center; justify-content:center;">
                                    @if($done) <i class="fa fa-check"></i> @else {{ $idx }} @endif
                                </span>
                                <span class="small {{ $done || $active ? 'fw-bold text-dark' : 'text-muted' }}">{{ $sLabel }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="row g-3">
        {{-- LEFT COLUMN: Items & Lifecycle Action Panels --}}
        <div class="col-lg-8">
            {{-- Returned Items Table --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Returned Items</h6>
                    <span class="small text-muted">Sales Tax Rate: {{ number_format((float) ($orderReturn->sales_tax_rate ?? 0), 2) }}%</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="font-size:13px;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Item</th>
                                    <th class="text-center">Requested</th>
                                    <th class="text-center">Inspected</th>
                                    <th>Reason / Condition</th>
                                    <th class="text-center">Restock</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Tax</th>
                                    <th class="text-end pe-3">Line Refund</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderReturn->items as $item)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-semibold">{{ $item->subProduct->product_name ?? 'Product #' . $item->sub_product_id }}</div>
                                            <small class="text-muted">
                                                @if($item->sizeDetail) {{ $item->sizeDetail->size_name }} @endif
                                                @if($item->colorDetail) &bull; {{ $item->colorDetail->color_name }} @endif
                                            </small>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-center">
                                            {{ $item->inspected_quantity !== null ? $item->inspected_quantity : '-' }}
                                        </td>
                                        <td>
                                            <div>{{ $reasons[$item->reason] ?? ucfirst(str_replace('_', ' ', (string) $item->reason)) }}</div>
                                            <span class="badge {{ $item->condition === 'good' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                                {{ ucfirst((string) $item->condition) }}
                                            </span>
                                            @if($item->inspection_notes)
                                                <div class="small text-muted mt-1">{{ $item->inspection_notes }}</div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($item->restocked_at)
                                                <span class="badge bg-success">Restocked</span>
                                            @elseif($item->restock)
                                                <span class="badge bg-light text-dark border">Yes (Pending)</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis">No</span>
                                            @endif
                                        </td>
                                        <td class="text-end">${{ number_format((float) $item->unit_price, 2) }}</td>
                                        <td class="text-end text-warning-emphasis">${{ number_format((float) $item->prorated_tax, 2) }}</td>
                                        <td class="text-end pe-3 fw-bold text-danger">${{ number_format((float) $item->refund_line_total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- CUSTOMER SUBMITTED PROOF GALLERY --}}
            @if($isOnline)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">
                            <i class="fa fa-images me-1 text-primary"></i> Customer Submitted Proof
                        </h6>
                        <span class="badge bg-light text-dark border">
                            {{ $orderReturn->proofs->count() }} {{ $orderReturn->proofs->count() === 1 ? 'file' : 'files' }}
                        </span>
                    </div>
                    <div class="card-body">
                        @if($orderReturn->proofs->isNotEmpty())
                            <div class="row g-3">
                                @foreach($orderReturn->proofs as $proof)
                                    @php
                                        $proofViewUrl = route('admin.returns.proof.view', ['id' => $orderReturn->id, 'proofId' => $proof->id]);
                                        $proofDownloadUrl = route('admin.returns.proof.view', ['id' => $orderReturn->id, 'proofId' => $proof->id, 'download' => 1]);
                                    @endphp
                                    <div class="col-sm-6 col-md-4">
                                        <div class="border rounded overflow-hidden h-100 d-flex flex-column bg-light">
                                            @if($proof->isImage())
                                                <button type="button"
                                                        class="btn p-0 border-0 bg-white w-100 admin-proof-preview-trigger"
                                                        style="height:165px; overflow:hidden;"
                                                        data-src="{{ $proofViewUrl }}"
                                                        data-download="{{ $proofDownloadUrl }}"
                                                        data-name="{{ $proof->original_name }}"
                                                        data-caption="{{ $proof->caption ?? '' }}">
                                                    <img src="{{ $proofViewUrl }}"
                                                         alt="{{ $proof->original_name }}"
                                                         class="w-100 h-100"
                                                         style="object-fit:cover;">
                                                </button>
                                            @else
                                                <a href="{{ $proofViewUrl }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="d-flex flex-column align-items-center justify-content-center text-decoration-none bg-white text-dark"
                                                   style="height:165px;">
                                                    <i class="fa fa-file-pdf fa-2x text-danger mb-2"></i>
                                                    <span class="small fw-semibold">Open PDF Document</span>
                                                </a>
                                            @endif
                                            <div class="p-2 bg-white border-top small d-flex flex-column flex-grow-1">
                                                <div class="fw-semibold text-truncate" title="{{ $proof->original_name }}">{{ $proof->original_name }}</div>
                                                @if($proof->caption)
                                                    <div class="text-muted mt-1">{{ $proof->caption }}</div>
                                                @endif
                                                <div class="d-flex justify-content-between align-items-center mt-auto pt-2 text-muted" style="font-size:11px;">
                                                    <span>{{ $proof->formattedSize() }} &bull; {{ optional($proof->created_at)->format('d M Y') }}</span>
                                                    <a href="{{ $proofDownloadUrl }}" class="fw-semibold text-decoration-none">
                                                        <i class="fa fa-download me-1"></i>Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-muted small mb-0">
                                <i class="fa fa-info-circle me-1"></i> No proof images or documents were attached by the customer for this return request.
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- ACTION PANEL 1: Approve / Reject (when status = requested) --}}
            @if($isOnline && $status === 'requested')
                <div class="card border-warning shadow-sm mb-3">
                    <div class="card-header bg-warning-subtle py-3">
                        <h6 class="mb-0 fw-bold text-dark"><i class="fa fa-gavel me-1"></i> Step 1: Review &amp; Approve RMA Request</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <form method="POST" action="{{ route('admin.returns.approve', $orderReturn->id) }}">
                                    @csrf
                                    <label class="form-label small fw-semibold">Approval Note (optional)</label>
                                    <textarea name="admin_notes" rows="2" class="form-control form-control-sm mb-2" placeholder="Optional note included in approval email..."></textarea>
                                    <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                                        <i class="fa fa-check me-1"></i> Approve RMA &amp; Notify Customer
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-6 border-start">
                                <form method="POST" action="{{ route('admin.returns.reject', $orderReturn->id) }}">
                                    @csrf
                                    <label class="form-label small fw-semibold text-danger">Rejection Reason (required to decline)</label>
                                    <textarea name="rejection_reason" rows="2" class="form-control form-control-sm mb-2" required placeholder="Explain why the return cannot be approved..."></textarea>
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                                        <i class="fa fa-times me-1"></i> Reject RMA &amp; Notify Customer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ACTION PANEL 2: USPS Return Shipping Label Creation (when status = approved) --}}
            @if($isOnline && $status === 'approved')
                <div class="card border-primary shadow-sm mb-3">
                    <div class="card-header bg-primary-subtle py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-primary-emphasis"><i class="fa fa-shipping-fast me-1"></i> Step 2: Generate Prepaid USPS Return Shipping Label</h6>
                        <span class="badge bg-primary">Customer &rarr; Encore Warehouse (San Rafael, CA)</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.returns.create-label', $orderReturn->id) }}" id="returnLabelForm">
                            @csrf
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <div class="p-2 rounded bg-light border small">
                                        <div class="fw-bold text-uppercase text-muted mb-2" style="font-size:11px;">FROM: Customer Origin Address</div>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <input type="text" name="from_first_name" class="form-control form-control-sm" value="{{ old('from_first_name', $customerAddress['first_name'] ?? '') }}" placeholder="First Name" required>
                                            </div>
                                            <div class="col-6">
                                                <input type="text" name="from_last_name" class="form-control form-control-sm" value="{{ old('from_last_name', $customerAddress['last_name'] ?? '') }}" placeholder="Last Name">
                                            </div>
                                            <div class="col-12">
                                                <input type="text" name="from_street" class="form-control form-control-sm" value="{{ old('from_street', $customerAddress['street'] ?? '') }}" placeholder="Street Address" required>
                                            </div>
                                            <div class="col-5">
                                                <input type="text" name="from_city" class="form-control form-control-sm" value="{{ old('from_city', $customerAddress['city'] ?? '') }}" placeholder="City" required>
                                            </div>
                                            <div class="col-3">
                                                <input type="text" name="from_state" class="form-control form-control-sm" value="{{ old('from_state', $customerAddress['state'] ?? '') }}" placeholder="ST" maxlength="2" required>
                                            </div>
                                            <div class="col-4">
                                                <input type="text" name="from_zip" class="form-control form-control-sm" value="{{ old('from_zip', $customerAddress['zip'] ?? '') }}" placeholder="ZIP" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 rounded bg-light border small h-100">
                                        <div class="fw-bold text-uppercase text-muted mb-2" style="font-size:11px;">TO: Encore Custom Return Warehouse</div>
                                        <div class="fw-bold">{{ $warehouseAddress['firstName'] }} {{ $warehouseAddress['lastName'] }}</div>
                                        <div>{{ $warehouseAddress['streetAddress'] }}</div>
                                        <div>{{ $warehouseAddress['city'] }}, {{ $warehouseAddress['state'] }} {{ $warehouseAddress['ZIPCode'] }}</div>
                                        <div class="text-muted mt-1">{{ $warehouseAddress['phone'] }} &bull; {{ $warehouseAddress['email'] }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2 align-items-end mb-3">
                                <div class="col-md-3">
                                    <label class="form-label small mb-1">Mail Class</label>
                                    <select name="mail_class" class="form-select form-select-sm">
                                        <option value="USPS_GROUND_ADVANTAGE">USPS Ground Advantage</option>
                                        <option value="PRIORITY_MAIL">USPS Priority Mail</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small mb-1">Weight (lb)</label>
                                    <input type="number" step="0.01" min="0.06" name="weight_lb" class="form-control form-control-sm" value="{{ old('weight_lb', $estimatedWeightLb) }}" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small mb-1">L (in)</label>
                                    <input type="number" step="0.1" min="1" name="length_in" class="form-control form-control-sm" value="{{ old('length_in', 14) }}" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small mb-1">W (in)</label>
                                    <input type="number" step="0.1" min="1" name="width_in" class="form-control form-control-sm" value="{{ old('width_in', 12) }}" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small mb-1">H (in)</label>
                                    <input type="number" step="0.1" min="1" name="height_in" class="form-control form-control-sm" value="{{ old('height_in', 4) }}" required>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" id="btnQuoteReturnLabel" class="btn btn-sm btn-outline-primary w-100" title="Quote USPS Postage">
                                        Quote
                                    </button>
                                </div>
                            </div>

                            <div id="quoteResultBox" class="alert alert-info py-2 small d-none"></div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary btn-sm fw-semibold">
                                    <i class="fa fa-tag me-1"></i> Purchase USPS Return Label &amp; Email Customer
                                </button>
                            </div>
                        </form>

                        <hr class="my-3">
                        <form method="POST" action="{{ route('admin.returns.manual-tracking', $orderReturn->id) }}" class="row g-2 align-items-end">
                            @csrf
                            <div class="col-12"><small class="fw-semibold text-muted">Or record customer self-shipped tracking:</small></div>
                            <div class="col-md-3">
                                <input type="text" name="carrier" class="form-control form-control-sm" value="USPS" placeholder="Carrier (USPS/UPS/FedEx)" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="tracking_number" class="form-control form-control-sm" placeholder="Tracking Number" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Save Tracking</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- RETURN LABEL SUMMARY CARD (when label exists or tracking recorded) --}}
            @if($returnLabel || !empty($orderReturn->tracking_number))
                <div class="card border-info shadow-sm mb-3">
                    <div class="card-header bg-info-subtle py-2 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="fa fa-box me-1"></i> Return Shipping &amp; Tracking</h6>
                        <span class="badge bg-info text-dark">{{ $orderReturn->carrier ?: ($returnLabel->carrier ?? 'USPS') }}</span>
                    </div>
                    <div class="card-body small d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div><strong>Tracking #:</strong> <code>{{ $orderReturn->tracking_number ?: ($returnLabel->tracking_number ?? 'N/A') }}</code></div>
                            @if((float) ($orderReturn->return_shipping_fee ?? 0) > 0)
                                <div><strong>Return Postage Paid:</strong> ${{ number_format((float) $orderReturn->return_shipping_fee, 2) }}</div>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @if($hasSavedPdf)
                                <a href="{{ route('admin.returns.label.view', $orderReturn->id) }}" target="_blank" class="btn btn-sm btn-dark">
                                    <i class="fa fa-file-pdf me-1"></i> View / Print Return Label PDF
                                </a>
                            @endif
                            @if($returnLabel && $returnLabel->tracking_url)
                                <a href="{{ $returnLabel->tracking_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-external-link-alt me-1"></i> Track USPS
                                </a>
                            @endif
                            @if($isOnline && $status !== 'completed')
                                <form method="POST" action="{{ route('admin.returns.resend-label-email', $orderReturn->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        <i class="fa fa-envelope me-1"></i> Resend Label Email
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- ACTION PANEL 3: Warehouse Receive & Inspect (when approved / label_created / in_transit / received) --}}
            @if($isOnline && in_array($status, ['approved', 'label_created', 'in_transit', 'received'], true))
                <div class="card border-secondary shadow-sm mb-3">
                    <div class="card-header bg-light py-3">
                        <h6 class="mb-0 fw-bold"><i class="fa fa-clipboard-check me-1"></i> Step 3: Warehouse Receiving &amp; Item Inspection</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.returns.receive-inspect', $orderReturn->id) }}">
                            @csrf
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-3" style="font-size:13px;">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th class="text-center" style="width:95px;">Qty Rcvd</th>
                                            <th style="width:175px;">Condition</th>
                                            <th class="text-center" style="width:90px;">Restock?</th>
                                            <th>Inspection Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orderReturn->items as $idx => $item)
                                            <tr>
                                                <td>
                                                    <input type="hidden" name="items[{{ $idx }}][order_return_item_id]" value="{{ $item->id }}">
                                                    <strong>{{ $item->subProduct->product_name ?? 'Item' }}</strong>
                                                    <div class="small text-muted">Requested: {{ $item->quantity }}</div>
                                                </td>
                                                <td>
                                                    <input type="number"
                                                           name="items[{{ $idx }}][inspected_quantity]"
                                                           class="form-control form-control-sm text-center"
                                                           min="0"
                                                           max="{{ $item->quantity }}"
                                                           value="{{ $item->inspected_quantity ?? $item->quantity }}"
                                                           required>
                                                </td>
                                                <td>
                                                    <select name="items[{{ $idx }}][condition]" class="form-select form-select-sm inspect-condition" data-idx="{{ $idx }}">
                                                        @foreach($conditions as $cKey => $cLabel)
                                                            <option value="{{ $cKey }}" {{ $item->condition === $cKey ? 'selected' : '' }}>{{ $cLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox"
                                                           name="items[{{ $idx }}][restock]"
                                                           value="1"
                                                           class="form-check-input inspect-restock"
                                                           data-idx="{{ $idx }}"
                                                           {{ $item->restock && $item->condition === 'good' ? 'checked' : '' }}
                                                           {{ $item->condition !== 'good' ? 'disabled' : '' }}>
                                                </td>
                                                <td>
                                                    <input type="text"
                                                           name="items[{{ $idx }}][inspection_notes]"
                                                           class="form-control form-control-sm"
                                                           value="{{ $item->inspection_notes }}"
                                                           placeholder="e.g., Unworn with tags">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">If received qty differs from requested qty, proportional sales tax &amp; refund credit are automatically recalculated.</small>
                                <button type="submit" class="btn btn-dark btn-sm fw-semibold">
                                    <i class="fa fa-check-double me-1"></i> {{ $status === 'received' ? 'Update Inspection' : 'Mark Parcel Received & Save Inspection' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- ACTION PANEL 4: Issue Refund (when status = received) --}}
            @if($isOnline && $status === 'received')
                <div class="card border-danger shadow-sm mb-3">
                    <div class="card-header bg-danger text-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fa fa-credit-card me-1"></i> Step 4: Issue Refund &amp; Complete Return</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.returns.complete-refund', $orderReturn->id) }}" onsubmit="return confirm('Issue this refund, restock sellable items, and finalize the return?');">
                            @csrf
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Refund Settlement Mode</label>
                                    <select name="refund_mode" id="refundModeSelect" class="form-select form-select-sm">
                                        @if($canGatewayRefund)
                                            <option value="gateway">Authorize.Net Gateway Refund (Ref: {{ $orderPayment->transaction_id }}, Card ****{{ $orderPayment->card_last_four_digit ?? '----' }})</option>
                                        @endif
                                        <option value="manual" {{ !$canGatewayRefund ? 'selected' : '' }}>Manual / Offline Refund Record</option>
                                    </select>
                                    @if(!$canGatewayRefund)
                                        <small class="text-warning-emphasis d-block mt-1">No Authorize.Net transaction ID found on this order; use Manual Refund.</small>
                                    @endif
                                </div>
                                <div class="col-md-6" id="manualRefundFields" style="{{ $canGatewayRefund ? 'display:none;' : '' }}">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Manual Method</label>
                                            <select name="manual_method" class="form-select form-select-sm">
                                                <option value="manual_card">Card (Manual)</option>
                                                <option value="bank_transfer">Bank Transfer</option>
                                                <option value="check">Check</option>
                                                <option value="store_credit">Store Credit</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small fw-semibold">Reference #</label>
                                            <input type="text" name="manual_reference" class="form-control form-control-sm" placeholder="Optional ref ID">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if((float) ($orderReturn->return_shipping_fee ?? 0) > 0)
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="deduct_return_shipping" value="1" id="deductReturnShipCheck">
                                    <label class="form-check-label small" for="deductReturnShipCheck">
                                        Deduct prepaid USPS return shipping postage (${{ number_format((float) $orderReturn->return_shipping_fee, 2) }}) from refund
                                    </label>
                                </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-center bg-light border rounded p-3">
                                <div>
                                    <div class="small text-muted">Final Refund Amount (incl. ${{ number_format((float) $orderReturn->returned_tax, 2) }} sales tax)</div>
                                    <div class="fs-4 fw-bold text-danger" id="finalRefundDisplay">${{ number_format((float) $orderReturn->return_credit_total, 2) }}</div>
                                </div>
                                <button type="submit" class="btn btn-danger fw-bold px-4">
                                    <i class="fa fa-check-circle me-1"></i> Issue Refund &amp; Complete
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Financial Transactions Log --}}
            @if($orderReturn->transactions->count() > 0)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Financial Settlement Transactions</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm align-middle mb-0" style="font-size:13px;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Direction</th>
                                    <th>Method</th>
                                    <th>Gateway / Ref ID</th>
                                    <th>Response</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-center">QuickBooks</th>
                                    <th class="pe-3">Processed By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderReturn->transactions as $tx)
                                    <tr>
                                        <td class="ps-3">
                                            <span class="badge {{ $tx->direction === 'refund_out' ? 'bg-danger' : 'bg-success' }}">
                                                {{ $tx->direction === 'refund_out' ? 'Refund Out' : 'Payment In' }}
                                            </span>
                                        </td>
                                        <td>{{ strtoupper(str_replace('_', ' ', (string) $tx->payment_method)) }}</td>
                                        <td><code>{{ $tx->gateway_transaction_id ?: '-' }}</code></td>
                                        <td>{{ $tx->gateway_response_code ?: '-' }}</td>
                                        <td class="text-end fw-bold">${{ number_format((float) $tx->amount, 2) }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $tx->is_merged_qb ? 'bg-success' : 'bg-light text-muted border' }}">
                                                {{ $tx->is_merged_qb ? 'Synced' : 'Pending Sync' }}
                                            </span>
                                        </td>
                                        <td class="pe-3">{{ $tx->processedByUser->name ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        {{-- RIGHT COLUMN: Immutable Order + Refund Breakdown + Cancel --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="mb-0 fw-bold">Return &amp; Sales Tax Breakdown</h6>
                </div>
                <div class="card-body small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Returned Items Subtotal:</span>
                        <span>${{ number_format((float) $orderReturn->returned_sub_total, 2) }}</span>
                    </div>
                    @if((float) $orderReturn->returned_discount > 0)
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Pro-rated Discount Reversed:</span>
                            <span>-${{ number_format((float) $orderReturn->returned_discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Proportional Sales Tax ({{ number_format((float) ($orderReturn->sales_tax_rate ?? 0), 2) }}%):</span>
                        <span class="text-warning-emphasis fw-semibold">+${{ number_format((float) $orderReturn->returned_tax, 2) }}</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between fw-bold fs-6 mb-2">
                        <span>Total Return Credit:</span>
                        <span>${{ number_format((float) $orderReturn->return_credit_total, 2) }}</span>
                    </div>
                    @if($status === 'completed')
                        <div class="d-flex justify-content-between fw-bold text-danger">
                            <span>Actual Refunded:</span>
                            <span>${{ number_format((float) $orderReturn->refunded_amount, 2) }}</span>
                        </div>
                    @endif
                </div>
            </div>

            @if($order)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Order #{{ sprintf('%04d', $order->id) }} (Immutable Original Sale)</h6>
                    </div>
                    <div class="card-body small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Customer:</span>
                            <span class="fw-semibold">{{ trim(($customerAddress['first_name'] ?? '') . ' ' . ($customerAddress['last_name'] ?? '')) ?: 'Customer' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Email:</span>
                            <span>{{ $customerAddress['email'] ?? 'N/A' }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Original Invoice Total:</span>
                            <span>${{ number_format((float) $order->invoice_total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Cumulative Returned Total:</span>
                            <span class="text-danger">-${{ number_format((float) ($order->returned_total ?? 0), 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Net Order Total:</span>
                            <span>${{ number_format((float) $order->net_invoice_total, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endif

            @if($orderReturn->customer_notes || $orderReturn->admin_notes)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white py-2">
                        <h6 class="mb-0 fw-bold small">Notes</h6>
                    </div>
                    <div class="card-body small">
                        @if($orderReturn->customer_notes)
                            <div class="mb-2">
                                <strong class="text-muted">Customer Notes:</strong>
                                <div class="mt-1">{{ $orderReturn->customer_notes }}</div>
                            </div>
                        @endif
                        @if($orderReturn->admin_notes)
                            <div>
                                <strong class="text-muted">Admin Notes:</strong>
                                <div class="mt-1" style="white-space:pre-line;">{{ $orderReturn->admin_notes }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if($isOnline && in_array($status, ['requested', 'approved', 'label_created'], true))
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.returns.cancel', $orderReturn->id) }}" onsubmit="return confirm('Cancel this RMA?');">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary w-100">
                                <i class="fa fa-ban me-1"></i> Cancel RMA
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Proof Image Preview Modal --}}
<div class="modal fade" id="adminProofPreviewModal" tabindex="-1" aria-labelledby="adminProofPreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold" id="adminProofPreviewTitle">Customer Proof</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center bg-light">
                <img id="adminProofPreviewImg" src="" alt="Return proof" class="img-fluid rounded shadow-sm" style="max-height:70vh; object-fit:contain;">
                <p id="adminProofPreviewCaption" class="small text-muted mt-2 mb-0 d-none"></p>
            </div>
            <div class="modal-footer py-2">
                <a id="adminProofPreviewOpen" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                    <i class="fa fa-external-link-alt me-1"></i> Open Original
                </a>
                <a id="adminProofPreviewDownload" href="#" class="btn btn-sm btn-primary">
                    <i class="fa fa-download me-1"></i> Download
                </a>
                <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Condition -> auto-disable restock when damaged/defective
    document.querySelectorAll('.inspect-condition').forEach(sel => {
        sel.addEventListener('change', function () {
            const cb = document.querySelector(`.inspect-restock[data-idx="${this.dataset.idx}"]`);
            if (!cb) return;
            if (this.value !== 'good') {
                cb.checked = false;
                cb.disabled = true;
            } else {
                cb.disabled = false;
                cb.checked = true;
            }
        });
    });

    // Refund mode toggle (gateway vs manual)
    const refundModeSel = document.getElementById('refundModeSelect');
    const manualBox = document.getElementById('manualRefundFields');
    if (refundModeSel && manualBox) {
        refundModeSel.addEventListener('change', function () {
            manualBox.style.display = this.value === 'manual' ? '' : 'none';
        });
    }

    // Deduct return shipping preview
    const deductCheck = document.getElementById('deductReturnShipCheck');
    const finalDisp = document.getElementById('finalRefundDisplay');
    if (deductCheck && finalDisp) {
        const baseCredit = {{ round((float) $orderReturn->return_credit_total, 2) }};
        const shipFee = {{ round((float) ($orderReturn->return_shipping_fee ?? 0), 2) }};
        deductCheck.addEventListener('change', function () {
            const amt = Math.max(0, this.checked ? (baseCredit - shipFee) : baseCredit);
            finalDisp.textContent = '$' + amt.toFixed(2);
        });
    }

    // AJAX Quote USPS Return Label Postage
    const quoteBtn = document.getElementById('btnQuoteReturnLabel');
    const labelForm = document.getElementById('returnLabelForm');
    const quoteBox = document.getElementById('quoteResultBox');
    if (quoteBtn && labelForm && quoteBox) {
        quoteBtn.addEventListener('click', function () {
            const formData = new FormData(labelForm);
            quoteBtn.disabled = true;
            quoteBox.className = 'alert alert-info py-2 small';
            quoteBox.textContent = 'Fetching USPS return postage quote...';

            fetch(@json(route('admin.returns.quote-label', $orderReturn->id)), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': formData.get('_token'),
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        quoteBox.className = 'alert alert-success py-2 small';
                        quoteBox.innerHTML = `<strong>Estimated USPS Return Postage:</strong> $${Number(res.estimated_postage).toFixed(2)} (${res.service || res.mail_class} &bull; ${res.estimated_days || '2-5 Days'})`;
                    } else {
                        quoteBox.className = 'alert alert-danger py-2 small';
                        quoteBox.textContent = res.message || 'Could not quote USPS return postage.';
                    }
                })
                .catch(() => {
                    quoteBox.className = 'alert alert-danger py-2 small';
                    quoteBox.textContent = 'Failed to contact USPS postage quote endpoint.';
                })
                .finally(() => {
                    quoteBtn.disabled = false;
                });
        });
    }

    // Admin Customer Proof Image Lightbox Modal
    const proofModalEl = document.getElementById('adminProofPreviewModal');
    const proofModalImg = document.getElementById('adminProofPreviewImg');
    const proofModalTitle = document.getElementById('adminProofPreviewTitle');
    const proofModalCaption = document.getElementById('adminProofPreviewCaption');
    const proofModalOpen = document.getElementById('adminProofPreviewOpen');
    const proofModalDownload = document.getElementById('adminProofPreviewDownload');

    if (proofModalEl && proofModalImg) {
        document.querySelectorAll('.admin-proof-preview-trigger').forEach(btn => {
            btn.addEventListener('click', function () {
                const src = this.dataset.src || '';
                const dl = this.dataset.download || src;
                const name = this.dataset.name || 'Customer Proof';
                const caption = (this.dataset.caption || '').trim();

                proofModalImg.src = src;
                if (proofModalTitle) proofModalTitle.textContent = name;
                if (proofModalOpen) proofModalOpen.href = src;
                if (proofModalDownload) proofModalDownload.href = dl;
                if (proofModalCaption) {
                    proofModalCaption.textContent = caption;
                    proofModalCaption.classList.toggle('d-none', caption === '');
                }

                if (window.bootstrap && window.bootstrap.Modal) {
                    window.bootstrap.Modal.getOrCreateInstance(proofModalEl).show();
                } else {
                    window.open(src, '_blank', 'noopener,noreferrer');
                }
            });
        });
    }
});
</script>
@endsection
