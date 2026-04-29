<?php
session_start(); // Always start session first
header('Content-Type: application/json');
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

// Check if session name exists
if (!isset($_SESSION['fullname']) || empty($_SESSION['fullname'])) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "error" => "Access Denied. Please log in again."
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit();
}

try {
    // Define all statuses you want to track
    $statuses = [
        'ONBOARDED', 'RETURNED', 'OVERDUE', 'DUE',
        'PBI', 'PUI', 'PULLOUT', 'PULLEDOUT', 'ACTIVE',
        'SUBMITTED', 'APPROVED', 'COMPLETED', 'DECLINED'
    ];

    // Initialize totals array with 0
    $totals = array_fill_keys(array_map('strtolower', $statuses), 0);

    // Build filter for casemployee based on $_SESSION['name']
    $keywords = explode(' ', $_SESSION['fullname']);
    $casemployeeConditions = [];
    $casemployeeParams = [];

    foreach ($keywords as $word) {
        $casemployeeConditions[] = "citas.casemployee LIKE ?";
        $casemployeeParams[] = '%' . $word . '%';
    }

    $casemployeeSql = implode(' OR ', $casemployeeConditions);

    // SQL query with casemployee filter
    $query = "SELECT merchant_status, COUNT(*) as count 
              FROM citas 
              WHERE ($casemployeeSql)
              GROUP BY merchant_status";

    $stmt = $mysqli->prepare($query);

    // Bind dynamic parameters
    $types = str_repeat('s', count($casemployeeParams));
    $stmt->bind_param($types, ...$casemployeeParams);

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $status = strtoupper($row['merchant_status']); // normalize
        if (in_array($status, $statuses)) {
            $totals[strtolower($status)] = (int)$row['count'];
        }
    }

    echo json_encode([
        "success" => true,
        "data" => [
            "totals" => $totals
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?>
