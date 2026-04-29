<?php
require_once __DIR__ . '/../../../../DB/connection.php';
function insertCountTotals($mysqli, $totals)
{
    // Check if a totals record already exists (we assume only one total record is stored)
    $check = $mysqli->query("SELECT id FROM count LIMIT 1");

    if ($check && $check->num_rows > 0) {
        // ✅ Update existing totals
        $stmt = $mysqli->prepare("
            UPDATE count
            SET completed = ?,
                submitted = ?,
                approved = ?,
                declined = ?,
                returned = ?,
                active = ?,
                updated_at = NOW()
        ");
    } else {
        // ✅ Insert new totals (if not yet existing)
        $stmt = $mysqli->prepare("
            INSERT INTO count (completed, submitted, approved, declined, returned, active, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
    }

    // Bind parameters
    $stmt->bind_param(
        'iiiiii',
        $totals['completed'],
        $totals['submitted'],
        $totals['approved'],
        $totals['declined'],
        $totals['returned'],
        $totals['active']
    );

    // Execute and close
    $stmt->execute();
    $stmt->close();
}

// ===============================
// Get parameters from the request
// ===============================
$search = $_GET['search'] ?? '';
$page   = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit  = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 10;
$statusFilter = $_GET['status'] ?? '';
$offset = ($page - 1) * $limit;

$like = "%{$search}%";

// ===============================
// COUNT QUERY (FAST)
// ===============================
$countQuery = "
    SELECT COUNT(*) AS total
    FROM citas c
    INNER JOIN business b
        ON b.business_id = c.citas_id
    WHERE
        (
            b.businessname LIKE ?
            OR b.dbaname LIKE ?
            OR c.terminalmodel LIKE ?
            OR c.merchant_status LIKE ?
        )
";

if (!empty($statusFilter)) {
    $countQuery .= " AND c.merchant_status = ?";
} else {
    $countQuery .= "
        AND c.merchant_status IN (
            'INCOMPLETE','COMPLETED','APPROVED','DECLINED','SUBMITTED',
            'PBI','PUI','RETURNED','PAID','INSTALLED','ACTIVE',
            'PULL OUT','PULLED OUT','DUE','OVERDUE'
        )
    ";
}

$stmtCount = $mysqli->prepare($countQuery);

if (!empty($statusFilter)) {
    $stmtCount->bind_param('sssss', $like, $like, $like, $like, $statusFilter);
} else {
    $stmtCount->bind_param('ssss', $like, $like, $like, $like);
}

$stmtCount->execute();
$totalRows = $stmtCount->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// ===============================
// MAIN QUERY (OPTIMIZED)
// ===============================
$query = "
    SELECT
        b.business_id,
        b.businessname,
        b.dbaname,
        c.citas_id,
        c.terminalmodel,
        c.termqty,
        c.monthly,
        c.monthlyterminal,
        c.advrentalpayment,
        c.merchant_status,
        c.remarks,
        c.payment_status,
        c.installation_status,
        c.datesub,
        c.date_approved,
        c.date_submitted,
        c.casemployee,
        c.scheme,
        c.date_returned_declined,
        c.date_ops,
        c.mcc_ada,
        c.bank_id,
        c.merchant_key,
        c.swift_loc_id,
        c.loc_id_key,
        c.mcc_code,
        c.mcc_desc,
        c.merchant_tid,
        c.merchant_mid,
        c.mcc_category,
        c.installation_date,

        bl.billing_start,
        bl.billing_due

    FROM citas c
    INNER JOIN business b
        ON b.business_id = c.citas_id

    LEFT JOIN (
        SELECT billing_id, MAX(billing_start) AS max_billing_start
        FROM billing
        GROUP BY billing_id
    ) latest
        ON latest.billing_id = c.citas_id

    LEFT JOIN billing bl
        ON bl.billing_id = latest.billing_id
       AND bl.billing_start = latest.max_billing_start

    WHERE
        (
            b.businessname LIKE ?
            OR b.dbaname LIKE ?
            OR c.merchant_tid LIKE ?
            OR c.merchant_mid LIKE ?
            OR c.terminalmodel LIKE ?
            OR c.merchant_status LIKE ?
            OR c.citas_id LIKE ?
        )
";

if (!empty($statusFilter)) {
    $query .= " AND c.merchant_status = ?";
} else {
    $query .= "
        AND c.merchant_status IN (
            'INCOMPLETE','COMPLETED','APPROVED','DECLINED','SUBMITTED',
            'PBI','PUI','RETURNED','PAID','INSTALLED','ACTIVE',
            'PULL OUT','PULLED OUT','DUE','OVERDUE'
        )
    ";
}

$query .= "
    ORDER BY b.businessname ASC
    LIMIT ? OFFSET ?
";

// ===============================
// Prepare & Bind
// ===============================
$stmt = $mysqli->prepare($query);

if (!empty($statusFilter)) {
    $stmt->bind_param(
        'ssssssssii',
        $like,
        $like,
        $like,
        $like,
        $like,
        $like,
        $like,
        $statusFilter,
        $limit,
        $offset
    );
} else {
    $stmt->bind_param(
        'sssssssii',
        $like,
        $like,
        $like,
        $like,
        $like,
        $like,
        $like,
        $limit,
        $offset
    );
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td class='fixed-column'>" . htmlspecialchars($row['business_id']) . "</td>";

    echo "<td>" . htmlspecialchars($row['merchant_tid']) . "</td>"; // TID
    echo "<td>" . htmlspecialchars($row['merchant_mid']) . "</td>"; // MID

    echo "<td>" . htmlspecialchars($row['businessname']) . "</td>"; // Registered Name
    echo "<td>" . htmlspecialchars($row['dbaname']) . "</td>"; // Merchant Name (DBA)

    // Action buttons
    echo "<td class='text-center'>
        <div class='d-flex justify-content-center gap-2'>";
    $buttonStyle = "min-width: 110px; width: 110px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;";
    $status = htmlspecialchars($row['merchant_status']);
    $paymentStatus = htmlspecialchars($row['payment_status']);
    $installationStatus = htmlspecialchars($row['installation_status']);

    // add view button
    echo "<button type='button' class='btn btn-sm' style='min-width: 90px; background-color: orange; color: white;' onclick='openEditModal(" . $row['business_id'] . ", \"view\")'>VIEW</button>";

    switch (true) {
        
        case ($status === 'ACTIVE'):
            // Show PULL OUT and GENERATE buttons when status is ACTIVE
            echo "<button type='button' class='btn btn-secondary btn-sm' style='min-width: 90px;' onclick='openEditModal(" . $row['business_id'] . ")'>EDIT</button>";
            break;

        // case ($status === 'PULL OUT'):
        //     // Show PULL OUT and GENERATE buttons when status is ACTIVE
        //     echo "<button type='button' 
        //         class='btn btn-danger btn-sm me-2' 
        //         style='$buttonStyle' 
        //         onclick='confirmPulledout(" . $row['business_id'] . ", event)'>
        //         Pulled Out
        // </button>";
        //     break;

        case ($status === 'OVERDUE'):
            echo "<button type='button' class='btn btn-secondary btn-sm' style='min-width: 90px;' onclick='openEditModal(" . $row['business_id'] . ")'>EDIT</button>";
            break;

        // case ($status === 'PULLED OUT'):
        //     // No button will show when status is PULLED OUT
        //     break;

        case ($status === 'DUE'):
            echo "<button type='button' class='btn btn-secondary btn-sm' style='min-width: 90px;' onclick='openEditModal(" . $row['business_id'] . ")'>EDIT</button>";
            break;

        case ($status === 'PBI' && $paymentStatus === 'PAID' && $installationStatus === 'FOR INSTALLATION'):
            echo "<button type='button' class='btn btn-primary btn-sm me-2' style='$buttonStyle' onclick='openInstallModal(" . $row['citas_id'] . ")'>INSTALLED</button>";
            break;

        case ($status === 'PUI' && $paymentStatus === 'WAITING FOR PAYMENT' && $installationStatus === 'FOR INSTALLATION'):
            echo "<button type='button' class='btn btn-success btn-sm me-2' style='$buttonStyle' onclick='openInstallModal(" . $row['citas_id'] . ")'>INSTALLED</button>";
            echo "<button type='button' 
                        class='btn btn-primary btn-sm me-2' 
                        style='$buttonStyle' 
                        onclick='confirmPBI(" . $row['business_id'] . ", event)'>
                        PBI
                </button>";
            break;

        case ($status === 'PUI' && $paymentStatus === 'WAITING FOR PAYMENT' && $installationStatus === 'INSTALLED'):
            echo "<button type='button' class='btn btn-danger btn-sm me-2' style='$buttonStyle' onclick='openDeclineModal(" . $row['citas_id'] . ")'>DECLINE</button>";
            break;

        case ($status === 'PBI' && $paymentStatus === 'WAITING FOR PAYMENT' && $installationStatus === 'FOR INSTALLATION'):
            echo "<button type='button' class='btn btn-danger btn-sm me-2' style='$buttonStyle' onclick='openDeclineModal(" . $row['citas_id'] . ")'>DECLINE</button>";
            echo "<button type='button' 
                        class='btn btn-secondary btn-sm me-2' 
                        style='$buttonStyle' 
                        onclick='confirmPUI(" . $row['business_id'] . ", event)'>
                        PUI
                </button>";
            break;

        case ($status === 'APPROVED'):
            echo "<button type='button' 
                        class='btn btn-primary btn-sm me-2' 
                        style='$buttonStyle' 
                        onclick='confirmPBI(" . $row['business_id'] . ", event)'>
                        PBI
                </button>";
            echo "<button type='button' 
                        class='btn btn-secondary btn-sm me-2' 
                        style='$buttonStyle' 
                        onclick='confirmPUI(" . $row['business_id'] . ", event)'>
                        PUI
                </button>";
            echo "<button type='button' class='btn btn-danger btn-sm me-2' style='$buttonStyle' onclick='openDeclineModal(" . $row['citas_id'] . ")'>DECLINE</button>";
            break;

        case ($status === 'DECLINED'):
            // echo "<button type='button' class='btn btn-info btn-sm me-2' style='$buttonStyle' onclick='openEditModal(" . $row['citas_id'] . ")'>VIEW</button>";
            echo "<button type='button' 
                        class='btn btn-primary btn-sm me-2' 
                        style='$buttonStyle' 
                        onclick='confirmSubmit(" . $row['business_id'] . ", event)'>
                        SUBMIT
                    </button>";
            break;

        default:
            if (in_array($status, ['INCOMPLETE', 'COMPLETED', 'RETURNED'])) {
                // echo "<button type='button' class='btn btn-warning btn-sm me-2' style='$buttonStyle' onclick='openReturnModal(" . $row['business_id'] . ")'>RETURNED</button>";
                // echo "<button type='button' class='btn btn-info btn-sm me-2' style='$buttonStyle' onclick='openEditModal(" . $row['citas_id'] . ")'>VIEW</button>";
                echo "<button type='button' class='btn btn-secondary btn-sm' style='min-width: 90px;' onclick='openEditModal(" . $row['business_id'] . ")'>EDIT</button>";
                echo "<button type='button' 
                    class='btn btn-primary btn-sm me-2' 
                    style='$buttonStyle' 
                    onclick='confirmSubmit(" . $row['business_id'] . ", event)'>
                    SUBMIT
                </button>";                
            }
            if (!in_array($status, ['INCOMPLETE', 'COMPLETED', 'REJECTED', 'RETURNED', 'ACTIVE', 'PUI', 'PBI'])) {
                // echo "<button type='button' class='btn btn-info btn-sm me-2' style='$buttonStyle' onclick='openViewModal(" . $row['citas_id'] . ")'>VIEW</button>";
                echo "<button type='button' 
                         class='btn btn-success btn-sm me-2' 
                         style='$buttonStyle' 
                         onclick='openApprovedModal(" . $row['citas_id'] . ", event)'>
                         APPROVED
                  </button>";
            }
            if ($status === 'DUE') {
                // echo "<button type='button' 
                //             class='btn btn-secondary btn-sm me-2' 
                //             style='$buttonStyle' 
                //             onclick='confirmPUI(" . $row['business_id'] . ", event)'>
                //             PUI
                //     </button>";
            } elseif (in_array($status, ['SUBMITTED', 'INCOMPLETE', 'COMPLETED'])) {
                echo "<button type='button' class='btn btn-warning btn-sm me-2' style='$buttonStyle' onclick='openReturnModal(" . $row['business_id'] . ")'>RETURNED</button>";
                echo "<button type='button' class='btn btn-danger btn-sm me-2' style='$buttonStyle' onclick='openDeclineModal(" . $row['business_id'] . ")'>DECLINED</button>";
            } elseif ($status === 'PUI') {
                echo "<form method='post' action='installed_status.php' class='d-inline me-2'>
                        <input type='hidden' name='merchant_id' value='" . htmlspecialchars($row['business_id']) . "'>
                        <button type='submit' class='btn btn-success btn-sm' style='$buttonStyle'>INSTALLED</button>
                      </form>";
                echo "<button type='button' 
                            class='btn btn-primary btn-sm me-2' 
                            style='$buttonStyle' 
                            onclick='confirmPBI(" . $row['business_id'] . ", event)'>
                            PBI
                        </button>";
            } elseif ($status === 'PBI') {
                echo "<button type='button' 
                            class='btn btn-secondary btn-sm me-2' 
                            style='$buttonStyle' 
                            onclick='confirmPUI(" . $row['business_id'] . ", event)'>
                            PUI
                        </button>";
            } elseif (!in_array($status, ['APPROVED', 'INCOMPLETE', 'ACTIVE', 'RETURNED'])) {
                echo "<button type='button' 
                         class='btn btn-primary btn-sm me-2' 
                         style='$buttonStyle' 
                         onclick='confirmSubmit(" . $row['business_id'] . ", event)'>
                         SUBMIT
                    </button>";
            }
            if (in_array($status, ['ACTIVE'])) {
                echo "<button type='button' class='btn btn-danger btn-sm me-2' style='$buttonStyle' onclick='openDeclineModal(" . $row['business_id'] . ")'>DECLINED</button>";
            }
            break;
    }
    echo "</div></td>";

    // Merchant Status with colored badge
    $badgeColor = match ($status) {
        'APPROVED', 'COMPLETED', 'PBI' => 'primary',
        'DECLINED' => 'danger',
        'INCOMPLETE', 'RETURNED' => 'warning',
        'ACTIVE' => 'success',
        default => 'secondary'
    };
    echo "<td><span class='badge bg-$badgeColor rounded-pill' style='font-size:12px; padding:6px 10px; display:inline-block; width:120px; text-align:center;'>$status</span></td>";

    echo "<td>" . htmlspecialchars(($row['datesub'] === "0000-00-00" || empty($row['datesub'])) ? "" : date("m/d/Y", strtotime($row['datesub']))) . "</td>";
    echo "<td>" . htmlspecialchars($row['casemployee']) . "</td>";
    echo "<td>" . htmlspecialchars(($row['date_submitted'] === "0000-00-00" || empty($row['date_submitted'])) ? "" : date("m/d/Y", strtotime($row['date_submitted']))) . "</td>";
    echo "<td>" . htmlspecialchars(($row['date_approved'] === "0000-00-00" || empty($row['date_approved'])) ? "" : date("m/d/Y", strtotime($row['date_approved']))) . "</td>";
    echo "<td>" . htmlspecialchars($installationStatus) . "</td>";
    echo "<td>" . htmlspecialchars(($row['installation_date'] === "0000-00-00" || empty($row['installation_date'])) ? "" : date("m/d/Y", strtotime($row['installation_date']))) . "</td>";
    echo "<td>" . htmlspecialchars(($row['date_returned_declined'] === "0000-00-00" || empty($row['date_returned_declined'])) ? "" : date("m/d/Y", strtotime($row['date_returned_declined']))) . "</td>";

    echo "<td class='text-center'>";
    echo "<button class='btn btn-link p-0' onclick='showmccDetails(" . $row['citas_id'] . ")'>";
    echo "<i class='fas fa-eye text-primary fa-2x'></i>";
    echo "</button>";
    echo "</td>";

    $dateOps = htmlspecialchars($row['date_ops']);
    $status = htmlspecialchars($row['merchant_status']);

    // Check if we should show a button for date_ops
    if (in_array($status, ['APPROVED', 'PUI', 'PBI'])) {
        if (!empty($dateOps) && $dateOps !== "0000-00-00") {
            // Format date from Y-m-d to m/d/Y
            $formattedDate = date("m/d/Y", strtotime($dateOps));

            echo "<td>
            <button class='btn btn-info btn-lg fw-bold' 
                style='font-size: 1.2rem; padding: 10px 20px;' 
                onclick='viewOpsDate(" . json_encode([
                    'citas_id' => $row['citas_id'],
                    'date_ops' => $dateOps
                ]) . ")'>
                " . htmlspecialchars($formattedDate) . "
            </button>
        </td>";
        } else {
            // Show button to set date if empty or 0000-00-00
            echo "<td>
            <button class='btn btn-primary btn-lg fw-bold' 
                style='font-size: 1.2rem; padding: 10px 10px;' 
                onclick='setOpsDate(" . (int) $row['citas_id'] . ")'>
                Set Date
            </button>
        </td>";
        }
    } else {
        // For other statuses, just display blank
        echo "<td></td>";
    }

    $scheme = '';
    if (($row['scheme'] == '2')) {
        $scheme = 'Non-Rented';
    } elseif ($row['scheme'] == '1' || (!empty($row['billing_start']) && !empty($row['billing_due']))) {
        // If scheme is 1, or both billing dates exist
        $scheme = 'Rented';
    } elseif ($row['scheme'] == '3') {
        $scheme = 'Outright';
    } elseif ($row['scheme'] == '4') {
        $scheme = 'QR Standee';
    } else {
        $scheme = ''; // Explicitly blank if neither condition is met
    }
    echo "<td>" . htmlspecialchars($scheme) . "</td>";

    echo "<td class='text-center'>";
    echo "<button class='btn btn-link p-0' onclick='showTerminalDetails(" . $row['citas_id'] . ")'>";
    echo "<i class='fas fa-eye text-primary fa-2x'></i>";
    echo "</button>";
    echo "</td>";

    echo "<td>" . htmlspecialchars($paymentStatus) . "</td>";
    echo "<td class='text-center'>";
    if (!empty($row['remarks'])) {
    echo "<div class='d-flex justify-content-center align-items-center gap-2'>";
    
    $remarks_escaped = htmlspecialchars($row['remarks'], ENT_QUOTES, 'UTF-8');
    
    echo "<button class='btn btn-link p-0 view-remarks-btn' 
           data-citas-id='" . (int)$row['citas_id'] . "'
           data-remarks='" . $remarks_escaped . "'>
           <i class='fas fa-eye text-primary fa-2x'></i>
         </button>";
    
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

// Pagination
if ($totalPages > 1) {
    echo "<tr><td colspan='17' class='text-center'>";

    // Always show first page button
    if ($page > 1) {
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='1'>« First</button>";
    }

    // Show previous button if not on first page
    if ($page > 1) {
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='" . ($page - 1) . "'>« Prev</button>";
    }

    // Calculate start and end of pagination range
    $maxVisiblePages = 10; // Maximum number of page buttons to show
    $half = floor($maxVisiblePages / 2);
    $startPage = max(1, $page - $half);
    $endPage = min($totalPages, $startPage + $maxVisiblePages - 1);

    // Adjust if we're at the end
    if ($endPage - $startPage < $maxVisiblePages - 1) {
        $startPage = max(1, $endPage - $maxVisiblePages + 1);
    }

    // Display page numbers
    for ($i = $startPage; $i <= $endPage; $i++) {
        $active = $i == $page ? 'active' : '';
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn $active' data-page='$i'>$i</button>";
    }

    // Show next button if not on last page
    if ($page < $totalPages) {
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='" . ($page + 1) . "'>Next »</button>";
    }

    // Always show last page button
    if ($page < $totalPages) {
        echo "<button class='btn btn-sm btn-outline-primary pagination-btn' data-page='$totalPages'>Last »</button>";
    }

    echo "</td></tr>";
}