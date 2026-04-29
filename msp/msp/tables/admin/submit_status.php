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

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['merchant_id'])) {
    $merchantId = (int)$_GET['merchant_id'];

    // Check if user is logged in
    if (isset($_SESSION['login_id'])) {
        $loginId = $_SESSION['login_id'];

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

    // Prepare to update the 'citas' table
    date_default_timezone_set('Asia/Manila');
    $currentDate = date('Y-m-d H:i:s');
    $remarks = "Submitted to Metrobank";

    // Reset date_returned/date_declined when status is RETURNED/DECLINED
    // $stmt_reset = $mysqli->prepare("
    //     UPDATE citas 
    //     SET date_returned_declined = CASE WHEN merchant_status = 'RETURNED' THEN '0000-00-00' ELSE date_returned_declined END,
    //         date_returned_declined = CASE WHEN merchant_status = 'DECLINED' THEN '0000-00-00' ELSE date_returned_declined END
    //     WHERE citas_id = ?
    // ");
    // $stmt_reset->bind_param("i", $merchantId);
    // $stmt_reset->execute();
    // $stmt_reset->close();

    // Now update status to SUBMITTED
    $stmt = $mysqli->prepare("
        UPDATE citas 
        SET merchant_status = 'SUBMITTED', remarks = ?, date_submitted = ? 
        WHERE citas_id = ?
    ");
    $stmt->bind_param("ssi", $remarks, $currentDate, $merchantId);

    if ($stmt->execute()) {
        // Log the activity
        $activity = "User $userName ($userRole) submitted merchant to Metrobank with ID: $merchantId - [$dbaName]";

        $stmt_log = $mysqli->prepare("
            INSERT INTO activity_history (login_id, name, role, activity, date_time) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);

        if ($stmt_log->execute()) {
            echo json_encode([
                'success' => true, 
                'message' => 'Merchant submitted successfully', 
                'dbaname' => $dbaName
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error logging activity.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Error submitting merchant.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}