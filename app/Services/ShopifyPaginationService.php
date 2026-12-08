<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class ShopifyPaginationService
{
    public function __construct(private ShopifyService $shopify)
    {
    }

    /**
     * Cache complete, filtered API result sets briefly so numbered pages have
     * accurate totals and do not repeat remote cursor traversal.
     * Never use these snapshots to authorize inventory writes.
     */
    public function records(array $scope, callable $fetch, bool $cache = true): Collection
    {
        $key = 'shopify.pagination.v1.'.hash('sha256', json_encode([
            $this->shopify->store(),
            hash('sha256', (string) config('services.shopify.client_id').':'.(string) config('services.shopify.token')),
            $scope,
        ], JSON_THROW_ON_ERROR));

        $load = function () use ($fetch) {
            $records = [];
            $cursor = null;
            $seen = [];

            do {
                $page = $fetch($cursor);
                foreach ($page['nodes'] as $index => $node) {
                    $key = $node['id'] ?? 'row:'.count($records);
                    $records[$key] = $node;
                }

                if (!$page['pageInfo']['hasNextPage']) {
                    break;
                }

                $cursor = $page['pageInfo']['endCursor'] ?? null;
                if (!$cursor || isset($seen[$cursor])) {
                    throw new RuntimeException('Shopify returned an invalid pagination cursor.');
                }
                $seen[$cursor] = true;
            } while (true);

            return array_values($records);
        };

        return collect($cache ? Cache::remember($key, now()->addMinutes(2), $load) : $load());
    }

    public function paginate(Collection $records, Request $request, int $perPage = 25): LengthAwarePaginator
    {
        $total = $records->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min($lastPage, max(1, (int) $request->input('page', 1)));

        return new LengthAwarePaginator(
            $records->forPage($page, $perPage)->values(),
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->except(['page', 'cursor']),
            ]
        );
    }
}
