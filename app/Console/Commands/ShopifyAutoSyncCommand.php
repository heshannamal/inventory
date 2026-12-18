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
        if (!$service->run()) {
            $this->error('Shopify synchronization could not complete. See Auto Sync Logs.');
            return self::FAILURE;
        }

        $this->info('Shopify synchronization check finished. See Auto Sync Logs for details.');
        return self::SUCCESS;
    }
}

