<?php
// Ensure no stray output before headers
ob_start();

// Load PhpSpreadsheet
require '../../../msp/Packages/phpspread/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

// Get month and year from query parameters
$month = isset($_GET['month']) ? (int) $_GET['month'] : date('n');
$year = isset($_GET['year']) ? (int) $_GET['year'] : date('Y');

// Validate month and year
if ($month < 1 || $month > 12) {
    header('HTTP/1.1 400 Bad Request');
    exit("❌ Error: Invalid month value.");
}
if ($year < 2024 || $year > date('Y')) {
    header('HTTP/1.1 400 Bad Request');
    exit("❌ Error: Invalid year value.");
}

// DEBUG: Log the requested month and year
error_log("Export requested for Month: $month, Year: $year");

// Include the database connection and get the data directly
require_once __DIR__ . '/../connection.php';
global $mysqli;

// Initialize response array (same as in get_billing_collection_summary.php)
$response = [
    'year' => $year,
    'summary' => array_fill(1, 12, [
        'installed_merchants' => 0,
        'past_merchants' => 0,
        'past_merchants_bill' => 0,
        'non_ada_merchants_bill' => 0,
        'ada_merchants_bill' => 0,
        'new_merchants' => 0,
        'new_merchant_count_1to15' => 0,
        'non_ada' => 0,
        'ada' => 0,
        'total_billing_count' => 0,
        'total_billing_amount' => 0.0,
        'new_merchants_billing_amount' => 0.0,
        'non_ada_billing_amount' => 0.0,
        'ada_billing_amount' => 0.0,
        'total_collected_amount' => 0.0,
        'new_merchants_collected_amount' => 0.0,
        'non_ada_collected_amount' => 0.0,
        'ada_collected_amount' => 0.0,
        'total_ar' => 0.0
    ]),
    'notes' => array_fill(1, 12, [
        'note1_count' => 0,
        'note1_amount' => 0.0,
        'note2_count' => 0,
        'note2_amount' => 0.0,
        'note3_count' => 0,
        'note3_amount' => 0.0,
        'sum_of_notes' => 0.0,
        'total_non_rented_collected' => 0.0
    ]),
    'note_merchants' => [
        1 => 0,
        2 => 0,
        3 => 0
    ]
];

try {
    // Check if MySQLi connection is valid
    if ($mysqli->connect_error) {
        throw new Exception('Database connection failed: ' . $mysqli->connect_error);
    }

    // 1. Total of Merchant Billing (counts of merchants by category per month)
    $sql = "
    SELECT 
        MONTH(c1.installation_date) AS month_num,

        (
            (SELECT COUNT(c2.citas_id)
            FROM citas c2
            WHERE YEAR(c2.installation_date) = YEAR(c1.installation_date)
            AND MONTH(c2.installation_date) < MONTH(c1.installation_date)
            AND c2.scheme IN (1,2,3,4)
            AND c2.installation_status = 'INSTALLED')
            +
            (SELECT COUNT(c3.citas_id)
            FROM citas c3
            WHERE YEAR(c3.installation_date) = YEAR(c1.installation_date)-1
            AND c3.scheme IN (1,2,3,4)
            AND c3.installation_status = 'INSTALLED')
        ) AS past_merchants,

        (
            (SELECT COUNT(c2.citas_id)
            FROM citas c2
            WHERE YEAR(c2.installation_date) = YEAR(c1.installation_date)
            AND MONTH(c2.installation_date) < MONTH(c1.installation_date)
            AND c2.scheme = 1
            AND c2.installation_status = 'INSTALLED')
            +
            (SELECT COUNT(c3.citas_id)
            FROM citas c3
            WHERE YEAR(c3.installation_date) = YEAR(c1.installation_date)-1
            AND c3.scheme = 1
            AND c3.installation_status = 'INSTALLED')
        ) AS past_merchants_bill,

        (
            (SELECT COUNT(c2.citas_id)
            FROM citas c2
            WHERE YEAR(c2.installation_date) = YEAR(c1.installation_date)
            AND MONTH(c2.installation_date) < MONTH(c1.installation_date)
            AND c2.scheme = 1
            AND c2.mcc_ada = 1
            AND c2.installation_status = 'INSTALLED')
            +
            (SELECT COUNT(c3.citas_id)
            FROM citas c3
            WHERE YEAR(c3.installation_date) = YEAR(c1.installation_date)-1
            AND c3.scheme = 1
            AND c3.mcc_ada = 1
            AND c3.installation_status = 'INSTALLED')
        ) AS past_non_ada_merchants_bill,

        (
            (SELECT COUNT(c2.citas_id)
            FROM citas c2
            WHERE YEAR(c2.installation_date) = YEAR(c1.installation_date)
            AND MONTH(c2.installation_date) < MONTH(c1.installation_date)
            AND c2.scheme = 1
            AND c2.mcc_ada = 2
            AND c2.installation_status = 'INSTALLED')
            +
            (SELECT COUNT(c3.citas_id)
            FROM citas c3
            WHERE YEAR(c3.installation_date) = YEAR(c1.installation_date)-1
            AND c3.scheme = 1
            AND c3.mcc_ada = 2
            AND c3.installation_status = 'INSTALLED')
        ) AS past_ada_merchants_bill,

        COUNT(DISTINCT CASE 
            WHEN c1.scheme IN (1,2,3,4) 
            AND c1.installation_status = 'INSTALLED' 
            THEN c1.citas_id 
        END) AS new_merchants,

        COUNT(DISTINCT CASE 
            WHEN c1.scheme = 1
            AND c1.mcc_ada IN (1,2)
            AND c1.installation_status = 'INSTALLED' 
            AND DAY(c1.installation_date) BETWEEN 1 AND 15
            THEN c1.citas_id 
        END) AS new_merchant_count_1to15,

        COUNT(DISTINCT CASE 
            WHEN c1.scheme = 1
            AND c1.mcc_ada = 1
            AND c1.installation_status = 'INSTALLED' 
            AND DAY(c1.installation_date) BETWEEN 1 AND 15
            THEN c1.citas_id 
        END) AS new_non_ada_merchants_bill,

        COUNT(DISTINCT CASE 
            WHEN c1.scheme = 1
            AND c1.mcc_ada = 2
            AND c1.installation_status = 'INSTALLED' 
            AND DAY(c1.installation_date) BETWEEN 1 AND 15
            THEN c1.citas_id 
        END) AS new_ada_merchants_bill,

        COUNT(DISTINCT CASE 
            WHEN c1.mcc_ada = 1 
            AND c1.scheme = 1 
            AND c1.installation_status = 'INSTALLED' 
            THEN c1.citas_id 
        END) AS non_ada,

        COUNT(DISTINCT CASE 
            WHEN c1.mcc_ada = 2 
            AND c1.scheme = 1 
            AND c1.installation_status = 'INSTALLED' 
            THEN c1.citas_id 
        END) AS ada

    FROM citas c1
    WHERE YEAR(c1.installation_date) = ?
    GROUP BY MONTH(c1.installation_date)
    ORDER BY MONTH(c1.installation_date);
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt)
        throw new Exception('Prepare failed: ' . $mysqli->error);
    $stmt->bind_param('i', $year);
    $stmt->execute();
    $result = $stmt->get_result();

    $last_nonzero_past = 0;
    $last_nonzero_month = 0;

    while ($row = $result->fetch_assoc()) {
        $current_month = (int) $row['month_num'];

        // Only process data for the requested month
        if ($current_month === $month) {
            $past = (int) $row['past_merchants'];
            $past_merchant_bill = (int) $row['past_merchants_bill'];
            $past_non_ada_bill = (int) $row['past_non_ada_merchants_bill'];
            $past_ada_bill = (int) $row['past_ada_merchants_bill'];

            $new = (int) $row['new_merchants'];
            $new_merchant_bill = (int) $row['new_merchant_count_1to15'];
            $new_non_ada_bill = (int) $row['new_non_ada_merchants_bill'];
            $new_ada_bill = (int) $row['new_ada_merchants_bill'];

            $combine_non_ada_bill = $past_non_ada_bill + $new_non_ada_bill;
            $combine_ada_bill = $past_ada_bill + $new_ada_bill;

            $response['summary'][$month]['past_merchants'] = $past;
            $response['summary'][$month]['past_merchants_bill'] = $past_merchant_bill;
            $response['summary'][$month]['new_merchants'] = $new;
            $response['summary'][$month]['new_merchant_count_1to15'] = $new_merchant_bill;
            $response['summary'][$month]['non_ada_merchants_bill'] = $combine_non_ada_bill;
            $response['summary'][$month]['ada_merchants_bill'] = $combine_ada_bill;
            $response['summary'][$month]['non_ada'] = (int) $row['non_ada'];
            $response['summary'][$month]['ada'] = (int) $row['ada'];

            $response['summary'][$month]['installed_merchants'] = $past + $response['summary'][$month]['new_merchants'];

            if ($past > 0) {
                $last_nonzero_past = $past;
                $last_nonzero_month = $month;
            }
        }
    }
    $stmt->close();

    // 2. Total Amount of Billing (sum of billing amounts by category per month)
    $sql = "
    SELECT 
        MONTH(b.billing_start) AS month,

    -- Billing amount for non-ADA
    SUM(
        CASE 
            WHEN c.mcc_ada = 1 
                AND c.scheme = 1
                AND NOT (
                    MONTH(b.billing_start) = MONTH(b.installed_date)
                    AND YEAR(b.billing_start) = YEAR(b.installed_date)
                )
                AND (
                    MONTH(b.billing_start) = 1
                    OR 
                    NOT (
                        MONTH(b.installed_date) = MONTH(DATE_SUB(b.billing_start, INTERVAL 1 MONTH))
                        AND YEAR(b.installed_date) = YEAR(DATE_SUB(b.billing_start, INTERVAL 1 MONTH))
                        AND DAY(b.installed_date) BETWEEN 16 AND 31
                    )
                )
            THEN b.amount_to_pay 
            ELSE 0 
        END
    ) AS non_ada_billing_amount,

    -- Billing amount for ADA
    SUM(
        CASE 
            WHEN c.mcc_ada = 2 
                AND c.scheme = 1
                AND NOT (
                    MONTH(b.billing_start) = MONTH(b.installed_date)
                    AND YEAR(b.billing_start) = YEAR(b.installed_date)
                )
                AND (
                    MONTH(b.billing_start) = 1
                    OR 
                    NOT (
                        MONTH(b.installed_date) = MONTH(DATE_SUB(b.billing_start, INTERVAL 1 MONTH))
                        AND YEAR(b.installed_date) = YEAR(DATE_SUB(b.billing_start, INTERVAL 1 MONTH))
                        AND DAY(b.installed_date) BETWEEN 16 AND 31
                    )
                )
            THEN b.amount_to_pay 
            ELSE 0 
        END
    ) AS ada_billing_amount,

        SUM(
            CASE 
                WHEN c.scheme = 1 
                    AND (c.mcc_ada IN (1, 2))
                THEN b.amount_to_pay 
                ELSE 0 
            END
        ) AS total_billing_amount,

        COUNT( 
            CASE 
                WHEN c.scheme = 1 
                    AND c.mcc_ada IN (1, 2) 
                THEN b.billing_id 
            END 
        ) AS total_billing_count,

        SUM(
            CASE 
                WHEN (
                    MONTH(b.billing_start) = MONTH(b.installed_date)
                    AND YEAR(b.billing_start) = YEAR(b.installed_date)
                )
                OR (
                    MONTH(b.billing_start) <> 1
                    AND (
                        (MONTH(b.billing_start) = MONTH(b.installed_date) + 1 
                        OR (MONTH(b.billing_start) = 1 AND MONTH(b.installed_date) = 12 
                            AND YEAR(b.billing_start) = YEAR(b.installed_date) + 1))
                        AND DAY(b.installed_date) BETWEEN 16 AND 31
                    )
                )
                THEN b.amount_to_pay
                ELSE 0
            END
        ) AS new_merchants_billing_amount

    FROM billing b
    JOIN citas c ON b.billing_id = c.citas_id
    WHERE YEAR(b.billing_start) = ? AND MONTH(b.billing_start) = ?
    GROUP BY MONTH(b.billing_start)
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }
    $stmt->bind_param('ii', $year, $month);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $response['summary'][$month]['total_billing_count'] = (float) $row['total_billing_count'];
        $response['summary'][$month]['total_billing_amount'] = (float) $row['total_billing_amount'];
        $response['summary'][$month]['new_merchants_billing_amount'] = (float) $row['new_merchants_billing_amount'];
        $response['summary'][$month]['non_ada_billing_amount'] = (float) $row['non_ada_billing_amount'];
        $response['summary'][$month]['ada_billing_amount'] = (float) $row['ada_billing_amount'];
    }
    $stmt->close();

    // 3. Total Billing Amount Collected (sum of collected amounts by category per month)
    $sql = "
    SELECT 
        MONTH(b.billing_start) AS month,

        SUM(
            CASE 
                WHEN c.mcc_ada = 1 
                    AND c.scheme = 1
                    AND b.status = 'PAID'
                    AND NOT (
                        MONTH(b.billing_start) = MONTH(b.installed_date)
                        AND YEAR(b.billing_start) = YEAR(b.installed_date)
                    )
                THEN b.amount_to_pay 
                ELSE 0 
            END
        ) AS non_ada_collected_amount,

        SUM(
            CASE 
                WHEN c.mcc_ada = 2 
                    AND c.scheme = 1
                    AND b.status = 'PAID'
                    AND NOT (
                        MONTH(b.billing_start) = MONTH(b.installed_date)
                        AND YEAR(b.billing_start) = YEAR(b.installed_date)
                    )
                THEN b.amount_to_pay 
                ELSE 0 
            END
        ) AS ada_collected_amount,

        SUM(
            CASE 
                WHEN c.scheme = 1 
                    AND (c.mcc_ada IN (1, 2))
                    AND b.status = 'PAID'
                THEN b.amount_to_pay 
                ELSE 0 
            END
        ) AS total_collected_amount,

        SUM(
            CASE 
                WHEN (
                    MONTH(b.billing_start) = MONTH(b.installed_date)
                    AND YEAR(b.billing_start) = YEAR(b.installed_date)
                    AND b.status = 'PAID'
                )
                OR (
                    MONTH(b.billing_start) <> 1
                    AND (
                        (MONTH(b.billing_start) = MONTH(b.installed_date) + 1 
                        OR (MONTH(b.billing_start) = 1 AND MONTH(b.installed_date) = 12 
                            AND YEAR(b.billing_start) = YEAR(b.installed_date) + 1))
                        AND DAY(b.installed_date) BETWEEN 16 AND 31
                    )
                    AND b.status = 'PAID'
                )
                THEN b.amount_to_pay
                ELSE 0
            END
        ) AS new_merchants_collected_amount

    FROM billing b
    JOIN citas c ON b.billing_id = c.citas_id
    WHERE YEAR(b.billing_start) = ? AND MONTH(b.billing_start) = ?
    GROUP BY MONTH(b.billing_start)
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }
    $stmt->bind_param('ii', $year, $month);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $response['summary'][$month]['total_collected_amount'] = (float) $row['total_collected_amount'];
        $response['summary'][$month]['new_merchants_collected_amount'] = (float) $row['new_merchants_collected_amount'];
        $response['summary'][$month]['non_ada_collected_amount'] = (float) $row['non_ada_collected_amount'];
        $response['summary'][$month]['ada_collected_amount'] = (float) $row['ada_collected_amount'];
    }
    $stmt->close();

    // 4. Compute Total Accounts Receivable (AR)
    $billing = $response['summary'][$month]['total_billing_amount'] ?? 0;
    $collected = $response['summary'][$month]['total_collected_amount'] ?? 0;
    $response['summary'][$month]['total_ar'] = $billing - $collected;

    // 5. Non-Rented Collection (counts and amounts for Waived Billing, Outright, QR Standee per month)
    $sql = "
    SELECT 
        MONTH(c.installation_date) AS month,

        COUNT(
            CASE 
                WHEN c.scheme = 2 THEN c.citas_id 
            END
        ) AS note1_count,
        SUM(
            CASE 
                WHEN c.payment_status = 'WAIVED' THEN p.amount 
                ELSE 0 
            END
        ) AS note1_amount,

        COUNT(
            CASE 
                WHEN c.scheme = 3 THEN c.citas_id  
            END
        ) AS note2_count,
        SUM(
            CASE 
                WHEN c.scheme = 3 THEN p.amount 
                ELSE 0 
            END
        ) AS note2_amount,

        COUNT(
            CASE 
                WHEN c.scheme = 4 THEN c.citas_id 
            END
        ) AS note3_count,
        SUM(
            CASE 
                WHEN c.scheme = 4 THEN p.amount 
                ELSE 0 
            END
        ) AS note3_amount,

        SUM(
            CASE 
                WHEN c.payment_status = 'WAIVED' OR c.scheme IN (2, 3, 4) 
                THEN p.amount 
                ELSE 0 
            END
        ) AS total_non_rented_collected

    FROM citas c
    LEFT JOIN payment_history p 
        ON p.payment_id = c.citas_id
    WHERE YEAR(c.installation_date) = ? AND MONTH(c.installation_date) = ?
    AND (c.payment_status = 'WAIVED' OR c.scheme IN (2, 3, 4))
    GROUP BY YEAR(c.installation_date), MONTH(c.installation_date)
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }

    $stmt->bind_param('ii', $year, $month);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $note1_count = (int) $row['note1_count'];
        $note1_amount = (float) $row['note1_amount'];
        $note2_count = (int) $row['note2_count'];
        $note2_amount = (float) $row['note2_amount'];
        $note3_count = (int) $row['note3_count'];
        $note3_amount = (float) $row['note3_amount'];
        $total_non_rented_collected = (float) $row['total_non_rented_collected'];

        $sum_of_notes = $note1_count + $note2_count + $note3_count;

        $response['notes'][$month] = [
            'note1_count' => $note1_count,
            'note1_amount' => $note1_amount,
            'note2_count' => $note2_count,
            'note2_amount' => $note2_amount,
            'note3_count' => $note3_count,
            'note3_amount' => $note3_amount,
            'total_non_rented_collected' => $total_non_rented_collected,
            'sum_of_notes' => $sum_of_notes
        ];
    }
    $stmt->close();

    // 6. Billing Merchant List
    $billing_merchant_list = [];
    $sql = "
    SELECT
        b.billing_id,
        c.merchant_tid,
        bus.businessname,
        bus.dbaname,
        b.billing_start,
        b.billing_due,
        b.amount_to_pay,
        b.status,
        b.installed_date
    FROM billing b
    INNER JOIN citas c ON b.billing_id = c.citas_id
    INNER JOIN business bus ON c.citas_id = bus.business_id
    WHERE YEAR(b.billing_start) = ? AND MONTH(b.billing_start) = ?";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }
    $stmt->bind_param('ii', $year, $month);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $billing_merchant_list[] = $row;
    }
    $stmt->close();

    // 7. Collected Merchant List
    $collected_merchant_list = [];
    $sql = "
    SELECT
        b.billing_id,
        c.merchant_tid,
        bus.businessname,
        bus.dbaname,
        b.billing_start,
        b.billing_due,
        b.amount_to_pay,
        b.status,
        b.installed_date
    FROM billing b
    INNER JOIN citas c ON b.billing_id = c.citas_id
    INNER JOIN business bus ON c.citas_id = bus.business_id
    WHERE YEAR(b.billing_start) = ? AND MONTH(b.billing_start) = ? AND b.status = 'PAID'
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }
    $stmt->bind_param('ii', $year, $month);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $collected_merchant_list[] = $row;
    }
    $stmt->close();

    // Now create the Excel file with the filtered data
    $monthData = $response['summary'][$month] ?? [];
    $noteData = $response['notes'][$month] ?? [];

    // Create Excel file
    $spreadsheet = new Spreadsheet();
    $spreadsheet->getProperties()
        ->setCreator('Billing System')
        ->setTitle("Billing Collection Summary - " . date('F', mktime(0, 0, 0, $month, 10)) . " $year");

    // Sheet 1: Month Year Summary
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle(date('F Y', mktime(0, 0, 0, $month, 10, $year)) . " Summary");

    $row = 1;

    // Title
    $sheet->setCellValue("A$row", "Billing Collection Summary - " . date('F Y', mktime(0, 0, 0, $month, 10, $year)));
    $sheet->getStyle("A$row")->applyFromArray([
        'font' => ['bold' => true, 'size' => 14],
    ]);
    $sheet->mergeCells("A$row:B$row");
    $row += 2;

    // Section: Billing - Rented Merchants
    $sheet->setCellValue("A$row", "Billing - Rented Merchants");
    $sheet->getStyle("A$row")->applyFromArray([
        'font' => ['bold' => true],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E9ECEF']],
    ]);
    $sheet->mergeCells("A$row:C$row");
    $row++;

    $sheet->setCellValue("A$row", "Total Bill Count:");
    $sheet->setCellValue("B$row", $monthData['total_billing_count'] ?? 0);
    $row++;

    $sheet->setCellValue("A$row", "Current (Past):");
    $sheet->setCellValue("B$row", $monthData['past_merchants_bill'] ?? 0);
    $row++;

    $sheet->setCellValue("A$row", "New Merchants:");
    $sheet->setCellValue("B$row", $monthData['new_merchant_count_1to15'] ?? 0);
    $row++;

    $sheet->setCellValue("A$row", "Non-ADA:");
    $sheet->setCellValue("B$row", $monthData['non_ada_merchants_bill'] ?? 0);
    $row++;

    $sheet->setCellValue("A$row", "ADA:");
    $sheet->setCellValue("B$row", $monthData['ada_merchants_bill'] ?? 0);
    $row++;

    // Add spacing
    $row++;

    $sheet->setCellValue("A$row", "Billed:");
    $sheet->setCellValue("C$row", $monthData['total_billing_amount'] ?? 0);
    $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode('₱#,##0.00');
    $row++;

    $sheet->setCellValue("A$row", "Collected:");
    $sheet->setCellValue("C$row", $monthData['total_collected_amount'] ?? 0);
    $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode('₱#,##0.00');
    $row++;

    $sheet->setCellValue("A$row", "AR:");
    $sheet->setCellValue("C$row", $monthData['total_ar'] ?? 0);
    $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode('₱#,##0.00');
    $row++;

    // Add spacing
    $row++;

    // Section: Non-Rented Merchants
    $sheet->setCellValue("A$row", "Non-Rented Merchants");
    $sheet->getStyle("A$row")->applyFromArray([
        'font' => ['bold' => true],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E9ECEF']],
    ]);
    $sheet->mergeCells("A$row:C$row");
    $row++;

    $sheet->setCellValue("A$row", "Waived:");
    $sheet->setCellValue("B$row", $noteData['note1_count'] ?? 0);
    $row++;

    $sheet->setCellValue("A$row", "Outright:");
    $sheet->setCellValue("B$row", $noteData['note2_count'] ?? 0);
    $sheet->setCellValue("C$row", $noteData['note2_amount'] ?? 0);
    $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode('₱#,##0.00');
    $row++;

    $sheet->setCellValue("A$row", "QR Standee:");
    $sheet->setCellValue("B$row", $noteData['note3_count'] ?? 0);
    $sheet->setCellValue("C$row", $noteData['note3_amount'] ?? 0);
    $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode('₱#,##0.00');
    $row++;

    $sheet->setCellValue("A$row", "Total Non-Rented Collected:");
    $sheet->setCellValue("C$row", $noteData['total_non_rented_collected'] ?? 0);
    $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode('₱#,##0.00');

    // Apply borders and alignment
    $lastRow = $row;
    $styleArray = [
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        'alignment' => ['vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP]
    ];
    $sheet->getStyle("A1:C{$lastRow}")->applyFromArray($styleArray);

    // Auto-size columns
    $sheet->getColumnDimension('A')->setAutoSize(true);
    $sheet->getColumnDimension('B')->setWidth(25);
    $sheet->getColumnDimension('C')->setWidth(15);

    // Sheet 2: Billing Merchant List
    $billingSheet = $spreadsheet->createSheet();
    $billingSheet->setTitle("Billing Merchant List");
    $row = 1;

    // Title
    $billingSheet->setCellValue("A$row", "Billing Merchant List - " . date('F Y', mktime(0, 0, 0, $month, 10, $year)));
    $billingSheet->getStyle("A$row")->applyFromArray([
        'font' => ['bold' => true, 'size' => 14],
    ]);
    $billingSheet->mergeCells("A$row:I$row");
    $row += 2;

    // Headers
    $headers = [
        'Billing ID',
        'Merchant TID',
        'Business Name',
        'DBA Name',
        'Billing Start',
        'Billing Due',
        'Amount to Pay',
        'Status',
        'Installed Date'
    ];
    $billingSheet->fromArray($headers, null, "A$row");
    $billingSheet->getStyle("A$row:I$row")->applyFromArray([
        'font' => ['bold' => true],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E9ECEF']],
    ]);
    $row++;

    // Data
    foreach ($billing_merchant_list as $merchant) {
        $billingSheet->setCellValue("A$row", $merchant['billing_id']);
        $billingSheet->setCellValue("B$row", $merchant['merchant_tid']);
        $billingSheet->setCellValue("C$row", $merchant['merchant_tid'] . '-' . $merchant['businessname']);
        $billingSheet->setCellValue("D$row", $merchant['dbaname']);
        $billingSheet->setCellValue("E$row", $merchant['billing_start']);
        $billingSheet->setCellValue("F$row", $merchant['billing_due']);
        $billingSheet->setCellValue("G$row", $merchant['amount_to_pay']);
        $billingSheet->setCellValue("H$row", $merchant['status']);
        $billingSheet->setCellValue("I$row", $merchant['installed_date']);
        $billingSheet->getStyle("G$row")->getNumberFormat()->setFormatCode('₱#,##0.00');
        $row++;
    }

    // Apply borders and alignment
    $styleArray = [
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        'alignment' => ['vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP]
    ];
    $billingSheet->getStyle("A1:I" . ($row - 1))->applyFromArray($styleArray);

    // Auto-size columns
    foreach (range('A', 'I') as $col) {
        $billingSheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Sheet 3: Collected Merchant List
    $collectedSheet = $spreadsheet->createSheet();
    $collectedSheet->setTitle("Collected Merchant List");
    $row = 1;

    // Title
    $collectedSheet->setCellValue("A$row", "Collected Merchant List - " . date('F Y', mktime(0, 0, 0, $month, 10, $year)));
    $collectedSheet->getStyle("A$row")->applyFromArray([
        'font' => ['bold' => true, 'size' => 14],
    ]);
    $collectedSheet->mergeCells("A$row:I$row");
    $row += 2;

    // Headers
    $collectedSheet->fromArray($headers, null, "A$row");
    $collectedSheet->getStyle("A$row:I$row")->applyFromArray([
        'font' => ['bold' => true],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E9ECEF']],
    ]);
    $row++;

    // Data
    foreach ($collected_merchant_list as $merchant) {
        $collectedSheet->setCellValue("A$row", $merchant['billing_id']);
        $collectedSheet->setCellValue("B$row", $merchant['merchant_tid']);
        $collectedSheet->setCellValue("C$row", $merchant['merchant_tid'] . '-' . $merchant['businessname']);
        $collectedSheet->setCellValue("D$row", $merchant['dbaname']);
        $collectedSheet->setCellValue("E$row", $merchant['billing_start']);
        $collectedSheet->setCellValue("F$row", $merchant['billing_due']);
        $collectedSheet->setCellValue("G$row", $merchant['amount_to_pay']);
        $collectedSheet->setCellValue("H$row", $merchant['status']);
        $collectedSheet->setCellValue("I$row", $merchant['installed_date']);
        $collectedSheet->getStyle("G$row")->getNumberFormat()->setFormatCode('₱#,##0.00');
        $row++;
    }

    // Apply borders and alignment
    $collectedSheet->getStyle("A1:I" . ($row - 1))->applyFromArray($styleArray);

    // Auto-size columns
    foreach (range('A', 'I') as $col) {
        $collectedSheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Generate sanitized filename
    $monthYear = date('F_Y', mktime(0, 0, 0, $month, 10, $year));
    $excelFilename = "billing_collection_summary_{$monthYear}.xlsx";
    $excelFilename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $excelFilename); // Sanitize filename

    // Create temporary file
    $tempDir = sys_get_temp_dir();
    if (!is_writable($tempDir)) {
        throw new Exception("Temporary directory is not writable: $tempDir");
    }
    $tempFile = tempnam($tempDir, 'billing_excel_');
    if ($tempFile === false) {
        throw new Exception("Failed to create temporary file in $tempDir");
    }

    // Save Excel file
    $writer = new Xlsx($spreadsheet);
    $writer->save($tempFile);

    // Verify file exists and is readable
    if (!file_exists($tempFile) || !is_readable($tempFile)) {
        throw new Exception("Failed to save or read temporary Excel file: $tempFile");
    }

    // Clear output buffer to prevent corruption
    if (ob_get_length()) {
        ob_end_clean();
    }

    // Set headers for download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $excelFilename . '"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    header('Content-Length: ' . filesize($tempFile));
    header('X-Content-Type-Options: nosniff');

    // Output file
    readfile($tempFile);

    // Clean up
    unlink($tempFile);
    $spreadsheet->disconnectWorksheets();
    unset($spreadsheet);

    // Close database connection
    $mysqli->close();
    exit;

} catch (Exception $e) {
    // Clean up temporary file if it exists
    if (isset($tempFile) && file_exists($tempFile)) {
        unlink($tempFile);
    }
    error_log("Failed to create Excel file. Error: " . $e->getMessage());
    header('HTTP/1.1 500 Internal Server Error');
    exit("❌ Failed to create Excel file: " . $e->getMessage());
}
?>