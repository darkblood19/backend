<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserExists
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if ($user && !$user->exists) {
            return response()->json([
                'message' => 'Usuario no encontrado',
                'code' => 'USER_NOT_FOUND'
            ], 404);
        }

        return $next($request);
    }
}
