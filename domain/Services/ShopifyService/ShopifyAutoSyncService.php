<?php

namespace domain\Services\ShopifyService;

use App\Models\{ShopifyAutoMovement, ShopifyAutoSyncLog, ShopifySyncSetting, InventoryTransactionLog};
use App\Services\ShopifySyncService;
use App\Models\{MasterStock, StockAdjustment};
use domain\Facades\InventoryFacade\InventoryNoteFacade;
use Illuminate\Support\Facades\{Cache, DB};
use Illuminate\Support\Str;
use RuntimeException;

class ShopifyAutoSyncService
{
    public function __construct(private ShopifySyncService $sync, private ShopifyReadinessService $readiness, private ShopifyOrderService $orders)
    {
    }

    public function run(): bool
    {
        $store = null;
        $lock = null;
        $locked = false;
        $errors = 0;
        try {
            $store = $this->sync->api->store();
            $lock = Cache::lock('shopify.auto.'.hash('sha256',$store),7200);
            if (!($locked = $lock->get())) {
                $this->log($store,'run','pending','Skipped: another synchronization is in progress.');
                return true;
            }
            $this->log($store,'run','started','Hourly synchronization started.');
            $setting = $this->readiness->setting();
            if (!$setting?->automatic_sync) {
                $this->log($store,'run','skipped','Automatic synchronization is OFF.');
                return true;
            }
            if ($setting->log_start_id === null || !$setting->enabled_at) throw new RuntimeException('Automatic synchronization baseline missing. Turn automatic synchronization OFF then ON to initialize it.');
            $snapshot = $this->readiness->snapshot();
            if (!$snapshot['channelActive']) throw new RuntimeException('Encore Custom sales channel 2 is inactive.');

            $imported = 0;
            foreach ($snapshot['pendingOrders']->sortBy('createdAt') as $order) {
                if (!$this->enabled($setting) || $imported >= 100) break;
                try {
                    $id = $this->orders->import($order['id']);
                    $imported++;
                    $this->log($store,'pos_order','success',$order['name'].' imported as Encore #'.$id);
                } catch (\Throwable $e) {
                    $errors++;
                    $this->failure($store,'pos_order',$order['name'],$e);
                }
            }
            $snapshot = $this->readiness->snapshot();
            // Only defer inbound quantities which may belong to an unimported POS sale.
            $blocked = [];
            $unknownOrder = false;
            foreach ($snapshot['pendingOrders'] as $order) {
                try {
                    $blocked[] = $this->orders->fetch($order['id']);
                } catch (\Throwable $e) {
                    $unknownOrder = true;
                    $errors++;
                    $this->failure($store,'pos_order_lookup',$order['name'],$e);
                }
            }
            $this->capture($setting);
            $pending = ShopifyAutoMovement::where('store',$store)->where('status','!=','completed')->oldest('id')->get();
            $manual = DB::table('shopify_stock_matches')->whereIn('product_match_id',$this->sync->matches()->pluck('id'))->whereNotNull('manual_sync_plan')->pluck('id')->flip();
            foreach ($manual as $id=>$index) $this->log($store,'manual_stock','pending','Stock mapping #'.$id.' has a pending manual Shopify request. Retry it from the product screen.');
            $failed = [];
            $processed = 0;
            foreach ($pending as $movement) {
                if (!$this->enabled($setting)) break;
                if (isset($failed[$movement->stock_match_id]) || $manual->has($movement->stock_match_id)) continue;
                if ($processed >= 100) break;
                try {
                    $this->send($movement,$snapshot['comparison']);
                    $processed++;
                } catch (\Throwable $e) {
                    $failed[$movement->stock_match_id] = true;
                    $errors++;
                    $this->failure($store,'outbound_stock','Transaction #'.$movement->transaction_log_id,$e);
                }
            }
            $after = $this->readiness->snapshot();
            // A POS sale could have arrived while sending stock. Defer inbound until
            // its identity is known instead of treating the deduction as a correction.
            foreach ($after['pendingOrders']->whereNotIn('id',$snapshot['pendingOrders']->pluck('id')) as $order) {
                try { $blocked[] = $this->orders->fetch($order['id']); }
                catch (\Throwable $e) { $unknownOrder = true; $errors++; $this->failure($store,'pos_order_lookup',$order['name'],$e); }
            }
            $this->capture($setting);
            $pendingIds = ShopifyAutoMovement::where('store',$store)->where('status','!=','completed')->pluck('stock_match_id')->flip();
            $confirmed = 0;
            $waiting = 0;
            foreach ($after['comparison'] as $row) {
                if (!$this->enabled($setting)) break;
                if ($unknownOrder || !ShopifyAutoSyncPolicy::eligible($row,$blocked) || $pendingIds->has($row['mapping']->id) || $manual->has($row['mapping']->id)) continue;
                try {
                    if ($row['local'] !== $row['qty']) {
                        if ($this->reconcileRemote($setting,collect([$row]))) $confirmed++;
                        else $waiting++;
                    } else {
                        Cache::forget($this->observationKey($setting,$row['mapping']));
                    }
                } catch (\Throwable $e) {
                    $errors++;
                    $this->failure($store,'inbound_stock',$row['product']['title'].' / '.$row['title'],$e);
                }
            }
            if ($this->enabled($setting)) {
                try {
                    $errors += app(ShopifyProductExportService::class)->run($setting,$after);
                } catch (\Throwable $e) {
                    $errors++;
                    $this->failure($store,'product_export','Product export scan',$e);
                }
            }
            $this->readiness->invalidateCounts();
            $this->log($store,'run',$errors?'error':'success',sprintf(
                'Finished: %d inbound updates, %d awaiting confirmation, %d unmatched products, %d pending POS orders, %d outstanding local movements, %d errors. Unmatched records remain pending.',
                $confirmed,$waiting,$after['counts']['products'],$after['counts']['orders'],$pendingIds->count(),$errors
            ));
            return $errors === 0;
        } catch (\Throwable $e) {
            if ($store !== null) $this->failure($store,'run','Synchronization failed',$e);
            else report($e);
            return false;
        } finally {
            if ($locked) $lock->release();
        }
    }

    private function observationKey(ShopifySyncSetting $setting, $mapping): string
    {
        return 'shopify.inbound.v2.'.hash('sha256',$setting->store.'|'.$setting->enabled_at.'|'.$mapping->id);
    }

    private function failure(string $store,string $action,string $context,\Throwable $e): void
    {
        report($e);
        $message = $e instanceof RuntimeException && !($e instanceof \Illuminate\Database\QueryException)
            ? $e->getMessage() : class_basename($e).': see Laravel application log';
        $this->log($store,$action,'error',$context.': '.Str::limit($message,1000));
    }

    public function acknowledgeReconciliation(): void
    {
        $store = $this->sync->api->store();
        $lock = Cache::lock('shopify.auto.'.hash('sha256',$store),7200);
        if (!$lock->get()) throw new RuntimeException('Synchronization is currently processing.');
        try {
            if ($this->readiness->setting()?->automatic_sync) throw new RuntimeException('Turn automatic synchronization OFF first.');
            $comparison = $this->readiness->snapshot()['comparison']->filter(fn ($row)=>$row['mapped'] && $row['local']===$row['qty'])->keyBy(fn ($row)=>$row['mapping']->id);
            DB::transaction(function () use ($store,$comparison) {
                $rows = ShopifyAutoMovement::where('store',$store)->where('status','!=','completed')->lockForUpdate()->get();
                foreach ($rows as $row) {
                    if (!$comparison->has($row->stock_match_id)) throw new RuntimeException('Reconcile each outstanding movement destination first.');
                    $row->status = 'completed';
                    $row->error = 'Manually reconciled by administrator #'.auth()->id().'; not automatically replayed.';
                    $row->save();
                    $this->log($store,'manual_reconciliation','success','Transaction #'.$row->transaction_log_id.' manually reconciled by administrator #'.auth()->id());
                }
            });
        } finally {
            $lock->release();
        }
    }

    /**
     * Import a stable remote-only balance after POS orders and outbound movements
     * have been processed. Two observations reduce the chance of treating a
     * newly placed POS sale as an adjustment before its order becomes visible.
     */
    private function reconcileRemote(ShopifySyncSetting $setting, $comparison): bool
    {
        $ready = true;
        foreach ($comparison as $row) {
            $mapping = $row['mapping'];
            $key = $this->observationKey($setting,$mapping);
            if ($row['local'] === $row['qty']) {
                Cache::forget($key);
                continue;
            }
            $match = $this->sync->matches()->where('id',$mapping->product_match_id)->first();
            if (!$match || !$row['mapped'] || !is_int($row['qty']) || $row['qty'] < 0) {
                throw new RuntimeException('Invalid inbound stock mapping.');
            }
            $logs = fn () => InventoryTransactionLog::where('sub_product_id',$match->sub_product_id)
                ->where('inventory_type_id',$mapping->inventory_type_id)->where('size_id',$mapping->size_id)
                ->where('color_master_id',$mapping->color_master_id);
            $observed = ['local'=>$row['local'],'remote'=>$row['qty'],'target'=>$mapping->target_key,'log'=>(int)$logs()->max('id')];
            $previous = Cache::get($key);
            if (!is_array($previous) || ($previous['balance']??null) !== $observed) {
                Cache::put($key,['balance'=>$observed,'seen_at'=>now()->timestamp],now()->addHours(4));
                $ready = false;
                continue;
            }
            if (now()->timestamp - $previous['seen_at'] < 60) {
                $ready = false;
                continue;
            }
            if (!$this->enabled($setting)) return false;
            // Re-read this exact variant and location; never use a missing quantity as zero.
            $variant = $this->sync->api->query('query($id:ID!,$location:ID!){productVariant(id:$id){product{status} inventoryItem{tracked inventoryLevel(locationId:$location){quantities(names:["available"]){quantity}}}}}', ['id'=>$mapping->variant_gid,'location'=>$mapping->location_gid])['productVariant']??null;
            if (($variant['product']['status']??null)!=='ACTIVE' || !($variant['inventoryItem']['tracked']??false)
                || ($variant['inventoryItem']['inventoryLevel']['quantities'][0]['quantity']??null) !== $row['qty']) {
                Cache::forget($key);
                return false;
            }
            $this->capture($setting);
            if (ShopifyAutoMovement::where('store',$setting->store)->where('stock_match_id',$mapping->id)->where('status','!=','completed')->exists()) return false;

            $applied = DB::transaction(function () use ($setting,$mapping,$match,$row,$observed,$logs) {
                $active = ShopifySyncSetting::whereKey($setting->id)->where('automatic_sync',true)
                    ->where('enabled_at',$setting->enabled_at)->lockForUpdate()->first();
                if (!$active) return false;
                $saved = DB::table('shopify_stock_matches')->where('id',$mapping->id)->lockForUpdate()->first();
                if (!$saved || $saved->target_key !== $mapping->target_key || (int)$saved->product_match_id !== (int)$match->id) return false;
                $stocks = MasterStock::where('sub_product_id',$match->sub_product_id)
                    ->where('inventory_type_id',$mapping->inventory_type_id)->where('size_id',$mapping->size_id)
                    ->where('color_master_id',$mapping->color_master_id)->lockForUpdate()->get();
                if ($stocks->count() !== 1 || !$stocks->first()->is_active) throw new RuntimeException('Inbound stock destination is missing, inactive or duplicated.');
                $stock = $stocks->first();
                $before = (int)$stock->stock_qty;
                $qty = $row['qty'];
                if ($before !== $observed['local'] || (int)$logs()->max('id') !== $observed['log']) return false;
                $delta = $qty-$before;
                if (!$delta) return true;
                if (!$active->updated_by) throw new RuntimeException('Automatic synchronization requires an administrator attribution.');
                $reason = 'Automatically synced from Shopify ('.now()->format('Y-m-d H:i:s').')';
                $stock->stock_qty = $qty;
                $stock->save();
                $adjustment = StockAdjustment::create([
                    'inventory_type_id'=>$stock->inventory_type_id,'product_id'=>$stock->product_id,
                    'sub_product_id'=>$stock->sub_product_id,'size_id'=>$stock->size_id,
                    'color_master_id'=>$stock->color_master_id,'quantity'=>$delta,'unit_price'=>$stock->unit_price??0,
                    'reason'=>$reason,'created_by'=>$active->updated_by,
                ]);
                $log = InventoryNoteFacade::logTransaction(
                    InventoryNoteFacade::getTransactionTypeId($delta>0?'adjustment_add':'adjustment_deduct'),
                    $stock,$before,$qty,$delta,$adjustment->id,'stock_adjustments',$reason
                );
                $log->performed_by = $active->updated_by;
                $log->save();
                $this->sync->activity('automatic_stock_sync','Stock synchronized: '.$before.' → '.$qty,[
                    'variant'=>$mapping->variant_gid,'location'=>$mapping->location_gid,'sub_product_id'=>$stock->sub_product_id,
                    'inventory_type_id'=>$stock->inventory_type_id,'size_id'=>$stock->size_id,'color_master_id'=>$stock->color_master_id,
                    'before'=>$before,'after'=>$qty,'adjustment'=>$delta,'stock_adjustment_id'=>$adjustment->id,
                ]);
                $this->log($setting->store,'inbound_stock','success',$row['product']['title'].' / '.$row['title'].': '.$before.' → '.$qty);
                return true;
            },3);
            Cache::forget($key);
            if (!$applied) return false;
            $this->readiness->invalidateCounts();
        }
        return $ready;
    }

    private function enabled(ShopifySyncSetting $setting): bool
    {
        return ShopifySyncSetting::whereKey($setting->id)->where('automatic_sync',true)->where('enabled_at',$setting->enabled_at)->exists();
    }

    private function capture(ShopifySyncSetting $setting): void
    {
        if ($setting->log_start_id===null) throw new RuntimeException('Automatic synchronization baseline is missing.');
        $matches = $this->sync->matches()->where('sales_channel_id',2)->pluck('id');
        $mapped = DB::table('shopify_stock_matches')->whereIn('product_match_id',$matches)->get()->keyBy('target_key');
        // Scan the activation interval without advancing a high-water mark past uncommitted logs.
        InventoryTransactionLog::where('id','>',$setting->log_start_id)->where('qty_change','!=',0)
            ->whereIn('sub_product_id',$this->sync->matches()->where('sales_channel_id',2)->pluck('sub_product_id'))
            ->whereNotIn('id',ShopifyAutoMovement::select('transaction_log_id'))
            ->chunkById(250,function ($logs) use ($mapped,$setting) {
                foreach ($logs as $log) {
                    if ($log->reference_type==='shopify_pos_orders' || str_contains(strtolower($log->note??''),'synced from shopify')) continue;
                    $target = hash('sha256',implode('|',[$log->sub_product_id,$log->inventory_type_id,$log->size_id,$log->color_master_id??'null']));
                    $mapping = $mapped->get($target);
                    if (!$mapping || $mapping->manual_sync_plan) continue;
                    if ($mapping->outbound_start_id !== null ? $log->id <= $mapping->outbound_start_id
                        : $log->created_at->lt(\Carbon\Carbon::parse($mapping->created_at))) continue;
                    // Only established local sources are safe to replay. Unknown sources must be reviewed.
                    $supported = in_array($log->reference_type,['orders','pos_orders','stock_adjustments','inventory_orders'],true);
                    ShopifyAutoMovement::firstOrCreate(['transaction_log_id'=>$log->id],[
                        'store'=>$setting->store,'stock_match_id'=>$mapping->id,'delta'=>$log->qty_change,'request_key'=>(string)Str::uuid(),
                        'status'=>$supported?'pending':'unsupported','error'=>$supported?null:'Unsupported transaction source: '.$log->reference_type,
                    ]);
                }
            });
    }

    private function send(ShopifyAutoMovement $movement,$comparison): void
    {
        try {
            if ($movement->status==='unsupported') throw new RuntimeException($movement->error);
            $row = $comparison->first(fn ($row)=>(int)($row['mapping']->id??0)===(int)$movement->stock_match_id);
            if (!$row || !$row['mapped']) throw new RuntimeException('Stock destination no longer available.');
            if ($movement->attempted_at && $movement->attempted_at->lt(now()->subHours(20))) throw new RuntimeException('Uncertain stock request expired; verify manually.');
            if (!$movement->request_data) {
                $mapping = $row['mapping'];
                $variant = $this->sync->api->query('query($id:ID!,$location:ID!){productVariant(id:$id){product{status} inventoryItem{id tracked inventoryLevel(locationId:$location){quantities(names:["available"]){quantity}}}}}', ['id'=>$mapping->variant_gid,'location'=>$mapping->location_gid])['productVariant']??null;
                $item = $variant['inventoryItem']??null;
                $qty = $item['inventoryLevel']['quantities'][0]['quantity']??null;
                if (($variant['product']['status']??null)!=='ACTIVE' || !($item['tracked']??false) || !is_int($qty) || $qty+$movement->delta<0) throw new RuntimeException('Shopify stock unavailable or insufficient.');
                $movement->request_data = ['name'=>'available','reason'=>'correction','referenceDocumentUri'=>'encore://inventory/transactions/'.$movement->transaction_log_id,
                    'changes'=>[['inventoryItemId'=>$item['id'],'locationId'=>$mapping->location_gid,'delta'=>$movement->delta,'changeFromQuantity'=>$qty]]];
                $movement->attempted_at = now();
                $movement->save();
            }
            $this->sync->api->adjustInventory($movement->request_data,$movement->request_key);
            $movement->status='completed';
            $movement->error=null;
            $movement->save();
            $this->log($movement->store,'stock_movement','success','Transaction #'.$movement->transaction_log_id.' applied: '.$movement->delta);
        } catch (\Throwable $e) {
            if ($movement->status!=='unsupported') $movement->status='review';
            $movement->error=get_class($e)===RuntimeException::class?$e->getMessage():'Uncertain Shopify request.';
            $movement->save();
            throw $e;
        }
    }

    private function log(string $store,string $action,string $status,string $message): void
    {
        ShopifyAutoSyncLog::create(compact('store','action','status','message'));
    }
}
