<?php
ob_start();
session_start();
require_once __DIR__ . '/../../../../DB/connection.php';
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/roleaccess/financeaccess.php');

// Set header for JSON response
header('Content-Type: application/json; charset=utf-8');

// Clean anything accidentally output before JSON
if (ob_get_length()) {
    ob_clean();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $merchantId = (int) $_GET['id'];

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

    try {
        // Fetch DBA name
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

        // Get current month/year
        date_default_timezone_set('Asia/Manila');
        $currentMonth = date('m');
        $currentYear = date('Y');

        // Calculate next month
        $nextMonth = (int) $currentMonth + 1;
        if ($nextMonth > 12) {
            $nextMonth = 1;
            $currentYear++;
        }

        // Billing start and due (1st and 15th of next month)
        $billingStart = date("Y-m-d", strtotime("$currentYear-$nextMonth-01"));
        $billingDue = date("Y-m-d", strtotime("$currentYear-$nextMonth-15"));

        // Update billing table
        $stmt = $mysqli->prepare("UPDATE billing SET billing_start = ?, billing_due = ? WHERE billing_id = ?");
        $stmt->bind_param("ssi", $billingStart, $billingDue, $merchantId);

        // Update citas table
        $stmt1 = $mysqli->prepare("UPDATE citas SET payment_status = 'WAIVED', remarks = '-', scheme = 2 WHERE citas_id = ?");
        $stmt1->bind_param("i", $merchantId);
        $stmt1->execute();

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                // Log activity
                $currentDate = date('Y-m-d H:i:s');
                $activity = "User $userName ($userRole) updated billing dates and waived payment for merchant ID: $merchantId - [$dbaName]";

                $stmt_log = $mysqli->prepare("
                    INSERT INTO activity_history (login_id, name, role, activity, date_time) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);

                if ($stmt_log->execute()) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Billing dates updated and payment waived successfully',
                        'dbaname' => $dbaName,
                        'billing_start' => $billingStart,
                        'billing_due' => $billingDue
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error logging activity.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'No changes made or record not found.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Error updating billing: ' . $stmt->error]);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No ID provided.']);
}
