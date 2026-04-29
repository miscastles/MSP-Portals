<?php
require_once __DIR__ . '/../connection.php';

header('Content-Type: application/json');

$filterMonth = isset($_GET['month']) ? (int) $_GET['month'] : (int) date('m');
$filterYear = isset($_GET['year']) ? (int) $_GET['year'] : (int) date('Y');

$data = [
    'totalReceivables' => 0,
    'currentAmount' => 0,
    'overdue15_30DaysAmount' => 0,
    'overdue31_60DaysAmount' => 0,
    'overdue61_90DaysAmount' => 0,
    'overdueAbove90DaysAmount' => 0,
    'totalSales' => 0,
    'totalSales1' => 0,
    'totalReceipts' => 0,
    'totalReceipts1' => 0,
    'totalExpenses' => 0,
    'barChartData' => [
        'sales' => [],
        'receipts' => [],
        'expenses' => []
    ]
];

function getSingleValue($mysqli, $sql, $params = [], $types = '')
{
    $stmt = $mysqli->prepare($sql);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $value = 0;
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $value = $row[array_key_first($row)] ? (float) $row[array_key_first($row)] : 0;
    }
    $stmt->close();
    return $value;
}

try {
    // CURRENT RECEIVABLES - filtered by month/year
    $data['currentAmount'] = getSingleValue(
        $mysqli,
        "SELECT SUM(b.amount_to_pay) AS current_amount 
        FROM citas c
        JOIN billing b ON c.citas_id = b.billing_id
        WHERE b.status != ? AND c.merchant_status = ?
        AND MONTH(b.billing_start) = ? AND YEAR(b.billing_start) = ?",
        ['PAID', 'DUE', $filterMonth, $filterYear],
        'ssii'
    );

    // OVERDUE (no month/year filtering)
    $data['overdue15_30DaysAmount'] = getSingleValue(
        $mysqli,
        "SELECT SUM(b.amount_to_pay) AS amount 
        FROM citas c
        JOIN billing b ON c.citas_id = b.billing_id
        WHERE b.status != ? AND c.merchant_status = ?
        AND DATEDIFF(CURRENT_DATE, b.billing_due) BETWEEN ? AND ?",
        ['PAID', 'OVERDUE', 15, 30],
        'ssii'
    );

    $data['overdue31_60DaysAmount'] = getSingleValue(
        $mysqli,
        "SELECT SUM(b.amount_to_pay) AS amount 
        FROM citas c
        JOIN billing b ON c.citas_id = b.billing_id
        WHERE b.status != ? AND c.merchant_status = ?
        AND DATEDIFF(CURRENT_DATE, b.billing_due) BETWEEN ? AND ?",
        ['PAID', 'OVERDUE', 31, 60],
        'ssii'
    );

    $data['overdue61_90DaysAmount'] = getSingleValue(
        $mysqli,
        "SELECT SUM(b.amount_to_pay) AS amount 
        FROM citas c
        JOIN billing b ON c.citas_id = b.billing_id
        WHERE b.status != ? AND c.merchant_status = ?
        AND DATEDIFF(CURRENT_DATE, b.billing_due) BETWEEN ? AND ?",
        ['PAID', 'OVERDUE', 61, 90],
        'ssii'
    );

    $data['overdueAbove90DaysAmount'] = getSingleValue(
        $mysqli,
        "SELECT SUM(b.amount_to_pay) AS amount 
        FROM citas c
        JOIN billing b ON c.citas_id = b.billing_id
        WHERE b.status != ? AND c.merchant_status = ?
        AND DATEDIFF(CURRENT_DATE, b.billing_due) > ?",
        ['PAID', 'OVERDUE', 90],
        'ssi'
    );

    // TOTAL RECEIVABLES = current + overdue
    $data['totalReceivables'] = $data['currentAmount']
        + $data['overdue15_30DaysAmount']
        + $data['overdue31_60DaysAmount']
        + $data['overdue61_90DaysAmount']
        + $data['overdueAbove90DaysAmount'];

    // BAR CHART DATA - filtered by year (all months)
    $currentYear = $filterYear;
    for ($i = 1; $i <= 12; $i++) {
        // Sales per month (whole year)
        $sales = getSingleValue(
            $mysqli,
            "SELECT SUM(b.amount_to_pay) 
            FROM billing b
            WHERE MONTH(b.billing_start) = ? 
            AND YEAR(b.billing_start) = ?",
            [$i, $currentYear],
            'ii'
        );

        // Receipts per month
        $receipts = getSingleValue(
            $mysqli,
            "SELECT SUM(b.amount_to_pay) 
            FROM billing b
            WHERE b.status = 'PAID'
            AND MONTH(b.billing_start) = ? 
            AND YEAR(b.billing_start) = ?",
            [$i, $currentYear],
            'ii'
        );

        $data['barChartData']['sales'][] = $sales;
        $data['barChartData']['receipts'][] = $receipts;
    }

    // This month only (for boxes)
    $data['totalSales1'] = getSingleValue(
        $mysqli,
        "SELECT SUM(b.amount_to_pay) 
        FROM billing b
        WHERE MONTH(b.billing_start) = ? 
        AND YEAR(b.billing_start) = ?",
        [$filterMonth, $filterYear],
        'ii'
    );

    $data['totalReceipts1'] = getSingleValue(
        $mysqli,
        "SELECT SUM(b.amount_to_pay) 
            FROM billing b
            WHERE b.status = 'PAID'
            AND MONTH(b.billing_start) = ? 
            AND YEAR(b.billing_start) = ?",
        [$filterMonth, $filterYear],
        'ii'
    );

    // Totals
    $data['totalSales'] = array_sum($data['barChartData']['sales']);
    $data['totalReceipts'] = array_sum($data['barChartData']['receipts']);

    // Add receipts to sales
    $data['totalSales'] += $data['totalReceipts'];
    //$data['totalSales1'] += $data['totalReceipts1'];

} catch (Exception $e) {
    http_response_code(500);
    $data['error'] = 'Database error: ' . $e->getMessage();
}

$mysqli->close();
echo json_encode($data);
?>