<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

// use App\Models\User;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;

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


        Fortify::registerView(function () {
            return view('auth.register');
        });


        Fortify::loginView(function () {
            return view('auth.login');
        });


        //開発中は作業効率のため、ログイン制限を緩和して使用。 
        // if (app()->environment('local')) {

        //     RateLimiter::for('login', function (Request $request)
        //     {
        //         return \Illuminate\Cache\RateLimiting\Limit::perMinute(100);
        //     });
        // }

    }
        
}