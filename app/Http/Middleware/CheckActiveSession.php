<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckActiveSession
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!$request->user()) {
            return response()->json([
                'message' => 'No hay sesión activa',
                'code' => 'NO_ACTIVE_SESSION'
            ], 401);
        }

        $token = $request->user()->currentAccessToken();

        if (!$token) {
            return response()->json([
                'message' => 'Token inválido',
                'code' => 'INVALID_TOKEN'
            ], 401);
        }

        if ($token->expires_at && $token->expires_at->isPast()) {
            return response()->json([
                'message' => 'Token expirado',
                'code' => 'EXPIRED_TOKEN'
            ], 401);
        }

        return $next($request);
    }
}
