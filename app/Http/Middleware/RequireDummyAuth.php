<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireDummyAuth
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $isLoggedIn = $request->session()->get('dummy_auth_logged_in') === true;
        $role = $request->session()->get('dummy_role');

        if (! $isLoggedIn || ! $role) {
            return redirect()->guest(route('login'));
        }

        if (! empty($roles) && ! in_array($role, $roles, true)) {
            return $role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return $next($request);
    }
}
