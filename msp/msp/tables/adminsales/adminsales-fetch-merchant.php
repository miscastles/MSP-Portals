<?php
require_once __DIR__ . '/../../../../DB/connection.php';

// Get parameters from the request
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 10;
$statusFilter = $_GET['status'] ?? '';
$offset = ($page - 1) * $limit;

$like = "%$search%";

// Count total rows
$countQuery = "
    SELECT COUNT(*) as total
    FROM business
    LEFT JOIN citas ON business.business_id = citas.citas_id
    WHERE 
        (business.businessname LIKE ? OR
        business.dbaname LIKE ? OR        
        citas.terminalmodel LIKE ?)
        AND citas.merchant_status IN ('INCOMPLETE', 'COMPLETED', 'APPROVED', 'DECLINED', 'SUBMITTED', 'RETURNED', 'PAID', 'INSTALLED', 'ACTIVE', 'PULL OUT', 'PULLED OUT', 'DUE', 'OVERDUE', 'ONBOARDED')";

$stmtCount = $mysqli->prepare($countQuery);
$stmtCount->bind_param('sss', $like, $like, $like);
$stmtCount->execute();
$totalRows = $stmtCount->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Prepare the base query
$query = "
    SELECT 
        business.business_id,
        business.businessname,
        business.dbaname,
        citas.citas_id,
        citas.terminalmodel,
        citas.termqty,
        citas.monthly,
        citas.monthlyterminal,
        citas.advrentalpayment,
        citas.other_scheme_amount,
        citas.casemployee,
        citas.merchant_status,
        citas.remarks,
        citas.date_completed,
        citas.date_approved,
        citas.merchant_tid,
        citas.merchant_mid,
        billing.installed_date,
        billing.billing_start,
        billing.billing_due
    FROM business
    LEFT JOIN citas ON business.business_id = citas.citas_id
    LEFT JOIN (
        SELECT 
            b1.*
        FROM billing b1
        INNER JOIN (
            SELECT 
                billing_id,
                MAX(billing_start) as max_billing_start
            FROM billing 
            GROUP BY billing_id
        ) b2 ON b1.billing_id = b2.billing_id AND b1.billing_start = b2.max_billing_start
    ) billing ON billing.billing_id = citas.citas_id
    WHERE 
        (business.businessname LIKE ? OR
        business.dbaname LIKE ? OR
        citas.merchant_tid LIKE ? OR
        citas.merchant_mid LIKE ? OR
        citas.terminalmodel LIKE ? OR
        citas.merchant_status LIKE ?)
";

// Add status filter if specified
if (!empty($statusFilter)) {
    $query .= " AND citas.merchant_status = ?";
} else {
    $query .= " AND citas.merchant_status IN ('INCOMPLETE', 'COMPLETED', 'APPROVED', 'DECLINED', 'SUBMITTED', 'RETURNED', 'PAID', 'INSTALLED', 'ACTIVE', 'PULL OUT', 'PULLED OUT', 'DUE', 'OVERDUE', 'ONBOARDED', 'DRAFT')";
}

// Add ORDER BY clause for businessname in ASC order
$query .= " ORDER BY business.businessname ASC";

$query .= " LIMIT ? OFFSET ?";
// Prepare the statement
$stmt = $mysqli->prepare($query);
// Bind parameters based on whether status filter is set
if (!empty($statusFilter)) {
    $stmt->bind_param('sssssssii', $like, $like, $like, $like, $like, $like, $statusFilter, $limit, $offset);
} else {
    $stmt->bind_param('ssssssii', $like, $like, $like, $like, $like, $like, $limit, $offset);
}
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td class='fixed-column'>" . htmlspecialchars($row['business_id']) . "</td>";
    echo "<td>" . htmlspecialchars($row['merchant_tid']) . "</td>";
    echo "<td>" . htmlspecialchars($row['merchant_mid']) . "</td>";
    echo "<td>" . htmlspecialchars($row['businessname']) . "</td>";
    echo "<td>" . htmlspecialchars($row['dbaname']) . "</td>";
    echo "<td>" . htmlspecialchars($row['terminalmodel']) . "</td>";
    echo "<td>" . htmlspecialchars($row['termqty']) . "</td>";
    echo "<td>" . htmlspecialchars($row['monthly']) . "</td>";
    echo "<td>" . htmlspecialchars($row['monthlyterminal']) . "</td>";
    $value = ($row['advrentalpayment'] == 0) ? $row['other_scheme_amount'] : $row['advrentalpayment']; echo "<td>" . htmlspecialchars($value) . "</td>";
    echo "<td>" . htmlspecialchars($row['casemployee']) . "</td>";
    echo "<td>" . htmlspecialchars(($row['date_completed'] === "0000-00-00" || empty($row['date_completed'])) ? "" : date("d/m/Y", strtotime($row['date_completed']))) . "</td>";
    echo "<td>" . htmlspecialchars(($row['date_approved'] === "0000-00-00" || empty($row['date_approved'])) ? "" : date("d/m/Y", strtotime($row['date_approved']))) . "</td>";
    echo "<td>" . htmlspecialchars(($row['installed_date'] === "0000-00-00" || empty($row['installed_date'])) ? "" : date("d/m/Y", strtotime($row['installed_date']))) . "</td>";

    $status = htmlspecialchars($row['merchant_status']);
    $badgeColor = match ($status) {
        'INCOMPLETE', 'RETURNED' => 'warning',
        'DECLINED' => 'danger',
        'COMPLETED', 'APPROVED' => 'primary',
        'ACTIVE' => 'success',
        'PULL OUT' => 'secondary',
        'PULLED OUT' => 'dark',
        'OVERDUE' => 'danger',  // Added color for OVERDUE
        default => 'secondary',
    };
    echo "<td>
            <span class='badge bg-$badgeColor rounded-pill' style='font-size:12px; padding:6px 10px; display:inline-block; width:120px; text-align:center;'>$status</span>
          </td>";

    // Modify the button logic based on the merchant_status
    if ($status == 'ACTIVE') {
        // Show PULL OUT and GENERATE buttons when status is ACTIVE
        echo "<td class='text-center'>
                <div class='d-flex'>
                  <button type='button' class='btn btn-sm me-2' style='min-width: 90px; background-color: orange; color: white;' onclick='openEditModal(" . $row['business_id'] . ", \"view\")'>VIEW</button>
                  <a href='pullout_status.php' class='btn btn-danger btn-sm me-2' style='min-width: 90px;' onclick='confirmPullOut(" . $row['citas_id'] . ")'>PULL OUT</a>
                  <a href='/msp/msp/msp/tables/sales/generate.php?id=" . $row['business_id'] . "' class='btn btn-secondary btn-sm' style='min-width: 90px;'>GENERATE</a>
                </div>
              </td>";
    } elseif ($status == 'OVERDUE') {
        // Show only the PULL OUT button when status is OVERDUE
        echo "<td class='text-center'>
                <div class='d-flex'>
                 <button type='button' class='btn btn-sm me-2' style='min-width: 90px; background-color: orange; color: white;' onclick='openEditModal(" . $row['business_id'] . ", \"view\")'>VIEW</button> 
                  <a href='pullout_status.php' class='btn btn-danger btn-sm me-2' style='min-width: 90px;' onclick='confirmPullOut(" . $row['citas_id'] . ")'>PULL OUT</a>
                </div>
              </td>";
    } elseif ($status == 'PULLED OUT') {
        // No button will show when status is PULLED OUT
        echo "<td class='text-center'>
                <div class='d-flex'>
                <button type='button' class='btn btn-sm me-2' style='min-width: 90px; background-color: orange; color: white;' onclick='openEditModal(" . $row['business_id'] . ", \"view\")'>VIEW</button>
                  <!-- No buttons shown for PULLED OUT -->
                </div>
              </td>";
    } else {
        // Otherwise, show the EDIT button
        echo "<td class='text-center'>
                <div class='d-flex'>
                  <button type='button' class='btn btn-sm me-2' style='min-width: 90px; background-color: orange; color: white;' onclick='openEditModal(" . $row['business_id'] . ", \"view\")'>VIEW</button>
                  <button type='button' class='btn btn-primary btn-sm me-2' style='min-width: 90px;' onclick='openEditModal(" . $row['business_id'] . ")'>EDIT</button>
                  <a href='/msp/msp/msp/tables/sales/resubmit.php?id=" . $row['business_id'] . "' class='btn btn-success btn-sm' style='min-width: 90px;'>COMPLETED</a>
                </div>
              </td>";
    }

    echo "<td>" . htmlspecialchars($row['remarks']) . "</td>";
    echo "</tr>";
}

// ------------------ PAGINATION ------------------
if ($totalPages > 1) {
    echo "<tr><td colspan='15' class='text-center'>";

    if ($page > 1) {
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='1'>First</button>";
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='" . ($page - 1) . "'>Prev</button>";
    }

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

    if ($page < $totalPages) {
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='" . ($page + 1) . "'>Next</button>";
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='$totalPages'>Last</button>";
    }

    echo "</td></tr>";
}

