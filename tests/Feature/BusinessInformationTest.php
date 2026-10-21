<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_policy_pages_show_the_required_business_information(): void
    {
        $this->get(route('policies.show', 'shipping'))
            ->assertOk()
            ->assertSee('Royal Mail Special Delivery Guaranteed by 1pm')
            ->assertSee('£8.99')
            ->assertSee('148 Bradford Road');

        $this->get(route('policies.show', 'returns'))
            ->assertOk()
            ->assertSee('14 days');

        $this->get(route('policies.show', 'privacy'))
            ->assertOk()
            ->assertSee('Stripe')
            ->assertSee('ico.org.uk');

        $this->get(route('policies.show', 'terms'))
            ->assertOk()
            ->assertSee('GBP')
            ->assertSee('Payment terms');

        $this->get('/policies/unknown')->assertNotFound();
    }

    public function test_contact_page_lists_contact_methods_and_saves_messages(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('info@evorapharma.co.uk')
            ->assertSee('+44 7880 663508')
            ->assertSee('WF1 2AP');

        $this->post(route('contact.store'), [
            'name' => 'Sam Buyer',
            'email' => 'Sam@Example.com',
            'subject' => 'Order question',
            'message' => 'When will my order arrive?',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas(ContactMessage::class, [
            'email' => 'sam@example.com',
            'subject' => 'Order question',
            'status' => 'new',
        ]);
    }

    public function test_catalogue_shows_prices_descriptions_and_supplement_rules(): void
    {
        $this->seed();

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('incl. VAT')
            ->assertSee('Do not exceed the stated recommended daily dose')
            ->assertSee('Keep out of the reach of young children');

        $this->get(route('products.show', 'vitamin-d3'))
            ->assertOk()
            ->assertSee('£8.99')
            ->assertSee('price includes VAT')
            ->assertSee('terms and conditions')
            ->assertSee('Vitamin D3 tablets, 1000 IU, 90 per bottle', false);
    }

    public function test_footer_links_to_every_policy(): void
    {
        $response = $this->get(route('home'))->assertOk();

        foreach (['shipping', 'returns', 'privacy', 'terms'] as $policy) {
            $response->assertSee(route('policies.show', $policy), false);
        }
    }
}
