<?php

namespace App\Http\Controllers;

use App\Models\{SubProduct, SalesChannel, Size, ColorMaster, InventoryType, ShopifyWebhookEvent};
use App\Services\{ShopifySyncService, ShopifyPaginationService};
use domain\Facades\ShopifyFacade\ShopifyMappingFacade;
use Illuminate\Http\Request;

class ShopifyOnboardingController extends Controller
{
    public function products(Request $request, ShopifySyncService $sync, ShopifyPaginationService $pagination)
    {
        $filters = $request->validate(['search' => 'nullable|string|max:150', 'unmatched' => 'nullable|boolean', 'page' => 'nullable|integer|min:1']);
        $search = $filters['search'] ?? '';
        $unmatched = $request->boolean('unmatched', true);
        $query = 'status:active'.($search !== '' ? ' AND "'.addcslashes($search, '"\\').'"' : '');
        $matches = $sync->matches()->get()->keyBy('product_gid');
        $records = $pagination->records(['products', $query], fn ($cursor) => $sync->api->listing('products', $cursor, $query, 100));
        if ($unmatched) $records = $records->reject(fn ($product) => $matches->get($product['id'])->sales_channel_id ?? false)->values();
        $products = $pagination->paginate($records, $request);
        $suggestions = ShopifyMappingFacade::suggestions($products->items());
        $locals = SubProduct::whereIn('id', $matches->pluck('sub_product_id'))->get()->keyBy('id');
        $channels = SalesChannel::where('is_active', 1)->orderBy('name')->get();

        return view('pages.shopify.mapping', compact('products', 'matches', 'suggestions', 'locals', 'channels', 'search', 'unmatched'));
    }

    public function saveProducts(Request $request)
    {
        $data = $request->validate([
            'sales_channel_id' => 'required|integer',
            'items' => 'required|array|min:1|max:25',
            'items.*.product' => ['required','distinct','regex:/^gid:\/\/shopify\/Product\/[0-9]+$/D'],
            'items.*.sub_product_id' => 'required|integer',
        ]);

        try {
            ShopifyMappingFacade::saveProducts($data['items'], $data['sales_channel_id']);
            return back();
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            return back()->with('shopify_error', 'Unable to save selected matches. Check mappings and permissions.');
        }
    }

    public function options(Request $request, ShopifySyncService $sync)
    {
        $mappings = ShopifyMappingFacade::optionMatches()->orderBy('kind')->orderBy('remote_value')->paginate(25);
        $sizes = Size::where('active', 1)->whereIn('size_type', [1,2])->whereNotIn('id', [17,18,19,20,21,22])->orderBy('size_name')->get();
        $colors = ColorMaster::orderBy('pantone_code')->get();
        $types = InventoryType::where('is_active', 1)->orderBy('name')->get();
        $locations = $sync->locations();
        $sizeNames = $sizes->pluck('size_name', 'id');
        $colorNames = $colors->mapWithKeys(fn ($color) => [$color->id => $color->pantone_code ?? $color->hex]);
        $typeNames = $types->pluck('name', 'id');
        $locationNames = collect($locations)->pluck('name', 'id');

        $mappings->getCollection()->transform(function ($mapping) use ($sizeNames, $colorNames, $typeNames, $locationNames) {
            $mapping->local_label = match ($mapping->kind) {
                'size' => $sizeNames->get($mapping->local_id),
                'color' => $colorNames->get($mapping->local_id),
                'location' => $typeNames->get($mapping->local_id),
                default => null,
            };
            $mapping->remote_label = $mapping->kind === 'location'
                ? $locationNames->get($mapping->remote_value, $mapping->remote_value)
                : $mapping->remote_value;
            return $mapping;
        });

        $mappingKinds = ['size' => 'Size', 'color' => 'Color', 'location' => 'Location'];
        return view('pages.shopify.options', compact('mappings', 'sizes', 'colors', 'types', 'locations', 'mappingKinds'));
    }

    public function saveOption(Request $request)
    {
        abort_unless($request->user()->can('manage stock adjustment'), 403);
        $data = $request->validate(['kind' => 'required|in:size,color,location', 'remote_value' => 'required|string|max:191', 'local_id' => 'required|integer']);
        try {
            ShopifyMappingFacade::saveOption($data['kind'], $data['remote_value'], $data['local_id']);
            return back();
        } catch (\Throwable $e) {
            report($e);
            return back()->with('shopify_error', 'Unable to save option mapping. Check the selected value.');
        }
    }

    public function queue(Request $request, ShopifySyncService $sync)
    {
        $jobs = \App\Models\ShopifyInventorySyncJob::where('store', $sync->api->store())->latest('id')->paginate(25);
        return view('pages.shopify.queue', compact('jobs'));
    }

    public function retryEvent(Request $request, ShopifySyncService $sync, int $id)
    {
        abort_unless($request->user()->can('manage stock adjustment'), 403);
        ShopifyWebhookEvent::where('store', $sync->api->store())->where('id', $id)
            ->whereIn('topic', ['orders/create', 'orders/paid'])->whereIn('status', ['retry', 'review'])
            ->update(['status' => 'pending', 'attempts' => 0, 'next_attempt_at' => null]);
        return back();
    }

    public function retryJob(Request $request, ShopifySyncService $sync, int $id)
    {
        abort_unless($request->user()->can('manage stock adjustment'), 403);
        \App\Models\ShopifyInventorySyncJob::where('store', $sync->api->store())->where('id', $id)
            ->whereIn('status', ['retry', 'review'])
            ->where(fn ($q) => $q->whereNull('first_attempt_at')->orWhere('first_attempt_at', '>', now()->subHours(20)))
            ->update(['status' => 'pending', 'attempts' => 0, 'next_attempt_at' => null]);
        return back();
    }

    public function outbound(Request $request)
    {
        abort_unless($request->user()->can('manage stock adjustment'), 403);
        $data = $request->validate(['ids' => 'required|array|min:1|max:25', 'ids.*' => 'required|integer|distinct', 'verified' => 'accepted']);
        try {
            \domain\Facades\ShopifyFacade\ShopifyActivationFacade::enableOutbound($data['ids']);
            return back();
        } catch (\Throwable $e) {
            report($e);
            return back()->with('shopify_error', get_class($e) === \RuntimeException::class ? $e->getMessage() : 'Activation failed. Check application logs.');
        }
    }

    public function events(Request $request, ShopifySyncService $sync)
    {
        $events = ShopifyWebhookEvent::where('store', $sync->api->store())->latest('id')->paginate(25);
        return view('pages.shopify.events', compact('events'));
    }
}
