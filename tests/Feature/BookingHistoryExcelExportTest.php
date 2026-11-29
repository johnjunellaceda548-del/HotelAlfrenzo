<?php

namespace Tests\Feature;

use App\Services\BookingHistoryExcelExportService;
use Tests\TestCase;
use ZipArchive;

class BookingHistoryExcelExportTest extends TestCase
{
    public function test_excel_export_includes_completed_in_house_and_overdue_excludes_cancelled_and_applies_vintage_brown_theme(): void
    {
        $service = app(BookingHistoryExcelExportService::class);

        $records = [
            [
                'booking_no' => 'BK-0001',
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
                'full_name' => 'Juan Dela Cruz',
                'phone' => '09171234567',
                'status' => 'Completed',
                'stay_type' => '24 hours with breakfast',
                'checkin' => '11/28/2026 02:00 PM',
                'checkout' => '11/29/2026 12:00 PM',
                'room_numbers' => 'Room 01',
                'room_rate' => 1500.00,
                'nights' => 1,
                'total_room_charges' => 1500.00,
                'room_charges_db' => collect(),
                'amenities_list' => [],
                'amenities_summary' => 'None',
                'total_amenity_charges' => 0.0,
                'additional_charges_list' => [],
                'additional_charges_summary' => 'None',
                'total_additional_charges' => 0.0,
                'discount_label' => 'None',
                'discount_amount' => 0.0,
                'amount_paid' => 1500.00,
                'payment_date' => '11/29/2026 12:05 PM',
                'payment_method' => 'Cash',
                'ewallet_ref' => 'N/A',
                'is_paid' => true,
                'include_in_revenue' => true,
            ],
            [
                'booking_no' => 'BK-0002',
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'full_name' => 'Maria Santos',
                'phone' => '09181234567',
                'status' => 'In house',
                'stay_type' => '24 hours',
                'checkin' => '11/29/2026 02:00 PM',
                'checkout' => '11/30/2026 12:00 PM',
                'room_numbers' => 'Room 02',
                'room_rate' => 1500.00,
                'nights' => 1,
                'total_room_charges' => 1500.00,
                'room_charges_db' => collect(),
                'amenities_list' => [],
                'amenities_summary' => 'None',
                'total_amenity_charges' => 0.0,
                'additional_charges_list' => [],
                'additional_charges_summary' => 'None',
                'total_additional_charges' => 0.0,
                'discount_label' => 'None',
                'discount_amount' => 0.0,
                'amount_paid' => 0.0,
                'payment_date' => 'Not paid yet',
                'payment_method' => '-',
                'ewallet_ref' => 'N/A',
                'is_paid' => false,
                'include_in_revenue' => false,
            ],
            [
                'booking_no' => 'BK-0003',
                'first_name' => 'Pedro',
                'last_name' => 'Reyes',
                'full_name' => 'Pedro Reyes',
                'phone' => '09191234567',
                'status' => '  IN HOUSE  ',
                'stay_type' => 'Short stay (3 hrs)',
                'checkin' => '11/29/2026 04:00 PM',
                'checkout' => '11/29/2026 07:00 PM',
                'room_numbers' => 'Room 03',
                'room_rate' => 500.00,
                'nights' => 1,
                'total_room_charges' => 500.00,
                'room_charges_db' => collect(),
                'amenities_list' => [],
                'amenities_summary' => 'None',
                'total_amenity_charges' => 0.0,
                'additional_charges_list' => [],
                'additional_charges_summary' => 'None',
                'total_additional_charges' => 0.0,
                'discount_label' => 'None',
                'discount_amount' => 0.0,
                'amount_paid' => 0.0,
                'payment_date' => 'Not paid yet',
                'payment_method' => '-',
                'ewallet_ref' => 'N/A',
                'is_paid' => false,
                'include_in_revenue' => false,
            ],
            [
                'booking_no' => 'BK-0004',
                'first_name' => 'Ana',
                'last_name' => 'Cruz',
                'full_name' => 'Ana Cruz',
                'phone' => '09201234567',
                'status' => 'Overdue',
                'stay_type' => '24 hours',
                'checkin' => '11/27/2026 02:00 PM',
                'checkout' => '11/28/2026 12:00 PM',
                'room_numbers' => 'Room 04',
                'room_rate' => 1500.00,
                'nights' => 1,
                'total_room_charges' => 1500.00,
                'room_charges_db' => collect(),
                'amenities_list' => [],
                'amenities_summary' => 'None',
                'total_amenity_charges' => 0.0,
                'additional_charges_list' => [],
                'additional_charges_summary' => 'None',
                'total_additional_charges' => 0.0,
                'discount_label' => 'None',
                'discount_amount' => 0.0,
                'amount_paid' => 0.0,
                'payment_date' => 'Not paid yet',
                'payment_method' => '-',
                'ewallet_ref' => 'N/A',
                'is_paid' => false,
                'include_in_revenue' => false,
            ],
            [
                'booking_no' => 'BK-0005',
                'first_name' => 'Leo',
                'last_name' => 'Gomez',
                'full_name' => 'Leo Gomez',
                'phone' => '09211234567',
                'status' => 'Cancelled',
                'stay_type' => '24 hours',
                'checkin' => '11/26/2026 02:00 PM',
                'checkout' => '11/27/2026 12:00 PM',
                'room_numbers' => 'Room 05',
                'room_rate' => 1500.00,
                'nights' => 1,
                'total_room_charges' => 1500.00,
                'room_charges_db' => collect(),
                'amenities_list' => [],
                'amenities_summary' => 'None',
                'total_amenity_charges' => 0.0,
                'additional_charges_list' => [],
                'additional_charges_summary' => 'None',
                'total_additional_charges' => 0.0,
                'discount_label' => 'None',
                'discount_amount' => 0.0,
                'amount_paid' => 0.0,
                'payment_date' => 'Not paid yet',
                'payment_method' => '-',
                'ewallet_ref' => 'N/A',
                'is_paid' => false,
                'include_in_revenue' => false,
            ],
        ];

        $response = $service->export($records, [
            'label' => 'Test_Export',
            'date_from' => '11/01/2026',
            'date_to' => '11/30/2026',
            'status_filter' => 'All',
            'generated_at' => '11/29/2026 08:00:00 PM',
        ]);

        $this->assertStringContainsString('Billing_History_Test_Export.xlsx', (string) $response->headers->get('Content-Disposition'));
        $this->assertSame('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', $response->headers->get('Content-Type'));

        $filePath = $response->getFile()->getPathname();
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($filePath) === true);

        $workbookXml = $zip->getFromName('xl/workbook.xml');
        $stylesXml = $zip->getFromName('xl/styles.xml');
        $sheet1Xml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $sheet2Xml = $zip->getFromName('xl/worksheets/sheet2.xml');
        $zip->close();
        @unlink($filePath);

        $this->assertIsString($workbookXml);
        $this->assertStringContainsString('Billing History', $workbookXml);
        $this->assertStringNotContainsString('Itemized Breakdown', $workbookXml);
        $this->assertFalse($sheet2Xml);

        $this->assertIsString($stylesXml);
        $this->assertStringContainsString('FF734F46', $stylesXml);
        $this->assertStringContainsString('₱', $stylesXml);

        $this->assertIsString($sheet1Xml);
        $this->assertStringContainsString('BK-0001', $sheet1Xml);
        $this->assertStringContainsString('BK-0002', $sheet1Xml);
        $this->assertStringContainsString('BK-0003', $sheet1Xml);
        $this->assertStringContainsString('BK-0004', $sheet1Xml);
        $this->assertStringNotContainsString('BK-0005', $sheet1Xml);
        $this->assertStringContainsString('TOTALS', $sheet1Xml);
        $this->assertStringContainsString('<autoFilter', $sheet1Xml);
        $this->assertStringContainsString('state="frozen"', $sheet1Xml);
        $this->assertLessThan(strpos($sheet1Xml, '<mergeCells'), strpos($sheet1Xml, '<autoFilter'));

        $dom = new \DOMDocument;
        $this->assertTrue($dom->loadXML($sheet1Xml));
        $this->assertTrue($dom->loadXML($stylesXml));
        $this->assertTrue($dom->loadXML($workbookXml));
    }

    public function test_excel_export_handles_empty_eligible_records(): void
    {
        $service = app(BookingHistoryExcelExportService::class);

        $response = $service->export([], [
            'label' => 'Empty_Export',
            'date_from' => '11/01/2026',
            'date_to' => '11/30/2026',
            'status_filter' => 'In house',
            'generated_at' => '11/29/2026 08:00:00 PM',
        ]);

        $filePath = $response->getFile()->getPathname();
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($filePath) === true);
        $sheet1Xml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        @unlink($filePath);

        $this->assertIsString($sheet1Xml);
        $this->assertStringContainsString('No completed, in-house, or overdue billing history records found', $sheet1Xml);
    }
}
