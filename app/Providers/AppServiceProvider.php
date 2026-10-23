<?php

namespace App\Providers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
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

        $this->copyOrdersToCatalogue();
        $this->deliverMailInProduction();
    }

    private function deliverMailInProduction(): void
    {
        if (! $this->app->environment('production')) {
            return;
        }

        if (config('mail.default') === 'log') {
            config(['mail.default' => 'sendmail']);
        }

        $from = (string) config('mail.from.address');
        if ($from === '' || str_contains($from, 'example.com')) {
            config([
                'mail.from.address' => config('business.email'),
                'mail.from.name' => 'Evora Pharma',
            ]);
        }
    }

    private function copyOrdersToCatalogue(): void
    {
        if ($this->app->runningUnitTests() || $this->app->runningInConsole()) {
            return;
        }

        $this->app->booted(function (): void {
            if (! Cache::add('evora-order-backfill', true, now()->addMinutes(10))) {
                return;
            }

            dispatch(function (): void {
                Artisan::call('orders:push-to-catalogue');
            })->afterResponse();
        });
    }
}
