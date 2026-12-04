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
        ];

        foreach ($templates as $tpl) {
            EmailTemplate::firstOrCreate(
                ['key' => $tpl['key']],
                $tpl
            );
        }
    }
}
