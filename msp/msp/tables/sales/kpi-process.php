<?php
require_once __DIR__ . '/../../../../DB/connection.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'data' => []];

try {
    $month = isset($_GET['month']) ? intval($_GET['month']) : intval(date('n'));
    $year  = isset($_GET['year']) ? intval($_GET['year']) : intval(date('Y'));
    $mso   = isset($_GET['select-mso']) ? trim($_GET['select-mso']) : ''; // string MSO name

    // Base WHERE clause
    $whereClause = "WHERE usertype = 'MSO' AND isActive = 1";
    $params = [];
    $types = "";

    // Optional filter if specific employee selected
    if (!empty($mso) && $mso !== '-- Select --') {
        $whereClause .= " AND fullname = ?";
        $params[] = $mso;
        $types .= "s";
    }

    $sql = "
    SELECT 
        fullname AS employee,

        funcGetCount('Search','KPI-Month-Year',
            CONCAT('INCOMPLETE|', fullname, '|', $month, '|', $year)
        ) AS incomplete,

        funcGetCount('Search','KPI-Month-Year',
            CONCAT('COMPLETED|', fullname, '|', $month, '|', $year)
        ) AS completed,

        funcGetCount('Search','KPI-Month-Year',
            CONCAT('APPROVED|', fullname, '|', $month, '|', $year)
        ) AS approved,

        funcGetCount('Search','KPI-Month-Year',
            CONCAT('ACTIVE-INSTALLED|', fullname, '|', $month, '|', $year)
        ) AS active,

        funcGetCount('Search','KPI-Month-Year',
            CONCAT('DECLINED|', fullname, '|', $month, '|', $year)
        ) AS declined,

        funcGetCount('Search','KPI-Month-Year',
            CONCAT('ONBOARDED|', fullname, '|', $month, '|', $year)
        ) AS onboarded

    FROM login
    $whereClause
    GROUP BY fullname
    ORDER BY fullname
    ";

    $kpiStmt = $mysqli->prepare($sql);

    if (!empty($params)) {
        $kpiStmt->bind_param($types, ...$params);
    }

    $kpiStmt->execute();
    $result = $kpiStmt->get_result();

    $kpiData = [];

    while ($row = $result->fetch_assoc()) {
        $kpiData[] = [
            'employee' => $row['employee'],
            'counts' => [
                'incomplete' => $row['incomplete'],
                'completed'  => $row['completed'],
                'approved'   => $row['approved'],
                'active'     => $row['active'],
                'declined'   => $row['declined'],
                'onboarded'   => $row['onboarded']
            ],
            'month' => $month,
            'year'  => $year,
            'last_updated' => date('Y-m-d H:i:s')
        ];
    }
    $kpiStmt->close();

    $response = [
        'success' => true,
        'data' => $kpiData,
        'month' => $month,
        'year' => $year,
        'timestamp' => date('Y-m-d H:i:s')
    ];
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
} finally {
    if (isset($mysqli)) {
        $mysqli->close();
    }
}

echo json_encode($response);
