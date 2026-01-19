<?php

namespace App\Http\Middleware;

use Closure;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;

class JwtProductsMiddleware
{
    public function handle($request, Closure $next)
    {
        try {
            // intenta autenticar el token JWT
            $user = JWTAuth::parseToken()->authenticate();
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token no válido o no proporcionado para Products'
            ], 401);
        }

        return $next($request);
    }
}
