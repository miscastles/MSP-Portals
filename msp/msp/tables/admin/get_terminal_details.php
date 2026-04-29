<?php
require_once __DIR__ . '/../../../../DB/connection.php';

$citasId = $_GET['id'] ?? 0;

$query = "SELECT terminalmodel, termqty, monthly, monthlyterminal, advrentalpayment, other_scheme_amount 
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