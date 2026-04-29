<?php
// get_billing_collection_summary.php
// Include database connection and access check
require_once __DIR__ . '/../connection.php';

// Use global $mysqli for MySQLi connection
global $mysqli;

header('Content-Type: application/json');

// Get the year from the GET request, default to current year if not provided
$year = isset($_GET['year']) ? (int) $_GET['year'] : date('Y');

// Initialize response array
$response = [
    'year' => $year, // Add this line to include the year in response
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
        'monthly_ar' => 0.0,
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

    $last_nonzero_past = 0;          // NEW – will hold the desired value
    $last_nonzero_month = 0;         // optional – for debugging

    while ($row = $result->fetch_assoc()) {
        $month = (int) $row['month_num'];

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

        $response['summary'][$month]['installed_merchants'] =
            $past + $response['summary'][$month]['new_merchants'];

        // ---- NEW LOGIC ----
        // Keep the past_merchants of the *latest* month where it is > 0
        if ($past > 0) {
            $last_nonzero_past = $past;
            $last_nonzero_month = $month;
        }
    }
    $stmt->close();



    // Modified SQL to get data for all years
    $sql = "
    SELECT 
        YEAR(c.installation_date) AS year_num,

        -- Total installed merchants for the year
        COUNT(DISTINCT CASE 
            WHEN c.installation_status = 'INSTALLED'
            THEN c.citas_id
        END) AS total_new_merchants_per_year,

        -- Total Non-ADA merchants (mcc_ada = 1)
        COUNT(DISTINCT CASE 
            WHEN c.installation_status = 'INSTALLED'
                AND c.scheme = 1 
                AND c.mcc_ada = 1
            THEN c.citas_id
        END) AS total_non_ada_per_year,

        -- Total ADA merchants (mcc_ada = 2)
        COUNT(DISTINCT CASE 
            WHEN c.installation_status = 'INSTALLED'
                AND c.scheme = 1 
                AND c.mcc_ada = 2
            THEN c.citas_id
        END) AS total_ada_per_year

    FROM citas c
    WHERE c.installation_date IS NOT NULL
    GROUP BY YEAR(c.installation_date)
    ORDER BY YEAR(c.installation_date)
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    $total_installed_merchants_per_year = 0;

    while ($row = $result->fetch_assoc()) {
        $year_num = $row['year_num'];
        $current_year_new_merchants = (int) $row['total_new_merchants_per_year'];

        // Add to the cumulative total
        $total_installed_merchants_per_year += $current_year_new_merchants;

        // Store individual year data
        $response['summary'][$year_num]['total_new_merchants_per_year'] = $current_year_new_merchants;
        $response['summary'][$year_num]['total_non_ada_per_year'] = (int) $row['total_non_ada_per_year'];
        $response['summary'][$year_num]['total_ada_per_year'] = (int) $row['total_ada_per_year'];

        // Also store cumulative total for each year
        $response['summary'][$year_num]['total_installed_merchants_per_year'] = $total_installed_merchants_per_year;

        // ---- Store the result at the top level ----
        $response['summary'][$year_num]['total_past_merchants_per_year'] = $last_nonzero_past;
    }

    $stmt->close();

    // 2. Total Amount of Billing (sum of billing amounts by category per month)
    $sql = "
    SELECT 
        MONTH(b.billing_start) AS month,

    -- Billing amount for non-ADA (exclude if installed_date and billing_start are same month/year)
    SUM(
        CASE 
            WHEN c.mcc_ada = 1 
                AND c.scheme = 1
                AND NOT (
                    MONTH(b.billing_start) = MONTH(b.installed_date)
                    AND YEAR(b.billing_start) = YEAR(b.installed_date)
                )
                AND (
                    -- Always include if billing_start month is January
                    MONTH(b.billing_start) = 1
                    OR 
                    -- For other months, exclude where installed_date is in previous month and day is 16-31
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

    -- Billing amount for ADA (exclude if installed_date and billing_start are same month/year)
    SUM(
        CASE 
            WHEN c.mcc_ada = 2 
                AND c.scheme = 1
                AND NOT (
                    MONTH(b.billing_start) = MONTH(b.installed_date)
                    AND YEAR(b.billing_start) = YEAR(b.installed_date)
                )
                AND (
                    -- Always include if billing_start month is January
                    MONTH(b.billing_start) = 1
                    OR 
                    -- For other months, exclude where installed_date is in previous month and day is 16-31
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

        -- Total billing amount = sum of non-ADA + ADA
        SUM(
            CASE 
                WHEN c.scheme = 1 
                    AND (c.mcc_ada IN (1, 2))
                THEN b.amount_to_pay 
                ELSE 0 
            END
        ) AS total_billing_amount,

        -- Total billing count 

        COUNT( 
            CASE 
                WHEN c.scheme = 1 
                    AND c.mcc_ada IN (1, 2) 
                THEN b.billing_id 
            END 
        ) AS total_billing_count,

        -- Billing amount where billing_start and installed_date are in the same month/year (new merchants)
        SUM(
            CASE 
                WHEN (
                    -- Same month and year
                    MONTH(b.billing_start) = MONTH(b.installed_date)
                    AND YEAR(b.billing_start) = YEAR(b.installed_date)
                )
                OR (
                    -- Installed in previous month and day 16-31,
                    -- but NOT when billing_start is January
                    MONTH(b.billing_start) <> 1
                    AND (
                        -- Normal case: installed in previous month of same year
                        (
                            MONTH(b.billing_start) = MONTH(b.installed_date) + 1
                            AND YEAR(b.billing_start) = YEAR(b.installed_date)
                        )
                        OR 
                        -- Edge case: installed in December, billing in January of next year
                        (
                            MONTH(b.billing_start) = 1 
                            AND MONTH(b.installed_date) = 12 
                            AND YEAR(b.billing_start) = YEAR(b.installed_date) + 1
                        )
                    )
                    AND DAY(b.installed_date) BETWEEN 16 AND 31
                )
                THEN b.amount_to_pay
                ELSE 0
            END
        ) AS new_merchants_billing_amount

    FROM billing b
    JOIN citas c ON b.billing_id = c.citas_id
    WHERE YEAR(b.billing_start) = ?
    GROUP BY MONTH(b.billing_start)
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }
    $stmt->bind_param('i', $year);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $month = (int) $row['month'];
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

        -- Collected amount for non-ADA (exclude if installed_date and billing_start are same month/year)
        SUM(
            CASE 
                WHEN c.mcc_ada = 1 
                    AND c.scheme = 1
                    AND b.status = 'PAID'
                    AND NOT (
                        MONTH(b.billing_start) = MONTH(b.installed_date)
                        AND YEAR(b.billing_start) = YEAR(b.installed_date)
                    )
                    AND (
                        -- Always include if billing_start month is January
                        MONTH(b.billing_start) = 1
                        OR 
                        -- For other months, exclude where installed_date is in previous month and day is 16-31
                        NOT (
                            MONTH(b.installed_date) = MONTH(DATE_SUB(b.billing_start, INTERVAL 1 MONTH))
                            AND YEAR(b.installed_date) = YEAR(DATE_SUB(b.billing_start, INTERVAL 1 MONTH))
                            AND DAY(b.installed_date) BETWEEN 16 AND 31
                        )
                    )
                THEN b.amount_to_pay 
                ELSE 0 
            END
        ) AS non_ada_collected_amount,

        -- Billing amount for ADA (exclude if installed_date and billing_start are same month/year)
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

        -- Total billing amount = sum of non-ADA + ADA
        SUM(
            CASE 
                WHEN c.scheme = 1 
                    AND (c.mcc_ada IN (1, 2))
                    AND b.status = 'PAID'
                THEN b.amount_to_pay 
                ELSE 0 
            END
        ) AS total_collected_amount,

        -- Collected amount where billing_start and installed_date are in the same month/year (new merchants)
        SUM(
            CASE 
                WHEN (
                    -- Same month and year
                    MONTH(b.billing_start) = MONTH(b.installed_date)
                    AND YEAR(b.billing_start) = YEAR(b.installed_date)
                    AND b.status = 'PAID'
                )
                OR (
                    -- Installed in previous month and day 16-31,
                    -- but NOT when billing_start is January
                    MONTH(b.billing_start) <> 1
                    AND (
                        -- Normal case: installed in previous month of same year
                        (
                            MONTH(b.billing_start) = MONTH(b.installed_date) + 1
                            AND YEAR(b.billing_start) = YEAR(b.installed_date)
                        )
                        OR 
                        -- Edge case: installed in December, billing in January of next year
                        (
                            MONTH(b.billing_start) = 1 
                            AND MONTH(b.installed_date) = 12 
                            AND YEAR(b.billing_start) = YEAR(b.installed_date) + 1
                        )
                    )
                    AND DAY(b.installed_date) BETWEEN 16 AND 31
                    AND b.status = 'PAID'
                )
                THEN b.amount_to_pay
                ELSE 0
            END
        ) AS new_merchants_collected_amount

    FROM billing b
    JOIN citas c ON b.billing_id = c.citas_id
    WHERE YEAR(b.billing_start) = ?
    GROUP BY MONTH(b.billing_start)
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }
    $stmt->bind_param('i', $year);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $month = (int) $row['month'];
        $response['summary'][$month]['total_collected_amount'] = (float) $row['total_collected_amount'];
        $response['summary'][$month]['new_merchants_collected_amount'] = (float) $row['new_merchants_collected_amount'];
        $response['summary'][$month]['non_ada_collected_amount'] = (float) $row['non_ada_collected_amount'];
        $response['summary'][$month]['ada_collected_amount'] = (float) $row['ada_collected_amount'];
    }
    $stmt->close();

    // 4. Compute Monthly AR + Cumulative Total AR (running balance of receivables)
    $cumulative_ar = 0.0;

    foreach ($response['summary'] as $month => &$data) {
        // Use 0.0 if key is missing
        $billing = $data['total_billing_amount'] ?? 0.0;
        $collected = $data['total_collected_amount'] ?? 0.0;

        // Monthly difference
        $monthly_ar = $billing - $collected;

        // Store monthly AR
        $data['monthly_ar'] = $monthly_ar;

        // Add to running total (can become negative if over-collected)
        $cumulative_ar += $monthly_ar;

        // Store cumulative total AR up to this month
        $data['total_ar'] = $cumulative_ar;
    }

    unset($data);

    // 5. Non-Rented Collection (counts and amounts for Waived Billing, Outright, QR Standee per month)
    $sql = "
    SELECT 
        MONTH(c.installation_date) AS month,
        YEAR(c.installation_date) AS year,

        -- WAIVED BILLING (Note 1)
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

        -- OUTRIGHT (Note 2 - Scheme 3)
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

        -- QR STANDEE (Note 3 - Scheme 4)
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

        -- Total non-rented collected = sum of all three note amounts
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
    WHERE YEAR(c.installation_date) = ?
    AND (c.payment_status = 'WAIVED' OR c.scheme IN (2, 3, 4))
    GROUP BY YEAR(c.installation_date), MONTH(c.installation_date)
    ORDER BY YEAR(c.installation_date), MONTH(c.installation_date)
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }

    $stmt->bind_param('i', $year);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $month = (int) $row['month'];

        $note1_count = (int) $row['note1_count'];
        $note1_amount = (float) $row['note1_amount'];
        $note2_count = (int) $row['note2_count'];
        $note2_amount = (float) $row['note2_amount'];
        $note3_count = (int) $row['note3_count'];
        $note3_amount = (float) $row['note3_amount'];
        $total_non_rented_collected = (float) $row['total_non_rented_collected'];

        // Compute sum of notes (note1_count + note2_count + note3_amount)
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


    // 6. Total Merchants for Non-Rented Collection Types (across the year)
    $sql = "
        SELECT 
            CASE 
                WHEN c.payment_status = 'WAIVED' THEN 1
                WHEN c.scheme = 3 THEN 2  
                WHEN c.scheme = 4 THEN 3
            END AS note_type,
            COUNT(DISTINCT c.citas_id) AS merchant_count
        FROM citas c
        LEFT JOIN payment_history p ON p.payment_id = c.citas_id
        WHERE YEAR(p.date_paid) = ?
            AND (c.payment_status = 'WAIVED' OR c.scheme IN (3, 4))
        GROUP BY note_type
    ";

    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $mysqli->error);
    }
    $stmt->bind_param('i', $year);
    $stmt->execute();
    $result = $stmt->get_result();

    // Reset note_merchants counts
    $response['note_merchants'] = [1 => 0, 2 => 0, 3 => 0];

    while ($row = $result->fetch_assoc()) {
        $note_type = (int) $row['note_type'];
        if ($note_type >= 1 && $note_type <= 3) {
            $response['note_merchants'][$note_type] = (int) $row['merchant_count'];
        }
    }
    $stmt->close();

    // Output JSON response
    echo json_encode($response);

} catch (Exception $e) {
    // Handle errors
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}

// Close the MySQLi connection
$mysqli->close();
?>