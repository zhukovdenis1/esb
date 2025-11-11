<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class BaseAdminRouteServiceProvider extends ServiceProvider
{
    protected string $moduleDir = '';
    public function boot(): void
    {
        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api/admin')
                ->group($this->moduleDir . '/Routes/api.php');
//            Route::middleware('api')
//                ->prefix('api/user')
//                ->group($this->moduleDir . '/Routes/user.php');
        });

    }
}
