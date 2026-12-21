<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Receipt - {{ $orderReturn->return_no }}</title>
    <style>
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 24px 12px;
            color: #111827;
        }
        .receipt-box {
            max-width: 420px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 14px;
            margin-bottom: 14px;
        }
        .header h2 {
            margin: 0 0 4px;
            font-size: 20px;
        }
        .meta {
            font-size: 12px;
            color: #4b5563;
            line-height: 1.6;
        }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #374151;
            margin: 14px 0 8px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 4px;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
            margin-bottom: 8px;
        }
        .item-sub {
            font-size: 11px;
            color: #6b7280;
        }
        .totals {
            border-top: 1px dashed #cbd5e1;
            margin-top: 14px;
            padding-top: 12px;
            font-size: 13px;
        }
        .total-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
        }
        .total-strong {
            font-size: 15px;
            font-weight: 700;
            padding-top: 6px;
            border-top: 1px solid #e5e7eb;
        }
        .actions {
            max-width: 420px;
            margin: 16px auto 0;
            display: flex;
            gap: 10px;
        }
        .btn {
            flex: 1;
            border: none;
            padding: 11px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
        }
        .btn-print {
            background: #111827;
            color: #fff;
        }
        .btn-back {
            background: #e5e7eb;
            color: #111827;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .receipt-box {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
                padding: 10px;
            }
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="receipt-box">
    <div class="header">
        <h2>ENCORE CUSTOM</h2>
        <div style="font-size:13px; font-weight:700; letter-spacing:0.5px;">
            {{ $orderReturn->return_type === 'exchange' ? 'POS EXCHANGE RECEIPT' : 'POS RETURN & REFUND RECEIPT' }}
        </div>
        <div class="meta" style="margin-top:6px;">
            Return #: <strong>{{ $orderReturn->return_no }}</strong><br>
            Original Order: <strong>#{{ $orderReturn->order_id }}</strong><br>
            Date: {{ optional($orderReturn->completed_at ?? $orderReturn->created_at)->format('m-d-Y h:i A') }}<br>
            Processed By: {{ $orderReturn->processedByUser?->name ?? 'POS Staff' }}
        </div>
    </div>

    <div class="section-title">Returned Items</div>
    @foreach($orderReturn->items as $item)
        <div class="item-row">
            <div>
                <div style="font-weight:600;">{{ $item->subProduct?->product_name ?? 'Item' }}</div>
                <div class="item-sub">
                    Qty: {{ $item->quantity }} &times; ${{ number_format((float) $item->unit_price, 2) }}
                    @if($item->sizeDetail) &bull; {{ $item->sizeDetail->size_name }} @endif
                    &bull; {{ $item->restock ? 'Restocked' : ucfirst($item->condition) }}
                </div>
            </div>
            <strong>-${{ number_format((float) $item->refund_line_total, 2) }}</strong>
        </div>
    @endforeach

    @if($orderReturn->exchangeOrderItems->count() > 0)
        <div class="section-title">Newly Purchased / Exchange Items</div>
        @foreach($orderReturn->exchangeOrderItems as $exItem)
            <div class="item-row">
                <div>
                    <div style="font-weight:600;">{{ $exItem->subProduct?->product_name ?? 'Item' }}</div>
                    <div class="item-sub">
                        Qty: {{ $exItem->quantity }} &times; ${{ number_format((float) $exItem->unit_price, 2) }}
                        @if($exItem->sizeDetail) &bull; {{ $exItem->sizeDetail->size_name }} @endif
                    </div>
                </div>
                <strong>+${{ number_format((float) $exItem->total_price, 2) }}</strong>
            </div>
        @endforeach
    @endif

    <div class="totals">
        <div class="total-line">
            <span>Returned Subtotal</span>
            <span>${{ number_format((float) $orderReturn->returned_sub_total, 2) }}</span>
        </div>
        @if((float) $orderReturn->returned_discount > 0)
            <div class="total-line">
                <span>Pro-rated Discount</span>
                <span>-${{ number_format((float) $orderReturn->returned_discount, 2) }}</span>
            </div>
        @endif
        @if((float) $orderReturn->returned_tax > 0)
            <div class="total-line">
                <span>Sales Tax Refunded @if((float) ($orderReturn->sales_tax_rate ?? 0) > 0)({{ number_format((float) $orderReturn->sales_tax_rate, 2) }}%)@endif</span>
                <span>+${{ number_format((float) $orderReturn->returned_tax, 2) }}</span>
            </div>
        @endif
        <div class="total-line">
            <strong>Return Credit</strong>
            <strong>${{ number_format((float) $orderReturn->return_credit_total, 2) }}</strong>
        </div>

        @if((float) $orderReturn->exchange_total > 0)
            <div class="total-line" style="margin-top:8px;">
                <span>New Items Subtotal</span>
                <span>${{ number_format((float) $orderReturn->exchange_sub_total, 2) }}</span>
            </div>
            @if((float) $orderReturn->exchange_tax > 0)
                <div class="total-line">
                    <span>New Items Sales Tax @if((float) ($orderReturn->sales_tax_rate ?? 0) > 0)({{ number_format((float) $orderReturn->sales_tax_rate, 2) }}%)@endif</span>
                    <span>+${{ number_format((float) $orderReturn->exchange_tax, 2) }}</span>
                </div>
            @endif
            <div class="total-line">
                <strong>New Items Total</strong>
                <strong>${{ number_format((float) $orderReturn->exchange_total, 2) }}</strong>
            </div>
        @endif

        @if(abs((float) ($orderReturn->net_tax_amount ?? 0)) >= 0.01)
            <div class="total-line" style="margin-top:6px; color:#92400e;">
                <span>{{ (float) $orderReturn->net_tax_amount < 0 ? 'Net Sales Tax Paid Back' : 'Net Sales Tax Collected' }}</span>
                <strong>{{ (float) $orderReturn->net_tax_amount < 0 ? '-' : '+' }}${{ number_format(abs((float) $orderReturn->net_tax_amount), 2) }}</strong>
            </div>
        @endif

        @if((float) $orderReturn->refunded_amount > 0)
            <div class="total-line total-strong" style="color:#b91c1c;">
                <span>Refunded ({{ strtoupper($orderReturn->settlement_method ?? 'CASH') }})</span>
                <span>${{ number_format((float) $orderReturn->refunded_amount, 2) }}</span>
            </div>
        @elseif((float) $orderReturn->additional_paid_amount > 0)
            @if((float) $orderReturn->processing_fee > 0)
                <div class="total-line">
                    <span>Card Processing Fee</span>
                    <span>+${{ number_format((float) $orderReturn->processing_fee, 2) }}</span>
                </div>
            @endif
            <div class="total-line total-strong" style="color:#15803d;">
                <span>Balance Paid ({{ strtoupper($orderReturn->settlement_method ?? 'CASH') }})</span>
                <span>${{ number_format((float) $orderReturn->additional_paid_amount + (float) $orderReturn->processing_fee, 2) }}</span>
            </div>
        @else
            <div class="total-line total-strong">
                <span>Even Exchange Balance</span>
                <span>$0.00</span>
            </div>
        @endif

        <div class="total-line" style="margin-top:10px; padding-top:8px; border-top:1px dashed #cbd5e1;">
            <span>Original Order #{{ $orderReturn->order_id }} Sale Total</span>
            <span>${{ number_format((float) ($orderReturn->order?->invoice_total ?? 0), 2) }}</span>
        </div>
        <div class="total-line">
            <strong>Net Order #{{ $orderReturn->order_id }} Total</strong>
            <strong>${{ number_format((float) ($orderReturn->order?->net_invoice_total ?? 0), 2) }}</strong>
        </div>
    </div>

    @if($orderReturn->notes)
        <div style="margin-top:12px; font-size:12px; color:#4b5563; background:#f9fafb; padding:8px 10px; border-radius:6px;">
            <strong>Notes:</strong> {{ $orderReturn->notes }}
        </div>
    @endif
</div>

<div class="actions">
    <button type="button" class="btn btn-print" onclick="window.print()">Print Receipt</button>
    <button type="button" class="btn" style="background:#0d6efd; color:#fff;" onclick="toggleReceiptEBillBox()">Send E-Bill</button>
    <a href="{{ route('posOrder') }}" class="btn btn-back">Back to Orders</a>
</div>

<div id="receiptEBillBox" style="display:none; max-width:420px; margin:12px auto 0; background:#fff; padding:14px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
    <div style="font-size:13px; font-weight:700; margin-bottom:8px;">Send Return E-Bill</div>
    <div style="display:flex; gap:8px;">
        <input type="email" id="receiptEBillEmail" placeholder="Enter customer email" style="flex:1; padding:9px 10px; border:1px solid #cbd5e1; border-radius:7px; font-size:13px;">
        <button type="button" id="receiptEBillSendBtn" onclick="sendReturnReceiptEBill()" style="border:none; background:#111827; color:#fff; padding:9px 14px; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer;">Send</button>
    </div>
    <div id="receiptEBillStatus" style="font-size:12px; margin-top:6px;"></div>
</div>

<script>
    function toggleReceiptEBillBox() {
        const box = document.getElementById('receiptEBillBox');
        box.style.display = box.style.display === 'none' ? 'block' : 'none';
    }

    async function sendReturnReceiptEBill() {
        const email = (document.getElementById('receiptEBillEmail').value || '').trim();
        const status = document.getElementById('receiptEBillStatus');
        const btn = document.getElementById('receiptEBillSendBtn');
        if (!email) {
            status.style.color = '#b91c1c';
            status.textContent = 'Please enter a valid email address.';
            return;
        }
        btn.disabled = true;
        btn.textContent = 'Sending...';
        status.textContent = '';

        try {
            const res = await fetch("{{ route('posOrder.return.sendEBill', $orderReturn->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email })
            });
            const data = await res.json();
            if (res.ok && data.success) {
                status.style.color = '#15803d';
                status.textContent = data.message || 'Return E-Bill sent successfully.';
            } else {
                status.style.color = '#b91c1c';
                status.textContent = data.message || 'Failed to send Return E-Bill.';
            }
        } catch (err) {
            status.style.color = '#b91c1c';
            status.textContent = 'Failed to send Return E-Bill.';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Send';
        }
    }
</script>

</body>
</html>
