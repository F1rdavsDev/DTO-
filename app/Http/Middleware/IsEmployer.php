<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsEmployer
{
    public function handle(Request $request, Closure $next)
    {
        if (!($request->user() && $request->user()->role === 'employer')) {
            return response()->json(['message' => 'Sizga ruxsat yo‘q'], 403);
        }
        return $next($request);
    }
}

