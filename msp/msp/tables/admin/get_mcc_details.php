<?php
require_once __DIR__ . '/../../../../DB/connection.php';

$citasId = $_GET['id'] ?? 0;

$query = "SELECT mcc_ada, bank_id, merchant_key, swift_loc_id, loc_id_key, mcc_code, mcc_desc, mcc_category, merchant_tid, merchant_mid 
          FROM citas 
          WHERE citas_id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $citasId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode(['error' => 'No data found']);
}