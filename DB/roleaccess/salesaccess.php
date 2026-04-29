<?php
session_start();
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

// === Fetch user role, name, and isActive status ===
$login_id = $_SESSION['login_id'];
$stmt = $mysqli->prepare("SELECT role, fullname, email, contactNo, isActive FROM login WHERE login_id = ?");
$stmt->bind_param("i", $login_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// === Define allowed roles ===
$allowed_roles = ['sales', 'admin_sales'];

// === Validate user existence, role, and active status ===
if (!$user) {
    $_SESSION['sweetalert'] = [
        'title' => 'Access Denied',
        'message' => 'User not found',
        'type' => 'error'
    ];
    header("Location: /msp/DB/login/logout.php");
    exit();
}

if (!in_array($user['role'], $allowed_roles)) {
    $_SESSION['sweetalert'] = [
        'title' => 'Access Denied',
        'message' => 'You do not have permission to access this page',
        'type' => 'error'
    ];
    header("Location: /msp/DB/login/logout.php");
    exit();
}

if ($user['isActive'] != 1) {
    $_SESSION['sweetalert'] = [
        'title' => 'Session Expired',
        'message' => 'You have been logged out. Please log in again.',
        'type' => 'error'
    ];
    header("Location: /msp/DB/login/logout.php");
    exit();
}

// === Store name in session ===
$_SESSION['fullname'] = $user['fullname'];
$_SESSION['email'] = $user['email'];
$_SESSION['contactNo'] = $user['contactNo'];
?>