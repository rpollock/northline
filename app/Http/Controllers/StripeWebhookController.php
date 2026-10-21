<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\StripeCheckoutService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    public function __construct(private StripeCheckoutService $stripe) {}

    public function __invoke(Request $request): Response
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature', '');

        try {
            $event = $this->stripe->constructEvent($payload, $signature);
        } catch (SignatureVerificationException|\UnexpectedValueException $e) {
            return response($e->getMessage(), 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $orderId = $session->metadata->order_id ?? $session->client_reference_id ?? null;
            $order = $orderId ? Order::query()->find($orderId) : null;

            if ($order && ($session->payment_status === 'paid' || $session->status === 'complete')) {
                $this->stripe->markOrderPaidFromSession($order, $session);
            }
        }

        return response('ok', 200);
    }
}
