<?php
session_start();

// === Secure DB Connection ===
require_once __DIR__ . '/../connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize input
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Prepare statement
    $stmt = $mysqli->prepare("SELECT login_id, fullname, password, role FROM login WHERE username = ?");
    if (!$stmt) {
        $_SESSION['login_error'] = "Database error.";
        header("Location: /msp/Login/Login/dist/pages/login-v1.php");
        exit();
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        // Fetch columns in the correct order based on SELECT
        $stmt->bind_result($login_id, $name, $db_password, $role);
        $stmt->fetch();

        // Compare passwords (NOTE: recommend using password_hash + password_verify later)
        if ($password === $db_password) {
            // === Set Session Variables ===
            $_SESSION['login_id'] = $login_id;
            $_SESSION['username'] = $username;
            $_SESSION['fullname'] = $name;
            $_SESSION['role'] = $role;

            // === Update isActive to 1 ===
            $update = $mysqli->prepare("UPDATE login SET isActive = 1 WHERE login_id = ?");
            if ($update) {
                $update->bind_param("i", $login_id);
                $update->execute();
                $update->close();
            }

            // === Role-based Redirection ===
            switch ($role) {
                case 'admin':
                    header("Location: /msp/msp/msp/adminsalesdashboard.php");
                    break;
                case 'sales':
                    header("Location: /msp/msp/msp/forms/documentgenerator.php");
                    break;
                case 'finance':
                    header("Location: /msp/msp/msp/finance-dashboard2.php");
                    break;
                case 'admin_sales':
                    header("Location: /msp/msp/msp/tables/adminsales/adminsales-kpi-dashboard.php");
                    break;
                default:
                    // fallback page if role is not recognized
                    header("Location: /msp/Login/Login/dist/pages/login-v1.php");
                    break;
            }

            exit();
        }
    }

    // === Login Failed ===
    $_SESSION['login_error'] = "Invalid Username or Password";
    header("Location: /msp/Login/Login/dist/pages/login-v1.php");
    exit();
}
?>
