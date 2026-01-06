<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Authenticate
{
    public function handle(Request $request, Closure $next)
    {
        // Sementara, bypass tanpa auth (kalau belum pakai login sesungguhnya)
        return $next($request);
    }
}
