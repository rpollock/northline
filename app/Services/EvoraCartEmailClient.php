<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class EvoraCartEmailClient
{
    public function remember(?string $token, string $email): void
    {
        $token = (string) $token;
        if ($token === '' || $this->baseUrl() === '') {
            return;
        }

        try {
            Http::acceptJson()
                ->timeout(5)
                ->post($this->baseUrl().'/api/carts/email', [
                    'token' => $token,
                    'email' => strtolower($email),
                ])
                ->throw();
        } catch (RequestException $exception) {
            report($exception);
        }
    }

    private function baseUrl(): string
    {
        $url = rtrim((string) config('services.catalogue.url'), '/');
        if ($url !== '') {
            return $url;
        }

        if (app()->runningUnitTests()) {
            return '';
        }

        return 'https://evorapharma.co.uk';
    }
}
