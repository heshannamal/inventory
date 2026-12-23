<?php

use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Auth::routes();

// Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
// Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Route::post('ajax-login', [App\Http\Controllers\Auth\CustomerAuthController::class, 'ajaxLogin'])->name('customer.login');
// Route::post('ajax-register', [App\Http\Controllers\Auth\CustomerAuthController::class, 'ajaxRegister'])->name('customer.register');

Route::get('/no-permission', function () {
    return view('auth.no_permission');
})->middleware('auth')->name('no_permission');


Route::group(['middleware' => ['auth', 'not.customer']], function () {

    Route::middleware('can:manage system api')->prefix('shopify')->name('shopify.')->group(function () {
        Route::get('/products', [App\Http\Controllers\ShopifySyncController::class, 'products'])->name('products');
        Route::get('/inventory', [App\Http\Controllers\ShopifySyncController::class, 'inventory'])->name('inventory');
        Route::post('/synchronization/automatic', [App\Http\Controllers\ShopifySynchronizationController::class, 'automatic'])->name('synchronization.automatic');
        Route::post('/auto-sync/reconcile', [App\Http\Controllers\ShopifySynchronizationController::class, 'acknowledgeAutoMovements'])->name('auto-sync.reconcile');
        Route::get('/auto-sync', [App\Http\Controllers\ShopifySynchronizationController::class, 'autoLogs'])->name('auto-sync');
        Route::get('/comparison', [App\Http\Controllers\ShopifySynchronizationController::class, 'comparison'])->name('comparison');
        Route::post('/synchronization/sizes', [App\Http\Controllers\ShopifySynchronizationController::class, 'saveSizes'])->name('synchronization.sizes');
        Route::get('/synchronization', [App\Http\Controllers\ShopifySynchronizationController::class, 'index'])->name('synchronization');
        Route::get('/orders', [App\Http\Controllers\ShopifySyncController::class, 'orders'])->name('orders');
        Route::get('/activity', [App\Http\Controllers\ShopifySyncController::class, 'activity'])->name('activity');
        Route::get('/product/{id}', [App\Http\Controllers\ShopifySyncController::class, 'product'])->whereNumber('id')->name('product');
        Route::get('/product/{id}/images/{image}/download', [App\Http\Controllers\ShopifySyncController::class, 'downloadProductImage'])->whereNumber('id')->whereNumber('image')->name('product.image.download');
        Route::get('/product/{id}/display-settings', [App\Http\Controllers\ShopifyProductDisplayController::class, 'show'])->whereNumber('id')->name('product.display.show');
        Route::get('/product/{id}/display-settings/existing', [App\Http\Controllers\ShopifyProductDisplayController::class, 'existing'])->whereNumber('id')->name('product.display.existing');
        Route::post('/product/{id}/display-settings', [App\Http\Controllers\ShopifyProductDisplayController::class, 'save'])->whereNumber('id')->name('product.display.save');
        Route::post('/product/{id}/match', [App\Http\Controllers\ShopifySyncController::class, 'matchProduct'])->whereNumber('id')->name('match');
        Route::post('/product/{id}/channel', [App\Http\Controllers\ShopifySyncController::class, 'channel'])->whereNumber('id')->name('channel');
        Route::get('/local-products', [App\Http\Controllers\ShopifySyncController::class, 'localProducts'])->name('local-products');
        Route::get('/stock-preview', [App\Http\Controllers\ShopifySyncController::class, 'preview'])->name('stock-preview');
        Route::post('/sync-stock', [App\Http\Controllers\ShopifySyncController::class, 'stock'])->name('sync-stock');
        Route::get('/', [App\Http\Controllers\ShopifyController::class, 'index'])->name('index');
        Route::post('/inventory', [App\Http\Controllers\ShopifyController::class, 'updateInventory'])->name('inventory.update');
    });


    Route::get('/', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/api/summary', [App\Http\Controllers\DashboardController::class, 'getSummaryData'])->name('dashboard.api.summary');
    Route::get('/dashboard/api/cards', [App\Http\Controllers\DashboardController::class, 'getCardData'])->name('dashboard.api.cards');

    Route::get('customers', [App\Http\Controllers\CustomersController::class, 'customers'])->name('customers');
    Route::get('customers/export', [App\Http\Controllers\CustomersController::class, 'exportCustomers'])->name('customers.export');
    Route::post('customers/store', [App\Http\Controllers\CustomersController::class, 'storeCustomer'])->name('customers.store');
    Route::get('customers/edit/{id}', [App\Http\Controllers\CustomersController::class, 'editCustomer'])->name('customers.edit');
    Route::post('customers/update/{id}', [App\Http\Controllers\CustomersController::class, 'updateCustomer'])->name('customers.update');
    Route::get('customers/delete/{id}', [App\Http\Controllers\CustomersController::class, 'deleteCustomer'])->name('customers.delete');
    Route::get('countries/search', [App\Http\Controllers\CountryController::class, 'search'])->name('countries.search');

    Route::get('payments', [App\Http\Controllers\PaymentsController::class, 'payments'])->name('payments');
    Route::get('payments/api/get_payments', [App\Http\Controllers\PaymentsController::class, 'getPayments'])->name('payments.api.get_payments');
    Route::post('payments/merge-to-quickbook', [App\Http\Controllers\PaymentsController::class, 'mergeToQuickBooks'])->name('payments.merge_to_quickbook');

    Route::get('orders', [App\Http\Controllers\OrderController::class, 'orders'])->name('orders');
    Route::get('pos', [App\Http\Controllers\OrderController::class, 'posOrders'])->name('pos');
    Route::get('orders/api/get_orders', [App\Http\Controllers\OrderController::class, 'getOrders'])->name('orders.api.get_orders');
    Route::get('orders/get_order_by_id/{id}', [App\Http\Controllers\OrderController::class, 'getOrderById'])->name('orders.get_order_by_id');

    // Shop Order - Store
    Route::post('orders/store', [App\Http\Controllers\OrderController::class, 'store'])->name('orders.store');

    // API endpoints for orders
    Route::get('orders/api/customers', [App\Http\Controllers\OrderController::class, 'getCustomers'])->name('orders.api.customers');
    Route::get('orders/api/check-customer/{id}', [App\Http\Controllers\OrderController::class, 'checkCustomerDetails'])->name('orders.api.check_customer');
    Route::get('orders/api/shipping_methods', [App\Http\Controllers\OrderController::class, 'getShippingMethods'])->name('orders.api.shipping_methods');
    Route::get('orders/api/payment_methods', [App\Http\Controllers\OrderController::class, 'getPaymentMethods'])->name('orders.api.payment_methods');
    Route::post('orders/api/calculate-fees', [App\Http\Controllers\OrderController::class, 'calculateOrderFees'])->name('orders.api.calculate_fees');

    // API endpoints for Select2 dropdowns
    Route::get('orders/api/products', [App\Http\Controllers\OrderController::class, 'getProducts'])->name('orders.api.products');
    Route::get('orders/api/sub-products', [App\Http\Controllers\OrderController::class, 'getSubProducts'])->name('orders.api.sub_products');
    Route::get('orders/api/sizes/{subProductId}', [App\Http\Controllers\OrderController::class, 'getSizes'])->name('orders.api.sizes');
    Route::get('orders/api/colors/{subProductId}/{sizeId}', [App\Http\Controllers\OrderController::class, 'getColors'])->name('orders.api.colors');
    Route::get('orders/api/available_qty/{subProductId}/{sizeId}/{colorId}', [App\Http\Controllers\OrderController::class, 'getAvailableQty'])->name('orders.api.available_qty');
    Route::get('orders/api/unit_price/{subProductId}', [App\Http\Controllers\OrderController::class, 'getUnitPrice'])->name('orders.api.unit_price');
    Route::get('orders/api/fullfill/{orderId}', [App\Http\Controllers\OrderController::class, 'fullfillOrder'])->name('orders.api.fullfill');

    Route::get('inventory', [App\Http\Controllers\InventoryController::class, 'inventory'])->name('inventory');
    Route::get('barcodes', [App\Http\Controllers\BarcodeController::class, 'index'])->name('barcodes.index');
    Route::get('barcodes/api/products', [App\Http\Controllers\BarcodeController::class, 'getProducts'])->name('barcodes.api.products');
    Route::get('barcodes/{id}/variants', [App\Http\Controllers\BarcodeController::class, 'variants'])->name('barcodes.variants');
    Route::get('inventory/api/products', [App\Http\Controllers\InventoryController::class, 'getProducts'])->name('inventory.api.products');
    Route::get('inventory/api/sub-product/{subProductId}/stocks', [App\Http\Controllers\InventoryController::class, 'getSubProductStocks'])->name('inventory.api.sub_product.stocks');
    Route::get('inventory/api/sub-product/{subProductId}/size-variants', [App\Http\Controllers\InventoryController::class, 'getSizeVariants'])->name('inventory.api.size_variants');
    Route::get('inventory/api/sub-product/{subProductId}/sales-channels', [App\Http\Controllers\InventoryController::class, 'getSubProductSalesChannels'])->name('inventory.api.sub_product.sales_channels');
    Route::post('inventory/api/sub-product/{subProductId}/sales-channels', [App\Http\Controllers\InventoryController::class, 'updateSubProductSalesChannels'])->name('inventory.api.sub_product.sales_channels.update');
    Route::get('inventory/api/sales-channels', [App\Http\Controllers\InventoryController::class, 'getAllSalesChannels'])->name('inventory.api.sales_channels');
    Route::post('inventory/api/transfer/details', [App\Http\Controllers\InventoryController::class, 'getTransferDetails'])->name('inventory.api.transfer.details');
    Route::post('inventory/api/transfer/execute', [App\Http\Controllers\InventoryController::class, 'executeTransfer'])->name('inventory.api.transfer.execute');
    Route::resource('inventory_transaction_types', App\Http\Controllers\InventoryTransactionTypeController::class);
    Route::get('inventory_orders', [App\Http\Controllers\InventoryOrderController::class, 'index'])->name('inventory_orders');
    Route::get('inventory_orders/edit/{id}', [App\Http\Controllers\InventoryOrderController::class, 'edit'])->name('inventory_orders.edit');
    Route::post('inventory_orders/update/{id}', [App\Http\Controllers\InventoryOrderController::class, 'update'])->name('inventory_orders.update');
    Route::get('inventory_orders/get_items/{id}', [App\Http\Controllers\InventoryOrderController::class, 'getOrderItemsById'])->name('inventory_orders.get_items');
    Route::get('inventory_orders/check_items/{id}', [App\Http\Controllers\InventoryOrderController::class, 'checkItems'])->name('inventory_orders.check_items');
    Route::get('inventory_orders/add_to_stock/{id}', [App\Http\Controllers\InventoryOrderController::class, 'addToStock'])->name('inventory_orders.add_to_stock');

    // System Inventory Orders
    Route::get('inventory_orders/system/create', [App\Http\Controllers\InventoryOrderController::class, 'systemCreate'])->name('inventory_orders.system.create');
    Route::get('inventory_orders/system/order/{id}', [App\Http\Controllers\InventoryOrderController::class, 'systemOrderDetails'])->name('inventory_orders.system.order');
    Route::get('inventory_orders/system/get_item_details/{id}', [App\Http\Controllers\InventoryOrderController::class, 'systemOrderItemDetails'])->name('inventory_orders.system.get_item_details');
    Route::post('inventory_orders/system/accept', [App\Http\Controllers\InventoryOrderController::class, 'systemAccept'])->name('inventory_orders.system.accept');
    Route::post('inventory_orders/system/reject', [App\Http\Controllers\InventoryOrderController::class, 'systemReject'])->name('inventory_orders.system.reject');

    // Custom Inventory Orders
    Route::get('inventory_orders/custom/create', [App\Http\Controllers\InventoryOrderController::class, 'customCreate'])->name('inventory_orders.custom.create');
    Route::post('inventory_orders/custom/store', [App\Http\Controllers\InventoryOrderController::class, 'customStore'])->name('inventory_orders.custom.store');

    // API endpoints for Select2 dropdowns
    Route::get('inventory_orders/api/products', [App\Http\Controllers\InventoryOrderController::class, 'getProducts'])->name('inventory_orders.api.products');
    Route::get('inventory_orders/api/sub-products/{productId}', [App\Http\Controllers\InventoryOrderController::class, 'getSubProducts'])->name('inventory_orders.api.sub_products');
    Route::get('inventory_orders/api/sizes', [App\Http\Controllers\InventoryOrderController::class, 'getSizes'])->name('inventory_orders.api.sizes');
    Route::get('inventory_orders/api/colors', [App\Http\Controllers\InventoryOrderController::class, 'getColors'])->name('inventory_orders.api.colors');
    Route::get('inventory_orders/api/unit_price/{subProductId}', [App\Http\Controllers\InventoryOrderController::class, 'getUnitPrice'])->name('inventory_orders.api.unit_price');

    Route::get('order_report', [App\Http\Controllers\OrderReportController::class, 'order_report'])->name('order_report');
    Route::get('order_report/api/orders', [App\Http\Controllers\OrderReportController::class, 'getOrders'])->name('order_report.api.orders');
    Route::get('order_report/api/summary', [App\Http\Controllers\OrderReportController::class, 'getSummary'])->name('order_report.api.summary');
    Route::get('order_report/api/orders/{orderId}/items', [App\Http\Controllers\OrderReportController::class, 'getOrderItems'])->name('order_report.api.order_items');
    Route::get('order_report/export', [App\Http\Controllers\OrderReportController::class, 'export'])->name('order_report.export');
    Route::get('order_report/api/customers', [App\Http\Controllers\OrderReportController::class, 'searchCustomers'])->name('order_report.api.customers');
    Route::get('order_report/api/products', [App\Http\Controllers\OrderReportController::class, 'searchProducts'])->name('order_report.api.products');
    Route::get('order_report/api/sub-products', [App\Http\Controllers\OrderReportController::class, 'searchSubProducts'])->name('order_report.api.sub_products');

    Route::get('product_report', [App\Http\Controllers\ProductReportController::class, 'product_report'])->name('product_report');

    Route::get('payment_report', [App\Http\Controllers\PaymentReportController::class, 'payment_report'])->name('payment_report');
    Route::get('payment_report/api/get_payments', [App\Http\Controllers\PaymentReportController::class, 'getPaymentReports'])->name('payment_report.api.get_payments');
    Route::get('payment_report/export', [App\Http\Controllers\PaymentReportController::class, 'export'])->name('payment_report.export');

    Route::get('sales_tax_report', [App\Http\Controllers\SalesTaxReportController::class, 'sales_tax_report'])->name('sales_tax_report');
    Route::get('sales_tax_report/api/get_taxes', [App\Http\Controllers\SalesTaxReportController::class, 'getSalesTaxReports'])->name('sales_tax_report.api.get_taxes');
    Route::get('sales_tax_report/export', [App\Http\Controllers\SalesTaxReportController::class, 'export'])->name('sales_tax_report.export');

    Route::get('inventory_report', [App\Http\Controllers\InventoryReportController::class, 'inventory_report'])->name('inventory_report');
    Route::get('inventory_report/api/transactions', [App\Http\Controllers\InventoryReportController::class, 'getTransactions'])->name('inventory_report.api.transactions');
    Route::get('inventory_report/export', [App\Http\Controllers\InventoryReportController::class, 'export'])->name('inventory_report.export');
    Route::get('inventory_report/api/users', [App\Http\Controllers\InventoryReportController::class, 'searchUsers'])->name('inventory_report.api.users');
    Route::get('inventory_report/api/products', [App\Http\Controllers\InventoryReportController::class, 'searchProducts'])->name('inventory_report.api.products');
    Route::get('inventory_report/api/sub-products', [App\Http\Controllers\InventoryReportController::class, 'searchSubProducts'])->name('inventory_report.api.sub_products');

    // Stock Adjustment
    Route::get('stock_adjustment', [App\Http\Controllers\StockAdjustmentController::class, 'index'])->name('stock_adjustment');
    Route::get('stock_adjustment/api/adjustments', [App\Http\Controllers\StockAdjustmentController::class, 'getAdjustments'])->name('stock_adjustment.api.adjustments');
    Route::post('stock_adjustment/api/store', [App\Http\Controllers\StockAdjustmentController::class, 'store'])->name('stock_adjustment.api.store');
    Route::get('stock_adjustment/api/sub-products', [App\Http\Controllers\StockAdjustmentController::class, 'getSubProducts'])->name('stock_adjustment.api.sub_products');
    Route::get('stock_adjustment/api/sizes', [App\Http\Controllers\StockAdjustmentController::class, 'getSizes'])->name('stock_adjustment.api.sizes');
    Route::get('stock_adjustment/api/search_colors', [App\Http\Controllers\StockAdjustmentController::class, 'searchColors'])->name('stock_adjustment.api.search_colors');
    Route::get('stock_adjustment/api/current-stock', [App\Http\Controllers\StockAdjustmentController::class, 'getCurrentStock'])->name('stock_adjustment.api.current_stock');
    Route::get('stock_adjustment/api/search-sub-products', [App\Http\Controllers\StockAdjustmentController::class, 'searchSubProducts'])->name('stock_adjustment.api.search_sub_products');

    Route::get('inside_report', [App\Http\Controllers\InsideReportController::class, 'inside_report'])->name('inside_report');

    Route::resource('inventory_type', App\Http\Controllers\InventoryTypeController::class);
    Route::post('inventory_type/change_status/{id}', [App\Http\Controllers\InventoryTypeController::class, 'change_status'])->name('inventory_type.change_status');

    Route::resource('sales_channel', App\Http\Controllers\SalesChannelController::class);
    Route::post('sales_channel/change_status/{id}', [App\Http\Controllers\SalesChannelController::class, 'change_status'])->name('sales_channel.change_status');

    Route::resource('user_roles', App\Http\Controllers\UserRoleController::class);
    Route::post('user_roles/change_status/{id}', [App\Http\Controllers\UserRoleController::class, 'change_status'])->name('user_roles.change_status');
    Route::get('user_permissions/api/get_permissions', [App\Http\Controllers\UserPermissionController::class, 'getPermissions'])->name('user_permissions.api.get_permissions');
    Route::resource('user_permissions', App\Http\Controllers\UserPermissionController::class);
    Route::post('user_permissions/change_status/{id}', [App\Http\Controllers\UserPermissionController::class, 'change_status'])->name('user_permissions.change_status');
    Route::resource('user_groups', App\Http\Controllers\UserGroupController::class);
    Route::post('user_groups/change_status/{id}', [App\Http\Controllers\UserGroupController::class, 'change_status'])->name('user_groups.change_status');
    Route::get('role_permissions', [App\Http\Controllers\RolePermissionController::class, 'index'])->name('role_permissions.index');
    Route::get('role_permissions/{roleId}', [App\Http\Controllers\RolePermissionController::class, 'getRolePermissions'])->name('role_permissions.show');
    Route::post('role_permissions', [App\Http\Controllers\RolePermissionController::class, 'store'])->name('role_permissions.store');
    Route::get('users/api/get_users', [App\Http\Controllers\UserController::class, 'getUsers'])->name('users.api.get_users');
    Route::resource('users', App\Http\Controllers\UserController::class);
    Route::post('users/change_status/{id}', [App\Http\Controllers\UserController::class, 'change_status'])->name('users.change_status');

    // Admin POS Daily Balance Permissions & History
    Route::get('admin/daily-balance', [App\Http\Controllers\DailyBalanceAdminController::class, 'index'])->name('admin.daily_balance.index');
    Route::get('admin/daily-balance/history', [App\Http\Controllers\DailyBalanceAdminController::class, 'getHistory'])->name('admin.daily_balance.history');
    Route::post('admin/daily-balance/permissions/{userId}', [App\Http\Controllers\DailyBalanceAdminController::class, 'toggleUserPermission'])->name('admin.daily_balance.toggle_permission');

    // Admin Online & POS Returns / Refunds Management (Phase 2)
    Route::prefix('returns')->name('admin.returns.')->group(function () {
        Route::get('/', [App\Http\Controllers\AdminOrderReturnController::class, 'index'])->name('index');
        Route::get('/api/list', [App\Http\Controllers\AdminOrderReturnController::class, 'list'])->name('api.list');
        Route::get('/create/{orderId}', [App\Http\Controllers\AdminOrderReturnController::class, 'create'])->name('create');
        Route::post('/store/{orderId}', [App\Http\Controllers\AdminOrderReturnController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\AdminOrderReturnController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [App\Http\Controllers\AdminOrderReturnController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [App\Http\Controllers\AdminOrderReturnController::class, 'reject'])->name('reject');
        Route::post('/{id}/cancel', [App\Http\Controllers\AdminOrderReturnController::class, 'cancel'])->name('cancel');
        Route::post('/{id}/quote-label', [App\Http\Controllers\AdminOrderReturnController::class, 'quoteReturnLabel'])->name('quote-label');
        Route::post('/{id}/create-label', [App\Http\Controllers\AdminOrderReturnController::class, 'createReturnLabel'])->name('create-label');
        Route::post('/{id}/resend-label-email', [App\Http\Controllers\AdminOrderReturnController::class, 'resendLabelEmail'])->name('resend-label-email');
        Route::post('/{id}/manual-tracking', [App\Http\Controllers\AdminOrderReturnController::class, 'recordManualTracking'])->name('manual-tracking');
        Route::post('/{id}/receive-inspect', [App\Http\Controllers\AdminOrderReturnController::class, 'receiveAndInspect'])->name('receive-inspect');
        Route::post('/{id}/complete-refund', [App\Http\Controllers\AdminOrderReturnController::class, 'completeRefund'])->name('complete-refund');
        Route::get('/{id}/label/view', [App\Http\Controllers\AdminOrderReturnController::class, 'viewReturnLabel'])->name('label.view');
        Route::get('/{id}/proofs/{proofId}', [App\Http\Controllers\AdminOrderReturnController::class, 'viewProof'])->name('proof.view');
    });

    Route::resource('email_templates', App\Http\Controllers\EmailTemplateController::class);
    Route::get('email_templates/{id}/preview', [App\Http\Controllers\EmailTemplateController::class, 'preview'])->name('email_templates.preview');
    Route::post('email_templates/change_status/{id}', [App\Http\Controllers\EmailTemplateController::class, 'change_status'])->name('email_templates.change_status');
    Route::get('email_template/get_users/{templateId}', [App\Http\Controllers\EmailTemplateController::class, 'get_email_template_users'])->name('email_template.get_users');
    Route::post('email_template/update_users/{templateId}', [App\Http\Controllers\EmailTemplateController::class, 'update_email_template_users'])->name('email_template.update_users');

    // Notifications (User Inbox & Actions)
    Route::get('notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/list', [App\Http\Controllers\NotificationController::class, 'getNotifications'])->name('notifications.list');
    Route::get('notifications/initial-count', [App\Http\Controllers\NotificationController::class, 'initialCount'])->name('notifications.initial_count');
    Route::get('notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('notifications.unread_count');
    Route::get('notifications/data/{id}', [App\Http\Controllers\NotificationController::class, 'getNotificationData'])->name('notifications.data');
    Route::post('notifications/mark-as-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark_read');
    Route::post('notifications/mark-as-unread', [App\Http\Controllers\NotificationController::class, 'markAsUnread'])->name('notifications.mark_unread');
    Route::post('notifications/{id}/toggle-star', [App\Http\Controllers\NotificationController::class, 'toggleStar'])->name('notifications.toggle_star');
    Route::delete('notifications/{id}', [App\Http\Controllers\NotificationController::class, 'delete'])->name('notifications.delete');

    // Notification Settings (Templates & Recipient Assignment)
    Route::get('notifications/settings', [App\Http\Controllers\NotificationController::class, 'settingsIndex'])->name('notification_settings.index');
    Route::get('notifications/settings/templates', [App\Http\Controllers\NotificationController::class, 'getTemplatesData'])->name('notification_templates.table_data');
    Route::post('notifications/settings/templates', [App\Http\Controllers\NotificationController::class, 'storeTemplate'])->name('notification_templates.store');
    Route::get('notifications/settings/templates/{id}/preview', [App\Http\Controllers\NotificationController::class, 'previewTemplate'])->name('notification_templates.preview');
    Route::get('notifications/settings/templates/{id}/edit', [App\Http\Controllers\NotificationController::class, 'editTemplate'])->name('notification_templates.edit');
    Route::post('notifications/settings/templates/{id}/update', [App\Http\Controllers\NotificationController::class, 'updateTemplate'])->name('notification_templates.update');
    Route::delete('notifications/settings/templates/{id}', [App\Http\Controllers\NotificationController::class, 'destroyTemplate'])->name('notification_templates.destroy');
    Route::post('notifications/settings/templates/change-status', [App\Http\Controllers\NotificationController::class, 'changeTemplateStatus'])->name('notification_templates.change_status');
    Route::get('notifications/settings/templates/{id}/users', [App\Http\Controllers\NotificationController::class, 'getTemplateUsers'])->name('notification_templates.get_users');
    Route::post('notifications/settings/templates/users/toggle', [App\Http\Controllers\NotificationController::class, 'toggleTemplateUsers'])->name('notification_templates.toggle_users');
    
    // Shipping Labels
    Route::resource('shipping_labels', App\Http\Controllers\ShippingLabelController::class);
    Route::post('shipping_labels/export_shippo_csv', [App\Http\Controllers\ShippingLabelController::class, 'export_shippo_csv'])->name('shipping_labels.export_shippo_csv');
    Route::get('shipping_labels/api/fullfill/{orderId}', [App\Http\Controllers\ShippingLabelController::class, 'fullfillShipment'])->name('shipping_labels.api.fullfill');

    // USPS Shipment Creation & Label Management
    Route::get('usps/create_shipment/{order_id}', [App\Http\Controllers\USPSController::class, 'createShipment'])->name('usps.create_shipment');
    Route::post('usps/create_shipments', [App\Http\Controllers\USPSController::class, 'createShipmentsBulk'])->name('usps.create_shipments_bulk');

    Route::get('usps/import-labels', [App\Http\Controllers\USPSController::class, 'showImportForm'])->name('usps.labels.import');
    Route::post('usps/import-labels', [App\Http\Controllers\USPSController::class, 'import'])->name('usps.labels.import.store');
    Route::post('usps/import-labels/save', [App\Http\Controllers\USPSController::class, 'saveImportedLabels'])->name('usps.labels.import.save');

    Route::post('usps/create_label', [App\Http\Controllers\USPSController::class, 'createLabel'])->name('usps.create_label');
    Route::get('usps/labels/manage-selected', [App\Http\Controllers\USPSController::class, 'bulkLabelManagerPage'])->name('usps.label.bulk-manage');
    Route::post('usps/labels/bulk-create', [App\Http\Controllers\USPSController::class, 'bulkCreateLabels'])->name('usps.label.bulk-create');
    Route::post('usps/labels/bulk-download', [App\Http\Controllers\USPSController::class, 'bulkDownloadLabels'])->name('usps.label.bulk-download');
    Route::post('usps/labels/bulk-print', [App\Http\Controllers\USPSController::class, 'bulkPrintLabels'])->name('usps.label.bulk-print');
    Route::get('usps/labels/{id}/manage', [App\Http\Controllers\USPSController::class, 'labelManagerPage'])->name('usps.label.manage');
    Route::get('usps/labels/{id}/manager-data', [App\Http\Controllers\USPSController::class, 'labelManagerData'])->name('usps.label.manager-data');
    Route::post('usps/labels/{id}/save-draft', [App\Http\Controllers\USPSController::class, 'saveDraftLabel'])->name('usps.label.save-draft');
    Route::post('usps/labels/{id}/quote', [App\Http\Controllers\USPSController::class, 'quoteLabelPostage'])->name('usps.label.quote');
    Route::get('usps/labels/{id}/view', [App\Http\Controllers\USPSController::class, 'viewLabel'])->name('usps.label.view');
    Route::get('usps/labels/{id}/download', [App\Http\Controllers\USPSController::class, 'downloadLabel'])->name('usps.label.download');
    Route::get('usps/labels/{id}/print', [App\Http\Controllers\USPSController::class, 'printLabel'])->name('usps.label.print');
    Route::post('usps/labels/{id}/edit', [App\Http\Controllers\USPSController::class, 'editPurchasedLabel'])->name('usps.label.edit');
    Route::post('usps/labels/{id}/reprint', [App\Http\Controllers\USPSController::class, 'reprintLabel'])->name('usps.label.reprint');
    Route::post('usps/labels/{id}/cancel-refund', [App\Http\Controllers\USPSController::class, 'cancelOrRefundLabel'])->name('usps.label.cancel-refund');
    Route::post('usps/labels/{id}/replace', [App\Http\Controllers\USPSController::class, 'prepareReplacementLabel'])->name('usps.label.replace');
    Route::post('usps/labels/{id}/review/recover', [App\Http\Controllers\USPSController::class, 'recoverReviewRequiredLabel'])->name('usps.label.review-recover');
    Route::post('usps/labels/{id}/review/cancel-refund', [App\Http\Controllers\USPSController::class, 'cancelReviewRequiredLabel'])->name('usps.label.review-cancel-refund');

    // Packing Slips
    Route::resource('packing_slips', App\Http\Controllers\PackingSlipController::class);
    Route::get('packing_slip/download_packing_slip', [App\Http\Controllers\PackingSlipController::class, 'download_packing_slip'])->name('packing_slip.download_packing_slip');

    // Sales Channel Sub Products
    Route::get('sales_channel/{salesChannelId}/sub_products', [App\Http\Controllers\SalesChannelSubProductController::class, 'index'])->name('sales_channel.sub_products.index');
    Route::post('sales_channel/{salesChannelId}/sub_products', [App\Http\Controllers\SalesChannelSubProductController::class, 'store'])->name('sales_channel.sub_products.store');
    Route::get('sales_channel/sub_products/{id}/edit', [App\Http\Controllers\SalesChannelSubProductController::class, 'edit'])->name('sales_channel.sub_products.edit');
    Route::put('sales_channel/sub_products/{id}', [App\Http\Controllers\SalesChannelSubProductController::class, 'update'])->name('sales_channel.sub_products.update');
    Route::delete('sales_channel/sub_products/{id}', [App\Http\Controllers\SalesChannelSubProductController::class, 'destroy'])->name('sales_channel.sub_products.destroy');
    Route::post('sales_channel/sub_products/change_status/{id}', [App\Http\Controllers\SalesChannelSubProductController::class, 'change_status'])->name('sales_channel.sub_products.change_status');
    Route::get('sales_channel/{salesChannelId}/sub_products/api/get_sub_products', [App\Http\Controllers\SalesChannelSubProductController::class, 'getSubProducts'])->name('sales_channel.sub_products.get_sub_products');

    Route::get('system_api/index', [App\Http\Controllers\SystemAPIController::class, 'index'])->name('system_api.index');
    Route::get('system_api/get_table_data', [App\Http\Controllers\SystemAPIController::class, 'get_table_data'])->name('system_api.get_table_data');
    Route::post('system_api/store', [App\Http\Controllers\SystemAPIController::class, 'store'])->name('system_api.store');
    Route::get('system_api/edit/{id}', [App\Http\Controllers\SystemAPIController::class, 'edit'])->name('system_api.edit');
    Route::post('system_api/update/{id}', [App\Http\Controllers\SystemAPIController::class, 'update'])->name('system_api.update');
    Route::post('system_api/change_status/{id}', [App\Http\Controllers\SystemAPIController::class, 'update'])->name('system_api.change_status');
    Route::get('system_api/delete/{id}', [App\Http\Controllers\SystemAPIController::class, 'delete'])->name('system_api.delete');

    // Product Display Details
    Route::get('product_display_settings', [App\Http\Controllers\ProductDisplayDetailController::class, 'index'])->name('product_display_settings.index');
    Route::get('product_display_settings/api/data', [App\Http\Controllers\ProductDisplayDetailController::class, 'getData'])->name('product_display_settings.api.data');
    Route::get('product_display_settings/api/sub_products', [App\Http\Controllers\ProductDisplayDetailController::class, 'getSubProducts'])->name('product_display_settings.api.sub_products');
    Route::post('product_display_settings/store', [App\Http\Controllers\ProductDisplayDetailController::class, 'store'])->name('product_display_settings.store');
    Route::get('product_display_settings/{id}', [App\Http\Controllers\ProductDisplayDetailController::class, 'show'])->name('product_display_settings.show');
    Route::get('product_display_settings/{id}/edit', [App\Http\Controllers\ProductDisplayDetailController::class, 'edit'])->name('product_display_settings.edit');
    Route::post('product_display_settings/update/{id}', [App\Http\Controllers\ProductDisplayDetailController::class, 'update'])->name('product_display_settings.update');
    Route::delete('product_display_settings/delete/{id}', [App\Http\Controllers\ProductDisplayDetailController::class, 'destroy'])->name('product_display_settings.delete');

    Route::get('quickbooks/connect', [App\Http\Controllers\QuickBooksController::class, 'connect']);
    Route::get('quickbooks/callback', [App\Http\Controllers\QuickBooksController::class, 'callback']);
    Route::get('import-to-quickbooks', [App\Http\Controllers\QuickBooksController::class, 'importToQuickBooks'])->name('quickbooks.import_to_quickbooks');
    Route::post('quickbooks/import-sales-receipt', [App\Http\Controllers\QuickBooksController::class, 'importSalesReceipt'])->name('quickbooks.import_sales_receipt');

});

Route::get('/pos-login', [App\Http\Controllers\PosLoginController::class, 'showLogin'])->name('pos.login');
    Route::post('/pos-login', [App\Http\Controllers\PosLoginController::class, 'login'])->name('pos.login.post');

    Route::middleware(['auth', 'pos.access'])->group(function () {

        Route::get('/pos/dashboard', [App\Http\Controllers\PosController::class, 'posDashboard'])->name('posDashboard');
        Route::get('/search-products', [App\Http\Controllers\PosController::class, 'searchPosProducts'])->name('searchPosProducts');

        Route::post('/save-draft', [App\Http\Controllers\PosController::class, 'saveDraft'])->name('saveDraft');
        Route::get('/savedDraft', [App\Http\Controllers\PosController::class, 'savedDraft'])->name('savedDraft');
        Route::get('/pos/draft/{id}', [App\Http\Controllers\PosController::class, 'loadDraft'])->name('pos.loadDraft');

        Route::get('/pos/products', [App\Http\Controllers\PosController::class, 'posProducts'])->name('posProducts');

        Route::get('/pos/customer', [App\Http\Controllers\PosController::class, 'posCustomer'])->name('posCustomer');
        Route::post('createPosCustomers', [App\Http\Controllers\PosController::class, 'createPosCustomers'])->name('createPosCustomers');
        Route::post('updatePosCustomers', [App\Http\Controllers\PosController::class, 'updatePosCustomers'])->name('updatePosCustomers');
        Route::get('getPosCustomerDetails/{id}', [App\Http\Controllers\PosController::class, 'getPosCustomerDetails'])->name('getPosCustomerDetails');

        Route::get('/search-barcode', [App\Http\Controllers\PosController::class, 'searchBarcode'])->name('searchBarcode');
        Route::get('/barcode-suggestions',[App\Http\Controllers\PosController::class, 'barcodeSuggestions'])->name('barcodeSuggestions');

        Route::post('/place-pos-order', [App\Http\Controllers\PosController::class, 'placePosOrder'])->name('placePosOrder');
        Route::get('/pos/sales-tax-rate', [App\Http\Controllers\PosController::class, 'getPosSalesTaxRate'])->name('pos.salesTaxRate');

        Route::post('/send-e-bill', [App\Http\Controllers\PosController::class, 'sendEBill'])->name('sendEBill');

        Route::get('/posOrder', [App\Http\Controllers\PosOrderController::class, 'posOrder'])->name('posOrder');
        Route::get('/pos/order-details/{id}', [App\Http\Controllers\PosOrderController::class, 'getOrderDetails'])->name('getOrderDetails');

        Route::get('/pos/orders/{id}/return', [App\Http\Controllers\PosOrderReturnController::class, 'create'])->name('posOrder.return.create');
        Route::post('/pos/orders/{id}/return/preview', [App\Http\Controllers\PosOrderReturnController::class, 'preview'])->name('posOrder.return.preview');
        Route::post('/pos/orders/{id}/return/process', [App\Http\Controllers\PosOrderReturnController::class, 'store'])->name('posOrder.return.process');
        Route::get('/pos/returns/{returnId}/receipt', [App\Http\Controllers\PosOrderReturnController::class, 'receipt'])->name('posOrder.return.receipt');
        Route::post('/pos/returns/{returnId}/send-ebill', [App\Http\Controllers\PosOrderReturnController::class, 'sendEBill'])->name('posOrder.return.sendEBill');

        Route::get('/reports', [App\Http\Controllers\PosReportController::class, 'posReports'])->name('posReports');
        Route::get('/pos/reports/orders', [App\Http\Controllers\PosReportController::class, 'getPosOrders'])->name('posReports.orders');
        Route::get('/pos/reports/summary', [App\Http\Controllers\PosReportController::class, 'posReportsSummary'])->name('posReports.summary');
        Route::get('/pos/reports/analytics', [App\Http\Controllers\PosReportController::class, 'getPosAnalytics'])->name('posReports.charts');

        Route::get('/daily-balance', [App\Http\Controllers\PosDailyBalanceController::class, 'index'])->name('dailyBalance');
        Route::get('/daily-balance/status', [App\Http\Controllers\PosDailyBalanceController::class, 'status'])->name('dailyBalance.status');
        Route::post('/daily-balance/open', [App\Http\Controllers\PosDailyBalanceController::class, 'open'])->name('dailyBalance.open');
        Route::post('/daily-balance/close', [App\Http\Controllers\PosDailyBalanceController::class, 'close'])->name('dailyBalance.close');

        Route::get('/pos/reports/export',[App\Http\Controllers\PosReportController::class,'exportPosReport'])->name('posReports.export');

    });

    // Route::middleware('auth')->group(function () {

    //     Route::get('/dashboard', [App\Http\Controllers\PosController::class, 'posDashboard'])->name('pos.dashboard');

        Route::get('/pos-logout', [App\Http\Controllers\PosLoginController::class, 'logout'])->name('pos.logout');
    // });


// Testing Routes
Route::get('/usps-test', function () {

    $response = Http::asForm()->post(
        config('services.usps.base_url').'/oauth2/v3/token',
        [
            'grant_type' => 'client_credentials',
            'client_id' => config('services.usps.consumer_key'),
            'client_secret' => config('services.usps.consumer_secret'),
        ]
    );

    dd(
        $response->status(),
        $response->body()
    );
});

Route::get('test_order_customer_mail/{orderId}', [App\Http\Controllers\TestingController::class, 'test_order_customer_mail']);

// Signed public route allowing customers to download their USPS Return Shipping Label PDF from email
Route::get('returns/{id}/label/download', [App\Http\Controllers\AdminOrderReturnController::class, 'customerDownloadReturnLabel'])
    ->middleware('signed')
    ->name('returns.label.customer-download');
