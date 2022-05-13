<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Fortify;
use App\Models\User;
use App\Providers\RouteServiceProvider;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        } else {
            switch (User::ROLE_INDEX[auth()->user()->role]) {
                case 'EMPLOYEE':
                case 'MANAGER':
                    return redirect(RouteServiceProvider::EMPLOYEE_HOME);
                    break;
                case 'SUPER_ADMIN':
                    return redirect(RouteServiceProvider::ADMIN_HOME);
                    break;
                default:
                    return redirect()->intended(Fortify::redirects('login'));
            }
        }
    }
}
