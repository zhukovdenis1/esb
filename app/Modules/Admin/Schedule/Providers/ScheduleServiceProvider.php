<?php

namespace App\Modules\Admin\Schedule\Providers;

use App\Providers\BaseAdminModuleServiceProvider;

class ScheduleServiceProvider extends BaseAdminModuleServiceProvider
{
    protected string $moduleDir = __DIR__ . '/..';

    /**
     * Bootstrap any application services.
     * @throws \Exception
     */
    public function boot(): void
    {
        $this->initRouting(RouteServiceProvider::class);
        $this->initMigrations();
        //$this->initConfig(['schedule']);
    }
}
