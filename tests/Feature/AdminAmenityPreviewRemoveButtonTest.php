<?php

namespace Tests\Feature;

use App\Models\Amenity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminAmenityPreviewRemoveButtonTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $amenitiesPath = public_path('images/amenities');
        if (File::exists($amenitiesPath)) {
            foreach (File::files($amenitiesPath) as $file) {
                if (str_starts_with($file->getFilename(), 'amenity_') || str_starts_with($file->getFilename(), 'test_')) {
                    @unlink($file->getPathname());
                }
            }
        }

        parent::tearDown();
    }

    public function test_add_and_edit_amenity_modals_render_top_right_remove_button_hidden_by_default(): void
    {
        $this->actingAsAdmin();

        $response = $this->get('/admindashboard?section=amenity');

        $response->assertOk();
        $response->assertSee('amenity-preview-wrapper', false);
        $response->assertSee('id="removeAddAmenityImageBtn" class="amenity-preview-remove-btn d-none"', false);
        $response->assertSee('id="removeEditAmenityImageBtn" class="amenity-preview-remove-btn d-none"', false);
        $response->assertSee('id="editAmenityRemoveImage"', false);
        $response->assertSee('data-default-src="', false);
        $response->assertSee('data-original-src="', false);
        $response->assertSee('removeEditAmenityImage()', false);
    }

    public function test_amenity_rows_expose_has_image_flag_for_existing_custom_images(): void
    {
        $this->actingAsAdmin();

        $png1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeImage = UploadedFile::fake()->createWithContent('custom_drink.png', $png1x1);

        $this->post('/amenities/store', [
            'name' => 'Custom Drink',
            'category' => 'drinks',
            'price' => 80.00,
            'charged' => 'per bottle',
            'image' => $fakeImage,
        ]);

        $this->post('/amenities/store', [
            'name' => 'Default Drink',
            'category' => 'drinks',
            'price' => 50.00,
            'charged' => 'per bottle',
        ]);

        $response = $this->get('/admindashboard?section=amenity');

        $response->assertOk();
        $response->assertSee('data-has-image="1"', false);
        $response->assertSee('data-has-image="0"', false);
    }

    public function test_amenity_css_styles_preview_remove_button_at_top_right_corner(): void
    {
        $css = file_get_contents(public_path('css/Administrator/amenity.css'));

        $this->assertNotFalse($css);
        $this->assertStringContainsString('.amenity-preview-wrapper', $css);
        $this->assertStringContainsString('.amenity-preview-remove-btn', $css);
        $this->assertStringContainsString('position: absolute;', $css);
        $this->assertStringContainsString('border-radius: 50%;', $css);
    }

    public function test_amenity_preview_remove_button_is_admin_only_and_not_rendered_for_receptionist(): void
    {
        $this->actingAsReceptionist();

        $response = $this->get('/dashboardreceptionist');

        $response->assertOk();
        $response->assertDontSee('removeAddAmenityImageBtn', false);
        $response->assertDontSee('removeEditAmenityImageBtn', false);
        $response->assertDontSee('amenity-preview-remove-btn', false);
    }

    public function test_admin_can_store_and_update_amenity_after_removing_selected_image(): void
    {
        $this->actingAsAdmin();

        $storeResponse = $this->post('/amenities/store', [
            'name' => 'Iced Tea',
            'category' => 'drinks',
            'price' => 65.00,
            'charged' => 'per glass',
        ]);

        $storeResponse->assertRedirect('/admindashboard?section=amenity');

        $amenity = Amenity::where('name', 'Iced Tea')->firstOrFail();
        $this->assertNull($amenity->image);
        $this->assertStringContainsString('default-amenity.svg', $amenity->image_url);

        $png1x1 = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $fakeImage = UploadedFile::fake()->createWithContent('drink_cube.png', $png1x1);

        $updateResponse = $this->put("/amenities/{$amenity->id}/update", [
            'name' => 'Iced Tea',
            'category' => 'drinks',
            'price' => 70.00,
            'charged' => 'per glass',
            'image' => $fakeImage,
        ]);

        $updateResponse->assertRedirect('/admindashboard?section=amenity');
        $amenity->refresh();
        $this->assertNotNull($amenity->image);
        $uploadedPath = public_path($amenity->image);
        $this->assertTrue(File::exists($uploadedPath));

        // Removing the existing image clears DB reference, deletes old file, and restores default placeholder URL
        $removeResponse = $this->put("/amenities/{$amenity->id}/update", [
            'name' => 'Iced Tea',
            'category' => 'drinks',
            'price' => 70.00,
            'charged' => 'per glass',
            'remove_image' => 1,
        ]);

        $removeResponse->assertRedirect('/admindashboard?section=amenity');
        $amenity->refresh();
        $this->assertNull($amenity->image);
        $this->assertFalse(File::exists($uploadedPath));
        $this->assertStringContainsString('default-amenity.svg', $amenity->image_url);
    }
}
