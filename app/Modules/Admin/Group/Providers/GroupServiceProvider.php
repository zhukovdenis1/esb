<?php

namespace App\Modules\Admin\Group\Providers;

use App\Providers\BaseAdminModuleServiceProvider;

class GroupServiceProvider extends BaseAdminModuleServiceProvider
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
        //$this->initConfig(['groups', 'specialties', 'faculties', 'education_profiles']);
    }
}
