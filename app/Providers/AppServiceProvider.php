<?php

namespace App\Providers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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

        $from = (string) config('mail.from.address');
        if ($from === '' || str_contains($from, 'example.com')) {
            config([
                'mail.from.address' => config('business.email'),
                'mail.from.name' => 'Evora Pharma',
            ]);
        }

        $mailer = (string) config('mail.default');
        $host = (string) config('mail.mailers.smtp.host');
        $local = in_array($mailer, ['log', 'array', 'sendmail'], true)
            || in_array($host, ['', '127.0.0.1', 'localhost'], true);

        if (! $local) {
            return;
        }

        $password = (string) config('mail.mailers.smtp.password');
        if ($password === '') {
            Log::error('Order email is not being delivered. Set MAIL_PASSWORD for info@evorapharma.co.uk, then redeploy.');

            return;
        }

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.scheme' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.office365.com',
            'mail.mailers.smtp.port' => 587,
            'mail.mailers.smtp.username' => config('mail.mailers.smtp.username') ?: config('business.email'),
            'mail.from.address' => config('business.email'),
            'mail.from.name' => 'Evora Pharma',
        ]);

        Mail::purge('smtp');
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
