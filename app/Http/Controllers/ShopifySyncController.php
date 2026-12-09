<?php
namespace App\Http\Controllers;

use App\Models\{SubProduct,SalesChannel,InventoryType,Size,ColorMaster,User};
use App\Services\ShopifySyncService;
use App\Services\ShopifyPaginationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopifySyncController extends Controller
{
    private function page(Request $request, ShopifySyncService $sync, string $mode, ?string $id = null)
    {
        $filters = $request->validate([
            'location' => 'nullable|regex:/^gid:\/\/shopify\/Location\/[0-9]+$/D',
            'status' => 'nullable|in:ACTIVE,DRAFT,ARCHIVED,UNLISTED',
            'search' => 'nullable|string|max:150',
            'page' => 'nullable|integer|min:1',
        ]);

        $location = $filters['location'] ?? null;
        $status = $filters['status'] ?? ($mode === 'inventory' ? 'ACTIVE' : '');
        $search = $filters['search'] ?? '';
        $pagination = app(ShopifyPaginationService::class);
        $product = $listing = $paginator = $local = $error = null;
        $completion = $locations = $localQuantities = $variantDefaults = [];
        $matches = $saved = $channels = $types = $sizes = $colors = collect();

        try {
            $locations = $sync->locations();
            if ($mode !== 'products' && !$location) {
                $location = $locations[0]['id'] ?? null;
            }
            $matches = $sync->matches()->get()->keyBy('product_gid');

            if ($id) {
                $product = $sync->product('gid://shopify/Product/'.$id);
                $match = $matches->get($product['id']);
                $local = $match ? SubProduct::find($match->sub_product_id) : null;
            }

            if ($location) {
                $productId = $product['id'] ?? null;
                $records = $pagination->records(
                    ['location-variants', $location, $productId, $search, $status],
                    fn ($cursor) => $sync->variants($location, $productId, $cursor, $search, $status, 100),
                    $mode === 'products'
                );

                if ($mode === 'products') {
                    $records = $records->pluck('product')->unique('id')->values();
                }
            } elseif ($mode === 'products') {
                $query = implode(' AND ', array_filter([
                    $status ? 'status:'.strtolower($status) : null,
                    $search !== '' ? '"'.addcslashes($search, '"\\').'"' : null,
                ]));
                $records = $pagination->records(['products', $query],
                    fn ($cursor) => $sync->api->listing('products', $cursor, $query, 100));
            } else {
                $records = collect();
            }

            $paginator = $pagination->paginate($records, $request);
            $listing = ['nodes' => $paginator->items()];

            $productIds = collect($listing['nodes'])
                ->map(fn ($row) => $row['product']['id'] ?? $row['id'])
                ->unique()->values()->all();
            if ($product) {
                $productIds = array_values(array_unique([...$productIds, $product['id']]));
            }
            $completion = $sync->completion($productIds, $matches,
                $location ? array_values(array_filter($locations, fn ($loc) => $loc['id'] === $location)) : $locations,
                $pagination);

            $saved = DB::table('shopify_stock_matches')
                ->whereIn('product_match_id', $matches->pluck('id'))
                ->where('location_gid', $location)->get()->keyBy('variant_gid');
            $localQuantities = $sync->mappedStocks($saved->values(), $matches);
            if ($mode !== 'products') {
                $variantDefaults = \domain\Facades\ShopifyFacade\ShopifyMappingFacade::defaults($listing['nodes'], $location);
            }
            $channels = SalesChannel::where('is_active', 1)->orderBy('name')->get();
            $types = InventoryType::where('is_active', 1)->orderBy('name')->get();
            $sizes = Size::where('active', 1)->whereIn('size_type', [1,2])
                ->whereNotIn('id', [17,18,19,20,21,22])->orderBy('size_name')->get();
            $colors = ColorMaster::orderBy('pantone_code')->get();
        } catch (\Throwable $e) {
            report($e);
            $listing = $paginator = null;
            $error = 'Unable to load Shopify or local catalog. Check credentials, database migrations and logs.';
        }

        return view('pages.shopify.sync', compact(
            'mode', 'id', 'product', 'listing', 'paginator', 'locations', 'location',
            'status', 'search', 'matches', 'saved', 'local', 'channels', 'types',
            'sizes', 'colors', 'error', 'completion', 'localQuantities', 'variantDefaults'
        ));
    }

    public function products(Request $r,ShopifySyncService $s){return $this->page($r,$s,'products');}
    public function inventory(Request $r,ShopifySyncService $s){return $this->page($r,$s,'inventory');}
    public function product(Request $r,ShopifySyncService $s,string $id){return $this->page($r,$s,'detail',$id);}
    public function localProducts(Request $r)
    {
        $q=$r->validate(['q'=>'nullable|string|max:150'])['q']??'';
        return response()->json(['results'=>SubProduct::where('active',1)->where(fn($b)=>$b->where('product_name','like','%'.$q.'%')->orWhere('sub_product_no','like','%'.$q.'%'))->orderBy('product_name')->limit(50)->get()->map(fn($p)=>['id'=>$p->id,'text'=>$p->product_name.' ('.$p->sub_product_no.')'])]);
    }
    public function matchProduct(Request $r,ShopifySyncService $s,string $id)
    {
        $d=$r->validate(['sub_product_id'=>'required|integer','sales_channel_id'=>'required|integer']);
        return $this->perform(function() use($s,$id,$d){
            DB::transaction(function() use($s,$id,$d){
                $gid='gid://shopify/Product/'.$id;
                $s->matchProduct($gid,$d['sub_product_id']);
                $s->channel($gid,$d['sales_channel_id']);
            });
        },'Product and sales channel saved.');
    }
    public function channel(Request $r,ShopifySyncService $s,string $id)
    {
        $d=$r->validate(['sales_channel_id'=>'required|integer']);
        return $this->perform(fn()=>$s->channel('gid://shopify/Product/'.$id,$d['sales_channel_id']),'Sales channel synchronized.');
    }
    public function preview(Request $r,ShopifySyncService $s)
    {
        abort_unless($r->user()->can('manage stock adjustment'),403);
        $d=$r->validate(['product'=>['required','regex:/^gid:\/\/shopify\/Product\/[0-9]+$/D'],'inventory_type_id'=>'required|integer','size_id'=>'required|integer','color_master_id'=>'nullable|integer']);
        $match=$s->matches()->where('product_gid',$d['product'])->first();
        abort_unless($match && $match->sales_channel_id,422);
        $rows=\App\Models\MasterStock::where('sub_product_id',$match->sub_product_id)->where('inventory_type_id',$d['inventory_type_id'])->where('size_id',$d['size_id'])->where('color_master_id',$d['color_master_id']??null)->get();
        abort_if($rows->count()>1,422,'Duplicate local stocks require review.');
        return response()->json(['quantity'=>(int)($rows->first()->stock_qty??0)]);
    }
    public function synchronization(Request $request, ShopifySyncService $sync)
    {
        $matches = $sync->matches()->get()->keyBy('id');
        $rows = \App\Models\ShopifyStockMatch::whereIn('product_match_id', $matches->keys())
            ->orderByDesc('id')->paginate(25)->withQueryString();
        $products = SubProduct::whereIn('id', $matches->pluck('sub_product_id')->unique())->get()->keyBy('id');
        $quantities = $sync->mappedStocks(collect($rows->items()), $matches);

        return view('pages.shopify.synchronization', compact('rows', 'matches', 'products', 'quantities'));
    }

    public function activation(Request $request)
    {
        abort_unless($request->user()->can('manage stock adjustment'), 403);
        $data = $request->validate([
            'ids' => 'required|array|min:1|max:25',
            'ids.*' => 'required|integer|distinct',
            'action' => 'required|in:request,pause',
        ]);
        return $this->perform(
            fn () => \domain\Facades\ShopifyFacade\ShopifyActivationFacade::requestActivation($data['ids'], $data['action'] === 'request'),
            'Synchronization settings saved.'
        );
    }

    public function stock(Request $r,ShopifySyncService $s)
    {
        abort_unless($r->user()->can('manage stock adjustment'),403);
        $d=$r->validate(['location'=>['required','regex:/^gid:\/\/shopify\/Location\/[0-9]+$/D'],'items'=>'required|array|min:1|max:25','items.*.variant'=>['required','distinct','regex:/^gid:\/\/shopify\/ProductVariant\/[0-9]+$/D'],'items.*.inventory_type_id'=>'required|integer','items.*.size_id'=>'required|integer','items.*.color_master_id'=>'nullable|integer','items.*.expected_shopify'=>'required|integer|min:0','items.*.expected_local'=>'required|integer','verify_baseline'=>'nullable|accepted']);
        return $this->perform(fn()=>$s->sync($d['items'],$d['location'],$r->boolean('verify_baseline')),'Selected stock synchronized. Only quantity differences create adjustments.');
    }
    private function perform(callable $work,string $message)
    {
        try{$work();return back()->with('success',$message);}
        catch(\Symfony\Component\HttpKernel\Exception\HttpException $e){throw $e;}
        catch(\RuntimeException $e){report($e);return back()->with('shopify_error',get_class($e)===\RuntimeException::class?$e->getMessage():'Synchronization failed. Check application logs.');}
        catch(\Throwable $e){report($e);return back()->with('shopify_error','Synchronization failed. Check application logs.');}
    }
    public function importOrder(Request $request)
    {
        abort_unless($request->user()->can('manage stock adjustment'), 403);
        $data = $request->validate(['order' => ['required', 'regex:/^gid:\/\/shopify\/Order\/[0-9]+$/D']]);
        return $this->perform(
            fn () => \domain\Facades\ShopifyFacade\ShopifyOrderFacade::import($data['order']),
            'Shopify POS order imported into Encore Inventory.'
        );
    }

    public function orders(Request $request, ShopifySyncService $sync, ShopifyPaginationService $pagination)
    {
        $data = $request->validate([
            'search' => 'nullable|string|max:200',
            'detail' => 'nullable|regex:/^gid:\/\/shopify\/Order\/[0-9]+$/D',
            'page' => 'nullable|integer|min:1',
        ]);
        $search = $data['search'] ?? '';
        $detail = $data['detail'] ?? null;
        $listing = $record = $paginator = $error = null;
        $imported = collect();

        try {
            if ($detail) {
                $record = $sync->api->order($detail, null);
                $records = $pagination->records(['order-lines', $detail],
                    fn ($cursor) => $sync->api->order($detail, $cursor)['lineItems']);
            } else {
                $records = $pagination->records(['pos-orders', $search],
                    fn ($cursor) => $sync->api->listing('orders', $cursor, 'source_name:pos'.($search !== '' ? ' AND ('.$search.')' : ''), 100));
            }
            $paginator = $pagination->paginate($records, $request);
            $listing = ['nodes' => $paginator->items()];
            $imported = \App\Models\ShopifyOrderMatch::where('store', $sync->api->store())
                ->whereIn('order_gid', $detail ? [$detail] : collect($listing['nodes'])->pluck('id'))
                ->get()->keyBy('order_gid');
        } catch (\Throwable $e) {
            report($e);
            $error = 'Unable to retrieve Shopify orders. Check API permissions and connection.';
        }

        return view('pages.shopify.orders', compact('search', 'detail', 'listing', 'record', 'error', 'paginator', 'imported'));
    }

    public function activity(Request $r,ShopifySyncService $s)
    {
        $activity=DB::table('shopify_sync_activities')->where('store',$s->api->store())->latest('id')->paginate(30);
        $users=User::whereIn('id',$activity->pluck('user_id'))->pluck('name','id');
        return view('pages.shopify.activity',compact('activity','users'));
    }
}
