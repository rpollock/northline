<?php

namespace App\Services;

use App\Models\PageView;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class PageViewTracker
{
    public const VISITOR_COOKIE = 'evora_vid';

    public function shouldTrack(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->ajax() || $request->expectsJson() || $request->prefetch()) {
            return false;
        }

        $path = '/'.ltrim($request->path(), '/');
        if ($path === '//') {
            $path = '/';
        }

        $blocked = [
            'admin',
            'livewire',
            'filament',
            '_debugbar',
            'stripe',
            'shopify',
            'feeds',
            'sitemap.xml',
            'sitemap-pages.xml',
            'sitemap-products.xml',
            'sitemap-collections.xml',
            'sitemap-news.xml',
            'robots.txt',
            'llms.txt',
            'up',
        ];

        foreach ($blocked as $prefix) {
            if ($path === '/'.$prefix || str_starts_with($path, '/'.$prefix.'/')) {
                return false;
            }
        }

        $ua = strtolower((string) $request->userAgent());
        foreach (['bot', 'spider', 'crawl', 'slurp', 'facebookexternalhit', 'preview'] as $needle) {
            if (str_contains($ua, $needle)) {
                return false;
            }
        }

        return true;
    }

    public function track(Request $request): ?PageView
    {
        if (! $this->shouldTrack($request)) {
            return null;
        }

        $sessionId = (string) ($request->session()->getId() ?: Str::random(40));
        $visitorId = (string) ($request->session()->get('storefront.visitor_id')
            ?: $request->cookie(self::VISITOR_COOKIE)
            ?: Str::uuid());
        Cookie::queue(cookie(self::VISITOR_COOKIE, $visitorId, 60 * 24 * 365, httpOnly: true, sameSite: 'lax'));

        $path = '/'.ltrim($request->path(), '/');
        if ($path === '//') {
            $path = '/';
        }

        $recent = PageView::query()
            ->where('session_id', $sessionId)
            ->where('path', $path)
            ->where('viewed_at', '>=', now()->subSeconds(20))
            ->exists();

        if ($recent) {
            return null;
        }

        $ua = (string) $request->userAgent();
        $ip = (string) $request->ip();

        return PageView::query()->create([
            'session_id' => $sessionId,
            'visitor_id' => $visitorId,
            'visitor_hash' => hash('sha256', $visitorId.'|'.$ip.'|'.config('app.key')),
            'path' => Str::limit($path, 490, ''),
            'full_url' => Str::limit($request->fullUrl(), 990, ''),
            'referrer' => Str::limit((string) $request->headers->get('referer'), 990, '') ?: null,
            'utm_source' => Str::limit((string) $request->query('utm_source'), 250, '') ?: null,
            'utm_medium' => Str::limit((string) $request->query('utm_medium'), 250, '') ?: null,
            'utm_campaign' => Str::limit((string) $request->query('utm_campaign'), 250, '') ?: null,
            'device' => $this->deviceFromUa($ua),
            'browser' => $this->browserFromUa($ua),
            'viewed_at' => Carbon::now(),
        ]);
    }

    protected function deviceFromUa(string $ua): string
    {
        $ua = strtolower($ua);
        if (str_contains($ua, 'tablet') || str_contains($ua, 'ipad')) {
            return 'tablet';
        }
        if (str_contains($ua, 'mobi') || str_contains($ua, 'iphone') || str_contains($ua, 'android')) {
            return 'mobile';
        }

        return 'desktop';
    }

    protected function browserFromUa(string $ua): string
    {
        $ua = strtolower($ua);

        return match (true) {
            str_contains($ua, 'edg/') => 'Edge',
            str_contains($ua, 'chrome/') && ! str_contains($ua, 'edg/') => 'Chrome',
            str_contains($ua, 'safari/') && ! str_contains($ua, 'chrome/') => 'Safari',
            str_contains($ua, 'firefox/') => 'Firefox',
            default => 'Other',
        };
    }
}
