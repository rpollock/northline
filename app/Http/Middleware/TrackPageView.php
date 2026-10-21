<?php

namespace App\Http\Middleware;

use App\Services\PageViewTracker;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function __construct(private PageViewTracker $tracker) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if ($response->getStatusCode() < 400) {
                $this->tracker->track($request);
            }
        } catch (\Throwable) {
            // Never break the storefront for analytics.
        }

        return $response;
    }
}
