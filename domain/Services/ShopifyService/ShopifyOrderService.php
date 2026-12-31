<?php

namespace domain\Services\ShopifyService;

use App\Models\{Order, OrderItem, OrderBillingDetail, OrderPaymentDetail, ShopifyOrderMatch, MasterStock, SubProduct, User, PaymentMethod, SalesChannel, SalesChannelSubProduct, InventoryType};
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

    public function imported()
    {
        return ShopifyOrderMatch::where('store', $this->sync->api->store());
    }

    public function fetch(string $gid): array
    {
        $after = null;
        $items = $seen = [];
        do {
            $order = $this->sync->api->query('query($id:ID!,$after:String){
                order(id:$id){id name sourceName createdAt cancelledAt currencyCode displayFinancialStatus displayFulfillmentStatus
                retailLocation{id} refunds{id}
                totalPriceSet{shopMoney{amount currencyCode}} totalTaxSet{shopMoney{amount currencyCode}}
                totalDiscountsSet{shopMoney{amount currencyCode}} totalShippingPriceSet{shopMoney{amount currencyCode}}
                transactions(first:100){id kind status gateway amountSet{shopMoney{amount currencyCode}}}
                lineItems(first:100,after:$after){nodes{id title quantity currentQuantity variant{id product{id}} originalUnitPriceSet{shopMoney{amount currencyCode}}} pageInfo{hasNextPage endCursor}}
                }}', ['id'=>$gid,'after'=>$after])['order'] ?? throw new RuntimeException('Shopify order not found.');
            foreach ($order['lineItems']['nodes'] as $line) $items[$line['id']] = $line;
            if (!$order['lineItems']['pageInfo']['hasNextPage']) break;
            $after = $order['lineItems']['pageInfo']['endCursor'];
            if (!$after || isset($seen[$after])) throw new RuntimeException('Invalid order pagination.');
            $seen[$after] = true;
        } while (true);
        $order['items'] = array_values($items);
        return $order;
    }

    public function readiness(string $gid): array
    {
        if ($link = $this->imported()->where('order_gid', $gid)->first()) {
            return ['status'=>'Synced','order_id'=>$link->order_id,'message'=>''];
        }
        try {
            $this->prepare($this->fetch($gid), false);
            return ['status'=>'Ready','order_id'=>null,'message'=>''];
        } catch (\Throwable $e) {
            if (get_class($e) !== RuntimeException::class) report($e);
            return ['status'=>'Validation issue','order_id'=>null,'message'=>get_class($e) === RuntimeException::class ? $e->getMessage() : 'Unable to validate order. Check application logs.'];
        }
    }

    private function money(array $set): float
    {
        if (($set['shopMoney']['currencyCode'] ?? null) !== 'USD') throw new RuntimeException('Unsupported currency.');
        return round((float)$set['shopMoney']['amount'], 2);
    }

    private function prepare(array $remote, bool $lock): array
    {
        if ($remote['sourceName'] !== 'pos') throw new RuntimeException('Only Shopify POS orders can be synced.');
        if ($remote['cancelledAt'] || $remote['displayFinancialStatus'] !== 'PAID' || $remote['displayFulfillmentStatus'] !== 'FULFILLED' || count($remote['refunds'])) {
            throw new RuntimeException('Only paid, fulfilled, non-refunded POS sales are supported.');
        }
        if ($remote['currencyCode'] !== 'USD') throw new RuntimeException('Only USD sales are supported.');
        $location = $remote['retailLocation']['id'] ?? null;
        if (!$location || !$remote['items']) throw new RuntimeException('Missing POS location or order items.');
        $created = Carbon::parse($remote['createdAt'])->setTimezone(config('app.timezone'));
        $matches = $this->sync->matches()->get()->keyBy('product_gid');
        $prepared = [];
        $deltas = [];
        $subtotal = 0;
        $inventoryType = null;
        foreach ($remote['items'] as $line) {
            $variant = $line['variant']['id'] ?? null;
            $match = $matches->get($line['variant']['product']['id'] ?? '');
            $label = $line['title'];
            if (!$match || !$match->sales_channel_id) {
                throw new RuntimeException($label.': match product to Encore Custom (sales channel 2) first.');
            }
            $mappingQuery = DB::table('shopify_stock_matches')->where('product_match_id',$match->id)->where('variant_gid',$variant)->where('location_gid',$location);
            $mapping = ($lock ? $mappingQuery->lockForUpdate() : $mappingQuery)->first();
            if (!$mapping) throw new RuntimeException($label.': synchronize variant stock for the POS location first.');
            if (!SalesChannelSubProduct::where('sales_channel_id',2)->where('sub_product_id',$match->sub_product_id)->where('inventory_type_id',(int)$mapping->inventory_type_id)->where('is_active',1)->exists()) {
                throw new RuntimeException($label.': match product to Encore Custom (sales channel 2) for this inventory type first.');
            }
            $product = SubProduct::where('active',1)->find($match->sub_product_id);
            if (!$product) throw new RuntimeException($label.': local product unavailable.');
            $inventoryType ??= (int)$mapping->inventory_type_id;
            if ($inventoryType !== (int)$mapping->inventory_type_id) throw new RuntimeException('Mixed inventory types require review.');
            $qty = (int)$line['quantity'];
            if ($qty < 1 || $qty !== (int)$line['currentQuantity']) throw new RuntimeException($label.': edited or invalid quantity.');
            $price = $this->money($line['originalUnitPriceSet']);
            $subtotal += $qty * $price;
            $stocks = MasterStock::where('sub_product_id',$product->id)->where('inventory_type_id',$inventoryType)
                ->where('size_id',$mapping->size_id)->where('color_master_id',$mapping->color_master_id);
            $stockRows = ($lock ? $stocks->lockForUpdate() : $stocks)->get();
            if ($stockRows->count() !== 1) throw new RuntimeException($label.': missing or duplicate local stock.');
            $stock = $stockRows->first();
            if (!(bool)$stock->is_active) throw new RuntimeException($label.': local stock is inactive.');
            // One-time initial import already includes earlier Shopify sales.
            $historical = $created->lte(Carbon::parse($mapping->created_at, config('app.timezone')));
            if (!$historical) {
                $deltas[$stock->id] = ($deltas[$stock->id] ?? 0) + $qty;
                if ($deltas[$stock->id] > (int)$stock->stock_qty) throw new RuntimeException($label.': insufficient local stock.');
            }
            $prepared[] = ['mapping'=>$mapping,'product'=>$product,'qty'=>$qty,'price'=>$price];
        }
        if (!InventoryType::where('is_active',1)->whereKey($inventoryType)->exists() || !SalesChannel::where('is_active',1)->whereKey(2)->exists()) throw new RuntimeException('Inventory type or Encore Custom sales channel unavailable.');
        $transactions = collect($remote['transactions'])->filter(fn ($tx) => $tx['status']==='SUCCESS' && in_array($tx['kind'],['SALE','CAPTURE'],true))->values();
        if ($transactions->count() !== 1) throw new RuntimeException('Split or unsupported payment requires review.');
        $tx = $transactions->first();
        $method = match (strtolower(trim($tx['gateway'] ?? ''))) {
            'cash' => 'cash',
            'shopify_payments', 'shopify payments' => 'card',
            default => throw new RuntimeException('Unsupported payment gateway.'),
        };
        $paymentId = $method === 'cash' ? 1 : 2;
        if (!PaymentMethod::where('is_active',1)->whereKey($paymentId)->exists()) throw new RuntimeException('Local payment method unavailable.');
        $customer = User::where('name','Walk In')->first();
        if (!$customer) throw new RuntimeException('Configure the existing Walk In customer.');
        $total = $this->money($remote['totalPriceSet']);
        $tax = $this->money($remote['totalTaxSet']);
        $discount = $this->money($remote['totalDiscountsSet']);
        $shipping = $this->money($remote['totalShippingPriceSet']);
        if (abs($this->money($tx['amountSet'])-$total)>0.005 || abs(round($subtotal-$discount+$tax+$shipping,2)-$total)>0.01) {
            throw new RuntimeException('Payment or order totals do not reconcile.');
        }
        return compact('prepared','deltas','subtotal','inventoryType','created','method','paymentId','customer','total','tax','discount','shipping');
    }

    public function import(string $gid): int
    {
        $store = $this->sync->api->store();
        $key = hash('sha256',$store.'|'.$gid);
        $setting = \App\Models\ShopifySyncSetting::where('store',$store)->where('automatic_sync',true)->first();
        if (!$setting?->enabled_at) throw new RuntimeException('Automatic synchronization is OFF.');
        $remote = $this->fetch($gid);
        if (Carbon::parse($remote['createdAt'])->lt($setting->enabled_at)) throw new RuntimeException('Order predates the current automatic synchronization activation.');
        return DB::transaction(function () use ($gid,$remote,$store,$key,$setting) {
            if (!\App\Models\ShopifySyncSetting::whereKey($setting->id)->where('automatic_sync',true)->where('enabled_at',$setting->enabled_at)->lockForUpdate()->first()) throw new RuntimeException('Automatic synchronization is OFF or activation changed.');
            if ($existing = $this->imported()->where('source_key',$key)->lockForUpdate()->first()) return $existing->order_id;
            $data = $this->prepare($remote,true);
            $order = new Order([
                'user_id'=>$data['customer']->id,'inventory_type_id'=>$data['inventoryType'],'sales_channel_id'=>2,
                'sub_total'=>$data['subtotal'],'items_count'=>array_sum(array_column($data['prepared'],'qty')),
                'payment_status'=>1,'payment_method_id'=>$data['paymentId'],'fulfillment_status'=>1,'shipping_method_id'=>1,
                'sales_tax'=>$data['tax'],'other_fee'=>$data['shipping'],'discount_amount'=>$data['discount'],
                'invoice_total'=>$data['total'],'balance_invoice'=>$data['total'],'paid_amount'=>$data['total'],
                'processing_fee'=>0,'refunded_amount'=>0,'return_status'=>'none','payment_method'=>$data['method'],
            ]);
            $order->created_at = $data['created'];
            $order->save();
            // Unique source key rolls back the entire transaction on concurrent duplicate imports.
            ShopifyOrderMatch::create(['store'=>$store,'order_gid'=>$gid,'source_key'=>$key,'order_id'=>$order->id,'order_number'=>$remote['name'],'shopify_created_at'=>$data['created'],'automatic'=>true]);
            $billing = OrderBillingDetail::create(['order_id'=>$order->id,'user_id'=>$data['customer']->id,'first_name'=>'Walk In']);
            OrderPaymentDetail::create(['order_id'=>$order->id,'order_billing_detail_id'=>$billing->id,'payment_method_id'=>$data['paymentId'],
                'sub_total'=>$data['subtotal'],'shipping_fee'=>$data['shipping'],'sales_tax'=>$data['tax'],'invoice_total'=>$data['total'],
                'processing_fee'=>0,'paid_amount'=>$data['total'],'transaction_response_code'=>1]);
            foreach ($data['prepared'] as $item) {
                OrderItem::create(['order_id'=>$order->id,'inventory_type_id'=>$data['inventoryType'],'sales_channel_id'=>2,
                    'product_id'=>$item['product']->parent_product_id,'sub_product_id'=>$item['product']->id,
                    'size_id'=>$item['mapping']->size_id,'color_master_id'=>$item['mapping']->color_master_id,'quantity'=>$item['qty'],
                    'unit_price'=>$item['price'],'total_price'=>$item['price']*$item['qty'],'is_active'=>1]);
            }
            foreach ($data['deltas'] as $id=>$qty) {
                $stock = MasterStock::lockForUpdate()->findOrFail($id);
                $before = (int)$stock->stock_qty;
                $stock->stock_qty = $before-$qty;
                $stock->save();
                InventoryNoteFacade::logTransaction(InventoryNoteFacade::getTransactionTypeId('pos_sale'),$stock,$before,$before-$qty,-$qty,$order->id,'shopify_pos_orders','Shopify POS '.$remote['name']);
            }
            $this->sync->activity('pos_order_sync','Shopify POS order synced',['order_id'=>$order->id,'shopify_order'=>$gid,'stock_deductions'=>$data['deltas']]);
            return $order->id;
        },3);
    }
}
