<?php

namespace Tests\Feature;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SectionEntranceAnimationTest extends TestCase
{
    use RefreshDatabase;

    public function test_receptionist_pages_include_staggered_section_entrance_on_main_content(): void
    {
        $this->actingAsReceptionist();

        $routes = [
            '/dashboardreceptionist',
            route('reservation.index'),
            route('booking.index'),
            route('content.billing'),
            route('receptionist.settings'),
        ];

        foreach ($routes as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee('css/section-entrance.css', false);
            $response->assertSee('js/section-entrance.js', false);
            $response->assertSee('receptionist-main-content', false);
            $response->assertSee('stagger-entrance-pending', false);
        }
    }

    public function test_administrator_sections_include_staggered_section_entrance_on_main_content(): void
    {
        $this->actingAsAdmin();

        $sections = ['overview', 'salerep', 'activities', 'amenity', 'rooms', 'accman', 'settings'];

        foreach ($sections as $section) {
            $response = $this->get('/admindashboard?section='.$section);
            $response->assertOk();
            $response->assertSee('css/section-entrance.css', false);
            $response->assertSee('js/section-entrance.js', false);
            $response->assertSee('admin-main-content', false);
            $response->assertSee('stagger-entrance-pending', false);
        }
    }

    public function test_receptionist_login_triggers_entrance_animation_on_initial_landing_page(): void
    {
        $staff = Staff::create([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'username' => 'janerecep',
            'email' => 'jane@hotel.com',
            'password' => Hash::make('secret123'),
            'contact_number' => '09171234567',
        ]);

        $loginResponse = $this->post(route('login.post'), [
            'username' => 'janerecep',
            'password' => 'secret123',
        ]);

        $loginResponse->assertRedirect('/dashboardreceptionist');
        $loginResponse->assertSessionHas('trigger_section_entrance', true);

        $landingResponse = $this->followRedirects($loginResponse);
        $landingResponse->assertOk();
        $landingResponse->assertSee('var loginTriggered = true;', false);
    }

    public function test_administrator_login_triggers_entrance_animation_on_initial_landing_page(): void
    {
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'username' => 'adminentrance',
            'email' => 'adminentrance@hotel.com',
            'password' => Hash::make('adminpass123'),
            'role' => 'admin',
        ]);

        $loginResponse = $this->post(route('login.post'), [
            'username' => 'adminentrance',
            'password' => 'adminpass123',
        ]);

        $loginResponse->assertRedirect('/admindashboard');
        $loginResponse->assertSessionHas('trigger_section_entrance', true);

        $landingResponse = $this->followRedirects($loginResponse);
        $landingResponse->assertOk();
        $landingResponse->assertSee('var loginTriggered = true;', false);
    }

    public function test_login_page_renders_staggered_form_choreography(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('css/LogIn/login.css', false);
        $response->assertSee('--login-stagger-delay: 0ms;', false);
        $response->assertSee('--login-stagger-delay: 50ms;', false);
        $response->assertSee('--login-stagger-delay: 100ms;', false);
        $response->assertSee('--login-stagger-delay: 150ms;', false);
    }
}
