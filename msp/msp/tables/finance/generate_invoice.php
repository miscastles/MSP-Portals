<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../../../DB/connection.php';

$input = json_decode(file_get_contents('php://input'), true);

$response = [
    'success' => false,
    'message' => '',
    'sent_count' => 0,
    'invalid_count' => 0
];

if (!isset($input['merchants']) || empty($input['merchants'])) {
    $response['message'] = 'No merchants selected. Please select at least one merchant.';
    echo json_encode($response);
    exit;
}

$merchantIds = $input['merchants'];

// Sanitize merchant IDs to prevent SQL injection
$sanitizedIds = array_map(function($id) use ($mysqli) {
    return mysqli_real_escape_string($mysqli, $id);
}, $merchantIds);

$sql = "
SELECT 
    c.merchant_tid,
    c.merchant_mid,
    c.termqty,
    b.dbaname,
    b.fullbusinessaddress,
    b.businessemail,
    c.monthlyterminal,
    bl.billing_due
FROM citas c
INNER JOIN business b 
    ON c.citas_id = b.business_id
INNER JOIN billing bl 
    ON c.citas_id = bl.billing_id
INNER JOIN (
    SELECT 
        billing_id,
        MAX(billing_due) AS latest_billing_due
    FROM billing
    GROUP BY billing_id
) latest 
    ON bl.billing_id = latest.billing_id
   AND bl.billing_due = latest.latest_billing_due
WHERE 
    c.scheme = 1
    AND c.merchant_status IN ('DUE', 'OVERDUE')
    AND c.merchant_tid IN ('" . implode("','", $sanitizedIds) . "')
ORDER BY bl.billing_due ASC
";

$result = mysqli_query($mysqli, $sql);

if (!$result) {
    $response['message'] = 'Database query failed: ' . mysqli_error($mysqli);
    echo json_encode($response);
    exit;
}

$data = [];
$validMerchants = [];
$invalidMerchants = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
    $validMerchants[] = $row['merchant_tid'];
}

// Find merchants that were requested but not found in the database
foreach ($merchantIds as $id) {
    if (!in_array($id, $validMerchants)) {
        $invalidMerchants[] = $id;
    }
}

if (empty($data)) {
    $response['message'] = 'No valid merchants found for invoice generation.';
    if (!empty($invalidMerchants)) {
        $response['message'] .= ' The following merchant IDs were not found or not eligible: ' . implode(', ', $invalidMerchants);
    }
    echo json_encode($response);
    exit;
}

$jsonFilePath = $_SERVER['DOCUMENT_ROOT'] . '/msp/DocGen/invoice_data.json';

// Save data to JSON file for further processing
$jsonData = json_encode($data, JSON_PRETTY_PRINT);
$fileCreated = file_put_contents($jsonFilePath, $jsonData);

if ($fileCreated === false) {
    $response['message'] = 'Failed to create invoice data file. Please check folder permissions.';
    echo json_encode($response);
    exit;
}

// Return count of merchants prepared for invoicing
$preparedCount = count($data);

$response['success'] = true;
$response['message'] = 'Invoice data prepared successfully.';
$response['sent_count'] = $preparedCount;
$response['invalid_count'] = count($invalidMerchants);

// Add additional info if some merchants were invalid
if (!empty($invalidMerchants)) {
    $response['invalid_merchants'] = $invalidMerchants;
    $response['message'] .= ' Some merchants were not eligible.';
}

echo json_encode($response);
exit;
?>