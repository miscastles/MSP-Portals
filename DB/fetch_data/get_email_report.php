<?php
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="export.csv"');

include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

$sql = "SELECT 
    tid,
    merchant_name,
    email,
    failed_count,
    error_msg,
    last_attempt,
    CASE 
        WHEN is_ada = 0 THEN 'NON-ADA' 
        ELSE 'ADA' 
    END AS ada_type,
    CASE 
        WHEN `mode` = 0 THEN 'DAILY'
        WHEN `mode` = 1 THEN 'MONTHLY'
        WHEN `mode` = 2 THEN '60 YEARLY REMINDER'
        WHEN `mode` = 3 THEN '45 YEARLY REMINDER'
    END AS mode_type
FROM tblmailschedule
WHERE is_active = 1
  AND permanent_fail = 1
ORDER BY last_attempt DESC";

$stmt = $mysqli->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$out = fopen('php://output', 'w');
fputcsv($out, [
    'TID',
    'MERCHANT_NAME',
    'EMAIL',
    'ATTEMPT',
    'REMARKS',
    'LAST_ATTEMPT',
    'ADA TYPE',
    'REMINDER TYPE'
]);

while ($row = $result->fetch_assoc()) {
    fputcsv($out, [
        $row['tid'],
        $row['merchant_name'],
        $row['email'],
        $row['failed_count'],
        $row['error_msg'],
        $row['last_attempt'],
        $row['ada_type'],
        $row['mode_type']
    ]);
}

fclose($out);
$stmt->close();
$mysqli->close();
?>
