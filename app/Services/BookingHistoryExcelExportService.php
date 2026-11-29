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
     * Generate and download a styled OpenXML .xlsx workbook for Billing History
     * in a single continuous, vertically scrollable worksheet.
     *
     * @param  array<int, array<string, mixed>>  $records
     * @param  array<string, mixed>  $meta
     */
    public function export(array $records, array $meta): BinaryFileResponse
    {
        // Export Completed, In House, and Overdue records; strictly exclude Cancelled (case-insensitive).
        $eligibleRecords = array_values(array_filter($records, function (array $record): bool {
            $status = strtolower(trim((string) ($record['status'] ?? '')));

            return $status === 'completed' || $status === 'in house' || $status === 'overdue';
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
     * Build the OpenXML .xlsx package on disk with a single worksheet.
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
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    protected function buildWorkbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets>'
            .'<sheet name="Billing History" sheetId="1" r:id="rId1"/>'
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
            // 2: Subtitle (Vintage Brown 10pt)
            .'<font><sz val="10"/><color rgb="FF'.self::COLOR_VINTAGE_BROWN.'"/><name val="Calibri"/></font>'
            // 3: Table Header (White Bold 10pt)
            .'<font><b/><sz val="10"/><color rgb="FF'.self::COLOR_WHITE.'"/><name val="Calibri"/></font>'
            // 4: Bold Dark Brown Totals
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
            // 5: Warm cream totals fill (#F4EEE8)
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
            .'<cellXfs count="16">'
            // 0: Default
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            // 1: Report Title
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 2: Report Subtitle
            .'<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 3: Table Header (Vintage Brown #734F46, White Bold)
            .'<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            // 4: Data Text Left - Even (White)
            .'<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            // 5: Data Text Left - Odd (Beige)
            .'<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            // 6: Data Text Center - Even (White)
            .'<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            // 7: Data Text Center - Odd (Beige)
            .'<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            // 8: Data Currency Right - Even (White)
            .'<xf numFmtId="164" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 9: Data Currency Right - Odd (Beige)
            .'<xf numFmtId="164" fontId="0" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 10: Data Integer Center - Even (White)
            .'<xf numFmtId="165" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 11: Data Integer Center - Odd (Beige)
            .'<xf numFmtId="165" fontId="0" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 12: Totals Label / Empty Cell
            .'<xf numFmtId="0" fontId="4" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 13: Totals Currency Right
            .'<xf numFmtId="164" fontId="4" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 14: Totals Integer Center
            .'<xf numFmtId="165" fontId="4" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 15: Empty State / Notice
            .'<xf numFmtId="0" fontId="5" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }

    /**
     * Build the single continuous, vertically scrollable Billing History worksheet.
     *
     * @param  array<int, array<string, mixed>>  $records
     * @param  array<string, mixed>  $meta
     */
    protected function buildBillingHistorySheetXml(array $records, array $meta): string
    {
        $rows = [];

        // Row 1: Report Title
        $rows[] = '<row r="1" ht="28" customHeight="1">'
            .$this->strCell('A1', "ALFRENZO'S HOTEL — BILLING HISTORY REPORT", 1)
            .'</row>';

        // Row 2: Filter & Generation Subtitle
        $subtitle = sprintf(
            'Date Range: %s to %s   |   Status: Completed, In House & Overdue (Cancelled excluded)   |   Records: %d   |   Generated: %s',
            (string) ($meta['date_from'] ?? ''),
            (string) ($meta['date_to'] ?? ''),
            count($records),
            (string) ($meta['generated_at'] ?? '')
        );
        $rows[] = '<row r="2" ht="20" customHeight="1">'
            .$this->strCell('A2', $subtitle, 2)
            .'</row>';

        // Row 3: Continuous Table Headers (Frozen Row)
        $headerRowNum = 3;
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
            $headerCells .= $this->strCell($col.$headerRowNum, $title, 3);
        }
        $rows[] = '<row r="'.$headerRowNum.'" ht="30" customHeight="1">'.$headerCells.'</row>';

        $totalNights = 0;
        $totalRoomCharges = 0.0;
        $totalAmenityCharges = 0.0;
        $totalAdditionalCharges = 0.0;
        $totalDiscounts = 0.0;
        $totalAmountPaid = 0.0;

        $r = $headerRowNum + 1;
        if (empty($records)) {
            $emptyCells = $this->strCell('A'.$r, 'No completed, in-house, or overdue billing history records found within the selected date range (Cancelled records excluded).', 15);
            for ($colIdx = 1; $colIdx < count($headers); $colIdx++) {
                $emptyCells .= $this->strCell($this->colLetter($colIdx).$r, '', 15);
            }
            $rows[] = '<row r="'.$r.'" ht="26" customHeight="1">'.$emptyCells.'</row>';
            $lastDataRow = $r;
            $merges = '<mergeCells count="3">'
                .'<mergeCell ref="A1:V1"/>'
                .'<mergeCell ref="A2:V2"/>'
                .'<mergeCell ref="A'.$r.':V'.$r.'"/>'
                .'</mergeCells>';
        } else {
            foreach ($records as $idx => $pb) {
                $isOdd = ($idx % 2 === 1);
                $leftStyle = $isOdd ? 5 : 4;
                $centerStyle = $isOdd ? 7 : 6;
                $currStyle = $isOdd ? 9 : 8;
                $intStyle = $isOdd ? 11 : 10;

                $nights = (int) ($pb['nights'] ?? 0);
                $roomCharges = (float) ($pb['total_room_charges'] ?? 0);
                $amenityCharges = (float) ($pb['total_amenity_charges'] ?? 0);
                $additionalCharges = (float) ($pb['total_additional_charges'] ?? 0);
                $discountAmount = (float) ($pb['discount_amount'] ?? 0);
                $amountPaid = (float) ($pb['amount_paid'] ?? 0);

                $totalNights += $nights;
                $totalRoomCharges += $roomCharges;
                $totalAmenityCharges += $amenityCharges;
                $totalAdditionalCharges += $additionalCharges;
                $totalDiscounts += $discountAmount;
                $totalAmountPaid += $amountPaid;

                $amenitiesSummary = (string) ($pb['amenities_summary'] ?? 'None');
                $extrasSummary = (string) ($pb['additional_charges_summary'] ?? 'None');
                $maxLines = max(
                    1,
                    (int) ceil(mb_strlen($amenitiesSummary) / 36),
                    (int) ceil(mb_strlen($extrasSummary) / 32)
                );
                $rowHeight = min(96, max(24, $maxLines * 16));

                $rows[] = '<row r="'.$r.'" ht="'.$rowHeight.'" customHeight="1">'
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
                    .$this->numCell('K'.$r, $nights, $intStyle)
                    .$this->numCell('L'.$r, $roomCharges, $currStyle)
                    .$this->strCell('M'.$r, $amenitiesSummary, $leftStyle)
                    .$this->numCell('N'.$r, $amenityCharges, $currStyle)
                    .$this->strCell('O'.$r, $extrasSummary, $leftStyle)
                    .$this->numCell('P'.$r, $additionalCharges, $currStyle)
                    .$this->strCell('Q'.$r, (string) $pb['discount_label'], $leftStyle)
                    .$this->numCell('R'.$r, $discountAmount, $currStyle)
                    .$this->numCell('S'.$r, $amountPaid, $currStyle)
                    .$this->strCell('T'.$r, (string) $pb['payment_date'], $centerStyle)
                    .$this->strCell('U'.$r, (string) $pb['payment_method'], $centerStyle)
                    .$this->strCell('V'.$r, (string) $pb['ewallet_ref'], $centerStyle)
                    .'</row>';
                $r++;
            }
            $lastDataRow = $r - 1;

            // Continuous Totals Row at bottom of the table
            $rows[] = '<row r="'.$r.'" ht="24" customHeight="1">'
                .$this->strCell('A'.$r, 'TOTALS', 12)
                .$this->strCell('B'.$r, count($records).' record(s)', 12)
                .$this->strCell('C'.$r, '', 12)
                .$this->strCell('D'.$r, '', 12)
                .$this->strCell('E'.$r, '', 12)
                .$this->strCell('F'.$r, '', 12)
                .$this->strCell('G'.$r, '', 12)
                .$this->strCell('H'.$r, '', 12)
                .$this->strCell('I'.$r, '', 12)
                .$this->strCell('J'.$r, '', 12)
                .$this->numCell('K'.$r, $totalNights, 14)
                .$this->numCell('L'.$r, $totalRoomCharges, 13)
                .$this->strCell('M'.$r, '', 12)
                .$this->numCell('N'.$r, $totalAmenityCharges, 13)
                .$this->strCell('O'.$r, '', 12)
                .$this->numCell('P'.$r, $totalAdditionalCharges, 13)
                .$this->strCell('Q'.$r, '', 12)
                .$this->numCell('R'.$r, $totalDiscounts, 13)
                .$this->numCell('S'.$r, $totalAmountPaid, 13)
                .$this->strCell('T'.$r, '', 12)
                .$this->strCell('U'.$r, '', 12)
                .$this->strCell('V'.$r, '', 12)
                .'</row>';

            $merges = '<mergeCells count="2">'
                .'<mergeCell ref="A1:V1"/>'
                .'<mergeCell ref="A2:V2"/>'
                .'</mergeCells>';
        }

        $colWidths = [
            14, 18, 18, 16, 14, 24, 22, 22, 18, 16,
            16, 22, 40, 22, 36, 22, 22, 20, 22, 22,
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
            .'<autoFilter ref="A'.$headerRowNum.':V'.$lastDataRow.'"/>'
            .$merges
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
