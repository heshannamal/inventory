<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\OrderReturnApiController;
use App\Http\Controllers\Api\SubscribersApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\PaymentApiController;
use App\Http\Controllers\Api\ProfileApiController;
use App\Http\Controllers\Api\NotificationApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// ── v1 User Authentication & Profile API ──────────────────────────────────────
Route::prefix('v1/auth')->group(function () {
    // Public user auth endpoints
    Route::post('/login', [AuthApiController::class, 'login']);
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/social-login', [AuthApiController::class, 'socialLogin']);

    // Trusted server-to-server customer sign-on using the existing product API credentials.
    Route::post('/direct-login', [AuthApiController::class, 'directLogin'])
        ->middleware(['throttle:30,1', 'api.token.auth:inventory_products_api']);

    // Authenticated user endpoints (maintains auth() and resolves user context)
    Route::middleware('api.user.auth')->group(function () {
        Route::post('/logout', [AuthApiController::class, 'logout']);
        Route::get('/me',      [AuthApiController::class, 'me']);
    });
});

// ── v1 Authenticated User With 'admin_data_api' key APIs ──────────────────────────────────────
Route::prefix('v1')->middleware('api.token.auth:admin_data_api')->group(function () {
    Route::get('/sales-channels', [ProductApiController::class, 'salesChannels']);
    Route::get('/inventory-types', [ProductApiController::class, 'inventoryTypes']);
    Route::post('/notifications/inventory-order-sent', [NotificationApiController::class, 'inventoryOrderSent']);
});

// ── v1 APIs With and Without Authenticated User With 'inventory_products_api' key ──────────────────────────────────────
Route::prefix('v1')->middleware('api.token.auth:inventory_products_api')->group(function () {
    Route::get('/get_countries', [ProfileApiController::class, 'get_countries']);
    Route::get('/get_main_categories', [ProductApiController::class, 'get_main_categories']);
    Route::get('/get_sports', [ProductApiController::class, 'get_sports']);
    Route::get('/get_product_categories', [ProductApiController::class, 'get_product_categories']);
    Route::get('/get_products', [ProductApiController::class, 'get_products']);
    Route::get('/get_product_options/{productId}', [ProductApiController::class, 'get_product_options']);
    Route::get('/get_catalog_products', [ProductApiController::class, 'get_catalog_products']);

    Route::post('/get_global_cart_count', [CartApiController::class, 'getGlobalCartCount']);
    Route::post('/global_cart_items', [CartApiController::class, 'globalCartItems']);
    Route::post('/add_to_cart', [CartApiController::class, 'addToCart']);
    Route::post('/get_cart_items', [CartApiController::class, 'getCartitems']);
    Route::get('/get_cart_item_by_id/{id}', [CartApiController::class, 'getCartitemById']);
    Route::post('/update_cart_by_id/{id}', [CartApiController::class, 'updateCartById']);
    Route::post('/update_cart/{id}', [CartApiController::class, 'updateCart']);
    Route::get('/remove_cart_item_by_id/{id}', [CartApiController::class, 'removeCartItemById']);

    Route::get('/products',       [ProductApiController::class, 'index']);
    Route::get('/products/{id}',  [ProductApiController::class, 'show']);

    Route::prefix('profile')->middleware('api.user.auth')->group(function () {
        Route::get('/get_cart_item_ids', [CartApiController::class, 'getCartitemIds']);
        Route::get('/get_customer_details', [ProfileApiController::class, 'get_customer_details']);
        Route::get('/get_payment_details', [PaymentApiController::class, 'getPaymentDetails']);
        Route::post('/update_billing_details', [PaymentApiController::class, 'updateBillingDetails']);
        Route::get('/order_summary', [ProfileApiController::class, 'order_summary']);
        Route::get('/order_history', [ProfileApiController::class, 'order_history']);
        Route::post('/update_profile', [ProfileApiController::class, 'update']);
        Route::get('/get_order_payment_details', [ProfileApiController::class, 'getOrderPaymentDetails']);
    });

    Route::prefix('orders')->middleware('api.user.auth')->group(function () {
        Route::post('/store', [OrderApiController::class, 'storeOrder']);
        Route::get('/get_customer_order_by_id/{id}', [OrderApiController::class, 'getCustomerOrderById']);
        Route::get('/get_receipt_details/{id}', [OrderApiController::class, 'getOrderReceiptDetails']);

        // Online Return Merchandise Authorization (RMA) Customer API
        Route::get('/{orderId}/returns', [OrderReturnApiController::class, 'index']);
        Route::post('/{orderId}/returns', [OrderReturnApiController::class, 'store']);
        Route::get('/returns/{returnId}', [OrderReturnApiController::class, 'show']);
        Route::post('/returns/{returnId}/cancel', [OrderReturnApiController::class, 'cancel']);
        Route::post('/returns/{returnId}/proofs', [OrderReturnApiController::class, 'uploadProofs']);
        Route::get('/returns/{returnId}/proofs/{proofId}', [OrderReturnApiController::class, 'viewProof']);
    });
});

// Health check endpoint (no authentication required)
// Route::get('/health', function () {
//     return response()->json([
//         'status'    => 'ok',
//         'timestamp' => now()->toISOString(),
//         'version'   => '1.0.0'
//     ]);
// });
