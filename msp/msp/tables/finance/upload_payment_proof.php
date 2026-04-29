<?php
require_once __DIR__ . '/../../../../DB/connection.php';
header('Content-Type: application/json');

$id = $_POST['id'] ?? 0;

if (!$id || !isset($_FILES['payment_proof'])) {
    echo json_encode(['success' => false]);
    exit;
}

$file = $_FILES['payment_proof'];
$targetDir = "uploads/";
$fileName = time() . "_" . basename($file["name"]);
$targetFile = $targetDir . $fileName;

if (move_uploaded_file($file["tmp_name"], $targetFile)) {

    $stmt = $mysqli->prepare("UPDATE payment_history 
                              SET payment_proof = ? 
                              WHERE payment_id = ?");
    $stmt->bind_param("si", $targetFile, $id);
    $stmt->execute();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
