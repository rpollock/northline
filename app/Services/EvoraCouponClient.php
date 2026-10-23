<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class EvoraCouponClient
{
    public function configured(): bool
    {
        return $this->baseUrl() !== '';
    }

    /**
     * @return array{status: string, discount: float, code: string, message: ?string}
     */
    public function quote(string $code, float $subtotal): array
    {
        if (! $this->configured()) {
            return ['status' => 'unknown', 'discount' => 0, 'code' => strtoupper(trim($code)), 'message' => null];
        }

        $request = Http::acceptJson()->timeout(5);
        if ($this->token() !== '') {
            $request = $request->withToken($this->token());
        }

        $response = $request
            ->post($this->baseUrl().'/api/coupons/quote', [
                'code' => $code,
                'subtotal' => $subtotal,
            ])
            ->throw();

        $body = $response->json();

        return [
            'status' => (string) ($body['status'] ?? 'unknown'),
            'discount' => round((float) ($body['discount'] ?? 0), 2),
            'code' => strtoupper(trim((string) ($body['code'] ?? $code))),
            'message' => isset($body['message']) ? (string) $body['message'] : null,
        ];
    }

    public function redeem(string $code, string $orderNumber): void
    {
        if ($this->baseUrl() === '' || $this->token() === '') {
            return;
        }

        try {
            Http::withToken($this->token())
                ->acceptJson()
                ->timeout(5)
                ->post($this->baseUrl().'/api/coupons/redeem', [
                    'code' => $code,
                    'order_number' => $orderNumber,
                ])
                ->throw();
        } catch (RequestException $exception) {
            report($exception);
        }
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.catalogue.url'), '/');
    }

    private function token(): string
    {
        return (string) config('services.catalogue.coupon_token');
    }
}
