<?php

namespace domain\Facades\ShopifyFacade;

use domain\Services\ShopifyService\ShopifyQueueService;
use Illuminate\Support\Facades\Facade;

class ShopifyQueueFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return ShopifyQueueService::class;
    }
}
