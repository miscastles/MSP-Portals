<?php
session_start();

// === Secure DB Connection ===
require_once __DIR__ . '/../connection.php';

// === Check if user is logged in ===
if (!isset($_SESSION['login_id'])) {
    $_SESSION['sweetalert'] = [
        'title' => 'Access Denied',
        'message' => 'Please login first',
        'type' => 'error'
    ];
    header("Location: /msp/DB/login/logout.php");
    exit();
}

// === Prepare and execute query using MySQLi ===
$login_id = $_SESSION['login_id'];
$stmt = $mysqli->prepare("SELECT fullname, role, isActive FROM login WHERE login_id = ?");
$stmt->bind_param("i", $login_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// === Required role for this page ===
$required_role = 'admin_sales'; // Change this as needed

// === Validation checks ===
if (!$user) {
    $_SESSION['sweetalert'] = [
        'title' => 'Access Denied',
        'message' => 'User not found',
        'type' => 'error'
    ];
    header("Location: /msp/DB/login/logout.php");
    exit();
}

if ($user['role'] !== $required_role) {
    $_SESSION['sweetalert'] = [
        'title' => 'Access Denied',
        'message' => 'You do not have permission to access this page',
        'type' => 'error'
    ];
    header("Location: /msp/DB/login/logout.php");
    exit();
}

// === Check if user is active ===
if ($user['isActive'] != 1) {
    $_SESSION['sweetalert'] = [
        'title' => 'Session Expired',
        'message' => 'You have been logged out. Please log in again.',
        'type' => 'error'
    ];
    header("Location: /msp/DB/login/logout.php");
    exit();
}

$_SESSION['fullname'] = $user['fullname'];
?>
