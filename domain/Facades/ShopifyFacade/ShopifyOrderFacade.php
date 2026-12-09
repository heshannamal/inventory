<?php

namespace domain\Facades\ShopifyFacade;

use domain\Services\ShopifyService\ShopifyOrderService;
use Illuminate\Support\Facades\Facade;

class ShopifyOrderFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return ShopifyOrderService::class;
    }
}
