<?php

namespace App\Http\Controllers;

use App\Models\{ProductDisplayDetail, SubProduct};
use App\Services\{ShopifyProductImageService, ShopifySyncService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cache, DB, Storage};
use Illuminate\Support\Str;
use RuntimeException;

class ShopifyProductDisplayController extends Controller
{
    private const SLOTS = ['product_main_image','product_sub_image_1','product_sub_image_2','product_sub_image_3'];

    private function authorizeDisplay(Request $request): void
    {
        abort_unless($request->user()->can('manage product display settings')
            || $request->user()->can('create product display settings')
            || $request->user()->can('edit product display settings'),403);
    }

    private function authorizedInventory(Request $request,int $inventory): void
    {
        abort_unless($request->user()->getAccessibleInventoryTypes()->contains(fn ($type)=>(int)$type->id===$inventory),403);
    }

    private function findDetail(int $sub,int $inventory,bool $lock=false): ?ProductDisplayDetail
    {
        $query = ProductDisplayDetail::where('sub_product_id',$sub)->where('inventory_type_id',$inventory);
        $records = ($lock ? $query->lockForUpdate() : $query)->limit(2)->get();
        abort_if($records->count()>1,409,'Multiple display records exist for this product/inventory. Review them in Product Display Settings first.');
        return $records->first();
    }

    public function show(Request $request,ShopifySyncService $sync,ShopifyProductImageService $images,string $id)
    {
        $this->authorizeDisplay($request);
        $gid = 'gid://shopify/Product/'.$id;
        $product = $sync->product($gid);
        abort_unless($product['status']==='ACTIVE',404);
        $match = $sync->matches()->where('product_gid',$gid)->first();
        $local = $match ? SubProduct::where('active',1)->find($match->sub_product_id) : null;

        return response()->json([
            'title'=>$product['title'],'price'=>$product['priceRangeV2']['minVariantPrice']['amount']??null,
            'currency'=>$product['priceRangeV2']['minVariantPrice']['currencyCode']??null,
            'matched'=>$local ? ['id'=>$local->id,'text'=>$local->product_name.' ('.$local->sub_product_no.')'] : null,
            'default_inventory'=>$match->default_inventory_type_id??null,
            'inventories'=>$request->user()->getAccessibleInventoryTypes()->map(fn ($type)=>['id'=>$type->id,'name'=>$type->name])->values(),
            'images'=>$images->gallery($gid)['images'],
        ]);
    }

    public function existing(Request $request,ShopifySyncService $sync,string $id)
    {
        $this->authorizeDisplay($request);
        $data = $request->validate(['sub_product_id'=>'required|integer|min:1','inventory_type_id'=>'required|integer|min:1']);
        $sub = (int)$data['sub_product_id']; $inventory = (int)$data['inventory_type_id'];
        $this->authorizedInventory($request,$inventory);
        $this->validateMatch($sync,$id,$sub);
        $detail = $this->findDetail($sub,$inventory);
        $this->authorizeWrite($request,$detail);

        if (!$detail) return response()->json(['detail'=>null]);
        $slots = [];
        foreach (self::SLOTS as $key) $slots[$key] = $detail->$key ? asset($detail->$key) : null;
        return response()->json(['detail'=>[
            'id'=>$detail->id,'product_name'=>$detail->product_name,'product_price'=>$detail->product_price,'images'=>$slots,
        ]]);
    }

    public function save(Request $request,ShopifySyncService $sync,ShopifyProductImageService $images,string $id)
    {
        $this->authorizeDisplay($request);
        $rules = [
            'sub_product_id'=>'required|integer|min:1','inventory_type_id'=>'required|integer|min:1',
            'product_name'=>'nullable|string|max:255','product_price'=>'nullable|numeric|min:0|max:99999999.99',
            'existing_id'=>'nullable|integer|min:1',
        ];
        foreach (self::SLOTS as $key) {
            $rules[$key] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072';
            $rules['sources.'.$key] = ['required','regex:/^(keep|none|[0-9]+)$/D'];
        }
        $data = $request->validate($rules);
        $sub = (int)$data['sub_product_id']; $inventory = (int)$data['inventory_type_id'];
        $this->authorizedInventory($request,$inventory);
        $this->validateMatch($sync,$id,$sub);
        $lock = Cache::lock('shopify.display.'.$sub.'.'.$inventory,600);
        abort_unless($lock->get(),409,'This display record is currently being saved. Try again shortly.');
        $createdFiles = [];
        $committed = false;
        try {
            $detail = $this->findDetail($sub,$inventory);
            $this->authorizeWrite($request,$detail);
            abort_if((int)($data['existing_id']??0)!==(int)($detail?->id??0),409,'Display settings changed. Reopen the form before saving.');
            $gallery = collect($images->gallery('gid://shopify/Product/'.$id)['images'])->keyBy('id');
            $fields = ['product_name'=>$data['product_name']??null,'product_price'=>$data['product_price']??null];
            foreach (self::SLOTS as $key) {
                $source = $data['sources'][$key];
                if ($request->hasFile($key)) {
                    $path = Storage::disk('public')->putFile('product_display_settings',$request->file($key));
                    if (!$path) throw new RuntimeException('Unable to store uploaded image.');
                    $createdFiles[] = $path;
                    $fields[$key] = 'storage/'.$path;
                } elseif ($source==='keep') {
                    if (!$detail) throw new RuntimeException('There is no existing image to retain.');
                } elseif ($source==='none') {
                    $fields[$key] = null;
                } else {
                    $image = $gallery->get($source);
                    if (!$image) throw new RuntimeException('Selected Shopify image no longer exists on this product.');
                    $file = $images->fetchImage($image,20*1024*1024);
                    try {
                        if (!in_array($file['extension'],['jpg','png','gif','webp'],true)) throw new RuntimeException('Choose a JPEG, PNG, GIF or WebP product photo.');
                        $info = getimagesizefromstring(stream_get_contents($file['stream']));
                        if (!$info || !in_array($info['mime']??null,['image/jpeg','image/png','image/gif','image/webp'],true)) throw new RuntimeException('Shopify returned an invalid photo.');
                        rewind($file['stream']);
                        $path = 'product_display_settings/'.Str::uuid().'.'.$file['extension'];
                        $createdFiles[] = $path;
                        if (!Storage::disk('public')->put($path,$file['stream'])) throw new RuntimeException('Unable to store Shopify photo.');
                        $fields[$key] = 'storage/'.$path;
                    } finally {
                        fclose($file['stream']);
                    }
                }
            }
            DB::transaction(function () use ($request,$sub,$inventory,$detail,$fields) {
                $current = $this->findDetail($sub,$inventory,true);
                abort_if((int)($current?->id??0)!==(int)($detail?->id??0)
                    || ($current && $detail && $current->getRawOriginal('updated_at')!==$detail->getRawOriginal('updated_at')),409,'Display settings changed. Reopen the form.');
                $this->authorizeWrite($request,$current);
                if ($current) $current->update($fields);
                else ProductDisplayDetail::create(['sub_product_id'=>$sub,'inventory_type_id'=>$inventory]+$fields);
            });
            $committed = true;
            // Do not remove old files automatically: older display records can share them.
            return response()->json(['message'=>'Product display settings saved successfully.']);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['message'=>$e instanceof RuntimeException && !($e instanceof \Illuminate\Database\QueryException)
                ? $e->getMessage() : 'Unable to save product display settings. Check the application log.'],422);
        } finally {
            try {
                if (!$committed && $createdFiles) Storage::disk('public')->delete($createdFiles);
            } finally { $lock->release(); }
        }
    }

    private function validateMatch(ShopifySyncService $sync,string $id,int $sub): void
    {
        abort_unless(SubProduct::where('active',1)->whereKey($sub)->exists(),422,'Choose an active Encore sub-product.');
        $match = $sync->matches()->where('product_gid','gid://shopify/Product/'.$id)->first();
        abort_if($match && (int)$match->sub_product_id!==$sub,422,'Use the matched Encore sub-product for this Shopify product.');
    }

    private function authorizeWrite(Request $request,?ProductDisplayDetail $detail): void
    {
        abort_unless($request->user()->can('manage product display settings')
            || $request->user()->can($detail ? 'edit product display settings' : 'create product display settings'),403);
    }
}
