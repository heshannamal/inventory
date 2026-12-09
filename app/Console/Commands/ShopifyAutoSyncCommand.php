<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use domain\Services\ShopifyService\ShopifyAutoSyncService;

class ShopifyAutoSyncCommand extends Command
{
    protected $signature = 'shopify:auto-sync';
    protected $description = 'Verify Shopify mappings and process enabled automatic synchronization';

    public function handle(ShopifyAutoSyncService $service): int
    {
        $service->run();
        return self::SUCCESS;
    }
}
