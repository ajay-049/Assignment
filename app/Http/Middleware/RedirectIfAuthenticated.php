<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\RedirectIfAuthenticated as Middleware;

class RedirectIfAuthenticated extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  array  $guards
     * @return string|null
     */
    protected function redirectTo($request, ...$guards)
    {
        foreach ($guards as $guard) {
            if (auth($guard)->check()) {
                return route('dashboard');
            }
        }

        return null;
    }
}
