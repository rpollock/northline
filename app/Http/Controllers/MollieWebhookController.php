<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MolliePaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class MollieWebhookController extends Controller
{
    public function __construct(private MolliePaymentService $mollie) {}

    public function __invoke(Request $request): Response
    {
        $paymentId = trim((string) $request->input('id'));
        if ($paymentId === '') {
            return response('Missing payment ID', 422);
        }

        $order = Order::query()->where('mollie_payment_id', $paymentId)->first();
        if (! $order) {
            return response('ok', 200);
        }

        try {
            $this->mollie->reconcile($order, $paymentId);
        } catch (\Throwable $e) {
            Log::warning('Mollie webhook reconciliation failed', [
                'payment_id' => $paymentId,
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return response('Unable to verify payment', 503);
        }

        return response('ok', 200);
    }
}
