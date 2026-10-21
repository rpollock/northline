<?php

namespace App\Providers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('access-admin', fn (?User $user): bool => (bool) $user?->is_admin);

        View::composer('layouts.app', function ($view): void {
            try {
                $view->with('cartCount', app(CartService::class)->count());
            } catch (\Throwable) {
                $view->with('cartCount', 0);
            }
        });
    }
}
