<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
require_once __DIR__ . '/../../../../DB/connection.php';
session_start();

// Check login
if (!isset($_SESSION['login_id'])) {
    echo json_encode(['error' => 'User not logged in.']);
    exit;
}

$loginId = $_SESSION['login_id'];
$stmt_user = $mysqli->prepare("SELECT login_id, fullname, role FROM login WHERE login_id = ?");
$stmt_user->bind_param("i", $loginId);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

if (!$user) {
    echo json_encode(['error' => 'User not found.']);
    exit;
}

$userId   = $user['login_id'];
$userName = $user['fullname'];
$userRole = $user['role'];

// ────────────────────────────────────────────────
// Preview mode (unchanged)
// ────────────────────────────────────────────────
if (isset($_POST['preview']) && isset($_POST['citas_id'])) {
    $citas_id = (int) $_POST['citas_id'];
    $stmt = $mysqli->prepare("SELECT terminalmodel, termqty, advrentalpayment, monthlyterminal, merchant_status FROM citas WHERE citas_id = ?");
    $stmt->bind_param("i", $citas_id);
    $stmt->execute();
    $citas = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    echo $citas ? json_encode($citas) : json_encode(['error' => 'Merchant data not found.']);
    exit;
}

// ────────────────────────────────────────────────
// Main POST validation
// ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['citas_id'])) {
    echo json_encode(['error' => 'Invalid request.']);
    exit;
}

$citas_id = (int) $_POST['citas_id'];

// ─── Form fields ─────────────────────────────────────
$payment_date_str    = trim($_POST['start_date']           ?? '');
$period_start_str    = trim($_POST['range_start']          ?? '');
$period_end_str      = trim($_POST['range_end']            ?? '');
$monthly_rental      = floatval($_POST['monthly_rental']   ?? 0);
$reference_no        = trim($_POST['reference_no']         ?? '');
$bank_type           = trim($_POST['bank_type']            ?? '');
$advance_payment     = floatval($_POST['advance_rental_payment'] ?? 0);

// ─── Required fields check ───────────────────────────
if (!$payment_date_str || !$period_start_str || !$period_end_str) {
    echo json_encode(['error' => 'Payment date, billing period start, and billing period end are all required.']);
    exit;
}

if ($monthly_rental <= 0) {
    echo json_encode(['error' => 'Monthly rental amount must be greater than zero.']);
    exit;
}

// ─── Parse dates ─────────────────────────────────────
try {
    $paymentDate = new DateTime($payment_date_str);
    $periodStart = new DateTime($period_start_str);
    $periodEnd   = new DateTime($period_end_str);
} catch (Exception $e) {
    echo json_encode(['error' => 'One or more dates are invalid. Use YYYY-MM-DD format.']);
    exit;
}

if ($periodEnd < $periodStart) {
    echo json_encode(['error' => 'Billing end date cannot be before billing start date.']);
    exit;
}

// Optional: prevent future-dated payments (uncomment if desired)
// if ($paymentDate > new DateTime('now')) {
//     echo json_encode(['error' => 'Payment date cannot be in the future.']);
//     exit;
// }

// ────────────────────────────────────────────────
// Handle file upload
// ────────────────────────────────────────────────
$payment_proof_path = null;
if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/msp/uploads/payment_proofs/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
    $fileExtension = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));

    if (!in_array($fileExtension, $allowedTypes)) {
        echo json_encode(['error' => 'Invalid file type. Allowed: JPG, PNG, PDF, DOC, DOCX.']);
        exit;
    }

    if ($_FILES['payment_proof']['size'] > 5 * 1024 * 1024) {
        echo json_encode(['error' => 'File size exceeds 5MB limit.']);
        exit;
    }

    $fileName = 'payment_proof_' . $citas_id . '_' . time() . '.' . $fileExtension;
    $targetPath = $uploadDir . $fileName;

    if (!move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetPath)) {
        echo json_encode(['error' => 'Failed to upload payment proof.']);
        exit;
    }

    $payment_proof_path = '/msp/uploads/payment_proofs/' . $fileName;
}

// ────────────────────────────────────────────────
// Transaction start
// ────────────────────────────────────────────────
try {
    $mysqli->begin_transaction();

    // Fetch merchant basic info
    $stmt = $mysqli->prepare("SELECT merchant_status, terminalmodel, termqty, advrentalpayment FROM citas WHERE citas_id = ?");
    $stmt->bind_param("i", $citas_id);
    $stmt->execute();
    $merchant = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$merchant) {
        throw new Exception("Merchant (citas_id $citas_id) not found.");
    }

    $date_installed = date('Y-m-d'); // fallback — replace with real value if available

    // ─── Generate list of billing months ───────────────
    $rental_months_array = [];
    $current = clone $periodStart;
    $current->modify('first day of this month');

    while ($current <= $periodEnd) {
        $rental_months_array[] = $current->format('Y-m-d');
        $current->modify('+1 month');
    }

    if (empty($rental_months_array)) {
        throw new Exception("No valid billing months in the selected period.");
    }

    // Get next available ID for billing & payment_history
    $stmt_max = $mysqli->prepare("
        SELECT GREATEST(
            (SELECT COALESCE(MAX(id), 0) FROM billing),
            (SELECT COALESCE(MAX(id), 0) FROM payment_history)
        ) as max_id
    ");
    $stmt_max->execute();
    $max_id_row = $stmt_max->get_result()->fetch_assoc();
    $next_id = (int)$max_id_row['max_id'] + 1;
    $stmt_max->close();

    // ─── Process each billing month ────────────────────
    foreach ($rental_months_array as $rental_month) {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $rental_month)) continue;

        $billing_start_date_str = $rental_month;

        $billing_due = (new DateTime($rental_month))->setDate(
            (new DateTime($rental_month))->format('Y'),
            (new DateTime($rental_month))->format('m'),
            15
        );
        $billing_due_date_str = $billing_due->format('Y-m-d');

        // Check if billing record already exists for this month
        $check_stmt = $mysqli->prepare("
            SELECT id 
            FROM billing 
            WHERE billing_id = ? 
              AND YEAR(billing_start) = YEAR(?) 
              AND MONTH(billing_start) = MONTH(?)
        ");
        $check_stmt->bind_param("iss", $citas_id, $billing_start_date_str, $billing_start_date_str);
        $check_stmt->execute();
        $existing = $check_stmt->get_result()->fetch_assoc();
        $check_stmt->close();

        if ($existing) {
            // Update existing
            $update_stmt = $mysqli->prepare("
                UPDATE billing 
                SET amount_to_pay     = ?,
                    status            = 'PAID',
                    updated_paid_date = ?
                WHERE billing_id = ?
                  AND YEAR(billing_start) = YEAR(?)
                  AND MONTH(billing_start) = MONTH(?)
            ");
            $update_stmt->bind_param("disss", $monthly_rental, $payment_date_str, $citas_id, $billing_start_date_str, $billing_start_date_str);
            if (!$update_stmt->execute()) {
                throw new Exception("Failed to update billing for $rental_month: " . $mysqli->error);
            }
            $update_stmt->close();
        } else {
            // Insert new
            $insert_stmt = $mysqli->prepare("
                INSERT INTO billing (
                    id, billing_id, reference_number, installed_date,
                    billing_start, billing_due, amount_to_pay, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 'PAID_ADV')
            ");
            $insert_stmt->bind_param(
                "iissssd",
                $next_id,
                $citas_id,
                $reference_no,
                $date_installed,
                $billing_start_date_str,
                $billing_due_date_str,
                $monthly_rental
            );
            if (!$insert_stmt->execute()) {
                throw new Exception("Failed to insert billing for $rental_month: " . $mysqli->error);
            }
            $insert_stmt->close();

            $next_id++; // only increment on insert
        }
    }

    // ─── Record the payment (once) ─────────────────────
    $date_paid_str = $paymentDate->format('Y-m-d');

    $stmt_pay = $mysqli->prepare("
        INSERT INTO payment_history (
            id, payment_id, date_paid, amount, bank_type, reference_no, payment_proof
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt_pay->bind_param("iisdsss", $next_id, $citas_id, $date_paid_str, $advance_payment, $bank_type, $reference_no, $payment_proof_path);

    if (!$stmt_pay->execute()) {
        throw new Exception("Failed to insert payment history: " . $mysqli->error);
    }
    $stmt_pay->close();

    // ─── Update citas payment_status ───────────────────
    $stmt_months = $mysqli->prepare("SELECT months_due FROM citas WHERE citas_id = ?");
    $stmt_months->bind_param("i", $citas_id);
    $stmt_months->execute();
    $months_due = $stmt_months->get_result()->fetch_assoc()['months_due'] ?? 0;
    $stmt_months->close();

    $payment_status_new = ($months_due <= 0) ? 'PAID' : 'WAITING FOR PAYMENT';

    $stmt_update = $mysqli->prepare("UPDATE citas SET payment_status = ? WHERE citas_id = ?");
    $stmt_update->bind_param("si", $payment_status_new, $citas_id);
    $stmt_update->execute();
    $stmt_update->close();

    // ─── Log activity ───────────────────────────────────
    $currentDate = date('Y-m-d H:i:s');
    $activity = "User $userName ($userRole) recorded advance payment for merchant ID $citas_id (period $period_start_str to $period_end_str) - status updated to $payment_status_new.";
    $stmt_log = $mysqli->prepare("
        INSERT INTO activity_history (login_id, name, role, activity, date_time) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);
    $stmt_log->execute();
    $stmt_log->close();

    $mysqli->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Payment processed successfully' . ($payment_proof_path ? ' with proof' : ''),
        'months_covered' => count($rental_months_array)
    ]);

} catch (Exception $e) {
    $mysqli->rollback();
    error_log("Error in finance-billing-creation.php: " . $e->getMessage());
    echo json_encode(['error' => $e->getMessage()]);
}

?>