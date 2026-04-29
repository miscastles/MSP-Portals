<?php
ob_start();
require_once __DIR__ . '/../../../../DB/connection.php';

// Check if export parameter is set
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    exportToExcel();
    exit;
}

function exportToExcel()
{
    global $mysqli;

    $sql = "
    SELECT 
        c.merchant_tid,
        b.dbaname,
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
    ORDER BY bl.billing_due ASC
    ";

    $result = mysqli_query($mysqli, $sql);

    if (!$result || mysqli_num_rows($result) === 0) {
        header('Content-Type: text/html');
        echo "No data to export";
        exit;
    }

    // Set headers for Excel file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="Merchant_List_' . date('Y-m-d') . '.xlsx"');
    header('Cache-Control: max-age=0');

    // Create PHPExcel or use simple CSV
    $output = fopen('php://output', 'w');

    // Add BOM for UTF-8
    fwrite($output, "\xEF\xBB\xBF");

    // Write headers
    fputcsv($output, ['Merchant TID - Name (DBA)', 'Monthly Rental', 'Due Date']);

    // Write data
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [
            $row['merchant_tid'] . ' - ' . $row['dbaname'],  // Combined field
            number_format($row['monthlyterminal'], 2),
            date('m-d-Y', strtotime($row['billing_due']))
        ]);
    }

    fclose($output);
    exit;
}

// Original display code remains the same for HTML table
$sql = "
SELECT 
    c.merchant_tid,
    b.dbaname,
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
ORDER BY bl.billing_due ASC
";

$result = mysqli_query($mysqli, $sql);

if (!$result) {
    echo "<tr><td colspan='4'>Error loading data</td></tr>";
    exit;
}

if (mysqli_num_rows($result) === 0) {
    echo "<tr><td colspan='4' class='text-center'>No merchants found</td></tr>";
    echo "<div id='total-count' data-total='0'></div>";
    exit;
}

$html_output = "";
$count = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $html_output .= "<tr>";
    $html_output .= "<td>" . htmlspecialchars($row['merchant_tid']) . "</td>";
    $html_output .= "<td>" . htmlspecialchars($row['dbaname']) . "</td>";
    $html_output .= "<td class='text-end'>" . number_format($row['monthlyterminal'], 2) . "</td>";
    $html_output .= "<td>" . htmlspecialchars(date('m-d-Y', strtotime($row['billing_due']))) . "</td>";
    $html_output .= "</tr>";
    $count++;
}

echo $html_output;
echo "<div id='total-count' data-total='$count' style='display: none;'></div>";
?>