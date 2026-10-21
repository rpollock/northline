<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CaptureAffiliateReferral
{
    public function handle(Request $request, Closure $next): Response
    {
        $code = $request->query('ref')
            ?? $request->query('affiliate')
            ?? $request->query('discount');

        if (filled($code)) {
            app(\App\Services\AffiliateService::class)->captureCode((string) $code);
        }

        return $next($request);
    }
}
