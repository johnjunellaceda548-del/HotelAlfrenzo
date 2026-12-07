<?php

namespace Tests\Feature;

use App\Models\Amenity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotificationOverlayTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_success_toast_only_in_fixed_overlay_across_sections(): void
    {
        $this->actingAsAdmin();

        $sections = ['overview', 'accman', 'amenity', 'rooms', 'settings'];

        foreach ($sections as $section) {
            $message = "Saved in {$section} section.";

            $response = $this->withSession(['success' => $message])
                ->get("/admindashboard?section={$section}");

            $response->assertOk();
            $response->assertSee('id="adminNotificationOverlay"', false);
            $response->assertSee('admin-notification-item', false);
            $response->assertSee('AUTO_DISMISS_MS = 5000', false);
            $response->assertSee('position: fixed;', false);
            $response->assertSee('left: 50%;', false);
            $response->assertSee('transform: translateX(-50%);', false);
            $response->assertSee('is-visible', false);
            $response->assertSee('is-hiding', false);
            $response->assertSee('background-color: #d1e7dd;', false);
            $response->assertSee($message);

            $this->assertSame(
                1,
                substr_count($response->getContent(), $message),
                "Expected success message to appear once in {$section} section."
            );
        }
    }

    public function test_admin_error_session_and_validation_errors_render_only_in_fixed_overlay(): void
    {
        $this->actingAsAdmin();

        $errorResponse = $this->withSession(['error' => 'Something went wrong.'])
            ->get('/admindashboard?section=settings');

        $errorResponse->assertOk();
        $errorResponse->assertSee('id="adminNotificationOverlay"', false);
        $errorResponse->assertSee('alert-danger', false);
        $errorResponse->assertSee('Something went wrong.');
        $this->assertSame(1, substr_count($errorResponse->getContent(), 'Something went wrong.'));

        $validationResponse = $this->from('/admindashboard?section=accman')
            ->followingRedirects()
            ->put(route('admin.credentials.update'), [
                'section' => 'accman',
                'username' => '',
            ]);

        $validationResponse->assertOk();
        $validationResponse->assertSee('id="adminNotificationOverlay"', false);
        $validationResponse->assertSee('alert-danger', false);
        $validationResponse->assertSee('admin-notification-item', false);
    }

    public function test_admin_create_update_and_delete_operations_display_toast_after_redirect(): void
    {
        $this->actingAsAdmin();

        $createResponse = $this->followingRedirects()->post('/amenities/store', [
            'name' => 'Toast Pillow',
            'category' => 'items',
            'price' => 100.00,
            'charged' => 'per stay',
        ]);

        $createResponse->assertOk();
        $createResponse->assertSee('id="adminNotificationOverlay"', false);
        $createResponse->assertSee('Amenity created successfully.');
        $this->assertSame(1, substr_count($createResponse->getContent(), 'Amenity created successfully.'));

        $amenity = Amenity::where('name', 'Toast Pillow')->firstOrFail();

        $updateResponse = $this->followingRedirects()->put("/amenities/{$amenity->id}/update", [
            'name' => 'Toast Pillow Pro',
            'category' => 'items',
            'price' => 120.00,
            'charged' => 'per stay',
        ]);

        $updateResponse->assertOk();
        $updateResponse->assertSee('id="adminNotificationOverlay"', false);
        $updateResponse->assertSee('Amenity updated successfully.');
        $this->assertSame(1, substr_count($updateResponse->getContent(), 'Amenity updated successfully.'));

        $deleteResponse = $this->followingRedirects()->delete("/amenities/{$amenity->id}/delete");

        $deleteResponse->assertOk();
        $deleteResponse->assertSee('id="adminNotificationOverlay"', false);
        $deleteResponse->assertSee('Amenity deleted successfully.');
        $this->assertSame(1, substr_count($deleteResponse->getContent(), 'Amenity deleted successfully.'));
    }
}
