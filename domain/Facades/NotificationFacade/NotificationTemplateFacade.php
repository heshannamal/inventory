<?php

namespace domain\Facades\NotificationFacade;

use domain\Services\NotificationService\NotificationTemplateService;
use Illuminate\Support\Facades\Facade;

class NotificationTemplateFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return NotificationTemplateService::class;
    }
}
