<?php

namespace App\Http\Middleware;

use App\Services\EvoraPageViewClient;
use App\Services\PageViewTracker;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function __construct(private PageViewTracker $tracker) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if ($response->getStatusCode() < 400) {
                $view = $this->tracker->track($request);
                if ($view) {
                    $ip = (string) $request->ip();
                    App::terminating(function () use ($view, $ip): void {
                        app(EvoraPageViewClient::class)->push($view, $ip);
                    });
                }
            }
        } catch (\Throwable) {
            // Never break the storefront for analytics.
        }

        return $response;
    }
}
