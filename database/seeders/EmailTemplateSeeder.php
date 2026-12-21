<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Seed email templates for Encorecustom_ecomerce notifications.
     */
    public function run(): void
    {
        $templates = [
            [
                'key'           => 'key_email_inventory_order_sent_from_cloud',
                'name'          => 'Inventory Order Sent from Encore Cloud',
                'function_name' => 'inventoryOrderSent',
                'controller'    => 'NotificationApiController',
                'subject'       => 'New Inventory Order #{{ $orderNo }} Sent to Inventory',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Inventory Order Sent to Inventory</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="max-width:600px; background-color:#ffffff; border-radius:10px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background-color:#0f172a; padding:22px 28px; color:#ffffff;">
                            <h2 style="margin:0; font-size:18px; font-weight:700;">New Inventory Order Pending Review</h2>
                            <p style="margin:6px 0 0; font-size:13px; color:#cbd5e1;">Sent from Encore Cloud to Inventory</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 28px; font-size:14px; line-height:1.6;">
                            <p style="margin-top:0;">Hello,</p>
                            <p>An inventory order has been sent from <strong>Encore Cloud</strong> and is ready for review in the Inventory system.</p>
                            <table border="0" cellpadding="8" cellspacing="0" width="100%" style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; margin:18px 0; font-size:13.5px;">
                                <tr>
                                    <td width="40%" style="color:#64748b; font-weight:600;">Order Number</td>
                                    <td style="color:#0f172a; font-weight:700;">#{{ $orderNo }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">EC Order ID</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">#{{ $ecOrderId }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Organization</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $organizationName }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Inventory Type</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $inventoryType }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Items Count</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $itemsCount }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Sent By</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $sentBy }}</td>
                                </tr>
                            </table>
                            <p style="margin:22px 0;">
                                <a href="{{ $actionUrl }}" style="display:inline-block; background-color:#0d9488; color:#ffffff; text-decoration:none; font-weight:600; padding:11px 22px; border-radius:6px; font-size:13.5px;">Review &amp; Respond to Order</a>
                            </p>
                            <p style="margin-bottom:0; color:#64748b; font-size:12.5px;">Please log in to the Inventory system to accept or reject this order.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent when an inventory order is pushed from Encore Cloud to Encorecustom_ecomerce. Variables: $orderNo, $ecOrderId, $organizationName, $inventoryType, $itemsCount, $sentBy, $actionUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 1. POS Customer Order E-Bill Receipt
            [
                'key'           => 'key_email_pos_order_ebill',
                'name'          => 'POS Order E-Bill Receipt (Customer)',
                'function_name' => 'sendEBill',
                'controller'    => 'PosController',
                'subject'       => 'Encore Custom POS E-Bill Receipt - Order #{{ $orderNo }}',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS E-Bill Receipt</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="640" style="max-width:640px; background-color:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#111518; padding:28px 32px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0 0 6px 0; font-size:24px; font-weight:800; letter-spacing:0.5px;">ENCORE CUSTOM</h1>
                            <p style="color:#cbd5e1; margin:0; font-size:14px;">POS E-Bill Receipt &mdash; Order #{{ $orderNo }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 32px; background-color:#f1f5f9; border-bottom:1px solid #e2e8f0;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size:13px;">
                                <tr>
                                    <td style="color:#64748b;">Date: <strong style="color:#0f172a;">{{ $date }}</strong></td>
                                    <td align="right" style="color:#64748b;">Payment: <strong style="color:#0f172a;">{{ $paymentMethod }} @if(!empty($cardDetails))({{ $cardDetails }})@endif</strong></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 32px;">
                            <h3 style="margin:0 0 12px 0; font-size:12px; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Order Items</h3>
                            <table border="0" cellpadding="8" cellspacing="0" width="100%" style="border-collapse:collapse; font-size:13.5px;">
                                <thead>
                                    <tr style="border-bottom:2px solid #e2e8f0;">
                                        <th align="left" style="color:#64748b; font-size:12px;">Product</th>
                                        <th align="center" style="color:#64748b; font-size:12px;">Size / Color</th>
                                        <th align="right" style="color:#64748b; font-size:12px;">Qty</th>
                                        <th align="right" style="color:#64748b; font-size:12px;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orderItems as $item)
                                        <tr style="border-bottom:1px solid #f1f5f9;">
                                            <td style="color:#1e293b; font-weight:600;">
                                                {{ $item->subProduct->product_name ?? $item->subProductDetail->product_name ?? 'Product' }}
                                                @if(($item->item_type ?? 'original') === 'exchange')
                                                    <span style="font-size:11px; color:#1d4ed8;">(Exchange)</span>
                                                @endif
                                                @if((int) ($item->returned_quantity ?? 0) > 0)
                                                    <span style="font-size:11px; color:#b91c1c;">({{ $item->returned_quantity }} Returned)</span>
                                                @endif
                                            </td>
                                            <td align="center" style="color:#64748b; font-size:12px;">
                                                {{ $item->sizeDetail->size_name ?? '-' }} / {{ $item->colorDetail->pantone_code ?? '-' }}
                                            </td>
                                            <td align="right" style="color:#475569;">{{ $item->quantity }}</td>
                                            <td align="right" style="color:#0f172a; font-weight:600;">${{ number_format((float) $item->quantity * (float) $item->unit_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <table border="0" cellpadding="5" cellspacing="0" width="100%" style="margin-top:20px; font-size:13.5px;">
                                <tr>
                                    <td style="color:#64748b;">Subtotal</td>
                                    <td align="right" style="color:#0f172a;">${{ $subTotal }}</td>
                                </tr>
                                @if(floatval(str_replace(',', '', $discount)) > 0)
                                <tr>
                                    <td style="color:#15803d;">Discount</td>
                                    <td align="right" style="color:#15803d;">-${{ $discount }}</td>
                                </tr>
                                @endif
                                @if(floatval(str_replace(',', '', $tax)) > 0)
                                <tr>
                                    <td style="color:#64748b;">Sales Tax ({{ $taxRate }}%)</td>
                                    <td align="right" style="color:#0f172a;">+${{ $tax }}</td>
                                </tr>
                                @endif
                                @if(floatval(str_replace(',', '', $otherFees)) > 0)
                                <tr>
                                    <td style="color:#64748b;">Other Charges</td>
                                    <td align="right" style="color:#0f172a;">+${{ $otherFees }}</td>
                                </tr>
                                @endif
                                @if(floatval(str_replace(',', '', $processingFee)) > 0)
                                <tr>
                                    <td style="color:#64748b;">Card Processing Fee</td>
                                    <td align="right" style="color:#0f172a;">+${{ $processingFee }}</td>
                                </tr>
                                @endif

                                @if(!empty($hasReturns))
                                <tr>
                                    <td style="color:#475569; border-top:1px solid #e2e8f0; padding-top:8px;">Original Sale Total</td>
                                    <td align="right" style="color:#0f172a; border-top:1px solid #e2e8f0; padding-top:8px;"><strong>${{ $amountToPay }}</strong></td>
                                </tr>
                                @if(floatval(str_replace(',', '', $returnedTotal)) > 0)
                                <tr>
                                    <td style="color:#b91c1c;">Returned Items Credit</td>
                                    <td align="right" style="color:#b91c1c;">-${{ $returnedTotal }}</td>
                                </tr>
                                @endif
                                @if(floatval(str_replace(',', '', $exchangeTotal)) > 0)
                                <tr>
                                    <td style="color:#1d4ed8;">Exchange Items Added</td>
                                    <td align="right" style="color:#1d4ed8;">+${{ $exchangeTotal }}</td>
                                </tr>
                                @endif
                                @if(floatval(str_replace(',', '', $refundedAmount)) > 0)
                                <tr>
                                    <td style="color:#b91c1c;">Refunded to Customer</td>
                                    <td align="right" style="color:#b91c1c;">${{ $refundedAmount }}</td>
                                </tr>
                                @endif
                                @if(floatval(str_replace(',', '', $additionalPaidAmount)) > 0)
                                <tr>
                                    <td style="color:#15803d;">Additional Balance Paid</td>
                                    <td align="right" style="color:#15803d;">+${{ $additionalPaidAmount }}</td>
                                </tr>
                                @endif
                                @endif

                                <tr>
                                    <td style="font-size:16px; font-weight:700; color:#0f172a; border-top:2px solid #0f172a; padding-top:10px;">
                                        {{ !empty($hasReturns) ? 'Net Order Total' : 'Total' }}
                                    </td>
                                    <td align="right" style="font-size:18px; font-weight:800; color:#0f172a; border-top:2px solid #0f172a; padding-top:10px;">
                                        ${{ !empty($hasReturns) ? $netInvoiceTotal : $amountToPay }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8fafc; padding:18px 32px; text-align:center; border-top:1px solid #e2e8f0; font-size:12px; color:#64748b;">
                            Thank you for shopping with Encore Custom!
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent to customer when cashier clicks E-Bill on POS checkout or POS Orders. Variables: $orderNo, $date, $paymentMethod, $orderItems, $subTotal, $discount, $taxRate, $tax, $otherFees, $processingFee, $amountToPay, $hasReturns, $returnedTotal, $exchangeTotal, $refundedAmount, $additionalPaidAmount, $netInvoiceTotal',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 2. POS New Order Staff / Management Notification
            [
                'key'           => 'key_email_pos_order_placed',
                'name'          => 'POS New Order Notification (Staff)',
                'function_name' => 'placePosOrder',
                'controller'    => 'PosController',
                'subject'       => 'New POS Sale Completed - Order #{{ $orderNo }} (${{ $amountToPay }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New POS Order Completed</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="max-width:600px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#111518; padding:22px 28px; color:#ffffff;">
                            <h2 style="margin:0; font-size:18px; font-weight:700;">New POS Sale Completed</h2>
                            <p style="margin:4px 0 0; font-size:13px; color:#cbd5e1;">Order #{{ $orderNo }} &bull; {{ $date }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px; font-size:14px; line-height:1.6;">
                            <table border="0" cellpadding="7" cellspacing="0" width="100%" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; font-size:13px;">
                                <tr>
                                    <td width="42%" style="color:#64748b; font-weight:600;">Order Number</td>
                                    <td style="color:#0f172a; font-weight:700;">#{{ $orderNo }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Cashier</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $cashierName }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Payment Method</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $paymentMethod }} @if(!empty($cardDetails))({{ $cardDetails }})@endif</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Items Sold</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $itemsCount }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Subtotal / Discount / Tax</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">${{ $subTotal }} / -${{ $discount }} / +${{ $tax }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Invoice Total</td>
                                    <td style="color:#15803d; font-weight:800; font-size:15px; border-top:1px solid #e2e8f0;">${{ $amountToPay }}</td>
                                </tr>
                            </table>
                            <p style="margin:20px 0 0;">
                                <a href="{{ $actionUrl }}" style="display:inline-block; background:#111518; color:#ffffff; text-decoration:none; padding:10px 18px; border-radius:6px; font-size:13px; font-weight:600;">View POS Orders</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Internal notification sent when a POS sale is completed. Variables: $orderNo, $date, $cashierName, $paymentMethod, $itemsCount, $subTotal, $discount, $tax, $amountToPay, $actionUrl',
                'is_active'     => 1,
                'is_custom_to'  => 0,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 3. POS Return & Exchange Customer E-Bill Receipt
            [
                'key'           => 'key_email_pos_return_ebill',
                'name'          => 'POS Return & Exchange Receipt (Customer E-Bill)',
                'function_name' => 'sendEBill',
                'controller'    => 'PosOrderReturnController',
                'subject'       => 'Encore Custom POS {{ $returnTypeLabel }} Receipt - {{ $returnNo }} (Order #{{ $orderNo }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS Return &amp; Exchange Receipt</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="640" style="max-width:640px; background-color:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#111518; padding:26px 32px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0 0 6px 0; font-size:22px; font-weight:800;">ENCORE CUSTOM</h1>
                            <p style="color:#cbd5e1; margin:0; font-size:14px;">POS {{ $returnTypeLabel }} Receipt &mdash; {{ $returnNo }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 32px; background-color:#f1f5f9; border-bottom:1px solid #e2e8f0; font-size:13px;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="color:#64748b;">Original Order: <strong style="color:#0f172a;">#{{ $orderNo }}</strong></td>
                                    <td align="right" style="color:#64748b;">Date: <strong style="color:#0f172a;">{{ $returnDate }}</strong></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 32px;">
                            <h3 style="margin:0 0 10px 0; font-size:12px; color:#b91c1c; text-transform:uppercase;">Returned Items</h3>
                            <table border="0" cellpadding="7" cellspacing="0" width="100%" style="border-collapse:collapse; font-size:13px; margin-bottom:18px;">
                                @foreach($returnItems as $item)
                                    <tr style="border-bottom:1px solid #f1f5f9;">
                                        <td>
                                            <strong>{{ $item->subProduct->product_name ?? 'Item' }}</strong><br>
                                            <span style="font-size:11.5px; color:#64748b;">Qty: {{ $item->quantity }} &times; ${{ number_format((float) $item->unit_price, 2) }} @if($item->sizeDetail) &bull; {{ $item->sizeDetail->size_name }} @endif</span>
                                        </td>
                                        <td align="right" style="color:#b91c1c; font-weight:700;">-${{ number_format((float) $item->refund_line_total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </table>

                            @if(count($exchangeItems) > 0)
                                <h3 style="margin:0 0 10px 0; font-size:12px; color:#1d4ed8; text-transform:uppercase;">Newly Purchased / Exchange Items</h3>
                                <table border="0" cellpadding="7" cellspacing="0" width="100%" style="border-collapse:collapse; font-size:13px; margin-bottom:18px;">
                                    @foreach($exchangeItems as $exItem)
                                        <tr style="border-bottom:1px solid #f1f5f9;">
                                            <td>
                                                <strong>{{ $exItem->subProduct->product_name ?? 'Item' }}</strong><br>
                                                <span style="font-size:11.5px; color:#64748b;">Qty: {{ $exItem->quantity }} &times; ${{ number_format((float) $exItem->unit_price, 2) }} @if($exItem->sizeDetail) &bull; {{ $exItem->sizeDetail->size_name }} @endif</span>
                                            </td>
                                            <td align="right" style="color:#1d4ed8; font-weight:700;">+${{ number_format((float) $exItem->total_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            @endif

                            <table border="0" cellpadding="5" cellspacing="0" width="100%" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:10px; font-size:13px;">
                                <tr>
                                    <td style="color:#64748b;">Returned Items Subtotal</td>
                                    <td align="right">${{ $returnedSubTotal }}</td>
                                </tr>
                                @if(floatval(str_replace(',', '', $returnedDiscount)) > 0)
                                <tr>
                                    <td style="color:#64748b;">Pro-rated Discount Reversed</td>
                                    <td align="right">-${{ $returnedDiscount }}</td>
                                </tr>
                                @endif
                                @if(floatval(str_replace(',', '', $returnedTax)) > 0)
                                <tr>
                                    <td style="color:#64748b;">Sales Tax Refunded ({{ $salesTaxRate }}%)</td>
                                    <td align="right">+${{ $returnedTax }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Total Return Credit</strong></td>
                                    <td align="right"><strong>${{ $returnCreditTotal }}</strong></td>
                                </tr>

                                @if(floatval(str_replace(',', '', $exchangeTotal)) > 0)
                                <tr>
                                    <td style="color:#64748b; padding-top:8px;">New Items Subtotal</td>
                                    <td align="right" style="padding-top:8px;">${{ $exchangeSubTotal }}</td>
                                </tr>
                                @if(floatval(str_replace(',', '', $exchangeTax)) > 0)
                                <tr>
                                    <td style="color:#64748b;">New Items Sales Tax ({{ $salesTaxRate }}%)</td>
                                    <td align="right">+${{ $exchangeTax }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>New Items Total</strong></td>
                                    <td align="right"><strong>${{ $exchangeTotal }}</strong></td>
                                </tr>
                                @endif

                                @if(abs((float) $netTaxAmount) >= 0.01)
                                <tr>
                                    <td style="color:#92400e;">{{ (float) $netTaxAmount < 0 ? 'Net Sales Tax Paid Back' : 'Net Sales Tax Collected' }}</td>
                                    <td align="right" style="color:#92400e; font-weight:700;">{{ (float) $netTaxAmount < 0 ? '-' : '+' }}${{ $netTaxFormatted }}</td>
                                </tr>
                                @endif

                                @if(floatval(str_replace(',', '', $refundedAmount)) > 0)
                                <tr>
                                    <td style="font-size:15px; font-weight:700; color:#b91c1c; border-top:1px solid #cbd5e1; padding-top:8px;">Refunded ({{ $settlementMethod }})</td>
                                    <td align="right" style="font-size:16px; font-weight:800; color:#b91c1c; border-top:1px solid #cbd5e1; padding-top:8px;">${{ $refundedAmount }}</td>
                                </tr>
                                @elseif(floatval(str_replace(',', '', $additionalPaidAmount)) > 0)
                                <tr>
                                    <td style="font-size:15px; font-weight:700; color:#15803d; border-top:1px solid #cbd5e1; padding-top:8px;">Balance Paid ({{ $settlementMethod }})</td>
                                    <td align="right" style="font-size:16px; font-weight:800; color:#15803d; border-top:1px solid #cbd5e1; padding-top:8px;">${{ $totalAdditionalWithFee }}</td>
                                </tr>
                                @else
                                <tr>
                                    <td style="font-size:15px; font-weight:700; border-top:1px solid #cbd5e1; padding-top:8px;">Even Exchange Balance</td>
                                    <td align="right" style="font-size:16px; font-weight:800; border-top:1px solid #cbd5e1; padding-top:8px;">$0.00</td>
                                </tr>
                                @endif
                            </table>

                            <p style="margin:14px 0 0; font-size:12.5px; color:#64748b;">
                                Original Order #{{ $orderNo }} Sale Total: <strong>${{ $originalOrderTotal }}</strong> &bull;
                                Updated Net Order Total: <strong>${{ $netOrderTotal }}</strong>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8fafc; padding:16px 32px; text-align:center; border-top:1px solid #e2e8f0; font-size:12px; color:#64748b;">
                            Thank you for shopping with Encore Custom!
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent to customer when cashier sends a POS Return/Exchange E-Bill receipt. Variables: $returnNo, $orderNo, $returnTypeLabel, $returnDate, $returnItems, $exchangeItems, $returnedSubTotal, $returnedDiscount, $returnedTax, $returnCreditTotal, $exchangeSubTotal, $exchangeTax, $exchangeTotal, $netTaxAmount, $netTaxFormatted, $refundedAmount, $additionalPaidAmount, $totalAdditionalWithFee, $settlementMethod, $originalOrderTotal, $netOrderTotal',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 4. POS Return & Exchange Processed (Staff / Management Alert)
            [
                'key'           => 'key_email_pos_return_processed',
                'name'          => 'POS Return & Exchange Processed (Staff Alert)',
                'function_name' => 'store',
                'controller'    => 'PosOrderReturnController',
                'subject'       => 'POS {{ $returnTypeLabel }} Processed - {{ $returnNo }} (Order #{{ $orderNo }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS Return Processed</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="max-width:600px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#b34646; padding:22px 28px; color:#ffffff;">
                            <h2 style="margin:0; font-size:18px; font-weight:700;">POS {{ $returnTypeLabel }} Processed</h2>
                            <p style="margin:4px 0 0; font-size:13px; color:#fee2e2;">{{ $returnNo }} &bull; Order #{{ $orderNo }} &bull; {{ $returnDate }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px; font-size:13.5px; line-height:1.6;">
                            <table border="0" cellpadding="7" cellspacing="0" width="100%" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px;">
                                <tr>
                                    <td width="44%" style="color:#64748b; font-weight:600;">Processed By</td>
                                    <td style="color:#0f172a; font-weight:700;">{{ $processedBy }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Return Credit (incl. Tax)</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">${{ $returnCreditTotal }} (Tax: ${{ $returnedTax }})</td>
                                </tr>
                                @if(floatval(str_replace(',', '', $exchangeTotal)) > 0)
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Exchange Items Total</td>
                                    <td style="color:#1d4ed8; font-weight:700; border-top:1px solid #e2e8f0;">${{ $exchangeTotal }} (Tax: ${{ $exchangeTax }})</td>
                                </tr>
                                @endif
                                @if(abs((float) $netTaxAmount) >= 0.01)
                                <tr>
                                    <td style="color:#92400e; font-weight:600; border-top:1px solid #e2e8f0;">Sales Tax Adjustment</td>
                                    <td style="color:#92400e; font-weight:700; border-top:1px solid #e2e8f0;">{{ (float) $netTaxAmount < 0 ? 'Paid Back -' : 'Collected +' }}${{ $netTaxFormatted }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Settlement ({{ $settlementMethod }})</td>
                                    <td style="font-weight:800; border-top:1px solid #e2e8f0;">
                                        @if(floatval(str_replace(',', '', $refundedAmount)) > 0)
                                            <span style="color:#b91c1c;">Refunded ${{ $refundedAmount }}</span>
                                        @elseif(floatval(str_replace(',', '', $additionalPaidAmount)) > 0)
                                            <span style="color:#15803d;">Collected ${{ $totalAdditionalWithFee }}</span>
                                        @else
                                            <span>Even Exchange ($0.00)</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Order Total (Original &rarr; Net)</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">${{ $originalOrderTotal }} &rarr; <strong>${{ $netOrderTotal }}</strong></td>
                                </tr>
                                @if(!empty($returnNotes))
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Notes</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $returnNotes }}</td>
                                </tr>
                                @endif
                            </table>

                            <p style="margin:20px 0 0;">
                                <a href="{{ $receiptUrl }}" style="display:inline-block; background:#111518; color:#ffffff; text-decoration:none; padding:10px 18px; border-radius:6px; font-size:13px; font-weight:600;">View Return Receipt</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent automatically to POS management/staff when a POS Return or Exchange is completed. Variables: $returnNo, $orderNo, $returnTypeLabel, $returnDate, $processedBy, $returnCreditTotal, $returnedTax, $exchangeTotal, $exchangeTax, $netTaxAmount, $netTaxFormatted, $refundedAmount, $additionalPaidAmount, $totalAdditionalWithFee, $settlementMethod, $originalOrderTotal, $netOrderTotal, $returnNotes, $receiptUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 5. POS Daily Balance Opened
            [
                'key'           => 'key_email_pos_daily_balance_opened',
                'name'          => 'POS Shop Opened (Daily Balance)',
                'function_name' => 'open',
                'controller'    => 'PosDailyBalanceController',
                'subject'       => 'POS Shop Opened - {{ $businessDate }} (Opening Cash: ${{ $openingBalance }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS Shop Opened</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="580" style="max-width:580px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#198754; padding:22px 28px; color:#ffffff;">
                            <h2 style="margin:0; font-size:18px; font-weight:700;">POS Shop Day Opened</h2>
                            <p style="margin:4px 0 0; font-size:13px; color:#dcfce7;">Business Date: {{ $businessDate }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px; font-size:13.5px;">
                            <table border="0" cellpadding="7" cellspacing="0" width="100%" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px;">
                                <tr>
                                    <td width="45%" style="color:#64748b; font-weight:600;">Opening Cash Balance</td>
                                    <td style="color:#15803d; font-weight:800; font-size:15px;">${{ $openingBalance }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Opened By</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $openedBy }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Authorized By</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $openedAuthorizedBy }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Opened At</td>
                                    <td style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $openedAt }}</td>
                                </tr>
                            </table>
                            <p style="margin:18px 0 0;">
                                <a href="{{ $dailyBalanceUrl }}" style="display:inline-block; background:#111518; color:#ffffff; text-decoration:none; padding:10px 18px; border-radius:6px; font-size:13px; font-weight:600;">View Daily Balance History</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent when the POS shop daily balance is opened. Variables: $businessDate, $openingBalance, $openedBy, $openedAuthorizedBy, $openedAt, $dailyBalanceUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 6. POS Daily Balance Closed (End-of-Day Cash Drawer Summary)
            [
                'key'           => 'key_email_pos_daily_balance_closed',
                'name'          => 'POS Shop Closed - End of Day Report (Daily Balance)',
                'function_name' => 'close',
                'controller'    => 'PosDailyBalanceController',
                'subject'       => 'POS End-of-Day Close Report - {{ $businessDate }} ({{ $varianceStatus }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS End of Day Close Report</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="max-width:600px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#111518; padding:22px 28px; color:#ffffff;">
                            <h2 style="margin:0; font-size:18px; font-weight:700;">POS End-of-Day Closing Report</h2>
                            <p style="margin:4px 0 0; font-size:13px; color:#cbd5e1;">Business Date: {{ $businessDate }} &bull; Closed At: {{ $closedAt }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 28px; font-size:13.5px;">
                            <table border="0" cellpadding="7" cellspacing="0" width="100%" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px;">
                                <tr>
                                    <td width="48%" style="color:#64748b; font-weight:600;">Opening Cash Balance</td>
                                    <td align="right" style="color:#0f172a; font-weight:600;">${{ $openingBalance }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Cash Sales</td>
                                    <td align="right" style="color:#15803d; font-weight:600; border-top:1px solid #e2e8f0;">+${{ $cashSales }}</td>
                                </tr>
                                @if(floatval(str_replace(',', '', $cashExchangeIn)) > 0)
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Cash Exchange Balance In</td>
                                    <td align="right" style="color:#15803d; font-weight:600; border-top:1px solid #e2e8f0;">+${{ $cashExchangeIn }}</td>
                                </tr>
                                @endif
                                @if(floatval(str_replace(',', '', $cashRefunds)) > 0)
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Cash Refunds Paid Out</td>
                                    <td align="right" style="color:#b91c1c; font-weight:600; border-top:1px solid #e2e8f0;">-${{ $cashRefunds }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="color:#0f172a; font-weight:700; border-top:1px solid #cbd5e1;">Expected Cash in Drawer</td>
                                    <td align="right" style="color:#0f172a; font-weight:700; border-top:1px solid #cbd5e1;">${{ $expectedBalance }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#0f172a; font-weight:700; border-top:1px solid #e2e8f0;">Actual Closing Cash</td>
                                    <td align="right" style="color:#0f172a; font-weight:800; font-size:15px; border-top:1px solid #e2e8f0;">${{ $closingBalance }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#0f172a; font-weight:700; border-top:1px solid #e2e8f0;">Drawer Variance</td>
                                    <td align="right" style="font-weight:800; border-top:1px solid #e2e8f0; color:{{ ($variance ?? 0) < -0.005 ? '#b91c1c' : (($variance ?? 0) > 0.005 ? '#1d4ed8' : '#15803d') }};">{{ $varianceStatus }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Card Sales (Reference)</td>
                                    <td align="right" style="color:#0f172a; border-top:1px solid #e2e8f0;">${{ $cardSales ?? '0.00' }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Closed By / Authorized By</td>
                                    <td align="right" style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $closedBy }} / {{ $closedAuthorizedBy }}</td>
                                </tr>
                                @if(!empty($closingNotes))
                                <tr>
                                    <td style="color:#64748b; font-weight:600; border-top:1px solid #e2e8f0;">Closing Notes</td>
                                    <td align="right" style="color:#0f172a; border-top:1px solid #e2e8f0;">{{ $closingNotes }}</td>
                                </tr>
                                @endif
                            </table>
                            <p style="margin:18px 0 0;">
                                <a href="{{ $dailyBalanceUrl }}" style="display:inline-block; background:#111518; color:#ffffff; text-decoration:none; padding:10px 18px; border-radius:6px; font-size:13px; font-weight:600;">View Daily Balance History</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'End-of-day report sent when the POS shop daily balance is closed. Variables: $businessDate, $openingBalance, $cashSales, $cashExchangeIn, $cashRefunds, $expectedBalance, $closingBalance, $variance, $varianceStatus, $cardSales, $closedBy, $closedAuthorizedBy, $closedAt, $closingNotes, $dailyBalanceUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 7. POS Customer Welcome Email
            [
                'key'           => 'key_email_pos_customer_welcome',
                'name'          => 'POS Customer Welcome Email',
                'function_name' => 'createPosCustomers',
                'controller'    => 'PosController',
                'subject'       => 'Welcome to Encore Custom, {{ $customerName }}!',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to Encore Custom</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="580" style="max-width:580px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#111518; padding:26px 28px; text-align:center; color:#ffffff;">
                            <h1 style="margin:0; font-size:22px; font-weight:800;">ENCORE CUSTOM</h1>
                            <p style="margin:6px 0 0; font-size:13px; color:#cbd5e1;">Welcome to our store!</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 28px; font-size:14px; line-height:1.6;">
                            <p style="margin-top:0;">Hi <strong>{{ $customerName }}</strong>,</p>
                            <p>Thank you for registering with <strong>Encore Custom</strong> in-store! Your customer profile has been created so you can receive digital E-Bills and faster checkout on your visits.</p>
                            <p style="margin-bottom:0; color:#64748b; font-size:12.5px;">Registered Email: {{ $customerEmail }} @if(!empty($customerMobile))&bull; Mobile: {{ $customerMobile }}@endif</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent when a new customer is registered in POS. Variables: $customerName, $customerEmail, $customerMobile',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 8. Online RMA Request Received (Customer Confirmation + Admin Alert)
            [
                'key'           => 'key_email_online_rma_requested',
                'name'          => 'Online Return Request Received (RMA)',
                'function_name' => 'store',
                'controller'    => 'OrderReturnApiController',
                'subject'       => 'Return Request Received - {{ $returnNo }} (Order #{{ $orderNo }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Return Request Received</title></head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="640" style="max-width:640px; background:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#111518; padding:24px 32px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0 0 6px; font-size:22px; font-weight:800;">ENCORE CUSTOM</h1>
                            <p style="color:#cbd5e1; margin:0; font-size:14px;">Return Request Confirmation &mdash; {{ $returnNo }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 32px; font-size:14px; line-height:1.6;">
                            <p style="margin-top:0;">Hi <strong>{{ $customerName }}</strong>,</p>
                            <p>We have received your return request <strong>{{ $returnNo }}</strong> for Order <strong>#{{ $orderNo }}</strong>. Our team is reviewing your request and will notify you once it is approved.</p>

                            <h3 style="margin:18px 0 8px; font-size:12px; color:#64748b; text-transform:uppercase;">Requested Return Items</h3>
                            <table border="0" cellpadding="7" cellspacing="0" width="100%" style="border-collapse:collapse; font-size:13px; margin-bottom:16px;">
                                @foreach($returnItems as $item)
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td>
                                        <strong>{{ $item->subProduct->product_name ?? 'Item' }}</strong><br>
                                        <span style="font-size:11.5px; color:#64748b;">Qty: {{ $item->quantity }} &times; ${{ number_format((float) $item->unit_price, 2) }} @if($item->sizeDetail) &bull; {{ $item->sizeDetail->size_name }} @endif</span>
                                    </td>
                                    <td align="right" style="font-weight:700;">${{ number_format((float) $item->refund_line_total, 2) }}</td>
                                </tr>
                                @endforeach
                            </table>

                            <table border="0" cellpadding="5" cellspacing="0" width="100%" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:10px; font-size:13px;">
                                <tr><td style="color:#64748b;">Returned Items Subtotal</td><td align="right">${{ $returnedSubTotal }}</td></tr>
                                @if(floatval(str_replace(',', '', $returnedDiscount)) > 0)
                                <tr><td style="color:#64748b;">Pro-rated Discount Reversed</td><td align="right">-${{ $returnedDiscount }}</td></tr>
                                @endif
                                @if(floatval(str_replace(',', '', $returnedTax)) > 0)
                                <tr><td style="color:#64748b;">Estimated Sales Tax Refund ({{ $salesTaxRate }}%)</td><td align="right">+${{ $returnedTax }}</td></tr>
                                @endif
                                <tr><td><strong>Estimated Total Refund</strong></td><td align="right"><strong>${{ $returnCreditTotal }}</strong></td></tr>
                            </table>

                            @if(!empty($customerNotes))
                            <p style="margin-top:16px; font-size:12.5px; color:#64748b;"><strong>Your Notes:</strong> {{ $customerNotes }}</p>
                            @endif

                            <p style="margin-bottom:0; color:#64748b; font-size:12.5px;">Status: <strong>{{ $rmaStatus }}</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent when an online return RMA request is submitted. Variables: $returnNo, $orderNo, $customerName, $returnItems, $returnedSubTotal, $returnedTax, $returnCreditTotal, $rmaStatus, $customerNotes',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 1,
                'is_custom_bcc' => 0,
            ],

            // 9. Online RMA Approved
            [
                'key'           => 'key_email_online_rma_approved',
                'name'          => 'Online Return Request Approved (RMA)',
                'function_name' => 'approve',
                'controller'    => 'AdminOrderReturnController',
                'subject'       => 'Your Return Request {{ $returnNo }} Has Been Approved (Order #{{ $orderNo }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Return Request Approved</title></head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="640" style="max-width:640px; background:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#0f766e; padding:24px 32px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0 0 6px; font-size:22px; font-weight:800;">RETURN APPROVED</h1>
                            <p style="color:#ccfbf1; margin:0; font-size:14px;">{{ $returnNo }} &bull; Order #{{ $orderNo }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 32px; font-size:14px; line-height:1.6;">
                            <p style="margin-top:0;">Hi <strong>{{ $customerName }}</strong>,</p>
                            <p>Good news! Your return request <strong>{{ $returnNo }}</strong> for Order <strong>#{{ $orderNo }}</strong> has been approved.</p>
                            <p>Our team is preparing your prepaid USPS return shipping label and will email it to you shortly with return packing instructions.</p>
                            <p style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px 16px; font-size:13px;">
                                <strong>Estimated Refund (incl. proportional sales tax):</strong> ${{ $returnCreditTotal }}
                            </p>
                            @if(!empty($adminNotes))
                            <p style="font-size:13px; color:#475569;"><strong>Note from Encore Custom:</strong> {{ $adminNotes }}</p>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent to customer when an online RMA is approved. Variables: $returnNo, $orderNo, $customerName, $returnCreditTotal, $adminNotes',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 10. Online RMA Rejected
            [
                'key'           => 'key_email_online_rma_rejected',
                'name'          => 'Online Return Request Declined (RMA)',
                'function_name' => 'reject',
                'controller'    => 'AdminOrderReturnController',
                'subject'       => 'Update on Your Return Request {{ $returnNo }} (Order #{{ $orderNo }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Return Request Update</title></head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="640" style="max-width:640px; background:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#991b1b; padding:24px 32px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0 0 6px; font-size:22px; font-weight:800;">RETURN REQUEST UPDATE</h1>
                            <p style="color:#fee2e2; margin:0; font-size:14px;">{{ $returnNo }} &bull; Order #{{ $orderNo }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 32px; font-size:14px; line-height:1.6;">
                            <p style="margin-top:0;">Hi <strong>{{ $customerName }}</strong>,</p>
                            <p>Unfortunately, we are unable to approve your return request <strong>{{ $returnNo }}</strong> for Order <strong>#{{ $orderNo }}</strong>.</p>
                            <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:14px 16px; color:#991b1b; font-size:13.5px; margin:16px 0;">
                                <strong>Reason:</strong> {{ $rejectionReason }}
                            </div>
                            <p style="margin-bottom:0; color:#64748b; font-size:13px;">If you have any questions, please reply to this email or contact Encore Custom Support at info@encorecustom.com.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent to customer when an online RMA is rejected. Variables: $returnNo, $orderNo, $customerName, $rejectionReason',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 11. Online Return Shipping Label Ready
            [
                'key'           => 'key_email_online_return_label_sent',
                'name'          => 'Online Return Shipping Label Ready (USPS)',
                'function_name' => 'createReturnLabel',
                'controller'    => 'AdminOrderReturnController',
                'subject'       => 'Your Prepaid USPS Return Shipping Label - {{ $returnNo }} (Order #{{ $orderNo }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>USPS Return Shipping Label</title></head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="640" style="max-width:640px; background:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#1d4ed8; padding:24px 32px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0 0 6px; font-size:22px; font-weight:800;">RETURN SHIPPING LABEL READY</h1>
                            <p style="color:#dbeafe; margin:0; font-size:14px;">{{ $returnNo }} &bull; Order #{{ $orderNo }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 32px; font-size:14px; line-height:1.6;">
                            <p style="margin-top:0;">Hi <strong>{{ $customerName }}</strong>,</p>
                            <p>Your <strong>{{ $carrier }}</strong> return shipping label for Return <strong>{{ $returnNo }}</strong> is ready!</p>

                            <table border="0" cellpadding="8" cellspacing="0" width="100%" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; font-size:13px; margin:16px 0;">
                                <tr>
                                    <td style="color:#64748b;">Carrier</td>
                                    <td align="right"><strong>{{ $carrier }}</strong></td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b;">Tracking Number</td>
                                    <td align="right"><strong>{{ $trackingNumber }}</strong></td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b;">Return Destination</td>
                                    <td align="right">Encore Custom Returns, 891 4th St., San Rafael, CA 94901</td>
                                </tr>
                            </table>

                            @if(!empty($returnLabelUrl))
                            <p style="text-align:center; margin:24px 0;">
                                <a href="{{ $returnLabelUrl }}" style="display:inline-block; background:#111518; color:#ffffff; text-decoration:none; font-weight:700; padding:13px 28px; border-radius:8px; font-size:14px;">Download Return Shipping Label (PDF)</a>
                            </p>
                            @endif

                            @if(!empty($trackingUrl))
                            <p style="text-align:center; margin:0 0 20px;">
                                <a href="{{ $trackingUrl }}" style="color:#1d4ed8; font-size:13px;">Track Return Shipment on USPS</a>
                            </p>
                            @endif

                            <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:8px; padding:14px 16px; font-size:12.5px; color:#78350f;">
                                <strong>Return Instructions:</strong>
                                <ol style="margin:6px 0 0; padding-left:18px;">
                                    <li>Pack the approved return item(s) securely and include your RMA number (<strong>{{ $returnNo }}</strong>) inside the package.</li>
                                    <li>Print and attach the 4x6 USPS return shipping label clearly on the outside of the box.</li>
                                    <li>Drop off the parcel at any USPS Post Office or blue collection box.</li>
                                </ol>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent to customer with prepaid USPS return shipping label PDF link and tracking number. Variables: $returnNo, $orderNo, $customerName, $carrier, $trackingNumber, $trackingUrl, $returnLabelUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 12. Online Refund Completed Receipt
            [
                'key'           => 'key_email_online_refund_completed',
                'name'          => 'Online Return Refund Completed Receipt',
                'function_name' => 'completeRefund',
                'controller'    => 'AdminOrderReturnController',
                'subject'       => 'Refund Processed - ${{ $refundedAmount }} for {{ $returnNo }} (Order #{{ $orderNo }})',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Refund Confirmation</title></head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color:#1e293b;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f8fafc; padding:32px 12px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="640" style="max-width:640px; background:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:#111518; padding:24px 32px; text-align:center;">
                            <h1 style="color:#ffffff; margin:0 0 6px; font-size:22px; font-weight:800;">REFUND PROCESSED</h1>
                            <p style="color:#cbd5e1; margin:0; font-size:14px;">{{ $returnNo }} &bull; Order #{{ $orderNo }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:26px 32px; font-size:14px; line-height:1.6;">
                            <p style="margin-top:0;">Hi <strong>{{ $customerName }}</strong>,</p>
                            <p>We have received and inspected your returned item(s) and issued your refund of <strong>${{ $refundedAmount }}</strong>.</p>

                            <h3 style="margin:18px 0 8px; font-size:12px; color:#b91c1c; text-transform:uppercase;">Returned &amp; Refunded Items</h3>
                            <table border="0" cellpadding="7" cellspacing="0" width="100%" style="border-collapse:collapse; font-size:13px; margin-bottom:16px;">
                                @foreach($returnItems as $item)
                                @php $effQty = $item->inspected_quantity ?? $item->quantity; @endphp
                                @if($effQty > 0)
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td>
                                        <strong>{{ $item->subProduct->product_name ?? 'Item' }}</strong><br>
                                        <span style="font-size:11.5px; color:#64748b;">Qty: {{ $effQty }} &times; ${{ number_format((float) $item->unit_price, 2) }} @if($item->sizeDetail) &bull; {{ $item->sizeDetail->size_name }} @endif</span>
                                    </td>
                                    <td align="right" style="color:#b91c1c; font-weight:700;">-${{ number_format((float) $item->refund_line_total, 2) }}</td>
                                </tr>
                                @endif
                                @endforeach
                            </table>

                            <table border="0" cellpadding="6" cellspacing="0" width="100%" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; font-size:13px;">
                                <tr><td style="color:#64748b;">Returned Items Subtotal</td><td align="right">${{ $returnedSubTotal }}</td></tr>
                                @if(floatval(str_replace(',', '', $returnedDiscount)) > 0)
                                <tr><td style="color:#64748b;">Pro-rated Discount Reversed</td><td align="right">-${{ $returnedDiscount }}</td></tr>
                                @endif
                                @if(floatval(str_replace(',', '', $returnedTax)) > 0)
                                <tr><td style="color:#64748b;">Sales Tax Refunded ({{ $salesTaxRate }}%)</td><td align="right">+${{ $returnedTax }}</td></tr>
                                @endif
                                <tr>
                                    <td style="font-size:15px; font-weight:700; color:#b91c1c; border-top:1px solid #cbd5e1; padding-top:8px;">Total Refunded ({{ $settlementMethod }})</td>
                                    <td align="right" style="font-size:16px; font-weight:800; color:#b91c1c; border-top:1px solid #cbd5e1; padding-top:8px;">${{ $refundedAmount }}</td>
                                </tr>
                                <tr><td style="color:#64748b; padding-top:8px;">Gateway Reference / Transaction ID</td><td align="right" style="padding-top:8px;">{{ $gatewayTransactionId }}</td></tr>
                                <tr><td style="color:#64748b;">Original Order Total</td><td align="right">${{ $originalOrderTotal }}</td></tr>
                                <tr><td style="color:#64748b;">Net Order Total After Return</td><td align="right"><strong>${{ $netOrderTotal }}</strong></td></tr>
                            </table>

                            <p style="margin-top:18px; margin-bottom:0; color:#64748b; font-size:12.5px;">Please allow 3&ndash;5 business days for card refunds to appear on your statement.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent to customer when an online refund is completed via Authorize.Net or manually. Variables: $returnNo, $orderNo, $customerName, $returnItems, $returnedSubTotal, $returnedTax, $refundedAmount, $settlementMethod, $gatewayTransactionId, $originalOrderTotal, $netOrderTotal',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // =========================================================================
            // INVENTORY & SHIPPING OPERATIONAL EMAILS
            // =========================================================================

            // 13. Shipping Label Created (matches key_shipping_label_created)
            [
                'key'           => 'key_email_shipping_label_created',
                'name'          => 'Shipping Label Created',
                'function_name' => 'store',
                'controller'    => 'ShippingLabelController',
                'subject'       => 'Shipping Label Created for Order #{{ $orderNo }}',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Label Created</title>
    <style>
        @media only screen and (max-width: 520px) {
            .email-container { width: 100% !important; max-width: 100% !important; }
            .mobile-pad { padding-left: 16px !important; padding-right: 16px !important; }
            .stack-column { display: block !important; width: 100% !important; box-sizing: border-box !important; }
            .stack-spacer { display: block !important; width: 100% !important; height: 8px !important; }
            .footer-links a { display: inline-block !important; margin: 2px 4px !important; }
        }
    </style>
</head>

<body style="margin:0; padding:0; background:#eef1f5; font-family:Arial, Helvetica, sans-serif; color:#374151;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef1f5; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellpadding="0" cellspacing="0" class="email-container"
                    style="width:100%; max-width:480px; background:#ffffff; border:1px solid #1f2937; border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#111827; padding:22px 20px; text-align:center;">
                            <img src="https://encr.co/argon/img/encore/logo.png"
                                alt="Encore Custom"
                                width="220"
                                style="display:block; margin:0 auto; max-width:220px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">
                        </td>
                    </tr>

                    <!-- Title / Greeting -->
                    <tr>
                        <td class="mobile-pad" style="padding:22px 20px 4px 20px;">
                            <h2 style="margin:0 0 12px 0; font-size:19px; color:#111827;">
                                Shipping Label Created
                            </h2>
                            <p style="margin:0 0 4px 0; font-size:13px; color:#374151;">
                                Hello <strong>Shipping Team</strong>,
                            </p>
                            <p style="margin:0; font-size:13px; color:#374151; line-height:1.5;">
                                A new <strong>{{ $carrier }}</strong> shipping label record has been created for Order <strong>#{{ $orderNo }}</strong> by <strong>{{ $createdBy }}</strong>.
                            </p>
                        </td>
                    </tr>

                    <!-- Order Highlight -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:12px 16px;">
                                        <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                            ORDER NUMBER
                                        </div>
                                        <div style="font-size:16px; font-weight:800; color:#111827; margin-top:2px;">
                                            #{{ $orderNo }}
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:0 16px 14px 16px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            style="font-size:12px;">
                                            <tr>
                                                <td width="50%" class="stack-column" style="background:#eef2f7; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#6b7280; font-weight:700;">
                                                        CARRIER
                                                    </div>
                                                    <div style="font-size:13px; color:#111827; font-weight:700; margin-top:3px;">
                                                        {{ $carrier }}
                                                    </div>
                                                </td>
                                                <td width="8" class="stack-spacer"></td>
                                                <td width="50%" class="stack-column" style="background:#eef2f7; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#6b7280; font-weight:700;">
                                                        CREATED BY
                                                    </div>
                                                    <div style="font-size:13px; color:#111827; font-weight:700; margin-top:3px;">
                                                        {{ $createdBy }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Shipment Details -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                SHIPMENT DETAILS
                            </div>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin-top:6px; background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Customer
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $customerName }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Service
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $service }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Estimated Rate
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $shippingRate }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280;">
                                        Created At
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700;">
                                        {{ $createdAt }}
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Action -->
                    <tr>
                        <td class="mobile-pad" style="padding:20px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700; margin-bottom:8px;">
                                NEXT STEPS
                            </div>

                            <p style="margin:0 0 14px; font-size:12px; color:#374151; line-height:1.5;">
                                Review the shipment record and proceed with label generation or fulfillment in the Shipping Labels module.
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background:#0d9488; border-radius:6px;">
                                        <a href="{{ $actionUrl }}"
                                            style="display:inline-block; padding:10px 16px; color:#ffffff; font-size:12px; font-weight:700; text-decoration:none; border-radius:6px;">
                                            VIEW SHIPPING LABELS &#8599;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:12px 0 0; font-size:11px; color:#6b7280; line-height:1.5;">
                                Please log in to the Inventory system to manage this shipment.
                            </p>
                        </td>
                    </tr>

                    <!-- Spacer -->
                    <tr>
                        <td style="background:#ffffff; height:20px; line-height:20px; font-size:0;">
                            &nbsp;
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#ECEBE5; padding:24px 20px 22px 20px;">
                            <div style="text-align:center;">
                                <img src="https://encr.co/argon/img/encore/logo_dark.png"
                                    alt="Encore Custom"
                                    width="180"
                                    style="display:block; margin:0 auto 10px auto; max-width:180px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">

                                <p style="font-size:11px; color:#6b7280; font-style:italic; margin:0 0 14px 0;">
                                    The quality of your apparel reflects the quality of your brand.
                                </p>

                                <div class="footer-links" style="font-size:11px; color:#374151; line-height:1.8;">
                                    Web:
                                    <a href="https://www.EncoreCustom.com"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">www.EncoreCustom.com</a>

                                    &nbsp; Facebook:
                                    <a href="https://www.facebook.com/encrcstm"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>

                                    &nbsp; Instagram:
                                    <a href="https://www.instagram.com/encrcstm/"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>
                                </div>
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent when a shipping label / shipment record is created for an order. Variables: $orderNo, $createdBy, $customerName, $carrier, $service, $shippingRate, $createdAt, $actionUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 14. Stock Adjustment Performed (matches key_stock_adjustment_created)
            [
                'key'           => 'key_email_stock_adjustment_created',
                'name'          => 'Stock Adjustment Performed',
                'function_name' => 'store',
                'controller'    => 'StockAdjustmentController',
                'subject'       => 'Stock Adjustment Completed ({{ $count }} Item(s))',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Adjustment Completed</title>
    <style>
        @media only screen and (max-width: 520px) {
            .email-container { width: 100% !important; max-width: 100% !important; }
            .mobile-pad { padding-left: 16px !important; padding-right: 16px !important; }
            .stack-column { display: block !important; width: 100% !important; box-sizing: border-box !important; }
            .stack-spacer { display: block !important; width: 100% !important; height: 8px !important; }
            .footer-links a { display: inline-block !important; margin: 2px 4px !important; }
        }
    </style>
</head>

<body style="margin:0; padding:0; background:#eef1f5; font-family:Arial, Helvetica, sans-serif; color:#374151;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef1f5; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellpadding="0" cellspacing="0" class="email-container"
                    style="width:100%; max-width:480px; background:#ffffff; border:1px solid #1f2937; border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#111827; padding:22px 20px; text-align:center;">
                            <img src="https://encr.co/argon/img/encore/logo.png"
                                alt="Encore Custom"
                                width="220"
                                style="display:block; margin:0 auto; max-width:220px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">
                        </td>
                    </tr>

                    <!-- Title / Greeting -->
                    <tr>
                        <td class="mobile-pad" style="padding:22px 20px 4px 20px;">
                            <h2 style="margin:0 0 12px 0; font-size:19px; color:#111827;">
                                Stock Adjustment Completed
                            </h2>
                            <p style="margin:0 0 4px 0; font-size:13px; color:#374151;">
                                Hello <strong>Inventory Team</strong>,
                            </p>
                            <p style="margin:0; font-size:13px; color:#374151; line-height:1.5;">
                                <strong>{{ $performedBy }}</strong> has completed a stock adjustment affecting <strong>{{ $count }}</strong> item(s) in the Inventory system.
                            </p>
                        </td>
                    </tr>

                    <!-- Summary Highlight -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:12px 16px;">
                                        <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                            ITEMS ADJUSTED
                                        </div>
                                        <div style="font-size:16px; font-weight:800; color:#111827; margin-top:2px;">
                                            {{ $count }} Item(s)
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:0 16px 14px 16px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            style="font-size:12px;">
                                            <tr>
                                                <td width="50%" class="stack-column" style="background:#eef2f7; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#6b7280; font-weight:700;">
                                                        PERFORMED BY
                                                    </div>
                                                    <div style="font-size:13px; color:#111827; font-weight:700; margin-top:3px;">
                                                        {{ $performedBy }}
                                                    </div>
                                                </td>
                                                <td width="8" class="stack-spacer"></td>
                                                <td width="50%" class="stack-column" style="background:#eef2f7; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#6b7280; font-weight:700;">
                                                        ADJUSTMENT SUMMARY
                                                    </div>
                                                    <div style="font-size:13px; color:#111827; font-weight:700; margin-top:3px;">
                                                        {{ $adjustmentSummary }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Adjustment Details -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                ADJUSTMENT DETAILS
                            </div>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin-top:6px; background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Inventory Type
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $inventoryType }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Reason
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $adjustmentReason }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280;">
                                        Adjusted At
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700;">
                                        {{ $adjustedAt }}
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Action -->
                    <tr>
                        <td class="mobile-pad" style="padding:20px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700; margin-bottom:8px;">
                                REVIEW LOGS
                            </div>

                            <p style="margin:0 0 14px; font-size:12px; color:#374151; line-height:1.5;">
                                You can inspect the updated stock levels and item-level adjustment logs in the Stock Adjustment module.
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background:#0d9488; border-radius:6px;">
                                        <a href="{{ $actionUrl }}"
                                            style="display:inline-block; padding:10px 16px; color:#ffffff; font-size:12px; font-weight:700; text-decoration:none; border-radius:6px;">
                                            VIEW STOCK ADJUSTMENTS &#8599;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:12px 0 0; font-size:11px; color:#6b7280; line-height:1.5;">
                                Please log in to the Inventory system to view full stock movement history.
                            </p>
                        </td>
                    </tr>

                    <!-- Spacer -->
                    <tr>
                        <td style="background:#ffffff; height:20px; line-height:20px; font-size:0;">
                            &nbsp;
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#ECEBE5; padding:24px 20px 22px 20px;">
                            <div style="text-align:center;">
                                <img src="https://encr.co/argon/img/encore/logo_dark.png"
                                    alt="Encore Custom"
                                    width="180"
                                    style="display:block; margin:0 auto 10px auto; max-width:180px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">

                                <p style="font-size:11px; color:#6b7280; font-style:italic; margin:0 0 14px 0;">
                                    The quality of your apparel reflects the quality of your brand.
                                </p>

                                <div class="footer-links" style="font-size:11px; color:#374151; line-height:1.8;">
                                    Web:
                                    <a href="https://www.EncoreCustom.com"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">www.EncoreCustom.com</a>

                                    &nbsp; Facebook:
                                    <a href="https://www.facebook.com/encrcstm"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>

                                    &nbsp; Instagram:
                                    <a href="https://www.instagram.com/encrcstm/"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>
                                </div>
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent when a stock adjustment is performed. Variables: $count, $performedBy, $inventoryType, $adjustmentSummary, $adjustmentReason, $adjustedAt, $actionUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 15. System Inventory Order Rejected (matches key_inventory_order_rejected)
            [
                'key'           => 'key_email_inventory_order_rejected',
                'name'          => 'System Inventory Order Rejected',
                'function_name' => 'systemReject',
                'controller'    => 'InventoryOrderController',
                'subject'       => 'System Inventory Order #{{ $ecOrderId }} Rejected',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Inventory Order Rejected</title>
    <style>
        @media only screen and (max-width: 520px) {
            .email-container { width: 100% !important; max-width: 100% !important; }
            .mobile-pad { padding-left: 16px !important; padding-right: 16px !important; }
            .stack-column { display: block !important; width: 100% !important; box-sizing: border-box !important; }
            .stack-spacer { display: block !important; width: 100% !important; height: 8px !important; }
            .footer-links a { display: inline-block !important; margin: 2px 4px !important; }
        }
    </style>
</head>

<body style="margin:0; padding:0; background:#eef1f5; font-family:Arial, Helvetica, sans-serif; color:#374151;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef1f5; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellpadding="0" cellspacing="0" class="email-container"
                    style="width:100%; max-width:480px; background:#ffffff; border:1px solid #1f2937; border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#111827; padding:22px 20px; text-align:center;">
                            <img src="https://encr.co/argon/img/encore/logo.png"
                                alt="Encore Custom"
                                width="220"
                                style="display:block; margin:0 auto; max-width:220px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">
                        </td>
                    </tr>

                    <!-- Title / Greeting -->
                    <tr>
                        <td class="mobile-pad" style="padding:22px 20px 4px 20px;">
                            <h2 style="margin:0 0 12px 0; font-size:19px; color:#111827;">
                                System Inventory Order Rejected
                            </h2>
                            <p style="margin:0 0 4px 0; font-size:13px; color:#374151;">
                                Hello <strong>Inventory Team</strong>,
                            </p>
                            <p style="margin:0; font-size:13px; color:#374151; line-height:1.5;">
                                System inventory order <strong>#{{ $ecOrderId }}</strong> has been rejected by <strong>{{ $rejectedBy }}</strong>. Please review the rejection details below.
                            </p>
                        </td>
                    </tr>

                    <!-- Rejection Highlight -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:12px 16px;">
                                        <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                            EC ORDER ID
                                        </div>
                                        <div style="font-size:16px; font-weight:800; color:#111827; margin-top:2px;">
                                            #{{ $ecOrderId }}
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:0 16px 14px 16px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            style="font-size:12px;">
                                            <tr>
                                                <td width="50%" class="stack-column" style="background:#fef2f2; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#991b1b; font-weight:700;">
                                                        STATUS
                                                    </div>
                                                    <div style="font-size:13px; color:#b91c1c; font-weight:700; margin-top:3px;">
                                                        Rejected
                                                    </div>
                                                </td>
                                                <td width="8" class="stack-spacer"></td>
                                                <td width="50%" class="stack-column" style="background:#eef2f7; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#6b7280; font-weight:700;">
                                                        REJECTED BY
                                                    </div>
                                                    <div style="font-size:13px; color:#111827; font-weight:700; margin-top:3px;">
                                                        {{ $rejectedBy }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Rejection Details -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                REJECTION DETAILS
                            </div>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin-top:6px; background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Inventory Type
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $inventoryType }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Rejected At
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $rejectedAt }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; vertical-align:top;">
                                        Reason
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#b91c1c; font-weight:700;">
                                        {{ $reason }}
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Action -->
                    <tr>
                        <td class="mobile-pad" style="padding:20px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700; margin-bottom:8px;">
                                VIEW ORDERS
                            </div>

                            <p style="margin:0 0 14px; font-size:12px; color:#374151; line-height:1.5;">
                                Check the Inventory Orders queue to review rejected orders or coordinate follow-up actions.
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background:#0d9488; border-radius:6px;">
                                        <a href="{{ $actionUrl }}"
                                            style="display:inline-block; padding:10px 16px; color:#ffffff; font-size:12px; font-weight:700; text-decoration:none; border-radius:6px;">
                                            VIEW INVENTORY ORDERS &#8599;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:12px 0 0; font-size:11px; color:#6b7280; line-height:1.5;">
                                Please log in to the Inventory system for complete order details.
                            </p>
                        </td>
                    </tr>

                    <!-- Spacer -->
                    <tr>
                        <td style="background:#ffffff; height:20px; line-height:20px; font-size:0;">
                            &nbsp;
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#ECEBE5; padding:24px 20px 22px 20px;">
                            <div style="text-align:center;">
                                <img src="https://encr.co/argon/img/encore/logo_dark.png"
                                    alt="Encore Custom"
                                    width="180"
                                    style="display:block; margin:0 auto 10px auto; max-width:180px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">

                                <p style="font-size:11px; color:#6b7280; font-style:italic; margin:0 0 14px 0;">
                                    The quality of your apparel reflects the quality of your brand.
                                </p>

                                <div class="footer-links" style="font-size:11px; color:#374151; line-height:1.8;">
                                    Web:
                                    <a href="https://www.EncoreCustom.com"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">www.EncoreCustom.com</a>

                                    &nbsp; Facebook:
                                    <a href="https://www.facebook.com/encrcstm"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>

                                    &nbsp; Instagram:
                                    <a href="https://www.instagram.com/encrcstm/"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>
                                </div>
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent when a system inventory order is rejected. Variables: $ecOrderId, $rejectedBy, $reason, $inventoryType, $rejectedAt, $actionUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 16. Inventory Order Added to Stock (matches key_inventory_order_added_to_stock)
            [
                'key'           => 'key_email_inventory_order_added_to_stock',
                'name'          => 'Inventory Order Added to Stock',
                'function_name' => 'addToStock',
                'controller'    => 'InventoryOrderController',
                'subject'       => 'Inventory Order #{{ $inventoryOrderNo }} Added to Stock',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Order Added to Stock</title>
    <style>
        @media only screen and (max-width: 520px) {
            .email-container { width: 100% !important; max-width: 100% !important; }
            .mobile-pad { padding-left: 16px !important; padding-right: 16px !important; }
            .stack-column { display: block !important; width: 100% !important; box-sizing: border-box !important; }
            .stack-spacer { display: block !important; width: 100% !important; height: 8px !important; }
            .footer-links a { display: inline-block !important; margin: 2px 4px !important; }
        }
    </style>
</head>

<body style="margin:0; padding:0; background:#eef1f5; font-family:Arial, Helvetica, sans-serif; color:#374151;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef1f5; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellpadding="0" cellspacing="0" class="email-container"
                    style="width:100%; max-width:480px; background:#ffffff; border:1px solid #1f2937; border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#111827; padding:22px 20px; text-align:center;">
                            <img src="https://encr.co/argon/img/encore/logo.png"
                                alt="Encore Custom"
                                width="220"
                                style="display:block; margin:0 auto; max-width:220px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">
                        </td>
                    </tr>

                    <!-- Title / Greeting -->
                    <tr>
                        <td class="mobile-pad" style="padding:22px 20px 4px 20px;">
                            <h2 style="margin:0 0 12px 0; font-size:19px; color:#111827;">
                                Inventory Order Added to Stock
                            </h2>
                            <p style="margin:0 0 4px 0; font-size:13px; color:#374151;">
                                Hello <strong>Inventory Team</strong>,
                            </p>
                            <p style="margin:0; font-size:13px; color:#374151; line-height:1.5;">
                                Inventory order <strong>#{{ $inventoryOrderNo }}</strong> has been added to master stock by <strong>{{ $updatedBy }}</strong>. Master stock quantities have been updated accordingly.
                            </p>
                        </td>
                    </tr>

                    <!-- Stock Update Highlight -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:12px 16px;">
                                        <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                            INVENTORY ORDER NUMBER
                                        </div>
                                        <div style="font-size:16px; font-weight:800; color:#111827; margin-top:2px;">
                                            #{{ $inventoryOrderNo }}
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:0 16px 14px 16px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            style="font-size:12px;">
                                            <tr>
                                                <td width="50%" class="stack-column" style="background:#eef2f7; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#6b7280; font-weight:700;">
                                                        ORDER TYPE
                                                    </div>
                                                    <div style="font-size:13px; color:#111827; font-weight:700; margin-top:3px;">
                                                        {{ $orderType }}
                                                    </div>
                                                </td>
                                                <td width="8" class="stack-spacer"></td>
                                                <td width="50%" class="stack-column" style="background:#eef2f7; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#6b7280; font-weight:700;">
                                                        ITEMS COUNT
                                                    </div>
                                                    <div style="font-size:13px; color:#111827; font-weight:700; margin-top:3px;">
                                                        {{ $itemsCount }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Stock Details -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                STOCK UPDATE DETAILS
                            </div>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin-top:6px; background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Inventory Type
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $inventoryType }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Updated By
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $updatedBy }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280;">
                                        Updated At
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700;">
                                        {{ $updatedAt }}
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Action -->
                    <tr>
                        <td class="mobile-pad" style="padding:20px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700; margin-bottom:8px;">
                                STOCK CONFIRMATION
                            </div>

                            <p style="margin:0 0 14px; font-size:12px; color:#374151; line-height:1.5;">
                                You can review the completed inventory order and inspect updated stock levels in the Inventory Orders module.
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background:#0d9488; border-radius:6px;">
                                        <a href="{{ $actionUrl }}"
                                            style="display:inline-block; padding:10px 16px; color:#ffffff; font-size:12px; font-weight:700; text-decoration:none; border-radius:6px;">
                                            VIEW INVENTORY ORDERS &#8599;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:12px 0 0; font-size:11px; color:#6b7280; line-height:1.5;">
                                Please log in to the Inventory system to view full stock transaction logs.
                            </p>
                        </td>
                    </tr>

                    <!-- Spacer -->
                    <tr>
                        <td style="background:#ffffff; height:20px; line-height:20px; font-size:0;">
                            &nbsp;
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#ECEBE5; padding:24px 20px 22px 20px;">
                            <div style="text-align:center;">
                                <img src="https://encr.co/argon/img/encore/logo_dark.png"
                                    alt="Encore Custom"
                                    width="180"
                                    style="display:block; margin:0 auto 10px auto; max-width:180px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">

                                <p style="font-size:11px; color:#6b7280; font-style:italic; margin:0 0 14px 0;">
                                    The quality of your apparel reflects the quality of your brand.
                                </p>

                                <div class="footer-links" style="font-size:11px; color:#374151; line-height:1.8;">
                                    Web:
                                    <a href="https://www.EncoreCustom.com"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">www.EncoreCustom.com</a>

                                    &nbsp; Facebook:
                                    <a href="https://www.facebook.com/encrcstm"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>

                                    &nbsp; Instagram:
                                    <a href="https://www.instagram.com/encrcstm/"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>
                                </div>
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent when an inventory order is added to master stock. Variables: $inventoryOrderNo, $orderType, $inventoryType, $itemsCount, $updatedBy, $updatedAt, $actionUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],

            // 17. Inventory Order Created (matches key_inventory_order_created)
            [
                'key'           => 'key_email_inventory_order_created',
                'name'          => 'Inventory Order Created',
                'function_name' => 'customStore',
                'controller'    => 'InventoryOrderController',
                'subject'       => 'Inventory Order #{{ $inventoryOrderNo }} Created',
                'body'          => <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Order Created</title>
    <style>
        @media only screen and (max-width: 520px) {
            .email-container { width: 100% !important; max-width: 100% !important; }
            .mobile-pad { padding-left: 16px !important; padding-right: 16px !important; }
            .stack-column { display: block !important; width: 100% !important; box-sizing: border-box !important; }
            .stack-spacer { display: block !important; width: 100% !important; height: 8px !important; }
            .footer-links a { display: inline-block !important; margin: 2px 4px !important; }
        }
    </style>
</head>

<body style="margin:0; padding:0; background:#eef1f5; font-family:Arial, Helvetica, sans-serif; color:#374151;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef1f5; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellpadding="0" cellspacing="0" class="email-container"
                    style="width:100%; max-width:480px; background:#ffffff; border:1px solid #1f2937; border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#111827; padding:22px 20px; text-align:center;">
                            <img src="https://encr.co/argon/img/encore/logo.png"
                                alt="Encore Custom"
                                width="220"
                                style="display:block; margin:0 auto; max-width:220px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">
                        </td>
                    </tr>

                    <!-- Title / Greeting -->
                    <tr>
                        <td class="mobile-pad" style="padding:22px 20px 4px 20px;">
                            <h2 style="margin:0 0 12px 0; font-size:19px; color:#111827;">
                                New Inventory Order Created
                            </h2>
                            <p style="margin:0 0 4px 0; font-size:13px; color:#374151;">
                                Hello <strong>Inventory Team</strong>,
                            </p>
                            <p style="margin:0; font-size:13px; color:#374151; line-height:1.5;">
                                A new <strong>{{ $orderType }}</strong> inventory order <strong>#{{ $inventoryOrderNo }}</strong> has been created by <strong>{{ $createdBy }}</strong>.
                            </p>
                        </td>
                    </tr>

                    <!-- Order Highlight -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:12px 16px;">
                                        <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                            INVENTORY ORDER NUMBER
                                        </div>
                                        <div style="font-size:16px; font-weight:800; color:#111827; margin-top:2px;">
                                            #{{ $inventoryOrderNo }}
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:0 16px 14px 16px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            style="font-size:12px;">
                                            <tr>
                                                <td width="50%" class="stack-column" style="background:#eef2f7; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#6b7280; font-weight:700;">
                                                        ORDER TYPE
                                                    </div>
                                                    <div style="font-size:13px; color:#111827; font-weight:700; margin-top:3px;">
                                                        {{ $orderType }}
                                                    </div>
                                                </td>
                                                <td width="8" class="stack-spacer"></td>
                                                <td width="50%" class="stack-column" style="background:#eef2f7; border-radius:6px; padding:9px 10px;">
                                                    <div style="font-size:9px; color:#6b7280; font-weight:700;">
                                                        ITEMS COUNT
                                                    </div>
                                                    <div style="font-size:13px; color:#111827; font-weight:700; margin-top:3px;">
                                                        {{ $itemsCount }}
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Order Details -->
                    <tr>
                        <td class="mobile-pad" style="padding:16px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700;">
                                ORDER DETAILS
                            </div>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin-top:6px; background:#f9fafb; border-radius:8px;">

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Inventory Type
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $inventoryType }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Created By
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $createdBy }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; border-bottom:1px solid #e5e7eb;">
                                        Created At
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700; border-bottom:1px solid #e5e7eb;">
                                        {{ $createdAt }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:10px 12px; font-size:12px; color:#6b7280; vertical-align:top;">
                                        Description
                                    </td>
                                    <td align="right" style="padding:10px 12px; font-size:12px; color:#111827; font-weight:700;">
                                        {{ $description }}
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Action -->
                    <tr>
                        <td class="mobile-pad" style="padding:20px 20px 0 20px;">
                            <div style="font-size:10px; letter-spacing:1px; color:#9ca3af; font-weight:700; margin-bottom:8px;">
                                NEXT STEPS
                            </div>

                            <p style="margin:0 0 14px; font-size:12px; color:#374151; line-height:1.5;">
                                Please review this inventory order and add items to stock when ready in the Inventory Orders module.
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="background:#0d9488; border-radius:6px;">
                                        <a href="{{ $actionUrl }}"
                                            style="display:inline-block; padding:10px 16px; color:#ffffff; font-size:12px; font-weight:700; text-decoration:none; border-radius:6px;">
                                            VIEW INVENTORY ORDERS &#8599;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:12px 0 0; font-size:11px; color:#6b7280; line-height:1.5;">
                                Please log in to the Inventory system to review or update this order.
                            </p>
                        </td>
                    </tr>

                    <!-- Spacer -->
                    <tr>
                        <td style="background:#ffffff; height:20px; line-height:20px; font-size:0;">
                            &nbsp;
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#ECEBE5; padding:24px 20px 22px 20px;">
                            <div style="text-align:center;">
                                <img src="https://encr.co/argon/img/encore/logo_dark.png"
                                    alt="Encore Custom"
                                    width="180"
                                    style="display:block; margin:0 auto 10px auto; max-width:180px; width:100%; height:auto; border:0; outline:none; text-decoration:none;">

                                <p style="font-size:11px; color:#6b7280; font-style:italic; margin:0 0 14px 0;">
                                    The quality of your apparel reflects the quality of your brand.
                                </p>

                                <div class="footer-links" style="font-size:11px; color:#374151; line-height:1.8;">
                                    Web:
                                    <a href="https://www.EncoreCustom.com"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">www.EncoreCustom.com</a>

                                    &nbsp; Facebook:
                                    <a href="https://www.facebook.com/encrcstm"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>

                                    &nbsp; Instagram:
                                    <a href="https://www.instagram.com/encrcstm/"
                                        style="color:#374151; text-decoration:underline;"
                                        target="_blank">ENCRSTM</a>
                                </div>
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML,
                'description'   => 'Sent when a custom or system inventory order is created. Variables: $inventoryOrderNo, $orderType, $inventoryType, $itemsCount, $createdBy, $description, $createdAt, $actionUrl',
                'is_active'     => 1,
                'is_custom_to'  => 1,
                'is_custom_cc'  => 0,
                'is_custom_bcc' => 0,
            ],
        ];

        foreach ($templates as $tpl) {
            EmailTemplate::firstOrCreate(
                ['key' => $tpl['key']],
                $tpl
            );
        }
    }
}
