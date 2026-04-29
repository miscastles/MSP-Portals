<?php
header('Content-Type: application/json');
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');
set_time_limit(0);

// === INCREASE MEMORY TEMPORARILY FOR DEBUGGING (REMOVE IN PRODUCTION) ===
// Remove this line in production after confirming the fix
ini_set('memory_limit', '2G');

// === CONFIGURATION ===
$cacheKey = 'dashboard_data_' . (isset($_GET['year']) ? $_GET['year'] : 'all');
$cacheTTL = 300; // 5 minutes
$MAX_CACHE_SIZE = 5 * 1024 * 1024; // 5 MB max for caching
$ALLOWED_YEAR_RANGE = 5; // Allow current year and past X years

// === CLEAR CORRUPTED CACHE ON FIRST RUN (ONE-TIME) ===
// Uncomment the line below ONCE to clear bad cache, then comment it back
// apcu_clear_cache(); die('APCu cache cleared. Reload the page.');

// === VALIDATE YEAR PARAMETER ===
$year = null;
if (isset($_GET['year'])) {
    if (!is_numeric($_GET['year'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Year must be numeric']);
        exit;
    }
    $year = (int)$_GET['year'];
    $currentYear = (int)date('Y');
    if ($year < $currentYear - $ALLOWED_YEAR_RANGE || $year > $currentYear) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Year must be between " . ($currentYear - $ALLOWED_YEAR_RANGE) . " and $currentYear"]);
        exit;
    }
}

// === CHECK APCu CACHE ===
$cachedData = false;
if (function_exists('apcu_fetch')) {
    $cachedData = apcu_fetch($cacheKey);
    if ($cachedData !== false && is_string($cachedData) && strlen($cachedData) < $MAX_CACHE_SIZE) {
        echo $cachedData;
        exit;
    }
}

try {
    $statuses = ['INCOMPLETE', 'SUBMITTED', 'APPROVED', 'COMPLETED', 'DECLINED', 'RETURNED'];

    // Fetch data
    $monthly = getStoredMonthlyCounts($mysqli, $year);
    $totals = getTotals($mysqli, $statuses, $year);
    $yoyChanges = calculateYearOverYearChanges($mysqli, $statuses, $year);

    // Initialize live_counts
    $liveCounts = array_fill_keys(array_map('strtolower', $statuses), 0);

    $response = [
        'success' => true,
        'data' => [
            'totals' => $totals,
            'monthly' => $monthly,
            'live_counts' => $liveCounts,
            'yoy_changes' => $yoyChanges
        ],
        'timestamp' => date('Y-m-d H:i:s'),
        'year' => $year ?? 'all'
    ];

    // === LOG DATA SIZE FOR DEBUGGING ===
    $arraySize = count($monthly, COUNT_RECURSIVE);
    error_log("[DASHBOARD] Building response: year=" . ($year ?? 'all') . 
              ", monthly_items=$arraySize, totals=" . json_encode($totals));

    // === ENCODE JSON SAFELY ===
    $jsonResponse = json_encode($response, JSON_PARTIAL_OUTPUT_ON_ERROR);
    if ($jsonResponse === false) {
        throw new Exception('JSON encoding failed: ' . json_last_error_msg());
    }

    $responseSize = strlen($jsonResponse);
    error_log("[DASHBOARD] JSON response size: {$responseSize} bytes");

    // === CACHE ONLY IF REASONABLE SIZE ===
    if ($responseSize < $MAX_CACHE_SIZE && function_exists('apcu_store')) {
        $stored = apcu_store($cacheKey, $jsonResponse, $cacheTTL);
        if (!$stored) {
            error_log("[DASHBOARD] Failed to store in APCu cache");
        }
    } elseif ($responseSize >= $MAX_CACHE_SIZE) {
        error_log("[DASHBOARD] Response too large to cache: {$responseSize} bytes");
    }

    echo $jsonResponse;

} catch (Exception $e) {
    http_response_code(500);
    $errorResponse = [
        'success' => false,
        'message' => 'Server Error: ' . $e->getMessage(),
        'error_code' => $e->getCode(),
        'timestamp' => date('Y-m-d H:i:s')
    ];
    error_log("[DASHBOARD ERROR] " . $e->getMessage() . " | Code: " . $e->getCode());
    echo json_encode($errorResponse);
} finally {
    if (isset($mysqli) && $mysqli->ping()) {
        $mysqli->close();
    }
}

// ==================================================================
// FUNCTIONS
// ==================================================================

function getStoredMonthlyCounts($conn, $year = null)
{
    $monthly = [
        'incomplete' => array_fill(0, 12, 0),
        'submitted'  => array_fill(0, 12, 0),
        'approved'   => array_fill(0, 12, 0),
        'completed'  => array_fill(0, 12, 0),
        'declined'   => array_fill(0, 12, 0),
        'returned'   => array_fill(0, 12, 0)
    ];

    if ($year === null) {
        $year = (int)date('Y');
    }

    $sql = "SELECT DISTINCT status, month, count FROM monthly_count WHERE year = ? ORDER BY month";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed (monthly): ' . $conn->error, 1001);
    }

    $stmt->bind_param('i', $year);
    $stmt->execute();
    $result = $stmt->get_result();

    $rowCount = 0;
    while ($row = $result->fetch_assoc()) {
        $rowCount++;
        $status = strtolower($row['status']);
        $monthIndex = (int)$row['month'] - 1;
        if (isset($monthly[$status]) && $monthIndex >= 0 && $monthIndex < 12) {
            $monthly[$status][$monthIndex] = (int)$row['count'];
        }
    }
    $stmt->close();

    error_log("[DASHBOARD] Loaded $rowCount monthly rows for year $year");
    return $monthly;
}

function getTotals($conn, $statuses, $year = null)
{
    $totals = array_fill_keys(array_map('strtolower', $statuses), 0);

    $sql = "SELECT status, SUM(DISTINCT count) as total_count FROM monthly_count";
    $params = [];
    $types = '';

    if ($year !== null) {
        $sql .= " WHERE year = ?";
        $params[] = $year;
        $types .= 'i';
    }

    $sql .= " GROUP BY status";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception('Prepare failed (totals): ' . $conn->error, 1002);
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $status = strtolower($row['status']);
        if (isset($totals[$status])) {
            $totals[$status] = (int)$row['total_count'];
        }
    }

    $stmt->close();
    return $totals;
}

function calculateYearOverYearChanges($conn, $statuses, $year = null)
{
    $changes = array_fill_keys(array_map('strtolower', $statuses), 0);
    
    if ($year === null) {
        return $changes;
    }

    $previousYear = $year - 1;
    $currentTotals = getTotals($conn, $statuses, $year);
    $previousTotals = getTotals($conn, $statuses, $previousYear);

    foreach ($statuses as $status) {
        $status = strtolower($status);
        $current = $currentTotals[$status] ?? 0;
        $previous = $previousTotals[$status] ?? 0;
        
        if ($previous > 0) {
            $changes[$status] = round((($current - $previous) / $previous) * 100, 2);
        } elseif ($current > 0) {
            $changes[$status] = 100.00;
        } else {
            $changes[$status] = 0.00;
        }
    }

    return $changes;
}
?>