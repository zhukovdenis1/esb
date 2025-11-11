<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Автоматическое обнаружение модульных сервис-провайдеров.
     */
    protected function getModuleServiceProviders(): array
    {
        $providers = [];
        $modulesPath = app_path('Modules');
        $moduleFolder = $this->getModuleFolder();
        $modulesPath = $modulesPath . '/' . $moduleFolder;

        if (!is_dir($modulesPath)) {
            return $providers;
        }

        $modules = scandir($modulesPath);

        foreach ($modules as $module) {
            if ($module === '.' || $module === '..') {
                continue;
            }

            $providerPath = "{$modulesPath}/{$module}/Providers/{$module}ServiceProvider.php";

            $providerClass = "\\App\\Modules\\{$moduleFolder}\\{$module}\\Providers\\{$module}ServiceProvider";

            if (file_exists($providerPath) && class_exists($providerClass)) {
                $providers[] = $providerClass;
            }
        }

        return $providers;
    }

    /**
     * Регистрация сервисов приложения.
     */
    public function register(): void
    {
        foreach ($this->getModuleServiceProviders() as $provider) {
            $this->app->register($provider);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    protected function getModuleFolder(): ?string
    {
        $request = $this->app->make('request');

        if ($request && $request->is('api/admin*')) {
            return 'Admin';
        }

        if ($request && $request->is('api/user*')) {
            return 'User';
        }

        return null;
    }
}
