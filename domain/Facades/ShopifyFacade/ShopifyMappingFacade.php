<?php

namespace domain\Facades\ShopifyFacade;

use domain\Services\ShopifyService\ShopifyMappingService;
use Illuminate\Support\Facades\Facade;

class ShopifyMappingFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return ShopifyMappingService::class;
    }
}
