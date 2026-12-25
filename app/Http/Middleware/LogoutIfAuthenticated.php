<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogoutIfAuthenticated
{
    /**
     * Если на страницу логина зашёл авторизованный пользователь — разлогиниваем его.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return $next($request);
    }
}
