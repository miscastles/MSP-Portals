<?php
header('Content-Type: application/json');
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

$response = [];

try {
    // Get the highest current citas_id
    $query = "SELECT MAX(citas_id) AS last_id FROM citas";
    $result = $mysqli->query($query);

    if ($result && $row = $result->fetch_assoc()) {
        $lastId = (int)$row['last_id'];
        $nextId = $lastId + 1;
        $response['next_id'] = $nextId;
    } else {
        $response['next_id'] = 1; // Start from 1 if no rows exist
    }
} catch (Exception $e) {
    $response['error'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
?>
