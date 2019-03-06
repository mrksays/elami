<?php

namespace App\Http\Middleware;

use Closure;

class SchoolAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
         if (!\Auth::check() || !\Auth::user()->hasAnyRole(['school_admin'])) {
            \Auth::logout();
            return redirect(route('login'));
        }
        return $next($request);
    }
}
