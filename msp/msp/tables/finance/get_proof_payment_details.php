<?php
require_once __DIR__ . '/../../../../DB/connection.php';

$citasId = $_GET['id'] ?? 0;

$query = "SELECT date_paid, amount, bank_type, reference_no, payment_proof
          FROM payment_history 
          WHERE payment_id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $citasId);
$stmt->execute();
$result = $stmt->get_result();

$rows = [];
while ($row = $result->fetch_assoc()) {
  $rows[] = $row;
}

if (!empty($rows)) {
  echo json_encode($rows);
} else {
  echo json_encode([]);
}
