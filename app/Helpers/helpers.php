<?php

use App\Services\EmailNotificationBuilderService;
use App\Services\NotificationBuilderService;

if (!function_exists('email_Notify')) {
    function email_Notify(): EmailNotificationBuilderService
    {
        return app(EmailNotificationBuilderService::class);
    }
}

if (!function_exists('app_Notify')) {
    function app_Notify(): NotificationBuilderService
    {
        return app(NotificationBuilderService::class);
    }
}
