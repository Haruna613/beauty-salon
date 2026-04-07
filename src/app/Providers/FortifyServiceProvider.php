<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;
use App\Models\Staff;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\LogoutResponse;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Fortify::loginView(function () {
            if (request()->is('admin/*') || request()->is('admin')) {
                return view('admin.login'); // スタッフ用
            }
            return view('auth.login'); // 顧客用
        });

        Fortify::authenticateUsing(function (Request $request) {
            // スタッフ優先
            if ($request->is('admin/*') || $request->is('admin')) {
                $staff = Staff::where('email', $request->email)->first();
                if ($staff && Hash::check($request->password, $staff->password)) {
                    return $staff;
                }
                return null;
            }

            // 顧客
            $customer = Customer::where('email', $request->email)->first();
            if ($customer && Hash::check($request->password, $customer->password)) {
                return $customer;
            }

            return null;
        });

        $this->app->singleton(LoginResponse::class, function () {
            return new class implements LoginResponse {
                public function toResponse($request)
                {
                    $user = auth()->user();

                    if ($user instanceof Staff) {
                        return redirect()->route('admin.top');
                    }

                    if ($user instanceof Customer) {
                        return redirect()->route('customer.home');
                    }

                    // 万一
                    return redirect('/');
                }
            };
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        $this->app->instance(LogoutResponse::class, new class implements LogoutResponse {
            public function toResponse($request) {
                return redirect('/admin/login');
            }
        });
    }
}
