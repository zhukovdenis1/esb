<?php

return [
    App\Providers\AppServiceProvider::class,
    //App\Providers\TelescopeServiceProvider::class,
    // Добавляем Telescope только для локальной среды
    ...(env('APP_ENV') === 'local' ? [
        App\Providers\TelescopeServiceProvider::class,
    ] : []),
];
