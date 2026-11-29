<?php

namespace Tests\Feature;

use App\Models\AvailableAmenity;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\PaymentLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAmenitiesComparisonFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed an admin session
        $this->withSession([
            'role' => 'admin',
            'admin_id' => 1,
            'staff_id' => 1,
        ]);
    }

    public function test_sales_report_page_contains_weekly_monthly_and_yearly_filter_buttons(): void
    {
        $response = $this->get('/admindashboard?section=salerep');

        $response->assertStatus(200);
        $response->assertSee('Amenities Comparison');
        $response->assertSee('data-period="weekly"', false);
        $response->assertSee('data-period="monthly"', false);
        $response->assertSee('data-period="yearly"', false);

        // Main filter buttons and sliding indicator element
        $response->assertSee('id="salesFilterGroup"', false);
        $response->assertSee('id="salesFilterSlider"', false);
        $response->assertSee('data-filter="this_month"', false);
        $response->assertSee('data-filter="today"', false);
        $response->assertSee('data-filter="yearly"', false);
        $response->assertSee('data-filter="monthly"', false);
        $response->assertSee('data-filter="weekly"', false);
        $response->assertSee('data-filter="custom"', false);
    }

    public function test_independent_amenities_comparison_endpoint_returns_success_and_correct_periods(): void
    {
        $guest = Guest::create([
            'fname' => 'John',
            'lname' => 'Doe',
            'email' => 'john@example.com',
            'contactno' => '09123456789',
        ]);

        $booking = Booking::create([
            'guest_id' => $guest->id,
            'stay_type' => 'nightly',
            'status' => 'confirmed',
            'check_in_datetime' => now()->startOfDay(),
            'check_out_datetime' => now()->addDays(2)->endOfDay(),
            'nights' => 2,
            'booked_rooms' => json_encode(['101']),
        ]);

        $invoice = Invoice::create([
            'booking_id' => $booking->id,
            'room_charges' => 2000,
            'extra_charges_total' => 300,
            'grand_total' => 2300,
            'status' => 'paid',
            'updated_at' => now(),
        ]);

        PaymentLog::create([
            'invoice_id' => $invoice->id,
            'amount_paid' => 2300,
            'payment_method' => 'cash',
            'status' => 'successful',
            'paid_at' => now(),
        ]);

        AvailableAmenity::create([
            'invoice_id' => $invoice->id,
            'booking_id' => $booking->id,
            'item_name' => 'Extra Pillow',
            'quantity' => 3,
            'unit_price' => 100,
            'total_amount' => 300,
        ]);

        // 1. Weekly test
        $responseWeekly = $this->getJson('/api/admin/sales-report/amenities-comparison?period=weekly');
        $responseWeekly->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'period' => 'weekly',
            ])
            ->assertJsonPath('items.0.name', 'Extra Pillow')
            ->assertJsonPath('items.0.count', 3);

        // 2. Monthly test
        $responseMonthly = $this->getJson('/api/admin/sales-report/amenities-comparison?period=monthly');
        $responseMonthly->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'period' => 'monthly',
            ])
            ->assertJsonPath('items.0.name', 'Extra Pillow');

        // 3. Yearly test
        $responseYearly = $this->getJson('/api/admin/sales-report/amenities-comparison?period=yearly');
        $responseYearly->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'period' => 'yearly',
            ])
            ->assertJsonPath('items.0.name', 'Extra Pillow');
    }

    public function test_main_sales_report_api_includes_precomputed_amenities_periods(): void
    {
        $response = $this->getJson('/api/admin/sales-report?timeframe=today');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'period_title',
            'total_revenue',
            'amenities_comparison' => [
                'subtitle',
                'items',
                'weekly',
                'monthly',
                'yearly',
            ],
        ]);
    }

    public function test_extra_hours_variants_are_consolidated_into_single_entry_with_transaction_count(): void
    {
        $guest = Guest::create([
            'fname' => 'Jane',
            'lname' => 'Smith',
            'email' => 'jane@example.com',
            'contactno' => '09987654321',
        ]);

        $booking = Booking::create([
            'guest_id' => $guest->id,
            'stay_type' => 'short_stay',
            'status' => 'confirmed',
            'check_in_datetime' => now()->startOfDay(),
            'check_out_datetime' => now()->addHours(6)->endOfDay(),
            'nights' => 1,
            'booked_rooms' => json_encode(['202']),
        ]);

        $invoice = Invoice::create([
            'booking_id' => $booking->id,
            'room_charges' => 1500,
            'extra_charges_total' => 600,
            'grand_total' => 2100,
            'status' => 'paid',
            'updated_at' => now(),
        ]);

        PaymentLog::create([
            'invoice_id' => $invoice->id,
            'amount_paid' => 2100,
            'payment_method' => 'cash',
            'status' => 'successful',
            'paid_at' => now(),
        ]);

        // Three separate Extra Hours transactions with different hour counts
        AvailableAmenity::create([
            'invoice_id' => $invoice->id,
            'booking_id' => $booking->id,
            'item_name' => 'Extra Hours (1 hr)',   // 1 transaction
            'quantity' => 1,
            'unit_price' => 150,
            'total_amount' => 150,
        ]);
        AvailableAmenity::create([
            'invoice_id' => $invoice->id,
            'booking_id' => $booking->id,
            'item_name' => 'Extra Hours (2 hrs)',  // 1 transaction
            'quantity' => 2,
            'unit_price' => 150,
            'total_amount' => 300,
        ]);
        AvailableAmenity::create([
            'invoice_id' => $invoice->id,
            'booking_id' => $booking->id,
            'item_name' => 'Extra Hours (1 hr)',   // 1 transaction
            'quantity' => 1,
            'unit_price' => 150,
            'total_amount' => 150,
        ]);

        $response = $this->getJson('/api/admin/sales-report/amenities-comparison?period=weekly');
        $response->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $items = $response->json('items');

        // Only one Extra Hours entry must exist
        $extraHoursItems = collect($items)->where('name', 'Extra Hours')->values();
        $this->assertCount(1, $extraHoursItems, 'All Extra Hours variants must be consolidated into one entry');

        $entry = $extraHoursItems->first();
        // Count = number of transactions (3 rows), not sum of hours (1+2+1=4)
        $this->assertSame(3, (int) $entry['count'], 'Extra Hours count must equal number of transactions, not total hours');
        // Revenue = sum of all extra hours revenue (150+300+150=600)
        $this->assertEqualsWithDelta(600.0, (float) $entry['revenue'], 0.01);

        // No separate "Extra Hours (1 hr)" or "Extra Hours (2 hrs)" entries
        $separated = collect($items)->filter(fn ($i) => str_starts_with((string) $i['name'], 'Extra Hours ('));
        $this->assertCount(0, $separated, 'No separate per-hour Extra Hours rows should appear');
    }
}
