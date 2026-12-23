<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class ShopifyService
{
    public function store(): string
    {
        $store = strtolower(trim((string) config('services.shopify.store')));
        if (!preg_match('/^[a-z0-9][a-z0-9-]*\.myshopify\.com$/D', $store)) {
            throw new RuntimeException('Configure SHOPIFY_STORE with the myshopify.com hostname.');
        }
        return $store;
    }

    private function token(): string
    {
        if ($token = config('services.shopify.token')) {
            return $token;
        }
        $id = config('services.shopify.client_id');
        $secret = config('services.shopify.client_secret');
        if (!$id || !$secret) {
            throw new RuntimeException('Configure Shopify app credentials.');
        }
        return Cache::remember('shopify.token.'.hash('sha256', $this->store().$id.$secret), now()->addHours(20), function () use ($id, $secret) {
            $response = Http::asForm()->timeout(15)->post('https://'.$this->store().'/admin/oauth/access_token', [
                'grant_type' => 'client_credentials', 'client_id' => $id, 'client_secret' => $secret,
            ]);
            if (!$response->successful() || !$response->json('access_token')) {
                throw new RuntimeException('Shopify authentication failed (HTTP '.$response->status().'). Verify app installation and credentials.');
            }
            return $response->json('access_token');
        });
    }

    public function query(string $query, array $variables = []): array
    {
        $response = Http::acceptJson()->withHeaders(['X-Shopify-Access-Token' => $this->token()])
            ->connectTimeout(5)->timeout(25)
            ->post('https://'.$this->store().'/admin/api/2026-10/graphql.json', [
                'query' => $query, 'variables' => (object) $variables,
            ]);
        if (!$response->successful() || $response->json('errors') || !is_array($response->json('data'))) {
            $messages = collect($response->json('errors') ?? [])->pluck('message')->filter()->implode('; ');
            throw new RuntimeException('Shopify API HTTP '.$response->status().': '.($messages ?: 'Verify app scopes and connection.'));
        }
        return $response->json('data');
    }

    public function listing(string $tab, ?string $cursor, ?string $search, int $first = 25): array
    {
        $fields = match ($tab) {
            'products' => 'id title description status featuredImage { url altText } priceRangeV2 { minVariantPrice { amount currencyCode } maxVariantPrice { amount currencyCode } }',
            'inventory' => 'id title sku price selectedOptions { name value } product { title featuredImage { url } } inventoryItem { id tracked } inventoryQuantity',
            'orders' => 'id name sourceName createdAt displayFinancialStatus displayFulfillmentStatus totalPriceSet { shopMoney { amount currencyCode } }',
        };
        $connection = match ($tab) { 'products' => 'products', 'inventory' => 'productVariants', 'orders' => 'orders' };
        $query = 'query($after: String, $search: String, $first: Int!) { '.$connection.'(first: $first, after: $after, query: $search) { nodes { '.$fields.' } pageInfo { hasNextPage endCursor } } }';
        return $this->query($query, ['after' => $cursor, 'search' => $search, 'first' => $first])[$connection];
    }

    public function variants(string $id, ?string $cursor): array
    {
        return $this->query('query($id: ID!, $after: String) { product(id: $id) { title variants(first: 25, after: $after) { nodes { title sku price selectedOptions { name value } inventoryQuantity } pageInfo { hasNextPage endCursor } } } }', ['id'=>$id, 'after'=>$cursor])['product'] ?? throw new RuntimeException('Product not found.');
    }

    public function levels(string $id, ?string $cursor): array
    {
        return $this->query('query($id: ID!, $after: String) { inventoryItem(id: $id) { sku tracked inventoryLevels(first: 25, after: $after) { nodes { location { id name } quantities(names: ["available"]) { name quantity } } pageInfo { hasNextPage endCursor } } } }', ['id'=>$id, 'after'=>$cursor])['inventoryItem'] ?? throw new RuntimeException('Inventory item not found.');
    }

    public function order(string $id, ?string $cursor): array
    {
        return $this->query('query($id: ID!, $after: String) { order(id: $id) { name sourceName createdAt displayFinancialStatus displayFulfillmentStatus lineItems(first: 25, after: $after) { nodes { id title variantTitle sku quantity originalUnitPriceSet { shopMoney { amount currencyCode } } } pageInfo { hasNextPage endCursor } } } }', ['id'=>$id, 'after'=>$cursor])['order'] ?? throw new RuntimeException('Order not found.');
    }

    public function adjustInventory(array $input, string $key): void
    {
        $result = $this->query('mutation($input:InventoryAdjustQuantitiesInput!,$key:String!){inventoryAdjustQuantities(input:$input) @idempotent(key:$key){inventoryAdjustmentGroup{reason} userErrors{code message}}}', ['input'=>$input,'key'=>$key])['inventoryAdjustQuantities'];
        if (!empty($result['userErrors']) || empty($result['inventoryAdjustmentGroup'])) {
            throw new RuntimeException('Shopify rejected stock movement: '.($result['userErrors'][0]['code']??'UNKNOWN').' '.($result['userErrors'][0]['message']??''));
        }
    }

    public function update(array $data): void
    {
        $current = (int) $data['current'];
        $amount = (int) $data['amount'];
        $quantity = match ($data['operation']) {
            'set' => $amount, 'increase' => $current + $amount, 'decrease' => $current - $amount,
        };
        if ($quantity < 0 || $quantity > 2147483647) {
            throw new RuntimeException('Resulting quantity must be between zero and 2147483647.');
        }
        $result = $this->query('mutation($input: InventorySetQuantitiesInput!, $key: String!) { inventorySetQuantities(input: $input) @idempotent(key: $key) { inventoryAdjustmentGroup { reason } userErrors { message } } }', [
            'key' => $data['key'],
            'input' => [
                'name'=>'available', 'reason'=>'correction',
                'quantities'=>[[
                    'inventoryItemId'=>$data['item'], 'locationId'=>$data['location'],
                    'quantity'=>$quantity, 'changeFromQuantity'=>$current,
                ]],
            ],
        ])['inventorySetQuantities'];
        if (!empty($result['userErrors']) || empty($result['inventoryAdjustmentGroup'])) {
            throw new RuntimeException('Stock update rejected. Refresh the location quantity before trying again.');
        }
    }
}
