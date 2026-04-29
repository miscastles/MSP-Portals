<?php
require_once __DIR__ . '/../../../../DB/connection.php';

// --- Optimized Batch Update for ACTIVE merchants ---
// function updateToActiveIfInstalled($mysqli) 
// {
//     $mysqli->query("
//         UPDATE citas 
//         SET merchant_status = 'ACTIVE'
//         WHERE merchant_status IN ('PBI', 'PUI', 'OVERDUE', 'DUE', 'EXPIRED') 
//         AND payment_status = 'PAID' 
//         AND installation_status = 'INSTALLED'
//     ");
// }

// updateToActiveIfInstalled($mysqli);

// Get and sanitize parameters
$search = isset($_GET['search']) ? $mysqli->real_escape_string($_GET['search']) : '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 10;
$statusFilter = isset($_GET['status']) ? $mysqli->real_escape_string($_GET['status']) : '';
$offset = ($page - 1) * $limit;

// Update statuses once at start
// updateStatuses($mysqli);

// Prepare base queries with parameterized placeholders
$baseCountQuery = "
    SELECT COUNT(*) as total
    FROM business
    LEFT JOIN citas ON business.business_id = citas.citas_id
    WHERE 
        (business.businessname LIKE ? OR
        citas.citas_id LIKE ? OR
        business.dbaname LIKE ? OR
        citas.merchant_tid LIKE ? OR
        citas.merchant_mid LIKE ? OR
        citas.terminalmodel LIKE ? OR
        citas.merchant_status LIKE ?)
        AND citas.payment_status IN ('WAITING FOR PAYMENT', 'WAIVED')
";

$baseDataQuery = "
    SELECT DISTINCT
        business.business_id,
        business.businessname,
        business.dbaname,
        citas.citas_id,
        citas.terminalmodel,
        citas.monthly,
        citas.merchant_tid,
        citas.merchant_mid,
        citas.monthlyterminal,
        citas.advrentalpayment,
        citas.merchant_status,
        citas.payment_status,
        citas.installation_status,
        citas.scheme,
        citas.months_due,
        latest_billing.installed_date,
        latest_billing.billing_start,
        latest_billing.billing_due
    FROM business
    JOIN citas 
        ON business.business_id = citas.citas_id
    LEFT JOIN billing latest_billing 
        ON latest_billing.billing_id = citas.citas_id
        AND latest_billing.billing_due = (
            SELECT MAX(b2.billing_due)
            FROM billing b2
            WHERE b2.billing_id = citas.citas_id
              AND b2.billing_due IS NOT NULL 
              AND b2.billing_due != '0000-00-00'
        )
    WHERE 
        (business.businessname LIKE ? OR
         business.dbaname LIKE ? OR
         citas.merchant_tid LIKE ? OR
         citas.merchant_mid LIKE ? OR
         citas.terminalmodel LIKE ? OR
         citas.merchant_status LIKE ? OR
         citas.citas_id LIKE ?)
";

// Add status filter if specified
if (!empty($statusFilter)) {
    $baseDataQuery .= " AND citas.merchant_status = ?";
} else {
    $baseDataQuery .= " AND citas.merchant_status IN ('DUE', 'OVERDUE', 'EXPIRED', 'PUI', 'PBI', 'WAIVED', 'ACTIVE')";
}

// Add ORDER BY and LIMIT
$baseDataQuery .= " ORDER BY business.businessname ASC LIMIT ? OFFSET ?";

// Prepare and execute count query
$stmtCount = $mysqli->prepare($baseCountQuery);
$likeParam = "%$search%";
$stmtCount->bind_param('sssssss', $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam);
$stmtCount->execute();
$totalRows = $stmtCount->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
$stmtCount->close();

// Prepare data query
$stmt = $mysqli->prepare($baseDataQuery);

// Bind parameters based on status filter
if (!empty($statusFilter)) {
    $stmt->bind_param('ssssssssii', $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $statusFilter, $limit, $offset);
} else {
    $stmt->bind_param('sssssssii', $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $limit, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

// --- Render Table & Prepare Updates ---
//$advanceUpdates = [];

while ($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>" . htmlspecialchars($row['citas_id']) . "</td>
    <td>" . htmlspecialchars($row['merchant_tid']) . "</td>
    <td>" . htmlspecialchars($row['merchant_mid']) . "</td>
    <td>" . htmlspecialchars($row['businessname']) . "</td>
    <td>" . htmlspecialchars($row['dbaname']) . "</td>
    <td>" . htmlspecialchars($row['terminalmodel']) . "</td>
    <td>" . htmlspecialchars($row['monthlyterminal']) . "</td>
    <td>" . (!empty($row['billing_due']) ? date('m-d-Y', strtotime($row['billing_due'])) : '') . "</td>
    <td>" . htmlspecialchars($row['months_due']) . "</td>
    <td>" . (!empty($row['installed_date']) ? date('m-d-Y', strtotime($row['installed_date'])) : '') . "</td>";

    $status = $row['merchant_status'];
    $badgeColor = match ($status) {
        'ACTIVE' => 'success',
        'APPROVED', 'PBI' => 'primary',
        'DUE' => 'warning',
        'OVERDUE', 'PUI' => 'secondary',
        'EXPIRED' => 'danger',
        default => 'secondary'
    };

    $scheme = '';
    if (($row['scheme'] == '2')) {
        $scheme = 'Non-Rented';
    } elseif ($row['scheme'] == '1') {
        $scheme = 'Rented';
    } elseif ($row['scheme'] == '3') {
        $scheme = 'Outright';
    } elseif ($row['scheme'] == '4') {
        $scheme = 'QR Standee';
    } else {
        $scheme = ''; // Explicitly blank if neither condition is met
    }

    echo "<td>
            <span class='badge bg-$badgeColor rounded-pill' style='font-size:12px; padding:6px 10px; display:inline-block; width:120px; text-align:center;'>$status</span>
          </td>
    <td>" . htmlspecialchars($row['payment_status']) . "</td>
    <td>" . htmlspecialchars($row['installation_status']) . "</td>
    <td>" . htmlspecialchars($scheme) . "</td>
</tr>";
}

// --- Batch Update Logic ---
// function batchUpdate($mysqli, $table, $field, $data)
// {
//     if (empty($data)) return;
//     $cases = '';
//     foreach ($data as $id => $val) {
//         $cases .= "WHEN $id THEN '$val' ";
//     }
//     $sql = "UPDATE $table SET $field = CASE citas_id $cases END WHERE citas_id IN (" . implode(',', array_keys($data)) . ")";
//     $mysqli->query($sql);
// }

// // Apply updates (if any)
// batchUpdate($mysqli, 'citas', 'advrentalpayment', $advanceUpdates);

// // --- Status Refreshes (Batched) ---
// $mysqli->query("
//     UPDATE citas c
//     LEFT JOIN (
//         SELECT billing_id, MAX(billing_due) as latest_due
//         FROM billing
//         GROUP BY billing_id
//     ) latest_bill ON c.citas_id = latest_bill.billing_id
//     SET c.merchant_status = CASE
//         WHEN EXISTS (
//             SELECT 1 FROM billing b
//             WHERE b.billing_id = c.citas_id
//             AND b.billing_start IS NOT NULL
//             AND b.billing_start != '0000-00-00'
//             AND b.billing_due IS NOT NULL
//             AND b.billing_due != '0000-00-00'
//             AND CURDATE() BETWEEN b.billing_start AND b.billing_due
//             AND b.billing_due = latest_bill.latest_due
//         ) THEN 'DUE'
//         WHEN latest_bill.latest_due IS NOT NULL AND latest_bill.latest_due < CURDATE() THEN 'OVERDUE'
//         WHEN EXISTS (  
//             SELECT 1 FROM billing b
//             WHERE b.billing_id = c.citas_id
//             AND c.monthly = 24
//             AND b.billing_due < CURDATE()
//             AND DATE_ADD(b.installed_date, INTERVAL 24 MONTH) < CURDATE()
//             AND b.billing_due = latest_bill.latest_due
//         ) THEN 'EXPIRED'
//         ELSE c.merchant_status
//     END
//     WHERE c.merchant_status IN ('ACTIVE')
// ");

// $mysqli->query("UPDATE citas SET payment_status = 'WAITING FOR PAYMENT' WHERE merchant_status IN ('OVERDUE', 'DUE')");

// --- Pagination Buttons ---
if ($totalPages > 1) {
    echo "<tr><td colspan='14' class='text-center'>";
    if ($page > 1)
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='1'>First</button>";
    if ($page > 1)
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='" . ($page - 1) . "'>Prev</button>";

    $maxVisiblePages = 10;
    $half = floor($maxVisiblePages / 2);
    $startPage = max(1, $page - $half);
    $endPage = min($totalPages, $startPage + $maxVisiblePages - 1);
    if ($endPage - $startPage < $maxVisiblePages - 1) {
        $startPage = max(1, $endPage - $maxVisiblePages + 1);
    }

    for ($i = $startPage; $i <= $endPage; $i++) {
        $active = $i == $page ? 'active' : '';
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn $active' data-page='$i'>$i</button>";
    }

    if ($page < $totalPages)
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='" . ($page + 1) . "'>Next</button>";
    if ($page < $totalPages)
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='$totalPages'>Last</button>";
    echo "</td></tr>";
}
