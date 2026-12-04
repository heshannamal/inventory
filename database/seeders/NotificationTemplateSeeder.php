<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    /**
     * Seed default ecommerce notification templates.
     */
    public function run(): void
    {
        $templates = [
            [
                'template_key'           => 'key_new_online_order',
                'name'                   => 'New Online Order Placed',
                'function_name'          => 'storeOrder',
                'controller'             => 'OrderApiController',
                'title'                  => 'New Online Order #{order_no} Placed',
                'modal_title'            => 'New Online Order #{order_no}',
                'notification_body'      => '<p>A new online order <strong>#{order_no}</strong> has been placed by <strong>{customer_name}</strong>.</p><p><strong>Order Total:</strong> ${order_total} &nbsp;|&nbsp; <strong>Items:</strong> {items_count}</p>',
                'description'            => 'Triggered when a customer places a new online order. Placeholders: {order_no}, {customer_name}, {order_total}, {items_count}',
                'is_active'              => 1,
                'notify_inventory_users' => 1,
                'notify_order_user'      => 0,
            ],
            [
                'template_key'           => 'key_new_shop_order',
                'name'                   => 'New Shop Order Created',
                'function_name'          => 'store',
                'controller'             => 'OrderController',
                'title'                  => 'New Shop Order #{order_no} Created',
                'modal_title'            => 'Shop Order #{order_no} Created',
                'notification_body'      => '<p>Shop order <strong>#{order_no}</strong> has been created by <strong>{created_by}</strong>.</p><p><strong>Order Total:</strong> ${order_total} &nbsp;|&nbsp; <strong>Items:</strong> {items_count}</p>',
                'description'            => 'Triggered when a staff member creates a shop order. Placeholders: {order_no}, {created_by}, {order_total}, {items_count}',
                'is_active'              => 1,
                'notify_inventory_users' => 1,
                'notify_order_user'      => 0,
            ],
            [
                'template_key'           => 'key_order_fulfilled',
                'name'                   => 'Order Fulfilled',
                'function_name'          => 'fullfillOrder',
                'controller'             => 'OrderController',
                'title'                  => 'Order #{order_no} Fulfilled',
                'modal_title'            => 'Order #{order_no} Fulfilled',
                'notification_body'      => '<p>Order <strong>#{order_no}</strong> has been marked as <strong>Fulfilled</strong> by <strong>{fulfilled_by}</strong>.</p>',
                'description'            => 'Triggered when an order or shipment is fulfilled. Placeholders: {order_no}, {fulfilled_by}',
                'is_active'              => 1,
                'notify_inventory_users' => 1,
                'notify_order_user'      => 0,
            ],
            [
                'template_key'           => 'key_new_pos_order',
                'name'                   => 'New POS Order Placed',
                'function_name'          => 'placePosOrder',
                'controller'             => 'PosController',
                'title'                  => 'New POS Order #{order_no} Completed',
                'modal_title'            => 'POS Order #{order_no}',
                'notification_body'      => '<p>A new POS order <strong>#{order_no}</strong> was completed by <strong>{cashier_name}</strong>.</p><p><strong>Total:</strong> ${order_total} &nbsp;|&nbsp; <strong>Items:</strong> {items_count}</p>',
                'description'            => 'Triggered when a POS order is completed. Placeholders: {order_no}, {cashier_name}, {order_total}, {items_count}',
                'is_active'              => 1,
                'notify_inventory_users' => 1,
                'notify_order_user'      => 0,
            ],
            [
                'template_key'           => 'key_inventory_order_sent_from_cloud',
                'name'                   => 'Inventory Order Sent from Encore Cloud',
                'function_name'          => 'inventoryOrderSent',
                'controller'             => 'NotificationApiController',
                'title'                  => 'New Inventory Order #{order_no} Sent to Inventory',
                'modal_title'            => 'Inventory Order #{order_no} Pending Review',
                'notification_body'      => '<p>Order <strong>#{order_no}</strong> (EC Order #{ec_order_id}) from <strong>{organization_name}</strong> has been sent to <strong>{inventory_type}</strong> inventory by <strong>{sent_by}</strong>.</p><p><strong>Items:</strong> {items_count} &nbsp;|&nbsp; Please review and accept or reject this order.</p>',
                'description'            => 'Triggered when an inventory order is sent from Encore Cloud to the Inventory/Ecommerce system. Placeholders: {order_no}, {ec_order_id}, {inventory_type}, {sent_by}, {items_count}, {organization_name}',
                'is_active'              => 1,
                'notify_inventory_users' => 1,
                'notify_order_user'      => 0,
            ],
            [
                'template_key'           => 'key_inventory_order_created',
                'name'                   => 'Inventory Order Created',
                'function_name'          => 'customStore',
                'controller'             => 'InventoryOrderController',
                'title'                  => 'Inventory Order #{inventory_order_no} Created',
                'modal_title'            => 'Inventory Order #{inventory_order_no}',
                'notification_body'      => '<p>A new <strong>{order_type}</strong> inventory order <strong>#{inventory_order_no}</strong> was created by <strong>{created_by}</strong>.</p><p>{description}</p>',
                'description'            => 'Triggered when a custom or system inventory order is created. Placeholders: {inventory_order_no}, {order_type}, {created_by}, {description}',
                'is_active'              => 1,
                'notify_inventory_users' => 1,
                'notify_order_user'      => 0,
            ],
            [
                'template_key'           => 'key_inventory_order_added_to_stock',
                'name'                   => 'Inventory Order Added to Stock',
                'function_name'          => 'addToStock',
                'controller'             => 'InventoryOrderController',
                'title'                  => 'Inventory Order #{inventory_order_no} Added to Stock',
                'modal_title'            => 'Stock Updated - Inventory Order #{inventory_order_no}',
                'notification_body'      => '<p>Inventory order <strong>#{inventory_order_no}</strong> has been added to stock by <strong>{updated_by}</strong>.</p>',
                'description'            => 'Triggered when an inventory order is added to master stock. Placeholders: {inventory_order_no}, {updated_by}',
                'is_active'              => 1,
                'notify_inventory_users' => 1,
                'notify_order_user'      => 0,
            ],
            [
                'template_key'           => 'key_inventory_order_rejected',
                'name'                   => 'System Inventory Order Rejected',
                'function_name'          => 'systemReject',
                'controller'             => 'InventoryOrderController',
                'title'                  => 'System Inventory Order #{ec_order_id} Rejected',
                'modal_title'            => 'Inventory Order Rejected',
                'notification_body'      => '<p>System inventory order <strong>#{ec_order_id}</strong> was rejected by <strong>{rejected_by}</strong>.</p><p><strong>Reason:</strong> {reason}</p>',
                'description'            => 'Triggered when a system inventory order is rejected. Placeholders: {ec_order_id}, {rejected_by}, {reason}',
                'is_active'              => 1,
                'notify_inventory_users' => 0,
                'notify_order_user'      => 0,
            ],
            [
                'template_key'           => 'key_stock_adjustment_created',
                'name'                   => 'Stock Adjustment Performed',
                'function_name'          => 'store',
                'controller'             => 'StockAdjustmentController',
                'title'                  => 'Stock Adjustment Completed ({count} item(s))',
                'modal_title'            => 'Stock Adjustment Summary',
                'notification_body'      => '<p><strong>{performed_by}</strong> performed a stock adjustment affecting <strong>{count}</strong> item(s).</p>',
                'description'            => 'Triggered when a stock adjustment is saved. Placeholders: {performed_by}, {count}',
                'is_active'              => 1,
                'notify_inventory_users' => 1,
                'notify_order_user'      => 0,
            ],
            [
                'template_key'           => 'key_shipping_label_created',
                'name'                   => 'Shipping Label Created',
                'function_name'          => 'store',
                'controller'             => 'ShippingLabelController',
                'title'                  => 'Shipping Label Created for Order #{order_no}',
                'modal_title'            => 'Shipping Label - Order #{order_no}',
                'notification_body'      => '<p>A USPS shipping label has been created for Order <strong>#{order_no}</strong> by <strong>{created_by}</strong>.</p>',
                'description'            => 'Triggered when a shipping label is generated for an order. Placeholders: {order_no}, {created_by}',
                'is_active'              => 1,
                'notify_inventory_users' => 1,
                'notify_order_user'      => 0,
            ],
        ];

        foreach ($templates as $tpl) {
            NotificationTemplate::firstOrCreate(
                ['template_key' => $tpl['template_key']],
                $tpl
            );
        }
    }
}
