<?php

namespace App\Http\Controllers;

use App\Models\EmailSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        EmailSubscriber::query()->firstOrCreate(
            ['email' => strtolower($validated['email'])],
            [
                'source' => $request->string('source')->toString() ?: 'homepage-popup',
                'discount_code' => 'FIRST10',
            ]
        );

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'code' => 'FIRST10',
                'message' => 'Thanks — your 10% code is ready.',
            ]);
        }

        return back()->with('newsletter_status', 'Thanks — you are on the list. Use FIRST10 for 10% off your first order.');
    }
}
