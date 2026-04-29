<?php
require_once __DIR__ . '/../../../../DB/connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_POST['citas_id']) || !isset($_POST['remarks'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$citas_id = $mysqli->real_escape_string($_POST['citas_id']);
$remarks = $mysqli->real_escape_string($_POST['remarks']);

session_start();
$userId   = $_SESSION['login_id'] ?? 0;
$userName = $_SESSION['fullname'] ?? 'Unknown';
$userRole = $_SESSION['role'] ?? 'Unknown';
$currentDate = date('Y-m-d H:i:s');

// Update remarks in citas table
$query = "UPDATE citas SET remarks = ? WHERE citas_id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param('si', $remarks, $citas_id);

if ($stmt->execute()) {

    // Get the DBA name for this merchant (optional for logs)
    $stmt_dba = $mysqli->prepare("
        SELECT b.dbaname 
        FROM citas c
        JOIN business b ON c.citas_id = b.business_id
        WHERE c.citas_id = ?
    ");
    $stmt_dba->bind_param("i", $citas_id);
    $stmt_dba->execute();
    $result_dba = $stmt_dba->get_result();
    $business = $result_dba->fetch_assoc();
    $stmt_dba->close();

    $dbaName = $business ? $business['dbaname'] : 'Unknown DBA';

    // Activity message
    $activity = "User $userName ($userRole) updated remarks for ID: $citas_id, [$dbaName] - Reason: $remarks";

    // Log into activity_history
    $stmt_log = $mysqli->prepare("
        INSERT INTO activity_history (login_id, name, role, activity, date_time)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);

    if ($stmt_log->execute()) {
        echo json_encode(['success' => true, 'message' => 'Remarks updated and activity logged successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Remarks updated but failed to log activity.']);
    }

    $stmt_log->close();

} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}

$stmt->close();
$mysqli->close();
?>
