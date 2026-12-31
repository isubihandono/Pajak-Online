<?php

namespace App\Http\Middleware;

use Closure;

class InternalOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $whitelist_ip = ['10.15.90.91', '10.15.90.192'];

        if (config('app.env') == 'production' && !in_array($request->ip(), $whitelist_ip)) {
            return response()->json(['message', 'You cannot access this module'], 403);
        }
    
        return $next($request);
    }
}
