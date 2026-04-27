<?php

namespace Webkul\Web\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateEmployee
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        if (! auth()->guard('employee')->check()) {
            return redirect()->route('employee.session.create');
        }

        return $next($request);
    }
}
