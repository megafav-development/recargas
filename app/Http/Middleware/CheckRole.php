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
        if ($role == 'admin' && User::ROLES['ADMIN'] != auth()->user()->role) {
            abort(403);
        }

        if ($role == 'employee' && User::ROLES['EMPLOYEE'] != auth()->user()->role) {
            abort(403);
        }

        return $next($request);
    }
}
