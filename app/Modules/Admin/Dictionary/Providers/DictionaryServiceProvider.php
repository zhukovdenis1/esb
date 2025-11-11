<?php

namespace App\Modules\Admin\Dictionary\Providers;

use App\Providers\BaseAdminModuleServiceProvider;

class DictionaryServiceProvider extends BaseAdminModuleServiceProvider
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
        //$this->initConfig(['addresses']);
    }
}
