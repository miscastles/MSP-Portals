<?php
require_once __DIR__ . '/../../../../DB/connection.php';
require_once __DIR__ . '/../../../../includes/utils.php';

// Enable output buffering to reduce network latency
ob_start();

// Set proper headers for caching (adjust as needed)
header("Cache-Control: private, max-age=10");
header("X-Accel-Buffering: yes");

// Function to update statuses in bulk rather than row-by-row
// function updateStatuses($mysqli)
// {
//     // Combined all status updates into single queries
//     $queries = [

//         // Update DUE/OVERDUE/EXPIRED statuses
//         "UPDATE citas
//         SET merchant_status = CASE
//             WHEN EXISTS (
//                 SELECT 1 FROM billing b1
//                 WHERE b1.billing_id = citas.citas_id
//                 AND b1.billing_start IS NOT NULL
//                 AND b1.billing_start != '0000-00-00'
//                 AND b1.billing_due IS NOT NULL
//                 AND b1.billing_due != '0000-00-00'
//                 AND CURDATE() BETWEEN b1.billing_start AND b1.billing_due
//                 AND (b1.billing_start, b1.billing_due) = (
//                     SELECT MAX(b2.billing_start), MAX(b2.billing_due)
//                     FROM billing b2
//                     WHERE b2.billing_id = citas.citas_id
//                 )
//             ) THEN 'DUE'
//             WHEN EXISTS (
//                 SELECT 1 FROM billing b1
//                 WHERE b1.billing_id = citas.citas_id
//                 AND b1.billing_due < CURDATE()
//                 AND (b1.billing_start, b1.billing_due) = (
//                     SELECT MAX(b2.billing_start), MAX(b2.billing_due)
//                     FROM billing b2
//                     WHERE b2.billing_id = citas.citas_id
//                 )
//             ) THEN 'OVERDUE'
//             WHEN EXISTS (  
//                 SELECT 1 FROM billing b1
//                 WHERE b1.billing_id = citas.citas_id
//                 AND citas.monthly = 24
//                 AND b1.billing_due < CURDATE()
//                 AND DATE_ADD(b1.installed_date, INTERVAL 24 MONTH) < CURDATE()
//                 AND (b1.billing_start, b1.billing_due) = (
//                     SELECT MAX(b2.billing_start), MAX(b2.billing_due)
//                     FROM billing b2
//                     WHERE b2.billing_id = citas.citas_id
//                 )
//             ) THEN 'EXPIRED'
//             ELSE merchant_status
//         END
//         WHERE merchant_status IN ('ACTIVE')"
         
//     ];

//     foreach ($queries as $query) {
//         $mysqli->query($query);
//     }
// }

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

// DEBUG log for count query
debugLog("COUNT QUERY: $baseCountQuery");
debugLog("PARAMS: " . json_encode([$likeParam,$likeParam,$likeParam,$likeParam,$likeParam,$likeParam,$likeParam]));

$stmtCount->execute();
$totalRows = $stmtCount->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
$stmtCount->close();

// Prepare data query
$stmt = $mysqli->prepare($baseDataQuery);

// Bind parameters based on status filter
if (!empty($statusFilter)) {
    $stmt->bind_param('ssssssssii', $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $statusFilter, $limit, $offset);

    debugLog("DATA QUERY: $baseDataQuery");
    debugLog("PARAMS: " . json_encode([$likeParam,$likeParam,$likeParam,$likeParam,$likeParam,$likeParam,$likeParam,$statusFilter,$limit,$offset]));

} else {
    $stmt->bind_param('sssssssii', $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $likeParam, $limit, $offset);

    debugLog("DATA QUERY: $baseDataQuery");
    debugLog("PARAMS: " . json_encode([$likeParam,$likeParam,$likeParam,$likeParam,$likeParam,$likeParam,$likeParam,$limit,$offset]));

}

$stmt->execute();
$result = $stmt->get_result();

// Prepare update statements in advance
//$updateAdvanceStmt = $mysqli->prepare("UPDATE citas SET advrentalpayment = ? WHERE citas_id = ?");

// Batch update arrays
// $advanceUpdates = [];
// $monthlyUpdates = [];

while ($row = $result->fetch_assoc()) {
    // Compute values first
    // $computedAdvance = (int)$row['monthly'] * (float)$row['monthlyterminal'];
    // $monthsOverdue = 0;

    // // Calculate months overdue if needed
    // if (!empty($row['billing_start']) && strtoupper($row['merchant_status']) === 'OVERDUE') {
    //     $start = new DateTime($row['billing_start']);
    //     $end = new DateTime();

    //     if ($end >= $start) {
    //         $diff = $start->diff($end);
    //         $monthsOverdue = ($diff->y * 12) + $diff->m + 1; // +1 for inclusive count
    //     }
    // }

    // // Add to batch updates
    // $advanceUpdates[] = ['value' => $computedAdvance, 'id' => $row['citas_id']];
    // if ($monthsOverdue > 0) {
    //     $monthlyUpdates[] = ['value' => $monthsOverdue, 'id' => $row['citas_id']];
    // }

    // Determine status badge color
    $status = htmlspecialchars($row['merchant_status']);
    $badgeColor = match ($status) {
        'ACTIVE' => 'success',
        'APPROVED', 'PBI' => 'primary',
        'DUE' => 'warning',
        'OVERDUE', 'PUI' => 'secondary',
        'EXPIRED' => 'danger',
        default => 'secondary'
    };

    // Determine button visibility
    $statusUpper = strtoupper($status);
    $paymentStatus = strtoupper($row['payment_status']);
    $installationStatus = strtoupper($row['installation_status']);

        // Initialize all button flags
    $showPaidButton = false;
    $showRenewPullOut = false;
    $showWaivedbutton = false;
    $showRevokedbutton = false;

    // 1. Show "PAY" button for PBI/PUI + WAITING FOR PAYMENT + correct installation status
    $showPaidButton = ($statusUpper === 'PBI' && $paymentStatus === 'WAITING FOR PAYMENT' && $installationStatus === 'FOR INSTALLATION') ||
                      ($statusUpper === 'PUI' && $paymentStatus === 'WAITING FOR PAYMENT' && $installationStatus === 'INSTALLED');

    // 2. Show "PAYMENT" (Renew/Pullout) for DUE/OVERDUE/EXPIRED
    $showRenewPullOut = in_array($statusUpper, ['DUE', 'OVERDUE', 'EXPIRED']);

    // 3. Show "WAIVED" button:
    //    - When status is DUE and payment is WAITING FOR PAYMENT
    //    - OR when status is ACTIVE and installation is INSTALLED (or other conditions you had)
    $showWaivedbutton = ($statusUpper === 'DUE' && $paymentStatus === 'WAITING FOR PAYMENT') ||
                        ($statusUpper === 'ACTIVE' && $installationStatus === 'INSTALLED') ||
                        (in_array($paymentStatus, ['PAID', 'PAID - Check payment']));

    // 4. REVOKE BUTTON: Only when payment_status = WAIVED AND merchant_status = ACTIVE
    $showRevokedbutton = ($paymentStatus === 'WAIVED' && $statusUpper === 'ACTIVE');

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

    // Output the row
    echo "<tr>
    <td>{$row['citas_id']}</td>
    <td>{$row['merchant_tid']}</td>
    <td>{$row['merchant_mid']}</td>
    <td>" . htmlspecialchars($row['dbaname']) . "</td>
    <td>" . htmlspecialchars($row['terminalmodel']) . "</td>
    <td>{$row['monthlyterminal']}</td>
    <td>" . ($row['monthlyterminal'] * $row['months_due']) . "</td>
    <td>" . (!empty($row['installed_date']) ? date('m-d-Y', strtotime($row['installed_date'])) : '') . "</td>
    <td>" . (!empty($row['billing_due']) ? date('m-d-Y', strtotime($row['billing_due'])) : '') . "</td>
    <td>" . (!empty($row['rental_end']) ? date('m-d-Y', strtotime($row['rental_end'])) : '') . "</td>
    <td>{$row['months_due']}</td>
    <td><span class='badge bg-$badgeColor rounded-pill' style='font-size:12px; padding:6px 10px; display:inline-block; width:120px; text-align:center;'>$status</span></td>
    <td>{$row['payment_status']}</td>
    <td>{$row['installation_status']}</td>
    <td>" . htmlspecialchars($scheme) . "</td>
    <td class='text-center'>
    <button class='btn btn-link p-0' onclick='showPayment_history(" . $row['citas_id'] . ")'>
    <i class='fas fa-eye text-primary fa-2x'></i>
    </button>
    </td>
    <td class='text-center'>
    <div class='d-flex justify-content-center gap-2 flex-wrap'>";

    if ($showPaidButton) { 
        echo "<button class='btn btn-success btn-sm' style='min-width: 90px;' 
                onclick='openPaidModal({$row['citas_id']})'>
                PAY
              </button>";
    }

    if ($showRenewPullOut) {
        echo "<button class='btn btn-primary btn-sm' style='min-width: 90px;'
                onclick='openBillingModal({$row['citas_id']})'>
                PAYMENT
              </button>";
    }

    if ($showWaivedbutton) {
        echo "<button type='button' 
                class='btn btn-secondary btn-sm me-2' 
                style='min-width: 90px;' 
                onclick='confirmWaived(" . $row['business_id'] . ", event)'>
                WAIVED
              </button>";
    }

    if ($showRevokedbutton) {
        echo "<button class='btn btn-success btn-sm me-2' style='min-width: 90px;' 
                onclick='openRevokedModal({$row['citas_id']})'>
                REVOKE
              </button>";
    }
    echo "</div></td>

    </tr>";
}

// Execute batch updates
// foreach ($advanceUpdates as $update) {
//     $updateAdvanceStmt->bind_param('di', $update['value'], $update['id']);
//     $updateAdvanceStmt->execute();
// }

// $updateAdvanceStmt->close();
// $stmt->close();

// Pagination
if ($totalPages > 1) {
    echo "<tr><td colspan='22' class='text-center'>";

    $maxVisiblePages = 5;
    $startPage = max(1, $page - floor($maxVisiblePages / 2));
    $endPage = min($totalPages, $startPage + $maxVisiblePages - 1);

    if ($endPage - $startPage < $maxVisiblePages - 1) {
        $startPage = max(1, $endPage - $maxVisiblePages + 1);
    }

    if ($page > 1) {
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='1'>  First</button>
              <button class='btn btn-sm btn-outline-primary pagination-btn' data-page='" . ($page - 1) . "'>  Prev</button>";
    }

    for ($i = $startPage; $i <= $endPage; $i++) {
        $active = $i == $page ? 'active' : '';
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn $active' data-page='$i'>$i</button>";
    }

    if ($page < $totalPages) {
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='" . ($page + 1) . "'>Next  </button>
              <button class='btn btn-sm btn-outline-primary pagination-btn' data-page='$totalPages'>Last  </button>";
    }

    echo "</td></tr>";
}

// Flush output buffer
ob_end_flush();
