<?php
ob_start();
header('Content-Type: application/json');

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../../../DB/connection.php';

$response = ['success' => false, 'message' => '', 'updated' => 0];

try {
    if ($mysqli->connect_error) {
        throw new Exception("Database connection failed: " . $mysqli->connect_error);
    }

    // Start session to access login_id
    session_start();
    
    // Check if user is logged in
    if (!isset($_SESSION['login_id'])) {
        throw new Exception("User not logged in.");
    }

    // Check if payment data is received
    if (empty($_POST['payments'])) {
        throw new Exception('No payment data received');
    }

    $payments = json_decode($_POST['payments'], true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON: ' . json_last_error_msg());
    }

    if (empty($payments) || !is_array($payments)) {
        throw new Exception('Invalid or missing payment data');
    }

    // Fetch user details
    $loginId = $_SESSION['login_id'];
    $stmt_user = $mysqli->prepare("SELECT login_id, fullname, role FROM login WHERE login_id = ?");
    $stmt_user->bind_param("i", $loginId);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();
    $user = $result_user->fetch_assoc();

    if (!$user) {
        throw new Exception("User not found.");
    }

    $userId = $user['login_id'];
    $userName = $user['fullname'];
    $userRole = $user['role'];

    $mysqli->begin_transaction();
    $updatedCount = 0;

    foreach ($payments as $payment) {
        if (empty($payment['tid']) || empty($payment['date_paid'])) {
            error_log("Skipping invalid payment: " . json_encode($payment));
            continue;
        }

        $tid = $payment['tid'];
        $date_paid = $payment['date_paid'];
        $citas_id = !empty($payment['citas_id']) ? $payment['citas_id'] : null;
        $amount = !empty($payment['amount']) ? floatval($payment['amount']) : 0;
        $months_due = !empty($payment['months_due']) ? intval($payment['months_due']) : 0;

        // Handle file upload if exists
        $payment_proof_path = null;
        $fileInputName = "payment_proof_" . $tid;
        
        if (!empty($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES[$fileInputName];
            $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/msp/uploads/payment_proofs/';
            
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Validate file type
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
            $file_info = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($file_info, $file['tmp_name']);
            finfo_close($file_info);
            
            if (!in_array($mime_type, $allowed_types)) {
                error_log("Invalid file type for TID $tid: $mime_type");
                continue;
            }
            
            $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $file_name = "proof_" . $tid . "_" . time() . "." . $file_extension;
            $target_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($file['tmp_name'], $target_path)) {
                $payment_proof_path = '/msp/uploads/payment_proofs/' . $file_name;
            }
        }

        // Query merchant data
        $stmt = $mysqli->prepare("
            SELECT
                b.business_id,
                b.businessname,
                b.dbaname,
                c.citas_id,
                c.terminalmodel,
                c.monthly,
                c.merchant_tid,
                c.merchant_mid,
                c.monthlyterminal,
                c.advrentalpayment,
                c.merchant_status,
                c.payment_status,
                c.installation_status,
                bl.months_due,
                bl.payment_proof,
                bl.installed_date,
                bl.billing_start,
                bl.billing_due,
                bl.billing_id
            FROM business b
            LEFT JOIN citas c ON b.business_id = c.business_id
            LEFT JOIN billing bl ON bl.citas_id = c.citas_id
            WHERE c.merchant_tid = ?
        ");
        if (!$stmt) throw new Exception("Prepare failed: " . $mysqli->error);

        $stmt->bind_param("s", $tid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $stmt->close();
            error_log("TID not found: $tid");
            continue;
        }

        $row = $result->fetch_assoc();
        $stmt->close();

        $citas_id = (int)$row['citas_id'];
        $billing_id = (int)$row['billing_id'];
        $merchant_status = $row['merchant_status'];
        $advance_payment = (float)$amount;
        $current_months_due = (int)$months_due;
        
        // Calculate new billing dates
        $current_payment_date = new DateTime($date_paid);
        $next_month_start = (clone $current_payment_date)->modify('first day of next month');
        $new_billing_start = new DateTime($next_month_start->format('Y-m-01'));
        $new_billing_due = new DateTime($next_month_start->format('Y-m-15'));

        $remaining_due = max(0, $current_months_due - 1);
        $payment_status_new = ($remaining_due > 0) ? 'WAITING FOR PAYMENT' : 'PAID';

        if (in_array($merchant_status, ['DUE', 'OVERDUE', 'EXPIRED', 'PBI', 'PUI'])) {
            $merchant_status_new = ($remaining_due === 0) ? 'ACTIVE' : $merchant_status;

            // Update billing table (including payment_proof)
            $billing_stmt = $mysqli->prepare("
                UPDATE billing
                SET
                    updated_paid_date = ?,
                    billing_start = ?,
                    billing_due = ?,
                    amount = ?,
                    months_due = ?,
                    payment_proof = ?
                WHERE billing_id = ?
            ");
            if (!$billing_stmt) {
                throw new Exception("Prepare failed (billing update): " . $mysqli->error);
            }

            $billing_stmt->bind_param(
                "sssdiss",
                $current_payment_date->format('m-d-Y'),
                $new_billing_start->format('m-d-Y'),
                $new_billing_due->format('m-d-Y'),
                $advance_payment,
                $remaining_due,
                $payment_proof_path,
                $billing_id
            );

            if (!$billing_stmt->execute()) {
                throw new RuntimeException("Billing update failed for TID $tid: " . $billing_stmt->error);
            }
            $billing_stmt->close();

            // Update citas table (without payment_proof)
            $citas_stmt = $mysqli->prepare("
                UPDATE citas
                SET
                    payment_status = ?,
                    merchant_status = ?
                WHERE citas_id = ?
            ");
            if (!$citas_stmt) {
                throw new Exception("Prepare failed (citas update): " . $mysqli->error);
            }

            $citas_stmt->bind_param(
                "ssi",
                $payment_status_new,
                $merchant_status_new,
                $citas_id
            );

            if (!$citas_stmt->execute()) {
                throw new RuntimeException("Citas update failed for TID $tid: " . $citas_stmt->error);
            }
            $citas_stmt->close();

            $updatedCount++;

            // Log the activity
            date_default_timezone_set('Asia/Manila');
            $currentDate = date('m-d-Y H:i:s');
            $activity = "User $userName ($userRole) processed bulk payment for merchant ID: $citas_id (TID: $tid).";
            $stmt_log = $mysqli->prepare("INSERT INTO activity_history (login_id, name, role, activity, date_time) VALUES (?, ?, ?, ?, ?)");
            $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);
            $stmt_log->execute();
            $stmt_log->close();
        } else {
            error_log("Skipped merchant with unsupported status (TID: $tid, Status: $merchant_status)");
        }
    }

    $mysqli->commit();
    $response['success'] = true;
    $response['updated'] = $updatedCount;
    $response['message'] = "Successfully updated $updatedCount payments.";
} catch (Exception $e) {
    if (isset($mysqli)) $mysqli->rollback();

    http_response_code(500);
    $response['message'] = "Error: " . $e->getMessage();
    $response['trace'] = $e->getTraceAsString();
}

ob_end_clean();
echo json_encode($response);
exit;