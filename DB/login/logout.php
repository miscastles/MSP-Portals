<?php
session_start();

// === Secure DB Connection ===
require_once __DIR__ . '/../connection.php';

// === Update isActive = 0 before logout ===
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    $stmt = $mysqli->prepare("UPDATE login SET isActive = 0 WHERE username = ?");
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->close();
    }
}

// === Destroy session data ===
$_SESSION = array();
session_destroy();

// === Destroy session cookie ===
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// === Redirect to login page ===
header("Location: /msp/Login/Login/dist/pages/login-v1.php");
exit();
?>
