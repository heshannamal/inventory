<?php

namespace domain\Facades\NotificationFacade;

use domain\Services\NotificationService\NotificationService;
use Illuminate\Support\Facades\Facade;

class NotificationFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return NotificationService::class;
    }
}
