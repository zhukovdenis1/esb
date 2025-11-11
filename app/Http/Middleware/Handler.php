<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Configuration\Middleware as BaseMiddleware;

class Handler
{
    protected array $aliases = [
    ];

    protected array $apiMiddlewareGroup = [
        Auth::class,
        //JsonUnescapeUnicode::class
    ];

    protected array $middlewareAliases = [
    ];

    public function __invoke(BaseMiddleware $middleware): BaseMiddleware
    {
        if ($this->aliases) {
            $middleware->alias($this->aliases);
        }

        $middleware->appendToGroup('api', $this->apiMiddlewareGroup);

        $middleware->alias($this->middlewareAliases);

        return $middleware;
    }
}
