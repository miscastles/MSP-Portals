<?php
require_once __DIR__ . '/../../../../DB/connection.php';
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/roleaccess/financeaccess.php');

session_start();
// Remove JSON header since we're returning URL-encoded response
// header('Content-Type: application/json');

// Check if ID is provided via POST (since form uses POST)
if (!isset($_POST['citas_id']) || empty($_POST['citas_id'])) {
    echo 'error=No ID provided';
    exit();
}

$merchantId = (int) $_POST['citas_id'];

// Validate user session
if (!isset($_SESSION['login_id'])) {
    echo 'error=User not logged in';
    exit();
}

$loginId = $_SESSION['login_id'];

// Fetch user info
$stmt_user = $mysqli->prepare("SELECT login_id, fullname, role FROM login WHERE login_id = ?");
$stmt_user->bind_param("i", $loginId);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user = $result_user->fetch_assoc();
$stmt_user->close();

if (!$user) {
    echo 'error=User not found';
    exit();
}

$userId = $user['login_id'];
$userName = $user['fullname'];
$userRole = $user['role'];

// Validate required POST fields
if (empty($_POST['payment_date']) || empty($_POST['amount_paid']) || empty($_POST['bank_type']) || empty($_POST['reference_no'])) {
    echo 'error=Missing required fields';
    exit();
}

// Validate amount_paid is a positive number
$amountPaid = floatval($_POST['amount_paid']);
if ($amountPaid <= 0) {
    echo 'error=Amount paid must be greater than 0';
    exit();
}

// Check for duplicate reference number
$stmt_ref = $mysqli->prepare("SELECT reference_no FROM payment_history WHERE reference_no = ?");
$stmt_ref->bind_param("s", $_POST['reference_no']);
$stmt_ref->execute();
$stmt_ref->store_result();
if ($stmt_ref->num_rows > 0) {
    $stmt_ref->close();
    echo 'error=Reference number already exists';
    exit();
}
$stmt_ref->close();

// Handle file upload if provided
$paymentProofPath = null;
if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/msp/uploads/payment_proofs/';

    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileExtension = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
    $fileName = 'payment_proof_' . $merchantId . '_' . time() . '.' . $fileExtension;
    $uploadFile = $uploadDir . $fileName;

    // Validate file type
    $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];
    if (!in_array($fileExtension, $allowedTypes)) {
        echo 'error=Invalid file type. Allowed: jpg, jpeg, png, pdf';
        exit();
    }

    // Validate file size (5MB max)
    if ($_FILES['payment_proof']['size'] > 5 * 1024 * 1024) {
        echo 'error=File too large. Max size is 5MB';
        exit();
    }

    if (!move_uploaded_file($_FILES['payment_proof']['tmp_name'], $uploadFile)) {
        echo 'error=Failed to upload file';
        exit();
    }

    $paymentProofPath = '/msp/uploads/payment_proofs/' . $fileName;
}

try {
    // Start transaction
    $mysqli->begin_transaction();

    // Get the last ID from payment_history to generate the next ID
    $stmt_get_last_id = $mysqli->prepare("SELECT MAX(id) as last_id FROM payment_history");
    $stmt_get_last_id->execute();
    $result_last_id = $stmt_get_last_id->get_result();
    $last_id_row = $result_last_id->fetch_assoc();
    $stmt_get_last_id->close();
    
    $new_id = 1; // Default to 1 if no records exist
    if ($last_id_row['last_id'] !== null) {
        $new_id = $last_id_row['last_id'] + 1;
    }

    // Update citas table
    $stmt1 = $mysqli->prepare("UPDATE citas SET payment_status = 'PAID', remarks = '-' WHERE citas_id = ?");
    $stmt1->bind_param("i", $merchantId);
    $stmt1->execute();

    // Insert into payment_history table
    $paymentDate = $_POST['payment_date'];
    $bankType = $_POST['bank_type'];
    $reference = $_POST['reference_no'];

    $stmt2 = $mysqli->prepare("
        INSERT INTO payment_history (id, payment_id, amount, date_paid, bank_type, reference_no, payment_proof)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt2->bind_param("iidssss", $new_id, $merchantId, $amountPaid, $paymentDate, $bankType, $reference, $paymentProofPath);
    $stmt2->execute();

    // Log activity
    date_default_timezone_set('Asia/Manila');
    $currentDate = date('Y-m-d H:i:s');
    $activity = "User $userName ($userRole) changed payment status to PAID for merchant with ID: $merchantId";

    $stmt_log = $mysqli->prepare("
        INSERT INTO activity_history (login_id, name, role, activity, date_time)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);
    $stmt_log->execute();

    // Commit transaction
    $mysqli->commit();

    echo 'success=Payment status updated and recorded';
    exit();

} catch (Exception $e) {
    $mysqli->rollback();
    echo 'error=Database error: ' . urlencode($e->getMessage());
    exit();
} finally {
    // Close statements
    if (isset($stmt1)) $stmt1->close();
    if (isset($stmt2)) $stmt2->close();
    if (isset($stmt_log)) $stmt_log->close();
    if (isset($stmt_get_last_id)) $stmt_get_last_id->close();
}
?>