<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegenerateSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
  public function handle(Request $request, Closure $next)
    {
        if ($request->session()->has('last_regeneration')) {
            $last = $request->session()->get('last_regeneration');
            if (time() - $last > 300) { // every 5 minutes
                $request->session()->regenerate();
                $request->session()->put('last_regeneration', time());
            }
        } else {
            $request->session()->put('last_regeneration', time());
        }

        return $next($request);
    }
}
