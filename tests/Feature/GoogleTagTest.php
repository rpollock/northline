<?php

namespace Tests\Feature;

use Tests\TestCase;

class GoogleTagTest extends TestCase
{
    public function test_checkout_site_loads_the_shop_google_tag(): void
    {
        config([
            'analytics.enabled' => true,
            'analytics.ga4_id' => 'G-VWEXTYMVFG',
            'analytics.ads_id' => 'AW-18508633816',
            'analytics.gt_id' => null,
            'analytics.merchant_id' => null,
            'analytics.gtm_id' => null,
            'analytics.linker_domains' => ['evorapharma.co.uk', 'checkout.evorapharma.co.uk'],
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('G-VWEXTYMVFG', false)
            ->assertSee('AW-18508633816', false)
            ->assertSee('checkout.evorapharma.co.uk', false);
    }
}
