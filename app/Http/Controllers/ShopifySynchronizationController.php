<?php

namespace App\Http\Controllers;

use App\Services\{ShopifySyncService, ShopifyPaginationService};
use domain\Facades\ShopifyFacade\ShopifyOrderFacade;
use Illuminate\Http\Request;
use domain\Services\ShopifyService\ShopifyReadinessService;

class ShopifySynchronizationController extends Controller
{
    public function index(Request $request, ShopifySyncService $sync, ShopifyPaginationService $pagination, ShopifyReadinessService $readiness)
    {
        $data = $request->validate(['tab'=>'nullable|in:orders,products,inventory','page'=>'nullable|integer|min:1']);
        $tab = $data['tab'] ?? 'orders';
        $error = null;
        $rows = null;
        $counts = [];
        $complete = $automatic = $channelActive = false;
        try {
            $automatic = (bool) ($readiness->setting()->automatic_sync ?? false);
            $snapshot = $readiness->snapshot();
            ['counts'=>$counts,'pendingOrders'=>$pendingOrders,'pendingProducts'=>$pendingProducts,'pendingStock'=>$pendingStock,'complete'=>$complete,'channelActive'=>$channelActive] = $snapshot;
            $rows = $pagination->paginate(match($tab){'products'=>$pendingProducts,'inventory'=>$pendingStock,default=>$pendingOrders},$request);
        } catch (\Throwable $e) {
            report($e);
            $error = 'Unable to load synchronization status. Check Shopify connection and migrations.';
        }
        return view('pages.shopify.synchronization',compact('tab','rows','counts','error','complete','automatic','channelActive'));
    }

    public function acknowledgeAutoMovements(Request $request, \domain\Services\ShopifyService\ShopifyAutoSyncService $worker)
    {
        abort_unless($request->user()->can('manage orders') && $request->user()->can('manage stock adjustment'),403);
        $request->validate(['verified'=>'accepted']);
        try {
            $worker->acknowledgeReconciliation();
            return back()->with('success','Reviewed movements closed without replay.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('shopify_error',get_class($e)===\RuntimeException::class?$e->getMessage():'Unable to close reviewed movements.');
        }
    }

    public function autoLogs(ShopifySyncService $sync)
    {
        $logs = \App\Models\ShopifyAutoSyncLog::where('store',$sync->api->store())->latest('id')->paginate(25);
        $movements = \App\Models\ShopifyAutoMovement::where('store',$sync->api->store())->where('status','!=','completed')->latest('id')->limit(50)->get();
        return view('pages.shopify.auto-sync',compact('logs','movements'));
    }

    public function comparison(Request $request, ShopifyReadinessService $readiness, ShopifyPaginationService $pagination)
    {
        $filters = $request->validate(['search'=>'nullable|string|max:150','different'=>'nullable|boolean','page'=>'nullable|integer|min:1']);
        $rows = null;
        $error = null;
        try {
            $records = $readiness->catalogSnapshot()['comparison'];
            $search = strtolower($filters['search']??'');
            $records = $records->filter(fn ($row)=>($search==='' || str_contains(strtolower($row['product']['title'].' '.$row['title']),$search))
                && (!$request->boolean('different') || !$row['mapped'] || $row['local']!==$row['qty']));
            $rows = $pagination->paginate($records->sortBy(fn ($row)=>$row['product']['title'].' '.$row['title'])->values(),$request);
        } catch (\Throwable $e) {
            report($e);
            $error = 'Unable to compare inventory. Check Shopify connection and migrations.';
        }
        return view('pages.shopify.comparison',compact('rows','error'));
    }

    public function automatic(Request $request, ShopifyReadinessService $readiness)
    {
        abort_unless($request->user()->can('manage orders') && $request->user()->can('manage stock adjustment'),403);
        $data = $request->validate(['enabled'=>'required|boolean']);
        try {
            $readiness->setAutomatic((bool)$data['enabled']);
            return back()->with('success','Automatic synchronization setting saved.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('shopify_error',get_class($e)===\RuntimeException::class?$e->getMessage():'Unable to verify synchronization status.');
        }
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
