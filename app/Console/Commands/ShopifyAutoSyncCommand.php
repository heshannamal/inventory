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
        $ok = $service->run();
        if ($ok) $this->info('Shopify synchronization cycle finished. See Shopify Auto Sync Logs.');
        else $this->error('Shopify synchronization reported errors. See Shopify Auto Sync Logs and Laravel logs.');
        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
