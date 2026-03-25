<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RateLimitByRole
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();
        $cacheKey = "rate_limit:{$user->id}:{$routeName}";

        $limits = $user->hasRole('admin') ?
            ['limit' => 1000, 'window' => 60] :
            ['limit' => 100, 'window' => 60];

        $current = \Illuminate\Support\Facades\Cache::get($cacheKey, 0);

        if ($current >= $limits['limit']) {
            return response()->json([
                'message' => 'Límite de solicitudes excedido',
                'code' => 'RATE_LIMIT_EXCEEDED',
                'limit' => $limits['limit'],
                'window' => $limits['window'] . ' segundos',
            ], 429);
        }

        \Illuminate\Support\Facades\Cache::put(
            $cacheKey,
            $current + 1,
            now()->addSeconds($limits['window'])
        );

        return $next($request);
    }
}
