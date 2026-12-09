<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShopifyWebhookEvent;
use App\Services\ShopifyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopifyWebhookController extends Controller
{
    public function receive(Request $request, ShopifyService $shopify)
    {
        $secret = (string) config('services.shopify.client_secret');
        $body = $request->getContent();
        $signature = (string) $request->header('X-Shopify-Hmac-Sha256');
        if ($secret === '' || !hash_equals(base64_encode(hash_hmac('sha256', $body, $secret, true)), $signature)) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $store = strtolower((string) $request->header('X-Shopify-Shop-Domain'));
        if ($store !== $shopify->store()) return response()->json(['message' => 'Unknown store'], 403);

        $topic = (string) $request->header('X-Shopify-Topic');
        $eventId = (string) ($request->header('X-Shopify-Event-Id') ?: $request->header('X-Shopify-Webhook-Id'));
        if ($eventId === '' || strlen($eventId) > 191 || strlen($topic) > 100) {
            return response()->json(['message' => 'Invalid webhook headers'], 422);
        }

        $payload = json_decode($body, true);
        if (!is_array($payload)) return response()->json(['message' => 'Invalid payload'], 400);
        $allowed = ['orders/create', 'orders/paid', 'orders/updated', 'orders/cancelled', 'refunds/create', 'inventory_levels/update', 'products/update'];
        if (!in_array($topic, $allowed, true)) return response()->json(['status' => 'ignored']);

        // Order source is checked again from the Admin API before a future import.
        // No stock or order mutations are performed during webhook receipt.
        $orderId = str_starts_with($topic, 'orders/') ? ($payload['id'] ?? null) : ($payload['order_id'] ?? null);
        $status = str_starts_with($topic, 'orders/') && ($payload['source_name'] ?? null) !== 'pos' ? 'ignored_non_pos' : 'pending';
        $event = new ShopifyWebhookEvent([
            'store' => $store,
            'event_id' => $eventId,
            'event_key' => hash('sha256', $store.'|'.$topic.'|'.$eventId),
            'topic' => $topic,
            'status' => $status,
            'order_gid' => $orderId ? 'gid://shopify/Order/'.$orderId : null,
            'payload' => $payload,
        ]);
        $event->created_at = now();
        $event->updated_at = now();
        DB::table('shopify_webhook_events')->upsert($event->getAttributes() ? [$event->getAttributes()] : [], ['event_key'], ['event_key']);

        return response()->json(['status' => 'accepted']);
    }
}
