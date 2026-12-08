<?php
namespace App\Http\Controllers;

use App\Models\{SubProduct,SalesChannel,InventoryType,Size,ColorMaster,User};
use App\Services\ShopifySyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopifySyncController extends Controller
{
    private function page(Request $request, ShopifySyncService $sync,string $mode,?string $id=null)
    {
        $filters=$request->validate(['location'=>'nullable|regex:/^gid:\/\/shopify\/Location\/[0-9]+$/D','status'=>'nullable|in:ACTIVE,DRAFT,ARCHIVED,UNLISTED','search'=>'nullable|string|max:150','cursor'=>'nullable|string|max:2048','page'=>'nullable|integer|min:1']);
        $location=$filters['location']??null; $status=$filters['status']??''; $search=$filters['search']??''; $cursor=$filters['cursor']??null;
        $pageNumber=(int)($filters['page']??1);$completion=[];$product=null;$listing=null;$locations=[];$matches=collect();$saved=collect();$error=null;$local=null;$channels=collect();$types=collect();$sizes=collect();$colors=collect();
        $paginationKey='shopify.pages.'.hash('sha256',json_encode([$mode,$id,$location,$status,$search]));
        $previousCursor=$pageNumber>1?$request->session()->get($paginationKey.'.'.($pageNumber-1)):null;
        if($pageNumber===1)$request->session()->forget($paginationKey);
        $request->session()->put($paginationKey.'.'.$pageNumber,$cursor??'');
        try{
            $locations=$sync->locations();
            if ($mode!=='products' && !$location) $location=$locations[0]['id']??null;
            $matches=$sync->matches()->get()->keyBy('product_gid');
            if($id){$product=$sync->product('gid://shopify/Product/'.$id);$match=$matches->get($product['id']);$local=$match?SubProduct::find($match->sub_product_id):null;}
            if($location){$listing=$sync->variants($location,$product['id']??null,$cursor,$search,$status);}
            elseif($mode==='products'){$listing=$sync->api->listing('products',$cursor,implode(' AND ',array_filter([$status?'status:'.strtolower($status):null,$search!==''?'"'.addcslashes($search,'"\\').'"':null])));}
            if ($listing) {
                $productIds=collect($listing['nodes'])->map(fn($row)=>$row['product']['id']??$row['id'])->unique()->values()->all();
                $completion=$sync->completion($productIds,$matches,$location?array_values(array_filter($locations,fn($loc)=>$loc['id']===$location)):$locations);
            }
            $saved=DB::table('shopify_stock_matches')->whereIn('product_match_id',$matches->pluck('id'))->where('location_gid',$location)->get()->keyBy('variant_gid');
            $channels=SalesChannel::where('is_active',1)->orderBy('name')->get();
            $types=InventoryType::where('is_active',1)->orderBy('name')->get();
            $sizes=Size::where('active',1)->whereIn('size_type',[1,2])->whereNotIn('id',[17,18,19,20,21,22])->orderBy('size_name')->get();
            $colors=ColorMaster::orderBy('pantone_code')->get();
        }catch(\Throwable $e){report($e);$error='Unable to load Shopify or local catalog. Check credentials, database migrations and logs.';}
        return view('pages.shopify.sync',compact('mode','id','product','listing','locations','location','status','search','cursor','matches','saved','local','channels','types','sizes','colors','error','completion','pageNumber','previousCursor'));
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
    public function stock(Request $r,ShopifySyncService $s)
    {
        abort_unless($r->user()->can('manage stock adjustment'),403);
        $d=$r->validate(['location'=>['required','regex:/^gid:\/\/shopify\/Location\/[0-9]+$/D'],'items'=>'required|array|min:1|max:25','items.*.variant'=>['required','distinct','regex:/^gid:\/\/shopify\/ProductVariant\/[0-9]+$/D'],'items.*.inventory_type_id'=>'required|integer','items.*.size_id'=>'required|integer','items.*.color_master_id'=>'nullable|integer','items.*.expected_shopify'=>'required|integer|min:1','items.*.expected_local'=>'required|integer']);
        return $this->perform(fn()=>$s->sync($d['items'],$d['location']),'Selected stock synchronized. Only quantity differences create adjustments.');
    }
    private function perform(callable $work,string $message)
    {
        try{$work();return back()->with('success',$message);}
        catch(\Symfony\Component\HttpKernel\Exception\HttpException $e){throw $e;}
        catch(\RuntimeException $e){report($e);return back()->with('shopify_error',get_class($e)===\RuntimeException::class?$e->getMessage():'Synchronization failed. Check application logs.');}
        catch(\Throwable $e){report($e);return back()->with('shopify_error','Synchronization failed. Check application logs.');}
    }
    public function orders(Request $r,ShopifySyncService $s)
    {
        $data=$r->validate(['search'=>'nullable|string|max:200','cursor'=>'nullable|string|max:2048','detail'=>'nullable|regex:/^gid:\/\/shopify\/Order\/[0-9]+$/D','page'=>'nullable|integer|min:1']);
        $search=$data['search']??'';$cursor=$data['cursor']??null;$detail=$data['detail']??null;$pageNumber=(int)($data['page']??1);
        $key='shopify.order-pages.'.hash('sha256',json_encode([$search,$detail]));
        $previousCursor=$pageNumber>1?$r->session()->get($key.'.'.($pageNumber-1)):null;
        if($pageNumber===1)$r->session()->forget($key);
        $r->session()->put($key.'.'.$pageNumber,$cursor??'');
        $listing=null;$record=null;$error=null;
        try{
            if($detail){$record=$s->api->order($detail,$cursor);$listing=$record['lineItems'];}
            else{$listing=$s->api->listing('orders',$cursor,$search);}
        }catch(\Throwable $e){report($e);$error='Unable to retrieve Shopify orders. Check API permissions and connection.';}
        return view('pages.shopify.orders',compact('search','cursor','detail','listing','record','error','pageNumber','previousCursor'));
    }
    public function activity(Request $r,ShopifySyncService $s)
    {
        $activity=DB::table('shopify_sync_activities')->where('store',$s->api->store())->latest('id')->paginate(30);
        $users=User::whereIn('id',$activity->pluck('user_id'))->pluck('name','id');
        return view('pages.shopify.activity',compact('activity','users'));
    }
}
