<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class Auth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request, Closure $next): JsonResponse|Response
    {
        if (app()->isLocal()) {
            return $next($request);
        }

        $apiKey = $request->header('X-API-KEY');

        if (empty($apiKey)) {
            throw new AuthenticationException();
        }

        $routePath = $request->path();

        if (str_starts_with($routePath, 'api/admin')) {
            if ($apiKey !== config('admin_api_key')) {
                throw new AuthenticationException();
            }
        } else {
            if ($apiKey !== config('user_api_key')) {
                throw new AuthenticationException();
            }
        }

        return $next($request);
    }
}

