<?php

namespace domain\Services\ShopifyService;

use App\Models\{Order, OrderItem, OrderBillingDetail, OrderPaymentDetail, ShopifyOrderMatch, ShopifyStockMatch, MasterStock, SubProduct, User, PaymentMethod, SalesChannel, InventoryType, ShopifyWebhookEvent};
use App\Services\ShopifySyncService;
use Carbon\Carbon;
use domain\Facades\InventoryFacade\InventoryNoteFacade;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ShopifyOrderService
{
    public function __construct(private ShopifySyncService $sync)
    {
    }

    public function import(string $gid, bool $automatic = false): Order
    {
        $store = $this->sync->api->store();
        $key = hash('sha256', $store.'|'.$gid);
        $existing = Order::withTrashed()->where('external_order_key', $key)->first();
        if ($existing) {
            if ($existing->trashed()) throw new RuntimeException('The imported order was deleted. Administrator review required.');
            return $existing;
        }

        $remote = $this->fetchOrder($gid);
        if ($remote['sourceName'] !== 'pos') throw new RuntimeException('Only Shopify POS orders may be imported.');
        if ($remote['cancelledAt'] || $remote['displayFinancialStatus'] !== 'PAID' || $remote['displayFulfillmentStatus'] !== 'FULFILLED') {
            throw new RuntimeException('Only paid, fulfilled, non-cancelled POS sales are supported. Other orders require review.');
        }
        if ($remote['currencyCode'] !== 'USD') throw new RuntimeException('Only USD orders are supported by this import.');
        $location = $remote['retailLocation']['id'] ?? null;
        if (!$location) throw new RuntimeException('Shopify POS location is missing.');
        $created = Carbon::parse($remote['createdAt'])->setTimezone(config('app.timezone'));
        $lines = $remote['items'];
        if (!$lines) throw new RuntimeException('No order items found.');

        // Support only ordinary single-tender sales in this phase. Do not guess
        // payment types, charge cards, or import returns as new sales.
        $transactions = collect($remote['transactions'])->filter(fn ($t) =>
            $t['status'] === 'SUCCESS' && in_array($t['kind'], ['SALE', 'CAPTURE'], true))->values();
        if (count($remote['refunds']) || $transactions->count() !== 1) {
            throw new RuntimeException('Refunded or split-payment orders require manual review.');
        }
        $transaction = $transactions->first();
        $gateway = strtolower(trim($transaction['gateway'] ?? ''));
        $method = match ($gateway) {
            'cash' => 'cash',
            'shopify_payments', 'shopify payments' => 'card',
            default => throw new RuntimeException('Unsupported Shopify payment gateway. Review payment mapping.'),
        };
        $paymentId = $method === 'cash' ? 1 : 2;
        PaymentMethod::where('is_active', 1)->findOrFail($paymentId);
        $customer = User::where('name', 'Walk In')->firstOrFail();
        $total = $this->money($remote['totalPriceSet']);
        $tax = $this->money($remote['totalTaxSet']);
        $discount = $this->money($remote['totalDiscountsSet']);
        $shipping = $this->money($remote['totalShippingPriceSet']);
        $paid = $this->money($transaction['amountSet']);
        if (abs($paid - $total) > 0.005) throw new RuntimeException('Payment does not match the order total.');

        return DB::transaction(function () use ($remote, $lines, $gid, $store, $key, $created, $location, $customer, $paymentId, $method, $transaction, $total, $tax, $discount, $shipping, $paid, $automatic) {
            $existing = Order::withTrashed()->where('external_order_key', $key)->lockForUpdate()->first();
            if ($existing) {
                if ($existing->trashed()) throw new RuntimeException('Imported order was deleted.');
                return $existing;
            }
            $matches = $this->sync->matches()->get()->keyBy('id');
            $mapped = ShopifyStockMatch::whereIn('product_match_id', $matches->keys())
                ->where('location_gid', $location)
                ->whereIn('variant_gid', collect($lines)->pluck('variant.id')->filter()->unique())
                ->orderBy('id')->lockForUpdate()->get()->keyBy('variant_gid');
            $prepared = [];
            $subtotal = 0;
            $inventoryType = null;
            $channel = 2; // Encore Custom sales channel for Shopify POS orders.
            $stockDeltas = [];

            foreach ($lines as $line) {
                $variant = $line['variant']['id'] ?? null;
                $mapping = $mapped->get($variant);
                if (!$mapping || !$mapping->initialized_at) {
                    throw new RuntimeException('Every order item must have a verified initial stock mapping.');
                }
                $match = $matches->get($mapping->product_match_id);
                $product = SubProduct::where('active', 1)->findOrFail($match->sub_product_id);
                if (!$match->sales_channel_id) throw new RuntimeException('Missing sales channel mapping.');
                $inventoryType ??= (int) $mapping->inventory_type_id;
                if ($inventoryType !== (int) $mapping->inventory_type_id) {
                    throw new RuntimeException('Mixed local inventory types require review.');
                }
                $qty = (int) $line['quantity'];
                if ($qty < 1 || $qty !== (int) $line['currentQuantity']) throw new RuntimeException('Edited or invalid order item requires review.');
                $price = $this->money($line['originalUnitPriceSet']);
                $subtotal += $price * $qty;
                $historical = $created->lte($mapping->initialized_at);
                if ($automatic && (!$mapping->sync_requested_at || !$mapping->outbound_enabled_at || $mapping->paused_at)) {
                    throw new RuntimeException('Automatic import requires active synchronization for every order item.');
                }
                if ($automatic && ($historical || $created->lte($mapping->outbound_enabled_at))) throw new RuntimeException('Orders before automatic cutover require manual review.');
                if (!$historical && (!$mapping->sync_requested_at || $mapping->paused_at)) {
                    throw new RuntimeException('Request synchronization for all post-baseline variants before importing.');
                }
                if (!$historical) {
                    // Manual reconciliation after the sale can already include it.
                    // Require review instead of silently deducting twice.
                    if (DB::table('shopify_sync_activities')->where('store', $store)
                            ->whereIn('action', ['stock_sync', 'stock_resync'])
                            ->where('created_at', '>=', $created)
                            ->where('details->variant', $variant)->where('details->location', $location)->exists()) {
                        throw new RuntimeException('A later stock reconciliation may already include this sale. Review before importing.');
                    }
                    $stocks = MasterStock::where('sub_product_id', $product->id)
                        ->where('inventory_type_id', $mapping->inventory_type_id)
                        ->where('size_id', $mapping->size_id)
                        ->where('color_master_id', $mapping->color_master_id)->lockForUpdate()->get();
                    if ($stocks->count() !== 1) throw new RuntimeException('Missing or duplicate destination stock.');
                    $stock = $stocks->first();
                    $stockDeltas[$stock->id] = ($stockDeltas[$stock->id] ?? 0) + $qty;
                    if ((int) $stock->stock_qty < $stockDeltas[$stock->id]) throw new RuntimeException('Insufficient local stock. Review pending stock movements.');
                }
                $prepared[] = ['mapping' => $mapping, 'product' => $product, 'qty' => $qty, 'price' => $price];
            }

            InventoryType::where('is_active', 1)->findOrFail($inventoryType);
            SalesChannel::where('is_active', 1)->findOrFail($channel);
            if (abs(round($subtotal - $discount + $tax + $shipping, 2) - $total) > 0.01) {
                throw new RuntimeException('Order totals do not reconcile. Tax-inclusive, tip or edited orders require review.');
            }

            $order = new Order([
                'user_id' => $customer->id, 'inventory_type_id' => $inventoryType,
                'sales_channel_id' => $channel, 'sub_total' => $subtotal,
                'items_count' => array_sum(array_column($prepared, 'qty')),
                'payment_status' => 1, 'payment_method_id' => $paymentId,
                'fulfillment_status' => 1, 'shipping_method_id' => 1,
                'sales_tax' => $tax, 'other_fee' => $shipping,
                'discount_amount' => $discount, 'invoice_total' => $total,
                'balance_invoice' => $total, 'processing_fee' => 0, 'paid_amount' => $paid,
                'refunded_amount' => 0, 'return_status' => 'none',
                'payment_method' => $method,
                'order_source' => 'shopify_pos', 'external_order_number' => $remote['name'],
                'external_order_key' => $key,
            ]);
            $order->created_at = $created;
            $order->updated_at = now();
            $order->save();

            $billing = OrderBillingDetail::create([
                'order_id' => $order->id, 'user_id' => $customer->id, 'first_name' => 'Walk In',
            ]);
            OrderPaymentDetail::create([
                'order_id' => $order->id, 'order_billing_detail_id' => $billing->id,
                'payment_method_id' => $paymentId, 'sub_total' => $subtotal,
                'shipping_fee' => $shipping, 'sales_tax' => $tax, 'invoice_total' => $total,
                'processing_fee' => 0, 'paid_amount' => $paid, 'transaction_response_code' => 1,
            ]);

            foreach ($prepared as $item) {
                $mapping = $item['mapping'];
                OrderItem::create([
                    'order_id' => $order->id, 'inventory_type_id' => $inventoryType,
                    'sales_channel_id' => $channel, 'product_id' => $item['product']->parent_product_id,
                    'sub_product_id' => $item['product']->id, 'size_id' => $mapping->size_id,
                    'color_master_id' => $mapping->color_master_id, 'quantity' => $item['qty'],
                    'unit_price' => $item['price'], 'total_price' => $item['price'] * $item['qty'], 'is_active' => 1,
                ]);
            }

            foreach ($stockDeltas as $id => $qty) {
                $stock = MasterStock::lockForUpdate()->findOrFail($id);
                $before = (int) $stock->stock_qty;
                $stock->stock_qty = $before - $qty;
                $stock->save();
                InventoryNoteFacade::logTransaction(
                    InventoryNoteFacade::getTransactionTypeId('pos_sale'), $stock, $before,
                    $before - $qty, -$qty, $order->id, 'shopify_pos_orders', 'Shopify POS '.$remote['name']
                );
            }

            ShopifyOrderMatch::create(['store' => $store, 'order_gid' => $gid, 'source_key' => $key,
                'order_id' => $order->id, 'shopify_created_at' => $created]);
            ShopifyWebhookEvent::where('store', $store)->where('order_gid', $gid)
                ->whereIn('topic', ['orders/create', 'orders/paid'])->where('status', 'pending')->update(['status' => 'imported']);
            $this->sync->activity('pos_order_import', 'Shopify POS order imported', [
                'shopify_order' => $gid, 'order_id' => $order->id, 'stock_deductions' => $stockDeltas,
            ]);
            return $order;
        }, 3);
    }

    private function money(array $set): float
    {
        if (($set['shopMoney']['currencyCode'] ?? null) !== 'USD') {
            throw new RuntimeException('Unsupported order currency.');
        }
        return round((float) $set['shopMoney']['amount'], 2);
    }

    private function fetchOrder(string $gid): array
    {
        $after = null;
        $items = [];
        $seen = [];
        do {
            $order = $this->sync->api->query('query($id:ID!,$after:String){
                order(id:$id){id name sourceName createdAt cancelledAt currencyCode displayFinancialStatus displayFulfillmentStatus
                retailLocation{id} refunds{id}
                totalPriceSet{shopMoney{amount currencyCode}} totalTaxSet{shopMoney{amount currencyCode}}
                totalDiscountsSet{shopMoney{amount currencyCode}} totalShippingPriceSet{shopMoney{amount currencyCode}}
                transactions(first:100){id kind status gateway amountSet{shopMoney{amount currencyCode}}}
                lineItems(first:100,after:$after){nodes{id quantity currentQuantity variant{id} originalUnitPriceSet{shopMoney{amount currencyCode}}} pageInfo{hasNextPage endCursor}}
                }}', ['id' => $gid, 'after' => $after])['order'] ?? throw new RuntimeException('Shopify order not found.');
            foreach ($order['lineItems']['nodes'] as $line) $items[$line['id']] = $line;
            if (!$order['lineItems']['pageInfo']['hasNextPage']) break;
            $after = $order['lineItems']['pageInfo']['endCursor'];
            if (!$after || isset($seen[$after])) throw new RuntimeException('Invalid Shopify order pagination.');
            $seen[$after] = true;
        } while (true);
        $order['items'] = array_values($items);
        return $order;
    }
}
