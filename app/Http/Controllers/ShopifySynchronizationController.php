<?php

namespace App\Http\Controllers;

use App\Services\{ShopifySyncService, ShopifyPaginationService};
use domain\Facades\ShopifyFacade\ShopifyOrderFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopifySynchronizationController extends Controller
{
    public function index(Request $request, ShopifySyncService $sync, ShopifyPaginationService $pagination)
    {
        $data = $request->validate(['tab'=>'nullable|in:orders,products,inventory','page'=>'nullable|integer|min:1']);
        $tab = $data['tab'] ?? 'orders';
        $error = null;
        $rows = null;
        $counts = [];
        try {
            $matches = $sync->matches()->get()->keyBy('product_gid');
            $saved = DB::table('shopify_stock_matches')->whereIn('product_match_id',$matches->pluck('id'))->get()
                ->keyBy(fn ($row) => $row->variant_gid.'|'.$row->location_gid);
            $products = $pagination->records(['products','status:active'],fn ($cursor) => $sync->api->listing('products',$cursor,'status:active',100))
                ->filter(fn ($product) => $product['status']==='ACTIVE');
            $pendingProducts = $products->reject(fn ($product) => $matches->get($product['id'])->sales_channel_id ?? false)->values();
            $orders = $pagination->records(['pos-orders','source_name:pos'],fn ($cursor) => $sync->api->listing('orders',$cursor,'source_name:pos',100))
                ->filter(fn ($order) => ($order['sourceName']??null)==='pos');
            $imported = ShopifyOrderFacade::imported()->pluck('order_gid')->flip();
            $pendingOrders = $orders->reject(fn ($order) => $imported->has($order['id']))->values();
            $pendingStock = collect();
            foreach ($sync->locations() as $location) {
                $variants = $pagination->records(['location-variants',$location['id'],null,'',''],fn ($cursor) => $sync->variants($location['id'],null,$cursor,'','',100));
                foreach ($variants as $variant) {
                    $qty = $variant['inventoryItem']['inventoryLevel']['quantities'][0]['quantity'] ?? null;
                    if ($variant['product']['status'] !== 'ACTIVE' || !($variant['inventoryItem']['tracked']??false) || !is_int($qty) || $qty<=0 || $saved->has($variant['id'].'|'.$location['id'])) continue;
                    $pendingStock->push(['id'=>$variant['id'],'product'=>$variant['product'],'title'=>$variant['title'],'qty'=>$qty,'location'=>$location]);
                }
            }
            $counts = ['orders'=>$pendingOrders->count(),'products'=>$pendingProducts->count(),'inventory'=>$pendingStock->count(),'synced_orders'=>$orders->count()-$pendingOrders->count()];
            $rows = $pagination->paginate(match($tab){'products'=>$pendingProducts,'inventory'=>$pendingStock,default=>$pendingOrders},$request);
        } catch (\Throwable $e) {
            report($e);
            $error = 'Unable to load synchronization status. Check Shopify connection and migrations.';
        }
        return view('pages.shopify.synchronization',compact('tab','rows','counts','error'));
    }

    public function syncOrders(Request $request)
    {
        abort_unless($request->user()->can('manage orders') && $request->user()->can('manage stock adjustment'),403);
        $data = $request->validate(['orders'=>'required|array|min:1|max:25','orders.*'=>['required','distinct','regex:/^gid:\/\/shopify\/Order\/[0-9]+$/D']]);
        $results = [];
        foreach ($data['orders'] as $gid) {
            try {
                $id = ShopifyOrderFacade::import($gid);
                $results[] = ['order'=>$gid,'success'=>true,'message'=>'Encore order #'.$id];
            } catch (\Throwable $e) {
                report($e);
                $results[] = ['order'=>$gid,'success'=>false,'message'=>get_class($e)===\RuntimeException::class?$e->getMessage():'Import failed. Check application logs.'];
            }
        }
        return back()->with('shopify_order_results',$results);
    }
}
