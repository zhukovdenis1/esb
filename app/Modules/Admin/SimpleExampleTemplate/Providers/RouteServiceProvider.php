<?php

namespace App\Modules\Admin\SimpleExampleTemplate\Providers;

use App\Providers\BaseAdminRouteServiceProvider;

class RouteServiceProvider extends BaseAdminRouteServiceProvider
{
    protected string $moduleDir = __DIR__ . '/..';
}
