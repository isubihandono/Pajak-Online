<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        $sessions = $request->session()->all();
        // laravel will store random array key but prefixed with login_web when user logged in
        $keys = array_keys($sessions);
        $keys = json_encode($keys);
        if(Str::contains($keys, 'login_web_petugas')) {
            return redirect('/petugas');
        } else if(Str::contains($keys, 'login_web_ppat')) {
            return redirect('/ppat');
        } else if(Str::contains($keys, 'login_web')) {
            return redirect('/home');
        }

        if (Auth::guard($guard)->check()) {
            if ('web_ppat' === $guard) {
                return redirect('/ppat');
            }
            else if ('web_petugas' === $guard) {
                return redirect('/petugas');
            }
            return redirect('/home');
        }

        return $next($request);
    }
}
