<?php

namespace domain\Facades\ProductMasterFacade;

use domain\Services\ProductMasterService\ProductMasterService;
use Illuminate\Support\Facades\Facade;

class ProductMasterFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return ProductMasterService::class;
    }
}
