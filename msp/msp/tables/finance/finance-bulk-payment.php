<?php
ob_start();
header('Content-Type: application/json');

// Enable error reporting for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../../../DB/connection.php';

try {
    if ($mysqli->connect_error) {
        throw new Exception("Database connection failed: " . $mysqli->connect_error);
    }

    $query = "
        SELECT
            business.business_id,
            business.businessname,
            business.dbaname,
            citas.citas_id,
            citas.terminalmodel,
            citas.monthly,
            citas.merchant_tid AS tid,
            citas.merchant_mid,
            citas.monthlyterminal,
            citas.advrentalpayment,
            citas.merchant_status,
            citas.payment_status,
            citas.installation_status,
            IFNULL(billing.months_due, 0) AS months_due,
            billing.payment_proof,
            billing.installed_date,
            billing.billing_start,
            billing.billing_due
        FROM business
        LEFT JOIN citas ON business.business_id = citas.citas_id
        LEFT JOIN billing ON billing.billing_id = citas.citas_id
        WHERE citas.merchant_status IN ('DUE', 'OVERDUE', 'EXPIRED')
        ORDER BY business.dbaname ASC
    ";

    $result = $mysqli->query($query);
    if (!$result) {
        throw new Exception("Database query error: " . $mysqli->error);
    }

    $merchants = [];
    while ($row = $result->fetch_assoc()) {
        $merchants[] = $row;
    }

    ob_end_clean();
    echo json_encode($merchants);
    exit;

} catch (Exception $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
    exit;
}
