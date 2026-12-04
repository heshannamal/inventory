<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation & Receipt</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; color: #1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; padding: 40px 10px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 650px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">
                    
                    <!-- Header with Gradient Banner -->
                    <tr>
                        {{-- <td style="background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%); padding: 35px 40px; text-align: center;"> --}}
                        <td style="background: #111518; padding: 35px 40px; text-align: center;">
                            {{-- For local  --}}
                            <img src="{{ asset('assets/logos/logo_icon.png') }}" alt="Encore Custom Logo">

                            {{-- For email embedded image --}}
                            {{-- <img src="{{ $message->embed(base_path('assets/logos/logo_icon.png')) }}" alt="Encore Custom Logo"> --}}
                            
                            <h1 style="color: #ffffff; margin: 0 0 10px 0; font-size: 26px; font-weight: 800; letter-spacing: -0.5px; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">ORDER CONFIRMED</h1>
                            <p style="color: #c7d2fe; margin: 0; font-size: 15px; font-weight: 500; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Thank you for your purchase! Your order has been placed successfully.</p>
                        </td>
                    </tr>

                    <!-- Order Meta Info -->
                    <tr>
                        <td style="padding: 24px 40px; background-color: #f1f5f9; border-bottom: 1px solid #e2e8f0;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Order NO</td>
                                    <td style="font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; text-align: right; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Fulfillment Status</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 18px; color: #4f46e5; font-weight: 700; padding-top: 4px; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">#{{ $orderNo }}</td>
                                    <td style="font-size: 14px; color: #10b981; font-weight: 700; padding-top: 4px; text-align: right; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">● {{ $fulfilmentStatus }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Customer & Shipping details -->
                    <tr>
                        <td style="padding: 30px 40px 15px 40px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td width="48%" valign="top">
                                        <h3 style="font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 10px 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Customer Details</h3>
                                        <p style="font-size: 14px; line-height: 1.6; color: #334155; margin: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                            <strong>Name:</strong> {{ $customerName }}<br>
                                            <strong>Email:</strong> {{ $customerEmail }}<br>
                                            <strong>Payment Method:</strong> {{ $paymentMethod }}
                                        </p>
                                    </td>
                                    <td width="4%"></td>
                                    <td width="48%" valign="top">
                                        <h3 style="font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 10px 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Shipping Address</h3>
                                        <p style="font-size: 14px; line-height: 1.6; color: #334155; margin: 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                            {!! $shippingAddress !!}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Divider -->
                    <tr>
                        <td style="padding: 0 40px;">
                            <div style="border-top: 1px solid #e2e8f0;"></div>
                        </td>
                    </tr>

                    <!-- Order Items -->
                    <tr>
                        <td style="padding: 30px 40px 15px 40px;">
                            <h3 style="font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 15px 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Order Summary</h3>
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #e2e8f0;">
                                        <th align="left" style="padding-bottom: 10px; font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Product</th>
                                        <th align="center" style="padding-bottom: 10px; font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Color</th>
                                        <th align="center" style="padding-bottom: 10px; font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Size</th>
                                        <th align="right" style="padding-bottom: 10px; font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Qty</th>
                                        <th align="right" style="padding-bottom: 10px; font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orderItems as $item)
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="padding: 12px 0; font-size: 14px; color: #334155; font-weight: 500; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                                {{ $item->subProductDetail->product_name ?? 'N/A' }}
                                            </td>
                                            <td align="center" style="padding: 12px 0; font-size: 14px; color: #64748b; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                                {{ $item->colorDetail->pantone_code ?? 'N/A' }}
                                            </td>
                                            <td align="center" style="padding: 12px 0; font-size: 14px; color: #64748b; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                                {{ $item->sizeDetail->size_name ?? 'N/A' }}
                                            </td>
                                            <td align="right" style="padding: 12px 0; font-size: 14px; color: #64748b; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                                {{ $item->quantity }}
                                            </td>
                                            <td align="right" style="padding: 12px 0; font-size: 14px; color: #1e293b; font-weight: 600; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                                ${{ number_format($item->total_price, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    <!-- Receipt Breakdown / Totals -->
                    <tr>
                        <td style="padding: 15px 40px 30px 40px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <!-- Left side: Transaction ID or receipt footer -->
                                    <td width="48%" valign="bottom" style="padding-bottom: 5px;">
                                        <div style="background-color: #f8fafc; border-radius: 8px; padding: 15px; border: 1px solid #e2e8f0;">
                                            <span style="display: block; font-size: 10px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Transaction Details</span>
                                            <span style="display: block; font-size: 11px; color: #475569; font-family: monospace; word-break: break-all;">ID: {{ $transactionId }}</span>
                                            <span style="display: block; font-size: 11px; color: #475569; margin-top: 4px; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Date: {{ $date }}</span>
                                        </div>
                                    </td>
                                    <td width="12%"></td>
                                    <!-- Right side: Calculation Breakdown -->
                                    <td width="40%" valign="top">
                                        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                                            <tr>
                                                <td style="padding: 6px 0; font-size: 13px; color: #64748b;">Subtotal</td>
                                                <td align="right" style="padding: 6px 0; font-size: 13px; color: #334155; font-weight: 500;">${{ $subTotal }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; font-size: 13px; color: #64748b;">Shipping Fee</td>
                                                <td align="right" style="padding: 6px 0; font-size: 13px; color: #334155; font-weight: 500;">${{ $shipping }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; font-size: 13px; color: #64748b;">Sales Tax</td>
                                                <td align="right" style="padding: 6px 0; font-size: 13px; color: #334155; font-weight: 500;">${{ $tax }}</td>
                                            </tr>
                                            @if(floatval($otherFees) > 0)
                                            <tr>
                                                <td style="padding: 6px 0; font-size: 13px; color: #64748b;">Other Fees</td>
                                                <td align="right" style="padding: 6px 0; font-size: 13px; color: #334155; font-weight: 500;">${{ $otherFees }}</td>
                                            </tr>
                                            @endif
                                            @if(floatval($discount) > 0)
                                            <tr>
                                                <td style="padding: 6px 0; font-size: 13px; color: #10b981; font-weight: 500;">Discount</td>
                                                <td align="right" style="padding: 6px 0; font-size: 13px; color: #10b981; font-weight: 600;">-${{ $discount }}</td>
                                            </tr>
                                            @endif
                                            @if(floatval($processingFee) > 0)
                                            <tr>
                                                <td style="padding: 6px 0; font-size: 13px; color: #64748b;">Processing Fee</td>
                                                <td align="right" style="padding: 6px 0; font-size: 13px; color: #334155; font-weight: 500;">${{ $processingFee }}</td>
                                            </tr>
                                            @endif
                                            <tr style="border-top: 1px solid #e2e8f0;">
                                                <td style="padding: 12px 0 0 0; font-size: 15px; color: #1e293b; font-weight: 700;">Total Paid</td>
                                                <td align="right" style="padding: 12px 0 0 0; font-size: 16px; color: #4f46e5; font-weight: 800;">${{ $totalPaid }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer / Thank you -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 30px 40px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0 0 10px 0; font-size: 14px; color: #475569; font-weight: 600; font-style: italic; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Thank you for your business!</p>
                            <p style="margin: 0; font-size: 12px; color: #94a3b8; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">If you have any questions about this receipt, please contact support.</p>
                            <p style="margin: 15px 0 0 0; font-size: 12px; color: #94a3b8; font-weight: 500; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Encore Custom &copy; 2026</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>