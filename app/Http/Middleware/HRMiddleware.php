<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class HRMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
       $user = Auth::user();
        if (
            $user &&
            (
                $user->role === 'HR Manager' ||
                $user->role === 'Admin'
            )
        ) {
            return $next($request);
        }

        abort(403, 'Unauthorized');

    }
}
