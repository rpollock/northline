<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\CaptureAffiliateReferral::class,
            \App\Http\Middleware\TrackPageView::class,
            \App\Http\Middleware\NoindexCheckoutHost::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('account.login'));
        $middleware->redirectUsersTo(fn () => route('account.dashboard'));

        $middleware->alias([
            'affiliate' => \App\Http\Middleware\EnsureAffiliateIsApproved::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'checkout/handoff',
            'stripe/webhook',
            'fena/webhook',
            'mollie/webhook',
            'shopify/webhook',
            'api/orders',
            'api/orders/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
