<?php
session_start();
require_once __DIR__ . '/../../../../DB/connection.php';

if (!isset($_SESSION['fullname']) || empty($_SESSION['fullname'])) {
    http_response_code(403);
    echo "<tr><td colspan='15' class='text-center text-danger'>Access Denied. Please log in again.</td></tr>";
    exit();
}

$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$limit = isset($_GET['limit']) ? max(1, (int) $_GET['limit']) : 10;
$statusFilter = $_GET['status'] ?? '';
$offset = ($page - 1) * $limit;
$like = "%$search%";

// Split user's full name into keywords
$keywords = explode(' ', $_SESSION['fullname']);
$casemployeeConditions = [];
$casemployeeParams = [];
foreach ($keywords as $word) {
    $casemployeeConditions[] = "citas.casemployee LIKE ?";
    $casemployeeParams[] = '%' . $word . '%';
}
$casemployeeSql = implode(' OR ', $casemployeeConditions);

// ------------------ COUNT QUERY ------------------
$countQuery = "
    SELECT COUNT(*) as total
    FROM business
    LEFT JOIN citas ON business.business_id = citas.citas_id
    WHERE 
        (business.businessname LIKE ? OR
        business.dbaname LIKE ? OR
        citas.terminalmodel LIKE ?)
        AND citas.merchant_status IN ('INCOMPLETE', 'COMPLETED', 'APPROVED', 'SUBMITTED', 'PBI', 'PUI', 'RETURNED', 'DECLINED')
        AND citas.merchant_status != 'DUE'  -- Exclude DUE status
        AND ($casemployeeSql)
";

$stmtCount = $mysqli->prepare($countQuery);
$stmtCount->bind_param(str_repeat('s', 3 + count($casemployeeParams)), $like, $like, $like, ...$casemployeeParams);
$stmtCount->execute();
$totalRows = $stmtCount->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// ------------------ MAIN QUERY ------------------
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
        citas.payment_status,
        citas.remarks,
        citas.date_completed,
        citas.date_approved,
        citas.date_returned_declined,
        citas.scheme,
        citas.installation_date,
        citas.merchant_tid,
        citas.merchant_mid
    FROM business
    LEFT JOIN citas ON business.business_id = citas.citas_id
    WHERE 
        (business.businessname LIKE ? OR
        business.dbaname LIKE ? OR
        citas.merchant_tid LIKE ? OR
        citas.merchant_mid LIKE ? OR
        citas.terminalmodel LIKE ?)
        AND citas.merchant_status IN ('INCOMPLETE', 'DRAFT', 'COMPLETED', 'APPROVED', 'SUBMITTED', 'PBI', 'PUI', 'RETURNED', 'DECLINED', 'ACTIVE', 'ONBOARDED')
";

// Add status filter
$params = [$like, $like, $like, $like, $like];
$types = str_repeat('s', 5);

if (!empty($statusFilter)) {
    $query .= " AND citas.merchant_status = ?";
    $params[] = $statusFilter;
    $types .= 's';
}

// Add dynamic casemployee keyword conditions
$query .= " AND ($casemployeeSql)";
$params = array_merge($params, $casemployeeParams);
$types .= str_repeat('s', count($casemployeeParams));

// Add pagination
$query .= "
 ORDER BY 
    CASE citas.merchant_status
        WHEN 'INCOMPLETE' THEN 1
        WHEN 'RETURNED' THEN 2
        WHEN 'DRAFT' THEN 3
        WHEN 'COMPLETED' THEN 4
        WHEN 'ONBOARDED' THEN 5
        WHEN 'ACTIVE' THEN 6
        ELSE 99
    END,
    business.businessname ASC
 LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= 'ii';

// Prepare and bind
$stmt = $mysqli->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// ------------------ OUTPUT TABLE ROWS ------------------
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td class='fixed-column'>" . htmlspecialchars($row['business_id']) . "</td>";

    echo "<td>" . htmlspecialchars($row['merchant_tid']) . "</td>"; // TID
    echo "<td>" . htmlspecialchars($row['merchant_mid']) . "</td>"; // MID

    echo "<td>" . htmlspecialchars($row['businessname']) . "</td>";
    echo "<td>" . htmlspecialchars($row['dbaname']) . "</td>";
    echo "<td>" . htmlspecialchars($row['terminalmodel']) . "</td>";
    echo "<td>" . htmlspecialchars($row['termqty']) . "</td>";
    echo "<td>" . htmlspecialchars($row['monthly']) . "</td>";
    echo "<td>" . htmlspecialchars($row['monthlyterminal']) . "</td>";
    $value = ($row['advrentalpayment'] == 0) ? $row['other_scheme_amount'] : $row['advrentalpayment']; echo "<td>" . htmlspecialchars($value) . "</td>";
    echo "<td>" . htmlspecialchars($row['casemployee']) . "</td>";
    echo "<td>" . htmlspecialchars(($row['date_completed'] === "0000-00-00" || empty($row['date_completed'])) ? "" : date("m/d/Y", strtotime($row['date_completed']))) . "</td>";
    echo "<td>" . htmlspecialchars(($row['date_approved'] === "0000-00-00" || empty($row['date_approved'])) ? "" : date("m/d/Y", strtotime($row['date_approved']))) . "</td>";
    echo "<td>" . htmlspecialchars(($row['installation_date'] === "0000-00-00" || empty($row['installation_date'])) ? "" : date("m/d/Y", strtotime($row['installation_date']))) . "</td>";
    echo "<td>" . htmlspecialchars(($row['date_returned_declined'] === "0000-00-00" || empty($row['date_returned_declined'])) ? "" : date("m/d/Y", strtotime($row['date_returned_declined']))) . "</td>";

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
    echo "<td>" . htmlspecialchars($scheme) . "</td>";

    $status = htmlspecialchars($row['merchant_status']);
    $badgeColor = match ($status) {
        'INCOMPLETE', 'RETURNED' => 'warning',
        'DECLINED' => 'danger',
        'COMPLETED' => 'success',
        'ONBOARDED' => 'primary',
        'APPROVED' => 'success',
        'ACTIVE' => 'success',
        'PULL OUT' => 'secondary',
        'PULLED OUT' => 'dark',
        'OVERDUE' => 'danger',
        'PBI' => 'primary',
        'PUI' => 'info',
        default => 'secondary',
    };
    echo "<td><span class='badge bg-$badgeColor rounded-pill' style='font-size:12px; padding:6px 10px; display:inline-block; width:120px; text-align:center;'>$status</span></td>";

    // Show EDIT button only when status is INCOMPLETE or COMPLETE
    if ($status == 'INCOMPLETE' || $status == 'RETURNED' || $status == 'DECLINED' || $status == 'DRAFT' || $status == 'ONBOARDED') {
        echo "<td class='text-center'>
            <div class='d-flex justify-content-center gap-2'>
              <button type='button' class='btn btn-sm' style='min-width: 90px; background-color: orange; color: white;' onclick='openEditModal(" . $row['business_id'] . ", \"view\")'>VIEW</button>
              <button type='button' class='btn btn-primary btn-sm' style='min-width: 90px;' onclick='openEditModal(" . $row['business_id'] . ")'>EDIT</button>
              <a href='resubmit.php?id=" . $row['business_id'] . "' class='btn btn-success btn-sm' style='min-width: 90px;'>COMPLETED</a>
              <button type='button' class='btn btn-danger btn-sm me-2' style='min-width: 90px;' onclick='confirmDelete(" . $row['business_id'] . ", event)'>DELETE</button>
            </div>
          </td>";
    } elseif ($status == 'COMPLETED') {
        echo "<td class='text-center'>
            <div class='d-flex justify-content-center gap-2'>
            <button type='button' class='btn btn-sm' style='min-width: 90px; background-color: orange; color: white;' onclick='openEditModal(" . $row['business_id'] . ", \"view\")'>VIEW</button>
              <button type='button' class='btn btn-warning btn-sm' style='min-width: 90px; color: black;' onclick='openaddbranchModal(" . $row['business_id'] . ")'>Add Branch</button>
              <button type='button' class='btn btn-primary btn-sm' style='min-width: 90px;' onclick='openEditModal(" . $row['business_id'] . ")'>EDIT</button>
              <button type='button' class='btn btn-danger btn-sm me-2' style='min-width: 90px;' onclick='confirmDelete(" . $row['business_id'] . ", event)'>DELETE</button>
              <a href='generate.php?id=" . $row['business_id'] . "' class='btn btn-secondary btn-sm' style='min-width: 90px;'>GENERATE</a>
            </div>
          </td>";
    } elseif ($status == 'APPROVED') {
        echo "<td class='text-center'>
            <div class='d-flex justify-content-center gap-2'>
              <button type='button' class='btn btn-sm' style='min-width: 90px; background-color: orange; color: white;' onclick='openEditModal(" . $row['business_id'] . ", \"view\")'>VIEW</button>
              <button type='button' class='btn btn-warning btn-sm' style='min-width: 90px; color: black;' onclick='openaddbranchModal(" . $row['business_id'] . ")'>Add Branch</button>
            </div>
          </td>";
    } elseif ($status == 'ACTIVE' || $status == 'PBI' || $status == 'PUI') {
        echo "<td class='text-center'>
            <div class='d-flex justify-content-center gap-2'>
              <button type='button' class='btn btn-sm' style='min-width: 90px; background-color: orange; color: white;' onclick='openEditModal(" . $row['business_id'] . ", \"view\")'>VIEW</button>
              <button type='button' class='btn btn-warning btn-sm' style='min-width: 90px; color: black;' onclick='openaddbranchModal(" . $row['business_id'] . ")'>Add Branch</button>
            </div>
          </td>";
    } else {
        // No buttons for other statuses
        echo "<td class='text-center'>
                <div class='d-flex'>
                  <!-- No buttons shown for other statuses -->
                </div>
              </td>";
    }

    echo "<td class='text-center'>";
    if (!empty($row['remarks'])) {
        echo "<div class='d-flex justify-content-center align-items-center gap-2'>";
        echo "<button class='btn btn-link p-0' onclick='viewRemarks(" . json_encode(['citas_id' => $row['citas_id'], 'remarks' => $row['remarks']]) . ")'>";
        echo "<i class='fas fa-eye text-primary fa-2x'></i>"; // bigger eye icon
        echo "</button>";
        echo "<button class='btn btn-link p-0' onclick='openAddRemarksModal(" . $row['citas_id'] . ", " . json_encode($row['remarks']) . ")'>";
        // echo "<i class='fas fa-edit text-warning fa-2x'></i>"; // bigger edit icon
        echo "</button>";
        echo "</div>";
    } else {
        echo "<div class='d-flex justify-content-center align-items-center'>";
        echo "<button class='btn btn-primary btn-sm' style='width: 80px;' onclick='openAddRemarksModal(" . $row['citas_id'] . ", null)'>";
        echo "ADD";
        echo "</button>";
        echo "</div>";
    }
    echo "</td>";

    echo "</tr>";
}

// ------------------ PAGINATION ------------------
if ($totalPages > 1) {
    echo "<tr><td colspan='16' class='text-center'>";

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
?>