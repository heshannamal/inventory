<?php

namespace domain\Services\ShopifyService;

use App\Models\ShopifyStockMatch;
use App\Services\ShopifySyncService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ShopifyActivationService
{
    public function __construct(private ShopifySyncService $sync)
    {
    }

    public function requestActivation(array $ids, bool $enable): void
    {
        DB::transaction(function () use ($ids, $enable) {
            $matches = $this->sync->matches()->get()->keyBy('id');
            $rows = ShopifyStockMatch::whereIn('id', $ids)
                ->whereIn('product_match_id', $matches->keys())
                ->lockForUpdate()->get();

            if ($rows->count() !== count($ids)) {
                throw new RuntimeException('One or more stock mappings are unavailable.');
            }

            foreach ($rows as $row) {
                if ($enable && !$row->initialized_at) {
                    throw new RuntimeException('Verify initial stock before requesting synchronization.');
                }

                if ($enable) {
                    $row->sync_requested_at = now();
                    $row->paused_at = null;
                } else {
                    $row->sync_requested_at = null;
                    $row->paused_at = now();
                }
                $row->save();

                $this->sync->activity($enable ? 'sync_requested' : 'sync_paused',
                    $enable ? 'Automatic synchronization requested; processing not enabled' : 'Synchronization paused',
                    ['stock_match_id' => $row->id, 'variant' => $row->variant_gid, 'location' => $row->location_gid]);
            }
        });
    }
}
