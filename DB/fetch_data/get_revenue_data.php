<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

// Check connection
if ($mysqli->connect_error) {
    die(json_encode([
        'error' => 'Connection failed: ' . $mysqli->connect_error,
        'total_revenue' => 0,
        'revenue_trend' => 0,
        'three_months_revenue' => 0,
        'three_months_trend' => 0,
        'twelve_months_revenue' => 0,
        'twentyfour_months_revenue' => 0,
        'monthly_revenue' => [],
        'chart_data' => ['labels' => [], 'data' => []]
    ]));
}

// Set charset
$mysqli->set_charset("utf8mb4");

// Initialize response array
$response = [
    'total_revenue' => 0,
    'revenue_trend' => 0,
    'three_months_revenue' => 0,
    'three_months_trend' => 0,
    'twelve_months_revenue' => 0,
    'twentyfour_months_revenue' => 0,
    'monthly_revenue' => [],
    'chart_data' => ['labels' => [], 'data' => []],
    'debug' => []
];

try {
    // Verify tables exist
    $tables = $mysqli->query("SHOW TABLES LIKE 'billing'");
    if ($tables->num_rows == 0) {
        throw new Exception("Billing table doesn't exist");
    }
    
    $tables = $mysqli->query("SHOW TABLES LIKE 'citas'");
    if ($tables->num_rows == 0) {
        throw new Exception("Citas table doesn't exist");
    }

    // Get first and last day of current month
    $selectedMonth = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
    $selectedYear = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

    $firstDayOfMonth = date('Y-m-01', strtotime("$selectedYear-$selectedMonth-01"));
    $lastDayOfMonth = date('Y-m-t', strtotime("$selectedYear-$selectedMonth-01"));

    $response['debug']['filter_month'] = $selectedMonth;
    $response['debug']['filter_year'] = $selectedYear;


    // 1. Get 3 months revenue (where installed_date is in current month)
    $query = "SELECT SUM(c.advrentalpayment) as three_months_revenue
          FROM citas c
          JOIN billing b ON b.billing_id = c.citas_id
          WHERE c.merchant_status = 'ACTIVE'
          AND b.installed_date BETWEEN ? AND ?
          AND c.monthly <= 3";

    if ($stmt = $mysqli->prepare($query)) {
        $stmt->bind_param("ss", $firstDayOfMonth, $lastDayOfMonth);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $response['three_months_revenue'] = (float)($row['three_months_revenue'] ?? 0);
        $stmt->close();
    } else {
        throw new Exception("3 months revenue query failed: " . $mysqli->error);
    }

    // 2. Get 12 months revenue (where installed_date is in current month)
    $query = "SELECT SUM(c.advrentalpayment) as twelve_months_revenue
          FROM citas c
          JOIN billing b ON b.billing_id = c.citas_id
          WHERE c.merchant_status = 'ACTIVE'
          AND b.installed_date BETWEEN ? AND ?
          AND c.monthly <= 12";
    
    if ($stmt = $mysqli->prepare($query)) {
        $stmt->bind_param("ss", $firstDayOfMonth, $lastDayOfMonth);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $response['twelve_months_revenue'] = (float)($row['twelve_months_revenue'] ?? 0);
        $stmt->close();
    } else {
        throw new Exception("12 months revenue query failed: " . $mysqli->error);
    }

    // 3. Get 24 months revenue (where installed_date is in current month)
    $query = "SELECT SUM(c.advrentalpayment) as twentyfour_months_revenue
          FROM citas c
          JOIN billing b ON b.billing_id = c.citas_id
          WHERE c.merchant_status = 'ACTIVE'
          AND b.installed_date BETWEEN ? AND ?
          AND c.monthly <= 24";
    
    if ($stmt = $mysqli->prepare($query)) {
        $stmt->bind_param("ss", $firstDayOfMonth, $lastDayOfMonth);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $response['twentyfour_months_revenue'] = (float)($row['twentyfour_months_revenue'] ?? 0);
        $stmt->close();
    } else {
        throw new Exception("24 months revenue query failed: " . $mysqli->error);
    }

    // Calculate total revenue as sum of 3, 12, and 24 months revenue
    $response['total_revenue'] = $response['three_months_revenue'] + 
                                 $response['twelve_months_revenue'] + 
                                 $response['twentyfour_months_revenue'];

    // 4. Get monthly revenue breakdown (last 12 months)
    $query = "SELECT 
                DATE_FORMAT(b.installed_date, '%Y-%m') as month,
                SUM(b.amount) as amount
              FROM billing b
              JOIN citas c ON b.billing_id = c.citas_id
              WHERE c.merchant_status = 'ACTIVE'
              AND b.installed_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
              GROUP BY DATE_FORMAT(b.installed_date, '%Y-%m')
              ORDER BY month DESC";
    
    if ($stmt = $mysqli->prepare($query)) {
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $response['monthly_revenue'][] = [
                'month' => $row['month'],
                'amount' => (float)$row['amount']
            ];
        }
        $stmt->close();
    } else {
        throw new Exception("Monthly revenue query failed: " . $mysqli->error);
    }

    // Calculate trend (compare current month with previous month)
    if (count($response['monthly_revenue']) >= 2) {
        $currentMonth = $response['monthly_revenue'][0]['amount'];
        $previousMonth = $response['monthly_revenue'][1]['amount'];
        if ($previousMonth > 0) {
            $response['revenue_trend'] = (($currentMonth - $previousMonth) / $previousMonth) * 100;
        }
    }
    
    // Calculate 3 months trend (compare current 3 months with previous 3 months)
    if (count($response['monthly_revenue']) >= 6) {
        $current3Months = array_sum(array_column(array_slice($response['monthly_revenue'], 0, 3), 'amount'));
        $previous3Months = array_sum(array_column(array_slice($response['monthly_revenue'], 3, 3), 'amount'));
        if ($previous3Months > 0) {
            $response['three_months_trend'] = (($current3Months - $previous3Months) / $previous3Months) * 100;
        }
    }

    // Prepare chart data (last 12 months)
    $chartData = array_slice($response['monthly_revenue'], 0, 12);
    $chartData = array_reverse($chartData); // Oldest first for chart
    
    foreach ($chartData as $month) {
        $response['chart_data']['labels'][] = date('M Y', strtotime($month['month'] . '-01'));
        $response['chart_data']['data'][] = $month['amount'];
    }

    // Close connection
    $mysqli->close();

    // Return JSON response
    echo json_encode($response);

} catch(Exception $e) {
    // Add error to response
    $response['error'] = $e->getMessage();
    
    // Log error
    error_log("Error in get_revenue_data.php: " . $e->getMessage());
    
    // Return error response
    echo json_encode($response);
}