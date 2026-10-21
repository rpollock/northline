<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAffiliateIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $affiliate = Auth::guard('affiliate')->user();

        if (! $affiliate) {
            return redirect()->route('affiliates.login');
        }

        if (! $affiliate->isApproved()) {
            Auth::guard('affiliate')->logout();

            return redirect()
                ->route('affiliates.login')
                ->withErrors(['email' => 'Your affiliate account is still pending approval.']);
        }

        return $next($request);
    }
}
