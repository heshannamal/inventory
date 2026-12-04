<?php

namespace App\Http\Controllers;

use App\Services\ShopifyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ShopifyController extends Controller
{
    public function index(Request $request, ShopifyService $shopify)
    {
        $data = $request->validate([
            'tab'=>'nullable|in:products,inventory,orders',
            'cursor'=>'nullable|string|max:2048',
            'search'=>'nullable|string|max:200',
            'detail'=>'nullable|string|max:200',
        ]);
        $tab = $data['tab'] ?? 'products';
        $detail = $data['detail'] ?? null;
        $cursor = $data['cursor'] ?? null;
        $search = $data['search'] ?? null;
        $listing = null;
        $record = null;
        $error = null;
        try {
            if ($detail) {
                $record = match ($tab) {
                    'products' => $shopify->variants($detail, $cursor),
                    'inventory' => $shopify->levels($detail, $cursor),
                    'orders' => $shopify->order($detail, $cursor),
                };
                $listing = $record[match ($tab) {'products'=>'variants','inventory'=>'inventoryLevels','orders'=>'lineItems'}];
            } else {
                $listing = $shopify->listing($tab, $cursor, $search);
            }
        } catch (\Exception $e) {
            $error = $e instanceof RuntimeException && get_class($e) === RuntimeException::class
                ? $e->getMessage() : 'Shopify connection unavailable. Check configuration and try again.';
        }
        return view('pages.shopify.index', compact('tab','detail','cursor','search','listing','record','error'));
    }

    public function updateInventory(Request $request, ShopifyService $shopify)
    {
        $data = $request->validate([
            'item'=>['required','regex:/^gid:\/\/shopify\/InventoryItem\/[0-9]+$/D'],
            'location'=>['required','regex:/^gid:\/\/shopify\/Location\/[0-9]+$/D'],
            'operation'=>'required|in:set,increase,decrease',
            'current'=>'required|integer|min:-2147483648|max:2147483647',
            'amount'=>'required|integer|min:0|max:2147483647',
            'key'=>'required|uuid',
        ]);
        try {
            $shopify->update($data);
            Log::info('Shopify inventory updated', array_merge($data, ['user_id'=>$request->user()->id]));
            $flash = ['success'=>'Shopify stock updated successfully.'];
        } catch (\Exception $e) {
            $flash = ['shopify_error'=>'Stock update could not be confirmed. Refresh inventory before attempting another update.'];
        }
        return redirect()->route('shopify.index', ['tab'=>'inventory','detail'=>$data['item']])->with($flash);
    }
}
