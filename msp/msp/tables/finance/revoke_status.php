<?php
ob_start();
session_start();
require_once __DIR__ . '/../../../../DB/connection.php';
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/roleaccess/admineaccess.php');

header('Content-Type: application/json; charset=utf-8');
if (ob_get_length()) ob_clean();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['citas_id']) && !empty($_POST['return_reason'])) {
    $merchantId = (int)$_POST['citas_id'];
    $note = trim($_POST['revoke_note'] ?? '');
    $remarks = $note;

    if (isset($_SESSION['login_id'])) {
        $loginId = $_SESSION['login_id'];

        $stmt_user = $mysqli->prepare("SELECT login_id, fullname, role FROM login WHERE login_id = ?");
        $stmt_user->bind_param("i", $loginId);
        $stmt_user->execute();
        $user = $stmt_user->get_result()->fetch_assoc();
        $stmt_user->close();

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

    // === Get DBA and other details from citas ===
    $stmt_dba = $mysqli->prepare("
        SELECT b.dbaname, c.merchant_tid, c.installation_date 
        FROM citas c
        JOIN business b ON c.citas_id = b.business_id
        WHERE c.citas_id = ?
    ");
    $stmt_dba->bind_param("i", $merchantId);
    $stmt_dba->execute();
    $business = $stmt_dba->get_result()->fetch_assoc();
    $stmt_dba->close();

    $dbaName = $business ? $business['dbaname'] : 'Unknown DBA';
    $merchant_tid = $business['merchant_tid'] ?? 'UNKNOWN';
    $installationDate = $business['installation_date'] ?? null;

    // === Update citas status ===
    date_default_timezone_set('Asia/Manila');
    $currentDate = date('Y-m-d H:i:s');

    $stmt = $mysqli->prepare("
        UPDATE citas 
        SET payment_status = 'WAITING FOR PAYMENT', remarks = ?, monthlyterminal = ?
        WHERE citas_id = ?
    ");
    $stmt->bind_param("ssi", $remarks, $monthly_terminal, $merchantId);

    if ($stmt->execute()) {

        // === INSERT INTO BILLING TABLE ===
        // Get next billing ID
        $result_max = $mysqli->query("SELECT IFNULL(MAX(id), 0) + 1 AS next_id FROM billing");
        $row_max = $result_max->fetch_assoc();
        $nextId = $row_max['next_id'];

        // Reference number = merchant_tid + current date (Ymd)
        $refNum = $merchant_tid . '-' . date('Ymd');

        // Billing dates
        $billingStart = date('Y-m-01');
        $billingDue = date('Y-m-15');

        // Example monthly terminal fee (you can replace this with your variable)
        $monthly_terminal = $_POST['monthly_rental_amount'] ?? null; 

        $status = 'UNPAID';

        $stmt_billing = $mysqli->prepare("
            INSERT INTO billing 
            (id, billing_id, reference_number, installed_date, billing_start, billing_due, amount_to_pay, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt_billing->bind_param(
            "iissssds",
            $nextId,
            $merchantId,
            $refNum,
            $installationDate,
            $billingStart,
            $billingDue,
            $monthly_terminal,
            $status
        );

        if ($stmt_billing->execute()) {
            // === Log activity ===
            $activity = "User $userName ($userRole) created billing for merchant ID: $merchantId - [$dbaName], Ref#: $refNum";

            $stmt_log = $mysqli->prepare("
                INSERT INTO activity_history (login_id, name, role, activity, date_time) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);
            $stmt_log->execute();
            $stmt_log->close();

            echo json_encode([
                'success' => true,
                'message' => 'Billing record created and merchant updated successfully.',
                'dbaname' => $dbaName,
                'reference_number' => $refNum
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error inserting billing record.']);
        }

        $stmt_billing->close();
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
