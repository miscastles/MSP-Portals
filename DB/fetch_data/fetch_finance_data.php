<?php
header('Content-Type: application/json');

include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

try {
    // Fetch totals
    $totals = [
        'submitted' => getCount($mysqli, 'citas'), // Total submitted
        'approved' => getCount($mysqli, 'citas', "merchant_status = ?", ['APPROVED']),
        'pending' => getCount($mysqli, 'citas', "merchant_status = ?", ['ON PROCESS']),
        'declined' => getCount($mysqli, 'citas', "merchant_status = ?", ['REJECTED'])
    ];

    // Fetch monthly data
    $monthly = [
        'submitted' => getMonthlyData($mysqli, 'citas', '1=1', []),
        'approved' => getMonthlyData($mysqli, 'citas', "c.merchant_status = ?", ['APPROVED']),
        'pending' => getMonthlyData($mysqli, 'citas', "c.merchant_status = ?", ['ON PROCESS']),
        'declined' => getMonthlyData($mysqli, 'citas', "c.merchant_status = ?", ['REJECTED'])
    ];

    echo json_encode([
        'success' => true,
        'data' => [
            'totals' => $totals,
            'monthly' => $monthly
        ],
        'timestamp' => date('Y-m-d H:i:s')
    ]);

} catch(Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} finally {
    $mysqli->close();
}

function getCount($conn, $table, $where = '1=1', $params = []) {
    $sql = "SELECT COUNT(*) as count FROM $table WHERE $where";
    $stmt = $conn->prepare($sql);

    if ($where !== '1=1') {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    return (int)$row['count'];
}

function getMonthlyData($conn, $table, $where = '1=1', $params = []) {
    $data = array_fill(0, 12, 0);

    $sql = "SELECT 
                MONTH(b.billing_date) AS month, 
                COUNT(*) AS count 
            FROM 
                billing b
            JOIN 
                $table c ON b.billing_id = c.citas_id
            WHERE 
                YEAR(b.billing_date) = YEAR(CURRENT_DATE) 
                AND $where
            GROUP BY 
                MONTH(b.billing_date)";

    $stmt = $conn->prepare($sql);

    if ($where !== '1=1') {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $data[$row['month'] - 1] = (int)$row['count'];
    }

    $stmt->close();
    return $data;
}
?>