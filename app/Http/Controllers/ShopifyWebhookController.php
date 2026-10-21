<?php

namespace App\Http\Controllers;

use App\Services\AffiliateService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ShopifyWebhookController extends Controller
{
    public function __construct(private AffiliateService $affiliates) {}

    public function __invoke(Request $request): Response
    {
        $secret = (string) config('services.shopify.webhook_secret', env('SHOPIFY_WEBHOOK_SECRET', ''));
        $hmac = $request->header('X-Shopify-Hmac-Sha256', '');
        $payload = $request->getContent();

        if ($secret !== '') {
            $calculated = base64_encode(hash_hmac('sha256', $payload, $secret, true));
            if (! hash_equals($calculated, $hmac)) {
                return response('Invalid HMAC', 401);
            }
        }

        $topic = $request->header('X-Shopify-Topic', '');
        $data = json_decode($payload, true) ?: [];

        if (in_array($topic, ['orders/paid', 'orders/create'], true) && is_array($data)) {
            $financial = strtolower((string) ($data['financial_status'] ?? ''));
            if ($topic === 'orders/paid' || in_array($financial, ['paid', 'partially_paid'], true)) {
                $this->affiliates->attributeShopifyOrder($data);
            }
        }

        return response('ok', 200);
    }
}
