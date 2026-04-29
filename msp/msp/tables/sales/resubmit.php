<?php
require_once __DIR__ . '/../../../../DB/connection.php';
session_start(); // start session

try {
    // === Verify login ===
    if (!isset($_SESSION['login_id'])) {
        throw new Exception("User not logged in.");
    }

    $loginId = $_SESSION['login_id'];

    // === Fetch logged-in user info (for logging if needed) ===
    $stmt_user = $mysqli->prepare("SELECT login_id, fullname, role FROM login WHERE login_id = ?");
    $stmt_user->bind_param("i", $loginId);
    $stmt_user->execute();
    $result_user = $stmt_user->get_result();
    $user = $result_user->fetch_assoc();

    if (!$user) {
        throw new Exception("User not found.");
    }

    // === Get merchant ID from URL ===
    $id = $_GET['id'] ?? '';
    if (empty($id)) {
        throw new Exception("No merchant ID provided.");
    }

    // === Update merchant_status to COMPLETE ===
    $stmt_update = $mysqli->prepare("UPDATE citas SET merchant_status = 'COMPLETED' WHERE citas_id = ?");
    $stmt_update->bind_param("i", $id);

    if (!$stmt_update->execute()) {
        throw new Exception("Failed to update merchant status: " . $stmt_update->error);
    }

    // === If success, show alert ===
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Success</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
    <script>
        Swal.fire({
            icon: "success",
            title: "Success",
            html: "Successfully re-submitted the merchant!",
            confirmButtonText: "OK"
        }).then(() => {
            window.location.href = "/msp/msp/msp/tables/sales/sales-merchant-table.php";
        });
    </script>
    </body>
    </html>';
    exit;

} catch (Exception $e) {
    // === Show error alert if something goes wrong ===
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Error</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
    <script>
        Swal.fire({
            icon: "error",
            title: "Error",
            text: ' . json_encode($e->getMessage()) . ',
            confirmButtonText: "OK"
        }).then(() => {
            window.history.back();
        });
    </script>
    </body>
    </html>';
}
?>
