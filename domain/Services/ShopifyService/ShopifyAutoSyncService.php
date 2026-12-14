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

    public function run(): void
    {
        $store = $this->sync->api->store();
        $lock = Cache::lock('shopify.auto.'.hash('sha256',$store),1800);
        if (!$lock->get()) return;
        try {
            $setting = $this->readiness->setting();
            if (!$setting?->automatic_sync) {
                // Read-only scan keeps sidebar counts current while paused.
                $this->readiness->catalogSnapshot();
                return;
            }
            $snapshot = $this->readiness->snapshot();
            if (!$snapshot['channelActive'] || $snapshot['counts']['products'] || $snapshot['comparison']->contains(fn ($row)=>!$row['mapped'])) {
                $this->pause($setting,'New products or active inventory mappings require synchronization.');
                return;
            }
            // Never overwrite a Shopify sale by pushing a local absolute balance.
            foreach ($snapshot['pendingOrders']->sortBy('createdAt')->take(25) as $order) {
                if (!$this->enabled($setting)) return;
                $id = $this->orders->import($order['id']);
                $this->log($store,'pos_order','success',$order['name'].' imported as Encore #'.$id);
            }
            $snapshot = $this->readiness->snapshot();
            if ($snapshot['counts']['orders']) return; // finish imports before sending stock changes
            if ($snapshot['counts']['products'] || $snapshot['comparison']->contains(fn ($row)=>!$row['mapped'])) {
                $this->pause($setting,'New mappings detected.');
                return;
            }
            $this->capture($setting);
            $pending = ShopifyAutoMovement::where('store',$store)->where('status','!=','completed')->oldest('id')->get();
            $deltas = $pending->groupBy('stock_match_id')->map(fn ($rows)=>$rows->sum('delta'));
            foreach ($snapshot['comparison'] as $row) {
                $outbound = (int)($deltas->get($row['mapping']->id,0));
                if ($pending->contains(fn ($movement) => (int)$movement->stock_match_id === (int)$row['mapping']->id)
                    && $row['local']-$row['qty'] !== $outbound) {
                    $this->pause($setting,'Concurrent Shopify and Encore stock changes require review.');
                    return;
                }
            }
            // Finish all outbound changes before importing independent remote balances.
            if ($pending->isEmpty() && !$this->reconcileRemote($setting,$snapshot['comparison'])) return;
            foreach ($pending->take(100) as $movement) {
                if (!$this->enabled($setting)) return;
                $this->send($movement,$snapshot['comparison']);
            }
            $after = $this->readiness->snapshot();
            if ($after['counts']['orders']) return; // concurrent POS sale; handle next cycle
            if (ShopifyAutoMovement::where('store',$store)->where('status','!=','completed')->exists()) return;
            if (!$after['complete']) {
                // A local sale may have occurred during the scan; capture before declaring a mismatch.
                $this->capture($setting);
                if (ShopifyAutoMovement::where('store',$store)->where('status','!=','completed')->exists()) return;
                if (!$after['channelActive'] || $after['counts']['products'] || $after['comparison']->contains(fn ($row)=>!$row['mapped']) || $after['blockedStock']->isNotEmpty()) {
                    $this->pause($setting,'New or invalid inventory mappings require review.');
                }
                // A remote change may have arrived during this cycle. Confirm it next cycle.
                return;
            }
            $this->log($store,'verification','success','Shopify and Encore stock verified.');
        } catch (\Throwable $e) {
            report($e);
            if (isset($setting) && $setting?->automatic_sync) {
                $this->pause($setting,get_class($e)===RuntimeException::class?$e->getMessage():'Automatic synchronization failed. Check application logs.');
            } else {
                $this->log($store,'scan','error','Unable to verify synchronization status.');
            }
        } finally {
            $lock->release();
        }
    }

    public function acknowledgeReconciliation(): void
    {
        $store = $this->sync->api->store();
        $lock = Cache::lock('shopify.auto.'.hash('sha256',$store),1800);
        if (!$lock->get()) throw new RuntimeException('Synchronization is currently processing.');
        try {
            if ($this->readiness->setting()?->automatic_sync) throw new RuntimeException('Turn automatic synchronization OFF first.');
            if (!$this->readiness->snapshot()['complete']) throw new RuntimeException('Reconcile stock before closing reviewed movements.');
            DB::transaction(function () use ($store) {
                $rows = ShopifyAutoMovement::where('store',$store)->where('status','!=','completed')->lockForUpdate()->get();
                foreach ($rows as $row) {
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
            $key = 'shopify.inbound.v1.'.hash('sha256',$setting->store.'|'.$setting->enabled_at.'|'.$mapping->id);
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
                Cache::put($key,['balance'=>$observed,'seen_at'=>now()->timestamp],now()->addMinutes(15));
                $ready = false;
                continue;
            }
            if (now()->timestamp - $previous['seen_at'] < 60) {
                $ready = false;
                continue;
            }
            if (!$this->enabled($setting)) return false;
            // Check again after the confirmation interval, before any local write.
            $fresh = $this->readiness->snapshot();
            if ($fresh['counts']['orders'] || $fresh['counts']['products'] || !$fresh['channelActive']
                || $fresh['comparison']->contains(fn ($item)=>!$item['mapped'])) return false;
            $current = $fresh['comparison']->first(fn ($item)=>(int)($item['mapping']->id??0)===(int)$mapping->id);
            if (!$current || $current['qty'] !== $row['qty'] || $current['local'] !== $row['local']) {
                Cache::forget($key);
                return false;
            }
            $this->capture($setting);
            if (ShopifyAutoMovement::where('store',$setting->store)->where('status','!=','completed')->exists()) return false;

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
            // Re-scan on the next run rather than apply other stale snapshot rows.
            $this->readiness->invalidateCounts();
            return false;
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
                    if (!$mapping) continue;
                    // Only established local sources are safe to replay. Unknown sources must be reviewed.
                    if (!in_array($log->reference_type,['orders','pos_orders','stock_adjustments'],true)) throw new RuntimeException('Unsupported local stock transaction #'.$log->id.' requires review.');
                    ShopifyAutoMovement::firstOrCreate(['transaction_log_id'=>$log->id],[
                        'store'=>$setting->store,'stock_match_id'=>$mapping->id,'delta'=>$log->qty_change,'request_key'=>(string)Str::uuid(),
                    ]);
                }
            });
    }

    private function send(ShopifyAutoMovement $movement,$comparison): void
    {
        try {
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
            $movement->status='review';
            $movement->error=get_class($e)===RuntimeException::class?$e->getMessage():'Uncertain Shopify request.';
            $movement->save();
            throw $e;
        }
    }

    private function pause(ShopifySyncSetting $setting,string $message): void
    {
        ShopifySyncSetting::whereKey($setting->id)->where('enabled_at',$setting->enabled_at)->update(['automatic_sync'=>false]);
        $this->log($setting->store,'auto_pause','error',$message);
    }

    private function log(string $store,string $action,string $status,string $message): void
    {
        ShopifyAutoSyncLog::create(compact('store','action','status','message'));
    }
}
