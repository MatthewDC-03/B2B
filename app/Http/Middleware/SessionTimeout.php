<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class SessionTimeout
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     *
     *
     */
        protected $timeout = 900; // 15 minutes in seconds

    public function handle(Request $request, Closure $next): Response
    {
            if (Auth::check()) {
            $lastActivity = session('lastActivityTime');
            $currentTime = time();

            if ($lastActivity && ($currentTime - $lastActivity > $this->timeout)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['sessiontimeoutinactivity' => 'You have been logged out due to inactivity.']);
            }

            session(['lastActivityTime' => $currentTime]);
        }

        return $next($request);
    }
}
