<?php

namespace App\Services;

use App\Models\PageView;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class EvoraPageViewClient
{
    public function configured(): bool
    {
        return $this->baseUrl() !== '';
    }

    public function push(PageView $view, ?string $ip = null): bool
    {
        $visitorId = (string) ($view->visitor_id ?: $view->visitor_hash);
        if (! $this->configured() || $visitorId === '') {
            return false;
        }

        $host = parse_url((string) $view->full_url, PHP_URL_HOST) ?: 'checkout';

        try {
            Http::acceptJson()
                ->timeout(5)
                ->post($this->baseUrl().'/api/page-views', [
                    'external_key' => 'checkout-'.$view->id,
                    'session_id' => 'checkout-'.$view->session_id,
                    'visitor_id' => $visitorId,
                    'ip' => filled($ip) ? $ip : null,
                    'path' => $host.$view->path,
                    'full_url' => $view->full_url,
                    'referrer' => $view->referrer,
                    'utm_source' => $view->utm_source,
                    'utm_medium' => $view->utm_medium,
                    'utm_campaign' => $view->utm_campaign,
                    'device' => $view->device,
                    'browser' => $view->browser,
                    'viewed_at' => $view->viewed_at?->toIso8601String(),
                ])
                ->throw();

            $view->forceFill(['synced_to_catalogue_at' => now()])->save();

            return true;
        } catch (RequestException $exception) {
            report($exception);

            return false;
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
