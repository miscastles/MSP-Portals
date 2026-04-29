<?php
include($_SERVER['DOCUMENT_ROOT'] . '/msp/DB/connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['merchant_id'])) {
    $merchantId = $_POST['merchant_id'];

    $stmt = $mysqli->prepare("UPDATE citas SET installation_status = 'FOR INSTALLATION' WHERE citas_id = ?");
    $stmt->bind_param("i", $merchantId);

    if ($stmt->execute()) {
        header("Location: {$_SERVER['HTTP_REFERER']}?status=pui");
        exit;
    } else {
        echo "Error approving merchant.";
    }
} else {
    echo "Invalid request.";
}
