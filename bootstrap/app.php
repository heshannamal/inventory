<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('shopify:process-sync')->everyMinute()->withoutOverlapping(30)->when(fn () => config('services.shopify.automatic_sync'));
        // $schedule->command('quickbooks:auto-sync')->daily()->at('00:10')->timezone('America/Los_Angeles')->withoutOverlapping();
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'super.admin' => \App\Http\Middleware\AllowSuperAdmin::class,
            'not.customer' => \App\Http\Middleware\NotCustomer::class,
            'pos.access' => \App\Http\Middleware\PosAccess::class,
            'api.token.auth' => \App\Http\Middleware\ApiTokenAuth::class,
            'api.user.auth' => \App\Http\Middleware\ApiUserAuth::class,
            'api.permission' => \App\Http\Middleware\CheckApiPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
