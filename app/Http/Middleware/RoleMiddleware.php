<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        $user = auth('api')->user();

        if (!in_array($user->role, $roles, true)) {
            return response()->json([
                'success' => false,
                'code' => 403,  
                'message' => 'Anda tidak memiliki izin'
            ], 403);
        }

        return $next($request);
    }
}