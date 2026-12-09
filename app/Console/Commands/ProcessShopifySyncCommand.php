<?php

namespace App\Console\Commands;

use domain\Facades\ShopifyFacade\ShopifyQueueFacade;
use Illuminate\Console\Command;

class ProcessShopifySyncCommand extends Command
{
    protected $signature = 'shopify:process-sync';
    protected $description = 'Process pending Shopify POS orders and outbound stock movements';

    public function handle(): int
    {
        ShopifyQueueFacade::process();
        return self::SUCCESS;
    }
}
