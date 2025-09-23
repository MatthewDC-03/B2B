<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       if (!Auth::check()) {
            // If cookie exists but Laravel session storage is gone (e.g. after server restart)
            if ($request->hasCookie(config('session.cookie')) && !session()->has('lastActivityTime')) {
                return redirect()->route('login')->withErrors([
                    'session' => 'Your session could not be restored (server restarted or cleared). Please log in again.'
                ]);
            }

            // Generic case: user is simply not logged in
            return redirect()->route('login')->withErrors([
                'session' => 'You must be logged in to access this page.'
            ]);
        }

        return $next($request);
    }
}
