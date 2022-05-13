<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        if ($role == 'super_admin' && User::ROLES['SUPER_ADMIN'] != auth()->user()->role) {
            abort(403);
        }

        if ($role == 'employee' && ((User::ROLES['EMPLOYEE'] != auth()->user()->role) && User::ROLES['MANAGER'] != auth()->user()->role)) {
            abort(403, $role);
        }

        return $next($request);
    }
}
