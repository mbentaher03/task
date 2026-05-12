<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class VPMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['president', 'vicepresident'])) {
            abort(403);
        }
        return $next($request);
    }
}
