<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class BookingHistoryExcelExportService
{
    private const COLOR_VINTAGE_BROWN = '734F46';

    private const COLOR_DARK_BROWN = '443627';

    private const COLOR_WHITE = 'FFFFFF';

    private const COLOR_ALT_BEIGE = 'FAF6F2';

    private const COLOR_WARM_CREAM = 'F4EEE8';

    private const COLOR_BORDER_BROWN = 'D9CFC7';

    private const COLOR_TEXT_DARK = '212529';

    /**
     * Generate and download a styled OpenXML .xlsx workbook for Billing History.
     *
     * @param  array<int, array<string, mixed>>  $records
     * @param  array<string, mixed>  $meta
     */
    public function export(array $records, array $meta): BinaryFileResponse
    {
        // Enforce case-insensitive exclusion of "In house" records before generating the workbook.
        $eligibleRecords = array_values(array_filter($records, function (array $record): bool {
            $status = strtolower(trim((string) ($record['status'] ?? '')));

            return $status !== 'in house';
        }));

        $tempPath = $this->generateXlsxFile($eligibleRecords, $meta);
        $label = (string) ($meta['label'] ?? 'Export');
        $filename = 'Billing_History_'.$label.'.xlsx';

        $response = new BinaryFileResponse($tempPath);
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');
        $response->headers->set('Cache-Control', 'max-age=0, no-cache, no-store, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');
        $response->deleteFileAfterSend(true);

        return $response;
    }

    /**
     * Build the OpenXML .xlsx package on disk.
     *
     * @param  array<int, array<string, mixed>>  $records
     * @param  array<string, mixed>  $meta
     */
    protected function generateXlsxFile(array $records, array $meta): string
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'billing_history_xlsx_');
        if ($tempPath === false) {
            throw new \RuntimeException('Unable to create temporary file for Excel export.');
        }

        $zip = new ZipArchive;
        if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to open ZipArchive for Excel export.');
        }

        $zip->addFromString('[Content_Types].xml', $this->buildContentTypesXml());
        $zip->addFromString('_rels/.rels', $this->buildRootRelsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->buildWorkbookRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->buildWorkbookXml());
        $zip->addFromString('xl/styles.xml', $this->buildStylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->buildBillingHistorySheetXml($records, $meta));
        $zip->addFromString('xl/worksheets/sheet2.xml', $this->buildItemizedBreakdownSheetXml($records, $meta));

        $zip->close();

        return $tempPath;
    }

    protected function buildContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'</Types>';
    }

    protected function buildRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    protected function buildWorkbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            .'<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    protected function buildWorkbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets>'
            .'<sheet name="Billing History" sheetId="1" r:id="rId1"/>'
            .'<sheet name="Itemized Breakdown" sheetId="2" r:id="rId2"/>'
            .'</sheets>'
            .'</workbook>';
    }

    protected function buildStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<numFmts count="2">'
            .'<numFmt numFmtId="164" formatCode="&quot;₱&quot;#,##0.00"/>'
            .'<numFmt numFmtId="165" formatCode="#,##0"/>'
            .'</numFmts>'
            .'<fonts count="6">'
            // 0: Default body
            .'<font><sz val="10"/><color rgb="FF'.self::COLOR_TEXT_DARK.'"/><name val="Calibri"/></font>'
            // 1: Report Title (Vintage Brown Bold 14pt)
            .'<font><b/><sz val="14"/><color rgb="FF'.self::COLOR_VINTAGE_BROWN.'"/><name val="Calibri"/></font>'
            // 2: Section Heading (Vintage Brown Bold 11pt)
            .'<font><b/><sz val="11"/><color rgb="FF'.self::COLOR_VINTAGE_BROWN.'"/><name val="Calibri"/></font>'
            // 3: Table Header (White Bold 10pt)
            .'<font><b/><sz val="10"/><color rgb="FF'.self::COLOR_WHITE.'"/><name val="Calibri"/></font>'
            // 4: Bold Dark Brown / Vintage Brown Label
            .'<font><b/><sz val="10"/><color rgb="FF'.self::COLOR_DARK_BROWN.'"/><name val="Calibri"/></font>'
            // 5: Italic Muted Notice
            .'<font><i/><sz val="10"/><color rgb="FF'.self::COLOR_VINTAGE_BROWN.'"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="6">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            // 2: Vintage Brown header fill (#734F46)
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF'.self::COLOR_VINTAGE_BROWN.'"/></patternFill></fill>'
            // 3: White fill (#FFFFFF)
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF'.self::COLOR_WHITE.'"/></patternFill></fill>'
            // 4: Subtle light beige alternating row fill (#FAF6F2)
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF'.self::COLOR_ALT_BEIGE.'"/></patternFill></fill>'
            // 5: Warm cream summary/meta fill (#F4EEE8)
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF'.self::COLOR_WARM_CREAM.'"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="2">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border>'
            .'<left style="thin"><color rgb="FF'.self::COLOR_BORDER_BROWN.'"/></left>'
            .'<right style="thin"><color rgb="FF'.self::COLOR_BORDER_BROWN.'"/></right>'
            .'<top style="thin"><color rgb="FF'.self::COLOR_BORDER_BROWN.'"/></top>'
            .'<bottom style="thin"><color rgb="FF'.self::COLOR_BORDER_BROWN.'"/></bottom>'
            .'<diagonal/>'
            .'</border>'
            .'</borders>'
            .'<cellStyleXfs count="1">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>'
            .'</cellStyleXfs>'
            .'<cellXfs count="18">'
            // 0: Default
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            // 1: Report Title
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 2: Section Heading
            .'<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 3: Metadata Label
            .'<xf numFmtId="0" fontId="4" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 4: Metadata Value
            .'<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 5: Table Header (Vintage Brown #734F46, White Bold)
            .'<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            // 6: Data Text Left - Even (White)
            .'<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            // 7: Data Text Left - Odd (Beige)
            .'<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            // 8: Data Text Center - Even (White)
            .'<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            // 9: Data Text Center - Odd (Beige)
            .'<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            // 10: Data Currency Right - Even (White)
            .'<xf numFmtId="164" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 11: Data Currency Right - Odd (Beige)
            .'<xf numFmtId="164" fontId="0" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 12: Data Integer Center - Even (White)
            .'<xf numFmtId="165" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 13: Data Integer Center - Odd (Beige)
            .'<xf numFmtId="165" fontId="0" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 14: Summary / Total Label
            .'<xf numFmtId="0" fontId="4" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 15: Summary / Total Currency
            .'<xf numFmtId="164" fontId="4" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 16: Summary / Total Integer
            .'<xf numFmtId="165" fontId="4" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 17: Empty State / Notice
            .'<xf numFmtId="0" fontId="5" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }

    /**
     * Build Sheet 1: Billing History (Summary + Main Billing History Table).
     *
     * @param  array<int, array<string, mixed>>  $records
     * @param  array<string, mixed>  $meta
     */
    protected function buildBillingHistorySheetXml(array $records, array $meta): string
    {
        $completedCount = 0;
        $overdueCount = 0;
        $cancelledCount = 0;
        $totalRoomRevenue = 0.0;
        $totalAmenitiesRevenue = 0.0;
        $totalAdditionalChargesRevenue = 0.0;
        $totalDiscountsApplied = 0.0;
        $totalRevenue = 0.0;

        foreach ($records as $pb) {
            $status = strtolower(trim((string) ($pb['status'] ?? '')));
            if ($status === 'completed') {
                $completedCount++;
            } elseif ($status === 'overdue') {
                $overdueCount++;
            } elseif ($status === 'cancelled') {
                $cancelledCount++;
            }

            if (! empty($pb['include_in_revenue'])) {
                $totalRevenue += (float) ($pb['amount_paid'] ?? 0);
                $totalRoomRevenue += (float) ($pb['total_room_charges'] ?? 0);
                $totalAmenitiesRevenue += (float) ($pb['total_amenity_charges'] ?? 0);
                $totalAdditionalChargesRevenue += (float) ($pb['total_additional_charges'] ?? 0);
                $totalDiscountsApplied += (float) ($pb['discount_amount'] ?? 0);
            }
        }

        $rows = [];

        // Row 1: Report Title
        $rows[] = '<row r="1" ht="28" customHeight="1">'
            .$this->strCell('A1', "ALFRENZO'S HOTEL — BILLING HISTORY REPORT", 1)
            .'</row>';

        // Rows 2-6: Metadata
        $rows[] = '<row r="2" ht="20" customHeight="1">'
            .$this->strCell('A2', 'Date Range From', 3)
            .$this->strCell('B2', (string) ($meta['date_from'] ?? ''), 4)
            .'</row>';
        $rows[] = '<row r="3" ht="20" customHeight="1">'
            .$this->strCell('A3', 'Date Range To', 3)
            .$this->strCell('B3', (string) ($meta['date_to'] ?? ''), 4)
            .'</row>';
        $rows[] = '<row r="4" ht="20" customHeight="1">'
            .$this->strCell('A4', 'Status Filter', 3)
            .$this->strCell('B4', (string) ($meta['status_filter'] ?? 'All'), 4)
            .'</row>';
        $rows[] = '<row r="5" ht="20" customHeight="1">'
            .$this->strCell('A5', 'Excluded Status', 3)
            .$this->strCell('B5', 'In house', 4)
            .'</row>';
        $rows[] = '<row r="6" ht="20" customHeight="1">'
            .$this->strCell('A6', 'Generated At', 3)
            .$this->strCell('B6', (string) ($meta['generated_at'] ?? ''), 4)
            .'</row>';

        // Row 8: Summary Metrics Section
        $rows[] = '<row r="8" ht="22" customHeight="1">'
            .$this->strCell('A8', 'SUMMARY METRICS', 2)
            .'</row>';
        $rows[] = '<row r="9" ht="22" customHeight="1">'
            .$this->strCell('A9', 'Metric', 5)
            .$this->strCell('B9', 'Value', 5)
            .'</row>';

        $summaryRows = [
            ['Total Eligible Records', count($records), 'int'],
            ['Completed Bookings', $completedCount, 'int'],
            ['Overdue Bookings', $overdueCount, 'int'],
            ['Cancelled Bookings', $cancelledCount, 'int'],
            ['Total Room Charges', $totalRoomRevenue, 'currency'],
            ['Total Amenity Charges', $totalAmenitiesRevenue, 'currency'],
            ['Total Additional Charges', $totalAdditionalChargesRevenue, 'currency'],
            ['Total Discounts Applied', $totalDiscountsApplied, 'currency'],
            ['Total Revenue / Amount Paid', $totalRevenue, 'currency'],
        ];

        $r = 10;
        foreach ($summaryRows as [$metricLabel, $metricValue, $metricType]) {
            $valCell = $metricType === 'currency'
                ? $this->numCell('B'.$r, (float) $metricValue, 15)
                : $this->numCell('B'.$r, (int) $metricValue, 16);

            $rows[] = '<row r="'.$r.'" ht="20" customHeight="1">'
                .$this->strCell('A'.$r, $metricLabel, 14)
                .$valCell
                .'</row>';
            $r++;
        }

        // Row 20: Main Table Section Heading
        $rows[] = '<row r="20" ht="22" customHeight="1">'
            .$this->strCell('A20', 'BILLING HISTORY RECORDS', 2)
            .'</row>';

        // Row 21: Main Table Headers (Frozen Row)
        $headerRowNum = 21;
        $headers = [
            'A' => 'Booking No.',
            'B' => 'Guest First Name',
            'C' => 'Guest Last Name',
            'D' => 'Phone',
            'E' => 'Status',
            'F' => 'Stay Type',
            'G' => 'Check-in',
            'H' => 'Check-out',
            'I' => 'Room Number(s)',
            'J' => 'Room Rate (PHP)',
            'K' => 'Number of Nights',
            'L' => 'Total Room Charges (PHP)',
            'M' => 'Purchased Amenities',
            'N' => 'Total Amenity Charges (PHP)',
            'O' => 'Additional Charges / Extra Fees',
            'P' => 'Total Additional Charges (PHP)',
            'Q' => 'Applied Discount',
            'R' => 'Discount Amount (PHP)',
            'S' => 'Total Amount Paid (PHP)',
            'T' => 'Payment Date',
            'U' => 'Payment Method',
            'V' => 'E-Wallet Reference Number',
        ];

        $headerCells = '';
        foreach ($headers as $col => $title) {
            $headerCells .= $this->strCell($col.$headerRowNum, $title, 5);
        }
        $rows[] = '<row r="'.$headerRowNum.'" ht="28" customHeight="1">'.$headerCells.'</row>';

        $r = $headerRowNum + 1;
        if (empty($records)) {
            $emptyCells = $this->strCell('A'.$r, 'No eligible billing history records found within the selected date range (In house records excluded).', 17);
            for ($colIdx = 1; $colIdx < count($headers); $colIdx++) {
                $colLetter = $this->colLetter($colIdx);
                $emptyCells .= $this->strCell($colLetter.$r, '', 17);
            }
            $rows[] = '<row r="'.$r.'" ht="24" customHeight="1">'.$emptyCells.'</row>';
            $lastDataRow = $r;
            $mergeEmpty = '<mergeCells count="2">'
                .'<mergeCell ref="A1:H1"/>'
                .'<mergeCell ref="A'.$r.':V'.$r.'"/>'
                .'</mergeCells>';
        } else {
            foreach ($records as $idx => $pb) {
                $isOdd = ($idx % 2 === 1);
                $leftStyle = $isOdd ? 7 : 6;
                $centerStyle = $isOdd ? 9 : 8;
                $currStyle = $isOdd ? 11 : 10;
                $intStyle = $isOdd ? 13 : 12;

                $rows[] = '<row r="'.$r.'" ht="22" customHeight="1">'
                    .$this->strCell('A'.$r, (string) $pb['booking_no'], $centerStyle)
                    .$this->strCell('B'.$r, (string) $pb['first_name'], $leftStyle)
                    .$this->strCell('C'.$r, (string) $pb['last_name'], $leftStyle)
                    .$this->strCell('D'.$r, (string) $pb['phone'], $centerStyle)
                    .$this->strCell('E'.$r, (string) $pb['status'], $centerStyle)
                    .$this->strCell('F'.$r, (string) $pb['stay_type'], $leftStyle)
                    .$this->strCell('G'.$r, (string) $pb['checkin'], $centerStyle)
                    .$this->strCell('H'.$r, (string) $pb['checkout'], $centerStyle)
                    .$this->strCell('I'.$r, (string) $pb['room_numbers'], $centerStyle)
                    .$this->numCell('J'.$r, (float) $pb['room_rate'], $currStyle)
                    .$this->numCell('K'.$r, (int) $pb['nights'], $intStyle)
                    .$this->numCell('L'.$r, (float) $pb['total_room_charges'], $currStyle)
                    .$this->strCell('M'.$r, (string) $pb['amenities_summary'], $leftStyle)
                    .$this->numCell('N'.$r, (float) $pb['total_amenity_charges'], $currStyle)
                    .$this->strCell('O'.$r, (string) $pb['additional_charges_summary'], $leftStyle)
                    .$this->numCell('P'.$r, (float) $pb['total_additional_charges'], $currStyle)
                    .$this->strCell('Q'.$r, (string) $pb['discount_label'], $leftStyle)
                    .$this->numCell('R'.$r, (float) $pb['discount_amount'], $currStyle)
                    .$this->numCell('S'.$r, (float) $pb['amount_paid'], $currStyle)
                    .$this->strCell('T'.$r, (string) $pb['payment_date'], $centerStyle)
                    .$this->strCell('U'.$r, (string) $pb['payment_method'], $centerStyle)
                    .$this->strCell('V'.$r, (string) $pb['ewallet_ref'], $centerStyle)
                    .'</row>';
                $r++;
            }
            $lastDataRow = $r - 1;
            $mergeEmpty = '<mergeCells count="1"><mergeCell ref="A1:H1"/></mergeCells>';
        }

        $colWidths = [
            14, 18, 18, 16, 14, 24, 22, 22, 18, 16,
            16, 22, 38, 22, 34, 22, 22, 20, 22, 22,
            20, 24,
        ];

        $colsXml = '<cols>';
        foreach ($colWidths as $i => $width) {
            $colNum = $i + 1;
            $colsXml .= '<col min="'.$colNum.'" max="'.$colNum.'" width="'.$width.'" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView tabSelected="1" workbookViewId="0">'
            .'<pane ySplit="'.$headerRowNum.'" topLeftCell="A'.($headerRowNum + 1).'" activePane="bottomLeft" state="frozen"/>'
            .'</sheetView></sheetViews>'
            .$colsXml
            .'<sheetData>'.implode('', $rows).'</sheetData>'
            .$mergeEmpty
            .'<autoFilter ref="A'.$headerRowNum.':V'.$lastDataRow.'"/>'
            .'</worksheet>';
    }

    /**
     * Build Sheet 2: Itemized Charges & Billing Breakdown.
     *
     * @param  array<int, array<string, mixed>>  $records
     * @param  array<string, mixed>  $meta
     */
    protected function buildItemizedBreakdownSheetXml(array $records, array $meta): string
    {
        $rows = [];
        $rows[] = '<row r="1" ht="26" customHeight="1">'
            .$this->strCell('A1', "ALFRENZO'S HOTEL — ITEMIZED CHARGES & BILLING BREAKDOWN", 1)
            .'</row>';
        $rows[] = '<row r="2" ht="20" customHeight="1">'
            .$this->strCell('A2', 'Date Range: '.($meta['date_from'] ?? '').' to '.($meta['date_to'] ?? '').' | Excluded Status: In house', 2)
            .'</row>';

        $headerRowNum = 4;
        $headers = [
            'A' => 'Booking No.',
            'B' => 'Guest Name',
            'C' => 'Charge Category',
            'D' => 'Item / Charge Description',
            'E' => 'Room Number(s)',
            'F' => 'Quantity / Nights',
            'G' => 'Unit Price (PHP)',
            'H' => 'Total Amount (PHP)',
            'I' => 'Payment Date',
            'J' => 'Payment Method',
            'K' => 'E-Wallet Reference Number',
        ];

        $headerCells = '';
        foreach ($headers as $col => $title) {
            $headerCells .= $this->strCell($col.$headerRowNum, $title, 5);
        }
        $rows[] = '<row r="'.$headerRowNum.'" ht="26" customHeight="1">'.$headerCells.'</row>';

        $itemRows = [];
        foreach ($records as $pb) {
            if (! empty($pb['room_charges_db']) && count($pb['room_charges_db']) > 0) {
                foreach ($pb['room_charges_db'] as $rc) {
                    $itemRows[] = [
                        'booking_no' => $pb['booking_no'],
                        'full_name' => $pb['full_name'],
                        'category' => 'Room Charge',
                        'description' => (string) $rc->description,
                        'rooms' => $pb['room_numbers'],
                        'qty' => (int) $pb['nights'],
                        'unit_price' => (float) $rc->unit_price,
                        'total_amount' => (float) $rc->amount,
                        'payment_date' => $pb['payment_date'],
                        'payment_method' => $pb['payment_method'],
                        'ewallet_ref' => $pb['ewallet_ref'],
                    ];
                }
            } elseif ((float) ($pb['total_room_charges'] ?? 0) > 0) {
                $itemRows[] = [
                    'booking_no' => $pb['booking_no'],
                    'full_name' => $pb['full_name'],
                    'category' => 'Room Charge',
                    'description' => 'Room Accommodation ('.$pb['stay_type'].')',
                    'rooms' => $pb['room_numbers'],
                    'qty' => (int) $pb['nights'],
                    'unit_price' => (float) $pb['room_rate'],
                    'total_amount' => (float) $pb['total_room_charges'],
                    'payment_date' => $pb['payment_date'],
                    'payment_method' => $pb['payment_method'],
                    'ewallet_ref' => $pb['ewallet_ref'],
                ];
            }

            foreach ($pb['amenities_list'] ?? [] as $amenityItem) {
                $itemRows[] = [
                    'booking_no' => $pb['booking_no'],
                    'full_name' => $pb['full_name'],
                    'category' => 'Amenity',
                    'description' => (string) $amenityItem['name'],
                    'rooms' => $pb['room_numbers'],
                    'qty' => (int) $amenityItem['quantity'],
                    'unit_price' => (float) $amenityItem['unit_price'],
                    'total_amount' => (float) $amenityItem['total_amount'],
                    'payment_date' => $pb['payment_date'],
                    'payment_method' => $pb['payment_method'],
                    'ewallet_ref' => $pb['ewallet_ref'],
                ];
            }

            foreach ($pb['additional_charges_list'] ?? [] as $extraItem) {
                $itemRows[] = [
                    'booking_no' => $pb['booking_no'],
                    'full_name' => $pb['full_name'],
                    'category' => 'Additional Charge',
                    'description' => (string) $extraItem['name'],
                    'rooms' => $pb['room_numbers'],
                    'qty' => (int) $extraItem['quantity'],
                    'unit_price' => (float) $extraItem['unit_price'],
                    'total_amount' => (float) $extraItem['total_amount'],
                    'payment_date' => $pb['payment_date'],
                    'payment_method' => $pb['payment_method'],
                    'ewallet_ref' => $pb['ewallet_ref'],
                ];
            }
        }

        $r = $headerRowNum + 1;
        if (empty($itemRows)) {
            $emptyCells = $this->strCell('A'.$r, 'No itemized charge records available for eligible bookings.', 17);
            for ($colIdx = 1; $colIdx < count($headers); $colIdx++) {
                $emptyCells .= $this->strCell($this->colLetter($colIdx).$r, '', 17);
            }
            $rows[] = '<row r="'.$r.'" ht="24" customHeight="1">'.$emptyCells.'</row>';
            $lastDataRow = $r;
            $merges = '<mergeCells count="3">'
                .'<mergeCell ref="A1:K1"/>'
                .'<mergeCell ref="A2:K2"/>'
                .'<mergeCell ref="A'.$r.':K'.$r.'"/>'
                .'</mergeCells>';
        } else {
            foreach ($itemRows as $idx => $item) {
                $isOdd = ($idx % 2 === 1);
                $leftStyle = $isOdd ? 7 : 6;
                $centerStyle = $isOdd ? 9 : 8;
                $currStyle = $isOdd ? 11 : 10;
                $intStyle = $isOdd ? 13 : 12;

                $rows[] = '<row r="'.$r.'" ht="21" customHeight="1">'
                    .$this->strCell('A'.$r, (string) $item['booking_no'], $centerStyle)
                    .$this->strCell('B'.$r, (string) $item['full_name'], $leftStyle)
                    .$this->strCell('C'.$r, (string) $item['category'], $centerStyle)
                    .$this->strCell('D'.$r, (string) $item['description'], $leftStyle)
                    .$this->strCell('E'.$r, (string) $item['rooms'], $centerStyle)
                    .$this->numCell('F'.$r, (int) $item['qty'], $intStyle)
                    .$this->numCell('G'.$r, (float) $item['unit_price'], $currStyle)
                    .$this->numCell('H'.$r, (float) $item['total_amount'], $currStyle)
                    .$this->strCell('I'.$r, (string) $item['payment_date'], $centerStyle)
                    .$this->strCell('J'.$r, (string) $item['payment_method'], $centerStyle)
                    .$this->strCell('K'.$r, (string) $item['ewallet_ref'], $centerStyle)
                    .'</row>';
                $r++;
            }
            $lastDataRow = $r - 1;
            $merges = '<mergeCells count="2">'
                .'<mergeCell ref="A1:K1"/>'
                .'<mergeCell ref="A2:K2"/>'
                .'</mergeCells>';
        }

        $colWidths = [14, 24, 18, 34, 18, 16, 18, 18, 22, 20, 24];
        $colsXml = '<cols>';
        foreach ($colWidths as $i => $width) {
            $colNum = $i + 1;
            $colsXml .= '<col min="'.$colNum.'" max="'.$colNum.'" width="'.$width.'" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView workbookViewId="0">'
            .'<pane ySplit="'.$headerRowNum.'" topLeftCell="A'.($headerRowNum + 1).'" activePane="bottomLeft" state="frozen"/>'
            .'</sheetView></sheetViews>'
            .$colsXml
            .'<sheetData>'.implode('', $rows).'</sheetData>'
            .$merges
            .'<autoFilter ref="A'.$headerRowNum.':K'.$lastDataRow.'"/>'
            .'</worksheet>';
    }

    protected function strCell(string $ref, string $value, int $styleIndex): string
    {
        return '<c r="'.$ref.'" s="'.$styleIndex.'" t="inlineStr"><is><t>'.$this->escapeXml($value).'</t></is></c>';
    }

    protected function numCell(string $ref, int|float $value, int $styleIndex): string
    {
        return '<c r="'.$ref.'" s="'.$styleIndex.'"><v>'.$value.'</v></c>';
    }

    protected function colLetter(int $zeroBasedIndex): string
    {
        $letter = '';
        $index = $zeroBasedIndex;
        while ($index >= 0) {
            $letter = chr(65 + ($index % 26)).$letter;
            $index = intdiv($index, 26) - 1;
        }

        return $letter;
    }

    protected function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
