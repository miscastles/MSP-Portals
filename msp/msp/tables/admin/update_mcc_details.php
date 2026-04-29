<?php
ob_start();
header('Content-Type: application/json');

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../../../DB/connection.php';

$response = [
    'success' => false,
    'message' => ''
];

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method.';
    echo json_encode($response);
    exit;
}

// Read raw JSON input
$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

// Validate JSON
if (!$data) {
    $response['message'] = 'Invalid JSON data.';
    echo json_encode($response);
    exit;
}

// Required ID
$citasId = isset($data['citas_id']) ? (int)$data['citas_id'] : 0;

if ($citasId <= 0) {
    $response['message'] = 'Missing or invalid citas_id.';
    echo json_encode($response);
    exit;
}

// Normalize values (empty string → NULL)
$mcc_ada        = !empty($data['mcc_ada']) ? $data['mcc_ada'] : '1';
$bank_id        = $data['bank_id']        !== '' ? $data['bank_id']        : null;
$merchant_key   = $data['merchant_key']   !== '' ? $data['merchant_key']   : null;
$swift_loc_id   = $data['swift_loc_id']   !== '' ? $data['swift_loc_id']   : null;
$loc_id_key     = $data['loc_id_key']     !== '' ? $data['loc_id_key']     : null;
$mcc_code       = $data['mcc_code']       !== '' ? $data['mcc_code']       : null;
$mcc_desc       = $data['mcc_desc']       !== '' ? $data['mcc_desc']       : null;
$mcc_category   = $data['mcc_category']   !== '' ? $data['mcc_category']   : null;
$merchant_tid   = $data['merchant_tid']   !== '' ? $data['merchant_tid']   : null;
$merchant_mid   = $data['merchant_mid']   !== '' ? $data['merchant_mid']   : null;

// Prepare UPDATE query
$query = "
    UPDATE citas SET 
        mcc_ada = ?,
        bank_id = ?,
        merchant_key = ?,
        swift_loc_id = ?,
        loc_id_key = ?,
        mcc_code = ?,
        mcc_desc = ?,
        mcc_category = ?,
        merchant_tid = ?,
        merchant_mid = ?
    WHERE citas_id = ?
";

$stmt = $mysqli->prepare($query);

if (!$stmt) {
    $response['message'] = 'Prepare failed: ' . $mysqli->error;
    echo json_encode($response);
    exit;
}

// Bind parameters
$stmt->bind_param(
    "ssssssssssi",
    $mcc_ada,
    $bank_id,
    $merchant_key,
    $swift_loc_id,
    $loc_id_key,
    $mcc_code,
    $mcc_desc,
    $mcc_category,
    $merchant_tid,
    $merchant_mid,
    $citasId
);

// Execute
if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'MCC details updated successfully.';
} else {
    $response['message'] = 'Update failed: ' . $stmt->error;
}

$stmt->close();
$mysqli->close();

echo json_encode($response);
