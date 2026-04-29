<?php
header('Content-Type: application/json');

include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

$DEBUG = true;

/* ===============================
   LOG FUNCTION
=================================*/
function writeLog($message) {
    global $DEBUG;

    if ($DEBUG) {
        $logFolder = $_SERVER['DOCUMENT_ROOT'] . '/msp/logs';
        $logFile   = $logFolder . '/db_debug.log';

        if (!is_dir($logFolder)) {
            mkdir($logFolder, 0777, true);
        }

        $timestamp = date("Y-m-d H:i:s");
        file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
    }
}

/* ===============================
   DEFAULT PARAMETERS
=================================*/
$action = "ViewAdvanceDetail";
$statementtype = "View";
$searchby = "";
$searchvalue = "";

/* ===============================
   READ INPUT (POST JSON OR GET)
=================================*/
$input = json_decode(file_get_contents('php://input'), true);

if ($input && json_last_error() === JSON_ERROR_NONE) {
    $statementtype = $input['statementtype'] ?? $statementtype;
    $searchby      = $input['searchby'] ?? $searchby;
    $searchvalue   = $input['searchvalue'] ?? $searchvalue;
} else {
    if (isset($_GET['statementtype'])) {
        $statementtype = $_GET['statementtype'];
    }
    if (isset($_GET['searchby'])) {
        $searchby = $_GET['searchby'];
    }
    if (isset($_GET['searchvalue'])) {
        $searchvalue = $_GET['searchvalue'];
    }
}

writeLog("Calling SP with: $statementtype | $searchby | $searchvalue");

/* ===============================
   CALL STORED PROCEDURE
=================================*/
$sql = "CALL spViewAdvanceDetail(?, ?, ?)";
$data = [];

try {

    $stmt = $mysqli->prepare($sql);

    if (!$stmt) {
        throw new Exception("Prepare failed: " . $mysqli->error);
    }

    // Bind parameters (all strings)
    $stmt->bind_param("sss", $statementtype, $searchby, $searchvalue);

    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    // Required for stored procedures
    $stmt->store_result();

    // Your SP returns one column: detail_info (JSON_OBJECT)
    $stmt->bind_result($detail_info);

    while ($stmt->fetch()) {

        if (!empty($detail_info)) {

            $decoded = json_decode($detail_info, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $data[] = $decoded;
            } else {
                writeLog("JSON Decode Error: " . json_last_error_msg());
            }
        }
    }

    $stmt->close();

    // Clear additional result sets (important for SP)
    while ($mysqli->more_results() && $mysqli->next_result()) {;}

    echo json_encode([
        'success' => true,
        'data' => $data,
        'count' => count($data),
        'timestamp' => date('Y-m-d H:i:s')
    ]);

} catch (Exception $e) {

    writeLog("ERROR: " . $e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>