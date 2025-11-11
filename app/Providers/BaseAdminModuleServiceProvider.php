<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class BaseAdminModuleServiceProvider extends ServiceProvider
{
    protected string $moduleDir = '';

    protected function initRouting(string $routingProviderName):void
    {
        $this->app->register($routingProviderName);
    }

    protected function initMigrations(): void
    {
        $moduleName = str_replace('ServiceProvider', '', class_basename(static::class));
        $this->loadMigrationsFrom(base_path() . '/database/migrations/' . $moduleName);
    }

    /**
     * @throws \Exception
     */
    protected function initConfig(array $configNames): void
    {
        foreach ($configNames as $configName) {
            if (file_exists($this->moduleDir . '/Config/' . $configName . '.php')) {
                $this->mergeConfigFrom($this->moduleDir . '/Config/' . $configName . '.php', $configName);
            }
        }
    }

}
