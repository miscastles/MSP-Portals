<?php
ob_start();
session_start();
require_once __DIR__ . '/../../../../DB/connection.php';
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/roleaccess/admineaccess.php');

// Set header for JSON response
header('Content-Type: application/json; charset=utf-8');

// Clean anything accidentally output before JSON
if (ob_get_length()) {
    ob_clean();
}

// Check if it's a POST request (for both preview and submission)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in
    if (!isset($_SESSION['login_id'])) {
        echo json_encode(['success' => false, 'message' => 'User not logged in.']);
        exit;
    }
    
    $loginId = $_SESSION['login_id'];
    
    $stmt_user = $mysqli->prepare("SELECT login_id, fullname, role FROM login WHERE login_id = ?");
    $stmt_user->bind_param("i", $loginId);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();
    $user = $result_user->fetch_assoc();
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User not found.']);
        exit;
    }
    
    $userId = $user['login_id'];
    $userName = $user['fullname'];
    $userRole = $user['role'];
    
    // Check if it's a preview request
    if (isset($_POST['preview']) && $_POST['preview'] === 'true') {
        if (!isset($_POST['citas_id'])) {
            echo json_encode(['error' => 'Missing citas_id parameter']);
            exit;
        }
        
        $citasId = (int)$_POST['citas_id'];
        
        // Fetch merchant data for preview - ADDED merchant_tid and merchant_mid
        $stmt = $mysqli->prepare("
            SELECT 
                c.bank_id, c.merchant_key, c.swift_loc_id, c.loc_id_key,
                c.mcc_code, c.mcc_desc, c.mcc_category,
                c.merchant_tid, c.merchant_mid
            FROM citas c 
            WHERE c.citas_id = ?
        ");
        $stmt->bind_param("i", $citasId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $merchantData = $result->fetch_assoc();
            echo json_encode($merchantData);
        } else {
            echo json_encode(['error' => 'Merchant not found']);
        }
        $stmt->close();
        exit;
    }
    
    // Handle form submission (approval)
    if (isset($_POST['citas_id'])) {
        $merchantId = (int)$_POST['citas_id'];
        
        // Get the DBA name for this merchantId (citas_id)
        $stmt_dba = $mysqli->prepare("
            SELECT b.dbaname 
            FROM citas c
            JOIN business b ON c.citas_id = b.business_id
            WHERE c.citas_id = ?
        ");
        $stmt_dba->bind_param("i", $merchantId);
        $stmt_dba->execute();
        $result_dba = $stmt_dba->get_result();
        $business = $result_dba->fetch_assoc();
        $stmt_dba->close();
        
        $dbaName = $business ? $business['dbaname'] : 'Unknown DBA';
        
        // Update other fields if provided - ADDED merchant_tid and merchant_mid
        $bankId = isset($_POST['bank_assigned_id']) ? $_POST['bank_assigned_id'] : null;
        $merchantKey = isset($_POST['merchant_key']) ? $_POST['merchant_key'] : null;
        $swiftLocId = isset($_POST['swiftpass_location_id']) ? $_POST['swiftpass_location_id'] : null;
        $locIdKey = isset($_POST['location_id_key']) ? $_POST['location_id_key'] : null;
        $mccCode = isset($_POST['mcc_code']) ? $_POST['mcc_code'] : null;
        $mccDesc = isset($_POST['mcc_description']) ? $_POST['mcc_description'] : null;
        $mccCategory = isset($_POST['mcc_category']) ? $_POST['mcc_category'] : null;
        $merchantTid = isset($_POST['merchant_tid']) ? $_POST['merchant_tid'] : null;
        $merchantMid = isset($_POST['merchant_mid']) ? $_POST['merchant_mid'] : null;
        
        // Prepare to update the 'citas' table
        date_default_timezone_set('Asia/Manila');
        $currentDate = date('Y-m-d H:i:s');
        $remarks = "Approved by Metrobank";
        
        // Updated query to include merchant_tid and merchant_mid
        $stmt = $mysqli->prepare("
            UPDATE citas 
            SET merchant_status = 'APPROVED', 
                remarks = ?, 
                date_approved = ?,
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
        ");
        
        if ($stmt === false) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
            exit;
        }
        
        $bindResult = $stmt->bind_param(
            "ssiiiiissssi", 
            $remarks, $currentDate, 
            $bankId, $merchantKey, $swiftLocId, $locIdKey,
            $mccCode, $mccDesc, $mccCategory,
            $merchantTid, $merchantMid,
            $merchantId
        );
        
        if ($bindResult === false) {
            echo json_encode(['success' => false, 'message' => 'Bind failed: ' . $stmt->error]);
            exit;
        }
        
        if ($stmt->execute()) {
            // Log the activity
            $activity = "User $userName ($userRole) approved by Metrobank with ID: $merchantId - [$dbaName]";
            
            $stmt_log = $mysqli->prepare("
                INSERT INTO activity_history (login_id, name, role, activity, date_time) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt_log->bind_param("issss", $userId, $userName, $userRole, $activity, $currentDate);
            
            if ($stmt_log->execute()) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Merchant approved successfully', 
                    'dbaname' => $dbaName
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error logging activity: ' . $stmt_log->error]);
            }
            $stmt_log->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Error approving merchant: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing merchant ID.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

// Close connection
$mysqli->close();
?>