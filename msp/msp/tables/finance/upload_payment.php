<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../../../../DB/connection.php';

if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

if (!isset($_FILES['payment_excel']) || $_FILES['payment_excel']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No valid file uploaded']);
    exit;
}

$file = $_FILES['payment_excel'];
$allowed_mimes = [
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'application/octet-stream'
];
$mime = mime_content_type($file['tmp_name']);
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($mime, $allowed_mimes) || !in_array($ext, ['xls', 'xlsx'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Only .xls and .xlsx files allowed']);
    exit;
}

$uploadDir = __DIR__ . '/uploads/tmp/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$targetPath = $uploadDir . time() . '_' . basename($file['name']);
if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    echo json_encode(['success' => false, 'message' => 'Failed to save uploaded file']);
    exit;
}

require '../../../../../msp/Packages/phpspread/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

try {
    $spreadsheet = IOFactory::load($targetPath);
    $worksheet = $spreadsheet->getActiveSheet();
    $data = $worksheet->toArray(null, true, true, true);

    array_shift($data); // skip header row

    $updated = 0;
    $skipped = 0;

    foreach ($data as $row) {
        // Column mapping (latest format):
        // A = TID
        // B = Monthly Rental
        // C = Amount to Pay
        // D = Start Date
        // E = End Date
        // F = Date Paid
        // G = Bank Type
        // H = Reference No.

        $tid              = trim($row['A'] ?? '');
        $monthly_rental   = floatval($row['B'] ?? 0);
        $amount_to_pay    = floatval($row['C'] ?? 0);
        $start_date_str   = trim($row['D'] ?? '');
        $end_date_str     = trim($row['E'] ?? '');
        $date_paid_str    = trim($row['F'] ?? '');
        $bank_type        = trim($row['G'] ?? '');
        $reference_number = trim($row['H'] ?? '');

        // Required fields validation
        if (empty($tid) || $amount_to_pay <= 0 || empty($start_date_str) || empty($date_paid_str)) {
            $skipped++;
            continue;
        }

        // Parse dates (expected format: m/d/Y e.g. 12/1/2025)
        $startDt = DateTime::createFromFormat('m/d/Y', $start_date_str);
        $endDt   = DateTime::createFromFormat('m/d/Y', $end_date_str);
        $paidDt  = DateTime::createFromFormat('m/d/Y', $date_paid_str);

        if (!$startDt || !$endDt || !$paidDt) {
            $skipped++;
            continue;
        }

        $billing_start     = $startDt->format('Y-m-01');     // force to 1st of month
        $billing_due       = $startDt->format('Y-m-15');     // due on 15th
        $date_paid_mysql   = $paidDt->format('Y-m-d');

        // Get citas record
        $stmt = $mysqli->prepare("SELECT citas_id, installation_date FROM citas WHERE merchant_tid = ? LIMIT 1");
        $stmt->bind_param("s", $tid);
        $stmt->execute();
        $citas = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$citas) {
            $skipped++;
            continue;
        }

        $citas_id     = $citas['citas_id'];
        $install_date = $citas['installation_date'];

        // Check if billing record already exists for this month
        $monthYear = $startDt->format('Y-m');

        $stmt = $mysqli->prepare("
            SELECT id, billing_id 
            FROM billing 
            WHERE billing_id = ? 
            AND DATE_FORMAT(billing_start, '%Y-%m') = ?
            LIMIT 1
        ");
        $stmt->bind_param("is", $citas_id, $monthYear);
        $stmt->execute();
        $result = $stmt->get_result();
        $existing = $result->fetch_assoc();
        $stmt->close();

        if ($existing) {
            // ─── UPDATE existing record using billing_id + month ───
            $stmt = $mysqli->prepare("
                UPDATE billing
                SET 
                    amount_to_pay     = ?,
                    updated_paid_date = ?,
                    status            = 'PAID',
                    bank_type         = COALESCE(NULLIF(?, ''), bank_type),
                    reference_number  = COALESCE(NULLIF(?, ''), reference_number)
                WHERE billing_id = ? 
                  AND DATE_FORMAT(billing_start, '%Y-%m') = ?
            ");
            $stmt->bind_param("ddssis", $amount_to_pay, $date_paid_mysql, $bank_type, $reference_number, $citas_id, $monthYear);
            $stmt->execute();
            $stmt->close();

            $billing_id = $existing['id'];  // still keep the PK for payment_history
            $updated++;
        } else {
            // ─── INSERT new record ──────────────────────────────────────
            $res = $mysqli->query("SELECT IFNULL(MAX(id),0)+1 AS next_id FROM billing");
            $nextId = $res->fetch_assoc()['next_id'];

            $refToUse = !empty($reference_number) ? $reference_number : ($tid . '-' . date('His'));

            $stmt = $mysqli->prepare("
                INSERT INTO billing 
                (id, billing_id, reference_number, install_date, billing_start, billing_due, 
                 amount_to_pay, updated_paid_date, bank_type, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'PAID_ADV')
            ");
            $stmt->bind_param(
                "iissssdds",
                $nextId,
                $citas_id,
                $refToUse,
                $install_date,
                $billing_start,
                $billing_due,
                $amount_to_pay,
                $date_paid_mysql,
                $bank_type
            );
            $stmt->execute();
            $stmt->close();

            $billing_id = $nextId;
            $updated++;
        }

        // ───────────────────────────────────────────────────────────────
        // Insert into payment_history (using billing.id as payment_id)
        // ───────────────────────────────────────────────────────────────
        if (isset($billing_id) && $billing_id) {
            $payment_proof_path = null;   // No file upload in Excel flow

            $stmt_pay = $mysqli->prepare("
                INSERT INTO payment_history 
                (payment_id, date_paid, amount, bank_type, reference_no, payment_proof)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt_pay->bind_param(
                "isdsss",
                $billing_id,           // billing.id (PK)
                $date_paid_mysql,
                $amount_to_pay,
                $bank_type,
                $reference_number,
                $payment_proof_path
            );

            if (!$stmt_pay->execute()) {
                error_log("Failed to insert payment_history for billing_id $billing_id: " . $stmt_pay->error);
            }

            $stmt_pay->close();
        }
    }

    @unlink($targetPath);

    $message = "Processed " . ($updated + $skipped) . " rows → $updated updated/inserted successfully.";
    if ($skipped > 0) {
        $message .= " $skipped rows skipped (invalid or missing data).";
    }

    echo json_encode([
        'success' => ($updated > 0),
        'message' => $message,
        'updated' => $updated,
        'skipped' => $skipped
    ]);

} catch (Exception $e) {
    @unlink($targetPath);
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Processing error: ' . $e->getMessage()
    ]);
}

$mysqli->close();