<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PolicyController extends Controller
{
    public const POLICIES = [
        'shipping' => 'Shipping policy',
        'returns' => 'Returns and refunds',
        'privacy' => 'Privacy policy',
        'terms' => 'Terms and payment',
    ];

    public function show(string $policy): View
    {
        abort_unless(array_key_exists($policy, self::POLICIES), 404);

        return view('policies.'.$policy, [
            'title' => self::POLICIES[$policy],
            'business' => config('business'),
            'shipping' => config('royalmail'),
        ]);
    }
}
