<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && !$request->user()->password_changed_at
            && !$request->routeIs('settings', 'settings.password', 'logout')) {
            return redirect()->route('settings')->with('force_password_change', true);
        }

        return $next($request);
    }
}
