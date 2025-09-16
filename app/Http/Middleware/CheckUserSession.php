<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckUserSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {

            // --- IP Address Check ---
            $sessionIP = session('user_ip');
            if (!$sessionIP) {
                session(['user_ip' => $request->ip()]);
            } elseif ($sessionIP !== $request->ip()) {
                Auth::logout();
                $request->session()->invalidate();
                return redirect('/')->withErrors([
                    'session_changed' => 'Your session has been terminated due to IP change.'
                ]);
            }

            // --- User-Agent Check ---
            $sessionUA = session('user_agent');
            if (!$sessionUA) {
                session(['user_agent' => $request->header('User-Agent')]);
            } elseif ($sessionUA !== $request->header('User-Agent')) {
                Auth::logout();
                $request->session()->invalidate();
                return redirect('/')->withErrors([
                    'session_changed' => 'Your session has been terminated due to browser change.'
                ]);
            }
        }

        return $next($request);
    }
}
