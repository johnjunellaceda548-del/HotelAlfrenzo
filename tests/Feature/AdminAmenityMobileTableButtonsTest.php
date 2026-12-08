<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAmenityMobileTableButtonsTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_amenity_table_renders_mobile_only_edit_and_delete_buttons_beside_add_button(): void
    {
        $this->actingAsAdmin();

        $response = $this->get('/admindashboard?section=amenity');

        $response->assertOk();

        foreach (['items', 'breakfast', 'drinks'] as $category) {
            $response->assertSee('btn-mobile-table-edit', false);
            $response->assertSee('btn-mobile-table-delete', false);
            $response->assertSee('data-category="'.$category.'"', false);
        }

        // Mobile-only container beside the Add button, keeping desktop unchanged
        $response->assertSee('d-flex d-md-none align-items-center gap-2', false);

        // Top-level heading Edit and Delete buttons must be completely removed
        $response->assertDontSee('id="mobileEditBtn"', false);
        $response->assertDontSee('id="mobileDeleteBtn"', false);

        // Table-scoped targeting, border flash, and cross-table guard
        $response->assertSee('flashTableBorder(', false);
        $response->assertSee('if (activeMobileCategory !== null && rowCategory !== activeMobileCategory)', false);

        // Ensure mobile Edit/Delete in Amenities uses the top-center admin notification overlay and does not scroll
        $amenityView = file_get_contents(resource_path('views/Administrator/content/amenity.blade.php'));
        $this->assertNotFalse($amenityView);
        $this->assertStringNotContainsString('noticeBox.scrollIntoView', $amenityView);
        $this->assertStringContainsString('window.showAdminNotification(', $amenityView);
    }

    public function test_amenity_css_defines_double_flash_border_animations_for_targeted_tables(): void
    {
        $css = file_get_contents(public_path('css/Administrator/amenity.css'));

        $this->assertNotFalse($css);
        $this->assertStringContainsString('@keyframes amenityTableFlashEdit', $css);
        $this->assertStringContainsString('@keyframes amenityTableFlashDelete', $css);
        $this->assertStringContainsString('animation: amenityTableFlashEdit 0.35s ease-in-out 2;', $css);
        $this->assertStringContainsString('animation: amenityTableFlashDelete 0.35s ease-in-out 2;', $css);
        $this->assertStringContainsString('.btn-mobile-table-edit', $css);
        $this->assertStringContainsString('.btn-mobile-table-delete', $css);
    }
}
