<?php

namespace App\Console\Commands;

use App\Models\InventoryType;
use App\Models\MasterStock;
use App\Models\SalesChannelSubProduct;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillSalesChannelSubProductInventoryTypesCommand extends Command
{
    protected $signature = 'sales-channel-sub-products:backfill-inventory-types
                            {--dry-run : Preview planned updates and inserts without modifying the database}
                            {--only-active-stock : Only consider master_stocks rows where is_active = 1}';

    protected $description = 'Backfill NULL inventory_type_id values in sales_channel_sub_products using master_stocks';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $onlyActiveStock = (bool) $this->option('only-active-stock');

        $nullRows = SalesChannelSubProduct::whereNull('inventory_type_id')
            ->orderBy('id')
            ->get();

        if ($nullRows->isEmpty()) {
            $this->info('No sales_channel_sub_products rows with NULL inventory_type_id found.');
            return self::SUCCESS;
        }

        $subProductIds = $nullRows->pluck('sub_product_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $validInventoryTypeIds = InventoryType::pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        // Fetch distinct (sub_product_id, inventory_type_id) pairs from master_stocks
        $stockQuery = MasterStock::whereIn('sub_product_id', $subProductIds)
            ->whereNotNull('inventory_type_id')
            ->where('inventory_type_id', '>', 0);

        if (!empty($validInventoryTypeIds)) {
            $stockQuery->whereIn('inventory_type_id', $validInventoryTypeIds);
        }

        if ($onlyActiveStock) {
            $stockQuery->where('is_active', 1);
        }

        $inventoryTypesBySubProduct = $stockQuery
            ->select('sub_product_id', 'inventory_type_id')
            ->distinct()
            ->orderBy('sub_product_id')
            ->orderBy('inventory_type_id')
            ->get()
            ->groupBy('sub_product_id')
            ->map(fn ($rows) => $rows->pluck('inventory_type_id')->map(fn ($id) => (int) $id)->unique()->values()->all())
            ->toArray();

        // Build lookup of already-populated (sales_channel_id, sub_product_id, inventory_type_id) tuples
        $existingKeys = [];
        SalesChannelSubProduct::whereIn('sub_product_id', $subProductIds)
            ->whereNotNull('inventory_type_id')
            ->get(['sales_channel_id', 'sub_product_id', 'inventory_type_id'])
            ->each(function ($row) use (&$existingKeys) {
                $key = "{$row->sales_channel_id}|{$row->sub_product_id}|{$row->inventory_type_id}";
                $existingKeys[$key] = true;
            });

        $toUpdate = [];
        $toCreate = [];
        $toSoftDelete = [];
        $skipped = [];
        $tableRows = [];

        foreach ($nullRows as $row) {
            $channelId = (int) $row->sales_channel_id;
            $subProductId = (int) $row->sub_product_id;
            $invIds = $inventoryTypesBySubProduct[$subProductId] ?? [];

            if (empty($invIds)) {
                $skipped[] = $row;
                $tableRows[] = [
                    'SKIP',
                    $row->id,
                    $channelId,
                    $subProductId,
                    'NULL',
                    $row->is_active,
                    'No matching master_stocks records found',
                ];
                continue;
            }

            $missingInvIds = [];
            foreach ($invIds as $invId) {
                $key = "{$channelId}|{$subProductId}|{$invId}";
                if (!isset($existingKeys[$key])) {
                    $missingInvIds[] = $invId;
                }
            }

            if (empty($missingInvIds)) {
                $toSoftDelete[] = $row;
                $tableRows[] = [
                    'SOFT_DELETE',
                    $row->id,
                    $channelId,
                    $subProductId,
                    '-',
                    $row->is_active,
                    'All inventory types (' . implode(', ', $invIds) . ') already exist',
                ];
                continue;
            }

            $firstInvId = array_shift($missingInvIds);
            $existingKeys["{$channelId}|{$subProductId}|{$firstInvId}"] = true;
            $toUpdate[] = [
                'row' => $row,
                'inventory_type_id' => $firstInvId,
            ];
            $tableRows[] = [
                'UPDATE',
                $row->id,
                $channelId,
                $subProductId,
                $firstInvId,
                $row->is_active,
                'Set inventory_type_id on existing row',
            ];

            foreach ($missingInvIds as $extraInvId) {
                $existingKeys["{$channelId}|{$subProductId}|{$extraInvId}"] = true;
                $toCreate[] = [
                    'sales_channel_id' => $channelId,
                    'sub_product_id' => $subProductId,
                    'inventory_type_id' => $extraInvId,
                    'is_active' => $row->is_active,
                ];
                $tableRows[] = [
                    'CREATE',
                    'NEW',
                    $channelId,
                    $subProductId,
                    $extraInvId,
                    $row->is_active,
                    "Cloned from SCSP #{$row->id} for additional inventory type",
                ];
            }
        }

        $this->table(
            ['Action', 'SCSP ID', 'Sales Channel ID', 'Sub Product ID', 'Inventory Type ID', 'Is Active', 'Note'],
            $tableRows
        );

        $this->newLine();
        $this->info(sprintf(
            'Summary: scanned=%d, update=%d, create=%d, soft_delete=%d, skipped=%d',
            $nullRows->count(),
            count($toUpdate),
            count($toCreate),
            count($toSoftDelete),
            count($skipped)
        ));

        if ($dryRun) {
            $this->warn('Dry run complete. No database changes were made.');
            return self::SUCCESS;
        }

        DB::transaction(function () use ($toUpdate, $toCreate, $toSoftDelete) {
            foreach ($toUpdate as $item) {
                $item['row']->inventory_type_id = $item['inventory_type_id'];
                $item['row']->save();
            }

            foreach ($toCreate as $payload) {
                SalesChannelSubProduct::create($payload);
            }

            foreach ($toSoftDelete as $row) {
                $row->delete();
            }
        });

        $this->info('Backfill completed successfully.');

        return self::SUCCESS;
    }
}
