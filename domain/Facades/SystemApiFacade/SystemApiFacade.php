<?php

namespace domain\Facades\SystemApiFacade;

use domain\Services\SystemApiService\SystemApiService;
use Illuminate\Support\Facades\Facade;

class SystemApiFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return SystemApiService::class;
    }
}
