<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Http\Helpers\IPTools;
use App\Jobs\VerifyNewLocation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\LogoutResponse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->instance(LogoutResponse::class, new class implements LogoutResponse {
            public function toResponse($request)
            {
                return redirect('/login');
            }
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Fortify::createUsersUsing(CreateNewUser::class);
        // Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Fortify::loginView(function () {
            return view('auth.login');
        });

        Fortify::confirmPasswordView(function () {
            return view('auth.confirm-password');
        });

        Fortify::verifyEmailView(function () {
            return view('auth.verify-email');
        });

        Fortify::resetPasswordView(function ($request) {
            return view('auth.reset-password', ['request' => $request]);
        });

        Fortify::twoFactorChallengeView(function () {
            return view('auth.two-factor-challenge');
        });

        Fortify::requestPasswordResetLinkView(function () {
            return view('auth.forgot-password');
        });


        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', $request->email)
                ->first();

            if ($user) {
                if (!$user->is_active) {
                    session()->flash('error-status', 'Tu usuario no se encuentra activo, por favor contacta a un administrador.');
                    return null;
                }
                if (Hash::check($request->password, $user->password)) {
                    if ($user->failed_login_attempts > 0) {
                        $user->failed_login_attempts = 0;
                        $user->save();
                    }
                    $ip = $request->ip();
                    if (IPTools::is_cloudflare_ip($ip) && !empty($request->header('CF-Connecting-IP'))) {
                        $ip = $request->header('CF-Connecting-IP');
                    }
                    // VerifyNewLocation::dispatch($user, $ip)->onQueue('default');
                    return $user;
                } else {
                    $user->failed_login_attempts += 1;
                    if ($user->failed_login_attempts >= intval(env('MAX_FAILED_LOGIN_ATTEMPTS', 5))) {
                        $user->is_active = false;
                    }
                    $user->save();
                    return null;
                }
            }
        });

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;

            return Limit::perMinute(5)->by($email);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(3)->by($request->session()->get('login.id'));
        });
    }
}
