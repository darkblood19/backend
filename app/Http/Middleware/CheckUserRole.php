<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!$request->user()) {
            return response()->json([
                'message' => 'No hay sesión activa',
                'code' => 'NO_ACTIVE_SESSION'
            ], 401);
        }

        $user = $request->user();

        if (!$user->hasAnyRole($roles)) {
            return response()->json([
                'message' => 'No tienes permisos para acceder a este recurso',
                'code' => 'INSUFFICIENT_ROLE',
                'required_roles' => $roles,
                'user_roles' => $user->getRoleNames()->toArray(),
            ], 403);
        }

        return $next($request);
    }
}
