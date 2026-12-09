<?php

namespace domain\Facades\ShopifyFacade;

use domain\Services\ShopifyService\ShopifyActivationService;
use Illuminate\Support\Facades\Facade;

class ShopifyActivationFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return ShopifyActivationService::class;
    }
}
