<?php
namespace App\Http\Controllers;

use App\Models\{SubProduct,SalesChannel,InventoryType,Size,ColorMaster,User};
use App\Services\ShopifySyncService;
use App\Services\ShopifyProductImageService;
use App\Services\ShopifyPaginationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopifySyncController extends Controller
{
    private function page(Request $request, ShopifySyncService $sync, string $mode, ?string $id = null)
    {
        $filters = $request->validate([
            'location' => 'nullable|regex:/^gid:\/\/shopify\/Location\/[0-9]+$/D',
            'status' => 'nullable|string|max:20',
            'search' => 'nullable|string|max:150',
            'page' => 'nullable|integer|min:1',
            'variant' => 'nullable|regex:/^gid:\/\/shopify\/ProductVariant\/[0-9]+$/D',
        ]);

        $location = $filters['location'] ?? null;
        $status = 'ACTIVE';
        $search = $filters['search'] ?? '';
        $pagination = app(ShopifyPaginationService::class);
        $product = $listing = $paginator = $local = $error = null;
        $completion = $locations = [];
        $productImages = [];
        $imageError = null;
        $localStocks = $channelPairs = collect();
        $automatic = false;
        $matches = $saved = $channels = $types = $sizes = $colors = $sizeMappings = collect();

        try {
            $locations = $sync->locations();
            if ($location && !collect($locations)->contains('id',$location)) {
                $location = null;
            }
            if ($mode !== 'products' && !$location) {
                $location = $locations[0]['id'] ?? null;
            }
            $matches = $sync->matches()->get()->keyBy('product_gid');

            if ($id) {
                $product = $sync->product('gid://shopify/Product/'.$id);
                abort_unless($product['status'] === 'ACTIVE', 404);
                $match = $matches->get($product['id']);
                $local = $match ? SubProduct::find($match->sub_product_id) : null;
                try {
                    $productImages = app(ShopifyProductImageService::class)->gallery($product['id'])['images'];
                } catch (\Throwable $e) {
                    report($e);
                    $imageError = 'Unable to load product images. Refresh to try again.';
                }
            }

            if ($location) {
                $productId = $product['id'] ?? null;
                $records = $pagination->records(
                    ['location-variants', $location, $productId, $search, $status],
                    fn ($cursor) => $sync->variants($location, $productId, $cursor, $search, $status, 100),
                    false
                );

                $records = $records->filter(fn ($row) => $sync->activeStock($row))->values();
                if ($mode === 'products') {
                    $records = $records->pluck('product')->unique('id')->values();
                }
            } elseif ($mode === 'products') {
                $query = implode(' AND ', array_filter([
                    $status ? 'status:'.strtolower($status) : null,
                    $search !== '' ? '"'.addcslashes($search, '"\\').'"' : null,
                ]));
                $records = $pagination->records(['products', $query],
                    fn ($cursor) => $sync->api->listing('products', $cursor, $query, 100))
                    ->filter(fn ($row) => ($row['status'] ?? null) === 'ACTIVE')->values();
            } else {
                $records = collect();
            }

            if ($mode === 'detail' && !empty($filters['variant'])) {
                // Open the page containing the exact pending variant.
                $index = $records->search(fn ($row) => $row['id'] === $filters['variant']);
                if ($index !== false && !$request->has('page')) {
                    $request->merge(['page' => intdiv($index, 25) + 1]);
                }
            }
            if ($mode === 'inventory') {
                // Paginate complete product groups, never split a product's variants between pages.
                $groups = $records->groupBy('product.id')->values();
                $paginator = $pagination->paginate($groups, $request, 25);
                $listing = ['nodes' => collect($paginator->items())->flatMap(fn ($group) => $group->all())->values()->all()];
            } else {
                $paginator = $pagination->paginate($records, $request);
                $listing = ['nodes' => $paginator->items()];
            }

            $productIds = collect($listing['nodes'])
                ->map(fn ($row) => $row['product']['id'] ?? $row['id'])
                ->unique()->values()->all();
            if ($product) {
                $productIds = array_values(array_unique([...$productIds, $product['id']]));
            }
            $channelPairs = $sync->activeChannelPairs($matches->only($productIds));
            $completion = $sync->completion($productIds, $matches,
                $location ? array_values(array_filter($locations, fn ($loc) => $loc['id'] === $location)) : $locations,
                $pagination, $channelPairs);

            $saved = DB::table('shopify_stock_matches')
                ->whereIn('product_match_id', $matches->pluck('id'))
                ->where('location_gid', $location)->get()->keyBy('variant_gid');
            $localStocks = \App\Models\MasterStock::whereIn('sub_product_id', $matches->only($productIds)->pluck('sub_product_id'))->get()
                ->groupBy(fn ($stock) => hash('sha256', implode('|', [$stock->sub_product_id, $stock->inventory_type_id, $stock->size_id, $stock->color_master_id ?? 'null'])));
            $automatic = (bool) app(\domain\Services\ShopifyService\ShopifyReadinessService::class)->setting()?->automatic_sync;
            $channels = SalesChannel::where('is_active', 1)->orderBy('name')->get();
            $types = InventoryType::where('is_active', 1)->orderBy('name')->get();
            $sizes = Size::where('active', 1)->whereIn('size_type', [1,2])
                ->whereNotIn('id', [17,18,19,20,21,22])->orderBy('size_name')->get();
            $colors = ColorMaster::orderBy('pantone_code')->get();
            $sizeMappings = app(\App\Services\ShopifySizeMappingService::class)->mappings();
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            $listing = $paginator = null;
            $error = 'Unable to load Shopify or local catalog. Check credentials, database migrations and logs.';
        }

        return view('pages.shopify.sync', compact(
            'mode', 'id', 'product', 'listing', 'paginator', 'locations', 'location',
            'status', 'search', 'matches', 'saved', 'local', 'channels', 'types',
            'sizes', 'colors', 'error', 'completion', 'sizeMappings', 'localStocks', 'automatic', 'productImages', 'imageError', 'channelPairs'
        ));
    }

    public function products(Request $r,ShopifySyncService $s){return $this->page($r,$s,'products');}
    public function inventory(Request $r,ShopifySyncService $s){return $this->page($r,$s,'inventory');}
    public function product(Request $r,ShopifySyncService $s,string $id){return $this->page($r,$s,'detail',$id);}
    public function downloadProductImage(ShopifyProductImageService $images,string $id,string $image)
    {
        try {
            return $images->download('gid://shopify/Product/'.$id,$image);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('shopify.product',['id'=>$id])
                ->with('shopify_error','Unable to download this Shopify image. Please try again.');
        }
    }
    public function localProducts(Request $r)
    {
        $q=$r->validate(['q'=>'nullable|string|max:150'])['q']??'';
        return response()->json(['results'=>SubProduct::where('active',1)->where(fn($b)=>$b->where('product_name','like','%'.$q.'%')->orWhere('sub_product_no','like','%'.$q.'%'))->orderBy('product_name')->limit(50)->get()->map(fn($p)=>['id'=>$p->id,'text'=>$p->product_name.' ('.$p->sub_product_no.')'])]);
    }
    public function matchProduct(Request $r,ShopifySyncService $s,string $id)
    {
        $d=$r->validate(['sub_product_id'=>'required|integer','sales_channel_id'=>'required|integer','default_inventory_type_id'=>'required|integer|min:1','default_color_master_id'=>'nullable|integer']);
        abort_unless($r->user()->can('manage stock adjustment'),403);
        return $this->perform(function() use($s,$id,$d){
            DB::transaction(function() use($s,$id,$d){
                $gid='gid://shopify/Product/'.$id;
                $s->matchProduct($gid,$d['sub_product_id']);
                $s->channel($gid,$d['sales_channel_id'],$d['default_inventory_type_id']??null);
                $s->saveDefaults($gid,$d['default_inventory_type_id']??null,$d['default_color_master_id']??null);
            });
        },'Product and sales channel saved.');
    }
    public function channel(Request $r,ShopifySyncService $s,string $id)
    {
        $d=$r->validate(['sales_channel_id'=>'required|integer','inventory_type_id'=>'nullable|integer','inventory_type'=>'nullable|integer']);
        $inventoryTypeId=$d['inventory_type_id']??$d['inventory_type']??null;
        return $this->perform(fn()=>$s->channel('gid://shopify/Product/'.$id,$d['sales_channel_id'],$inventoryTypeId!==null?(int)$inventoryTypeId:null),'Sales channel synchronized.');
    }
    public function preview(Request $r,ShopifySyncService $s)
    {
        abort_unless($r->user()->can('manage stock adjustment'),403);
        $d=$r->validate(['product'=>['required','regex:/^gid:\/\/shopify\/Product\/[0-9]+$/D'],'inventory_type_id'=>'required|integer','size_id'=>'required|integer','color_master_id'=>'nullable|integer']);
        $match=$s->matches()->where('product_gid',$d['product'])->first();
        abort_unless($s->hasActiveChannel($match, (int)$d['inventory_type_id']),422,'Save the product’s sales channel for the selected Encore inventory type first.');
        $rows=\App\Models\MasterStock::where('sub_product_id',$match->sub_product_id)->where('inventory_type_id',$d['inventory_type_id'])->where('size_id',$d['size_id'])->where('color_master_id',$d['color_master_id']??null)->get();
        abort_if($rows->count()>1,422,'Duplicate local stocks require review.');
        abort_if($rows->first() && !(bool)$rows->first()->is_active,422,'Inactive local stock.');
        return response()->json(['quantity'=>(int)($rows->first()->stock_qty??0),'has_stock'=>$rows->isNotEmpty()]);
    }
    public function stock(Request $r,ShopifySyncService $s)
    {
        abort_unless($r->user()->can('manage stock adjustment'),403);
        $d=$r->validate(['location'=>['required','regex:/^gid:\/\/shopify\/Location\/[0-9]+$/D'],'direction'=>'required|in:shopify_to_encore,encore_to_shopify','verified'=>'nullable|boolean','items'=>'required|array|min:1|max:25','items.*.variant'=>['required','distinct','regex:/^gid:\/\/shopify\/ProductVariant\/[0-9]+$/D'],'items.*.inventory_type_id'=>'required|integer','items.*.size_id'=>'required|integer','items.*.color_master_id'=>'nullable|integer','items.*.expected_shopify'=>'required|integer|min:0','items.*.expected_local'=>'required|integer']);
        $items = array_map(fn ($row)=>$row+['verified'=>(bool)($d['verified']??false)],$d['items']);
        return $this->perform(fn()=>$s->sync($items,$d['location'],$d['direction']),'Selected stock synchronized successfully.');
    }
    private function perform(callable $work,string $message)
    {
        try{$work();app(\domain\Services\ShopifyService\ShopifyReadinessService::class)->invalidateCounts();return back()->with('success',$message);}
        catch(\Symfony\Component\HttpKernel\Exception\HttpException $e){throw $e;}
        catch(\RuntimeException $e){report($e);return back()->with('shopify_error',get_class($e)===\RuntimeException::class?$e->getMessage():'Synchronization failed. Check application logs.');}
        catch(\Throwable $e){report($e);return back()->with('shopify_error','Synchronization failed. Check application logs.');}
    }
    public function orders(Request $request, ShopifySyncService $sync)
    {
        $data = $request->validate([
            'search'=>'nullable|string|max:200',
            'detail'=>'nullable|regex:/^gid:\/\/shopify\/Order\/[0-9]+$/D',
        ]);
        $search = $data['search'] ?? '';
        $detail = $data['detail'] ?? null;
        $query = \App\Models\ShopifyOrderMatch::where('store',$sync->api->store())
            ->where('automatic',true)->whereHas('order',fn ($q)=>$q->where('sales_channel_id',2));
        $record = null;
        $rows = null;
        if ($detail) {
            $record = (clone $query)->where('order_gid',$detail)
                ->with(['order.orderItems.subProductDetail','order.orderItems.sizeDetail','order.orderItems.colorDetail','order.paymentMethodDetail'])->firstOrFail();
        } else {
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number','like','%'.$search.'%');
                    $number = ltrim($search,'#');
                    if (ctype_digit($number)) $q->orWhere('order_id',(int)$number);
                });
            }
            $rows = $query->with('order')->latest('created_at')->latest('id')->paginate(25)->withQueryString();
        }
        return view('pages.shopify.orders',compact('search','detail','record','rows'));
    }

    public function activity(Request $r,ShopifySyncService $s)
    {
        $activity=DB::table('shopify_sync_activities')->where('store',$s->api->store())->latest('id')->paginate(30);
        $users=User::whereIn('id',$activity->pluck('user_id'))->pluck('name','id');
        return view('pages.shopify.activity',compact('activity','users'));
    }
}
