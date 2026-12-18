<?php

namespace Tests\Unit;

use domain\Services\ShopifyService\ShopifyAutoSyncPolicy;
use PHPUnit\Framework\TestCase;

final class ShopifyAutoSyncPolicyTest extends TestCase
{
    private function row(bool $mapped = true, int $qty = 0): array
    {
        return [
            'mapped' => $mapped,
            'mapping' => $mapped ? (object)['id'=>1] : null,
            'id' => 'variant-1',
            'product' => ['id'=>'product-1'],
            'location' => ['id'=>'location-1'],
            'qty' => $qty,
            'local' => 8,
        ];
    }

    public function test_unmatched_stock_does_not_prevent_a_mapped_zero_balance(): void
    {
        $rows = [$this->row(false), $this->row(true, 0), $this->row(true, 12)];
        $eligible = array_values(array_filter($rows, fn ($row)=>ShopifyAutoSyncPolicy::eligible($row, [])));
        self::assertSame([0, 12], array_column($eligible, 'qty'));
    }

    public function test_pending_pos_order_blocks_only_its_own_variant_and_location(): void
    {
        $order = ['retailLocation'=>['id'=>'location-1'], 'items'=>[
            ['variant'=>['id'=>'variant-1','product'=>['id'=>'product-1']]],
            ['variant'=>['id'=>'unmatched-variant','product'=>['id'=>'other-product']]],
        ]];
        self::assertFalse(ShopifyAutoSyncPolicy::eligible($this->row(), [$order]));
        self::assertTrue(ShopifyAutoSyncPolicy::eligible(array_replace($this->row(), ['id'=>'variant-2']), [$order]));
        self::assertTrue(ShopifyAutoSyncPolicy::eligible(array_replace($this->row(), ['location'=>['id'=>'location-2']]), [$order]));
    }

    public function test_unknown_order_lines_are_conservatively_blocked(): void
    {
        $order = ['retailLocation'=>['id'=>'location-1'], 'items'=>[['variant'=>null]]];
        self::assertFalse(ShopifyAutoSyncPolicy::eligible($this->row(), [$order]));
        self::assertTrue(ShopifyAutoSyncPolicy::eligible(array_replace($this->row(), ['location'=>['id'=>'location-2']]), [$order]));
    }
}
