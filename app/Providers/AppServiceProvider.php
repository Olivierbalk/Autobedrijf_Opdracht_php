<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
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
        Gate::define('planner', function(User $user) {
            return $user->job_function === 'planner';
        });

        Gate::define('mechanic', function(User $user) {
            return $user->job_function === 'mechanic';
        });

        Gate::define('mechanic-buyer', function (User $user) {
            return in_array($user->job_function, ['mechanic', 'buyer']);
        });

        Gate::define('buyer', function(User $user) {
            return $user->job_function === 'buyer';
        });

        Gate::define('customer', function(User $user) {
            return $user->job_function === 'customer';
        });
    }
}
