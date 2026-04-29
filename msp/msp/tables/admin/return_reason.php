<?php
ob_start();
session_start();
require_once __DIR__ . '/../../../../DB/connection.php';
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/roleaccess/admineaccess.php');

// Set header for JSON response
header('Content-Type: application/json; charset=utf-8');

// Clean anything accidentally output before JSON
if (ob_get_length()) {
    ob_clean();
}

// Validate required fields
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['citas_id']) && !empty($_POST['return_reason'])) {
    $merchantId = (int)$_POST['citas_id'];
    $reason = trim($_POST['return_reason']);
    $note = trim($_POST['return_note'] ?? '');

    $remarks = $note !== '' ? "$reason, $note" : $reason;

    // Check if user is logged in
    if (isset($_SESSION['login_id'])) {
        $loginId = $_SESSION['login_id'];

        // Get user details
        $stmt_user = $mysqli->prepare("SELECT login_id, fullname, role FROM login WHERE login_id = ?");
        $stmt_user->bind_param("i", $loginId);
        $stmt_user->execute();
        $result_user = $stmt_user->get_result();
        $user = $result_user->fetch_assoc();

        if (!$user) {
            echo json_encode(['success' => false, 'message' => 'User not found.']);
            exit;
        }

        $userId = $user['login_id'];
        $userName = $user['fullname'];
        $userRole = $user['role'];
    } else {
        echo json_encode(['success' => false, 'message' => 'User not logged in.']);
        exit;
    }

    // Get the DBA name for this merchantId (citas_id)
    $stmt_dba = $mysqli->prepare("
        SELECT b.dbaname 
        FROM citas c
        JOIN business b ON c.citas_id = b.business_id
        WHERE c.citas_id = ?
    ");
    $stmt_dba->bind_param("i", $merchantId);
    $stmt_dba->execute();
    $result_dba = $stmt_dba->get_result();
    $business = $result_dba->fetch_assoc();
    $stmt_dba->close();

    $dbaName = $business ? $business['dbaname'] : 'Unknown DBA';

    // Update citas status with date_returned_declined
    date_default_timezone_set('Asia/Manila');
    $currentDate = date('Y-m-d H:i:s');

    $stmt = $mysqli->prepare("
        UPDATE citas 
        SET merchant_status = 'RETURNED', remarks = ?, date_returned_declined = ? 
        WHERE citas_id = ?
    ");
    $stmt->bind_param("ssi", $remarks, $currentDate, $merchantId);

    if ($stmt->execute()) {
        // Log the activity
        $activity = "User $userName ($userRole) returned merchant ID: $merchantId - [$dbaName] Reason: $remarks";

        $stmt_log = $mysqli->prepare("
            INSERT INTO activity_history (login_id, name, role, activity, date_time) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);

        if ($stmt_log->execute()) {
            echo json_encode([
                'success' => true, 
                'message' => 'Merchant returned successfully', 
                'dbaname' => $dbaName
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error logging activity.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating merchant status.']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}

$mysqli->close();
exit;
?>
