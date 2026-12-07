<?php

namespace Tests\Feature;

use App\Models\Amenity;
use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDeleteConfirmationModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_accman_and_amenity_render_custom_delete_confirmation_modal_without_browser_confirm(): void
    {
        $this->actingAsAdmin();

        $staff = Staff::create([
            'first_name' => 'Maria',
            'last_name' => 'Clara',
            'username' => 'maria.clara',
            'email' => 'maria@example.com',
            'contact_number' => '+639171234567',
            'password' => Hash::make('password123'),
            'role' => 'receptionist',
            'is_online' => false,
        ]);

        $amenity = Amenity::create([
            'name' => 'Extra Blanket',
            'category' => 'items',
            'price' => 100.00,
            'charged' => 'per stay',
            'offered' => true,
        ]);

        $accmanResponse = $this->get('/admindashboard?section=accman');
        $accmanResponse->assertOk();
        $accmanResponse->assertSee('id="adminDeleteConfirmModal"', false);
        $accmanResponse->assertSee('id="adminConfirmDeleteBtn"', false);
        $accmanResponse->assertSee('Confirm Delete');
        $accmanResponse->assertSee('Cancel');
        $accmanResponse->assertSee('Confirm');
        $accmanResponse->assertSee("openAdminDeleteConfirmModal('staffDeleteForm{$staff->id}'", false);
        $accmanResponse->assertDontSee('return confirm(', false);
        $accmanResponse->assertDontSee('if (confirm(', false);

        $amenityResponse = $this->get('/admindashboard?section=amenity');
        $amenityResponse->assertOk();
        $amenityResponse->assertSee('id="adminDeleteConfirmModal"', false);
        $amenityResponse->assertSee('id="adminConfirmDeleteBtn"', false);
        $amenityResponse->assertSee("openAdminDeleteConfirmModal('deleteForm{$amenity->id}'", false);
        $amenityResponse->assertDontSee('return confirm(', false);
        $amenityResponse->assertDontSee('if (confirm(', false);
    }

    public function test_confirmed_staff_and_amenity_deletions_remove_records_and_show_toast(): void
    {
        $this->actingAsAdmin();

        $staff = Staff::create([
            'first_name' => 'Pedro',
            'last_name' => 'Penduko',
            'username' => 'pedro.penduko',
            'email' => 'pedro@example.com',
            'contact_number' => '+639171234568',
            'password' => Hash::make('password123'),
            'role' => 'receptionist',
            'is_online' => false,
        ]);

        $amenity = Amenity::create([
            'name' => 'Mineral Water',
            'category' => 'drinks',
            'price' => 35.00,
            'charged' => 'per bottle',
            'offered' => true,
        ]);

        $staffDeleteResponse = $this->followingRedirects()->delete("/staff/{$staff->id}/delete", [
            'section' => 'accman',
        ]);
        $staffDeleteResponse->assertOk();
        $this->assertDatabaseMissing('staff', ['id' => $staff->id]);
        $staffDeleteResponse->assertSee('id="adminNotificationOverlay"', false);

        $amenityDeleteResponse = $this->followingRedirects()->delete("/amenities/{$amenity->id}/delete");
        $amenityDeleteResponse->assertOk();
        $this->assertDatabaseMissing('amenities', ['id' => $amenity->id]);
        $amenityDeleteResponse->assertSee('id="adminNotificationOverlay"', false);
        $amenityDeleteResponse->assertSee('Amenity deleted successfully.');
    }
}
