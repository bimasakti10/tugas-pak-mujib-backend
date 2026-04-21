<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $jwt = $request->bearerToken();

        if($jwt == 'null' || $jwt == '') {
            return response()->json([
                'msg' => 'Akses Ditolak, Token tidak memenuhi'
            ],401);

        } else {
            $jwtDecode = JWT::Decode($jwt, new Key(env('JWT_SECRET_KEY'), 'HS256'));

            if($jwtDecode->role == 'admin') {
                return $next($request);
            }

            return response()->json ([
                'msg' => 'Akses Ditolak, token tidak memenuhi'
            ],401);
        }
    }
}
