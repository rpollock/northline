<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderLifecycle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderApiController extends Controller
{
    public function cancel(Request $request, string $orderNumber, OrderLifecycle $orders): JsonResponse
    {
        $this->authorizeToken($request);

        $order = Order::query()->where('order_number', $orderNumber)->firstOrFail();
        $orders->cancel($order);

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request, string $orderNumber, OrderLifecycle $orders): JsonResponse
    {
        $this->authorizeToken($request);

        $order = Order::query()->where('order_number', $orderNumber)->first();
        if ($order) {
            if ($order->isPaid()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Paid orders can be cancelled, not deleted.',
                ], 422);
            }

            $orders->deleteUnpaid($order, tellCatalogue: false);
        }

        return response()->json(['ok' => true]);
    }

    private function authorizeToken(Request $request): void
    {
        $token = (string) config('services.catalogue.coupon_token');
        $given = (string) $request->bearerToken();

        abort_if($token === '' || $given === '' || ! hash_equals($token, $given), 401);
    }
}
