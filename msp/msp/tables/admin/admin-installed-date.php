<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../../../DB/connection.php';

// Preview mode for populating modal fields
if (isset($_POST['preview']) && isset($_POST['citas_id'])) {
    $citas_id = (int) $_POST['citas_id'];

    $stmt = $mysqli->prepare("SELECT terminalmodel, termqty, advrentalpayment, monthly, monthlyterminal, merchant_status, merchant_tid, merchant_mid, scheme, mcc_ada, mcc_category, mcc_code, mcc_desc, bank_id, swift_loc_id, merchant_key, loc_id_key 
                              FROM citas WHERE citas_id = ?");
    $stmt->bind_param("i", $citas_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $citas = $result->fetch_assoc();

    if ($citas) {
        echo json_encode($citas);
    } else {
        echo json_encode(['error' => 'Merchant data not found.']);
    }
    $stmt->close();
    exit;
}

// Main billing logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['citas_id'])) {
    $citas_id = (int) ($_POST['citas_id'] ?? 0);
    $start_date = trim($_POST['start_date'] ?? '');
    $start_date_str = $start_date ? date('Y-m-d', strtotime($start_date)) : '';
    $monthly_rental = (float) ($_POST['monthly_amount'] ?? 0);
    $months = (int) ($_POST['rental_months'] ?? 0);
    $terminal_model = trim($_POST['terminal_mdl'] ?? '');
    $terminal_quantity = (int) ($_POST['terminal_qty'] ?? 0);
    $merchant_tid = trim($_POST['merchant_tid'] ?? '');
    $merchant_mid = trim($_POST['merchant_mid'] ?? '');
    $merchant_status = trim($_POST['merchant_status'] ?? '');
    $ada_type = (int) ($_POST['ada_type'] ?? 0);
    // $bank_assigned_id = (int) ($_POST['bank_assigned_id'] ?? 0);
    // $merchant_key = (int) ($_POST['merchant_key'] ?? 0);
    // $swiftpass_location_id = (int) ($_POST['swiftpass_location_id'] ?? 0);
    // $location_id_key = (int) ($_POST['location_id_key'] ?? 0);
    // $mcc_code = (int) ($_POST['mcc_code'] ?? 0);
    // $mcc_description = trim($_POST['mcc_description'] ?? '');
    // $mcc_category = trim($_POST['mcc_category'] ?? '');

    // Calculate advance rental payment
    // $advance_rental_payment = $monthly_rental * $months;

    // Retrieve scheme_type from database
    $scheme_stmt = $mysqli->prepare("SELECT scheme FROM citas WHERE citas_id = ?");
    $scheme_stmt->bind_param("i", $citas_id);
    $scheme_stmt->execute();
    $scheme_result = $scheme_stmt->get_result();
    $scheme_data = $scheme_result->fetch_assoc();
    $scheme_type = $scheme_data ? (int) $scheme_data['scheme'] : 0;
    $scheme_stmt->close();

    if (!$start_date) {
        echo json_encode(['error' => 'Installation date is required.']);
        exit;
    }

    try {
        // Always update installation details
        $update_stmt = $mysqli->prepare("UPDATE citas SET 
            advrentalpayment = ?, 
            monthlyterminal = ?, 
            monthly = ?, 
            terminalmodel = ?,
            termqty = ?,
            merchant_tid = ?,
            merchant_mid = ?,
            mcc_ada = ?,
            scheme = ?,
            installation_date = ?,
            installation_status = 'INSTALLED'
            WHERE citas_id = ?");

        $update_stmt->bind_param(
            "dddsississi",
      $advance_rental_payment,   // d
     $monthly_rental,           // d
            $months,                   // d
            $terminal_model,           // s
            $terminal_quantity,        // i
            $merchant_tid,             // s
            $merchant_mid,             // s
            $ada_type,                 // i
            $scheme_type,              // i
            $start_date_str,           // s
            $citas_id                  // i
        );

        if (!$update_stmt->execute()) {
            throw new RuntimeException('Failed to update merchant details: ' . $mysqli->error);
        }

        if ($scheme_type == 1) {
            $installed_date = new DateTime($start_date);
            $day_of_month = (int) $installed_date->format('d');

            // Advance rental period
            $end_of_advance = clone $installed_date;
            $end_of_advance->modify("+{$months} months");

            // Fetch the maximum ID from billing table
            $max_id_stmt = $mysqli->prepare("SELECT COALESCE(MAX(id), 0) as max_id FROM billing");
            $max_id_stmt->execute();
            $result = $max_id_stmt->get_result();
            $max_id = $result->fetch_assoc()['max_id'];
            $max_id_stmt->close();

            // Create billing records for each month in the advance period
            $current_date = new DateTime();
            $date_part = $current_date->format('my');

            // Determine how many months should be PAID_FREE at the end
            $free_months = 0;
            if ($months == 12) {
                $free_months = 2;
            } elseif ($months == 24) {
                $free_months = 4;
            }

            for ($i = 0; $i < $months; $i++) {
                $billing_start = clone $installed_date;
                $billing_start->modify("+$i months");
                $billing_start->setDate($billing_start->format('Y'), $billing_start->format('m'), 1);

                $billing_due = clone $billing_start;
                $billing_due->setDate($billing_due->format('Y'), $billing_due->format('m'), 15);

                $billing_start_str = $billing_start->format('Y-m-d');
                $billing_due_str = $billing_due->format('Y-m-d');
                $installed_date_str = $installed_date->format('Y-m-d');

                // Generate unique reference number for each billing record
                $reference_number = $merchant_tid . $date_part . str_pad($i + 1, 2, '0', STR_PAD_LEFT);

                // Increment ID for each billing record
                $id = $max_id + $i + 1;

                // Determine status based on position in the billing cycle
                $status = 'PAID_ADV'; // Default status
                if ($free_months > 0 && $i >= ($months - $free_months)) {
                    $status = 'PAID_FREE';
                }

                // Insert billing record for the month
                if (in_array($merchant_status, ['PBI', 'PUI']) && $months <= 24) {
                    $billing_stmt = $mysqli->prepare("INSERT INTO billing (id, billing_id, reference_number, installed_date, billing_start, billing_due, amount_to_pay, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $billing_stmt->bind_param("iisssdss", $id, $citas_id, $reference_number, $installed_date_str, $billing_start_str, $billing_due_str, $monthly_rental, $status);

                    if (!$billing_stmt->execute()) {
                        throw new RuntimeException("Failed to save billing record for month " . ($i + 1) . ": " . $billing_stmt->error);
                    }
                } else {
                    throw new RuntimeException("Invalid merchant status or months: $merchant_status / $months");
                }
            }

            echo json_encode(['success' => true]);
        } else {
            // Handle other scheme types if necessary
            echo json_encode(['success' => true]);
        }

    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    } finally {
        if (isset($update_stmt))
            $update_stmt->close();
        if (isset($billing_stmt))
            $billing_stmt->close();
        if (isset($scheme_stmt))
            $scheme_stmt->close();
        if (isset($max_id_stmt))
            $max_id_stmt->close();
    }
}
?>