<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $roles): Response
    {   
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // $userRole = Auth::user()->Role_id;

        // if (! in_array($userRole, $roles)) {
        //     abort(403, 'Unauthorized');
        // }
        
        return $next($request);
    }
}
