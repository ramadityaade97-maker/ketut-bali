<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_with_business_contact(): void
    {
        config()->set('business.contact.whatsapp', '628174745592');

        $this->get('/')
            ->assertOk()
            ->assertSee('628174745592', false)
            ->assertSee('Request a quote');
    }

    public function test_public_review_is_pending_until_approved(): void
    {
        $response = $this->postJson('/reviews', [
            'name' => 'Visitor',
            'from_location' => 'Australia',
            'rating' => 5,
            'comment' => 'A recent trip experience.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.is_visible', false);

        $this->assertCount(0, $this->getJson('/reviews')->json());
    }

    public function test_booking_rejects_invalid_domain_values(): void
    {
        $this->postJson('/bookings', [
            'full_name' => '',
            'email' => 'not-an-email',
            'guests' => '99',
            'vehicle' => 'Bus',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors([
                'full_name',
                'email',
                'whatsapp',
                'country',
                'guests',
                'vehicle',
                'tour_date',
                'duration',
                'tour_plan',
            ]);
    }
}
