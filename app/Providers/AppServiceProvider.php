<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::before(function (User $user, string $ability): ?bool {
            if ($user->hasRole('admin') || $user->hasRole('administrator')) {
                return true;
            }

            return null;
        });

        Gate::after(function (User $user, string $ability, ?bool $result): bool {
            if ($result === true) {
                return true;
            }

            return $user->hasPermission($ability);
        });
    }
}
