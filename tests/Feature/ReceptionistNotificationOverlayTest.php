<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReceptionistNotificationOverlayTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_success_notification_only_in_fixed_overlay(): void
    {
        $this->actingAsReceptionist();

        $response = $this->withSession(['success' => 'Reservation created successfully.'])
            ->get('/dashboardreceptionist');

        $response->assertOk();
        $response->assertSee('id="receptionistNotificationOverlay"', false);
        $response->assertSee('Reservation created successfully.');
        $response->assertSee('receptionist-notification-item', false);
        $response->assertSee('AUTO_DISMISS_MS = 5000', false);
        $response->assertSee('position: fixed;', false);
        $response->assertSee('left: 50%;', false);
        $response->assertSee('transform: translateX(-50%);', false);
        $response->assertSee('white-space: nowrap;', false);

        // Ensure the success message appears exactly once (only in the overlay, not duplicated in modals/main)
        $this->assertSame(
            1,
            substr_count($response->getContent(), 'Reservation created successfully.')
        );
    }

    public function test_settings_renders_success_notification_only_in_fixed_overlay(): void
    {
        $this->actingAsReceptionist();

        $response = $this->withSession(['success' => 'Settings updated.'])
            ->get(route('receptionist.settings'));

        $response->assertOk();
        $response->assertSee('id="receptionistNotificationOverlay"', false);
        $response->assertSee('Settings updated.');

        // Settings page must not duplicate the banner inside the settings card
        $this->assertSame(
            1,
            substr_count($response->getContent(), 'Settings updated.')
        );
    }

    public function test_billing_renders_success_notification_in_fixed_overlay(): void
    {
        $this->actingAsReceptionist();

        $response = $this->withSession(['success' => 'Payment processed! Moved to Confirmed Payments.'])
            ->get(route('content.billing'));

        $response->assertOk();
        $response->assertSee('id="receptionistNotificationOverlay"', false);
        $response->assertSee('Payment processed! Moved to Confirmed Payments.');
    }

    public function test_validation_errors_render_only_in_fixed_overlay(): void
    {
        $this->actingAsReceptionist();

        $response = $this->from('/dashboardreceptionist')
            ->followingRedirects()
            ->post(route('reservation.store'), []);

        $response->assertOk();
        $response->assertSee('id="receptionistNotificationOverlay"', false);
        $response->assertSee('alert-danger', false);
        $response->assertSee('receptionist-notification-item', false);
    }
}
