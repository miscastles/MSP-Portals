<?php
header('Content-Type: application/json');
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

try {
    // Mapping DB statuses to JS keys
    $statusMap = [
        'ONBOARDED'   => 'onboarded',
        'COMPLETED'   => 'completed',
        'SUBMITTED'  => 'submitted',
        'RETURNED'   => 'returned',
        'APPROVED'   => 'approved',
        'PBI'        => 'pbi',
        'PUI'        => 'pui',
        'ACTIVE'     => 'active',
        'DUE'        => 'due',
        'OVERDUE'    => 'overdue',
        'DECLINED'   => 'declined',
        'PULLOUT'    => 'pullout',
        'PULLEDOUT'  => 'pulledout'
    ];

    // Initialize totals array with 0
    $totals = array_fill_keys(array_values($statusMap), 0);

    // Query to count merchant_status
    $query = "SELECT merchant_status, COUNT(*) as count 
              FROM citas 
              GROUP BY merchant_status";
    $result = $mysqli->query($query);

    while ($row = $result->fetch_assoc()) {
        $status = strtoupper(trim($row['merchant_status']));
        if (isset($statusMap[$status])) {
            $key = $statusMap[$status];
            $totals[$key] = (int)$row['count'];
        }
    }

    echo json_encode([
        "success" => true,
        "data" => [
            "totals" => $totals
        ]
    ], JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
?>
