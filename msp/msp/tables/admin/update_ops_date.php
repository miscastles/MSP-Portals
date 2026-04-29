<?php
require_once __DIR__ . '/../../../../DB/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $citas_id = $_POST['citas_id'] ?? '';
    $date_ops = $_POST['date_ops'] ?? '';
    
    if (empty($citas_id)) {
        echo json_encode(['success' => false, 'message' => 'Missing merchant ID']);
        exit;
    }
    
    // Validate date format
    if (!empty($date_ops) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_ops)) {
        echo json_encode(['success' => false, 'message' => 'Invalid date format']);
        exit;
    }
    
    try {
        // Update the date_ops field
        $stmt = $mysqli->prepare("UPDATE citas SET date_ops = ? WHERE citas_id = ?");
        $stmt->bind_param("si", $date_ops, $citas_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database update failed']);
        }
        
        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}