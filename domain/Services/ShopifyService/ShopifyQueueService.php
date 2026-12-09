<?php

namespace domain\Services\ShopifyService;

use App\Models\{InventoryTransactionLog, ShopifyInventorySyncJob, ShopifyStockMatch, ShopifyWebhookEvent};
use App\Services\ShopifySyncService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ShopifyQueueService
{
    public function __construct(private ShopifySyncService $sync, private ShopifyOrderService $orders)
    {
    }

    public function capture(InventoryTransactionLog $log): void
    {
        // Capture in the caller's stock transaction, not after commit.
        if (!$log->qty_change || !in_array($log->reference_type, ['orders', 'pos_orders', 'stock_adjustments'], true)) return;
        if ($log->reference_type === 'stock_adjustments' && str_contains(strtolower($log->note ?? ''), 'synced from shopify')) return;

        $target = hash('sha256', implode('|', [$log->sub_product_id, $log->inventory_type_id, $log->size_id, $log->color_master_id ?? 'null']));
        $mapping = ShopifyStockMatch::where('target_key', $target)->whereNotNull('outbound_enabled_at')->first();
        if (!$mapping) return;
        $product = DB::table('shopify_product_matches')->where('id', $mapping->product_match_id)->first();
        if (!$product) throw new RuntimeException('Shopify stock mapping has no product.');
        ShopifyInventorySyncJob::firstOrCreate(['transaction_log_id' => $log->id], [
            'store' => $product->store, 'stock_match_id' => $mapping->id, 'delta' => $log->qty_change,
            'idempotency_key' => hash('sha256', $product->store.'|stock-log|'.$log->id),
        ]);
    }

    public function process(int $limit = 20): void
    {
        if (!config('services.shopify.automatic_sync')) return;
        $store = $this->sync->api->store();
        $lock = Cache::lock('shopify-worker:'.hash('sha256', $store), 1800);
        if (!$lock->get()) return;
        try {
            $events = ShopifyWebhookEvent::where('store', $store)->whereIn('status', ['pending', 'retry'])
                ->where(fn ($q) => $q->whereNull('next_attempt_at')->orWhere('next_attempt_at', '<=', now()))
                ->oldest('id')->limit($limit)->get();
            foreach ($events as $event) $this->processEvent($event);

            $jobs = ShopifyInventorySyncJob::where('store', $store)->whereIn('status', ['pending', 'retry'])
                ->where(fn ($q) => $q->whereNull('next_attempt_at')->orWhere('next_attempt_at', '<=', now()))
                ->oldest('id')->limit($limit)->get();
            foreach ($jobs as $job) $this->processJob($job);
        } finally {
            $lock->release();
        }
    }

    private function processEvent(ShopifyWebhookEvent $event): void
    {
        if (in_array($event->topic, ['orders/cancelled', 'refunds/create', 'orders/updated', 'inventory_levels/update', 'products/update'], true)) {
            $event->status = 'review';
            $event->last_error = 'Review changes before applying any additional stock movement.';
            $event->save();
            return;
        }

        try {
            if (!$event->order_gid) throw new RuntimeException('Missing order reference.');
            $this->orders->import($event->order_gid, true);
            $event->status = 'imported';
            $event->last_error = null;
            $event->next_attempt_at = null;
            $event->save();
        } catch (\Throwable $e) {
            $this->retry($event, $e);
        }
    }

    private function processJob(ShopifyInventorySyncJob $job): void
    {
        // Preserve ordering per stock destination, including jobs awaiting review.
        if (ShopifyInventorySyncJob::where('stock_match_id', $job->stock_match_id)
            ->where('id', '<', $job->id)->where('status', '!=', 'completed')->exists()) return;
        try {
            $mapping = ShopifyStockMatch::findOrFail($job->stock_match_id);
            if (!$mapping->outbound_enabled_at || $mapping->paused_at) return;
            if ($job->first_attempt_at && $job->first_attempt_at->lt(now()->subHours(20))) {
                $job->status = 'review';
                $job->last_error = 'Idempotency retry window exceeded. Verify the Shopify adjustment before proceeding.';
                $job->save();
                return;
            }
            if (!$job->request_data) {
                $variant = $this->sync->api->query('query($id:ID!,$location:ID!){productVariant(id:$id){product{status} inventoryItem{id tracked inventoryLevel(locationId:$location){quantities(names:["available"]){quantity}}}}}',
                    ['id' => $mapping->variant_gid, 'location' => $mapping->location_gid])['productVariant'] ?? null;
                $item = $variant['inventoryItem'] ?? null;
                $quantity = $item['inventoryLevel']['quantities'][0]['quantity'] ?? null;
                if (($variant['product']['status'] ?? null) !== 'ACTIVE' || !($item['tracked'] ?? false) || !is_int($quantity)) {
                    throw new RuntimeException('Active tracked Shopify inventory is unavailable.');
                }
                if ($quantity + $job->delta < 0) throw new RuntimeException('Shopify stock is insufficient. Review stock movements.');
                // Persist the exact request before network I/O; retries must reuse it.
                $job->request_data = [
                    'name' => 'available', 'reason' => 'correction',
                    'referenceDocumentUri' => 'encore://inventory/transactions/'.$job->transaction_log_id,
                    'changes' => [['inventoryItemId' => $item['id'], 'locationId' => $mapping->location_gid,
                        'delta' => $job->delta, 'changeFromQuantity' => $quantity]],
                ];
                $job->first_attempt_at = now();
                $job->save();
            }
            $this->sync->api->adjust($job->request_data, $job->idempotency_key);
            $job->status = 'completed';
            $job->last_error = null;
            $job->next_attempt_at = null;
            $job->save();
        } catch (\Throwable $e) {
            $this->retry($job, $e);
        }
    }

    private function retry($row, \Throwable $e): void
    {
        report($e);
        $row->attempts = $row->attempts + 1;
        $row->status = $row->attempts >= 5 ? 'review' : 'retry';
        $row->next_attempt_at = now()->addMinutes(min(60, 2 ** $row->attempts));
        $row->last_error = get_class($e) === RuntimeException::class ? substr($e->getMessage(), 0, 500) : 'Processing failed. Check application logs.';
        $row->save();
    }
}
