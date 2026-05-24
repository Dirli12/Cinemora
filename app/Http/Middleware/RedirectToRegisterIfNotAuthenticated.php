<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectToRegisterIfNotAuthenticated extends Authenticate
{
    /**
     * Jika user belum login dan mencoba request terproteksi, arahkan ke register.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            return route('register', ['redirectTo' => $request->fullUrl()]);
        }

        return null;
    }

    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        return parent::handle($request, $next, ...$guards);
    }
}


